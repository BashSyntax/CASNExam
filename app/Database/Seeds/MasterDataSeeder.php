<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Categories
        $categories = [
            [
                'code'                    => 'TWK',
                'name'                    => 'Tes Wawasan Kebangsaan',
                'short_name'              => 'TWK',
                'exam_group'              => 'SKD',
                'scoring_type'            => 'fixed',
                'passing_grade'           => 65,
                'max_score'               => 150,
                'official_question_count' => 30,
                'badge_color'             => 'danger',
                'icon'                    => 'bi-flag-fill',
                'description'             => 'Mengukur penguasaan pengetahuan dan kemampuan mengimplementasikan Nasionalisme, Integritas, Bela Negara, Pilar Negara, dan Bahasa Negara.',
                'regulation_ref'          => 'KepmenPANRB No. 321 Tahun 2024',
                'sort_order'              => 1,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'TIU',
                'name'                    => 'Tes Intelegensi Umum',
                'short_name'              => 'TIU',
                'exam_group'              => 'SKD',
                'scoring_type'            => 'fixed',
                'passing_grade'           => 80,
                'max_score'               => 175,
                'official_question_count' => 35,
                'badge_color'             => 'primary',
                'icon'                    => 'bi-cpu-fill',
                'description'             => 'Mengukur kemampuan Verbal (Analogi, Silogisme, Analitis), Numerik (Berhitung, Deret, Perbandingan Kuantitatif, Soal Cerita), dan Figural.',
                'regulation_ref'          => 'KepmenPANRB No. 321 Tahun 2024',
                'sort_order'              => 2,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'TKP',
                'name'                    => 'Tes Karakteristik Pribadi',
                'short_name'              => 'TKP',
                'exam_group'              => 'SKD',
                'scoring_type'            => 'weighted_5',
                'passing_grade'           => 166,
                'max_score'               => 225,
                'official_question_count' => 45,
                'badge_color'             => 'success',
                'icon'                    => 'bi-person-check-fill',
                'description'             => 'Mengukur implementasi Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, dan Anti Radikalisme (skor bertingkat 1–5).',
                'regulation_ref'          => 'KepmenPANRB No. 321 Tahun 2024',
                'sort_order'              => 3,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'PPPK_MANAJERIAL',
                'name'                    => 'Kompetensi Manajerial PPPK',
                'short_name'              => 'Manajerial',
                'exam_group'              => 'PPPK',
                'scoring_type'            => 'weighted_5',
                'passing_grade'           => 117,
                'max_score'               => 125,
                'official_question_count' => 25,
                'badge_color'             => 'warning',
                'icon'                    => 'bi-diagram-3-fill',
                'description'             => 'Mengukur integritas, kerja sama, komunikasi, orientasi pada hasil, pelayanan publik, pengembangan diri, mengelola perubahan, dan pengambilan keputusan.',
                'regulation_ref'          => 'KepmenPANRB No. 347 Tahun 2024',
                'sort_order'              => 4,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'PPPK_SOSKUL',
                'name'                    => 'Kompetensi Sosial Kultural PPPK',
                'short_name'              => 'Soskul',
                'exam_group'              => 'PPPK',
                'scoring_type'            => 'weighted_5',
                'passing_grade'           => 117,
                'max_score'               => 100,
                'official_question_count' => 20,
                'badge_color'             => 'info',
                'icon'                    => 'bi-people-fill',
                'description'             => 'Mengukur kepekaan terhadap keberagaman, kemampuan berhubungan sosial, kepekaan terhadap pentingnya persatuan, dan empati sebagai perekat bangsa.',
                'regulation_ref'          => 'KepmenPANRB No. 347 Tahun 2024',
                'sort_order'              => 5,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'PPPK_WAWANCARA',
                'name'                    => 'Wawancara Berbasis Komputer',
                'short_name'              => 'Wawancara',
                'exam_group'              => 'PPPK',
                'scoring_type'            => 'weighted_4',
                'passing_grade'           => 24,
                'max_score'               => 40,
                'official_question_count' => 10,
                'badge_color'             => 'secondary',
                'icon'                    => 'bi-chat-square-quote-fill',
                'description'             => 'Menggali informasi non-kognitif untuk menilai integritas dan moralitas meliputi kejujuran, komitmen, keadilan, etika, dan kepatuhan (skor 1–4).',
                'regulation_ref'          => 'KepmenPANRB No. 347 Tahun 2024',
                'sort_order'              => 6,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
            [
                'code'                    => 'SKB_UMUM',
                'name'                    => 'SKB Umum & UU ASN BerAKHLAK',
                'short_name'              => 'SKB ASN',
                'exam_group'              => 'SKB',
                'scoring_type'            => 'fixed',
                'passing_grade'           => 0,
                'max_score'               => 500,
                'official_question_count' => 100,
                'badge_color'             => 'dark',
                'icon'                    => 'bi-award-fill',
                'description'             => 'Materi inti Seleksi Kompetensi Bidang umum: UU No. 20 Tahun 2023 tentang ASN, Sistem Merit, Core Values BerAKHLAK, dan Reformasi Birokrasi.',
                'regulation_ref'          => 'UU No. 20 Tahun 2023 & SE MenPANRB 20/2021',
                'sort_order'              => 7,
                'created_at'              => $now,
                'updated_at'              => $now,
            ],
        ];

        $this->db->table('categories')->insertBatch($categories);

        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $row) {
            $catMap[$row['code']] = (int) $row['id'];
        }

        // 2. Topics (Official Sub-materi / Kisi-kisi)
        $topics = [
            // TWK
            ['category_id' => $catMap['TWK'], 'slug' => 'twk-nasionalisme', 'name' => 'Nasionalisme', 'description' => 'Mewujudkan kepentingan nasional melalui cita-cita dan tujuan yang sama dengan tetap mempertahankan identitas nasional.'],
            ['category_id' => $catMap['TWK'], 'slug' => 'twk-integritas', 'name' => 'Integritas', 'description' => 'Menjunjung tinggi kejujuran, ketangguhan, komitmen, dan konsistensi dalam mencapai tujuan nasional.'],
            ['category_id' => $catMap['TWK'], 'slug' => 'twk-bela-negara', 'name' => 'Bela Negara', 'description' => 'Berperan aktif mempertahankan eksistensi bangsa dan negara sesuai UU No. 3 Tahun 2002 dan UUD 1945.'],
            ['category_id' => $catMap['TWK'], 'slug' => 'twk-pilar-negara', 'name' => 'Pilar Negara', 'description' => 'Pemahaman dan pengamalan nilai-nilai Pancasila, UUD 1945, NKRI, dan Bhinneka Tunggal Ika.'],
            ['category_id' => $catMap['TWK'], 'slug' => 'twk-bahasa-negara', 'name' => 'Bahasa Negara', 'description' => 'Penggunaan Bahasa Indonesia yang baik, benar, dan baku sesuai EYD V dan fungsi bahasa persatuan.'],

            // TIU
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-verbal-analogi', 'name' => 'Verbal: Analogi', 'description' => 'Bernalar melalui perbandingan dua konsep kata yang memiliki hubungan setara.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-verbal-silogisme', 'name' => 'Verbal: Silogisme', 'description' => 'Menarik kesimpulan logis yang sah dari dua atau lebih pernyataan premis.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-verbal-analitis', 'name' => 'Verbal: Penalaran Analitis', 'description' => 'Menganalisis informasi kompleks berupa urutan, posisi, jadwal, atau kombinasi syarat.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-numerik-berhitung', 'name' => 'Numerik: Berhitung Cepat', 'description' => 'Operasi hitung pecahan, persentase, akar, aljabar, dan trik hitung cepat.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-numerik-deret', 'name' => 'Numerik: Deret Angka', 'description' => 'Menemukan pola hubungan antar bilangan pada barisan aritmatika, geometri, atau bertingkat.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-numerik-perbandingan', 'name' => 'Numerik: Perbandingan Kuantitatif', 'description' => 'Membandingkan dua nilai kuantitas P dan Q secara tepat dan efisien.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-numerik-cerita', 'name' => 'Numerik: Soal Cerita', 'description' => 'Pemecahan masalah aritmatika sosial, kecepatan, perbandingan senilai/berbalik nilai, dan peluang.'],
            ['category_id' => $catMap['TIU'], 'slug' => 'tiu-figural', 'name' => 'Figural: Analogi & Serial Gambar', 'description' => 'Mengenali pola rotasi, pencerminan, penambahan elemen, dan ketidaksamaan bentuk geometris.'],

            // TKP
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-pelayanan-publik', 'name' => 'Pelayanan Publik', 'description' => 'Keramahtamahan, kecepatan, ketepatan, dan kepedulian dalam melayani kebutuhan masyarakat.'],
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-jejaring-kerja', 'name' => 'Jejaring Kerja', 'description' => 'Membangun dan membina hubungan kerja sama, berbagi informasi, serta berkolaborasi lintas pihak.'],
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-sosial-budaya', 'name' => 'Sosial Budaya', 'description' => 'Beradaptasi dan bekerja efektif dalam masyarakat majemuk dari beragam agama, suku, dan budaya.'],
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-tik', 'name' => 'Teknologi Informasi & Komunikasi', 'description' => 'Memanfaatkan teknologi digital secara efektif dan aman untuk meningkatkan kinerja pelayanan.'],
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-profesionalisme', 'name' => 'Profesionalisme', 'description' => 'Melaksanakan tugas dan fungsi sesuai tuntutan jabatan secara tuntas, disiplin, dan bertanggung jawab.'],
            ['category_id' => $catMap['TKP'], 'slug' => 'tkp-anti-radikalisme', 'name' => 'Anti Radikalisme', 'description' => 'Ketahanan diri terhadap paham radikalisme, intoleransi, ekstremisme, dan terorisme.'],

            // PPPK & SKB
            ['category_id' => $catMap['PPPK_MANAJERIAL'], 'slug' => 'pppk-manajerial', 'name' => 'Manajerial ASN', 'description' => 'Kepemimpinan, pengelolaan perubahan, pengambilan keputusan, integritas, dan orientasi hasil.'],
            ['category_id' => $catMap['PPPK_SOSKUL'], 'slug' => 'pppk-soskul', 'name' => 'Perekat Bangsa & Keberagaman', 'description' => 'Kepekaan terhadap perbedaan budaya, mediasi konflik sosial, dan penguatan persatuan.'],
            ['category_id' => $catMap['PPPK_WAWANCARA'], 'slug' => 'pppk-wawancara', 'name' => 'Integritas & Moralitas Wawancara', 'description' => 'Kejujuran, komitmen, keadilan, etika birokrasi, dan kepatuhan terhadap aturan ASN.'],
            ['category_id' => $catMap['SKB_UMUM'], 'slug' => 'skb-uu-asn-berakhlak', 'name' => 'UU No. 20/2023 ASN & BerAKHLAK', 'description' => 'Regulasi terbaru Aparatur Sipil Negara, Sistem Merit, dan implementasi Core Values BerAKHLAK.'],
        ];

        foreach ($topics as &$t) {
            $t['created_at'] = $now;
            $t['updated_at'] = $now;
        }
        unset($t);
        $this->db->table('topics')->insertBatch($topics);

        // 3. Exam Packages
        $packages = [
            [
                'slug'             => 'simulasi-cat-skd-cpns-lengkap',
                'title'            => 'Simulasi CAT SKD CPNS Lengkap (TWK + TIU + TKP)',
                'subtitle'         => 'Gabungan komprehensif seluruh kisi-kisi resmi KepmenPANRB 321/2024',
                'exam_group'       => 'PAKET_LENGKAP',
                'mode'             => 'tryout',
                'duration_minutes' => 60,
                'passing_info'     => 'Proporsional Passing Grade SKD (TWK ≥ 43%, TIU ≥ 46%, TKP ≥ 74%)',
                'badge_color'      => 'primary',
                'is_featured'      => 1,
                'description'      => 'Paket simulasi CAT standar BKN yang menggabungkan soal-soal pilihan TWK HOTS, TIU (Verbal, Numerik, Figural), dan TKP berbobot 1–5 beserta evaluasi ambang batas otomatis.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'latihan-intensif-twk-hots',
                'title'            => 'Latihan Intensif TWK HOTS Terbaru',
                'subtitle'         => 'Nasionalisme, Integritas, Bela Negara, Pilar Negara & Bahasa Negara',
                'exam_group'       => 'SKD',
                'mode'             => 'tryout',
                'duration_minutes' => 25,
                'passing_info'     => 'Target ≥ 65% skor maksimal (Benar +5, Salah 0)',
                'badge_color'      => 'danger',
                'is_featured'      => 1,
                'description'      => 'Fokus membedah soal-soal penalaran tingkat tinggi (HOTS) seputar studi kasus ASN, pengamalan Pancasila, UUD 1945 hasil amandemen, sejarah kebangsaan, dan EYD V.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'latihan-intensif-tiu-lengkap',
                'title'            => 'Latihan Intensif TIU (Verbal, Numerik & Figural)',
                'subtitle'         => 'Analogi, Silogisme, Analitis, Deret, Soal Cerita & Pola Gambar SVG',
                'exam_group'       => 'SKD',
                'mode'             => 'tryout',
                'duration_minutes' => 30,
                'passing_info'     => 'Target ≥ 65% skor maksimal (Benar +5, Salah 0)',
                'badge_color'      => 'primary',
                'is_featured'      => 1,
                'description'      => 'Melatih kecepatan dan ketepatan logika verbal, trik berhitung cepat, deret bilangan, perbandingan kuantitatif, soal cerita, dan penalaran figural visual.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'latihan-intensif-tkp-bobot-5',
                'title'            => 'Latihan Intensif TKP Berbobot 1–5',
                'subtitle'         => '6 Aspek Resmi: Pelayanan Publik hingga Anti Radikalisme',
                'exam_group'       => 'SKD',
                'mode'             => 'tryout',
                'duration_minutes' => 25,
                'passing_info'     => 'Target ≥ 75% skor maksimal (Skor opsi 1 s.d. 5)',
                'badge_color'      => 'success',
                'is_featured'      => 1,
                'description'      => 'Uji ketepatan memilih sikap ASN terbaik berpoin 5 pada skenario pelayanan publik, jejaring kerja, sosial budaya, adaptasi TIK, profesionalisme, dan anti radikalisme.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'tryout-pppk-manajerial-soskul-wawancara',
                'title'            => 'Tryout PPPK: Manajerial, Sosiokultural & Wawancara',
                'subtitle'         => 'Simulasi CAT Seleksi Kompetensi PPPK sesuai KepmenPANRB 347/2024',
                'exam_group'       => 'PPPK',
                'mode'             => 'tryout',
                'duration_minutes' => 25,
                'passing_info'     => 'Target ≥ 75% skor maksimal (Skor 1–5 & Wawancara 1–4)',
                'badge_color'      => 'warning',
                'is_featured'      => 1,
                'description'      => 'Paket lengkap bagi pelamar PPPK untuk berlatih studi kasus kompetensi manajerial, perekat bangsa (sosiokultural), serta wawancara integritas berbasis komputer.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'latihan-skb-uu-asn-berakhlak',
                'title'            => 'Latihan SKB Umum: UU No. 20/2023 ASN & BerAKHLAK',
                'subtitle'         => 'Wawasan Regulasi ASN Terbaru, Sistem Merit & Reformasi Birokrasi',
                'exam_group'       => 'SKB',
                'mode'             => 'practice',
                'duration_minutes' => 15,
                'passing_info'     => 'Target ≥ 70% skor maksimal (Benar +5, Salah 0)',
                'badge_color'      => 'dark',
                'is_featured'      => 0,
                'description'      => 'Latihan khusus materi inti kepegawaian ASN terbaru berdasarkan UU Nomor 20 Tahun 2023 dan panduan perilaku Core Values ASN BerAKHLAK.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'slug'             => 'mini-tryout-cepat-15-soal',
                'title'            => 'Mini Tryout Kilat SKD (15 Soal Campuran)',
                'subtitle'         => 'Pemanasan cepat 5 TWK + 5 TIU + 5 TKP dalam 15 menit',
                'exam_group'       => 'SKD',
                'mode'             => 'practice',
                'duration_minutes' => 15,
                'passing_info'     => 'Target skor minimal 55 dari 75 poin maksimal',
                'badge_color'      => 'info',
                'is_featured'      => 0,
                'description'      => 'Cocok untuk latihan harian singkat sebelum ujian! Berisi sampel seimbang dari ketiga subtes SKD CPNS.',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];

        $this->db->table('exam_packages')->insertBatch($packages);

        // 4. References Catalog
        $references = [
            [
                'title'      => 'KepmenPANRB Nomor 321 Tahun 2024 tentang Nilai Ambang Batas SKD CPNS',
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Kementerian PANRB RI',
                'year'       => '2024',
                'summary'    => 'Menetapkan secara resmi jumlah soal (110 butir), durasi ujian (100 menit umum / 130 menit disabilitas netra), sistem pembobotan nilai, kisi-kisi materi TWK/TIU/TKP, serta nilai ambang batas kelulusan SKD CPNS.',
                'key_points' => json_encode([
                    'TWK: 30 soal, benar +5, salah/kosong 0, Passing Grade Umum = 65',
                    'TIU: 35 soal, benar +5, salah/kosong 0, Passing Grade Umum = 80',
                    'TKP: 45 soal, skor bertingkat 1–5, kosong 0, Passing Grade Umum = 166',
                    'Cumlaude & Diaspora: Kumulatif ≥ 311 dan TIU ≥ 85',
                    'Disabilitas & Putra/Putri Daerah Tertinggal: Kumulatif ≥ 286 dan TIU ≥ 60',
                ]),
                'url'        => 'https://jdih.menpan.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'KepmenPANRB Nomor 347 Tahun 2024 tentang Mekanisme Seleksi PPPK',
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Kementerian PANRB RI',
                'year'       => '2024',
                'summary'    => 'Pedoman pelaksanaan seleksi kompetensi PPPK yang meliputi Kompetensi Teknis, Kompetensi Manajerial (25 soal), Kompetensi Sosial Kultural (20 soal), dan Wawancara berbasis komputer (10 soal).',
                'key_points' => json_encode([
                    'Kompetensi Manajerial: 8 indikator (Integritas, Kerja Sama, Komunikasi, Orientasi Hasil, Pelayanan Publik, Pengembangan Diri, Mengelola Perubahan, Pengambilan Keputusan)',
                    'Kompetensi Sosial Kultural: Perekat Bangsa & kepekaan terhadap keberagaman',
                    'Wawancara CAT: Menilai integritas dan moralitas dengan bobot 1 sampai 4',
                ]),
                'url'        => 'https://jdih.menpan.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Undang-Undang Nomor 20 Tahun 2023 tentang Aparatur Sipil Negara (UU ASN)',
                'ref_type'   => 'Perundang-undangan',
                'issuer'     => 'Pemerintah RI & DPR RI',
                'year'       => '2023',
                'summary'    => 'Menggantikan UU No. 5 Tahun 2014 tentang ASN. Mengatur transformasi manajemen ASN, penguatan Sistem Merit, kesetaraan hak PNS dan PPPK, digitalisasi manajemen ASN, serta nilai dasar BerAKHLAK.',
                'key_points' => json_encode([
                    'Pegawai ASN terdiri dari PNS dan PPPK (Pasal 1)',
                    'Fungsi ASN: Pelaksana kebijakan publik, Pelayan publik, Perekat & pemersatu bangsa (Pasal 10)',
                    'Penegasan Core Values ASN BerAKHLAK sebagai nilai dasar resmi dalam undang-undang',
                ]),
                'url'        => 'https://peraturan.bpk.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Portal Resmi CAT BKN & SSCASN Badan Kepegawaian Negara',
                'ref_type'   => 'Kisi-Kisi BKN',
                'issuer'     => 'Badan Kepegawaian Negara (BKN)',
                'year'       => '2024',
                'summary'    => 'Sistem Computer Assisted Test (CAT) BKN yang menjamin prinsip objektif, transparan, akuntabel, cepat, dan bebas KKN dalam seleksi CASN di seluruh Indonesia.',
                'key_points' => json_encode([
                    'Skor ujian tampil real-time segera setelah peserta menekan tombol Selesai Ujian',
                    'Navigasi nomor soal membedakan status terjawab, belum terjawab, dan ragu-ragu',
                    'Manajemen waktu ideal: ~54 detik per soal untuk 110 soal dalam 100 menit',
                ]),
                'url'        => 'https://cat.bkn.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'UUD Negara Republik Indonesia Tahun 1945 (Naskah Hasil Amandemen I–IV)',
                'ref_type'   => 'Perundang-undangan',
                'issuer'     => 'MPR RI',
                'year'       => '2002',
                'summary'    => 'Konstitusi dasar negara yang menjadi rujukan utama soal TWK Pilar Negara, meliputi Pembukaan, kedudukan & kewenangan lembaga negara (MPR, DPR, DPD, Presiden, MA, MK, KY, BPK), HAM (Pasal 28A–28J), dan Pertahanan Negara (Pasal 30).',
                'key_points' => json_encode([
                    'Amandemen dilakukan 4 kali (1999, 2000, 2001, 2002) tanpa mengubah Pembukaan UUD 1945',
                    'Pasal 27 ayat (3) & Pasal 30 ayat (1): Hak dan kewajiban warga negara dalam bela negara',
                    'Pasal 33 & 34: Perekonomian nasional dan kesejahteraan sosial',
                ]),
                'url'        => 'https://www.mpr.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'SE MenPANRB No. 20 Tahun 2021 tentang Core Values ASN BerAKHLAK',
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Kementerian PANRB RI',
                'year'       => '2021',
                'summary'    => 'Menetapkan nilai dasar ASN BerAKHLAK (Berorientasi Pelayanan, Akuntabel, Kompeten, Harmonis, Loyal, Adaptif, Kolaboratif) dengan Employer Branding "Bangga Melayani Bangsa".',
                'key_points' => json_encode([
                    'Menjadi kompas utama dalam memilih jawaban berpoin 5 pada soal TKP & Manajerial',
                    'Berorientasi Pelayanan: ramah, cekatan, solutif, dapat diandalkan',
                    'Akuntabel: jujur, bertanggung jawab, cermat, disiplin, berintegritas tinggi',
                ]),
                'url'        => 'https://www.menpan.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Ejaan Bahasa Indonesia yang Disempurnakan (EYD Edisi V)',
                'ref_type'   => 'Modul & Bank Soal',
                'issuer'     => 'Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek',
                'year'       => '2022',
                'summary'    => 'Pedoman resmi penulisan huruf kapital, tanda baca, kata baku, kalimat efektif, dan penalaran paragraf yang menjadi acuan materi TWK Bahasa Negara.',
                'key_points' => json_encode([
                    'Penggunaan kata baku sesuai KBBI (mis. praktik, apotek, analisis, risiko, sistem, hakikat)',
                    'Kaidah kalimat efektif: kesepadanan struktur, kehematan kata, kelogisan, dan kesejajaran',
                    'Penentuan ide pokok, kalimat utama, dan simpulan paragraf deduktif/induktif',
                ]),
                'url'        => 'https://ejaan.kemdikbud.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Undang-Undang Nomor 3 Tahun 2002 tentang Pertahanan Negara',
                'ref_type'   => 'Perundang-undangan',
                'issuer'     => 'Pemerintah RI',
                'year'       => '2002',
                'summary'    => 'Mengatur konsep Sistem Pertahanan dan Keamanan Rakyat Semesta (Sishankamrata) serta bentuk partisipasi warga negara dalam upaya Bela Negara melalui pendidikan kewarganegaraan, pelatihan dasar kemiliteran, pengabdian TNI, dan pengabdian sesuai profesi.',
                'key_points' => json_encode([
                    '5 Nilai Dasar Bela Negara: Cinta Tanah Air, Sadar Berbangsa & Bernegara, Setia pada Pancasila, Rela Berkorban, Kemampuan Awal Bela Negara',
                    'Pengabdian sesuai profesi adalah wujud bela negara bagi ASN, guru, dokter, dan masyarakat sipil',
                ]),
                'url'        => 'https://peraturan.bpk.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Kompilasi Bank Soal HOTS SKD & PPPK Referensi Bimbel Nasional',
                'ref_type'   => 'Modul & Bank Soal',
                'issuer'     => 'Referensi Pembelajaran CASN Indonesia (BKN, Tirto, DetikEdu, Tryout Nasional)',
                'year'       => '2025',
                'summary'    => 'Rangkuman pola soal HOTS (Higher Order Thinking Skills) terbaru untuk TWK studi kasus, TIU penalaran analitis & figural, serta TKP skenario kerja birokrasi modern.',
                'key_points' => json_encode([
                    'TWK modern fokus pada implementasi nilai kebangsaan dalam konteks kasus nyata, bukan sekadar hafalan tahun',
                    'TIU menekankan kecepatan manipulasi aljabar, silogisme kuantor, dan identifikasi pola visual',
                    'TKP menekankan sikap proaktif, solutif, kolaboratif, adaptif teknologi, dan tegas terhadap radikalisme',
                ]),
                'url'        => 'https://sscasn.bkn.go.id/',
                'created_at' => $now,
            ],
        ];

        $this->db->table('references_catalog')->insertBatch($references);
    }
}

