<?php

namespace App\Libraries;

use RuntimeException;
use ZipArchive;

/**
 * Zero-dependency CSV & Excel (.xlsx) reader and template generator
 * built on PHP's native ZipArchive + SimpleXML extensions.
 */
class SpreadsheetHelper
{
    public const QUESTION_HEADERS = [
        'category_code',
        'topic_slug',
        'topic_name',
        'question_code',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'option_e',
        'score_a',
        'score_b',
        'score_c',
        'score_d',
        'score_e',
        'correct_option',
        'explanation',
        'difficulty',
        'source_reference',
        'year_tag',
        'package_slugs',
    ];

    public static function sampleQuestionRows(): array
    {
        return [
            [
                'TWK',
                'pilar-negara',
                'Pilar Negara',
                'TWK-IMP-001',
                'Pasal 1 ayat (3) UUD NRI Tahun 1945 menegaskan bahwa Negara Indonesia adalah negara hukum. Konsekuensi utama prinsip tersebut bagi ASN dalam pelayanan publik adalah...',
                'Menjalankan pelayanan publik berdasarkan prosedur hukum yang adil dan tidak diskriminatif',
                'Mengutamakan kepentingan kelompok tertentu demi percepatan birokrasi',
                'Mengabaikan standar operasional jika diminta atasan secara lisan',
                'Menunda layanan publik sampai ada imbalan administrasi tambahan',
                'Menafsirkan peraturan secara sepihak sesuai kenyamanan petugas',
                '5', '0', '0', '0', '0',
                'A',
                'Prinsip negara hukum (rechtsstaat) dalam Pasal 1 ayat (3) UUD 1945 mewajibkan penyelenggara negara termasuk ASN tunduk pada asas legalitas, kepastian hukum, dan kesetaraan di hadapan hukum.',
                'sedang',
                'UUD NRI Tahun 1945 Pasal 1 Ayat (3)',
                '2026',
                '',
            ],
            [
                'TIU',
                'silogisme',
                'Silogisme & Penalaran Logis',
                'TIU-IMP-001',
                'Semua ASN wajib menjunjung tinggi netralitas. Sebagian peserta pelatihan di balai diklat adalah ASN. Simpulan yang paling tepat adalah...',
                'Semua peserta pelatihan di balai diklat wajib menjunjung tinggi netralitas',
                'Sebagian peserta pelatihan di balai diklat wajib menjunjung tinggi netralitas',
                'Tidak ada peserta pelatihan di balai diklat yang merupakan ASN',
                'Semua orang yang netral adalah peserta pelatihan di balai diklat',
                'Sebagian ASN tidak wajib menjunjung tinggi netralitas',
                '0', '5', '0', '0', '0',
                'B',
                'Dari premis "Semua A adalah B" dan "Sebagian C adalah A", kesimpulan logis yang sah adalah "Sebagian C adalah B".',
                'mudah',
                'Kisi-Kisi TIU Verbal Silogisme BKN',
                '2026',
                '',
            ],
            [
                'TKP',
                'pelayanan-publik',
                'Pelayanan Publik',
                'TKP-IMP-001',
                'Saat jam pelayanan hampir tutup, seorang warga lansia datang dari desa jauh untuk mengurus surat keterangan penting yang syaratnya kurang satu fotokopi KTP. Sikap Anda yang paling tepat adalah...',
                'Menolak secara tegas karena jam layanan hampir berakhir',
                'Menyuruhnya pulang dan kembali lagi minggu depan',
                'Membantu memeriksa berkasnya dengan ramah, memandu fotokopi di dekat kantor, dan menyelesaikan layanannya sesuai SOP',
                'Memintanya menitipkan berkas tanpa penjelasan waktu selesai',
                'Mengalihkan ke rekan lain yang juga sedang sibuk tanpa koordinasi',
                '1', '2', '5', '3', '4',
                'C',
                'Nilai maksimal TKP Pelayanan Publik (poin 5) menekankan empati, proaktif membantu kelompok rentan/lansia, ramah, solutif, namun tetap mematuhi SOP.',
                'sedang',
                'KepmenPANRB 321/2024 Aspek Pelayanan Publik',
                '2026',
                '',
            ],
        ];
    }

