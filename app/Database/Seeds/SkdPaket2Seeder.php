<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket2Seeder extends Seeder
{
    public function run()
    {
        // 1. Seed 110 original SKD Paket 2 questions (30 TWK + 35 TIU + 45 TKP)
        $this->call(SkdPaket2TwkSeeder::class);
        $this->call(SkdPaket2TiuSeeder::class);
        $this->call(SkdPaket2TkpSeeder::class);

        // 2. Create or update the official 110-question SKD Paket 2 package
        $now     = date('Y-m-d H:i:s');
        $slug    = 'simulasi-cat-skd-cpns-lengkap-paket-2';
        $pkgData = [
            'slug'             => $slug,
            'title'            => 'Simulasi CAT SKD CPNS Lengkap — Paket 2 (110 Soal Standar BKN)',
            'subtitle'         => '30 TWK + 35 TIU + 45 TKP • Edisi HOTS 2026 (100% Soal Baru)',
            'exam_group'       => 'PAKET_LENGKAP',
            'mode'             => 'tryout',
            'duration_minutes' => 100,
            'passing_info'     => 'Passing Grade Resmi BKN: TWK ≥ 65 (30 soal), TIU ≥ 80 (35 soal), TKP ≥ 166 (45 soal) — Maks 550',
            'badge_color'      => 'success',
            'is_featured'      => 1,
            'description'      => 'Paket tryout versi terbaru dengan komposisi tepat 110 soal & durasi 100 menit persis standar ujian CAT BKN (30 TWK HOTS, 35 TIU Verbal/Numerik/Figural SVG, dan 45 TKP berbobot 1–5). Seluruh butir soal 100% berbeda dari Paket 1.',
            'updated_at'       => $now,
        ];

        $existing = $this->db->table('exam_packages')->where('slug', $slug)->get()->getRowArray();
        if ($existing) {
            $pkgId = (int) $existing['id'];
            $this->db->table('exam_packages')->where('id', $pkgId)->update($pkgData);
        } else {
            $pkgData['created_at'] = $now;
            $this->db->table('exam_packages')->insert($pkgData);
            $pkgId = (int) $this->db->insertID();
        }

        // 3. Map exact 110 questions (TWK2-*, TIU2-*, TKP2-*) in order TWK -> TIU -> TKP
        $this->db->table('package_questions')->where('package_id', $pkgId)->delete();

        $prefixes = ['TWK2-', 'TIU2-', 'TKP2-'];
        $mappings = [];
        $order    = 1;

        foreach ($prefixes as $prefix) {
            $rows = $this->db->table('questions')
                ->select('id')
                ->like('question_code', $prefix, 'after')
                ->orderBy('question_code', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $mappings[] = [
                    'package_id'  => $pkgId,
                    'question_id' => (int) $row['id'],
                    'sort_order'  => $order++,
                ];
            }
        }

        if ($mappings !== []) {
            $this->db->table('package_questions')->insertBatch($mappings);
        }
    }
}

