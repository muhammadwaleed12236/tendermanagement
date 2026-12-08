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

    /**
     * Build a combined 2-sheet XLSX template:
     * Sheet 1 = Department Copy (Sheet-1)
     * Sheet 2 = Office Record (Sheet-2)
     */
    public static function generateCombinedTemplate(): string
    {
        $sampleDate = Carbon::today()->format('Y-m-d');
        $sheet1Rows = [
            [1, 'Al-Madina Enterprises', '020208', '1500146869', $sampleDate, 9064, 9912, 1512, 545, 0, 0, 906, 2963, 6849],
            [2, 'Al-Madina Enterprises', '020193', '1500146850', $sampleDate, 11169, 12213, 1863, 672, 0, 0, 1117, 3652, 8561],
        ];
        $sheet2Rows = [
            [1, 'Al-Madina Enterprises', '020208', '1500146869', $sampleDate, 9064, 9912, 1512, 545, 0, 0, 906, 2963, 6849],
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
        $zip->addFromString('xl/worksheets/sheet2.xml', self::buildSheetXml(self::HEADERS, $sheet2Rows));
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

        $header = array_map(fn ($v) => mb_strtolower(trim((string) $v)), $matrix[0]);
        $col = [];
        foreach ($header as $i => $h) {
            if (str_contains($h, 'company')) $col['company'] = $i;
            elseif (str_contains($h, 'token')) $col['token'] = $i;
            elseif (str_contains($h, 'cheque #') || str_contains($h, 'document')) $col['doc'] = $i;
            elseif (str_contains($h, 'date')) $col['date'] = $i;
            elseif (str_contains($h, 'cheque amount')) $col['cheque_amt'] = $i;
            elseif (str_contains($h, 'bill amount')) $col['bill_amt'] = $i;
            elseif (str_contains($h, '18%') || str_contains($h, 'gst')) $col['gst'] = $i;
            elseif (str_contains($h, '5.5')) $col['itax55'] = $i;
            elseif (str_contains($h, '15% i')) $col['itax15'] = $i;
            elseif (str_contains($h, 'sst')) $col['sst'] = $i;
            elseif (str_contains($h, 'commission')) $col['comm'] = $i;
            elseif (str_contains($h, 'total deduction')) $col['ded'] = $i;
            elseif (str_contains($h, 'amount to be paid') || str_contains($h, 'net payable')) $col['net'] = $i;
        }

        $parsedRows = [];
        foreach (array_slice($matrix, 1) as $idx => $r) {
            $rowNum = $idx + 2;
            if (count(array_filter($r, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }
            $company = trim((string) ($r[$col['company'] ?? 1] ?? ''));
            $token = trim((string) ($r[$col['token'] ?? 2] ?? ''));
            $doc = trim((string) ($r[$col['doc'] ?? 3] ?? ''));
            $rawDate = trim((string) ($r[$col['date'] ?? 4] ?? ''));
            $dateParsed = self::parseDate($rawDate);

            if ($company === '' || $doc === '') {
                throw ValidationException::withMessages(['excel_file' => "Row {$rowNum}: Company Name and Cheque # / Document # are required."]);
            }
            if (!$dateParsed) {
                throw ValidationException::withMessages(['excel_file' => "Row {$rowNum}: Invalid Cheque Date '{$rawDate}'."]);
            }

            $chequeAmt = self::parseNum($r[$col['cheque_amt'] ?? 5] ?? 0, $rowNum, 'Cheque Amount');
            $billAmt = self::parseNum($r[$col['bill_amt'] ?? 6] ?? 0, $rowNum, 'Bill Amount');
            $gst = self::parseNum($r[$col['gst'] ?? 7] ?? 0, $rowNum, '18% GST');
            $itax55 = self::parseNum($r[$col['itax55'] ?? 8] ?? 0, $rowNum, '5.5% I.Tax');
            $itax15 = self::parseNum($r[$col['itax15'] ?? 9] ?? 0, $rowNum, '15% I.Tax');
            $sst = self::parseNum($r[$col['sst'] ?? 10] ?? 0, $rowNum, '15% SST');
            $comm = self::parseNum($r[$col['comm'] ?? 11] ?? 0, $rowNum, 'Contractor Commission');

            $totalDedRaw = $r[$col['ded'] ?? 12] ?? null;
            $totalDed = ($totalDedRaw !== null && trim((string) $totalDedRaw) !== '')
                ? self::parseNum($totalDedRaw, $rowNum, 'Total Deduction')
                : round($gst + $itax55 + $itax15 + $sst + $comm, 2);

            $netRaw = $r[$col['net'] ?? 13] ?? null;
            $net = ($netRaw !== null && trim((string) $netRaw) !== '')
                ? self::parseNum($netRaw, $rowNum, 'Amount to be Paid')
                : round(max(0, $billAmt - $totalDed), 2);

            $parsedRows[] = [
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
            ];
        }

        return $parsedRows;
    }

    private static function parseDate(string $raw): ?Carbon
    {
        if ($raw === '') return Carbon::today();
        if (is_numeric($raw) && (float) $raw > 20000) {
            return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $raw));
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
        return round((float) $clean, 2);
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