    /**
     * Parse an uploaded CSV or XLSX file into an array of associative rows keyed by normalized header names.
     */
    public static function parseFile(string $filePath, string $extension): array
    {
        $ext = strtolower(trim($extension));
        if ($ext === 'xlsx') {
            $rawRows = self::parseXlsx($filePath);
        } elseif ($ext === 'csv' || $ext === 'txt') {
            $rawRows = self::parseCsv($filePath);
        } else {
            throw new RuntimeException('Format file tidak didukung. Gunakan file .csv atau .xlsx.');
        }

        if (count($rawRows) < 2) {
            throw new RuntimeException('File kosong atau hanya berisi header tanpa baris data soal.');
        }

        $headerRow = array_shift($rawRows);
        $headers   = [];
        foreach ($headerRow as $idx => $h) {
            $clean = strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)));
            $clean = preg_replace('/[^a-z0-9_]+/', '_', $clean) ?? '';
            $headers[$idx] = trim($clean, '_');
        }

        $records = [];
        foreach ($rawRows as $rIdx => $row) {
            $assoc    = [];
            $hasValue = false;
            foreach ($headers as $colIdx => $colName) {
                if ($colName === '') {
                    continue;
                }
                $val = isset($row[$colIdx]) ? trim((string) $row[$colIdx]) : '';
                if ($val !== '') {
                    $hasValue = true;
                }
                $assoc[$colName] = $val;
            }
            if ($hasValue) {
                $assoc['_row_number'] = $rIdx + 2; // 1-based Excel row index
                $records[]            = $assoc;
            }
        }

        return $records;
    }

    /**
     * Parse CSV with auto-detection of comma vs semicolon delimiter and UTF-8 BOM stripping.
     */
    private static function parseCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka file CSV.');
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return [];
        }

        $firstLine  = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine) ?? $firstLine;
        $commaCount = substr_count($firstLine, ',');
        $semiCount  = substr_count($firstLine, ';');
        $delimiter  = $semiCount > $commaCount ? ';' : ',';

        rewind($handle);
        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $rows[] = $data;
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Parse first worksheet of an OpenXML .xlsx workbook natively using ZipArchive + SimpleXML.
     */
    private static function parseXlsx(string $filePath): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak tersedia untuk membaca file .xlsx. Gunakan format .csv.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('File .xlsx rusak atau tidak dapat dibuka.');
        }

        // 1. Read shared strings table if present
        $sharedStrings = [];
        $ssXml         = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml !== false) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Locate first worksheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', (string) $name)) {
                    $sheetXml = $zip->getFromName((string) $name);
                    break;
                }
            }
        }
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Worksheet tidak ditemukan di dalam file .xlsx.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false || ! isset($sheet->sheetData)) {
            throw new RuntimeException('Struktur XML worksheet .xlsx tidak valid.');
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $rowData = [];
            $maxCol  = -1;

            foreach ($rowNode->c as $cell) {
                $ref      = (string) ($cell['r'] ?? '');
                $colIndex = self::excelColToIndex($ref);
                if ($colIndex < 0) {
                    $colIndex = $maxCol + 1;
                }
                if ($colIndex > $maxCol) {
                    $maxCol = $colIndex;
                }

                $type  = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $idx   = (int) ($cell->v ?? -1);
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                $rowData[$colIndex] = $value;
            }

            if ($maxCol >= 0) {
                $dense = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $dense[] = $rowData[$c] ?? '';
                }
                $rows[] = $dense;
            }
        }

        return $rows;
    }

    private static function excelColToIndex(string $cellRef): int
    {
        if (! preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return -1;
        }
        $letters = strtoupper($m[1]);
        $index   = 0;
        $len     = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    private static function indexToExcelCol(int $index): string
    {
        $col = '';
        $num = $index + 1;
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $col = chr(65 + $mod) . $col;
            $num = intdiv($num - 1, 26);
        }
        return $col;
    }

    /**
     * Build UTF-8 BOM CSV string from headers + rows.
     */
    public static function buildCsvString(array $headers, array $rows): string
    {
        $fp = fopen('php://temp', 'r+b');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, $headers, ',', '"', '');
        foreach ($rows as $row) {
            fputcsv($fp, $row, ',', '"', '');
        }
        rewind($fp);
        $csv = stream_get_contents($fp) ?: '';
        fclose($fp);
        return $csv;
    }

    /**
     * Generate a clean, Excel-compatible .xlsx binary string natively using ZipArchive.
     */
    public static function buildXlsxBinary(array $headers, array $rows, string $sheetTitle = 'Template Soal'): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'casn_xlsx_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk template Excel.');
        }

        $allRows = array_merge([$headers], $rows);
        $escape  = static fn (string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $sheetRowsXml = '';
        foreach ($allRows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetRowsXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $val) {
                $colRef = self::indexToExcelCol($cIdx) . $rowNum;
                $style  = $rowNum === 1 ? ' s="1"' : '';
                $strVal = (string) $val;
                if ($rowNum > 1 && is_numeric($strVal) && ! str_starts_with($strVal, '0') && strlen($strVal) <= 6) {
                    $sheetRowsXml .= '<c r="' . $colRef . '" t="n"><v>' . $escape($strVal) . '</v></c>';
                } else {
                    $sheetRowsXml .= '<c r="' . $colRef . '"' . $style . ' t="inlineStr"><is><t xml:space="preserve">' . $escape($strVal) . '</t></is></c>';
                }
            }
            $sheetRowsXml .= '</row>';
        }

        $safeTitle = mb_substr(preg_replace('/[\[\]:*?\/\\\\]/', '', $sheetTitle) ?: 'Template', 0, 31);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $escape($safeTitle) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0F294A"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $worksheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheetRowsXml . '</sheetData>'
            . '</worksheet>';

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal mengemas template Excel (.xlsx).');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheetXml);
        $zip->close();

        $binary = file_get_contents($tmpFile) ?: '';
        @unlink($tmpFile);

        return $binary;
    }
}
