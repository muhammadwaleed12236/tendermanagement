<?php

namespace App\Services;

use App\Models\AdvanceTransaction;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class AdvanceSpreadsheetService
{
    /**
     * Download sample template matching PDF Section 3.5 exact 7 columns:
     * Date | Contact Person | Cost Centre | Department Name | Description | Debit Amount | Credit Amount
     */
    public static function generateSampleTemplate(): string
    {
        $headers = [
            'Date',
            'Contact Person',
            'Cost Centre',
            'Department Name',
            'Description',
            'Debit Amount',
            'Credit Amount',
        ];

        $sampleDept = Department::orderBy('id')->first();
        $rows = [
            [
                Carbon::today()->format('d-M-Y'),
                $sampleDept?->head_of_department ?: ($sampleDept?->name ?: 'Abdullah'),
                $sampleDept?->code ?: 'CUM001',
                $sampleDept?->name ?: 'Advance / Online Transfer',
                'Online Transfer to Account',
                12121.00,
                0.00,
            ],
            [
                Carbon::today()->subDays(2)->format('d-M-Y'),
                $sampleDept?->head_of_department ?: ($sampleDept?->name ?: 'Salman'),
                $sampleDept?->code ?: 'KA2011',
                $sampleDept?->cost_center_description ?: 'Office Equipment Purchase',
                'Advance Recovery Adjustment',
                0.00,
                5000.00,
            ],
        ];

        return XlsxExporter::generate($headers, $rows, 'Advance Import Template');
    }

    /**
     * Parse and atomically import an uploaded .xlsx or .xls/.csv file inside one DB transaction.
     * Supports Excel serial dates and DD-MMM-YYYY strings; rolls back entire file on any invalid row.
     */
    public static function importUploadedFile(UploadedFile $file): int
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            throw ValidationException::withMessages([
                'excel_file' => 'Supported file formats: .xlsx, .xls (or .csv).',
            ]);
        }

        $matrix = match ($ext) {
            'csv' => self::readCsv($file->getRealPath()),
            default => self::readXlsxFirstSheet($file->getRealPath()),
        };

        if (count($matrix) < 2) {
            throw ValidationException::withMessages([
                'excel_file' => 'Spreadsheet contains no data rows below the header row.',
            ]);
        }

        $header = array_map(fn ($h) => trim((string) $h), $matrix[0]);
        while (!empty($header) && end($header) === '') {
            array_pop($header);
        }
        $colMap = self::mapColumns($header);
        if (count($header) !== 7 || !isset($colMap['date'], $colMap['contact_person'], $colMap['cost_centre'], $colMap['department'], $colMap['description'], $colMap['debit'], $colMap['credit'])) {
            throw ValidationException::withMessages([
                'excel_file' => 'Column mismatch: Expected strictly 7 columns (Date, Contact Person, Cost Centre, Department Name, Description, Debit Amount, Credit Amount), found ' . count($header) . ' column(s).',
            ]);
        }

        $departmentsByCode = Department::all()->keyBy(fn ($d) => strtoupper(trim((string) $d->code)));
        $departmentsByName = Department::all()->keyBy(fn ($d) => mb_strtolower(trim((string) $d->name)));

        $importedCount = 0;

        DB::transaction(function () use ($matrix, $colMap, $departmentsByCode, $departmentsByName, &$importedCount) {
            foreach (array_slice($matrix, 1) as $idx => $row) {
                $excelRowNum = $idx + 2;
                if (count(array_filter($row, fn ($c) => trim((string) $c) !== '')) === 0) {
                    continue;
                }
                $trimmedRow = $row;
                while (!empty($trimmedRow) && trim((string) end($trimmedRow)) === '') {
                    array_pop($trimmedRow);
                }
                if (count($trimmedRow) > 7) {
                    throw ValidationException::withMessages([
                        'excel_file' => "Row {$excelRowNum}: Column mismatch — found " . count($trimmedRow) . " columns, expected strictly 7 columns (Date through Credit Amount).",
                    ]);
                }

                $rawDate = trim((string) ($row[$colMap['date']] ?? ''));
                $parsedDate = self::parseExcelDate($rawDate);
                if (!$parsedDate) {
                    throw ValidationException::withMessages([
                        'excel_file' => "Row {$excelRowNum}: Invalid Date '{$rawDate}'. Expected DD-MMM-YYYY (e.g. 05-Dec-2026).",
                    ]);
                }

                $contactPerson = trim((string) ($row[$colMap['contact_person']] ?? ''));
                $costCentre = strtoupper(trim((string) ($row[$colMap['cost_centre']] ?? '')));
                $deptName = trim((string) ($row[$colMap['department']] ?? ''));
                $description = trim((string) ($row[$colMap['description']] ?? ''));

                if ($contactPerson === '' || $deptName === '' || $description === '') {
                    throw ValidationException::withMessages([
                        'excel_file' => "Row {$excelRowNum}: Contact Person, Department Name, and Description are mandatory.",
                    ]);
                }

                $debit = self::parseNumeric($row[$colMap['debit'] ?? -1] ?? 0);
                $credit = self::parseNumeric($row[$colMap['credit'] ?? -1] ?? 0);

                if ($debit === null || $credit === null || $debit < 0 || $credit < 0 || ($debit == 0.0 && $credit == 0.0)) {
                    throw ValidationException::withMessages([
                        'excel_file' => "Row {$excelRowNum}: Debit Amount and Credit Amount must be numeric non-negative values and at least one must be greater than zero.",
                    ]);
                }

                // Resolve or match Department cleanly by Cost Centre code or Name
                $dept = ($costCentre !== '' ? ($departmentsByCode[$costCentre] ?? null) : null)
                    ?: ($departmentsByName[mb_strtolower($deptName)] ?? null);

                if (!$dept) {
                    $codeToUse = $costCentre !== '' ? $costCentre : ('ADV-' . strtoupper(Str::random(4)));
                    $dept = Department::create([
                        'name' => $deptName,
                        'code' => $codeToUse,
                        'cost_center_description' => $deptName,
                        'head_of_department' => $contactPerson,
                        'status' => 'active',
                    ]);
                    $departmentsByCode[strtoupper((string) $dept->code)] = $dept;
                    $departmentsByName[mb_strtolower($dept->name)] = $dept;
                }

                $type = $debit > 0 ? AdvanceTransaction::TYPE_DEBIT : AdvanceTransaction::TYPE_CREDIT;
                $primaryAmt = $debit > 0 ? round($debit, 2) : round($credit, 2);

                AdvanceTransaction::create([
                    'advance_no' => AdvanceTransaction::nextVoucherNo('ADV'),
                    'department_id' => $dept->id,
                    'contact_person' => $contactPerson,
                    'contact_no' => $dept->contact_no ?: null,
                    'cost_centre' => $costCentre ?: $dept->code,
                    'transaction_type' => $type,
                    'entry_source' => AdvanceTransaction::SOURCE_REGISTER,
                    'amount' => $primaryAmt,
                    'debit_amount' => round($debit, 2),
                    'credit_amount' => round($credit, 2),
                    'transaction_date' => $parsedDate->toDateString(),
                    'description' => $description,
                    'created_by' => Auth::id(),
                ]);

                $importedCount++;
            }
        });

        if ($importedCount === 0) {
            throw ValidationException::withMessages([
                'excel_file' => 'No non-empty rows were found in the uploaded spreadsheet.',
            ]);
        }

        return $importedCount;
    }

    private static function mapColumns(array $header): array
    {
        $map = [];
        foreach ($header as $i => $h) {
            $norm = mb_strtolower(preg_replace('/\s+/', ' ', trim($h)));
            if (!isset($map['date']) && str_contains($norm, 'date')) {
                $map['date'] = $i;
            } elseif (!isset($map['contact_person']) && str_contains($norm, 'contact')) {
                $map['contact_person'] = $i;
            } elseif (!isset($map['cost_centre']) && (str_contains($norm, 'cost cent') || str_contains($norm, 'cost code'))) {
                $map['cost_centre'] = $i;
            } elseif (!isset($map['department']) && str_contains($norm, 'department')) {
                $map['department'] = $i;
            } elseif (!isset($map['description']) && str_contains($norm, 'desc')) {
                $map['description'] = $i;
            } elseif (!isset($map['debit']) && str_contains($norm, 'debit')) {
                $map['debit'] = $i;
            } elseif (!isset($map['credit']) && str_contains($norm, 'credit')) {
                $map['credit'] = $i;
            }
        }
        return $map;
    }

    private static function parseExcelDate(string $raw): ?Carbon
    {
        if ($raw === '') {
            return null;
        }
        if (is_numeric($raw) && (float) $raw > 20000) {
            return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $raw));
        }
        try {
            return Carbon::parse($raw);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function parseNumeric($val): ?float
    {
        if ($val === null || trim((string) $val) === '' || trim((string) $val) === '-') {
            return 0.0;
        }
        $clean = str_replace([',', 'PKR', 'Rs.', 'Rs', ' '], '', trim((string) $val));
        return is_numeric($clean) ? (float) $clean : null;
    }

    private static function readCsv(string $path): array
    {
        $rows = [];
        if (($h = fopen($path, 'r')) !== false) {
            while (($row = fgetcsv($h, 4096, ',')) !== false) {
                $rows[] = array_map(fn ($v) => trim((string) $v), $row);
            }
            fclose($h);
        }
        return $rows;
    }

    public static function readXlsxFirstSheet(string $path): array
    {
        return self::readXlsxSheet($path, 'xl/worksheets/sheet1.xml');
    }

    public static function readXlsxSheet(string $path, string $sheetEntry = 'xl/worksheets/sheet1.xml'): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'excel_file' => 'Unable to open Excel (.xlsx) file. Please verify the file is a valid XLSX workbook.',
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

        $rows = [];
        if (($sheetXml = $zip->getFromName($sheetEntry)) !== false) {
            $sheet = @simplexml_load_string($sheetXml);
            if ($sheet && isset($sheet->sheetData->row)) {
                foreach ($sheet->sheetData->row as $row) {
                    $cells = [];
                    foreach ($row->c as $c) {
                        $ref = (string) ($c['r'] ?? '');
                        $colIdx = 0;
                        if (preg_match('/^([A-Z]+)/i', $ref, $m)) {
                            $letters = strtoupper($m[1]);
                            for ($i = 0; $i < strlen($letters); $i++) {
                                $colIdx = $colIdx * 26 + (ord($letters[$i]) - 64);
                            }
                            $colIdx = max(0, $colIdx - 1);
                        }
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
}
