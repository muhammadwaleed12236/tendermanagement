<?php

namespace App\Services;

use ZipArchive;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SimpleXlsxExporter
{
    /**
     * Generate a genuine OpenXML Excel (.xlsx) file and return a BinaryFileResponse download.
     *
     * @param string $fileName
     * @param array $headers
     * @param array $rows
     * @param array|null $colWidths
     * @param array|null $summaryRow
     * @return BinaryFileResponse
     */
    public static function download(string $fileName, array $headers, array $rows, ?array $colWidths = null, ?array $summaryRow = null): BinaryFileResponse
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' .
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' .
            '<Default Extension="xml" ContentType="application/xml"/>' .
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' .
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' .
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' .
            '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' .
            '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' .
            '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' .
            '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' .
            '<bookViews><workbookView xWindow="0" yWindow="0" windowWidth="20480" windowHeight="10240"/></bookViews>' .
            '<sheets><sheet name="EPADS Records" sheetId="1" r:id="rId1"/></sheets>' .
            '</workbook>';
        $zip->addFromString('xl/workbook.xml', $wb);

        // 5. xl/styles.xml
        // Style 0 = default, Style 1 = Header (Dark Navy Fill, White Bold Font), Style 2 = Summary/Total row bold
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' .
            '<fonts count="3">' .
            '<font><sz val="11"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>' .
            '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>' .
            '<font><b/><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/><family val="2"/></font>' .
            '</fonts>' .
            '<fills count="4">' .
            '<fill><patternFill patternType="none"/></fill>' .
            '<fill><patternFill patternType="gray125"/></fill>' .
            '<fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/></patternFill></fill>' . // Dark Navy #0f172a
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/></patternFill></fill>' . // Soft light slate #f1f5f9
            '</fills>' .
            '<borders count="2">' .
            '<border><left/><right/><top/><bottom/><diagonal/></border>' .
            '<border>' .
            '<left style="thin"><color rgb="FFE2E8F0"/></left>' .
            '<right style="thin"><color rgb="FFE2E8F0"/></right>' .
            '<top style="thin"><color rgb="FFE2E8F0"/></top>' .
            '<bottom style="thin"><color rgb="FFE2E8F0"/></bottom>' .
            '</border>' .
            '</borders>' .
            '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>' .
            '<cellXfs count="6">' .
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>' . // 0: Normal data cell
            '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' . // 1: Header cell
            '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>' . // 2: Summary row
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' . // 3: Centered cell
            '<xf numFmtId="4" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' . // 4: Right-aligned currency/number
            '<xf numFmtId="4" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>' . // 5: Summary right-aligned number
            '</cellXfs>' .
            '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml
        $colLetters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
        
        $sheetData = '';
        $rIdx = 1;

        // Header Row
        $sheetData .= '<row r="' . $rIdx . '" ht="28" customHeight="1">';
        foreach ($headers as $cIdx => $headerText) {
            $colLetter = $colLetters[$cIdx] ?? 'A';
            $cellRef = $colLetter . $rIdx;
            $safeText = htmlspecialchars((string) $headerText, ENT_XML1, 'UTF-8');
            $sheetData .= '<c r="' . $cellRef . '" t="inlineStr" s="1"><is><t>' . $safeText . '</t></is></c>';
        }
        $sheetData .= '</row>';
        $rIdx++;

        // Data Rows
        foreach ($rows as $row) {
            $sheetData .= '<row r="' . $rIdx . '" ht="22" customHeight="1">';
            foreach (array_values($row) as $cIdx => $cellValue) {
                $colLetter = $colLetters[$cIdx] ?? 'A';
                $cellRef = $colLetter . $rIdx;
                
                if ($cIdx === 7) {
                    $styleId = '4';
                } elseif (in_array($cIdx, [0, 1, 4, 6, 8, 9])) {
                    $styleId = '3';
                } else {
                    $styleId = '0';
                }

                if (is_numeric($cellValue) && !str_starts_with((string)$cellValue, '0') && strlen((string)$cellValue) < 15) {
                    $sheetData .= '<c r="' . $cellRef . '" t="n" s="' . $styleId . '"><v>' . $cellValue . '</v></c>';
                } else {
                    $safeText = htmlspecialchars((string) $cellValue, ENT_XML1, 'UTF-8');
                    $sheetData .= '<c r="' . $cellRef . '" t="inlineStr" s="' . $styleId . '"><is><t>' . $safeText . '</t></is></c>';
                }
            }
            $sheetData .= '</row>';
            $rIdx++;
        }

        // Summary Row (if provided)
        if ($summaryRow) {
            $sheetData .= '<row r="' . $rIdx . '" ht="24" customHeight="1">';
            foreach (array_values($summaryRow) as $cIdx => $sumVal) {
                $colLetter = $colLetters[$cIdx] ?? 'A';
                $cellRef = $colLetter . $rIdx;
                $sumStyleId = ($cIdx === 7) ? '5' : '2';

                if ($cIdx === 7 && is_numeric($sumVal)) {
                    $sheetData .= '<c r="' . $cellRef . '" t="n" s="' . $sumStyleId . '"><v>' . $sumVal . '</v></c>';
                } else {
                    $safeText = htmlspecialchars((string) $sumVal, ENT_XML1, 'UTF-8');
                    $sheetData .= '<c r="' . $cellRef . '" t="inlineStr" s="' . $sumStyleId . '"><is><t>' . $safeText . '</t></is></c>';
                }
            }
            $sheetData .= '</row>';
        }

        // Column widths
        $colsXml = '';
        if ($colWidths) {
            $colsXml = '<cols>';
            foreach ($colWidths as $i => $width) {
                $colNum = $i + 1;
                $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' .
            $colsXml .
            '<sheetData>' . $sheetData . '</sheetData>' .
            '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return response()->download(
            $tempPath,
            $fileName,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]
        )->deleteFileAfterSend(true);
    }
}
