<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CasnExamSeeder extends Seeder
{
    public function run()
    {
        // Clean slate if re-seeding
        $this->db->disableForeignKeyChecks();
        if ($this->db->tableExists('user_material_progress')) {
            $this->db->table('user_material_progress')->truncate();
        }
        if ($this->db->tableExists('study_materials')) {
            $this->db->table('study_materials')->truncate();
        }
        if ($this->db->tableExists('activity_logs')) {
            $this->db->table('activity_logs')->truncate();
        }
        if ($this->db->tableExists('users')) {
            $this->db->table('users')->truncate();
        }
        $this->db->table('attempt_answers')->truncate();
        $this->db->table('exam_attempts')->truncate();
        $this->db->table('package_questions')->truncate();
        $this->db->table('questions')->truncate();
        $this->db->table('exam_packages')->truncate();
        $this->db->table('topics')->truncate();
        $this->db->table('categories')->truncate();
        $this->db->table('references_catalog')->truncate();
        $this->db->enableForeignKeyChecks();

        if ($this->db->tableExists('users')) {
            $this->call(UserSeeder::class);
        }
        if ($this->db->tableExists('app_settings')) {
            $defaults = [
                'allow_self_registration' => [
                    'value' => '1',
                    'desc'  => '1 = Peserta dapat mendaftar sendiri di halaman /register; 0 = Hanya didaftarkan oleh Admin',
                ],
                'hardware_bind_mode' => [
                    'value' => 'strict',
                    'desc'  => 'strict = Kode Hardware wajib didaftarkan di DB sebelum login; auto_first_login = Otomatis mengunci ke hardware pada login pertama',
                ],
                'admin_whatsapp' => [
                    'value' => '085155226633',
                    'desc'  => 'Nomor WhatsApp Admin untuk konfirmasi perpanjangan masa aktif akun peserta',
                ],
                'self_register_trial_days' => [
                    'value' => '1',
                    'desc'  => 'Durasi masa aktif otomatis (dalam hari) bagi peserta yang mendaftar sendiri di /register',
                ],
            ];
            foreach ($defaults as $key => $cfg) {
                $exists = $this->db->table('app_settings')->where('setting_key', $key)->get()->getRowArray();
                if (! $exists) {
                    $this->db->table('app_settings')->insert([
                        'setting_key'   => $key,
                        'setting_value' => $cfg['value'],
                        'description'   => $cfg['desc'],
                        'updated_by'    => null,
                        'updated_at'    => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }
        $this->call(MasterDataSeeder::class);
        $this->call(TwkQuestionsSeeder::class);
        $this->call(TiuQuestionsSeeder::class);
        $this->call(TkpQuestionsSeeder::class);
        $this->call(PppkSkbQuestionsSeeder::class);

        // Map package_questions
        $pkgMap = [];
        foreach ($this->db->table('exam_packages')->get()->getResultArray() as $p) {
            $pkgMap[$p['slug']] = (int) $p['id'];
        }

        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $c) {
            $catMap[$c['code']] = (int) $c['id'];
        }

        $questionsByCat = [];
        foreach ($this->db->table('questions')->orderBy('id', 'ASC')->get()->getResultArray() as $q) {
            $questionsByCat[(int) $q['category_id']][] = (int) $q['id'];
        }

        $mappings = [];
        $addList = static function (int $pkgId, array $qIds) use (&$mappings) {
            $order = 1;
            foreach ($qIds as $qId) {
                $mappings[] = [
                    'package_id'  => $pkgId,
                    'question_id' => $qId,
                    'sort_order'  => $order++,
                ];
            }
        };

        $twkIds  = $questionsByCat[$catMap['TWK']] ?? [];
        $tiuIds  = $questionsByCat[$catMap['TIU']] ?? [];
        $tkpIds  = $questionsByCat[$catMap['TKP']] ?? [];
        $manIds  = $questionsByCat[$catMap['PPPK_MANAJERIAL']] ?? [];
        $sosIds  = $questionsByCat[$catMap['PPPK_SOSKUL']] ?? [];
        $wawIds  = $questionsByCat[$catMap['PPPK_WAWANCARA']] ?? [];
        $skbIds  = $questionsByCat[$catMap['SKB_UMUM']] ?? [];

        // 1. Simulasi CAT SKD CPNS Lengkap (All TWK + TIU + TKP = 61 soal)
        $addList($pkgMap['simulasi-cat-skd-cpns-lengkap'], array_merge($twkIds, $tiuIds, $tkpIds));

        // 2. Latihan Intensif TWK HOTS (20 soal)
        $addList($pkgMap['latihan-intensif-twk-hots'], $twkIds);

        // 3. Latihan Intensif TIU Lengkap (23 soal)
        $addList($pkgMap['latihan-intensif-tiu-lengkap'], $tiuIds);

        // 4. Latihan Intensif TKP Berbobot 1-5 (18 soal)
        $addList($pkgMap['latihan-intensif-tkp-bobot-5'], $tkpIds);

        // 5. Tryout PPPK Lengkap (Manajerial + Soskul + Wawancara = 13 soal)
        $addList($pkgMap['tryout-pppk-manajerial-soskul-wawancara'], array_merge($manIds, $sosIds, $wawIds));

        // 6. Latihan SKB Umum (6 soal)
        $addList($pkgMap['latihan-skb-uu-asn-berakhlak'], $skbIds);

        // 7. Mini Tryout Kilat SKD (5 TWK + 5 TIU + 5 TKP = 15 soal)
        $addList(
            $pkgMap['mini-tryout-cepat-15-soal'],
            array_merge(array_slice($twkIds, 0, 5), array_slice($tiuIds, 0, 5), array_slice($tkpIds, 0, 5))
        );

        $this->db->table('package_questions')->insertBatch($mappings);

        // Append latest 2025/2026 FR update pack (+40 questions, +3 references, +1 FR package)
        $this->call(BankSoalUpdate2026Seeder::class);

        // Append SKD Sekolah Kedinasan 2026 pack (+36 HOTS questions, KepmenPANRB 406/2026 ref, +1 Kedinasan package)
        $this->call(SkdKedinasan2026Seeder::class);

        // Append Simulasi CAT SKD CPNS Lengkap — Paket 2 s.d. Paket 10 (each 110 original BKN-standard questions: 30 TWK + 35 TIU + 45 TKP)
        $this->call(SkdPaket2Seeder::class);
        $this->call(SkdPaket3Seeder::class);
        $this->call(SkdPaket4Seeder::class);
        $this->call(SkdPaket5Seeder::class);
        $this->call(SkdPaket6Seeder::class);
        $this->call(SkdPaket7Seeder::class);
        $this->call(SkdPaket8Seeder::class);
        $this->call(SkdPaket9Seeder::class);
        $this->call(SkdPaket10Seeder::class);

        // Seed comprehensive study materials from trusted sources
        if ($this->db->tableExists('study_materials')) {
            $this->call(StudyMaterialSeeder::class);
        }
    }
}

