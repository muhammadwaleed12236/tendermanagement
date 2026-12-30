<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class ChequeSpreadsheetService
{
    public const HEADERS = [
        'S.#',
        'Company Name',
        'Token #',
        'Cheque # / Document #',
        'Cheque Date',
        'Cheque Amount',
        'Bill Amount',
        '18% GST',
        '5.5% I.Tax',
        '15% I.Tax',
        '15% SST',
        'Contractor Commission',
        'Total Deduction',
        'Amount to be Paid Department',
    ];

    public const AGPR_HEADERS = [
        'Company Name',
        'Token Number',
        'Document #.',
        'Cheque Date',
        'Cheque Amount',
        'Bill Amount',
        'Cost Ctr',
        'Department Name',
        'STATUS',
    ];

    public const OFFICE_RECORD_HEADERS = [
        'S.#.',
        'Cost Center',
        'Department Name',
        'Company Name',
        'Token Number',
        'Document #.',
        'Cheque Date',
        'Cheque Amount',
        'Bill Amount',
        'SST Difference Amount',
        'Vendor GST Difference',
        'Other Commission',
        'Vendor Commission',
        'AO 1%',
        'Vendor Total Profit',
    ];

    public const PENDING_BILLS_HEADERS = [
        'S.#.',
        'Bill No.',
        'Cost Centre',
        'Department Name',
        'Company Name',
        'Tax Mode',
        'Bill Date',
        'Bill Amount',
        'Status',
    ];

    public static function generateAgprTemplate(): string
    {
        $rows = [
            ['AL MADINA ENTERPRISES', '034757', '1500233013', Carbon::today()->format('Y-m-d'), 20604, '', 'KA8999', 'Post Master General (PMG)', 'Purchase'],
            ['AL MEHRAN GASOLINE', '034758', '1500233016', Carbon::today()->format('Y-m-d'), 70000, '', 'KA8999', 'Post Master General (PMG)', ''],
            ['AL-NOOR ENTERPRISES', '034754', '1500233049', Carbon::today()->format('Y-m-d'), 13183, '', 'KA8999', 'Post Master General (PMG)', 'Repair'],
        ];
        return self::generateSingleSheetXlsx('Data from AGPR', self::AGPR_HEADERS, $rows);
    }

    /**
     * Parse pasted AGPR tab-separated or comma-separated text keeping ONLY Data from AGPR 9 columns.
     */
    public static function parseAgprRawText(string $rawText): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $rawText);
        $lines = array_values(array_filter(explode("\n", $text), fn ($l) => trim($l) !== ''));
        if (empty($lines)) {
            return ['rows' => [], 'ignored_totals' => 0];
        }

        $matrix = array_map(function ($line) {
            if (str_contains($line, "\t")) {
                return array_map(fn ($v) => trim((string) $v), explode("\t", $line));
            }
            return array_map(fn ($v) => trim((string) $v), str_getcsv($line));
        }, $lines);

        return self::normalizeAgprMatrix($matrix);
    }

    /**
     * Parse uploaded Excel (.xlsx / .xls) containing Data from AGPR columns (no CSV option).
     */
    public static function parseAgprUploadedFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls'], true)) {
            throw ValidationException::withMessages(['excel_file' => 'Please upload a valid .xlsx or .xls Excel file.']);
        }

        $sheetEntry = self::findXlsxSheetEntryByNames($file->getRealPath(), ['working', 'agpr']) ?? 'xl/worksheets/sheet1.xml';
        $matrix = AdvanceSpreadsheetService::readXlsxSheet($file->getRealPath(), $sheetEntry);

        return self::normalizeAgprMatrix($matrix);
    }

    private static function listXlsxSheets(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }
        $wbXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $zip->close();
        if (!$wbXml || !$relsXml) {
            return [];
        }

        $wb = @simplexml_load_string($wbXml);
        $rels = @simplexml_load_string($relsXml);
        if (!$wb || !$rels) {
            return [];
        }

        $targets = [];
        foreach ($rels->Relationship as $rel) {
            $id = (string) ($rel['Id'] ?? '');
            $target = ltrim((string) ($rel['Target'] ?? ''), '/');
            if ($id !== '' && $target !== '') {
                $targets[$id] = str_starts_with($target, 'xl/') ? $target : ('xl/' . $target);
            }
        }

        $nsR = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $out = [];
        if (isset($wb->sheets->sheet)) {
            foreach ($wb->sheets->sheet as $sh) {
                $name = (string) ($sh['name'] ?? '');
                $attrs = $sh->attributes($nsR);
                $rid = (string) ($attrs['id'] ?? $sh['r:id'] ?? '');
                if ($rid !== '' && isset($targets[$rid])) {
                    $out[] = ['name' => $name, 'entry' => $targets[$rid]];
                }
            }
        }
        return $out;
    }

    private static function findXlsxSheetEntryByNames(string $path, array $needles): ?string
    {
        foreach (self::listXlsxSheets($path) as $sh) {
            $lower = mb_strtolower($sh['name']);
            foreach ($needles as $needle) {
                if (str_contains($lower, mb_strtolower($needle))) {
                    return $sh['entry'];
                }
            }
        }
        return null;
    }

    private static function findBestSheetEntryForTarget(string $path, string $targetSheet): string
    {
        $sheets = self::listXlsxSheets($path);
        if (count($sheets) <= 1) {
            return $sheets[0]['entry'] ?? 'xl/worksheets/sheet1.xml';
        }

        foreach ($sheets as $sh) {
            $matrix = AdvanceSpreadsheetService::readXlsxSheet($path, $sh['entry']);
            $preview = mb_strtolower(preg_replace('/\s+/', ' ', implode(' ', array_map(fn ($r) => implode(' ', $r), array_slice($matrix, 0, 8)))));
            if ($targetSheet === 'office_record' && (str_contains($preview, 'total profit') || str_contains($preview, 'vendor gst difference') || str_contains($preview, 'other comm'))) {
                return $sh['entry'];
            }
            if ($targetSheet === 'department_copy' && (str_contains($preview, '18% gst') || str_contains($preview, 'amount to be paid department')) && !str_contains($preview, 'total profit')) {
                return $sh['entry'];
            }
        }

        if ($targetSheet === 'office_record') {
            $byName = self::findXlsxSheetEntryByNames($path, ['office', 'cheque detls', 'profit']);
            if ($byName) {
                return $byName;
            }
            return $sheets[min(2, count($sheets) - 1)]['entry'];
        }

        return self::findXlsxSheetEntryByNames($path, ['department', 'post master', 'ka '])
            ?? ($sheets[1]['entry'] ?? $sheets[0]['entry']);
    }

    private static function normalizeAgprMatrix(array $matrix): array
    {
        if (empty($matrix)) {
            return ['rows' => [], 'ignored_totals' => 0];
        }

        $trimRowRight = function (array $row): array {
            $last = count($row) - 1;
            while ($last >= 0 && trim((string) $row[$last]) === '') {
                $last--;
            }
            return array_slice($row, 0, $last + 1);
        };

        $headerIdx = null;
        $col = [];
        foreach (array_slice($matrix, 0, 5) as $rIdx => $row) {
            $joined = mb_strtolower(implode(' ', array_map(fn ($v) => trim((string) $v), $row)));
            if ((str_contains($joined, 'company') || str_contains($joined, 'token') || str_contains($joined, 'document'))
                && (str_contains($joined, 'cheque') || str_contains($joined, 'cost'))) {
                $headerIdx = $rIdx;
                $trimmedHeader = $trimRowRight($row);
                foreach ($trimmedHeader as $i => $rawH) {
                    $h = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $rawH)));
                    if (!isset($col['company']) && str_contains($h, 'company')) $col['company'] = $i;
                    elseif (!isset($col['token']) && str_contains($h, 'token')) $col['token'] = $i;
                    elseif (!isset($col['document']) && (str_contains($h, 'document') || str_contains($h, 'cheque #') || str_contains($h, 'cheque no'))) $col['document'] = $i;
                    elseif (!isset($col['date']) && str_contains($h, 'date')) $col['date'] = $i;
                    elseif (!isset($col['cheque_amount']) && str_contains($h, 'cheque') && str_contains($h, 'amount')) $col['cheque_amount'] = $i;
                    elseif (!isset($col['bill_amount']) && str_contains($h, 'bill') && str_contains($h, 'amount')) $col['bill_amount'] = $i;
                    elseif (!isset($col['cost_center']) && (str_contains($h, 'cost') || str_contains($h, 'ctr'))) $col['cost_center'] = $i;
                    elseif (!isset($col['department']) && str_contains($h, 'department')) $col['department'] = $i;
                    elseif (!isset($col['status']) && str_contains($h, 'status')) $col['status'] = $i;
                }
                if (!isset($col['company'], $col['token'], $col['document'], $col['date'], $col['cheque_amount'], $col['cost_center'], $col['department'])) {
                    throw ValidationException::withMessages([
                        'excel_file' => 'Column mismatch: Data from AGPR requires Company Name, Token Number, Document #., Cheque Date, Cheque Amount, Bill Amount, Cost Ctr, Department Name, STATUS.',
                    ]);
                }
                break;
            }
        }

        $startRow = $headerIdx !== null ? ($headerIdx + 1) : 0;
        if (empty($col)) {
            $col = [
                'company' => 0,
                'token' => 1,
                'document' => 2,
                'date' => 3,
                'cheque_amount' => 4,
                'bill_amount' => 5,
                'cost_center' => 6,
                'department' => 7,
                'status' => 8,
            ];
        }

        $rows = [];
        $ignoredTotals = 0;

        foreach (array_slice($matrix, $startRow) as $offset => $r) {
            $rowNum = $startRow + $offset + 1;
            if (count(array_filter($r, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }

            $leadText = mb_strtolower(implode(' ', array_slice($r, 0, 5)));
            if (preg_match('/\b(grand total|sub total|total)\b/', $leadText) && trim((string) ($r[$col['document'] ?? 2] ?? '')) === '') {
                $ignoredTotals++;
                continue;
            }

            $company = trim((string) ($r[$col['company'] ?? 0] ?? ''));
            $token = trim((string) ($r[$col['token'] ?? 1] ?? ''));
            $doc = trim((string) ($r[$col['document'] ?? 2] ?? ''));
            $rawDate = trim((string) ($r[$col['date'] ?? 3] ?? ''));
            $rawCheque = $r[$col['cheque_amount'] ?? 4] ?? 0;
            $rawBill = isset($col['bill_amount']) ? ($r[$col['bill_amount']] ?? '') : '';
            $costCenter = ChequeReconciliationService::cleanCostCenter((string) ($r[$col['cost_center'] ?? 6] ?? ''));
            $deptName = trim((string) ($r[$col['department'] ?? 7] ?? ''));
            $agprStatus = isset($col['status']) ? trim((string) ($r[$col['status']] ?? '')) : '';

            if ($company === '' && $doc === '') {
                continue;
            }

            $parsedDate = self::parseDate($rawDate) ?? Carbon::today();
            $chequeAmt = self::parseFlexibleNum($rawCheque);
            $billAmtStr = trim((string) $rawBill);
            $billAmt = $billAmtStr !== '' && $billAmtStr !== '-' ? self::parseFlexibleNum($billAmtStr) : null;

            $error = null;
            if ($company === '') $error = 'Company Name required';
            elseif ($doc === '') $error = 'Document #. required';
            elseif ($chequeAmt <= 0) $error = 'Cheque Amount must be > 0';

            $rows[] = [
                'row_num' => $rowNum,
                'company_name' => $company,
                'token_number' => $token,
                'document_number' => $doc,
                'cheque_date' => $parsedDate->toDateString(),
                'cheque_amount' => $chequeAmt,
                'bill_amount' => $billAmt,
                'cost_center' => $costCenter,
                'department_name' => $deptName,
                'agpr_status' => $agprStatus,
                'error' => $error,
            ];
        }

        return ['rows' => $rows, 'ignored_totals' => $ignoredTotals];
    }

    private static function parseFlexibleNum($val): float
    {
        $str = trim((string) ($val ?? ''));
        if ($str === '' || $str === '-' || $str === '--') return 0.0;
        $clean = str_replace([',', 'PKR', 'Rs.', 'Rs', ' '], '', $str);
        return is_numeric($clean) ? ChequeReconciliationService::roundRupee((float) $clean) : 0.0;
    }

    /**
     * Build a combined 2-sheet XLSX template matching exact Department Report + Company Profit formats.
     */
    public static function generateCombinedTemplate(): string
    {
        $sampleDate = Carbon::today()->format('Y-m-d');
        $sampleS1 = [
            (object) [
                'company_name' => 'Al-Madina Enterprises',
                'token_number' => '034757',
                'document_number' => '1500233013',
                'cheque_date' => Carbon::parse($sampleDate),
                'tax_mode' => 'gst_18_100',
                'sst_deduction_mode' => '100',
                'cheque_amount' => 20604,
                'bill_amount' => 26000,
                'gst_amount' => 3966,
                'itax_5_5_amount' => 1430,
                'sst_amount' => 0,
                'itax_15_amount' => 0,
                'xyz_commission' => 2060,
                'total_deduction' => 7456,
                'amount_to_paid_department' => 18544,
            ],
            (object) [
                'company_name' => 'Al-Mehran Gasoline',
                'token_number' => '034758',
                'document_number' => '1500233016',
                'cheque_date' => Carbon::parse($sampleDate),
                'tax_mode' => 'without_tax',
                'sst_deduction_mode' => '20',
                'cheque_amount' => 70000,
                'bill_amount' => 70000,
                'gst_amount' => 0,
                'itax_5_5_amount' => 0,
                'sst_amount' => 0,
                'itax_15_amount' => 0,
                'xyz_commission' => 7000,
                'total_deduction' => 7000,
                'amount_to_paid_department' => 63000,
            ],
        ];
        $sampleS2 = [
            (object) [
                'cost_center' => 'KA-8999',
                'department_name' => 'Post Master General (PMG)',
                'company_name' => 'Al-Madina Enterprises',
                'token_number' => '034757',
                'document_number' => '1500233013',
                'cheque_date' => Carbon::parse($sampleDate),
                'cheque_amount' => 20604,
                'bill_amount' => 26000,
                'sst_difference' => 0,
                'vendor_gst_difference' => 0,
                'other_commission' => 1030,
                'our_commission' => 1040,
                'ao_commission' => 206,
                'vendor_profit' => 1040,
                'other_comm_rate' => 5,
                'vendor_comm_rate' => 4,
                'ao_comm_rate' => 1,
            ],
        ];

        return self::generateFormattedCombinedReportXlsx($sampleS1, $sampleS2, [
            'cost_center' => 'KA 8999',
            'department_name' => 'Post Master General (PMG)',
            'online_fee_per_cheque' => 100,
            'previous_os_amount' => 0,
            'advance_amount' => 0,
            'cash_advance_entries' => [],
            'paid_amount' => 0,
        ]);
    }

    /**
     * Build a single-sheet XLSX workbook for generic list/summary exports.
     */
    public static function generateSingleSheetXlsx(string $sheetTitle, array $headers, array $rows): string
    {
        $safeTitle = preg_replace('/[:\\\\\/?*\[\]]/', ' ', mb_substr(trim($sheetTitle), 0, 31)) ?: 'Report';
        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_exp_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build Excel export.');
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $wbXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::esc($safeTitle) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/workbook.xml', $wbXml);
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildSheetXml($headers, $rows));
        $zip->close();

        return $tmpFile;
    }

    public static function parseUploadedSheet(UploadedFile $file, string $targetSheet = 'department_copy'): array
    {
        return self::parseUploadedSheetWithMeta($file, $targetSheet)['rows'];
    }

    /**
     * Parse uploaded .xlsx / .xls Excel file (supports exact Sheet 2 PMG Department Report & Sheet 3 Profit Report formats!).
     */
    public static function parseUploadedSheetWithMeta(UploadedFile $file, string $targetSheet = 'department_copy'): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls'], true)) {
            throw ValidationException::withMessages(['excel_file' => 'Please upload a valid .xlsx or .xls Excel file.']);
        }

        $preferredEntry = self::findBestSheetEntryForTarget($file->getRealPath(), $targetSheet);
        $matrix = AdvanceSpreadsheetService::readXlsxSheet($file->getRealPath(), $preferredEntry);

        if (count($matrix) < 2) {
            throw ValidationException::withMessages(['excel_file' => 'Uploaded Excel sheet contains no data rows.']);
        }

        // Locate true header row dynamically within first 10 rows (supports Sheet 2 R4 & Sheet 3 R3 banners!)
        $headerIdx = 0;
        foreach (array_slice($matrix, 0, 10) as $rIdx => $candidate) {
            $joined = mb_strtolower(implode(' ', array_map(fn ($v) => trim((string) $v), $candidate)));
            if (str_contains($joined, 'company') && (str_contains($joined, 'token') || str_contains($joined, 'document') || str_contains($joined, 'cheque'))) {
                $headerIdx = $rIdx;
                break;
            }
        }

        $header = array_map(fn ($v) => mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $v))), $matrix[$headerIdx]);
        $col = [];
        foreach ($header as $i => $h) {
            if ($h === '') {
                continue;
            }
            if (!isset($col['cost_center']) && (str_contains($h, 'cost cent') || str_contains($h, 'cost ctr'))) $col['cost_center'] = $i;
            elseif (!isset($col['department']) && str_contains($h, 'department name')) $col['department'] = $i;
            elseif (!isset($col['company']) && str_contains($h, 'company')) $col['company'] = $i;
            elseif (!isset($col['token']) && str_contains($h, 'token')) $col['token'] = $i;
            elseif (!isset($col['doc']) && (str_contains($h, 'cheque #') || str_contains($h, 'document'))) $col['doc'] = $i;
            elseif (!isset($col['date']) && str_contains($h, 'date')) $col['date'] = $i;
            elseif (!isset($col['cheque_amt']) && str_contains($h, 'cheque amount')) $col['cheque_amt'] = $i;
            elseif (!isset($col['bill_amt']) && str_contains($h, 'bill amount')) $col['bill_amt'] = $i;
            elseif (!isset($col['gst_diff']) && str_contains($h, 'gst difference')) $col['gst_diff'] = $i;
            elseif (!isset($col['sst_diff']) && str_contains($h, 'sst difference')) $col['sst_diff'] = $i;
            elseif (!isset($col['other_comm']) && str_contains($h, 'other comm')) $col['other_comm'] = $i;
            elseif (!isset($col['vendor_comm']) && str_contains($h, 'vendor comm')) $col['vendor_comm'] = $i;
            elseif (!isset($col['ao_comm']) && preg_match('/\bao\b/', $h)) $col['ao_comm'] = $i;
            elseif (!isset($col['vendor_profit']) && str_contains($h, 'profit')) $col['vendor_profit'] = $i;
            elseif (!isset($col['gst']) && (str_contains($h, '18%') || str_contains($h, 'gst'))) $col['gst'] = $i;
            elseif (!isset($col['itax55']) && str_contains($h, '5.5')) $col['itax55'] = $i;
            elseif (!isset($col['itax15']) && (str_contains($h, '15 % i') || str_contains($h, '15% i'))) $col['itax15'] = $i;
            elseif (!isset($col['sst']) && str_contains($h, '15% sst')) $col['sst'] = $i;
            elseif (!isset($col['comm']) && (str_contains($h, 'commission') || str_contains($h, 'commision'))) $col['comm'] = $i;
            elseif (!isset($col['ded']) && str_contains($h, 'total deduction')) $col['ded'] = $i;
            elseif (!isset($col['net']) && (str_contains($h, 'amount to be paid') || str_contains($h, 'net payable'))) $col['net'] = $i;
        }

        $isOfficeSheetFormat = $targetSheet === 'office_record' && (isset($col['sst_diff']) || isset($col['gst_diff']) || isset($col['vendor_profit']));
        $colOffset = isset($col['company']) && $col['company'] === 2 && !$isOfficeSheetFormat ? 1 : 0;

        $meta = ['cash_advance_entries' => []];
        $parsedRows = [];

        foreach (array_slice($matrix, $headerIdx + 1) as $idx => $r) {
            $rowNum = $headerIdx + $idx + 2;
            if (count(array_filter($r, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }

            $joinedRow = mb_strtolower(preg_replace('/\s+/', ' ', trim(implode(' ', array_map(fn ($v) => (string) $v, $r)))));
            // Skip Sheet 2 subheader row (e.g. "GST (20%) I.Tax 5.5% SST (80%) I.Tax")
            if (str_contains($joinedRow, 'gst (') && str_contains($joinedRow, 'i.tax') && trim((string) ($r[$col['doc'] ?? (3 + $colOffset)] ?? '')) === '') {
                continue;
            }
            if (preg_match('/\bgrand total\b/', $joinedRow)) {
                continue;
            }

            // Capture Sheet-2 footer rows ("TOTAL", "ONLINE", "BALANCE AMOUNT", "PREVIOUS O/S", "ADVANCE PAYMENT", "CASH ADVANCE PAYMENT", "PAID AMOUNT")
            $footerLabel = mb_strtoupper(preg_replace('/\s+/', ' ', trim((string) ($r[12] ?? ($r[11] ?? '')))));
            if (preg_match('/^(TOTAL|ONLINE|BALANCE AMOUNT|PREVIOUS O\/S|ADVANCE PAYMENT|CASH ADVANCE PAYMENT|PAID AMOUNT)$/', $footerLabel)
                && trim((string) ($r[$col['company'] ?? (1 + $colOffset)] ?? '')) === '') {
                $footerDateRaw = trim((string) ($r[11] ?? ''));
                $footerDate = $footerDateRaw !== '' ? (self::parseDate($footerDateRaw)?->toDateString()) : null;
                $footerAmtRaw = trim((string) ($r[14] ?? '0'));
                $footerAmt = self::parseFlexibleNum($footerAmtRaw);

                if ($footerLabel === 'PREVIOUS O/S') {
                    $meta['previous_os_amount'] = $footerAmt;
                    $meta['previous_os_date'] = $footerDate;
                } elseif ($footerLabel === 'CASH ADVANCE PAYMENT' && ($footerAmt > 0 || $footerDate)) {
                    $meta['cash_advance_entries'][] = ['amount' => $footerAmt, 'date' => $footerDate];
                } elseif ($footerLabel === 'PAID AMOUNT') {
                    $meta['paid_amount'] = $footerAmt;
                    $meta['paid_amount_date'] = $footerDate;
                }
                continue;
            }

            $company = trim((string) ($r[$col['company'] ?? ($isOfficeSheetFormat ? 3 : 1 + $colOffset)] ?? ''));
            $token = trim((string) ($r[$col['token'] ?? ($isOfficeSheetFormat ? 4 : 2 + $colOffset)] ?? ''));
            $doc = trim((string) ($r[$col['doc'] ?? ($isOfficeSheetFormat ? 5 : 3 + $colOffset)] ?? ''));
            $rawDate = trim((string) ($r[$col['date'] ?? ($isOfficeSheetFormat ? 6 : 4 + $colOffset)] ?? ''));
            $dateParsed = self::parseDate($rawDate) ?? Carbon::today();

            if ($company === '' || $doc === '') {
                continue;
            }

            $chequeAmt = self::parseNum($r[$col['cheque_amt'] ?? ($isOfficeSheetFormat ? 7 : 5 + $colOffset)] ?? 0, $rowNum, 'Cheque Amount');
            $billAmt = self::parseNum($r[$col['bill_amt'] ?? ($isOfficeSheetFormat ? 8 : 6 + $colOffset)] ?? 0, $rowNum, 'Bill Amount');

            if ($isOfficeSheetFormat) {
                $sstDiff = self::parseNum($r[$col['sst_diff'] ?? 9] ?? 0, $rowNum, 'SST Difference Amount');
                $gstDiff = self::parseNum($r[$col['gst_diff'] ?? 10] ?? 0, $rowNum, 'Vendor GST Difference');
                $otherComm = self::parseNum($r[$col['other_comm'] ?? 11] ?? 0, $rowNum, 'Other Commission');
                $vendorCommS2 = self::parseNum($r[$col['vendor_comm'] ?? 12] ?? 0, $rowNum, 'Vendor Commission');
                $aoComm = self::parseNum($r[$col['ao_comm'] ?? 13] ?? 0, $rowNum, 'AO 1%');
                $profitRaw = $r[$col['vendor_profit'] ?? 14] ?? null;
                $vendorProfit = ($profitRaw !== null && trim((string) $profitRaw) !== '')
                    ? self::parseNum($profitRaw, $rowNum, 'Vendor Total Profit')
                    : ChequeReconciliationService::roundRupee($sstDiff + $gstDiff + $vendorCommS2);

                $parsedRows[] = [
                    'cost_center' => trim((string) ($r[$col['cost_center'] ?? 1] ?? '')),
                    'department_name' => trim((string) ($r[$col['department'] ?? 2] ?? '')),
                    'company_name' => $company,
                    'token_number' => $token,
                    'document_number' => $doc,
                    'cheque_date' => $dateParsed->toDateString(),
                    'cheque_amount' => $chequeAmt,
                    'bill_amount' => $billAmt,
                    'sst_difference' => $sstDiff,
                    'vendor_gst_difference' => $gstDiff,
                    'other_commission' => $otherComm,
                    'our_commission' => $vendorCommS2,
                    'ao_commission' => $aoComm,
                    'vendor_profit' => $vendorProfit,
                    'other_comm_rate' => $chequeAmt > 0 ? round(($otherComm / $chequeAmt) * 100, 2) : 5.0,
                    'vendor_comm_rate' => $billAmt > 0 ? round(($vendorCommS2 / $billAmt) * 100, 2) : 4.0,
                    'ao_comm_rate' => $chequeAmt > 0 ? round(($aoComm / $chequeAmt) * 100, 2) : 1.0,
                    'gst_amount' => 0,
                    'itax_5_5_amount' => 0,
                    'itax_15_amount' => 0,
                    'sst_amount' => 0,
                    'xyz_commission' => 0,
                    'total_deduction' => 0,
                    'amount_to_paid_department' => 0,
                ];
                continue;
            }

            $gst = self::parseNum($r[$col['gst'] ?? 7 + $colOffset] ?? 0, $rowNum, '18% GST');
            $itax55 = self::parseNum($r[$col['itax55'] ?? 8 + $colOffset] ?? 0, $rowNum, '5.5% I.Tax');
            $sst = self::parseNum($r[$col['sst'] ?? 9 + $colOffset] ?? 0, $rowNum, '15% SST');
            $itax15 = self::parseNum($r[$col['itax15'] ?? 10 + $colOffset] ?? 0, $rowNum, '15% I.Tax');
            $comm = self::parseNum($r[$col['comm'] ?? 11 + $colOffset] ?? 0, $rowNum, 'Contractor Commission');

            $totalDedRaw = $r[$col['ded'] ?? 12 + $colOffset] ?? null;
            $totalDed = ($totalDedRaw !== null && trim((string) $totalDedRaw) !== '')
                ? self::parseNum($totalDedRaw, $rowNum, 'Total Deduction')
                : ChequeReconciliationService::roundRupee($gst + $itax55 + $sst + $itax15 + $comm);

            $netRaw = $r[$col['net'] ?? 13 + $colOffset] ?? null;
            $net = ($netRaw !== null && trim((string) $netRaw) !== '')
                ? self::parseNum($netRaw, $rowNum, 'Amount to be Paid')
                : ChequeReconciliationService::roundRupee(max(0, $billAmt - $totalDed));

            $mode = ChequeReconciliationService::inferModeFromKnownPair($billAmt, $chequeAmt, null);
            $calc = ChequeReconciliationService::calculateRowFormulas($chequeAmt, $billAmt, $mode);

            $parsedRows[] = array_merge($calc, [
                'company_name' => $company,
                'token_number' => $token,
                'document_number' => $doc,
                'cheque_date' => $dateParsed->toDateString(),
                'cheque_amount' => $chequeAmt,
                'bill_amount' => $billAmt,
                'gst_amount' => $gst,
                'itax_5_5_amount' => $itax55,
                'itax_15_amount' => $itax15,
                'sst_amount' => $sst,
                'xyz_commission' => $comm,
                'total_deduction' => $totalDed,
                'amount_to_paid_department' => $net,
            ]);
        }

        return ['rows' => $parsedRows, 'meta' => $meta];
    }

    /**
     * Exact Excel Format 1: Department Report matching reference Sheet 2 ("KA 8999 - Post Master Gene (34)").
     */
    public static function generateDepartmentReportXlsx(iterable $sheet1Items, array $meta = []): string
    {
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $tabTitle = trim(($cc !== '' ? $cc . ' - ' : '') . $dn);
        $safeTab = preg_replace('/[:\\\\\/?*\[\]]/', ' ', mb_substr($tabTitle, 0, 31)) ?: 'Department Report';

        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_dept_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build Department Report Excel.');
        }

        $zip->addFromString('[Content_Types].xml', self::singleContentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::singleWorkbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::singleWorkbookXml($safeTab));
        $zip->addFromString('xl/styles.xml', self::reportStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildDepartmentReportSheetXml($sheet1Items, $meta));
        $zip->close();

        return $tmpFile;
    }

    /**
     * Exact Excel Format 2: Our Company Profit Report matching reference Sheet 3 ("Cheque Detls from 1st Jul 25").
     */
    public static function generateCompanyProfitReportXlsx(iterable $sheet2Items): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_profit_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build Company Profit Report Excel.');
        }

        $zip->addFromString('[Content_Types].xml', self::singleContentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::singleWorkbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::singleWorkbookXml('Company Profit Report'));
        $zip->addFromString('xl/styles.xml', self::reportStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildCompanyProfitReportSheetXml($sheet2Items));
        $zip->close();

        return $tmpFile;
    }

    /**
     * Combined 2-Sheet Workbook containing exact formatted Department Report + Company Profit Report.
     */
    public static function generateFormattedCombinedReportXlsx(iterable $sheet1Items, iterable $sheet2Items, array $meta = []): string
    {
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $tab1 = preg_replace('/[:\\\\\/?*\[\]]/', ' ', mb_substr(trim(($cc !== '' ? $cc . ' - ' : '') . $dn), 0, 31)) ?: 'Department Report';
        $tab2 = 'Our Company Profit Report';

        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_fmt_comb_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build combined Excel report.');
        }

        $wbXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . self::esc($tab1) . '" sheetId="1" r:id="rId1"/>'
            . '<sheet name="' . self::esc($tab2) . '" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', $wbXml);
        $zip->addFromString('xl/styles.xml', self::reportStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildDepartmentReportSheetXml($sheet1Items, $meta));
        $zip->addFromString('xl/worksheets/sheet2.xml', self::buildCompanyProfitReportSheetXml($sheet2Items));
        $zip->close();

        return $tmpFile;
    }

    /**
     * Backward-compatible combined 2-sheet XLSX for raw indexed rows (used by BackupDocumentPackageService).
     */
    public static function generateCombinedReportXlsx(array $sheet1Rows, array $sheet2Rows): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_comb_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build combined 2-sheet report.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildSheetXml(self::HEADERS, $sheet1Rows));
        $zip->addFromString('xl/worksheets/sheet2.xml', self::buildSheetXml(self::OFFICE_RECORD_HEADERS, $sheet2Rows));
        $zip->close();

        return $tmpFile;
    }

    private static function buildDepartmentReportSheetXml(iterable $sheet1Items, array $meta): string
    {
        $items = [];
        foreach ($sheet1Items as $item) {
            $items[] = $item;
        }
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $subBanner = trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn);

        $rowsXml = [];
        $merges = [
            'B2:O2', 'B3:O3',
            'B4:B5', 'C4:C5', 'D4:D5', 'E4:E5', 'F4:F5', 'G4:G5', 'H4:H5', 'I4:I5', 'J4:J5', 'K4:K5', 'L4:L5', 'M4:M5', 'N4:N5', 'O4:O5',
            'Q4:Q5', 'R4:S4', 'T4:T5', 'U4:U5', 'V4:V5', 'W4:X4', 'Y4:Y5', 'Z4:Z5', 'AA4:AA5', 'AB4:AB5', 'AC4:AC5',
        ];

        $rowsXml[] = '<row r="2" ht="28" customHeight="1">' . self::cStr('B2', 'CHEQUE DETAILS', 1) . '</row>';
        $rowsXml[] = '<row r="3" ht="28" customHeight="1">' . self::cStr('B3', $subBanner, 1) . '</row>';

        $h4Cols = [
            1 => 'S.#.',
            2 => 'Company Name',
            3 => 'Token #.',
            4 => 'Cheque #. / Document #.',
            5 => 'Cheque Date',
            6 => 'Cheque Amount',
            7 => 'Bill Amount',
            8 => '18% GST Amount',
            9 => '5.5% I.Tax Amount',
            10 => '15% SST Amount',
            11 => '15 % I.Tax Amount',
            12 => 'Contractor Commission',
            13 => 'Total Deduction Amount',
            14 => 'Amount to be Paid Department',
            16 => '18% GST Amount',
            17 => 'AGPR Deducted for Purchased Items',
            18 => '',
            19 => 'GST Difference Amount',
            20 => '15% SST Amount',
            21 => '15 % I.Tax Amount',
            22 => 'AGPR Deducted for Repaired Items',
            23 => '',
            24 => 'SST Difference Amount',
            25 => 'Contractor Commission ',
            26 => 'Total Deduction Amount',
            27 => 'Amount to be Paid Department',
            28 => 'Cheque Amount',
        ];
        $r4 = '<row r="4" ht="24" customHeight="1">';
        foreach ($h4Cols as $ci => $txt) {
            $r4 .= self::cStr(self::colLetter($ci) . '4', $txt, 2);
        }
        $rowsXml[] = $r4 . '</row>';

        $h5Cols = [
            1 => '', 2 => '', 3 => '', 4 => '', 5 => '', 6 => '', 7 => '', 8 => '',
            9 => '', 10 => '', 11 => '', 12 => '', 13 => '', 14 => '',
            16 => '',
            17 => 'GST (20%)',
            18 => "I.Tax \n5.5%",
            19 => '', 20 => '', 21 => '',
            22 => 'SST (80%)',
            23 => 'I.Tax',
            24 => '', 25 => '', 26 => '', 27 => '', 28 => '',
        ];
        $r5 = '<row r="5" ht="24" customHeight="1">';
        foreach ($h5Cols as $ci => $txt) {
            $r5 .= self::cStr(self::colLetter($ci) . '5', $txt, 2);
        }
        $rowsXml[] = $r5 . '</row>';

        $rNum = 5;
        $firstDataRow = 6;
        $sumO = 0.0;
        $sumAB = 0.0;

        foreach ($items as $idx => $c) {
            $rNum++;
            $comp = (string) ($c->company_name ?? '');
            $tok = (string) ($c->token_number ?? '');
            $doc = (string) ($c->document_number ?? '');
            $dateStr = $c->cheque_date instanceof Carbon ? $c->cheque_date->format('Y-m-d') : (string) ($c->cheque_date ?? '');
            $serialDate = self::toExcelSerialDate($dateStr);
            $chqAmt = (float) ($c->cheque_amount ?? 0);
            $billAmt = (float) ($c->bill_amount ?? 0);
            $gstAmt = (float) ($c->gst_amount ?? 0);
            $it55 = (float) ($c->itax_5_5_amount ?? 0);
            $sstAmt = (float) ($c->sst_amount ?? 0);
            $it15 = (float) ($c->itax_15_amount ?? 0);
            $comm = (float) ($c->xyz_commission ?? 0);
            $totDed = (float) ($c->total_deduction ?? 0);
            $netPaid = (float) ($c->amount_to_paid_department ?? 0);

            $mode = ChequeReconciliationService::normalizeTaxMode((string) ($c->tax_mode ?? 'without_tax'));
            $isGst = str_starts_with($mode, 'gst_18') || ($gstAmt > 0 && $sstAmt <= 0);
            $isSst = str_starts_with($mode, 'sst_15') || ($sstAmt > 0 && $gstAmt <= 0);
            $dedPct = str_ends_with($mode, '_100') ? 100 : (str_ends_with($mode, '_80') ? 80 : 20);
            if ($mode === 'without_tax' && $isGst) {
                $dedPct = 20;
            }
            if ($mode === 'without_tax' && $isSst) {
                $dedPct = 80;
            }
            if (in_array((string) ($c->sst_deduction_mode ?? ''), ['20', '80', '100'], true)) {
                $dedPct = (int) $c->sst_deduction_mode;
            }

            $sumO += $netPaid;

            $cells = '';
            $cells .= self::cNum("B{$rNum}", $idx + 1, 4);
            $cells .= self::cStr("C{$rNum}", $comp, 3);
            $cells .= self::cStr("D{$rNum}", $tok, 4);
            $cells .= self::cStr("E{$rNum}", $doc, 4);
            $cells .= $serialDate !== null ? self::cNum("F{$rNum}", $serialDate, 5) : self::cStr("F{$rNum}", $dateStr, 4);
            $cells .= self::cNum("G{$rNum}", $chqAmt, 6);
            $cells .= self::cNum("H{$rNum}", $billAmt, 6);

            if ($isGst) {
                $cells .= self::cFormula("I{$rNum}", "H{$rNum}/118%*18%", $gstAmt, 6);
                $cells .= self::cFormula("J{$rNum}", "H{$rNum}/100*5.5", $it55, 6);
                $cells .= self::cStr("K{$rNum}", '-', 4);
                $cells .= self::cStr("L{$rNum}", '-', 4);
            } elseif ($isSst) {
                $cells .= self::cNum("I{$rNum}", 0, 6);
                $cells .= self::cNum("J{$rNum}", 0, 6);
                $cells .= self::cFormula("K{$rNum}", "H{$rNum}/115%*15%", $sstAmt, 6);
                $cells .= self::cFormula("L{$rNum}", "H{$rNum}/100*15", $it15, 6);
            } else {
                $cells .= self::cNum("I{$rNum}", 0, 6);
                $cells .= self::cNum("J{$rNum}", 0, 6);
                $cells .= self::cNum("K{$rNum}", 0, 6);
                $cells .= self::cNum("L{$rNum}", 0, 6);
            }

            $cells .= self::cFormula("M{$rNum}", "G{$rNum}/100*10", $comm, 6);
            $cells .= self::cFormula("N{$rNum}", "SUM(I{$rNum}:M{$rNum})", $totDed, 6);
            $cells .= self::cFormula("O{$rNum}", "H{$rNum}-N{$rNum}", $netPaid, 6);

            // AGPR / Our Company Comparison columns (Q..AC)
            $agprGst = $isGst ? ChequeReconciliationService::roundRupee($gstAmt * ($dedPct / 100)) : 0.0;
            $gstDiff = $isGst ? ChequeReconciliationService::roundRupee($gstAmt - $agprGst) : 0.0;
            $agprSst = $isSst ? ChequeReconciliationService::roundRupee($sstAmt * ($dedPct / 100)) : 0.0;
            $sstDiff = $isSst ? ChequeReconciliationService::roundRupee($sstAmt - $agprSst) : 0.0;
            $zComm8 = ChequeReconciliationService::roundRupee($billAmt * 0.08);

            if ($isGst) {
                $cells .= self::cFormula("Q{$rNum}", "H{$rNum}/118%*18%", $gstAmt, 6);
                $rFormula = $dedPct === 100 ? "Q{$rNum}" : "Q{$rNum}/100*{$dedPct}";
                $cells .= self::cFormula("R{$rNum}", $rFormula, $agprGst, 6);
                $cells .= self::cFormula("S{$rNum}", "H{$rNum}/100*5.5", $it55, 6);
                $cells .= self::cFormula("T{$rNum}", "Q{$rNum}-R{$rNum}", $gstDiff, 6);
                $cells .= self::cStr("U{$rNum}", '-', 4) . self::cStr("V{$rNum}", '-', 4) . self::cStr("W{$rNum}", '-', 4) . self::cStr("X{$rNum}", '-', 4) . self::cStr("Y{$rNum}", '-', 4);
                $aaVal = ChequeReconciliationService::roundRupee($it55 + $gstDiff + $zComm8 + $agprGst);
                $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
                $acVal = ChequeReconciliationService::roundRupee($billAmt - $agprGst - $it55);
                $cells .= self::cFormula("Z{$rNum}", "H{$rNum}/100*8", $zComm8, 6);
                $cells .= self::cFormula("AA{$rNum}", "S{$rNum}+T{$rNum}+Z{$rNum}+R{$rNum}", $aaVal, 6);
                $cells .= self::cFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $abVal, 7);
                $cells .= self::cFormula("AC{$rNum}", "H{$rNum}-R{$rNum}-S{$rNum}", $acVal, 8);
            } elseif ($isSst) {
                $cells .= self::cStr("Q{$rNum}", '-', 4) . self::cStr("R{$rNum}", '-', 4) . self::cStr("S{$rNum}", '-', 4) . self::cStr("T{$rNum}", '-', 4);
                $cells .= self::cFormula("U{$rNum}", "H{$rNum}/115%*15%", $sstAmt, 6);
                $cells .= self::cFormula("V{$rNum}", "H{$rNum}/100*15", $it15, 6);
                $wFormula = $dedPct === 100 ? "U{$rNum}" : "U{$rNum}/100*{$dedPct}";
                $cells .= self::cFormula("W{$rNum}", $wFormula, $agprSst, 6);
                $cells .= self::cFormula("X{$rNum}", "V{$rNum}", $it15, 6);
                $cells .= self::cFormula("Y{$rNum}", "U{$rNum}-W{$rNum}", $sstDiff, 6);
                $aaVal = ChequeReconciliationService::roundRupee($it15 + $sstDiff + $zComm8 + $agprSst);
                $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
                $acVal = ChequeReconciliationService::roundRupee($billAmt - $agprSst - $it15);
                $cells .= self::cFormula("Z{$rNum}", "H{$rNum}/100*8", $zComm8, 6);
                $cells .= self::cFormula("AA{$rNum}", "X{$rNum}+Y{$rNum}+Z{$rNum}+W{$rNum}", $aaVal, 6);
                $cells .= self::cFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $abVal, 7);
                $cells .= self::cFormula("AC{$rNum}", "H{$rNum}-W{$rNum}-X{$rNum}", $acVal, 8);
            } else {
                $cells .= self::cStr("Q{$rNum}", '-', 4) . self::cStr("R{$rNum}", '-', 4) . self::cStr("S{$rNum}", '-', 4) . self::cStr("T{$rNum}", '-', 4);
                $cells .= self::cStr("U{$rNum}", '-', 4) . self::cStr("V{$rNum}", '-', 4) . self::cStr("W{$rNum}", '-', 4) . self::cStr("X{$rNum}", '-', 4) . self::cStr("Y{$rNum}", '-', 4);
                $aaVal = $zComm8;
                $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
                $acVal = $billAmt;
                $cells .= self::cFormula("Z{$rNum}", "H{$rNum}/100*8", $zComm8, 6);
                $cells .= self::cFormula("AA{$rNum}", "Z{$rNum}", $aaVal, 6);
                $cells .= self::cFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $abVal, 7);
                $cells .= self::cFormula("AC{$rNum}", "H{$rNum}", $acVal, 8);
            }

            $sumAB += $abVal;
            $rowsXml[] = '<row r="' . $rNum . '" ht="21" customHeight="1">' . $cells . '</row>';
        }

        $lastDataRow = max($firstDataRow, $rNum);

        // Footer summary rows matching Sheet 2 L11:O21 + AB12
        $rTot = $rNum + 1;
        $merges[] = "M{$rTot}:N{$rTot}";
        $oTotExpr = count($items) > 0 ? "SUM(O{$firstDataRow}:O{$lastDataRow})" : '0';
        $rowsXml[] = '<row r="' . $rTot . '">'
            . self::cStr("M{$rTot}", 'TOTAL', 9) . self::cStr("N{$rTot}", '', 9)
            . self::cFormula("O{$rTot}", $oTotExpr, $sumO, 10)
            . '</row>';

        $rOnline = $rTot + 1;
        $merges[] = "M{$rOnline}:N{$rOnline}";
        $onlineFeePer = (float) ($meta['online_fee_per_cheque'] ?? 100);
        $onlineVal = ChequeReconciliationService::roundRupee(count($items) * $onlineFeePer);
        $abSumExpr = count($items) > 0 ? "SUM(AB{$firstDataRow}:AB{$lastDataRow})" : '0';
        $rowsXml[] = '<row r="' . $rOnline . '">'
            . self::cStr("M{$rOnline}", 'ONLINE', 9) . self::cStr("N{$rOnline}", '', 9)
            . self::cNum("O{$rOnline}", $onlineVal, 10)
            . self::cFormula("AB{$rOnline}", $abSumExpr, $sumAB, 10)
            . '</row>';

        $rBal1 = $rOnline + 1;
        $merges[] = "M{$rBal1}:N{$rBal1}";
        $bal1Val = ChequeReconciliationService::roundRupee($sumO - $onlineVal);
        $rowsXml[] = '<row r="' . $rBal1 . '">'
            . self::cStr("M{$rBal1}", 'BALANCE AMOUNT', 9) . self::cStr("N{$rBal1}", '', 9)
            . self::cFormula("O{$rBal1}", "O{$rTot}-O{$rOnline}", $bal1Val, 10)
            . '</row>';

        $curRow = $rBal1;
        $dedRefs = [];
        $runningBal = $bal1Val;

        $prevOs = (float) ($meta['previous_os_amount'] ?? 0);
        $prevOsDate = $meta['previous_os_date'] ?? null;
        $curRow++;
        $merges[] = "M{$curRow}:N{$curRow}";
        $cPrevDate = $prevOsDate ? (($sd = self::toExcelSerialDate((string) $prevOsDate)) !== null ? self::cNum("L{$curRow}", $sd, 11) : self::cStr("L{$curRow}", (string) $prevOsDate, 11)) : '';
        $rowsXml[] = '<row r="' . $curRow . '">'
            . $cPrevDate
            . self::cStr("M{$curRow}", 'PREVIOUS O/S', 9) . self::cStr("N{$curRow}", '', 9)
            . self::cNum("O{$curRow}", $prevOs, 10)
            . '</row>';
        $dedRefs[] = "O{$curRow}";
        $runningBal -= $prevOs;

        $advAmt = (float) ($meta['advance_amount'] ?? 0);
        $advDate = $meta['advance_date'] ?? null;
        $curRow++;
        $merges[] = "M{$curRow}:N{$curRow}";
        $cAdvDate = $advDate ? (($sd = self::toExcelSerialDate((string) $advDate)) !== null ? self::cNum("L{$curRow}", $sd, 11) : self::cStr("L{$curRow}", (string) $advDate, 11)) : '';
        $rowsXml[] = '<row r="' . $curRow . '">'
            . $cAdvDate
            . self::cStr("M{$curRow}", 'ADVANCE PAYMENT', 9) . self::cStr("N{$curRow}", '', 9)
            . self::cNum("O{$curRow}", $advAmt, 10)
            . '</row>';
        $dedRefs[] = "O{$curRow}";
        $runningBal -= $advAmt;

        $cashEntries = !empty($meta['cash_advance_entries']) && is_array($meta['cash_advance_entries'])
            ? $meta['cash_advance_entries']
            : [['amount' => 0, 'date' => null]];

        foreach ($cashEntries as $ca) {
            $caAmt = (float) ($ca['amount'] ?? 0);
            $caDate = $ca['date'] ?? null;
            $curRow++;
            $merges[] = "M{$curRow}:N{$curRow}";
            $cCaDate = $caDate ? (($sd = self::toExcelSerialDate((string) $caDate)) !== null ? self::cNum("L{$curRow}", $sd, 11) : self::cStr("L{$curRow}", (string) $caDate, 11)) : '';
            $rowsXml[] = '<row r="' . $curRow . '">'
                . $cCaDate
                . self::cStr("M{$curRow}", 'CASH ADVANCE PAYMENT', 9) . self::cStr("N{$curRow}", '', 9)
                . self::cNum("O{$curRow}", $caAmt, 10)
                . '</row>';
            $dedRefs[] = "O{$curRow}";
            $runningBal -= $caAmt;
        }

        $rBal2 = $curRow + 1;
        $merges[] = "M{$rBal2}:N{$rBal2}";
        $bal2Formula = "O{$rBal1}-" . implode('-', $dedRefs);
        $bal2Val = ChequeReconciliationService::roundRupee($runningBal);
        $rowsXml[] = '<row r="' . $rBal2 . '">'
            . self::cStr("M{$rBal2}", 'BALANCE AMOUNT', 9) . self::cStr("N{$rBal2}", '', 9)
            . self::cFormula("O{$rBal2}", $bal2Formula, $bal2Val, 10)
            . '</row>';

        $rPaid = $rBal2 + 1;
        $merges[] = "M{$rPaid}:N{$rPaid}";
        $paidAmt = (float) ($meta['paid_amount'] ?? 0);
        $rowsXml[] = '<row r="' . $rPaid . '">'
            . self::cStr("M{$rPaid}", 'PAID AMOUNT', 9) . self::cStr("N{$rPaid}", '', 9)
            . self::cNum("O{$rPaid}", $paidAmt, 10)
            . '</row>';

        $rBal3 = $rPaid + 1;
        $merges[] = "M{$rBal3}:N{$rBal3}";
        $paidDate = $meta['paid_amount_date'] ?? null;
        $cPaidDate = $paidDate ? (($sd = self::toExcelSerialDate((string) $paidDate)) !== null ? self::cNum("L{$rBal3}", $sd, 11) : self::cStr("L{$rBal3}", (string) $paidDate, 11)) : '';
        $bal3Val = ChequeReconciliationService::roundRupee($bal2Val - $paidAmt);
        $rowsXml[] = '<row r="' . $rBal3 . '">'
            . $cPaidDate
            . self::cStr("M{$rBal3}", 'BALANCE AMOUNT', 9) . self::cStr("N{$rBal3}", '', 9)
            . self::cFormula("O{$rBal3}", "O{$rBal2}-O{$rPaid}", $bal3Val, 10)
            . '</row>';

        $colsXml = '<cols>'
            . '<col min="2" max="2" width="6" customWidth="1"/>'
            . '<col min="3" max="3" width="25" customWidth="1"/>'
            . '<col min="4" max="4" width="12" customWidth="1"/>'
            . '<col min="5" max="5" width="18" customWidth="1"/>'
            . '<col min="6" max="6" width="13" customWidth="1"/>'
            . '<col min="7" max="15" width="14" customWidth="1"/>'
            . '<col min="16" max="16" width="4" customWidth="1"/>'
            . '<col min="17" max="29" width="14" customWidth="1"/>'
            . '</cols>';

        $mergeXml = '<mergeCells count="' . count($merges) . '">'
            . implode('', array_map(fn ($m) => '<mergeCell ref="' . $m . '"/>', $merges))
            . '</mergeCells>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . implode('', $rowsXml) . '</sheetData>'
            . $mergeXml
            . '</worksheet>';
    }

    private static function buildCompanyProfitReportSheetXml(iterable $sheet2Items): string
    {
        $items = [];
        foreach ($sheet2Items as $item) {
            $items[] = $item;
        }

        $rowsXml = [];
        $merges = ['A1:O1'];
        for ($c = 0; $c < 15; $c++) {
            $col = self::colLetter($c);
            $merges[] = "{$col}3:{$col}4";
        }

        $rowsXml[] = '<row r="1" ht="26" customHeight="1">' . self::cStr('A1', 'CHEQUE DETAILS', 12) . '</row>';

        $headers = [
            0 => ['S.#.', 13],
            1 => ['Cost Center', 13],
            2 => ['Department Name', 13],
            3 => ['Company Name', 13],
            4 => ['Token Number', 13],
            5 => ['Document #.', 13],
            6 => ['Cheque Date', 13],
            7 => ['Cheque Amount', 13],
            8 => ['Bill Amount', 13],
            9 => ['SST Difference Amount', 14],
            10 => ["Vendor\nGST Difference", 14],
            11 => ["Other\nCommission", 14],
            12 => ["Vendor\nCommission", 14],
            13 => ["AO\n1%", 15],
            14 => ["Vendor\nTotal Profit", 15],
        ];

        $r3 = '<row r="3" ht="22" customHeight="1">';
        $r4 = '<row r="4" ht="22" customHeight="1">';
        foreach ($headers as $ci => [$txt, $styleIdx]) {
            $col = self::colLetter($ci);
            $r3 .= self::cStr("{$col}3", $txt, $styleIdx);
            $r4 .= self::cStr("{$col}4", '', $styleIdx);
        }
        $rowsXml[] = $r3 . '</row>';
        $rowsXml[] = $r4 . '</row>';

        $rNum = 4;
        $firstDataRow = 5;
        $sums = ['H' => 0.0, 'I' => 0.0, 'J' => 0.0, 'K' => 0.0, 'L' => 0.0, 'M' => 0.0, 'N' => 0.0, 'O' => 0.0];

        foreach ($items as $idx => $c) {
            $rNum++;
            $cc = (string) ($c->cost_center ?: ($c->batch?->cost_center ?? '-'));
            $dn = (string) ($c->department_name ?: ($c->batch?->department_name ?? '-'));
            $comp = (string) ($c->company_name ?? '-');
            $tok = (string) ($c->token_number ?? '-');
            $doc = (string) ($c->document_number ?? '-');
            $dateStr = $c->cheque_date instanceof Carbon ? $c->cheque_date->format('Y-m-d') : (string) ($c->cheque_date ?? '');
            $serialDate = self::toExcelSerialDate($dateStr);

            $chqAmt = (float) ($c->cheque_amount ?? 0);
            $billAmt = (float) ($c->bill_amount ?? 0);
            $sstDiff = (float) ($c->sst_difference ?? 0);
            $gstDiff = (float) ($c->vendor_gst_difference ?? 0);
            $otherComm = (float) ($c->other_commission ?? 0);
            $vendorComm = (float) ($c->our_commission ?? 0);
            $aoComm = (float) ($c->ao_commission ?? 0);
            $profit = (float) ($c->vendor_profit ?? ($sstDiff + $gstDiff + $vendorComm));

            $oRate = (float) ($c->other_comm_rate ?? 5);
            $vRate = (float) ($c->vendor_comm_rate ?? 4);
            $aRate = (float) ($c->ao_comm_rate ?? 1);

            $sums['H'] += $chqAmt;
            $sums['I'] += $billAmt;
            $sums['J'] += $sstDiff;
            $sums['K'] += $gstDiff;
            $sums['L'] += $otherComm;
            $sums['M'] += $vendorComm;
            $sums['N'] += $aoComm;
            $sums['O'] += $profit;

            $cells = '';
            $cells .= self::cNum("A{$rNum}", $idx + 1, 16);
            $cells .= self::cStr("B{$rNum}", $cc, 16);
            $cells .= self::cStr("C{$rNum}", $dn, 17);
            $cells .= self::cStr("D{$rNum}", $comp, 17);
            $cells .= self::cStr("E{$rNum}", $tok, 16);
            $cells .= self::cStr("F{$rNum}", $doc, 16);
            $cells .= $serialDate !== null ? self::cNum("G{$rNum}", $serialDate, 18) : self::cStr("G{$rNum}", $dateStr, 16);
            $cells .= self::cNum("H{$rNum}", $chqAmt, 19);
            $cells .= self::cNum("I{$rNum}", $billAmt, 19);
            $cells .= self::cNum("J{$rNum}", $sstDiff, 19);
            $cells .= self::cNum("K{$rNum}", $gstDiff, 19);
            $cells .= abs(round($otherComm) - round($chqAmt * ($oRate / 100))) <= 1
                ? self::cFormula("L{$rNum}", "H{$rNum}/100*{$oRate}", $otherComm, 19)
                : self::cNum("L{$rNum}", $otherComm, 19);
            $cells .= abs(round($vendorComm) - round($billAmt * ($vRate / 100))) <= 1
                ? self::cFormula("M{$rNum}", "I{$rNum}/100*{$vRate}", $vendorComm, 19)
                : self::cNum("M{$rNum}", $vendorComm, 19);
            $cells .= abs(round($aoComm) - round($chqAmt * ($aRate / 100))) <= 1
                ? self::cFormula("N{$rNum}", "H{$rNum}/100*{$aRate}", $aoComm, 19)
                : self::cNum("N{$rNum}", $aoComm, 19);
            $cells .= self::cFormula("O{$rNum}", "J{$rNum}+K{$rNum}+M{$rNum}", $profit, 19);

            $rowsXml[] = '<row r="' . $rNum . '" ht="21" customHeight="1">' . $cells . '</row>';
        }

        $lastDataRow = max($firstDataRow, $rNum);
        $gtRow = $rNum + 1;
        $merges[] = "E{$gtRow}:G{$gtRow}";
        $gtCells = self::cStr("A{$gtRow}", '', 20) . self::cStr("B{$gtRow}", '', 20) . self::cStr("C{$gtRow}", '', 20)
            . self::cStr("D{$gtRow}", '', 20) . self::cStr("E{$gtRow}", 'Grand Total', 20)
            . self::cStr("F{$gtRow}", '', 20) . self::cStr("G{$gtRow}", '', 20);
        foreach (['H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'] as $colLetter) {
            $expr = count($items) > 0 ? "SUM({$colLetter}{$firstDataRow}:{$colLetter}{$lastDataRow})" : '0';
            $gtCells .= self::cFormula("{$colLetter}{$gtRow}", $expr, ChequeReconciliationService::roundRupee($sums[$colLetter]), 21);
        }
        $rowsXml[] = '<row r="' . $gtRow . '" ht="24" customHeight="1">' . $gtCells . '</row>';

        $colsXml = '<cols>'
            . '<col min="1" max="1" width="6" customWidth="1"/>'
            . '<col min="2" max="2" width="13" customWidth="1"/>'
            . '<col min="3" max="3" width="27" customWidth="1"/>'
            . '<col min="4" max="4" width="25" customWidth="1"/>'
            . '<col min="5" max="5" width="13" customWidth="1"/>'
            . '<col min="6" max="6" width="16" customWidth="1"/>'
            . '<col min="7" max="7" width="13" customWidth="1"/>'
            . '<col min="8" max="15" width="16" customWidth="1"/>'
            . '</cols>';

        $mergeXml = '<mergeCells count="' . count($merges) . '">'
            . implode('', array_map(fn ($m) => '<mergeCell ref="' . $m . '"/>', $merges))
            . '</mergeCells>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . implode('', $rowsXml) . '</sheetData>'
            . $mergeXml
            . '</worksheet>';
    }

    private static function toExcelSerialDate(string $raw): ?int
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        try {
            $dt = Carbon::parse($raw)->startOfDay();
            $base = Carbon::create(1899, 12, 30, 0, 0, 0);
            return (int) $base->diffInDays($dt, false);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function cStr(string $ref, string $val, int $styleIdx): string
    {
        return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIdx . '"><is><t>' . self::esc($val) . '</t></is></c>';
    }

    private static function cNum(string $ref, int|float $val, int $styleIdx): string
    {
        return '<c r="' . $ref . '" s="' . $styleIdx . '"><v>' . $val . '</v></c>';
    }

    private static function cFormula(string $ref, string $formula, int|float $cachedVal, int $styleIdx): string
    {
        return '<c r="' . $ref . '" s="' . $styleIdx . '"><f>' . self::esc($formula) . '</f><v>' . $cachedVal . '</v></c>';
    }

    private static function parseDate(string $raw): ?Carbon
    {
        $raw = trim($raw);
        if ($raw === '') return Carbon::today();
        if (is_numeric($raw) && (float) $raw > 20000) {
            return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $raw));
        }
        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{2})$/', $raw, $m)) {
            $p1 = (int) $m[1];
            $p2 = (int) $m[2];
            $yr = 2000 + (int) $m[3];
            [$day, $mon] = ($p2 > 12 && $p1 <= 12) ? [$p2, $p1] : [$p1, $p2];
            if (checkdate($mon, $day, $yr)) {
                return Carbon::createFromDate($yr, $mon, $day);
            }
        }
        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})$/', $raw, $m)) {
            $p1 = (int) $m[1];
            $p2 = (int) $m[2];
            $yr = (int) $m[3];
            [$day, $mon] = ($p2 > 12 && $p1 <= 12) ? [$p2, $p1] : [$p1, $p2];
            if (checkdate($mon, $day, $yr)) {
                return Carbon::createFromDate($yr, $mon, $day);
            }
        }
        try {
            return Carbon::parse($raw);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function parseNum($val, int $rowNum, string $label): float
    {
        $str = trim((string) ($val ?? ''));
        if ($str === '' || $str === '-' || $str === '--') return 0.0;
        $clean = str_replace([',', 'PKR', 'Rs.', 'Rs', ' '], '', $str);
        if (!is_numeric($clean)) {
            throw ValidationException::withMessages(['excel_file' => "Row {$rowNum}: Invalid numeric value '{$str}' in {$label}."]);
        }
        return ChequeReconciliationService::roundRupee((float) $clean);
    }

    private static function esc(string $v): string
    {
        return htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function colLetter(int $index): string
    {
        $n = $index;
        $res = '';
        while ($n >= 0) {
            $res = chr(($n % 26) + 65) . $res;
            $n = intdiv($n, 26) - 1;
        }
        return $res;
    }

    private static function buildSheetXml(array $headers, array $rows): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        $rNum = 1;
        $xml .= '<row r="' . $rNum . '">';
        foreach ($headers as $cIdx => $h) {
            $ref = self::colLetter($cIdx) . $rNum;
            $xml .= '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . self::esc((string) $h) . '</t></is></c>';
        }
        $xml .= '</row>';

        foreach ($rows as $row) {
            $rNum++;
            $xml .= '<row r="' . $rNum . '">';
            foreach ($row as $cIdx => $val) {
                $ref = self::colLetter($cIdx) . $rNum;
                if (is_int($val) || is_float($val)) {
                    $xml .= '<c r="' . $ref . '"><v>' . $val . '</v></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . self::esc((string) $val) . '</t></is></c>';
                }
            }
            $xml .= '</row>';
        }

        return $xml . '</sheetData></worksheet>';
    }

    private static function singleContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';
    }

    private static function singleWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function singleWorkbookXml(string $title): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::esc($title) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';
    }

    private static function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Department Copy (Sheet-1)" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Office Record (Sheet-2)" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF083D91"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private static function reportStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="3">'
            . '<numFmt numFmtId="164" formatCode="_(* #,##0_);_(* \(#,##0\);_(* &quot;-&quot;??_);_(@_)"/>'
            . '<numFmt numFmtId="165" formatCode="[$-409]dd/mmm/yy;@"/>'
            . '<numFmt numFmtId="166" formatCode="mm\-dd\-yy"/>'
            . '</numFmts>'
            . '<fonts count="7">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="22"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="13"/><name val="Arial Narrow"/></font>'
            . '<font><sz val="12"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="14"/><name val="Calibri"/></font>'
            . '<font><sz val="12"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="15"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFC000"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF00B0F0"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF00B050"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF083D91"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF000000"/></left><right style="thin"><color rgb="FF000000"/></right><top style="thin"><color rgb="FF000000"/></top><bottom style="thin"><color rgb="FF000000"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="22">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="3" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="3" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="3" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="3" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="2" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="166" fontId="2" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="6" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }
}
