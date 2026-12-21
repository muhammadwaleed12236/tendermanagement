<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

/**
 * Generates a styled Excel (.xlsx) workbook for Expenditure & Cash Flow Tracker
 * (and Department Daily Expenses) matching the Print Preview theme.
 */
class CashFlowXlsxExporter
{
    public static function generate(array $data, bool $isDepartmentScope = false): string
    {
        $tmpBase = tempnam(sys_get_temp_dir(), 'cfxlsx_');
        if ($tmpBase === false) {
            throw new RuntimeException('Unable to create temporary export file.');
        }
        $xlsxPath = $tmpBase . '.xlsx';
        @unlink($tmpBase);

        $zip = new ZipArchive();
        if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to initialize XLSX archive.');
        }

        $sheetTitle = $isDepartmentScope ? 'Department Daily Expenses' : 'Cash Flow Tracker';
        $bannerTitle = $isDepartmentScope
            ? 'DEPARTMENT DAILY EXPENSES'
            : 'EXPENDITURE & CASH FLOW TRACKER';
        $companyName = $data['companyName'] ?? 'Al-Madina Enterprises';
        $subtitle = $companyName . ' • Detailed Record of Credits, Debits, and Real-Time Balance';

        $rows = $data['rows'] ?? [];
        $totalCredit = (float) ($data['totalCredit'] ?? 0);
        $totalDebit = (float) ($data['totalDebit'] ?? 0);
        $currentBalance = (float) ($data['currentBalance'] ?? 0);

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml($sheetTitle));
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml(
            $bannerTitle,
            $subtitle,
            $rows,
            $totalCredit,
            $totalDebit,
            $currentBalance
        ));

        $zip->close();

        return $xlsxPath;
    }

    protected static function sheetXml(
        string $bannerTitle,
        string $subtitle,
        array $rows,
        float $totalCredit,
        float $totalDebit,
        float $currentBalance
    ): string {
        $merges = [];
        $sheetRows = [];

        // Row 1: Main Title Banner
        $sheetRows[] = self::buildRow(1, [
            1 => ['type' => 's', 'val' => $bannerTitle, 's' => 1],
            2 => ['type' => 's', 'val' => '', 's' => 1],
            3 => ['type' => 's', 'val' => '', 's' => 1],
            4 => ['type' => 's', 'val' => '', 's' => 1],
            5 => ['type' => 's', 'val' => '', 's' => 1],
            6 => ['type' => 's', 'val' => '', 's' => 1],
            7 => ['type' => 's', 'val' => '', 's' => 1],
            8 => ['type' => 's', 'val' => '', 's' => 1],
        ], 30);
        $merges[] = 'A1:H1';

        // Row 2: Subtitle Banner
        $sheetRows[] = self::buildRow(2, [
            1 => ['type' => 's', 'val' => $subtitle, 's' => 2],
            2 => ['type' => 's', 'val' => '', 's' => 2],
            3 => ['type' => 's', 'val' => '', 's' => 2],
            4 => ['type' => 's', 'val' => '', 's' => 2],
            5 => ['type' => 's', 'val' => '', 's' => 2],
            6 => ['type' => 's', 'val' => '', 's' => 2],
            7 => ['type' => 's', 'val' => '', 's' => 2],
            8 => ['type' => 's', 'val' => '', 's' => 2],
        ], 20);
        $merges[] = 'A2:H2';

        // Row 3: Spacer
        $sheetRows[] = self::buildRow(3, [], 8);

        // Row 4: KPI Header Strip (Credit | Debit | Current Balance)
        $sheetRows[] = self::buildRow(4, [
            1 => ['type' => 's', 'val' => 'TOTAL CREDIT (INFLOW)', 's' => 3],
            2 => ['type' => 's', 'val' => '', 's' => 3],
            3 => ['type' => 's', 'val' => '', 's' => 3],
            4 => ['type' => 's', 'val' => 'TOTAL DEBIT (OUTFLOW)', 's' => 4],
            5 => ['type' => 's', 'val' => '', 's' => 4],
            6 => ['type' => 's', 'val' => 'CURRENT BALANCE (PKR)', 's' => 5],
            7 => ['type' => 's', 'val' => '', 's' => 5],
            8 => ['type' => 's', 'val' => '', 's' => 5],
        ], 20);
        $merges[] = 'A4:C4';
        $merges[] = 'D4:E4';
        $merges[] = 'F4:H4';

        // Row 5: KPI Values Strip
        $sheetRows[] = self::buildRow(5, [
            1 => ['type' => 'n', 'val' => $totalCredit, 's' => 6],
            2 => ['type' => 's', 'val' => '', 's' => 6],
            3 => ['type' => 's', 'val' => '', 's' => 6],
            4 => ['type' => 'n', 'val' => $totalDebit, 's' => 7],
            5 => ['type' => 's', 'val' => '', 's' => 7],
            6 => ['type' => 'n', 'val' => $currentBalance, 's' => 8],
            7 => ['type' => 's', 'val' => '', 's' => 8],
            8 => ['type' => 's', 'val' => '', 's' => 8],
        ], 24);
        $merges[] = 'A5:C5';
        $merges[] = 'D5:E5';
        $merges[] = 'F5:H5';

        // Row 6: Spacer
        $sheetRows[] = self::buildRow(6, [], 10);

        // Row 7: Table Headers
        $headers = [
            1 => 'Form ID',
            2 => 'Date',
            3 => 'Cost Centre',
            4 => 'Department',
            5 => 'Description / Particulars',
            6 => 'Credit (Inflow) (+)',
            7 => 'Debit (Outflow) (-)',
            8 => 'Balance (PKR)',
        ];
        $hdrCells = [];
        foreach ($headers as $cIdx => $hText) {
            $hdrCells[$cIdx] = ['type' => 's', 'val' => $hText, 's' => 9];
        }
        $sheetRows[] = self::buildRow(7, $hdrCells, 26);

        // Data rows
        $rowNum = 8;
        foreach ($rows as $r) {
            $cr = (float) ($r['credit'] ?? 0);
            $db = (float) ($r['debit'] ?? 0);
            $bal = (float) ($r['balance'] ?? 0);
            $formId = (string) ($r['form_id'] ?? ('CF-' . str_pad((string) ($r['sn'] ?? ($rowNum - 7)), 3, '0', STR_PAD_LEFT)));
            $desc = (string) ($r['description'] ?? '-');
            $lines = max(1, (int) ceil(mb_strlen($desc) / 48));
            $rowHeight = max(22, $lines * 16);

            $sheetRows[] = self::buildRow($rowNum, [
                1 => ['type' => 's', 'val' => $formId, 's' => 10],
                2 => ['type' => 's', 'val' => (string) ($r['date_formatted'] ?? '-'), 's' => 10],
                3 => ['type' => 's', 'val' => (string) ($r['cost_centre'] ?? '-'), 's' => 11],
                4 => ['type' => 's', 'val' => (string) ($r['department_name'] ?? '-'), 's' => 10],
                5 => ['type' => 's', 'val' => $desc, 's' => 12],
                6 => $cr > 0
                    ? ['type' => 'n', 'val' => $cr, 's' => 13]
                    : ['type' => 'n', 'val' => 0, 's' => 14],
                7 => ['type' => 'n', 'val' => $db, 's' => 15],
                8 => ['type' => 'n', 'val' => $bal, 's' => 16],
            ], $rowHeight);
            $rowNum++;
        }

        // Totals Row
        $sheetRows[] = self::buildRow($rowNum, [
            1 => ['type' => 's', 'val' => 'TOTAL', 's' => 17],
            2 => ['type' => 's', 'val' => '', 's' => 17],
            3 => ['type' => 's', 'val' => '', 's' => 17],
            4 => ['type' => 's', 'val' => '', 's' => 17],
            5 => ['type' => 's', 'val' => '', 's' => 17],
            6 => ['type' => 'n', 'val' => $totalCredit, 's' => 18],
            7 => ['type' => 'n', 'val' => $totalDebit, 's' => 19],
            8 => ['type' => 'n', 'val' => $currentBalance, 's' => 20],
        ], 24);
        $merges[] = "A{$rowNum}:E{$rowNum}";

        $colsXml = '<cols>'
            . '<col min="1" max="1" width="13" customWidth="1"/>'
            . '<col min="2" max="2" width="13" customWidth="1"/>'
            . '<col min="3" max="3" width="15" customWidth="1"/>'
            . '<col min="4" max="4" width="24" customWidth="1"/>'
            . '<col min="5" max="5" width="44" customWidth="1"/>'
            . '<col min="6" max="6" width="20" customWidth="1"/>'
            . '<col min="7" max="7" width="20" customWidth="1"/>'
            . '<col min="8" max="8" width="20" customWidth="1"/>'
            . '</cols>';

        $mergeXml = '';
        if (!empty($merges)) {
            $mergeXml = '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $ref) {
                $mergeXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . $colsXml
            . '<sheetData>' . implode('', $sheetRows) . '</sheetData>'
            . $mergeXml
            . '<pageSetup orientation="landscape" paperSize="9"/>'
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
        // 1: Banner title (Royal Blue #0866D9 fill, white 14pt bold center)
        // 2: Banner subtitle (#EEF5FF fill, navy #0B2863 10pt center)
        // 3: KPI Credit header (#087A20 fill, white 10pt bold center)
        // 4: KPI Debit header (#DC2626 fill, white 10pt bold center)
        // 5: KPI Balance header (#0755B8 fill, white 10pt bold center)
        // 6: KPI Credit val (#DCFCE7 fill, #14532D 13pt bold center, #,##0.00)
        // 7: KPI Debit val (#FEE2E2 fill, #991B1B 13pt bold center, #,##0.00)
        // 8: KPI Balance val (#DBEAFE fill, #0B2863 13pt bold center, #,##0.00)
        // 9: Table Header (#0B66D4 fill, white 10.5pt bold center wrapped)
        // 10: Data center text (Form ID / Date / Dept)
        // 11: Data CC center bold (#0B2863 on #EFF6FF)
        // 12: Data Description (left wrapped)
        // 13: Data Credit non-zero (#FDE68A highlight, #78350F bold right, #,##0.00)
        // 14: Data Credit zero (#FFFFFF, #64748B right, #,##0.00)
        // 15: Data Debit (#FFFFFF, #991B1B bold right, #,##0.00)
        // 16: Data Balance (#F0F7FF, #0B2863 bold right, #,##0.00)
        // 17: Total Label (#0B66D4 fill, white bold right)
        // 18: Total Credit (#FDE68A fill, #111827 bold right, #,##0.00)
        // 19: Total Debit (#FEE2E2 fill, #991B1B bold right, #,##0.00)
        // 20: Total Balance (#DBEAFE fill, #0B2863 bold right, #,##0.00)
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="PKR #,##0.00"/></numFmts>'
            . '<fonts count="10">'
            . '  <font><sz val="10"/><name val="Calibri"/><color rgb="FF111827"/></font>' // 0
            . '  <font><b/><sz val="14"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>' // 1
            . '  <font><sz val="10"/><name val="Calibri"/><color rgb="FF0B2863"/></font>' // 2
            . '  <font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>' // 3
            . '  <font><b/><sz val="12"/><name val="Calibri"/><color rgb="FF14532D"/></font>' // 4
            . '  <font><b/><sz val="12"/><name val="Calibri"/><color rgb="FF991B1B"/></font>' // 5
            . '  <font><b/><sz val="12"/><name val="Calibri"/><color rgb="FF0B2863"/></font>' // 6
            . '  <font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF78350F"/></font>' // 7
            . '  <font><sz val="10"/><name val="Calibri"/><color rgb="FF64748B"/></font>' // 8
            . '  <font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF991B1B"/></font>' // 9
            . '</fonts>'
            . '<fills count="12">'
            . '  <fill><patternFill patternType="none"/></fill>' // 0
            . '  <fill><patternFill patternType="gray125"/></fill>' // 1
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FF0866D9"/></patternFill></fill>' // 2 Royal Blue
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFEEF5FF"/></patternFill></fill>' // 3 Soft Ice Blue
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FF087A20"/></patternFill></fill>' // 4 Green
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFDC2626"/></patternFill></fill>' // 5 Red
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FF0755B8"/></patternFill></fill>' // 6 Blue
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>' // 7 Green Tint
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>' // 8 Red Tint
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/></patternFill></fill>' // 9 Blue Tint
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFFDE68A"/></patternFill></fill>' // 10 Amber Credit
            . '  <fill><patternFill patternType="solid"><fgColor rgb="FFF0F7FF"/></patternFill></fill>' // 11 Balance Tint
            . '</fills>'
            . '<borders count="2">'
            . '  <border><left/><right/><top/><bottom/><diagonal/></border>'
            . '  <border>'
            . '    <left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '    <right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '    <top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '    <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '    <diagonal/>'
            . '  </border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="21">'
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' // 0
            . '  <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 1 Banner
            . '  <xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 2 Subtitle
            . '  <xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 3 KPI Cr hdr
            . '  <xf numFmtId="0" fontId="3" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 4 KPI Db hdr
            . '  <xf numFmtId="0" fontId="3" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 5 KPI Bal hdr
            . '  <xf numFmtId="164" fontId="4" fillId="7" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 6 KPI Cr val
            . '  <xf numFmtId="164" fontId="5" fillId="8" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 7 KPI Db val
            . '  <xf numFmtId="164" fontId="6" fillId="9" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 8 KPI Bal val
            . '  <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' // 9 Tbl Hdr
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' // 10 Center text
            . '  <xf numFmtId="0" fontId="6" fillId="11" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' // 11 CC center
            . '  <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>' // 12 Desc left
            . '  <xf numFmtId="4" fontId="7" fillId="10" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 13 Credit > 0
            . '  <xf numFmtId="4" fontId="8" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 14 Credit 0
            . '  <xf numFmtId="4" fontId="9" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 15 Debit
            . '  <xf numFmtId="4" fontId="6" fillId="11" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 16 Balance
            . '  <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 17 Total Label
            . '  <xf numFmtId="4" fontId="7" fillId="10" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 18 Total Cr
            . '  <xf numFmtId="4" fontId="5" fillId="8" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 19 Total Db
            . '  <xf numFmtId="4" fontId="6" fillId="9" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 20 Total Bal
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
