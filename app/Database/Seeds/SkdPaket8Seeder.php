<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket8Seeder extends Seeder
{
    public function run()
    {
        // 1. Seed 110 original SKD Paket 8 questions (30 TWK + 35 TIU + 45 TKP)
        $this->call(SkdPaket8TwkSeeder::class);
        $this->call(SkdPaket8TiuSeeder::class);
        $this->call(SkdPaket8TkpSeeder::class);

        // 2. Create or update the official 110-question SKD Paket 8 package
        $now     = date('Y-m-d H:i:s');
        $slug    = 'simulasi-cat-skd-cpns-lengkap-paket-8';
        $pkgData = [
            'slug'             => $slug,
            'title'            => 'Simulasi CAT SKD CPNS Lengkap — Paket 8 (110 Soal Standar BKN)',
            'subtitle'         => '30 TWK + 35 TIU + 45 TKP • Edisi Kebijakan Publik, Silogisme HOTS & Kolaborasi',
            'exam_group'       => 'PAKET_LENGKAP',
            'mode'             => 'tryout',
            'duration_minutes' => 100,
            'passing_info'     => 'Passing Grade Resmi BKN: TWK ≥ 65 (30 soal), TIU ≥ 80 (35 soal), TKP ≥ 166 (45 soal) — Maks 550',
            'badge_color'      => 'primary',
            'is_featured'      => 1,
            'description'      => 'Paket tryout versi 8 dengan komposisi resmi 110 soal & durasi 100 menit standar CAT BKN (30 TWK HOTS bertema kebijakan publik Pasal 31–34 UUD 1945, audit internal, Komcad, diaspora & EYD V; 35 TIU Verbal/Numerik/4 Figural SVG baru; dan 45 TKP berbobot 1–5 bertema layanan sosial, sinergi pusat-daerah, arsip cloud & komunikasi publik). Seluruh butir soal 100% original.',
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

        // 3. Map exact 110 questions (TWK8-*, TIU8-*, TKP8-*) in official order TWK -> TIU -> TKP
        $this->db->table('package_questions')->where('package_id', $pkgId)->delete();

        $prefixes = ['TWK8-', 'TIU8-', 'TKP8-'];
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
