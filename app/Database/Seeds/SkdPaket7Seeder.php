<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket7Seeder extends Seeder
{
    public function run()
    {
        // 1. Seed 110 original SKD Paket 7 questions (30 TWK + 35 TIU + 45 TKP)
        $this->call(SkdPaket7TwkSeeder::class);
        $this->call(SkdPaket7TiuSeeder::class);
        $this->call(SkdPaket7TkpSeeder::class);

        // 2. Create or update the official 110-question SKD Paket 7 package
        $now     = date('Y-m-d H:i:s');
        $slug    = 'simulasi-cat-skd-cpns-lengkap-paket-7';
        $pkgData = [
            'slug'             => $slug,
            'title'            => 'Simulasi CAT SKD CPNS Lengkap — Paket 7 (110 Soal Standar BKN)',
            'subtitle'         => '30 TWK + 35 TIU + 45 TKP • Edisi Wawasan Nusantara, Numerik Terapan & TIK',
            'exam_group'       => 'PAKET_LENGKAP',
            'mode'             => 'tryout',
            'duration_minutes' => 100,
            'passing_info'     => 'Passing Grade Resmi BKN: TWK ≥ 65 (30 soal), TIU ≥ 80 (35 soal), TKP ≥ 166 (45 soal) — Maks 550',
            'badge_color'      => 'success',
            'is_featured'      => 1,
            'description'      => 'Paket tryout versi 7 dengan komposisi resmi 110 soal & durasi 100 menit standar CAT BKN: 30 TWK HOTS (Geopolitik & Wawasan Nusantara, Zona Integritas WBK/WBBM, Bela Negara era AI/Keamanan Data, Nilai Praksis Pancasila, dan EYD V), 35 TIU (Verbal, Numerik Terapan, dan 4 Figural SVG baru), serta 45 TKP berbobot 1–5 (Transportasi Publik, Penanggulangan Bencana, Adaptasi Wilayah Timur, Etika AI/Analitik Data, Kepemimpinan Lintas Generasi, dan Kontra-Narasi Hoaks/Radikalisme).',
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

        // 3. Map exact 110 questions (TWK7-*, TIU7-*, TKP7-*) in official order TWK -> TIU -> TKP
        $this->db->table('package_questions')->where('package_id', $pkgId)->delete();

        $prefixes = ['TWK7-', 'TIU7-', 'TKP7-'];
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
