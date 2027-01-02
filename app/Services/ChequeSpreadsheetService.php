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
        $safeTitle = self::sanitizeSheetName($sheetTitle, 'Report');
        return self::writeWorkbookXlsx([
            self::buildGenericSheetSpec($safeTitle, $headers, $rows),
        ], 'chq_exp_');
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

            // Capture Sheet-2 footer rows ("TOTAL", "ONLINE", "BALANCE AMOUNT", "PREVIOUS O/S", "ONLINE ADVANCE PAYMENT" / "ADVANCE PAYMENT", "CASH ADVANCE PAYMENT", "PAID AMOUNT")
            $footerLabel = mb_strtoupper(preg_replace('/\s+/', ' ', trim((string) ($r[12] ?? ($r[11] ?? '')))));
            if (preg_match('/^(TOTAL|ONLINE|BALANCE AMOUNT|PREVIOUS O\/S|ONLINE ADVANCE PAYMENT|ADVANCE PAYMENT|CASH ADVANCE PAYMENT|PAID AMOUNT)$/', $footerLabel)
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
     * Exact Excel Format 1: Department Copy ONLY (B..O table + settlement footer matching left block of Sheet 2).
     */
    public static function generateDepartmentReportXlsx(iterable $sheet1Items, array $meta = []): string
    {
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $tabTitle = trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn);
        $safeTab = self::sanitizeSheetName($tabTitle !== '' ? $tabTitle . ' (Dept)' : 'Department Copy', 'Department Copy');

        return self::writeWorkbookXlsx([
            self::buildDepartmentSheetSpec($safeTab, $sheet1Items, $meta, true, false),
        ], 'chq_dept_');
    }

    /**
     * Exact Excel Format 2: Our Company AGPR Calculation table (Q..AC comparison columns with Bill reference).
     */
    public static function generateCompanyCalculationReportXlsx(iterable $sheet1Items, array $meta = []): string
    {
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $tabTitle = trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn);
        $safeTab = self::sanitizeSheetName($tabTitle !== '' ? $tabTitle . ' (Co)' : 'Company Sheet', 'Company Sheet');

        return self::writeWorkbookXlsx([
            self::buildCompanyCalculationSheetSpec($safeTab, $sheet1Items, $meta),
        ], 'chq_comp_');
    }

    /**
     * Exact Excel Format 3: Cheque Details / Company Profit Report matching reference Sheet 3 ("Cheque Detls from 1st Jul 25").
     */
    public static function generateCompanyProfitReportXlsx(iterable $sheet2Items): string
    {
        return self::writeWorkbookXlsx([
            self::buildCompanyProfitSheetSpec('Cheque Detls', $sheet2Items),
        ], 'chq_profit_');
    }

    /**
     * Combined 2-Sheet Workbook containing exact formatted KA Department+Company sheet + Cheque Detls Profit sheet.
     */
    public static function generateFormattedCombinedReportXlsx(iterable $sheet1Items, iterable $sheet2Items, array $meta = []): string
    {
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $tab1 = self::sanitizeSheetName(trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn), 'Department Report');
        $tab2 = 'Cheque Detls';
        if (strcasecmp($tab1, $tab2) === 0) {
            $tab2 = 'Cheque Detls (2)';
        }

        return self::writeWorkbookXlsx([
            self::buildDepartmentSheetSpec($tab1, $sheet1Items, $meta, true, true),
            self::buildCompanyProfitSheetSpec($tab2, $sheet2Items),
        ], 'chq_fmt_comb_');
    }

    /**
     * Backward-compatible combined 2-sheet XLSX for raw indexed rows (used by BackupDocumentPackageService).
     */
    public static function generateCombinedReportXlsx(array $sheet1Rows, array $sheet2Rows): string
    {
        return self::writeWorkbookXlsx([
            self::buildGenericSheetSpec('Department Copy (Sheet-1)', self::HEADERS, $sheet1Rows),
            self::buildGenericSheetSpec('Office Record (Sheet-2)', self::OFFICE_RECORD_HEADERS, $sheet2Rows),
        ], 'chq_comb_');
    }

    /**
     * Normalize any cheque row object/array into consistent metrics & AGPR calculation percentages.
     */
    private static function extractRowCalculationData(object $c): array
    {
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

        $agprGst = $isGst ? ChequeReconciliationService::roundRupee($gstAmt * ($dedPct / 100)) : 0.0;
        $gstDiff = $isGst ? ChequeReconciliationService::roundRupee($gstAmt - $agprGst) : 0.0;
        $agprSst = $isSst ? ChequeReconciliationService::roundRupee($sstAmt * ($dedPct / 100)) : 0.0;
        $sstDiff = $isSst ? ChequeReconciliationService::roundRupee($sstAmt - $agprSst) : 0.0;
        $zComm8 = ChequeReconciliationService::roundRupee($billAmt * 0.08);

        if ($isGst) {
            $aaVal = ChequeReconciliationService::roundRupee($it55 + $gstDiff + $zComm8 + $agprGst);
            $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
            $acVal = ChequeReconciliationService::roundRupee($billAmt - $agprGst - $it55);
        } elseif ($isSst) {
            $aaVal = ChequeReconciliationService::roundRupee($it15 + $sstDiff + $zComm8 + $agprSst);
            $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
            $acVal = ChequeReconciliationService::roundRupee($billAmt - $agprSst - $it15);
        } else {
            $aaVal = $zComm8;
            $abVal = ChequeReconciliationService::roundRupee($billAmt - $aaVal);
            $acVal = $billAmt;
        }

        $dateStr = $c->cheque_date instanceof Carbon ? $c->cheque_date->format('Y-m-d') : (string) ($c->cheque_date ?? '');
        $serialDate = self::toExcelSerialDate($dateStr);

        return compact(
            'chqAmt', 'billAmt', 'gstAmt', 'it55', 'sstAmt', 'it15', 'comm', 'totDed', 'netPaid',
            'isGst', 'isSst', 'dedPct', 'agprGst', 'gstDiff', 'agprSst', 'sstDiff', 'zComm8',
            'aaVal', 'abVal', 'acVal', 'dateStr', 'serialDate'
        );
    }

    /**
     * Build Sheet 2 spec: either B..O Department Copy alone, or combined B..O + spacer P + Q..AC Company AGPR table.
     */
    private static function buildDepartmentSheetSpec(string $tabTitle, iterable $sheet1Items, array $meta, bool $includeDept, bool $includeCompany): array
    {
        $items = [];
        foreach ($sheet1Items as $item) {
            $items[] = $item;
        }

        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $subBanner = trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn);

        $rows = [];
        $merges = ['B2:O2', 'B3:O3'];
        foreach (['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'] as $col) {
            $merges[] = "{$col}4:{$col}5";
        }
        if ($includeCompany) {
            foreach (['Q', 'T', 'U', 'V', 'Y', 'Z', 'AA', 'AB', 'AC'] as $col) {
                $merges[] = "{$col}4:{$col}5";
            }
            $merges[] = 'R4:S4';
            $merges[] = 'W4:X4';
        }

        // Row 1: exact 9pt top padding row
        $rows[] = ['r' => 1, 'ht' => 9.0, 'cells' => []];

        // Row 2 & Row 3 banners (B2:O2, B3:O3 populated across all merged cells)
        $r2Cells = ['B2' => self::cellStr('B2', 'CHEQUE DETAILS', 2)];
        $r3Cells = ['B3' => self::cellStr('B3', $subBanner !== '' ? $subBanner : 'CHEQUE RECONCILIATION', 2)];
        for ($ci = 2; $ci <= 14; $ci++) {
            $col = self::colLetter($ci);
            $r2Cells["{$col}2"] = self::cellEmpty("{$col}2", 2);
            $r3Cells["{$col}3"] = self::cellEmpty("{$col}3", 2);
        }
        $rows[] = ['r' => 2, 'ht' => 25.5, 'cells' => $r2Cells];
        $rows[] = ['r' => 3, 'ht' => 25.5, 'cells' => $r3Cells];

        // Row 4 & Row 5 headers (exact 58.5pt and 41.25pt heights matching reference Sheet 2)
        $h4Cols = [
            'B' => 'S.#.',
            'C' => 'Company Name',
            'D' => 'Token #.',
            'E' => 'Cheque #. / Document #.',
            'F' => 'Cheque Date',
            'G' => 'Cheque Amount',
            'H' => 'Bill Amount',
            'I' => '18% GST Amount',
            'J' => '5.5% I.Tax Amount',
            'K' => '15% SST Amount',
            'L' => '15 % I.Tax Amount',
            'M' => 'Contractor Commission',
            'N' => 'Total Deduction Amount',
            'O' => 'Amount to be Paid Department',
        ];
        if ($includeCompany) {
            $h4Cols += [
                'Q' => '18% GST Amount',
                'R' => 'AGPR Deducted for Purchased Items',
                'S' => '',
                'T' => 'GST Difference Amount',
                'U' => '15% SST Amount',
                'V' => '15 % I.Tax Amount',
                'W' => 'AGPR Deducted for Repaired Items',
                'X' => '',
                'Y' => 'SST Difference Amount',
                'Z' => 'Contractor Commission',
                'AA' => 'Total Deduction Amount',
                'AB' => 'Amount to be Paid Department',
                'AC' => 'Cheque Amount',
            ];
        }

        // Detect dominant AGPR % label for header row 5
        $gstSubLabel = 'GST (20%)';
        $sstSubLabel = 'SST (80%)';
        foreach ($items as $it) {
            $d = self::extractRowCalculationData($it);
            if ($d['isGst']) {
                $gstSubLabel = 'GST (' . $d['dedPct'] . '%)';
            }
            if ($d['isSst']) {
                $sstSubLabel = 'SST (' . $d['dedPct'] . '%)';
            }
        }

        $r4Cells = [];
        $r5Cells = [];
        foreach ($h4Cols as $col => $txt) {
            $r4Cells["{$col}4"] = $txt !== '' ? self::cellStr("{$col}4", $txt, 3) : self::cellEmpty("{$col}4", 3);
            if ($col === 'R') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", $gstSubLabel, 3);
            } elseif ($col === 'S') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", "I.Tax \n5.5%", 3);
            } elseif ($col === 'W') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", $sstSubLabel, 3);
            } elseif ($col === 'X') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", 'I.Tax', 3);
            } else {
                $r5Cells["{$col}5"] = self::cellEmpty("{$col}5", 3);
            }
        }
        $rows[] = ['r' => 4, 'ht' => 58.5, 'cells' => $r4Cells];
        $rows[] = ['r' => 5, 'ht' => 41.25, 'cells' => $r5Cells];

        $rNum = 5;
        $firstDataRow = 6;
        $sumO = 0.0;
        $sumAB = 0.0;

        foreach ($items as $idx => $c) {
            $rNum++;
            $d = self::extractRowCalculationData($c);
            $sumO += $d['netPaid'];
            $sumAB += $d['abVal'];

            $rc = [];
            $rc["B{$rNum}"] = self::cellNum("B{$rNum}", $idx + 1, 6);
            $rc["C{$rNum}"] = self::cellStr("C{$rNum}", (string) ($c->company_name ?? ''), 4);
            $rc["D{$rNum}"] = self::cellStr("D{$rNum}", (string) ($c->token_number ?? ''), 5);
            $rc["E{$rNum}"] = self::cellStr("E{$rNum}", (string) ($c->document_number ?? ''), 5);
            $rc["F{$rNum}"] = $d['serialDate'] !== null
                ? self::cellNum("F{$rNum}", $d['serialDate'], 7)
                : self::cellStr("F{$rNum}", $d['dateStr'], 5);
            $rc["G{$rNum}"] = self::cellNum("G{$rNum}", $d['chqAmt'], 8);
            $rc["H{$rNum}"] = self::cellNum("H{$rNum}", $d['billAmt'], 8);

            if ($d['isGst']) {
                $rc["I{$rNum}"] = self::cellFormula("I{$rNum}", "H{$rNum}/118%*18%", $d['gstAmt'], 9);
                $rc["J{$rNum}"] = self::cellFormula("J{$rNum}", "H{$rNum}/100*5.5", $d['it55'], 8);
                $rc["K{$rNum}"] = self::cellStr("K{$rNum}", '-', 5);
                $rc["L{$rNum}"] = self::cellStr("L{$rNum}", '-', 5);
            } elseif ($d['isSst']) {
                $rc["I{$rNum}"] = self::cellNum("I{$rNum}", 0, 9);
                $rc["J{$rNum}"] = self::cellNum("J{$rNum}", 0, 9);
                $rc["K{$rNum}"] = self::cellFormula("K{$rNum}", "H{$rNum}/115%*15%", $d['sstAmt'], 8);
                $rc["L{$rNum}"] = self::cellFormula("L{$rNum}", "H{$rNum}/100*15", $d['it15'], 8);
            } else {
                $rc["I{$rNum}"] = self::cellNum("I{$rNum}", 0, 9);
                $rc["J{$rNum}"] = self::cellNum("J{$rNum}", 0, 9);
                $rc["K{$rNum}"] = self::cellNum("K{$rNum}", 0, 8);
                $rc["L{$rNum}"] = self::cellNum("L{$rNum}", 0, 8);
            }

            $rc["M{$rNum}"] = abs(round($d['comm']) - round($d['chqAmt'] * 0.10)) <= 1
                ? self::cellFormula("M{$rNum}", "G{$rNum}/100*10", $d['comm'], 8)
                : self::cellNum("M{$rNum}", $d['comm'], 8);
            $rc["N{$rNum}"] = self::cellFormula("N{$rNum}", "SUM(I{$rNum}:M{$rNum})", $d['totDed'], 8);
            $rc["O{$rNum}"] = self::cellFormula("O{$rNum}", "H{$rNum}-N{$rNum}", $d['netPaid'], 8);

            if ($includeCompany) {
                if ($d['isGst']) {
                    $rFormula = $d['dedPct'] === 100 ? "Q{$rNum}" : "Q{$rNum}/100*{$d['dedPct']}";
                    $rc["Q{$rNum}"] = self::cellFormula("Q{$rNum}", "H{$rNum}/118%*18%", $d['gstAmt'], 11);
                    $rc["R{$rNum}"] = self::cellFormula("R{$rNum}", $rFormula, $d['agprGst'], 10);
                    $rc["S{$rNum}"] = self::cellFormula("S{$rNum}", "H{$rNum}/100*5.5", $d['it55'], 10);
                    $rc["T{$rNum}"] = self::cellFormula("T{$rNum}", "Q{$rNum}-R{$rNum}", $d['gstDiff'], 11);
                    $rc["U{$rNum}"] = self::cellStr("U{$rNum}", '-', 12);
                    $rc["V{$rNum}"] = self::cellStr("V{$rNum}", '-', 12);
                    $rc["W{$rNum}"] = self::cellStr("W{$rNum}", '-', 12);
                    $rc["X{$rNum}"] = self::cellStr("X{$rNum}", '-', 12);
                    $rc["Y{$rNum}"] = self::cellStr("Y{$rNum}", '-', 12);
                    $rc["Z{$rNum}"] = self::cellFormula("Z{$rNum}", "H{$rNum}/100*8", $d['zComm8'], 10);
                    $rc["AA{$rNum}"] = self::cellFormula("AA{$rNum}", "S{$rNum}+T{$rNum}+Z{$rNum}+R{$rNum}", $d['aaVal'], 10);
                    $rc["AB{$rNum}"] = self::cellFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $d['abVal'], 13);
                    $rc["AC{$rNum}"] = self::cellFormula("AC{$rNum}", "H{$rNum}-R{$rNum}-S{$rNum}", $d['acVal'], 14);
                } elseif ($d['isSst']) {
                    $wFormula = $d['dedPct'] === 100 ? "U{$rNum}" : "U{$rNum}/100*{$d['dedPct']}";
                    $rc["Q{$rNum}"] = self::cellStr("Q{$rNum}", '-', 12);
                    $rc["R{$rNum}"] = self::cellStr("R{$rNum}", '-', 12);
                    $rc["S{$rNum}"] = self::cellStr("S{$rNum}", '-', 12);
                    $rc["T{$rNum}"] = self::cellStr("T{$rNum}", '-', 12);
                    $rc["U{$rNum}"] = self::cellFormula("U{$rNum}", "H{$rNum}/115%*15%", $d['sstAmt'], 10);
                    $rc["V{$rNum}"] = self::cellFormula("V{$rNum}", "H{$rNum}/100*15", $d['it15'], 10);
                    $rc["W{$rNum}"] = self::cellFormula("W{$rNum}", $wFormula, $d['agprSst'], 10);
                    $rc["X{$rNum}"] = self::cellFormula("X{$rNum}", "V{$rNum}", $d['it15'], 10);
                    $rc["Y{$rNum}"] = self::cellFormula("Y{$rNum}", "U{$rNum}-W{$rNum}", $d['sstDiff'], 10);
                    $rc["Z{$rNum}"] = self::cellFormula("Z{$rNum}", "H{$rNum}/100*8", $d['zComm8'], 10);
                    $rc["AA{$rNum}"] = self::cellFormula("AA{$rNum}", "X{$rNum}+Y{$rNum}+Z{$rNum}+W{$rNum}", $d['aaVal'], 10);
                    $rc["AB{$rNum}"] = self::cellFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $d['abVal'], 13);
                    $rc["AC{$rNum}"] = self::cellFormula("AC{$rNum}", "H{$rNum}-W{$rNum}-X{$rNum}", $d['acVal'], 14);
                } else {
                    $rc["Q{$rNum}"] = self::cellStr("Q{$rNum}", '-', 12);
                    $rc["R{$rNum}"] = self::cellStr("R{$rNum}", '-', 12);
                    $rc["S{$rNum}"] = self::cellStr("S{$rNum}", '-', 12);
                    $rc["T{$rNum}"] = self::cellStr("T{$rNum}", '-', 12);
                    $rc["U{$rNum}"] = self::cellStr("U{$rNum}", '-', 12);
                    $rc["V{$rNum}"] = self::cellStr("V{$rNum}", '-', 12);
                    $rc["W{$rNum}"] = self::cellStr("W{$rNum}", '-', 12);
                    $rc["X{$rNum}"] = self::cellStr("X{$rNum}", '-', 12);
                    $rc["Y{$rNum}"] = self::cellStr("Y{$rNum}", '-', 12);
                    $rc["Z{$rNum}"] = self::cellFormula("Z{$rNum}", "H{$rNum}/100*8", $d['zComm8'], 10);
                    $rc["AA{$rNum}"] = self::cellFormula("AA{$rNum}", "Z{$rNum}", $d['aaVal'], 10);
                    $rc["AB{$rNum}"] = self::cellFormula("AB{$rNum}", "H{$rNum}-AA{$rNum}", $d['abVal'], 13);
                    $rc["AC{$rNum}"] = self::cellFormula("AC{$rNum}", "H{$rNum}", $d['acVal'], 14);
                }
            }

            $rows[] = ['r' => $rNum, 'ht' => 57.0, 'cells' => $rc];
        }

        $lastDataRow = max($firstDataRow, $rNum);

        // Footer summary rows matching Reference Sheet 2 (TOTAL..BALANCE AMOUNT, 23.25pt height)
        $rTot = $rNum + 1;
        $merges[] = "M{$rTot}:N{$rTot}";
        $oTotExpr = count($items) > 0 ? "SUM(O{$firstDataRow}:O{$lastDataRow})" : '0';
        $rows[] = [
            'r' => $rTot,
            'ht' => 23.25,
            'cells' => [
                "M{$rTot}" => self::cellStr("M{$rTot}", 'TOTAL', 17),
                "N{$rTot}" => self::cellEmpty("N{$rTot}", 18),
                "O{$rTot}" => self::cellFormula("O{$rTot}", $oTotExpr, $sumO, 20),
            ],
        ];

        $rOnline = $rTot + 1;
        $merges[] = "M{$rOnline}:N{$rOnline}";
        $onlineFeePer = (float) ($meta['online_fee_per_cheque'] ?? 100);
        $onlineVal = ChequeReconciliationService::roundRupee(count($items) * $onlineFeePer);
        $onlineCells = [
            "M{$rOnline}" => self::cellStr("M{$rOnline}", 'ONLINE', 15),
            "N{$rOnline}" => self::cellEmpty("N{$rOnline}", 16),
            "O{$rOnline}" => self::cellNum("O{$rOnline}", $onlineVal, 19),
        ];
        if ($includeCompany) {
            $abSumExpr = count($items) > 0 ? "SUM(AB{$firstDataRow}:AB{$lastDataRow})" : '0';
            $onlineCells["AB{$rOnline}"] = self::cellFormula("AB{$rOnline}", $abSumExpr, $sumAB, 22);
        }
        $rows[] = ['r' => $rOnline, 'ht' => 23.25, 'cells' => $onlineCells];

        $rBal1 = $rOnline + 1;
        $merges[] = "M{$rBal1}:N{$rBal1}";
        $bal1Val = ChequeReconciliationService::roundRupee($sumO - $onlineVal);
        $rows[] = [
            'r' => $rBal1,
            'ht' => 23.25,
            'cells' => [
                "M{$rBal1}" => self::cellStr("M{$rBal1}", 'BALANCE AMOUNT', 15),
                "N{$rBal1}" => self::cellEmpty("N{$rBal1}", 16),
                "O{$rBal1}" => self::cellFormula("O{$rBal1}", "O{$rTot}-O{$rOnline}", $bal1Val, 19),
            ],
        ];

        $curRow = $rBal1;
        $dedRefs = [];
        $runningBal = $bal1Val;

        $addFooterDateCell = function (int $row, ?string $rawDate, array &$cells): void {
            if ($rawDate) {
                $sd = self::toExcelSerialDate((string) $rawDate);
                $cells["L{$row}"] = $sd !== null
                    ? self::cellNum("L{$row}", $sd, 21)
                    : self::cellStr("L{$row}", (string) $rawDate, 21);
            }
        };

        $prevOs = (float) ($meta['previous_os_amount'] ?? 0);
        $curRow++;
        $merges[] = "M{$curRow}:N{$curRow}";
        $cRowCells = [];
        $addFooterDateCell($curRow, $prevOs > 0 ? ($meta['previous_os_date'] ?? null) : null, $cRowCells);
        $cRowCells["M{$curRow}"] = self::cellStr("M{$curRow}", 'PREVIOUS O/S', 15);
        $cRowCells["N{$curRow}"] = self::cellEmpty("N{$curRow}", 16);
        $cRowCells["O{$curRow}"] = self::cellNum("O{$curRow}", $prevOs, 19);
        $rows[] = ['r' => $curRow, 'ht' => 23.25, 'cells' => $cRowCells];
        $dedRefs[] = "O{$curRow}";
        $runningBal -= $prevOs;

        $advAmt = (float) ($meta['advance_amount'] ?? 0);
        $curRow++;
        $merges[] = "M{$curRow}:N{$curRow}";
        $cRowCells = [];
        $addFooterDateCell($curRow, $advAmt > 0 ? ($meta['advance_date'] ?? null) : null, $cRowCells);
        $cRowCells["M{$curRow}"] = self::cellStr("M{$curRow}", 'ONLINE ADVANCE PAYMENT', 15);
        $cRowCells["N{$curRow}"] = self::cellEmpty("N{$curRow}", 16);
        $cRowCells["O{$curRow}"] = self::cellNum("O{$curRow}", $advAmt, 19);
        $rows[] = ['r' => $curRow, 'ht' => 23.25, 'cells' => $cRowCells];
        $dedRefs[] = "O{$curRow}";
        $runningBal -= $advAmt;

        $cashEntries = !empty($meta['cash_advance_entries']) && is_array($meta['cash_advance_entries'])
            ? $meta['cash_advance_entries']
            : [['amount' => 0, 'date' => null]];
        foreach ($cashEntries as $ca) {
            $caAmt = (float) ($ca['amount'] ?? 0);
            $curRow++;
            $merges[] = "M{$curRow}:N{$curRow}";
            $cRowCells = [];
            $addFooterDateCell($curRow, $caAmt > 0 ? ($ca['date'] ?? null) : null, $cRowCells);
            $cRowCells["M{$curRow}"] = self::cellStr("M{$curRow}", 'CASH ADVANCE PAYMENT', 15);
            $cRowCells["N{$curRow}"] = self::cellEmpty("N{$curRow}", 16);
            $cRowCells["O{$curRow}"] = self::cellNum("O{$curRow}", $caAmt, 19);
            $rows[] = ['r' => $curRow, 'ht' => 23.25, 'cells' => $cRowCells];
            $dedRefs[] = "O{$curRow}";
            $runningBal -= $caAmt;
        }

        $rBal2 = $curRow + 1;
        $merges[] = "M{$rBal2}:N{$rBal2}";
        $bal2Val = ChequeReconciliationService::roundRupee($runningBal);
        $rows[] = [
            'r' => $rBal2,
            'ht' => 23.25,
            'cells' => [
                "M{$rBal2}" => self::cellStr("M{$rBal2}", 'BALANCE AMOUNT', 15),
                "N{$rBal2}" => self::cellEmpty("N{$rBal2}", 16),
                "O{$rBal2}" => self::cellFormula("O{$rBal2}", "O{$rBal1}-" . implode('-', $dedRefs), $bal2Val, 19),
            ],
        ];

        $rPaid = $rBal2 + 1;
        $merges[] = "M{$rPaid}:N{$rPaid}";
        $paidAmt = (float) ($meta['paid_amount'] ?? 0);
        $paidRowCells = [];
        $addFooterDateCell($rPaid, $paidAmt > 0 ? ($meta['paid_amount_date'] ?? null) : null, $paidRowCells);
        $paidRowCells["M{$rPaid}"] = self::cellStr("M{$rPaid}", 'PAID AMOUNT', 15);
        $paidRowCells["N{$rPaid}"] = self::cellEmpty("N{$rPaid}", 16);
        $paidRowCells["O{$rPaid}"] = self::cellNum("O{$rPaid}", $paidAmt, 19);
        $rows[] = ['r' => $rPaid, 'ht' => 23.25, 'cells' => $paidRowCells];

        $rBal3 = $rPaid + 1;
        $merges[] = "M{$rBal3}:N{$rBal3}";
        $bal3Val = ChequeReconciliationService::roundRupee($bal2Val - $paidAmt);
        $rows[] = [
            'r' => $rBal3,
            'ht' => 23.25,
            'cells' => [
                "M{$rBal3}" => self::cellStr("M{$rBal3}", 'BALANCE AMOUNT', 15),
                "N{$rBal3}" => self::cellEmpty("N{$rBal3}", 16),
                "O{$rBal3}" => self::cellFormula("O{$rBal3}", "O{$rBal2}-O{$rPaid}", $bal3Val, 19),
            ],
        ];

        // Exact reference Sheet 2 column widths (with comfy 12-13.5 widths on amount cols so Excel never shows ###)
        $cols = [
            ['min' => 1, 'max' => 1, 'width' => 4.5, 'customWidth' => 1],
            ['min' => 2, 'max' => 2, 'width' => 5.5, 'customWidth' => 1],
            ['min' => 3, 'max' => 3, 'width' => 24.5, 'customWidth' => 1],
            ['min' => 4, 'max' => 4, 'width' => 12.5, 'customWidth' => 1],
            ['min' => 5, 'max' => 5, 'width' => 16.5, 'customWidth' => 1],
            ['min' => 6, 'max' => 6, 'width' => 13.0, 'customWidth' => 1],
            ['min' => 7, 'max' => 12, 'width' => 12.5, 'customWidth' => 1],
            ['min' => 13, 'max' => 13, 'width' => 18.0, 'customWidth' => 1],
            ['min' => 14, 'max' => 14, 'width' => 16.5, 'customWidth' => 1],
            ['min' => 15, 'max' => 15, 'width' => 15.0, 'customWidth' => 1],
        ];
        if ($includeCompany) {
            $cols[] = ['min' => 16, 'max' => 16, 'width' => 9.5, 'customWidth' => 1];
            $cols[] = ['min' => 17, 'max' => 18, 'width' => 13.0, 'customWidth' => 1];
            $cols[] = ['min' => 19, 'max' => 19, 'width' => 11.0, 'customWidth' => 1];
            $cols[] = ['min' => 20, 'max' => 22, 'width' => 13.5, 'customWidth' => 1];
            $cols[] = ['min' => 23, 'max' => 24, 'width' => 11.0, 'customWidth' => 1];
            $cols[] = ['min' => 25, 'max' => 27, 'width' => 14.8, 'customWidth' => 1];
            $cols[] = ['min' => 28, 'max' => 28, 'width' => 17.5, 'customWidth' => 1];
            $cols[] = ['min' => 29, 'max' => 29, 'width' => 14.8, 'customWidth' => 1];
        }

        $maxCol = $includeCompany ? 'AC' : 'O';

        return [
            'name' => $tabTitle,
            'tabColor' => 'FF00B050',
            'showGridLines' => false,
            'zoomScale' => $includeCompany ? 80 : 90,
            'defaultRowHeight' => 21.0,
            'dimension' => "B1:{$maxCol}{$rBal3}",
            'cols' => $cols,
            'rows' => $rows,
            'merges' => $merges,
            'pageSetup' => [
                'orientation' => 'landscape',
                'paperSize' => 9,
                'scale' => $includeCompany ? 75 : 95,
                'margins' => [0.2, 0.2, 0.5, 0.5],
                'horizontalCentered' => true,
            ],
        ];
    }

    /**
     * Build standalone Our Company AGPR Calculation sheet (second table Q..AC with identifier columns B..F).
     */
    private static function buildCompanyCalculationSheetSpec(string $tabTitle, iterable $sheet1Items, array $meta): array
    {
        $items = [];
        foreach ($sheet1Items as $item) {
            $items[] = $item;
        }
        $cc = trim((string) ($meta['cost_center'] ?? ''));
        $dn = trim((string) ($meta['department_name'] ?? 'Department'));
        $subBanner = trim(($cc !== '' && strtoupper($cc) !== 'ALL' ? $cc . ' - ' : '') . $dn) . ' — Our Company AGPR Sheet';

        $rows = [];
        $merges = ['B2:S2', 'B3:S3'];
        foreach (['B', 'C', 'D', 'E', 'F', 'G', 'J', 'K', 'L', 'O', 'P', 'Q', 'R', 'S'] as $col) {
            $merges[] = "{$col}4:{$col}5";
        }
        $merges[] = 'H4:I4';
        $merges[] = 'M4:N4';

        $rows[] = ['r' => 1, 'ht' => 9.0, 'cells' => []];

        $r2Cells = ['B2' => self::cellStr('B2', 'CHEQUE DETAILS — COMPANY AGPR CALCULATION', 2)];
        $r3Cells = ['B3' => self::cellStr('B3', $subBanner, 2)];
        for ($ci = 2; $ci <= 18; $ci++) {
            $col = self::colLetter($ci);
            $r2Cells["{$col}2"] = self::cellEmpty("{$col}2", 2);
            $r3Cells["{$col}3"] = self::cellEmpty("{$col}3", 2);
        }
        $rows[] = ['r' => 2, 'ht' => 25.5, 'cells' => $r2Cells];
        $rows[] = ['r' => 3, 'ht' => 25.5, 'cells' => $r3Cells];

        $gstSubLabel = 'GST (20%)';
        $sstSubLabel = 'SST (80%)';
        foreach ($items as $it) {
            $d = self::extractRowCalculationData($it);
            if ($d['isGst']) {
                $gstSubLabel = 'GST (' . $d['dedPct'] . '%)';
            }
            if ($d['isSst']) {
                $sstSubLabel = 'SST (' . $d['dedPct'] . '%)';
            }
        }

        $headers4 = [
            'B' => 'S.#.',
            'C' => 'Company Name',
            'D' => 'Cheque Date',
            'E' => 'Cheque Amount',
            'F' => 'Bill Amount',
            'G' => '18% GST Amount',
            'H' => 'AGPR Deducted for Purchased Items',
            'I' => '',
            'J' => 'GST Difference Amount',
            'K' => '15% SST Amount',
            'L' => '15 % I.Tax Amount',
            'M' => 'AGPR Deducted for Repaired Items',
            'N' => '',
            'O' => 'SST Difference Amount',
            'P' => 'Contractor Commission',
            'Q' => 'Total Deduction Amount',
            'R' => 'Amount to be Paid Department',
            'S' => 'Cheque Amount',
        ];
        $r4Cells = [];
        $r5Cells = [];
        foreach ($headers4 as $col => $txt) {
            $r4Cells["{$col}4"] = $txt !== '' ? self::cellStr("{$col}4", $txt, 3) : self::cellEmpty("{$col}4", 3);
            if ($col === 'H') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", $gstSubLabel, 3);
            } elseif ($col === 'I') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", "I.Tax \n5.5%", 3);
            } elseif ($col === 'M') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", $sstSubLabel, 3);
            } elseif ($col === 'N') {
                $r5Cells["{$col}5"] = self::cellStr("{$col}5", 'I.Tax', 3);
            } else {
                $r5Cells["{$col}5"] = self::cellEmpty("{$col}5", 3);
            }
        }
        $rows[] = ['r' => 4, 'ht' => 58.5, 'cells' => $r4Cells];
        $rows[] = ['r' => 5, 'ht' => 41.25, 'cells' => $r5Cells];

        $rNum = 5;
        $firstDataRow = 6;
        $sumChq = 0.0;
        $sumBill = 0.0;
        $sumQ = 0.0;
        $sumR = 0.0;
        $sumS = 0.0;

        foreach ($items as $idx => $c) {
            $rNum++;
            $d = self::extractRowCalculationData($c);
            $sumChq += $d['chqAmt'];
            $sumBill += $d['billAmt'];
            $sumQ += $d['aaVal'];
            $sumR += $d['abVal'];
            $sumS += $d['acVal'];

            $rc = [];
            $rc["B{$rNum}"] = self::cellNum("B{$rNum}", $idx + 1, 6);
            $rc["C{$rNum}"] = self::cellStr("C{$rNum}", (string) ($c->company_name ?? ''), 4);
            $rc["D{$rNum}"] = $d['serialDate'] !== null
                ? self::cellNum("D{$rNum}", $d['serialDate'], 7)
                : self::cellStr("D{$rNum}", $d['dateStr'], 5);
            $rc["E{$rNum}"] = self::cellNum("E{$rNum}", $d['chqAmt'], 8);
            $rc["F{$rNum}"] = self::cellNum("F{$rNum}", $d['billAmt'], 8);

            if ($d['isGst']) {
                $hFormula = $d['dedPct'] === 100 ? "G{$rNum}" : "G{$rNum}/100*{$d['dedPct']}";
                $rc["G{$rNum}"] = self::cellFormula("G{$rNum}", "F{$rNum}/118%*18%", $d['gstAmt'], 11);
                $rc["H{$rNum}"] = self::cellFormula("H{$rNum}", $hFormula, $d['agprGst'], 10);
                $rc["I{$rNum}"] = self::cellFormula("I{$rNum}", "F{$rNum}/100*5.5", $d['it55'], 10);
                $rc["J{$rNum}"] = self::cellFormula("J{$rNum}", "G{$rNum}-H{$rNum}", $d['gstDiff'], 11);
                $rc["K{$rNum}"] = self::cellStr("K{$rNum}", '-', 12);
                $rc["L{$rNum}"] = self::cellStr("L{$rNum}", '-', 12);
                $rc["M{$rNum}"] = self::cellStr("M{$rNum}", '-', 12);
                $rc["N{$rNum}"] = self::cellStr("N{$rNum}", '-', 12);
                $rc["O{$rNum}"] = self::cellStr("O{$rNum}", '-', 12);
                $rc["P{$rNum}"] = self::cellFormula("P{$rNum}", "F{$rNum}/100*8", $d['zComm8'], 10);
                $rc["Q{$rNum}"] = self::cellFormula("Q{$rNum}", "I{$rNum}+J{$rNum}+P{$rNum}+H{$rNum}", $d['aaVal'], 10);
                $rc["R{$rNum}"] = self::cellFormula("R{$rNum}", "F{$rNum}-Q{$rNum}", $d['abVal'], 13);
                $rc["S{$rNum}"] = self::cellFormula("S{$rNum}", "F{$rNum}-H{$rNum}-I{$rNum}", $d['acVal'], 14);
            } elseif ($d['isSst']) {
                $mFormula = $d['dedPct'] === 100 ? "K{$rNum}" : "K{$rNum}/100*{$d['dedPct']}";
                $rc["G{$rNum}"] = self::cellStr("G{$rNum}", '-', 12);
                $rc["H{$rNum}"] = self::cellStr("H{$rNum}", '-', 12);
                $rc["I{$rNum}"] = self::cellStr("I{$rNum}", '-', 12);
                $rc["J{$rNum}"] = self::cellStr("J{$rNum}", '-', 12);
                $rc["K{$rNum}"] = self::cellFormula("K{$rNum}", "F{$rNum}/115%*15%", $d['sstAmt'], 10);
                $rc["L{$rNum}"] = self::cellFormula("L{$rNum}", "F{$rNum}/100*15", $d['it15'], 10);
                $rc["M{$rNum}"] = self::cellFormula("M{$rNum}", $mFormula, $d['agprSst'], 10);
                $rc["N{$rNum}"] = self::cellFormula("N{$rNum}", "L{$rNum}", $d['it15'], 10);
                $rc["O{$rNum}"] = self::cellFormula("O{$rNum}", "K{$rNum}-M{$rNum}", $d['sstDiff'], 10);
                $rc["P{$rNum}"] = self::cellFormula("P{$rNum}", "F{$rNum}/100*8", $d['zComm8'], 10);
                $rc["Q{$rNum}"] = self::cellFormula("Q{$rNum}", "N{$rNum}+O{$rNum}+P{$rNum}+M{$rNum}", $d['aaVal'], 10);
                $rc["R{$rNum}"] = self::cellFormula("R{$rNum}", "F{$rNum}-Q{$rNum}", $d['abVal'], 13);
                $rc["S{$rNum}"] = self::cellFormula("S{$rNum}", "F{$rNum}-M{$rNum}-N{$rNum}", $d['acVal'], 14);
            } else {
                $rc["G{$rNum}"] = self::cellStr("G{$rNum}", '-', 12);
                $rc["H{$rNum}"] = self::cellStr("H{$rNum}", '-', 12);
                $rc["I{$rNum}"] = self::cellStr("I{$rNum}", '-', 12);
                $rc["J{$rNum}"] = self::cellStr("J{$rNum}", '-', 12);
                $rc["K{$rNum}"] = self::cellStr("K{$rNum}", '-', 12);
                $rc["L{$rNum}"] = self::cellStr("L{$rNum}", '-', 12);
                $rc["M{$rNum}"] = self::cellStr("M{$rNum}", '-', 12);
                $rc["N{$rNum}"] = self::cellStr("N{$rNum}", '-', 12);
                $rc["O{$rNum}"] = self::cellStr("O{$rNum}", '-', 12);
                $rc["P{$rNum}"] = self::cellFormula("P{$rNum}", "F{$rNum}/100*8", $d['zComm8'], 10);
                $rc["Q{$rNum}"] = self::cellFormula("Q{$rNum}", "P{$rNum}", $d['aaVal'], 10);
                $rc["R{$rNum}"] = self::cellFormula("R{$rNum}", "F{$rNum}-Q{$rNum}", $d['abVal'], 13);
                $rc["S{$rNum}"] = self::cellFormula("S{$rNum}", "F{$rNum}", $d['acVal'], 14);
            }

            $rows[] = ['r' => $rNum, 'ht' => 57.0, 'cells' => $rc];
        }

        $lastDataRow = max($firstDataRow, $rNum);
        $rTot = $rNum + 1;
        $merges[] = "B{$rTot}:D{$rTot}";
        $hasItems = count($items) > 0;
        $rows[] = [
            'r' => $rTot,
            'ht' => 26.0,
            'cells' => [
                "B{$rTot}" => self::cellStr("B{$rTot}", 'TOTAL', 17),
                "C{$rTot}" => self::cellEmpty("C{$rTot}", 17),
                "D{$rTot}" => self::cellEmpty("D{$rTot}", 18),
                "E{$rTot}" => self::cellFormula("E{$rTot}", $hasItems ? "SUM(E{$firstDataRow}:E{$lastDataRow})" : '0', $sumChq, 20),
                "F{$rTot}" => self::cellFormula("F{$rTot}", $hasItems ? "SUM(F{$firstDataRow}:F{$lastDataRow})" : '0', $sumBill, 20),
                "Q{$rTot}" => self::cellFormula("Q{$rTot}", $hasItems ? "SUM(Q{$firstDataRow}:Q{$lastDataRow})" : '0', $sumQ, 20),
                "R{$rTot}" => self::cellFormula("R{$rTot}", $hasItems ? "SUM(R{$firstDataRow}:R{$lastDataRow})" : '0', $sumR, 20),
                "S{$rTot}" => self::cellFormula("S{$rTot}", $hasItems ? "SUM(S{$firstDataRow}:S{$lastDataRow})" : '0', $sumS, 20),
            ],
        ];

        $cols = [
            ['min' => 1, 'max' => 1, 'width' => 4.5, 'customWidth' => 1],
            ['min' => 2, 'max' => 2, 'width' => 5.5, 'customWidth' => 1],
            ['min' => 3, 'max' => 3, 'width' => 24.5, 'customWidth' => 1],
            ['min' => 4, 'max' => 4, 'width' => 13.0, 'customWidth' => 1],
            ['min' => 5, 'max' => 6, 'width' => 13.5, 'customWidth' => 1],
            ['min' => 7, 'max' => 15, 'width' => 13.0, 'customWidth' => 1],
            ['min' => 16, 'max' => 17, 'width' => 15.0, 'customWidth' => 1],
            ['min' => 18, 'max' => 18, 'width' => 17.5, 'customWidth' => 1],
            ['min' => 19, 'max' => 19, 'width' => 15.0, 'customWidth' => 1],
        ];

        return [
            'name' => $tabTitle,
            'tabColor' => 'FF00B050',
            'showGridLines' => false,
            'zoomScale' => 85,
            'defaultRowHeight' => 21.0,
            'dimension' => "B1:S{$rTot}",
            'cols' => $cols,
            'rows' => $rows,
            'merges' => $merges,
            'pageSetup' => [
                'orientation' => 'landscape',
                'paperSize' => 9,
                'scale' => 85,
                'margins' => [0.2, 0.2, 0.5, 0.5],
                'horizontalCentered' => true,
            ],
        ];
    }

    /**
     * Exact Excel Format 4: Sheet 3 ("Cheque Detls from 1st Jul 25") 100% matching Final_for_Developer_(2).xlsx.
     */
    private static function buildCompanyProfitSheetSpec(string $tabTitle, iterable $sheet2Items): array
    {
        $items = [];
        foreach ($sheet2Items as $item) {
            $items[] = $item;
        }

        $rows = [];
        $merges = ['A1:O1'];
        for ($c = 0; $c < 15; $c++) {
            $col = self::colLetter($c);
            $merges[] = "{$col}3:{$col}4";
        }

        // Row 1: CHEQUE DETAILS (Calibri 22pt Bold Underlined, A1:O1 populated!)
        $r1Cells = ['A1' => self::cellStr('A1', 'CHEQUE DETAILS', 23)];
        for ($c = 1; $c < 15; $c++) {
            $col = self::colLetter($c);
            $r1Cells["{$col}1"] = self::cellEmpty("{$col}1", 23);
        }
        $rows[] = ['r' => 1, 'ht' => 27.75, 'cells' => $r1Cells];

        // Row 2: 7.5pt spacer row
        $rows[] = ['r' => 2, 'ht' => 7.5, 'cells' => []];

        // Rows 3 & 4: Headers (Calibri 14pt Bold, #FFC000 A..I, #00B0F0 J..M, #00B050 N..O, 45pt + 45pt)
        $headers = [
            0 => ['S.#.', 24],
            1 => ['Cost Center', 24],
            2 => ['Department Name', 24],
            3 => ['Company Name', 24],
            4 => ['Token Number', 24],
            5 => ['Document #.', 24],
            6 => ['Cheque Date', 24],
            7 => ['Cheque Amount', 24],
            8 => ['Bill Amount', 24],
            9 => ['SST Difference Amount', 25],
            10 => ["Vendor\nGST Difference", 25],
            11 => ["Other\nCommission", 25],
            12 => ["Vendor\nCommission", 25],
            13 => ["AO\n1%", 26],
            14 => ["Vendor\nTotal Profit", 26],
        ];
        $r3Cells = [];
        $r4Cells = [];
        foreach ($headers as $ci => [$txt, $styleIdx]) {
            $col = self::colLetter($ci);
            $r3Cells["{$col}3"] = self::cellStr("{$col}3", $txt, $styleIdx);
            $r4Cells["{$col}4"] = self::cellEmpty("{$col}4", $styleIdx);
        }
        $rows[] = ['r' => 3, 'ht' => 45.0, 'cells' => $r3Cells];
        $rows[] = ['r' => 4, 'ht' => 45.0, 'cells' => $r4Cells];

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

            $rc = [
                "A{$rNum}" => self::cellNum("A{$rNum}", $idx + 1, 27),
                "B{$rNum}" => self::cellStr("B{$rNum}", $cc, 27),
                "C{$rNum}" => self::cellStr("C{$rNum}", $dn, 27),
                "D{$rNum}" => self::cellStr("D{$rNum}", $comp, 27),
                "E{$rNum}" => self::cellStr("E{$rNum}", $tok, 27),
                "F{$rNum}" => self::cellStr("F{$rNum}", $doc, 27),
                "G{$rNum}" => $serialDate !== null ? self::cellNum("G{$rNum}", $serialDate, 28) : self::cellStr("G{$rNum}", $dateStr, 27),
                "H{$rNum}" => self::cellNum("H{$rNum}", $chqAmt, 29),
                "I{$rNum}" => self::cellNum("I{$rNum}", $billAmt, 29),
                "J{$rNum}" => self::cellNum("J{$rNum}", $sstDiff, 29),
                "K{$rNum}" => self::cellNum("K{$rNum}", $gstDiff, 29),
                "L{$rNum}" => abs(round($otherComm) - round($chqAmt * ($oRate / 100))) <= 1
                    ? self::cellFormula("L{$rNum}", "H{$rNum}/100*{$oRate}", $otherComm, 29)
                    : self::cellNum("L{$rNum}", $otherComm, 29),
                "M{$rNum}" => abs(round($vendorComm) - round($billAmt * ($vRate / 100))) <= 1
                    ? self::cellFormula("M{$rNum}", "I{$rNum}/100*{$vRate}", $vendorComm, 29)
                    : self::cellNum("M{$rNum}", $vendorComm, 29),
                "N{$rNum}" => abs(round($aoComm) - round($chqAmt * ($aRate / 100))) <= 1
                    ? self::cellFormula("N{$rNum}", "H{$rNum}/100*{$aRate}", $aoComm, 29)
                    : self::cellNum("N{$rNum}", $aoComm, 29),
                "O{$rNum}" => self::cellFormula("O{$rNum}", "J{$rNum}+K{$rNum}+M{$rNum}", $profit, 29),
            ];
            $rows[] = ['r' => $rNum, 'ht' => 35.25, 'cells' => $rc];
        }

        $lastDataRow = max($firstDataRow, $rNum);
        $gtRow = $rNum + 1;
        $merges[] = "E{$gtRow}:G{$gtRow}";
        $gtCells = [
            "A{$gtRow}" => self::cellEmpty("A{$gtRow}", 30),
            "B{$gtRow}" => self::cellEmpty("B{$gtRow}", 30),
            "C{$gtRow}" => self::cellEmpty("C{$gtRow}", 30),
            "D{$gtRow}" => self::cellEmpty("D{$gtRow}", 30),
            "E{$gtRow}" => self::cellStr("E{$gtRow}", 'Grand Total', 31),
            "F{$gtRow}" => self::cellEmpty("F{$gtRow}", 31),
            "G{$gtRow}" => self::cellEmpty("G{$gtRow}", 31),
        ];
        foreach (['H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'] as $colLetter) {
            $expr = count($items) > 0 ? "SUM({$colLetter}{$firstDataRow}:{$colLetter}{$lastDataRow})" : '0';
            $gtCells["{$colLetter}{$gtRow}"] = self::cellFormula("{$colLetter}{$gtRow}", $expr, ChequeReconciliationService::roundRupee($sums[$colLetter]), 32);
        }
        $rows[] = ['r' => $gtRow, 'ht' => 33.0, 'cells' => $gtCells];

        // Exact reference Sheet 3 column widths
        $cols = [
            ['min' => 1, 'max' => 1, 'width' => 7.14, 'customWidth' => 1],
            ['min' => 2, 'max' => 2, 'width' => 14.71, 'customWidth' => 1],
            ['min' => 3, 'max' => 3, 'width' => 53.86, 'customWidth' => 1],
            ['min' => 4, 'max' => 4, 'width' => 34.57, 'customWidth' => 1],
            ['min' => 5, 'max' => 5, 'width' => 18.29, 'customWidth' => 1],
            ['min' => 6, 'max' => 6, 'width' => 17.14, 'customWidth' => 1],
            ['min' => 7, 'max' => 7, 'width' => 15.43, 'customWidth' => 1],
            ['min' => 8, 'max' => 9, 'width' => 16.57, 'customWidth' => 1],
            ['min' => 10, 'max' => 11, 'width' => 16.29, 'customWidth' => 1],
            ['min' => 12, 'max' => 12, 'width' => 14.43, 'customWidth' => 1],
            ['min' => 13, 'max' => 13, 'width' => 14.29, 'customWidth' => 1],
            ['min' => 14, 'max' => 14, 'width' => 11.86, 'customWidth' => 1],
            ['min' => 15, 'max' => 15, 'width' => 17.00, 'customWidth' => 1],
        ];

        return [
            'name' => $tabTitle,
            'tabColor' => 'FF00B050',
            'showGridLines' => true,
            'zoomScale' => 90,
            'defaultRowHeight' => 15.0,
            'dimension' => "A1:O{$gtRow}",
            'cols' => $cols,
            'rows' => $rows,
            'merges' => $merges,
            'pageSetup' => [
                'orientation' => 'portrait',
                'paperSize' => 9,
                'scale' => 66,
                'margins' => [0.1, 0.1, 0.1, 0.1],
                'horizontalCentered' => false,
            ],
        ];
    }

    private static function buildGenericSheetSpec(string $name, array $headers, array $rows): array
    {
        $sheetRows = [];
        $hdrCells = [];
        foreach ($headers as $cIdx => $h) {
            $ref = self::colLetter($cIdx) . '1';
            $hdrCells[$ref] = self::cellStr($ref, (string) $h, 1);
        }
        $sheetRows[] = ['r' => 1, 'ht' => 24.0, 'cells' => $hdrCells];

        $rNum = 1;
        foreach ($rows as $row) {
            $rNum++;
            $rc = [];
            foreach ($row as $cIdx => $val) {
                $ref = self::colLetter($cIdx) . $rNum;
                if (is_int($val) || is_float($val)) {
                    $rc[$ref] = self::cellNum($ref, $val, 33);
                } else {
                    $rc[$ref] = self::cellStr($ref, (string) $val, 33);
                }
            }
            $sheetRows[] = ['r' => $rNum, 'ht' => 20.0, 'cells' => $rc];
        }

        $maxColIdx = max(0, count($headers) - 1);
        $maxCol = self::colLetter($maxColIdx);
        $cols = [['min' => 1, 'max' => max(1, count($headers)), 'width' => 18.0, 'customWidth' => 1]];

        return [
            'name' => self::sanitizeSheetName($name, 'Sheet'),
            'tabColor' => null,
            'showGridLines' => true,
            'zoomScale' => 100,
            'defaultRowHeight' => 15.0,
            'dimension' => "A1:{$maxCol}{$rNum}",
            'cols' => $cols,
            'rows' => $sheetRows,
            'merges' => [],
            'pageSetup' => [
                'orientation' => 'landscape',
                'paperSize' => 9,
                'scale' => 85,
                'margins' => [0.4, 0.4, 0.5, 0.5],
                'horizontalCentered' => true,
            ],
        ];
    }

    /**
     * Compile a full ECMA-376 OOXML workbook (sharedStrings + theme1 + docProps + clean styles) that Microsoft Excel opens without errors or repair dialogs.
     */
    private static function writeWorkbookXlsx(array $sheets, string $prefix): string
    {
        $sharedStrings = [];
        $sharedIndex = [];
        $totalStrCount = 0;

        $internString = static function (string $val) use (&$sharedStrings, &$sharedIndex, &$totalStrCount): int {
            $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $val);
            if ($clean === null) {
                $clean = '';
            }
            $totalStrCount++;
            if (!isset($sharedIndex[$clean])) {
                $sharedIndex[$clean] = count($sharedStrings);
                $sharedStrings[] = $clean;
            }
            return $sharedIndex[$clean];
        };

        // Ensure unique valid sheet names <= 31 chars
        $usedNames = [];
        foreach ($sheets as &$s) {
            $base = self::sanitizeSheetName((string) ($s['name'] ?? 'Sheet'), 'Sheet');
            $cand = $base;
            $suffix = 2;
            while (isset($usedNames[strtolower($cand)])) {
                $tag = ' (' . $suffix . ')';
                $cand = mb_substr($base, 0, max(1, 31 - mb_strlen($tag))) . $tag;
                $suffix++;
            }
            $usedNames[strtolower($cand)] = true;
            $s['name'] = $cand;
        }
        unset($s);

        $worksheetXmls = [];
        foreach ($sheets as $i => $sheet) {
            $worksheetXmls[] = self::compileWorksheetXml($sheet, $internString, $i === 0);
        }

        $baseTmp = tempnam(sys_get_temp_dir(), $prefix);
        if ($baseTmp === false) {
            throw new \RuntimeException('Failed to create temp path for Excel export.');
        }
        @unlink($baseTmp);
        $tmpFile = $baseTmp . '.xlsx';

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build Excel workbook.');
        }

        $sheetOverrides = '';
        $wbRels = '';
        $wbSheets = '';
        $titleParts = '';
        $sheetCount = count($worksheetXmls);

        foreach ($worksheetXmls as $i => $wsXml) {
            $idx = $i + 1;
            $zip->addFromString("xl/worksheets/sheet{$idx}.xml", $wsXml);
            $sheetOverrides .= '<Override PartName="/xl/worksheets/sheet' . $idx . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $wbRels .= '<Relationship Id="rId' . $idx . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $idx . '.xml"/>';
            $wbSheets .= '<sheet name="' . self::esc($sheets[$i]['name']) . '" sheetId="' . $idx . '" r:id="rId' . $idx . '"/>';
            $titleParts .= '<vt:lpstr>' . self::esc($sheets[$i]['name']) . '</vt:lpstr>';
        }

        $rTheme = $sheetCount + 1;
        $rStyles = $sheetCount + 2;
        $rSst = $sheetCount + 3;

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . $sheetOverrides
            . '<Override PartName="/xl/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $wbRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $wbRels
            . '<Relationship Id="rId' . $rTheme . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>'
            . '<Relationship Id="rId' . $rStyles . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rId' . $rSst . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<fileVersion appName="xl" lastEdited="7" lowestEdited="7" rupBuild="30326"/>'
            . '<workbookPr/>'
            . '<bookViews><workbookView xWindow="240" yWindow="15" windowWidth="21000" windowHeight="12600"/></bookViews>'
            . '<sheets>' . $wbSheets . '</sheets>'
            . '<calcPr calcId="191029" fullCalcOnLoad="1"/>'
            . '</workbook>';

        $sstItemsXml = '';
        foreach ($sharedStrings as $str) {
            $needsPreserve = $str !== '' && ($str !== trim($str) || str_contains($str, "\n") || str_contains($str, "\t"));
            $attr = $needsPreserve ? ' xml:space="preserve"' : '';
            $sstItemsXml .= '<si><t' . $attr . '>' . self::esc($str) . '</t></si>';
        }
        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $totalStrCount . '" uniqueCount="' . count($sharedStrings) . '">'
            . $sstItemsXml
            . '</sst>';

        $nowIso = gmdate('Y-m-d\TH:i:s\Z');
        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:creator>Al-Madina Enterprises ERP</dc:creator>'
            . '<cp:lastModifiedBy>Al-Madina Enterprises ERP</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $nowIso . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $nowIso . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Microsoft Excel</Application>'
            . '<DocSecurity>0</DocSecurity>'
            . '<ScaleCrop>false</ScaleCrop>'
            . '<HeadingPairs><vt:vector size="2" baseType="variant"><vt:variant><vt:lpstr>Worksheets</vt:lpstr></vt:variant><vt:variant><vt:i4>' . $sheetCount . '</vt:i4></vt:variant></vt:vector></HeadingPairs>'
            . '<TitlesOfParts><vt:vector size="' . $sheetCount . '" baseType="lpstr">' . $titleParts . '</vt:vector></TitlesOfParts>'
            . '<Company>Al-Madina Enterprises</Company>'
            . '<LinksUpToDate>false</LinksUpToDate>'
            . '<SharedDoc>false</SharedDoc>'
            . '<HyperlinksChanged>false</HyperlinksChanged>'
            . '<AppVersion>16.0300</AppVersion>'
            . '</Properties>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('docProps/core.xml', $coreXml);
        $zip->addFromString('docProps/app.xml', $appXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/theme/theme1.xml', self::officeThemeXml());
        $zip->addFromString('xl/styles.xml', self::reportStylesXml());
        $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);
        $zip->close();

        return $tmpFile;
    }

    private static function compileWorksheetXml(array $sheet, callable $internString, bool $isFirstSheet = true): string
    {
        $sheetPrXml = !empty($sheet['tabColor'])
            ? '<sheetPr><tabColor rgb="' . self::esc((string) $sheet['tabColor']) . '"/></sheetPr>'
            : '';

        $dimRef = !empty($sheet['dimension']) ? '<dimension ref="' . self::esc((string) $sheet['dimension']) . '"/>' : '';

        $showGrid = ($sheet['showGridLines'] ?? true) ? '1' : '0';
        $zoom = (int) ($sheet['zoomScale'] ?? 100);
        $tabSelAttr = $isFirstSheet ? ' tabSelected="1"' : '';
        $sheetViewsXml = '<sheetViews><sheetView showGridLines="' . $showGrid . '"' . $tabSelAttr . ' zoomScale="' . $zoom . '" zoomScaleNormal="' . $zoom . '" workbookViewId="0"/></sheetViews>';

        $defHt = self::fmtFloat((float) ($sheet['defaultRowHeight'] ?? 15.0));
        $sheetFormatPr = '<sheetFormatPr defaultRowHeight="' . $defHt . '" customHeight="1"/>';

        $colsXml = '';
        if (!empty($sheet['cols'])) {
            $colsXml = '<cols>';
            foreach ($sheet['cols'] as $c) {
                $colsXml .= '<col min="' . (int) $c['min'] . '" max="' . (int) $c['max'] . '" width="' . self::fmtFloat((float) $c['width']) . '"'
                    . (!empty($c['customWidth']) ? ' customWidth="1"' : '') . '/>';
            }
            $colsXml .= '</cols>';
        }

        $rowsXml = '';
        $sortedRows = $sheet['rows'] ?? [];
        usort($sortedRows, fn ($a, $b) => $a['r'] <=> $b['r']);

        foreach ($sortedRows as $row) {
            $rNum = (int) $row['r'];
            $ht = isset($row['ht']) ? ' ht="' . self::fmtFloat((float) $row['ht']) . '" customHeight="1"' : '';
            $cells = $row['cells'] ?? [];
            if (empty($cells)) {
                $rowsXml .= '<row r="' . $rNum . '"' . $ht . '/>';
                continue;
            }
            uksort($cells, fn ($a, $b) => self::cellRefOrder($a) <=> self::cellRefOrder($b));
            $cXml = '';
            foreach ($cells as $ref => $cell) {
                $s = (int) ($cell['s'] ?? 0);
                $type = $cell['type'];
                if ($type === 'empty') {
                    $cXml .= '<c r="' . $ref . '" s="' . $s . '"/>';
                } elseif ($type === 'str') {
                    $sIdx = $internString((string) $cell['val']);
                    $cXml .= '<c r="' . $ref . '" s="' . $s . '" t="s"><v>' . $sIdx . '</v></c>';
                } elseif ($type === 'num') {
                    $cXml .= '<c r="' . $ref . '" s="' . $s . '"><v>' . self::fmtFloat((float) $cell['val']) . '</v></c>';
                } elseif ($type === 'formula') {
                    $cXml .= '<c r="' . $ref . '" s="' . $s . '"><f>' . self::esc((string) $cell['formula']) . '</f><v>' . self::fmtFloat((float) $cell['val']) . '</v></c>';
                }
            }
            $rowsXml .= '<row r="' . $rNum . '"' . $ht . '>' . $cXml . '</row>';
        }

        $mergesXml = '';
        if (!empty($sheet['merges'])) {
            $mergesXml = '<mergeCells count="' . count($sheet['merges']) . '">'
                . implode('', array_map(fn ($m) => '<mergeCell ref="' . self::esc($m) . '"/>', $sheet['merges']))
                . '</mergeCells>';
        }

        $ps = $sheet['pageSetup'] ?? [];
        $printOpts = !empty($ps['horizontalCentered']) ? '<printOptions horizontalCentered="1"/>' : '';
        $margins = $ps['margins'] ?? [0.2, 0.2, 0.5, 0.5];
        $pageMarginsXml = '<pageMargins left="' . self::fmtFloat((float) $margins[0]) . '" right="' . self::fmtFloat((float) $margins[1])
            . '" top="' . self::fmtFloat((float) $margins[2]) . '" bottom="' . self::fmtFloat((float) $margins[3]) . '" header="0.3" footer="0.3"/>';
        $orient = ($ps['orientation'] ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait';
        $paperSize = (int) ($ps['paperSize'] ?? 9);
        $scale = (int) ($ps['scale'] ?? 100);
        $pageSetupXml = '<pageSetup paperSize="' . $paperSize . '" scale="' . $scale . '" orientation="' . $orient . '"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . $sheetPrXml
            . $dimRef
            . $sheetViewsXml
            . $sheetFormatPr
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . $mergesXml
            . $printOpts
            . $pageMarginsXml
            . $pageSetupXml
            . '</worksheet>';
    }

    private static function cellStr(string $ref, string $val, int $s): array
    {
        return ['type' => 'str', 'val' => $val, 's' => $s];
    }

    private static function cellEmpty(string $ref, int $s): array
    {
        return ['type' => 'empty', 's' => $s];
    }

    private static function cellNum(string $ref, int|float $val, int $s): array
    {
        return ['type' => 'num', 'val' => $val, 's' => $s];
    }

    private static function cellFormula(string $ref, string $formula, int|float $cachedVal, int $s): array
    {
        return ['type' => 'formula', 'formula' => $formula, 'val' => $cachedVal, 's' => $s];
    }

    private static function cellRefOrder(string $ref): int
    {
        if (!preg_match('/^([A-Z]+)(\d+)$/', $ref, $m)) {
            return 0;
        }
        $col = 0;
        foreach (str_split($m[1]) as $ch) {
            $col = $col * 26 + (ord($ch) - 64);
        }
        return $col;
    }

    private static function sanitizeSheetName(string $name, string $fallback): string
    {
        $clean = preg_replace('/[:\\\\\/?*\[\]]/', ' ', $name);
        $clean = trim(preg_replace('/\s+/', ' ', (string) $clean), " '\t\r\n");
        $clean = mb_substr($clean, 0, 31);
        $clean = rtrim($clean, " '");
        return $clean !== '' ? $clean : $fallback;
    }

    private static function fmtFloat(int|float $v): string
    {
        $f = (float) $v;
        if (!is_finite($f)) {
            return '0';
        }
        if (abs($f) < 1e-12) {
            return '0';
        }
        if ((float) ((int) $f) === $f) {
            return (string) (int) $f;
        }
        return rtrim(rtrim(number_format($f, 6, '.', ''), '0'), '.');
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

    private static function officeThemeXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="Office Theme">'
            . '<a:themeElements>'
            . '<a:clrScheme name="Office">'
            . '<a:dk1><a:sysClr val="windowText" lastClr="000000"/></a:dk1>'
            . '<a:lt1><a:sysClr val="window" lastClr="FFFFFF"/></a:lt1>'
            . '<a:dk2><a:srgbClr val="1F497D"/></a:dk2>'
            . '<a:lt2><a:srgbClr val="EEECE1"/></a:lt2>'
            . '<a:accent1><a:srgbClr val="4F81BD"/></a:accent1>'
            . '<a:accent2><a:srgbClr val="C0504D"/></a:accent2>'
            . '<a:accent3><a:srgbClr val="9BBB59"/></a:accent3>'
            . '<a:accent4><a:srgbClr val="8064A2"/></a:accent4>'
            . '<a:accent5><a:srgbClr val="4BACC6"/></a:accent5>'
            . '<a:accent6><a:srgbClr val="F79646"/></a:accent6>'
            . '<a:hlink><a:srgbClr val="0000FF"/></a:hlink>'
            . '<a:folHlink><a:srgbClr val="800080"/></a:folHlink>'
            . '</a:clrScheme>'
            . '<a:fontScheme name="Office">'
            . '<a:majorFont><a:latin typeface="Calibri"/><a:ea typeface=""/><a:cs typeface=""/></a:majorFont>'
            . '<a:minorFont><a:latin typeface="Calibri"/><a:ea typeface=""/><a:cs typeface=""/></a:minorFont>'
            . '</a:fontScheme>'
            . '<a:fmtScheme name="Office">'
            . '<a:fillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:fillStyleLst>'
            . '<a:lnStyleLst><a:ln w="9525"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="25400"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="38100"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln></a:lnStyleLst>'
            . '<a:effectStyleLst><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle></a:effectStyleLst>'
            . '<a:bgFillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:bgFillStyleLst>'
            . '</a:fmtScheme>'
            . '</a:themeElements>'
            . '</a:theme>';
    }

    private static function reportStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="_(* #,##0_);_(* \(#,##0\);_(* &quot;-&quot;??_);_(@_)"/>'
            . '<numFmt numFmtId="165" formatCode="[$-409]dd/mmm/yy;@"/>'
            . '</numFmts>'
            . '<fonts count="13">'
            . '<font><sz val="11"/><color theme="1"/><name val="Calibri"/></font>'
            . '<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="22"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><sz val="12"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><sz val="12"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Arial Narrow"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '<font><b/><u/><sz val="22"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '<font><sz val="12"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFC000"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF00B0F0"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF00B050"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF083D91"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="8">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color indexed="64"/></left><right style="thin"><color indexed="64"/></right><top style="thin"><color indexed="64"/></top><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color indexed="64"/></left><right/><top style="thin"><color indexed="64"/></top><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left/><right style="thin"><color indexed="64"/></right><top style="thin"><color indexed="64"/></top><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color indexed="64"/></left><right/><top/><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left/><right style="thin"><color indexed="64"/></right><top/><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color indexed="64"/></left><right style="thin"><color indexed="64"/></right><top/><bottom style="thin"><color indexed="64"/></bottom><diagonal/></border>'
            . '<border><left/><right/><top style="thin"><color indexed="64"/></top><bottom/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="34">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="0" borderId="2" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="0" borderId="3" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="0" borderId="4" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="0" borderId="5" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="7" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="7" fillId="0" borderId="6" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="14" fontId="6" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="8" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="9" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="10" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="10" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="10" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="11" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="165" fontId="11" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="11" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="11" fillId="0" borderId="7" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="12" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="12" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '<dxfs count="0"/>'
            . '<tableStyles count="0" defaultTableStyle="TableStyleMedium9" defaultPivotStyle="PivotStyleLight16"/>'
            . '</styleSheet>';
    }
}
