<?php

namespace App\Services;

use Carbon\Carbon;
use ZipArchive;

class AdvanceLedgerXlsxExporter
{
    /**
     * Build a formatted .xlsx file for a Customer Advance Ledger Statement.
     *
     * @param  string  $companyName
     * @param  array<string, string>  $customerProfile
     * @param  array<string, mixed>  $ledger
     * @return string  Path to generated temp XLSX file
     */
    public static function generate(string $companyName, array $customerProfile, array $ledger): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'adv_ledger_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create XLSX archive.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml('Advance Ledger'));
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml($companyName, $customerProfile, $ledger));

        $zip->close();

        return $tmpFile;
    }

    private static function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function sheetXml(string $companyName, array $profile, array $ledger): string
    {
        $colsXml = '<cols>'
            . '<col min="1" max="1" width="16" customWidth="1"/>'
            . '<col min="2" max="2" width="46" customWidth="1"/>'
            . '<col min="3" max="3" width="20" customWidth="1"/>'
            . '<col min="4" max="4" width="20" customWidth="1"/>'
            . '<col min="5" max="5" width="24" customWidth="1"/>'
            . '</cols>';

        $sheetData = '<sheetData>';

        // Row 1: Company / Ledger Title
        $sheetData .= '<row r="1" ht="26" customHeight="1">'
            . '<c r="A1" t="inlineStr" s="1"><is><t>' . self::xmlEscape(strtoupper($companyName) . ' - ADVANCE PAYMENT LEDGER STATEMENT') . '</t></is></c>'
            . '<c r="B1" t="inlineStr" s="1"><is><t></t></is></c>'
            . '<c r="C1" t="inlineStr" s="1"><is><t></t></is></c>'
            . '<c r="D1" t="inlineStr" s="1"><is><t></t></is></c>'
            . '<c r="E1" t="inlineStr" s="1"><is><t>Generated: ' . Carbon::now()->format('d-M-Y') . '</t></is></c>'
            . '</row>';

        // Row 2: Customer Name & Department
        $sheetData .= '<row r="2" ht="20" customHeight="1">'
            . '<c r="A2" t="inlineStr" s="2"><is><t>Customer Name:</t></is></c>'
            . '<c r="B2" t="inlineStr" s="3"><is><t>' . self::xmlEscape((string) ($profile['name'] ?? '-')) . '</t></is></c>'
            . '<c r="C2" t="inlineStr" s="2"><is><t>Department:</t></is></c>'
            . '<c r="D2" t="inlineStr" s="3"><is><t>' . self::xmlEscape((string) ($profile['department'] ?? '-')) . '</t></is></c>'
            . '<c r="E2" t="inlineStr" s="3"><is><t></t></is></c>'
            . '</row>';

        // Row 3: Mobile & Address
        $sheetData .= '<row r="3" ht="20" customHeight="1">'
            . '<c r="A3" t="inlineStr" s="2"><is><t>Mobile Number:</t></is></c>'
            . '<c r="B3" t="inlineStr" s="3"><is><t>' . self::xmlEscape((string) ($profile['mobile'] ?? '-')) . '</t></is></c>'
            . '<c r="C3" t="inlineStr" s="2"><is><t>Address:</t></is></c>'
            . '<c r="D3" t="inlineStr" s="3"><is><t>' . self::xmlEscape((string) ($profile['address'] ?? '-')) . '</t></is></c>'
            . '<c r="E3" t="inlineStr" s="3"><is><t></t></is></c>'
            . '</row>';

        // Row 4: Blank spacer
        $sheetData .= '<row r="4" ht="10" customHeight="1"></row>';

        // Row 5: Column Headers
        $headers = ['Date', 'Description / Remarks', 'Debit (+) (PKR)', 'Credit (-) (PKR)', 'Running Balance (PKR)'];
        $letters = ['A', 'B', 'C', 'D', 'E'];
        $sheetData .= '<row r="5" ht="24" customHeight="1">';
        foreach ($headers as $idx => $h) {
            $sheetData .= '<c r="' . $letters[$idx] . '5" t="inlineStr" s="1"><is><t>' . self::xmlEscape($h) . '</t></is></c>';
        }
        $sheetData .= '</row>';

        // Row 6: Opening Balance
        $sheetData .= '<row r="6" ht="20" customHeight="1">'
            . '<c r="A6" t="inlineStr" s="3"><is><t>-</t></is></c>'
            . '<c r="B6" t="inlineStr" s="3"><is><t>Opening Balance</t></is></c>'
            . '<c r="C6" t="inlineStr" s="3"><is><t>-</t></is></c>'
            . '<c r="D6" t="inlineStr" s="3"><is><t>-</t></is></c>'
            . '<c r="E6" s="6"><v>' . (float) ($ledger['opening_balance'] ?? 0) . '</v></c>'
            . '</row>';

        $rowNum = 7;
        foreach ($ledger['rows'] as $row) {
            $dateStr = $row['date'] instanceof Carbon ? $row['date']->format('d-M-Y') : (string) $row['date'];
            $desc = (string) $row['description'];
            $debit = (float) $row['debit'];
            $credit = (float) $row['credit'];
            $balance = (float) $row['running_balance'];

            $sheetData .= '<row r="' . $rowNum . '" ht="20" customHeight="1">';
            $sheetData .= '<c r="A' . $rowNum . '" t="inlineStr" s="3"><is><t>' . self::xmlEscape($dateStr) . '</t></is></c>';
            $sheetData .= '<c r="B' . $rowNum . '" t="inlineStr" s="7"><is><t>' . self::xmlEscape($desc) . '</t></is></c>';
            $sheetData .= $debit > 0
                ? '<c r="C' . $rowNum . '" s="4"><v>' . $debit . '</v></c>'
                : '<c r="C' . $rowNum . '" t="inlineStr" s="3"><is><t>-</t></is></c>';
            $sheetData .= $credit > 0
                ? '<c r="D' . $rowNum . '" s="5"><v>' . $credit . '</v></c>'
                : '<c r="D' . $rowNum . '" t="inlineStr" s="3"><is><t>-</t></is></c>';
            $sheetData .= '<c r="E' . $rowNum . '" s="6"><v>' . $balance . '</v></c>';
            $sheetData .= '</row>';
            $rowNum++;
        }

        // Final Summary Row
        $sheetData .= '<row r="' . $rowNum . '" ht="24" customHeight="1">'
            . '<c r="A' . $rowNum . '" t="inlineStr" s="8"><is><t></t></is></c>'
            . '<c r="B' . $rowNum . '" t="inlineStr" s="8"><is><t>TOTAL SUMMARY</t></is></c>'
            . '<c r="C' . $rowNum . '" s="9"><v>' . (float) $ledger['total_debit'] . '</v></c>'
            . '<c r="D' . $rowNum . '" s="10"><v>' . (float) $ledger['total_credit'] . '</v></c>'
            . '<c r="E' . $rowNum . '" s="11"><v>' . (float) $ledger['net_outstanding'] . '</v></c>'
            . '</row>';

        $sheetData .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0"><pane ySplit="5" topLeftCell="A6" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . $colsXml
            . $sheetData
            . '</worksheet>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1">'
            . '<numFmt numFmtId="164" formatCode="#,##0.00"/>'
            . '</numFmts>'
            . '<fonts count="6">'
            . '<font><sz val="11"/><name val="Calibri"/></font>' // 0: normal
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>' // 1: bold white
            . '<font><b/><sz val="11"/><color rgb="FF0E2443"/><name val="Calibri"/></font>' // 2: bold navy
            . '<font><b/><sz val="11"/><color rgb="FFB91C1C"/><name val="Calibri"/></font>' // 3: red bold
            . '<font><b/><sz val="11"/><color rgb="FF15803D"/><name val="Calibri"/></font>' // 4: green bold
            . '<font><b/><sz val="11"/><color rgb="FF0E2443"/><name val="Calibri"/></font>' // 5: navy bold
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0E2443"/></patternFill></fill>' // 2: navy header
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F6FB"/></patternFill></fill>' // 3: soft blue summary
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE8F1FF"/></patternFill></fill>' // 4: highlight net
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFD5E0EC"/></left><right style="thin"><color rgb="FFD5E0EC"/></right><top style="thin"><color rgb="FFD5E0EC"/></top><bottom style="thin"><color rgb="FFD5E0EC"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="12">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' // 0
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' // 1: navy header
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>' // 2: meta label
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' // 3: centered text
            . '<xf numFmtId="164" fontId="3" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 4: red debit money
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 5: green credit money
            . '<xf numFmtId="164" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 6: bold running balance
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>' // 7: left description
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 8: summary label
            . '<xf numFmtId="164" fontId="3" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 9: summary debit
            . '<xf numFmtId="164" fontId="4" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 10: summary credit
            . '<xf numFmtId="164" fontId="2" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' // 11: summary net balance
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private static function workbookXml(string $sheetName): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::xmlEscape($sheetName) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }
}
