<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExportUpdateSql extends BaseCommand
{
    protected $group       = 'CASNEXAM';
    protected $name        = 'casn:export-update-2026';
    protected $description = 'Export incremental MySQL update script for the 2025/2026 FR question pack to database/update_bank_soal_2025_2026.sql';

    public function run(array $params)
    {
        $db  = \Config\Database::connect();
        $dir = ROOTPATH . 'database';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $outFile = $dir . DIRECTORY_SEPARATOR . 'update_bank_soal_2025_2026.sql';

        $quote = static function ($val): string {
            if ($val === null) {
                return 'NULL';
            }
            if (is_int($val) || is_float($val)) {
                return (string) $val;
            }
            $escaped = str_replace(
                ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                ["\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"],
                (string) $val
            );
            return "'" . $escaped . "'";
        };

        $sql   = [];
        $sql[] = '-- ==========================================================================';
        $sql[] = '-- CASNEXAM — SQL Update Bank Soal FR CPNS & PPPK 2025/2026 (+40 Soal Baru)';
        $sql[] = '-- Aman dijalankan berulang (Idempotent / INSERT IGNORE + relasi by code/slug)';
        $sql[] = '-- Generated at: ' . date('Y-m-d H:i:s');
        $sql[] = '-- ==========================================================================';
        $sql[] = 'USE `casnexam`;';
        $sql[] = '';

        // 1. New References (3 latest)
        $refs = $db->table('references_catalog')
            ->whereIn('title', [
                'UU Nomor 59 Tahun 2024 tentang RPJPN 2025–2045 (Visi Indonesia Emas 2045)',
                'Perpres Nomor 82 Tahun 2023 tentang Percepatan Transformasi Digital & GovTech Indonesia (INA Digital)',
                'Perpres Nomor 95 Tahun 2018 (SPBE) & Perpres Nomor 39 Tahun 2019 (Satu Data Indonesia)',
            ])
            ->get()
            ->getResultArray();

        $sql[] = '-- 1. Tambah 3 Referensi Regulasi Terbaru 2024-2026';
        foreach ($refs as $r) {
            $sql[] = sprintf(
                "INSERT INTO `references_catalog` (`title`, `ref_type`, `issuer`, `year`, `summary`, `key_points`, `url`, `created_at`)\n"
                . "SELECT %s, %s, %s, %s, %s, %s, %s, %s\n"
                . "WHERE NOT EXISTS (SELECT 1 FROM `references_catalog` WHERE `title` = %s);",
                $quote($r['title']),
                $quote($r['ref_type']),
                $quote($r['issuer']),
                $quote($r['year']),
                $quote($r['summary']),
                $quote($r['key_points']),
                $quote($r['url']),
                $quote($r['created_at']),
                $quote($r['title'])
            );
        }
        $sql[] = '';

        // 2. New 40 Questions (year_tag = '2026')
        $questions = $db->table('questions AS q')
            ->select('q.*, c.code AS cat_code, t.slug AS topic_slug')
            ->join('categories AS c', 'c.id = q.category_id')
            ->join('topics AS t', 't.id = q.topic_id')
            ->where('q.year_tag', '2026')
            ->orderBy('q.id', 'ASC')
            ->get()
            ->getResultArray();

        $sql[] = '-- 2. Tambah ' . count($questions) . ' Soal Terbaru FR SKD CPNS, PPPK & SKB 2025/2026';
        foreach ($questions as $q) {
            $sql[] = sprintf(
                "INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (\n"
                . "  (SELECT `id` FROM `categories` WHERE `code` = %s LIMIT 1),\n"
                . "  (SELECT `id` FROM `topics` WHERE `slug` = %s LIMIT 1),\n"
                . "  %s, %s, %s, %s, %s, %s, %s, %s, %d, %d, %d, %d, %d, %s, %s, %s, %s, %s, %s, %s\n"
                . ");",
                $quote($q['cat_code']),
                $quote($q['topic_slug']),
                $quote($q['question_code']),
                $quote($q['question_text']),
                $quote($q['question_svg']),
                $quote($q['option_a']),
                $quote($q['option_b']),
                $quote($q['option_c']),
                $quote($q['option_d']),
                $quote($q['option_e']),
                (int) $q['score_a'],
                (int) $q['score_b'],
                (int) $q['score_c'],
                (int) $q['score_d'],
                (int) $q['score_e'],
                $quote($q['correct_option']),
                $quote($q['explanation']),
                $quote($q['difficulty']),
                $quote($q['source_reference']),
                $quote($q['year_tag']),
                $quote($q['created_at']),
                $quote($q['updated_at'])
            );
        }
        $sql[] = '';

        // 3. New Exam Package
        $pkg = $db->table('exam_packages')->where('slug', 'tryout-fr-skd-cpns-2025-2026')->get()->getRowArray();
        if ($pkg) {
            $sql[] = '-- 3. Tambah Paket Tryout Baru: Tryout FR SKD CPNS 2025/2026 Terbaru';
            $sql[] = sprintf(
                "INSERT IGNORE INTO `exam_packages` (`slug`, `title`, `subtitle`, `exam_group`, `mode`, `duration_minutes`, `passing_info`, `badge_color`, `is_featured`, `description`, `created_at`, `updated_at`) VALUES (%s, %s, %s, %s, %s, %d, %s, %s, %d, %s, %s, %s);",
                $quote($pkg['slug']),
                $quote($pkg['title']),
                $quote($pkg['subtitle']),
                $quote($pkg['exam_group']),
                $quote($pkg['mode']),
                (int) $pkg['duration_minutes'],
                $quote($pkg['passing_info']),
                $quote($pkg['badge_color']),
                (int) $pkg['is_featured'],
                $quote($pkg['description']),
                $quote($pkg['created_at']),
                $quote($pkg['updated_at'])
            );
            $sql[] = '';
        }

        // 4. Package-Question mappings for all 2026 questions
        $mappings = $db->table('package_questions AS pq')
            ->select('ep.slug AS pkg_slug, q.question_code, pq.sort_order')
            ->join('exam_packages AS ep', 'ep.id = pq.package_id')
            ->join('questions AS q', 'q.id = pq.question_id')
            ->where('q.year_tag', '2026')
            ->orderBy('pq.package_id', 'ASC')
            ->orderBy('pq.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $sql[] = '-- 4. Hubungkan Soal Baru ke Paket Simulasi CAT (Paket FR Baru & Paket Existing)';
        foreach ($mappings as $m) {
            $sql[] = sprintf(
                "INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)\n"
                . "SELECT ep.`id`, q.`id`, %d\n"
                . "FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = %s AND q.`question_code` = %s\n"
                . "WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);",
                (int) $m['sort_order'],
                $quote($m['pkg_slug']),
                $quote($m['question_code'])
            );
        }
        $sql[] = '';

        file_put_contents($outFile, implode("\n", $sql));
        CLI::write('SQL update 2025/2026 berhasil dibuat di: ' . $outFile . ' (' . count($questions) . ' soal baru)', 'green');
    }
}

