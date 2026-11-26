<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PppkSkbQuestionsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $c) {
            $catMap[$c['code']] = (int) $c['id'];
        }
        $topicMap = [];
        foreach ($this->db->table('topics')->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        $rows = [];

        // ============================================================
        // 1. PPPK KOMPETENSI MANAJERIAL (5 soal, skor 1–5)
        // ============================================================
        $manajerial = [
            [
                'code'        => 'MAN-001',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Manajerial: Pengambilan Keputusan',
                'question'    => 'Anda memimpin proyek strategis dengan tenggat sangat ketat. Di tengah pelaksanaan, dua anggota tim inti mengundurkan diri mendadak karena alasan kesehatan. Tindakan manajerial yang paling tepat adalah...',
                'options'     => [
                    'A' => 'Meminta pimpinan memperpanjang tenggat secara mutlak tanpa upaya penyesuaian internal',
                    'B' => 'Menghentikan proyek sementara sampai ada pengganti personel baru',
                    'C' => 'Menyusun ulang strategi kerja, mendistribusikan tugas secara proporsional, serta berkoordinasi dengan pimpinan terkait mitigasi risiko',
                    'D' => 'Mengerjakan seluruh sisa pekerjaan sendirian agar tidak membebani anggota lain',
                    'E' => 'Menurunkan standar kualitas hasil agar proyek cepat selesai dengan sisa tim',
                ],
                'scores'      => ['A' => 3, 'B' => 2, 'C' => 5, 'D' => 4, 'E' => 1],
                'explanation' => 'Kompetensi Manajerial (Orientasi Hasil & Pengambilan Keputusan) menuntut pemimpin mampu melakukan mitigasi risiko, redistribusi beban kerja efektif, dan menjaga komunikasi dengan pimpinan tanpa menurunkan mutu (Opsi C = 5 poin).',
            ],
            [
                'code'        => 'MAN-002',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Manajerial: Kerja Sama & Integritas',
                'question'    => 'Anda mengetahui rekan satu tim melakukan kesalahan perhitungan dalam draf laporan anggaran bulanan yang hendak diserahkan ke pimpinan dan berpotensi merugikan unit kerja. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Membiarkannya karena itu bukan bagian tugas utama saya',
                    'B' => 'Langsung melaporkannya ke pimpinan agar saya terlihat paling teliti',
                    'C' => 'Mengingatkan rekan tersebut secara baik-baik dan membantu segera merevisi laporan sebelum diserahkan',
                    'D' => 'Mengubah laporan secara diam-diam tanpa memberitahu rekan tersebut',
                    'E' => 'Menegur rekan tersebut di depan seluruh staf agar ia jera',
                ],
                'scores'      => ['A' => 1, 'B' => 3, 'C' => 5, 'D' => 4, 'E' => 2],
                'explanation' => 'Kolaborasi berintegritas berarti saling mengingatkan secara konstruktif demi menjaga akurasi output organisasi tanpa menjatuhkan rekan kerja (Opsi C = 5 poin).',
            ],
            [
                'code'        => 'MAN-003',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Manajerial: Mengelola Perubahan',
                'question'    => 'Kementerian mengeluarkan kebijakan restrukturisasi alur layanan baru yang mengubah kebiasaan kerja lama di unit Anda, sehingga sebagian staf merasa cemas dan resisten. Sebagai koordinator, langkah Anda adalah...',
                'options'     => [
                    'A' => 'Menyosialisasikan manfaat perubahan secara jelas, mendengar kendala staf, dan mendampingi masa transisi secara bertahap',
                    'B' => 'Memaksa seluruh staf mengikuti aturan baru tanpa membuka ruang diskusi',
                    'C' => 'Menunda penerapan kebijakan baru selama mungkin sampai ada teguran pusat',
                    'D' => 'Membiarkan staf memilih sendiri mau memakai alur lama atau baru',
                    'E' => 'Hanya menerapkan kebijakan baru pada pegawai muda yang mudah beradaptasi',
                ],
                'scores'      => ['A' => 5, 'B' => 3, 'C' => 1, 'D' => 2, 'E' => 4],
                'explanation' => 'Indikator Mengelola Perubahan menilai kemampuan menumbuhkan keterbukaan terhadap perubahan melalui komunikasi persuasif dan pendampingan tim (Opsi A = 5 poin).',
            ],
            [
                'code'        => 'MAN-004',
                'difficulty'  => 'mudah',
                'ref'         => 'KepmenPANRB 347/2024 - Manajerial: Pengembangan Diri & Orang Lain',
                'question'    => 'Salah seorang staf baru di bawah koordinasi Anda tampak bersemangat, namun hasil pekerjaannya masih sering kurang rapi karena belum menguasai standar penyusunan naskah dinas. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Memberikan umpan balik spesifik secara konstruktif, menyediakan contoh naskah baku, dan membimbingnya secara berkala',
                    'B' => 'Meminta bagian SDM memindahkan staf tersebut ke unit lain',
                    'C' => 'Mengerjakan ulang semua naskah miliknya sendiri agar cepat selesai',
                    'D' => 'Memberikan catatan revisi singkat tanpa menjelaskan letak kekeliruannya',
                    'E' => 'Membiarkannya belajar sendiri dari teguran pimpinan agar cepat mandiri',
                ],
                'scores'      => ['A' => 5, 'B' => 1, 'C' => 3, 'D' => 4, 'E' => 2],
                'explanation' => 'Pengembangan orang lain (coaching & mentoring) diwujudkan dengan memberi umpan balik jelas, teladan, dan pendampingan terstruktur (Opsi A = 5 poin).',
            ],
            [
                'code'        => 'MAN-005',
                'difficulty'  => 'sulit',
                'ref'         => 'KepmenPANRB 347/2024 - Manajerial: Komunikasi Efektif',
                'question'    => 'Anda diminta memaparkan evaluasi capaian program di hadapan lintas pemangku kepentingan yang memiliki latar belakang teknis dan non-teknis berbeda. Strategi komunikasi terbaik Anda adalah...',
                'options'     => [
                    'A' => 'Menggunakan istilah teknis yang sangat rumit agar terlihat profesional',
                    'B' => 'Menyusun paparan terstruktur dengan bahasa lugas, visualisasi data yang mudah dipahami, dan membuka sesi klarifikasi dua arah',
                    'C' => 'Membagikan laporan tebal 100 halaman dan mempersilakan hadirin membacanya sendiri',
                    'D' => 'Menyampaikan poin-poin positif saja dan menyembunyikan kendala di lapangan',
                    'E' => 'Berbicara sangat cepat agar seluruh slide selesai dibacakan tanpa tanya jawab',
                ],
                'scores'      => ['A' => 3, 'B' => 5, 'C' => 2, 'D' => 1, 'E' => 2],
                'explanation' => 'Komunikasi manajerial efektif menyesuaikan bahasa dengan audiens, transparan berbasis data, dan membuka dialog dua arah (Opsi B = 5 poin).',
            ],
        ];

        foreach ($manajerial as $m) {
            $best = array_keys($m['scores'], max($m['scores']))[0];
            $rows[] = [
                'category_id'      => $catMap['PPPK_MANAJERIAL'],
                'topic_id'         => $topicMap['pppk-manajerial'],
                'question_code'    => $m['code'],
                'question_text'    => $m['question'],
                'question_svg'     => null,
                'option_a'         => $m['options']['A'],
                'option_b'         => $m['options']['B'],
                'option_c'         => $m['options']['C'],
                'option_d'         => $m['options']['D'],
                'option_e'         => $m['options']['E'],
                'score_a'          => $m['scores']['A'],
                'score_b'          => $m['scores']['B'],
                'score_c'          => $m['scores']['C'],
                'score_d'          => $m['scores']['D'],
                'score_e'          => $m['scores']['E'],
                'correct_option'   => $best,
                'explanation'      => $m['explanation'],
                'difficulty'       => $m['difficulty'],
                'source_reference' => $m['ref'],
                'year_tag'         => '2025',
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        // ============================================================
        // 2. PPPK KOMPETENSI SOSIAL KULTURAL (4 soal, skor 1–5)
        // ============================================================
        $soskul = [
            [
                'code'        => 'SOS-001',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Soskul: Kepekaan Keberagaman',
                'question'    => 'Anda ditempatkan di instansi daerah yang mayoritas pegawainya berasal dari budaya berbeda dan sering menggunakan bahasa daerah dalam obrolan santai. Sikap Anda untuk menjadi perekat sosial adalah...',
                'options'     => [
                    'A' => 'Menarik diri dan hanya bergaul dengan pegawai yang sesuku saja',
                    'B' => 'Menuntut seluruh pegawai dilarang memakai bahasa daerah bahkan saat jam istirahat',
                    'C' => 'Bersikap pasif dan hanya berbicara jika diajak terlebih dahulu',
                    'D' => 'Berusaha mempelajari bahasa dan budaya setempat secara bertahap serta aktif membangun komunikasi hangat',
                    'E' => 'Mengabaikan interaksi sosial dan langsung pulang begitu jam kerja usai',
                ],
                'scores'      => ['A' => 1, 'B' => 2, 'C' => 4, 'D' => 5, 'E' => 3],
                'explanation' => 'ASN sebagai perekat bangsa menunjukkan keterbukaan belajar budaya lokal dan aktif membangun relasi lintas latar belakang (Opsi D = 5 poin).',
            ],
            [
                'code'        => 'SOS-002',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Soskul: Pengelolaan Konflik',
                'question'    => 'Terjadi perdebatan sengit antarrekan kerja terkait perbedaan pandangan terhadap tradisi keagamaan masyarakat sekitar hingga mengganggu suasana kerja. Tindakan Anda adalah...',
                'options'     => [
                    'A' => 'Ikut berdebat membela pihak yang sepaham dengan keyakinan saya',
                    'B' => 'Menyuruh keduanya diam dengan nada ketus karena membuat gaduh',
                    'C' => 'Menengahi secara adil dengan mengingatkan pentingnya sikap saling menghormati, toleransi, dan fokus pada tugas pelayanan',
                    'D' => 'Langsung merekam perdebatan mereka untuk disebarkan di grup kantor',
                    'E' => 'Meninggalkan ruangan dan tidak peduli dengan kelanjutan konflik tersebut',
                ],
                'scores'      => ['A' => 1, 'B' => 3, 'C' => 5, 'D' => 1, 'E' => 4],
                'explanation' => 'Kompetensi Sosial Kultural level tinggi mampu berperan sebagai mediator yang adil, empatik, dan menjaga harmoni keberagaman (Opsi C = 5 poin).',
            ],
            [
                'code'        => 'SOS-003',
                'difficulty'  => 'mudah',
                'ref'         => 'KepmenPANRB 347/2024 - Soskul: Empati Sosial',
                'question'    => 'Wilayah binaan kantor Anda terdampak banjir musiman sehingga banyak warga mengungsi. Sebagai pegawai ASN di daerah tersebut, sikap paling tepat yang mencerminkan kepekaan sosial adalah...',
                'options'     => [
                    'A' => 'Berpartisipasi aktif membantu koordinasi bantuan kemanusiaan serta memastikan layanan publik darurat tetap berjalan bagi warga terdampak',
                    'B' => 'Menunggu instruksi tertulis resmi baru bersedia membantu',
                    'C' => 'Merasa prihatin di media sosial tanpa melakukan tindakan nyata',
                    'D' => 'Mengajukan izin libur karena jalan menuju kantor tergenang',
                    'E' => 'Menganggap penanggulangan bencana sepenuhnya urusan BPBD saja',
                ],
                'scores'      => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'explanation' => 'Empati sosial dan kepedulian nyata terhadap masyarakat terdampak bencana merupakan wujud pengabdian ASN (Opsi A = 5 poin).',
            ],
            [
                'code'        => 'SOS-004',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Soskul: Kesetaraan Layanan',
                'question'    => 'Dalam penyaluran program pemberdayaan masyarakat di wilayah majemuk, tokoh dari satu kelompok meminta kuota lebih besar bagi kelompoknya. Sikap Anda sebagai penanggung jawab program adalah...',
                'options'     => [
                    'A' => 'Menyetujui permintaannya demi menghindari protes sosial',
                    'B' => 'Menjelaskan kriteria seleksi secara transparan dan objektif bahwa seluruh warga berhak mendapat kesempatan yang adil tanpa diskriminasi',
                    'C' => 'Menolak mentah-mentah tanpa menjelaskan dasar aturan pembagian kuota',
                    'D' => 'Mengalihkan seluruh keputusan kepada tokoh masyarakat tersebut',
                    'E' => 'Membatalkan program pemberdayaan di wilayah itu agar tidak terjadi kecemburuan',
                ],
                'scores'      => ['A' => 2, 'B' => 5, 'C' => 4, 'D' => 1, 'E' => 3],
                'explanation' => 'Keberpihakan pada keadilan, transparansi kriteria, dan nondiskriminasi menjaga keutuhan sosial masyarakat majemuk (Opsi B = 5 poin).',
            ],
        ];

        foreach ($soskul as $s) {
            $best = array_keys($s['scores'], max($s['scores']))[0];
            $rows[] = [
                'category_id'      => $catMap['PPPK_SOSKUL'],
                'topic_id'         => $topicMap['pppk-soskul'],
                'question_code'    => $s['code'],
                'question_text'    => $s['question'],
                'question_svg'     => null,
                'option_a'         => $s['options']['A'],
                'option_b'         => $s['options']['B'],
                'option_c'         => $s['options']['C'],
                'option_d'         => $s['options']['D'],
                'option_e'         => $s['options']['E'],
                'score_a'          => $s['scores']['A'],
                'score_b'          => $s['scores']['B'],
                'score_c'          => $s['scores']['C'],
                'score_d'          => $s['scores']['D'],
                'score_e'          => $s['scores']['E'],
                'correct_option'   => $best,
                'explanation'      => $s['explanation'],
                'difficulty'       => $s['difficulty'],
                'source_reference' => $s['ref'],
                'year_tag'         => '2025',
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        // ============================================================
        // 3. PPPK WAWANCARA BERBASIS KOMPUTER (4 soal, 4 opsi, skor 1–4)
        // ============================================================
        $wawancara = [
            [
                'code'        => 'WAW-001',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Wawancara Integritas (Skor 1–4)',
                'question'    => 'Apa yang akan Anda lakukan jika suatu hari mendapati atasan langsung melakukan pelanggaran prosedur administrasi demi menguntungkan kelompok tertentu?',
                'options'     => [
                    'A' => 'Mengingatkan atasan secara sopan dan pribadi berdasarkan aturan berlaku, serta melaporkannya melalui saluran pengaduan resmi (whistleblowing system) jika tetap diabaikan',
                    'B' => 'Melaporkan langsung ke pejabat di atasnya tanpa mencoba komunikasi klarifikasi terlebih dahulu',
                    'C' => 'Diam saja dan pura-pura tidak mengetahui demi keamanan karier pribadi',
                    'D' => 'Ikut membantu prosesnya karena menganggap perintah atasan harus selalu dituruti',
                ],
                'scores'      => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'explanation' => 'Wawancara PPPK menggunakan bobot 1–4 untuk menilai integritas & moralitas. Opsi A (4 poin) memadukan keberanian menegakkan aturan dengan etika birokrasi dan prosedur pelaporan resmi.',
            ],
            [
                'code'        => 'WAW-002',
                'difficulty'  => 'mudah',
                'ref'         => 'KepmenPANRB 347/2024 - Wawancara Komitmen Pengabdian',
                'question'    => 'Apa motivasi utama Anda mendaftar dan ingin mengabdi sebagai Aparatur Sipil Negara (ASN)?',
                'options'     => [
                    'A' => 'Berkontribusi nyata memberikan pelayanan publik terbaik serta mengembangkan kompetensi demi kemajuan masyarakat dan negara',
                    'B' => 'Mencari lingkungan kerja yang stabil agar dapat bekerja sesuai prosedur yang teratur',
                    'C' => 'Memenuhi harapan keluarga besar yang menginginkan saya menjadi pegawai pemerintah',
                    'D' => 'Mencari pekerjaan yang santai dengan jaminan penghasilan tetap tanpa tekanan target',
                ],
                'scores'      => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'explanation' => 'Motivasi pengabdian yang tulus pada kepentingan publik dan peningkatan kompetensi merupakan indikator komitmen ASN tertinggi (Opsi A = 4 poin).',
            ],
            [
                'code'        => 'WAW-003',
                'difficulty'  => 'sedang',
                'ref'         => 'KepmenPANRB 347/2024 - Wawancara Keadilan & Etika',
                'question'    => 'Ketika Anda bertugas melayani penerimaan berkas bantuan sosial, tetangga dekat Anda datang memohon agar datanya dimasukkan padahal secara syarat ekonomi ia tidak memenuhi kriteria. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Menolak secara santun dan menjelaskan kriteria objektif penerima bantuan agar bantuan tepat sasaran kepada warga yang benar-benar berhak',
                    'B' => 'Meminta rekan lain yang menolak agar hubungan bertetangga tetap baik',
                    'C' => 'Menerima berkasnya dulu namun tidak memasukkannya ke sistem tanpa memberitahu',
                    'D' => 'Meloloskan datanya kali ini saja karena merasa tidak enak sebagai tetangga',
                ],
                'scores'      => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'explanation' => 'Keadilan dan integritas mengharuskan ASN tidak menyalahgunakan wewenang untuk kerabat/tetangga, sambil tetap berkomunikasi santun dan transparan (Opsi A = 4 poin).',
            ],
            [
                'code'        => 'WAW-004',
                'difficulty'  => 'mudah',
                'ref'         => 'KepmenPANRB 347/2024 - Wawancara Kepatuhan & Loyalitas',
                'question'    => 'Jika setelah dinyatakan lulus seleksi Anda ditempatkan di unit kerja yang fasilitasnya masih terbatas dan jauh dari pusat kota, bagaimana sikap Anda?',
                'options'     => [
                    'A' => 'Menerima penempatan dengan penuh tanggung jawab sesuai komitmen awal dan berupaya berinovasi memberi layanan terbaik',
                    'B' => 'Menjalani tugas sesuai ketentuan sambil berharap segera ada perbaikan fasilitas',
                    'C' => 'Menerima sementara namun segera mencari cara agar dapat pindah lokasi secepatnya',
                    'D' => 'Mempertimbangkan untuk mengundurkan diri karena tidak sesuai ekspektasi kenyamanan',
                ],
                'scores'      => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'explanation' => 'Komitmen kesiapan ditempatkan di seluruh wilayah NKRI dan ketangguhan beradaptasi merupakan sikap ideal ASN (Opsi A = 4 poin).',
            ],
        ];

        foreach ($wawancara as $w) {
            $best = array_keys($w['scores'], max($w['scores']))[0];
            $rows[] = [
                'category_id'      => $catMap['PPPK_WAWANCARA'],
                'topic_id'         => $topicMap['pppk-wawancara'],
                'question_code'    => $w['code'],
                'question_text'    => $w['question'],
                'question_svg'     => null,
                'option_a'         => $w['options']['A'],
                'option_b'         => $w['options']['B'],
                'option_c'         => $w['options']['C'],
                'option_d'         => $w['options']['D'],
                'option_e'         => null,
                'score_a'          => $w['scores']['A'],
                'score_b'          => $w['scores']['B'],
                'score_c'          => $w['scores']['C'],
                'score_d'          => $w['scores']['D'],
                'score_e'          => 0,
                'correct_option'   => $best,
                'explanation'      => $w['explanation'],
                'difficulty'       => $w['difficulty'],
                'source_reference' => $w['ref'],
                'year_tag'         => '2025',
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        // ============================================================
        // 4. SKB UMUM: UU NO. 20/2023 ASN & BERAKHLAK (6 soal, skor 5/0)
        // ============================================================
        $skb = [
            [
                'code'        => 'SKB-001',
                'difficulty'  => 'mudah',
                'ref'         => 'UU No. 20 Tahun 2023 tentang ASN - Pasal 1',
                'question'    => 'Berdasarkan Pasal 1 Undang-Undang Nomor 20 Tahun 2023 tentang Aparatur Sipil Negara, yang dimaksud dengan Pegawai ASN terdiri atas...',
                'options'     => [
                    'A' => 'Pegawai Negeri Sipil dan Tenaga Honorer',
                    'B' => 'Pegawai Negeri Sipil (PNS) dan Pegawai Pemerintah dengan Perjanjian Kerja (PPPK)',
                    'C' => 'Pegawai Tetap dan Pegawai Tidak Tetap Instansi Pemerintah',
                    'D' => 'PNS, PPPK, dan Pejabat Negara Politis',
                    'E' => 'Pegawai Pusat dan Pegawai Badan Usaha Milik Negara',
                ],
                'correct'     => 'B',
                'explanation' => 'Pasal 1 angka 3 dan Pasal 5 UU No. 20 Tahun 2023 menegaskan bahwa Pegawai ASN terdiri atas Pegawai Negeri Sipil (PNS) dan Pegawai Pemerintah dengan Perjanjian Kerja (PPPK).',
            ],
            [
                'code'        => 'SKB-002',
                'difficulty'  => 'mudah',
                'ref'         => 'UU No. 20 Tahun 2023 tentang ASN - Pasal 10',
                'question'    => 'Manakah di bawah ini yang **bukan** merupakan tiga fungsi utama Pegawai ASN sebagaimana diatur dalam Pasal 10 UU Nomor 20 Tahun 2023?',
                'options'     => [
                    'A' => 'Pelaksana kebijakan publik',
                    'B' => 'Pelayan publik',
                    'C' => 'Pengawas anggaran partai politik',
                    'D' => 'Perekat dan pemersatu bangsa',
                    'E' => 'Menjalankan pelayanan publik yang profesional dan berkualitas',
                ],
                'correct'     => 'C',
                'explanation' => 'Pasal 10 UU No. 20 Tahun 2023 menyebutkan tiga fungsi utama Pegawai ASN: (1) Pelaksana kebijakan publik, (2) Pelayan publik, dan (3) Perekat dan pemersatu bangsa. Mengawasi anggaran partai politik bukan fungsi ASN.',
            ],
            [
                'code'        => 'SKB-003',
                'difficulty'  => 'sedang',
                'ref'         => 'UU No. 20 Tahun 2023 tentang ASN - Sistem Merit',
                'question'    => 'Inti dari penerapan **Sistem Merit** dalam manajemen ASN menurut UU Nomor 20 Tahun 2023 adalah pengelolaan kebijakan dan manajemen ASN yang didasarkan pada...',
                'options'     => [
                    'A' => 'Kedekatan personal dengan pejabat pembina kepegawaian',
                    'B' => 'Kualifikasi, kompetensi, dan kinerja secara adil dan wajar tanpa diskriminasi',
                    'C' => 'Urutan masa kerja atau senioritas usia semata',
                    'D' => 'Keterwakilan latar belakang politik atau daerah asal',
                    'E' => 'Keseragaman besaran tunjangan tanpa memperhatikan beban kerja',
                ],
                'correct'     => 'B',
                'explanation' => 'Sistem Merit memastikan rekrutmen, promosi, mutasi, dan penghargaan ASN dilakukan secara objektif berdasarkan kualifikasi, kompetensi, potensi, dan kinerja secara adil tanpa membedakan latar belakang SARA, gender, atau politik.',
            ],
            [
                'code'        => 'SKB-004',
                'difficulty'  => 'mudah',
                'ref'         => 'SE MenPANRB No. 20/2021 - Core Values BerAKHLAK',
                'question'    => 'Seorang petugas Dinas Dukcapil melayani warga lansia dengan sabar, ramah, cekatan, serta mencarikan solusi atas kelengkapan dokumen yang tertinggal. Perilaku ini paling mencerminkan nilai dasar ASN BerAKHLAK yaitu...',
                'options'     => [
                    'A' => 'Akuntabel',
                    'B' => 'Kompeten',
                    'C' => 'Berorientasi Pelayanan',
                    'D' => 'Loyal',
                    'E' => 'Adaptif',
                ],
                'correct'     => 'C',
                'explanation' => 'Panduan perilaku nilai **Berorientasi Pelayanan** adalah: memahami dan memenuhi kebutuhan masyarakat; ramah, cekatan, solutif, dan dapat diandalkan; serta melakukan perbaikan tiada henti.',
            ],
            [
                'code'        => 'SKB-005',
                'difficulty'  => 'sedang',
                'ref'         => 'SE MenPANRB No. 20/2021 - Core Values BerAKHLAK',
                'question'    => 'Seorang bendahara instansi mencatat setiap penggunaan anggaran negara secara transparan, menggunakan barang milik negara secara efektif dan efisien, serta menolak segala bentuk gratifikasi. Perilaku tersebut sesuai panduan perilaku nilai...',
                'options'     => [
                    'A' => 'Akuntabel',
                    'B' => 'Harmonis',
                    'C' => 'Kolaboratif',
                    'D' => 'Adaptif',
                    'E' => 'Kompeten',
                ],
                'correct'     => 'A',
                'explanation' => 'Nilai **Akuntabel** berpanduan perilaku: melaksanakan tugas dengan jujur, bertanggung jawab, cermat, disiplin, berintegritas tinggi; menggunakan kekayaan dan BMN secara bertanggung jawab, efektif, dan efisien; serta tidak menyalahgunakan kewenangan jabatan.',
            ],
            [
                'code'        => 'SKB-006',
                'difficulty'  => 'sedang',
                'ref'         => 'SE MenPANRB No. 20/2021 - Core Values BerAKHLAK',
                'question'    => 'Dalam menghadapi perubahan cepat di era pemerintahan digital, seorang ASN terus berinovasi mengembangkan metode layanan daring baru serta bersikap proaktif menyesuaikan diri terhadap regulasi terkini. Sikap ini merupakan wujud nilai dasar...',
                'options'     => [
                    'A' => 'Loyal',
                    'B' => 'Harmonis',
                    'C' => 'Adaptif',
                    'D' => 'Akuntabel',
                    'E' => 'Berorientasi Pelayanan',
                ],
                'correct'     => 'C',
                'explanation' => 'Nilai **Adaptif** memiliki panduan perilaku: cepat menyesuaikan diri menghadapi perubahan, terus berinovasi dan mengembangkan kreativitas, serta bertindak proaktif.',
            ],
        ];

        foreach ($skb as $item) {
            $rows[] = [
                'category_id'      => $catMap['SKB_UMUM'],
                'topic_id'         => $topicMap['skb-uu-asn-berakhlak'],
                'question_code'    => $item['code'],
                'question_text'    => $item['question'],
                'question_svg'     => null,
                'option_a'         => $item['options']['A'],
                'option_b'         => $item['options']['B'],
                'option_c'         => $item['options']['C'],
                'option_d'         => $item['options']['D'],
                'option_e'         => $item['options']['E'],
                'score_a'          => $item['correct'] === 'A' ? 5 : 0,
                'score_b'          => $item['correct'] === 'B' ? 5 : 0,
                'score_c'          => $item['correct'] === 'C' ? 5 : 0,
                'score_d'          => $item['correct'] === 'D' ? 5 : 0,
                'score_e'          => $item['correct'] === 'E' ? 5 : 0,
                'correct_option'   => $item['correct'],
                'explanation'      => $item['explanation'],
                'difficulty'       => $item['difficulty'],
                'source_reference' => $item['ref'],
                'year_tag'         => '2025',
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        $this->db->table('questions')->insertBatch($rows);
    }
}

