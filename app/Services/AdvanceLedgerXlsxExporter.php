<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

/**
 * Generates a styled Excel (.xlsx) Customer Ledger Statement for Advance Payment
 * matching the client-approved AL-MADINA ENTERPRISES ledger layout.
 */
class AdvanceLedgerXlsxExporter
{
    public static function generate(string $companyName, array $customerProfile, array $ledger): string
    {
        $tmpBase = tempnam(sys_get_temp_dir(), 'advxlsx_');
        if ($tmpBase === false) {
            throw new RuntimeException('Unable to create temporary export file.');
        }
        $xlsxPath = $tmpBase . '.xlsx';
        @unlink($tmpBase);

        $zip = new ZipArchive();
        if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to initialize XLSX archive.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml('Customer Ledger Statement'));
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml($companyName, $customerProfile, $ledger));

        $zip->close();

        return $xlsxPath;
    }

    protected static function sheetXml(string $companyName, array $customerProfile, array $ledger): string
    {
        $businessTitle = strtoupper(trim($companyName ?: 'AL-MADINA ENTERPRISES'));
        if ($businessTitle === '') {
            $businessTitle = 'AL-MADINA ENTERPRISES';
        }

        $customerName = (string) ($customerProfile['contact_person'] ?? ($customerProfile['name'] ?? '-'));
        $deptName = (string) ($customerProfile['name'] ?? ($customerProfile['department'] ?? '-'));
        $mobile = (string) ($customerProfile['mobile'] ?? '-');
        $address = (string) ($customerProfile['address'] ?? '-');
        $dateGenerated = now()->format('d-M-Y');

        $rows = $ledger['rows'] ?? [];
        $openingBalance = (float) ($ledger['opening_balance'] ?? 0);
        $totalDebit = (float) ($ledger['total_debit'] ?? 0);
        $totalCredit = (float) ($ledger['total_credit'] ?? 0);
        $netOutstanding = (float) ($ledger['net_outstanding'] ?? 0);

        $merges = [];
        $sheetRows = [];

        // Row 1: Top Dark Navy Title Banner (A1:E1)
        $sheetRows[] = self::buildRow(1, [
            1 => ['type' => 's', 'val' => $businessTitle . ' - CUSTOMER LEDGER STATEMENT', 's' => 1],
            2 => ['type' => 's', 'val' => '', 's' => 1],
            3 => ['type' => 's', 'val' => '', 's' => 1],
            4 => ['type' => 's', 'val' => '', 's' => 1],
            5 => ['type' => 's', 'val' => '', 's' => 1],
        ], 30);
        $merges[] = 'A1:E1';

        // Row 2: Customer Name | Department | Mobile (A2:E2)
        $sheetRows[] = self::buildRow(2, [
            1 => ['type' => 's', 'val' => "Customer Name: {$customerName} | Department: {$deptName} | Mobile: {$mobile}", 's' => 2],
            2 => ['type' => 's', 'val' => '', 's' => 2],
            3 => ['type' => 's', 'val' => '', 's' => 2],
            4 => ['type' => 's', 'val' => '', 's' => 2],
            5 => ['type' => 's', 'val' => '', 's' => 2],
        ], 22);
        $merges[] = 'A2:E2';

        // Row 3: Address | Date Generated (A3:E3)
        $sheetRows[] = self::buildRow(3, [
            1 => ['type' => 's', 'val' => "Address: {$address} | Date Generated: {$dateGenerated}", 's' => 2],
            2 => ['type' => 's', 'val' => '', 's' => 2],
            3 => ['type' => 's', 'val' => '', 's' => 2],
            4 => ['type' => 's', 'val' => '', 's' => 2],
            5 => ['type' => 's', 'val' => '', 's' => 2],
        ], 22);
        $merges[] = 'A3:E3';

        // Row 4: Table Headers
        $sheetRows[] = self::buildRow(4, [
            1 => ['type' => 's', 'val' => 'Date', 's' => 3],
            2 => ['type' => 's', 'val' => 'Description / Remarks', 's' => 3],
            3 => ['type' => 's', 'val' => 'Debit (+)', 's' => 3],
            4 => ['type' => 's', 'val' => 'Credit (-)', 's' => 3],
            5 => ['type' => 's', 'val' => 'Running Balance', 's' => 3],
        ], 24);

        // Row 5: Opening Balance
        $sheetRows[] = self::buildRow(5, [
            1 => ['type' => 's', 'val' => '-', 's' => 4],
            2 => ['type' => 's', 'val' => 'Opening Balance', 's' => 5],
            3 => ['type' => 's', 'val' => '-', 's' => 6],
            4 => ['type' => 's', 'val' => '-', 's' => 6],
            5 => ['type' => 'n', 'val' => $openingBalance, 's' => 7],
        ], 20);

        // Transaction Rows
        $rowNum = 6;
        foreach ($rows as $row) {
            $d = (float) ($row['debit'] ?? 0);
            $c = (float) ($row['credit'] ?? 0);
            $bal = (float) ($row['running_balance'] ?? 0);
            $desc = (string) ($row['description'] ?? '-');
            $lines = max(1, (int) ceil(mb_strlen($desc) / 38));
            $rowHeight = max(22, $lines * 16);

            $sheetRows[] = self::buildRow($rowNum, [
                1 => ['type' => 's', 'val' => (string) ($row['date_formatted'] ?? '-'), 's' => 4],
                2 => ['type' => 's', 'val' => $desc, 's' => 5],
                3 => $d > 0
                    ? ['type' => 'n', 'val' => $d, 's' => 7]
                    : ['type' => 's', 'val' => '-', 's' => 6],
                4 => $c > 0
                    ? ['type' => 'n', 'val' => $c, 's' => 7]
                    : ['type' => 's', 'val' => '-', 's' => 6],
                5 => ['type' => 'n', 'val' => $bal, 's' => 7],
            ], $rowHeight);
            $rowNum++;
        }

        // Final Summary Row (Total Summary:)
        $sheetRows[] = self::buildRow($rowNum, [
            1 => ['type' => 's', 'val' => 'Total Summary:', 's' => 8],
            2 => ['type' => 's', 'val' => '', 's' => 8],
            3 => ['type' => 'n', 'val' => $totalDebit, 's' => 9],
            4 => ['type' => 'n', 'val' => $totalCredit, 's' => 10],
            5 => ['type' => 'n', 'val' => $netOutstanding, 's' => 11],
        ], 24);
        $merges[] = "A{$rowNum}:B{$rowNum}";

        $colsXml = '<cols>'
            . '<col min="1" max="1" width="16" customWidth="1"/>'
            . '<col min="2" max="2" width="44" customWidth="1"/>'
            . '<col min="3" max="3" width="18" customWidth="1"/>'
            . '<col min="4" max="4" width="18" customWidth="1"/>'
            . '<col min="5" max="5" width="22" customWidth="1"/>'
            . '</cols>';

        $mergeXml = '<mergeCells count="' . count($merges) . '">';
        foreach ($merges as $ref) {
            $mergeXml .= '<mergeCell ref="' . $ref . '"/>';
        }
        $mergeXml .= '</mergeCells>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . $colsXml
            . '<sheetData>' . implode('', $sheetRows) . '</sheetData>'
            . $mergeXml
            . '<pageSetup orientation="portrait" paperSize="9"/>'
            . '</worksheet>';
    }

    protected static function buildRow(int $rowIndex, array $cells, int $height = 20): string
    {
        $xml = '<row r="' . $rowIndex . '" ht="' . $height . '" customHeight="1">';
        foreach ($cells as $colIndex => $cell) {
            $ref = self::colLetter($colIndex) . $rowIndex;
            $s = (int) ($cell['s'] ?? 0);
            if ($cell['type'] === 'n') {
                $val = is_numeric($cell['val']) ? (string) $cell['val'] : '0';
                $xml .= '<c r="' . $ref . '" s="' . $s . '"><v>' . $val . '</v></c>';
            } else {
                $text = htmlspecialchars((string) $cell['val'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= '<c r="' . $ref . '" t="inlineStr" s="' . $s . '"><is><t xml:space="preserve">' . $text . '</t></is></c>';
            }
        }
        $xml .= '</row>';

        return $xml;
    }

    protected static function colLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    protected static function stylesXml(): string
    {
        // Styles index map:
        // 0: default
        // 1: Banner title (#1E293B dark navy, white 13pt bold center)
        // 2: Info bar (white fill, dark #111827 10pt bold left, full border)
        // 3: Table Header (#1E293B dark navy, white 10.5pt bold center)
        // 4: Data date center (border)
        // 5: Data description left wrap (border)
        // 6: Data dash '-' right (border)
        // 7: Data numeric #,##0.00 right (border)
        // 8: Summary label (#F1F5F9 fill, #111827 11pt bold right)
        // 9: Summary Debit (#F1F5F9 fill, #B91C1C 11pt bold right, #,##0.00)
        // 10: Summary Credit (#F1F5F9 fill, #0F766E 11pt bold right, #,##0.00)
        // 11: Summary Running Balance (#FED7AA warm amber fill, #111827 11pt bold right, #,##0.00)
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="6">'
            . '  <font><sz val="10"/><name val="Calibri"/><color rgb="FF111827"/></font>' // 0
            . '  <font><b/><sz val="13"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>' // 1 Banner white
            . '  <font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF111827"/></font>' // 2 Bold dark
            . '  <font><b/><sz val="10.5"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>' // 3 Header white
            . '  <font><b/><sz val="10.5"/><name val="Calibri"/><color rgb="FFB91C1C"/></font>' // 4 Summary red
            . '  <font><b/><sz val="10.5"/><name val="Calibri"/><color rgb="FF0F766E"/></font>' // 5 Summary teal
            . '</fonts>'
            . '<fills count="5">'
            . '  <fill><patternFill patternType="none"/></fill>' // 0
            . '  <fill><patternFill patternType="gray125"/></fill>' // 1
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/></patternFill></fill>' // 2 Dark Navy
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/></patternFill></fill>' // 3 Summary Gray-Slate
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFFDBA74"/></patternFill></fill>' // 4 Amber Net Balance
            . '</fills>'
            . '<borders count="2">'
            . '  <border><left/><right/><top/><bottom/><diagonal/></border>'
            . '  <border>'
            . '    <left style="thin"><color rgb="FF94A3B8"/></left>'
            . '    <right style="thin"><color rgb="FF94A3B8"/></right>'
            . '    <top style="thin"><color rgb="FF94A3B8"/></top>'
            . '    <bottom style="thin"><color rgb="FF94A3B8"/></bottom>'
            . '    <diagonal/>'
            . '  </border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="12">'
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' // 0
            . '  <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 1 Banner
            . '  <xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>' // 2 Info
            . '  <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' // 3 Table Hdr
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 4 Date center
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>' // 5 Desc left
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 6 Dash right
            . '  <xf numFmtId="4" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 7 Amount right
            . '  <xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 8 Summary Label
            . '  <xf numFmtId="4" fontId="4" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 9 Summary Debit
            . '  <xf numFmtId="4" fontId="5" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 10 Summary Credit
            . '  <xf numFmtId="4" fontId="2" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 11 Summary Net Bal
            . '</cellXfs>'
            . '</styleSheet>';
    }

    protected static function workbookXml(string $sheetTitle): string
    {
        $title = htmlspecialchars(mb_substr($sheetTitle, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $title . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    protected static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    protected static function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    protected static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }
}
