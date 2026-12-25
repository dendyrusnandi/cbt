<?php

class ExcelHelper
{
    /**
     * Read .xlsx or .csv file into an array of associative rows using the first row as column headers.
     */
    public static function readAssoc(string $filePath, ?string $originalName = null): array
    {
        $ext = strtolower(pathinfo($originalName ?: $filePath, PATHINFO_EXTENSION));
        if ($ext === 'csv') {
            $rawRows = self::readCsv($filePath);
        } else {
            $rawRows = self::readXlsx($filePath);
        }

        if (count($rawRows) < 2) {
            return [];
        }

        $headers = array_map(function ($h) {
            $h = strtolower(trim((string) $h));
            $h = preg_replace('/\s+/', '_', $h);
            return $h;
        }, $rawRows[0]);

        $result = [];
        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $assoc = [];
            $hasValue = false;
            foreach ($headers as $colIdx => $key) {
                if ($key === '') continue;
                $val = $row[$colIdx] ?? '';
                if (is_string($val) && trim($val) !== '') {
                    $hasValue = true;
                } elseif (!is_string($val) && $val !== null && $val !== '') {
                    $hasValue = true;
                }
                $assoc[$key] = $val;
            }
            if ($hasValue) {
                $result[] = $assoc;
            }
        }

        return $result;
    }

    private static function readCsv(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
        }
        return $rows;
    }

    private static function colLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    private static function readXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('Gagal membuka file Excel (.xlsx). Pastikan format file valid.');
        }

        // Load shared strings
        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $ss = @simplexml_load_string($ssXml);
            if ($ss !== false) {
                foreach ($ss->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        // Load first worksheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            // Try finding first sheet
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#', $name)) {
                    $sheetXml = $zip->getFromName($name);
                    break;
                }
            }
        }
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false || !isset($sheet->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $rowArr = [];
            $maxCol = -1;
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colIdx = $maxCol + 1;
                if (preg_match('/^([A-Z]+)/i', $ref, $m)) {
                    $colIdx = self::colLettersToIndex($m[1]);
                }
                while ($maxCol + 1 < $colIdx) {
                    $maxCol++;
                    $rowArr[$maxCol] = '';
                }
                $type = (string) $cell['t'];
                $val = '';
                if ($type === 's') {
                    $idx = (int) $cell->v;
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $val = (string) $cell->is->t;
                    } elseif (isset($cell->is->r)) {
                        foreach ($cell->is->r as $r) {
                            $val .= (string) $r->t;
                        }
                    }
                } elseif ($type === 'b') {
                    $val = ((string) $cell->v) === '1' ? 'TRUE' : 'FALSE';
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                $rowArr[$colIdx] = $val;
                $maxCol = max($maxCol, $colIdx);
            }
            $rows[] = $rowArr;
        }

        return $rows;
    }

    private static function indexToColLetters(int $index): string
    {
        $letters = '';
        $index++;
        while ($index > 0) {
            $rem = ($index - 1) % 26;
            $letters = chr(65 + $rem) . $letters;
            $index = intdiv($index - 1, 26);
        }
        return $letters;
    }

    /**
     * Generate and download a real styled .xlsx workbook using native PHP ZipArchive.
     */
    public static function downloadXlsx(string $filename, array $headers, array $rows, bool $styled = true): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'cbt_xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Cannot create XLSX archive');
        }

        $allRows = array_merge([$headers], $rows);
        $numCols = count($headers);
        $colWidths = array_fill(0, $numCols, 10);

        foreach ($allRows as $r) {
            foreach ($r as $cIdx => $cellVal) {
                $len = mb_strlen((string) $cellVal);
                if (isset($colWidths[$cIdx]) && $len + 4 > $colWidths[$cIdx]) {
                    $colWidths[$cIdx] = min(60, $len + 4);
                }
            }
        }

        $colsXml = '<cols>';
        for ($c = 0; $c < $numCols; $c++) {
            $w = $colWidths[$c];
            $idx = $c + 1;
            $colsXml .= "<col min=\"{$idx}\" max=\"{$idx}\" width=\"{$w}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $sheetDataXml = '<sheetData>';
        foreach ($allRows as $rIdx => $r) {
            $rowNum = $rIdx + 1;
            $styleId = $styled ? ($rIdx === 0 ? 1 : 2) : 0;
            $sheetDataXml .= "<row r=\"{$rowNum}\">";
            for ($c = 0; $c < $numCols; $c++) {
                $val = $r[$c] ?? '';
                $ref = self::indexToColLetters($c) . $rowNum;
                $sAttr = $styleId > 0 ? " s=\"{$styleId}\"" : '';
                if (is_int($val) || is_float($val)) {
                    $sheetDataXml .= "<c r=\"{$ref}\"{$sAttr}><v>{$val}</v></c>";
                } else {
                    $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $sheetDataXml .= "<c r=\"{$ref}\" t=\"inlineStr\"{$sAttr}><is><t>{$escaped}</t></is></c>";
                }
            }
            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . $sheetDataXml
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFF00"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF000000"/></left><right style="thin"><color rgb="FF000000"/></right><top style="thin"><color rgb="FF000000"/></top><bottom style="thin"><color rgb="FF000000"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Content-Length: ' . filesize($tmpFile));
        header('Cache-Control: max-age=0');
        readfile($tmpFile);
        @unlink($tmpFile);
        exit;
    }
}
