<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Department;
use App\Models\DepartmentBillingLedgerEntry;
use App\Models\DepartmentBudgetHeadQuarter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class DepartmentBillingLedgerImportService
{
    /**
     * Parse an uploaded .xlsx, .csv, .txt, or .tsv spreadsheet into structured billing ledger rows.
     */
    public function parseUploadedSpreadsheet(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $rawMatrix = match ($ext) {
            'csv', 'txt', 'tsv' => $this->readDelimitedMatrix($file->getRealPath(), $ext === 'tsv' ? "\t" : ','),
            'xlsx' => $this->readXlsxMatrix($file->getRealPath()),
            default => throw ValidationException::withMessages([
                'excel_file' => 'Unsupported file format. Please upload an .xlsx, .csv, or .txt file (or paste Excel rows).',
            ]),
        };

        return $this->parseMatrix($rawMatrix);
    }

    /**
     * Parse raw tab/comma-delimited pasted text into structured billing ledger rows.
     */
    public function parseRawText(string $rawText): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($rawText));
        $matrix = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            if (str_contains($line, "\t")) {
                $matrix[] = array_map('trim', explode("\t", $line));
            } else {
                $matrix[] = array_map('trim', str_getcsv($line));
            }
        }
        return $this->parseMatrix($matrix);
    }

    /**
     * Validate and persist imported ledger rows inside a single DB transaction without creating duplicates.
     */
    public function storeBatch(array $rows): array
    {
        if (count($rows) === 0) {
            throw ValidationException::withMessages([
                'rows_json' => 'No valid billing ledger rows found to import.',
            ]);
        }

        $departmentsByCode = Department::all()->keyBy(fn (Department $d) => strtoupper(trim((string) $d->code)));
        $companiesByName = Company::all()->keyBy(fn (Company $c) => mb_strtolower(trim((string) $c->company_name)));

        $createdCount = 0;
        $skippedDuplicates = 0;

        DB::transaction(function () use ($rows, $departmentsByCode, $companiesByName, &$createdCount, &$skippedDuplicates) {
            $seenKeys = [];

            foreach ($rows as $idx => $row) {
                $rowNum = $idx + 1;
                $description = trim((string) ($row['description'] ?? ''));
                if ($description === '') {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Description is required.",
                    ]);
                }

                $qty = $this->parseNumber($row['quantity'] ?? 1);
                $rate = $this->parseNumber($row['rate'] ?? 0);

                if ($qty === null || $qty <= 0) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Quantity must be greater than zero.",
                    ]);
                }
                if ($rate === null || $rate < 0) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Rate cannot be negative or invalid.",
                    ]);
                }

                $year = DepartmentBudgetHeadQuarter::stripFyPrefix(trim((string) ($row['financial_year'] ?? '')));
                $costCenter = strtoupper(trim((string) ($row['cost_center'] ?? '')));
                $shortName = trim((string) ($row['short_name'] ?? ''));
                $headCode = strtoupper(trim((string) ($row['head_of_account'] ?? '')));
                $headDesc = trim((string) ($row['head_description'] ?? ''));
                $organization = trim((string) ($row['organization'] ?? ''));
                $quarterRaw = trim((string) ($row['quarter'] ?? ''));
                $qNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($quarterRaw);
                $quarter = $qNum ? DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum) : $quarterRaw;
                $vendorName = trim((string) ($row['vendor_name'] ?? ''));
                $taxInfo = trim((string) ($row['tax_info'] ?? ''));

                $matchedDept = $costCenter !== '' ? ($departmentsByCode[$costCenter] ?? null) : null;
                $matchedComp = $vendorName !== '' ? ($companiesByName[mb_strtolower($vendorName)] ?? null) : null;

                if ($matchedDept) {
                    if ($shortName === '') {
                        $shortName = (string) $matchedDept->name;
                    }
                    if ($organization === '') {
                        $organization = (string) ($matchedDept->cost_center_description ?: $matchedDept->name);
                    }
                }

                $dedupeKey = mb_strtolower(implode('|', [
                    $year,
                    $costCenter,
                    $headCode,
                    $quarter,
                    $description,
                    number_format($qty, 2, '.', ''),
                    number_format($rate, 2, '.', ''),
                    $vendorName,
                ]));

                if (isset($seenKeys[$dedupeKey])) {
                    $skippedDuplicates++;
                    continue;
                }
                $seenKeys[$dedupeKey] = true;

                $existsInDb = DepartmentBillingLedgerEntry::whereRaw('LOWER(COALESCE(financial_year, "")) = ?', [mb_strtolower($year)])
                    ->whereRaw('UPPER(COALESCE(cost_center, "")) = ?', [$costCenter])
                    ->whereRaw('UPPER(COALESCE(head_of_account, "")) = ?', [$headCode])
                    ->whereRaw('LOWER(COALESCE(quarter, "")) = ?', [mb_strtolower($quarter)])
                    ->whereRaw('LOWER(description) = ?', [mb_strtolower($description)])
                    ->where('quantity', round($qty, 2))
                    ->where('rate', round($rate, 2))
                    ->whereRaw('LOWER(COALESCE(vendor_name, "")) = ?', [mb_strtolower($vendorName)])
                    ->exists();

                if ($existsInDb) {
                    $skippedDuplicates++;
                    continue;
                }

                DepartmentBillingLedgerEntry::create([
                    'financial_year' => $year ?: null,
                    'cost_center' => $costCenter ?: null,
                    'short_name' => $shortName ?: null,
                    'head_of_account' => $headCode ?: null,
                    'head_description' => $headDesc ?: null,
                    'organization' => $organization ?: null,
                    'quarter' => $quarter ?: null,
                    'description' => $description,
                    'quantity' => round($qty, 2),
                    'rate' => round($rate, 2),
                    'vendor_name' => $vendorName ?: null,
                    'tax_info' => $taxInfo ?: null,
                    'department_id' => $matchedDept?->id,
                    'company_id' => $matchedComp?->id,
                    'created_by' => Auth::id(),
                ]);

                $createdCount++;
            }
        });

        if ($createdCount > 0) {
            ActivityLog::record(
                action: 'imported',
                module: 'Billing Ledger',
                description: "Imported {$createdCount} Department Billing Ledger entry/entries" . ($skippedDuplicates > 0 ? " ({$skippedDuplicates} duplicates skipped)" : '') . '.',
                properties: ['count' => $createdCount, 'skipped' => $skippedDuplicates]
            );
        }

        return [
            'created' => $createdCount,
            'skipped' => $skippedDuplicates,
        ];
    }

    private function parseMatrix(array $rawMatrix): array
    {
        $nonEmpty = array_values(array_filter($rawMatrix, function ($row) {
            foreach ($row as $cell) {
                if (trim((string) $cell) !== '') {
                    return true;
                }
            }
            return false;
        }));

        if (count($nonEmpty) === 0) {
            throw ValidationException::withMessages([
                'excel_file' => 'The uploaded file appears to be empty.',
            ]);
        }

        $trimRowRight = function (array $row): array {
            $last = count($row) - 1;
            while ($last >= 0 && trim((string) $row[$last]) === '') {
                $last--;
            }
            return array_slice($row, 0, $last + 1);
        };

        $firstTrimmed = $trimRowRight($nonEmpty[0]);
        $firstRow = array_map(fn ($c) => strtolower(trim((string) $c)), $firstTrimmed);
        $hasHeader = false;
        foreach ($firstRow as $hCell) {
            if (preg_match('/cost\s*cent|head\s*of\s*account|description|vendor|quarter|tax|rate|qty|short\s*name|organization/i', $hCell)) {
                $hasHeader = true;
                break;
            }
        }

        $colMap = $hasHeader ? $this->mapHeaderColumns($firstRow) : [];
        if ($hasHeader) {
            if (count($firstTrimmed) !== 12 || !isset($colMap['financial_year'], $colMap['cost_center'], $colMap['head_of_account'], $colMap['description'], $colMap['quantity'], $colMap['rate'])) {
                throw ValidationException::withMessages([
                    'excel_file' => 'Column mismatch: Department Billing Ledger expects strictly 12 columns (Years, Cost Center, Short Name, Head of Account, Head Description, Organization, Quarter, Description, Qty, Rate, Vendor Name, Tax %), found ' . count($firstTrimmed) . ' column(s).',
                ]);
            }
        }
        $startIdx = $hasHeader ? 1 : 0;

        $rows = [];
        for ($i = $startIdx; $i < count($nonEmpty); $i++) {
            $cols = $nonEmpty[$i];
            $trimmedCols = $trimRowRight($cols);
            $joined = strtolower(implode(' ', array_slice($cols, 0, 5)));
            if (preg_match('/\b(grand total|sub total|total)\b/', $joined) && trim((string) ($cols[$colMap['description'] ?? 7] ?? '')) === '') {
                continue;
            }

            if (count($trimmedCols) < 10 || count($cols) > 12 || (!$hasHeader && count($cols) !== 12)) {
                throw ValidationException::withMessages([
                    'excel_file' => 'Column mismatch on row ' . ($i + 1) . ': Department Billing Ledger expects strictly 12 columns matching the table, found ' . count($cols) . ' column(s).',
                ]);
            }

            $qtyNum = $this->parseNumber($cols[$colMap['quantity'] ?? 8] ?? null);
            $rateNum = $this->parseNumber($cols[$colMap['rate'] ?? 9] ?? null);
            $descText = trim((string) ($cols[$colMap['description'] ?? 7] ?? ''));
            if ($descText === '' || $qtyNum === null || $qtyNum <= 0 || $rateNum === null || $rateNum < 0) {
                throw ValidationException::withMessages([
                    'excel_file' => 'Invalid row ' . ($i + 1) . ': Check column alignment (Description, Qty > 0, and numeric Rate are required in columns 8–10).',
                ]);
            }

            $rows[] = [
                'financial_year' => DepartmentBudgetHeadQuarter::stripFyPrefix(trim((string) ($cols[$colMap['financial_year'] ?? 0] ?? ''))),
                'cost_center' => strtoupper(trim((string) ($cols[$colMap['cost_center'] ?? 1] ?? ''))),
                'short_name' => trim((string) ($cols[$colMap['short_name'] ?? 2] ?? '')),
                'head_of_account' => strtoupper(trim((string) ($cols[$colMap['head_of_account'] ?? 3] ?? ''))),
                'head_description' => trim((string) ($cols[$colMap['head_description'] ?? 4] ?? '')),
                'organization' => trim((string) ($cols[$colMap['organization'] ?? 5] ?? '')),
                'quarter' => trim((string) ($cols[$colMap['quarter'] ?? 6] ?? '')),
                'description' => $descText,
                'quantity' => $qtyNum ?? 1,
                'rate' => $rateNum ?? 0,
                'vendor_name' => trim((string) ($cols[$colMap['vendor_name'] ?? 10] ?? '')),
                'tax_info' => trim((string) ($cols[$colMap['tax_info'] ?? 11] ?? '')),
                '_raw_invalid' => ($descText === '' || $qtyNum === null || $qtyNum <= 0 || $rateNum === null || $rateNum < 0),
            ];
        }

        return ['rows' => $rows];
    }

    private function mapHeaderColumns(array $headers): array
    {
        $map = [];
        foreach ($headers as $idx => $h) {
            if (!isset($map['financial_year']) && preg_match('/^years?$|financial\s*year|\bfy\b/i', $h)) {
                $map['financial_year'] = $idx;
            } elseif (!isset($map['cost_center']) && preg_match('/cost\s*cent/i', $h)) {
                $map['cost_center'] = $idx;
            } elseif (!isset($map['short_name']) && preg_match('/short\s*name/i', $h)) {
                $map['short_name'] = $idx;
            } elseif (!isset($map['head_of_account']) && preg_match('/head\s*of\s*account|account\s*head|head\s*code|object\s*code/i', $h)) {
                $map['head_of_account'] = $idx;
            } elseif (!isset($map['head_description']) && preg_match('/head\s*desc|object\s*desc/i', $h)) {
                $map['head_description'] = $idx;
            } elseif (!isset($map['organization']) && preg_match('/organi[sz]ation|department\s*name/i', $h)) {
                $map['organization'] = $idx;
            } elseif (!isset($map['quarter']) && preg_match('/quarter|\bqtr\b/i', $h)) {
                $map['quarter'] = $idx;
            } elseif (!isset($map['description']) && preg_match('/^description$|item\s*desc|particular/i', $h)) {
                $map['description'] = $idx;
            } elseif (!isset($map['quantity']) && preg_match('/^qty$|quantity/i', $h)) {
                $map['quantity'] = $idx;
            } elseif (!isset($map['rate']) && preg_match('/^rate$|unit\s*price|price/i', $h)) {
                $map['rate'] = $idx;
            } elseif (!isset($map['vendor_name']) && preg_match('/vendor|company/i', $h)) {
                $map['vendor_name'] = $idx;
            } elseif (!isset($map['tax_info']) && preg_match('/tax/i', $h)) {
                $map['tax_info'] = $idx;
            }
        }
        return $map;
    }

    private function parseNumber($value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        $str = trim((string) $value);
        if ($str === '' || $str === '-' || $str === '--') {
            return 0.0;
        }
        $clean = str_replace([',', 'PKR', 'Rs.', 'Rs', ' '], '', $str);
        return is_numeric($clean) ? (float) $clean : null;
    }

    private function readDelimitedMatrix(string $path, string $delimiter = ','): array
    {
        $matrix = [];
        if (($handle = fopen($path, 'r')) !== false) {
            $firstLine = fgets($handle);
            rewind($handle);
            if ($firstLine !== false) {
                $tabCount = substr_count($firstLine, "\t");
                $commaCount = substr_count($firstLine, ',');
                if ($tabCount > $commaCount) {
                    $delimiter = "\t";
                }
            }
            while (($row = fgetcsv($handle, 4096, $delimiter)) !== false) {
                $matrix[] = array_map(fn ($v) => trim((string) $v), $row);
            }
            fclose($handle);
        }
        return $matrix;
    }

    private function readXlsxMatrix(string $path): array
    {
        $rows = [];
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'excel_file' => 'Unable to open .xlsx file. Please verify the file is a valid Excel workbook.',
            ]);
        }

        $sharedStrings = [];
        if (($xmlStr = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sst = @simplexml_load_string($xmlStr);
            if ($sst) {
                foreach ($sst->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $buf = '';
                        foreach ($si->r as $r) {
                            $buf .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $buf;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        if (($sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml')) !== false) {
            $sheet = @simplexml_load_string($sheetXml);
            if ($sheet && isset($sheet->sheetData->row)) {
                foreach ($sheet->sheetData->row as $row) {
                    $cells = [];
                    foreach ($row->c as $c) {
                        $ref = (string) ($c['r'] ?? '');
                        $colIdx = $this->colRefToIndex($ref);
                        while (count($cells) < $colIdx) {
                            $cells[] = '';
                        }
                        $type = (string) ($c['t'] ?? '');
                        if ($type === 'inlineStr') {
                            $val = (string) ($c->is->t ?? '');
                        } elseif ($type === 's') {
                            $val = $sharedStrings[(int) $c->v] ?? '';
                        } else {
                            $val = (string) ($c->v ?? '');
                        }
                        $cells[$colIdx] = trim($val);
                    }
                    $rows[] = $cells;
                }
            }
        }
        $zip->close();

        return $rows;
    }

    private function colRefToIndex(string $cellRef): int
    {
        if (!preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return 0;
        }
        $letters = strtoupper($m[1]);
        $num = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $num = $num * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $num - 1);
    }
}
