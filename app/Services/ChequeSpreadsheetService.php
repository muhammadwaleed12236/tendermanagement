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
            ['COMZON', '037627', '1500247859', Carbon::today()->format('Y-m-d'), 1500, '', 'KA0207', 'AUDIT BUREAU OF CIRCULATION KARACHI', ''],
            ['AL MADINA ENTERPRISES', '038940', '1500253461', Carbon::today()->format('Y-m-d'), 25000, '', 'KA1453', 'CSO ASF (SOUTH) KARACHI', 'Purchase'],
            ['AL MADINA ENTERPRISES', '039182', '1500253462', Carbon::today()->format('Y-m-d'), 1200, '', 'KA1453', 'CSO ASF (SOUTH) KARACHI', 'Repair'],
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
     * Parse uploaded XLSX/XLS/CSV containing Data from AGPR columns (ignoring unrelated extra columns).
     */
    public static function parseAgprUploadedFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'csv') {
            $matrix = [];
            if (($h = fopen($file->getRealPath(), 'r')) !== false) {
                while (($r = fgetcsv($h, 4096, ',')) !== false) {
                    $matrix[] = array_map(fn ($v) => trim((string) $v), $r);
                }
                fclose($h);
            }
        } elseif (in_array($ext, ['xlsx', 'xls'], true)) {
            $sheetEntry = self::findXlsxSheetEntryByName($file->getRealPath(), 'agpr') ?? 'xl/worksheets/sheet1.xml';
            $matrix = AdvanceSpreadsheetService::readXlsxSheet($file->getRealPath(), $sheetEntry);
        } else {
            throw ValidationException::withMessages(['excel_file' => 'Please upload a valid .xlsx, .xls, or .csv file.']);
        }

        return self::normalizeAgprMatrix($matrix);
    }

    private static function findXlsxSheetEntryByName(string $path, string $needle): ?string
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return null;
        }
        $wbXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $zip->close();
        if (!$wbXml || !$relsXml) {
            return null;
        }

        $wb = @simplexml_load_string($wbXml);
        $rels = @simplexml_load_string($relsXml);
        if (!$wb || !$rels) {
            return null;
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
        if (isset($wb->sheets->sheet)) {
            foreach ($wb->sheets->sheet as $sh) {
                $name = mb_strtolower((string) ($sh['name'] ?? ''));
                $attrs = $sh->attributes($nsR);
                $rid = (string) ($attrs['id'] ?? $sh['r:id'] ?? '');
                if ($rid !== '' && isset($targets[$rid]) && str_contains($name, $needle)) {
                    return $targets[$rid];
                }
            }
        }
        return null;
    }

    private static function normalizeAgprMatrix(array $matrix): array
    {
        if (empty($matrix)) {
            return ['rows' => [], 'ignored_totals' => 0];
        }

        $headerIdx = null;
        $col = [];
        // Scan first 5 rows for header
        foreach (array_slice($matrix, 0, 5) as $rIdx => $row) {
            $joined = mb_strtolower(implode(' ', array_map(fn ($v) => trim((string) $v), $row)));
            if ((str_contains($joined, 'company') || str_contains($joined, 'token') || str_contains($joined, 'document'))
                && (str_contains($joined, 'cheque') || str_contains($joined, 'cost'))) {
                $headerIdx = $rIdx;
                foreach ($row as $i => $rawH) {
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
            $agprStatus = trim((string) ($r[$col['status'] ?? 8] ?? ''));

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
     * Build a combined 2-sheet XLSX template:
     * Sheet 1 = Department Copy (Sheet-1)
     * Sheet 2 = Office Record (Sheet-2)
     */
    public static function generateCombinedTemplate(): string
    {
        $sampleDate = Carbon::today()->format('Y-m-d');
        $sheet1Rows = [
            [1, 'Al-Mehran Gasoline', '034758', '1500233016', $sampleDate, 70000, 70000, 0, 0, 0, 0, 7000, 7000, 63000],
            [2, 'Al-Noor Enterprises', '034754', '1500233049', $sampleDate, 13183, 16000, 0, 0, 2400, 2086.96, 1318.30, 5805.26, 10194.74],
            [3, 'Al-Madina Enterprises', '029715', '1500187796', $sampleDate, 44009, 48124, 7340.95, 2646.82, 0, 0, 4400.90, 14388.67, 33735.33],
        ];
        $sheet2Rows = [
            [1, 'KA-8999', 'Post Master General (PMG)', 'Al-Mehran Gasoline', '034758', '1500233016', $sampleDate, 70000, 70000, 0, 0, 3500, 2800, 700, 2800],
            [2, 'KA-8999', 'Post Master General (PMG)', 'Al-Noor Enterprises', '034754', '1500233049', $sampleDate, 13183, 16000, 1669.57, 0, 659.15, 640, 131.83, 2309.57],
            [3, 'KA-8999', 'Post Master General (PMG)', 'Al-Madina Enterprises', '029715', '1500187796', $sampleDate, 44009, 48124, 0, 5872.76, 2200.45, 1924.96, 440.09, 7797.72],
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'chq_tpl_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to build 2-sheet Excel template.');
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

    /**
     * Build a single-sheet XLSX workbook for report/list exports.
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

    /**
     * Parse an uploaded .xlsx or .csv file for either department_copy (sheet1) or office_record (sheet2 if present else sheet1).
     */
    public static function parseUploadedSheet(UploadedFile $file, string $targetSheet = 'department_copy'): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'csv') {
            $matrix = [];
            if (($h = fopen($file->getRealPath(), 'r')) !== false) {
                while (($r = fgetcsv($h, 4096, ',')) !== false) {
                    $matrix[] = array_map(fn ($v) => trim((string) $v), $r);
                }
                fclose($h);
            }
        } elseif (in_array($ext, ['xlsx', 'xls'], true)) {
            $zip = new ZipArchive();
            if ($zip->open($file->getRealPath()) !== true) {
                throw ValidationException::withMessages(['excel_file' => 'Invalid .xlsx workbook.']);
            }
            $preferredEntry = $targetSheet === 'office_record' && $zip->locateName('xl/worksheets/sheet2.xml') !== false
                ? 'xl/worksheets/sheet2.xml'
                : 'xl/worksheets/sheet1.xml';
            $zip->close();
            $matrix = AdvanceSpreadsheetService::readXlsxSheet($file->getRealPath(), $preferredEntry);
        } else {
            throw ValidationException::withMessages(['excel_file' => 'Please upload a valid .xlsx, .xls, or .csv file.']);
        }

        if (count($matrix) < 2) {
            throw ValidationException::withMessages(['excel_file' => 'Uploaded sheet contains no data rows.']);
        }

        $header = array_map(fn ($v) => mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $v))), $matrix[0]);
        $col = [];
        foreach ($header as $i => $h) {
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
            elseif (!isset($col['itax15']) && str_contains($h, '15% i')) $col['itax15'] = $i;
            elseif (!isset($col['sst']) && str_contains($h, '15% sst')) $col['sst'] = $i;
            elseif (!isset($col['comm']) && str_contains($h, 'commission')) $col['comm'] = $i;
            elseif (!isset($col['ded']) && str_contains($h, 'total deduction')) $col['ded'] = $i;
            elseif (!isset($col['net']) && (str_contains($h, 'amount to be paid') || str_contains($h, 'net payable'))) $col['net'] = $i;
        }

        $isOfficeSheetFormat = $targetSheet === 'office_record' && (isset($col['sst_diff']) || isset($col['gst_diff']) || isset($col['vendor_profit']));

        $parsedRows = [];
        foreach (array_slice($matrix, 1) as $idx => $r) {
            $rowNum = $idx + 2;
            if (count(array_filter($r, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }
            $leadText = mb_strtolower(implode(' ', array_slice($r, 0, 5)));
            if (preg_match('/\bgrand total\b/', $leadText)) {
                continue;
            }
            $company = trim((string) ($r[$col['company'] ?? ($isOfficeSheetFormat ? 3 : 1)] ?? ''));
            $token = trim((string) ($r[$col['token'] ?? ($isOfficeSheetFormat ? 4 : 2)] ?? ''));
            $doc = trim((string) ($r[$col['doc'] ?? ($isOfficeSheetFormat ? 5 : 3)] ?? ''));
            $rawDate = trim((string) ($r[$col['date'] ?? ($isOfficeSheetFormat ? 6 : 4)] ?? ''));
            $dateParsed = self::parseDate($rawDate);

            if ($company === '' || $doc === '') {
                throw ValidationException::withMessages(['excel_file' => "Row {$rowNum}: Company Name and Cheque # / Document # are required."]);
            }
            if (!$dateParsed) {
                throw ValidationException::withMessages(['excel_file' => "Row {$rowNum}: Invalid Cheque Date '{$rawDate}'."]);
            }

            $chequeAmt = self::parseNum($r[$col['cheque_amt'] ?? ($isOfficeSheetFormat ? 7 : 5)] ?? 0, $rowNum, 'Cheque Amount');
            $billAmt = self::parseNum($r[$col['bill_amt'] ?? ($isOfficeSheetFormat ? 8 : 6)] ?? 0, $rowNum, 'Bill Amount');

            if ($isOfficeSheetFormat) {
                $sstDiff = self::parseNum($r[$col['sst_diff'] ?? 9] ?? 0, $rowNum, 'SST Difference Amount');
                $gstDiff = self::parseNum($r[$col['gst_diff'] ?? 10] ?? 0, $rowNum, 'Vendor GST Difference');
                $otherComm = self::parseNum($r[$col['other_comm'] ?? 11] ?? 0, $rowNum, 'Other Commission');
                $vendorCommS2 = self::parseNum($r[$col['vendor_comm'] ?? 12] ?? 0, $rowNum, 'Vendor Commission');
                $aoComm = self::parseNum($r[$col['ao_comm'] ?? 13] ?? 0, $rowNum, 'AO Commission');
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

            $gst = self::parseNum($r[$col['gst'] ?? 7] ?? 0, $rowNum, '18% GST');
            $itax55 = self::parseNum($r[$col['itax55'] ?? 8] ?? 0, $rowNum, '5.5% I.Tax');
            $itax15 = self::parseNum($r[$col['itax15'] ?? 9] ?? 0, $rowNum, '15% I.Tax');
            $sst = self::parseNum($r[$col['sst'] ?? 10] ?? 0, $rowNum, '15% SST');
            $comm = self::parseNum($r[$col['comm'] ?? 11] ?? 0, $rowNum, 'Contractor Commission');

            $totalDedRaw = $r[$col['ded'] ?? 12] ?? null;
            $totalDed = ($totalDedRaw !== null && trim((string) $totalDedRaw) !== '')
                ? self::parseNum($totalDedRaw, $rowNum, 'Total Deduction')
                : ChequeReconciliationService::roundRupee($gst + $itax55 + $sst + $itax15 + $comm);

            $netRaw = $r[$col['net'] ?? 13] ?? null;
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

        return $parsedRows;
    }

    private static function parseDate(string $raw): ?Carbon
    {
        $raw = trim($raw);
        if ($raw === '') return Carbon::today();
        if (is_numeric($raw) && (float) $raw > 20000) {
            return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $raw));
        }
        // Handle numeric dd/mm/yy or dd-mm-yy before Carbon::parse (which treats xx/yy/zz as yy/mm/dd!)
        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{2})$/', $raw, $m)) {
            $p1 = (int) $m[1];
            $p2 = (int) $m[2];
            $yr = 2000 + (int) $m[3];
            [$day, $mon] = ($p2 > 12 && $p1 <= 12) ? [$p2, $p1] : [$p1, $p2];
            if (checkdate($mon, $day, $yr)) {
                return Carbon::createFromDate($yr, $mon, $day);
            }
        }
        // Handle numeric dd/mm/yyyy or mm/dd/yyyy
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

    /**
     * Build a combined 2-sheet XLSX report containing both Sheet-1 (Department Copy) and Sheet-2 (Office Record).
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

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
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
            . '</styleSheet>';
    }
}
