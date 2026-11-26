<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BankSoalUpdate2026Seeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Add 3 latest official references (idempotent)
        $newReferences = [
            [
                'title'      => 'UU Nomor 59 Tahun 2024 tentang RPJPN 2025–2045 (Visi Indonesia Emas 2045)',
                'ref_type'   => 'Perundang-undangan',
                'issuer'     => 'Pemerintah RI & DPR RI',
                'year'       => '2024',
                'summary'    => 'Menetapkan arah pembangunan nasional 20 tahun menuju Visi Indonesia Emas 2045: Negara Kesatuan Republik Indonesia yang Bersatu, Berdaulat, Maju, dan Berkelanjutan dengan 8 misi pembangunan, 17 arah pembangunan, dan 45 indikator utama.',
                'key_points' => json_encode([
                    'Visi 2045: NKRI yang Bersatu, Berdaulat, Maju, dan Berkelanjutan',
                    'Target pendapatan per kapita setara negara maju dan kemiskinan menuju 0%',
                    'Menjadi rujukan strategis baru pada soal TWK HOTS dan SKB 2025/2026',
                ], JSON_UNESCAPED_UNICODE),
                'url'        => 'https://peraturan.bpk.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Perpres Nomor 82 Tahun 2023 tentang Percepatan Transformasi Digital & GovTech Indonesia (INA Digital)',
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Presiden RI',
                'year'       => '2023',
                'summary'    => 'Mengatur percepatan transformasi digital dan keterpaduan layanan digital nasional melalui penyelenggaraan GovTech Indonesia (INA Digital) untuk mengintegrasikan layanan prioritas publik lintas sektor.',
                'key_points' => json_encode([
                    'Mengakhiri ego sektoral ribuan aplikasi terpisah di instansi pemerintah',
                    'Menyatukan layanan kesehatan, pendidikan, bantuan sosial, kependudukan, dan aparatur negara',
                    'Fokus utama materi TIK, TKP Adaptasi Teknologi, dan SKB Reformasi Birokrasi',
                ], JSON_UNESCAPED_UNICODE),
                'url'        => 'https://peraturan.bpk.go.id/',
                'created_at' => $now,
            ],
            [
                'title'      => 'Perpres Nomor 95 Tahun 2018 (SPBE) & Perpres Nomor 39 Tahun 2019 (Satu Data Indonesia)',
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Presiden RI & KemenPANRB',
                'year'       => '2019',
                'summary'    => 'Landasan hukum Sistem Pemerintahan Berbasis Elektronik (SPBE) dan tata kelola Satu Data Indonesia (SDI) untuk menjamin interoperabilitas layanan digital serta pengambilan kebijakan berbasis data (evidence-based policy).',
                'key_points' => json_encode([
                    '4 Prinsip Satu Data Indonesia: Standar Data, Metadata, Interoperabilitas, dan Kode Referensi/Data Induk',
                    'Visi Grand Design Reformasi Birokrasi: Mewujudkan Birokrasi Kelas Dunia (World Class Bureaucracy)',
                    'Sering diujikan pada SKB Umum, PPPK Teknis, dan TKP TIK',
                ], JSON_UNESCAPED_UNICODE),
                'url'        => 'https://data.go.id/',
                'created_at' => $now,
            ],
        ];

        $refTable = $this->db->table('references_catalog');
        foreach ($newReferences as $ref) {
            if (! $refTable->where('title', $ref['title'])->get()->getRowArray()) {
                $refTable->insert($ref);
            }
        }

        // 2. Fetch Category & Topic Maps
        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $c) {
            $catMap[$c['code']] = (int) $c['id'];
        }
        $topicMap = [];
        foreach ($this->db->table('topics')->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        // Inline SVG for new TIU Figural question (TIU-035)
        $svgDots = '<svg viewBox="0 0 420 96" class="img-fluid rounded border bg-white p-2" style="max-height:110px" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="10" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<circle cx="48" cy="48" r="7" fill="#0d6efd"/>'
            . '<rect x="114" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<circle cx="138" cy="48" r="7" fill="#0d6efd"/><circle cx="166" cy="48" r="7" fill="#0d6efd"/>'
            . '<rect x="218" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<circle cx="242" cy="34" r="6.5" fill="#0d6efd"/><circle cx="270" cy="34" r="6.5" fill="#0d6efd"/>'
            . '<circle cx="242" cy="62" r="6.5" fill="#0d6efd"/><circle cx="270" cy="62" r="6.5" fill="#0d6efd"/>'
            . '<rect x="322" y="10" width="76" height="76" rx="8" fill="#eef4ff" stroke="#6c757d" stroke-width="2" stroke-dasharray="5,4"/>'
            . '<text x="360" y="57" text-anchor="middle" font-size="28" font-weight="bold" fill="#0d6efd">?</text>'
            . '</svg>';

        // 3. 40 New Verified 2025/2026 FR Questions
        $newQuestions = [
            // ==================== TWK HOTS FR 2025/2026 (10 soal) ====================
            [
                'cat' => 'TWK', 'topic' => 'twk-nasionalisme', 'code' => 'TWK-021', 'diff' => 'sulit',
                'ref' => 'FR SKD CPNS 2025/2026 - TWK Penalaran Nasionalisme',
                'q'   => 'Di sebuah kawasan perkotaan yang multikultural, sekelompok warga menolak rencana pembangunan rumah ibadah kelompok minoritas dengan alasan khawatir tradisi lokal akan tergerus. Sebagai ASN yang bertugas di wilayah tersebut, sikap nasionalisme konstitusional yang paling tepat adalah...',
                'opt' => [
                    'A' => 'Mendukung penolakan warga lokal demi mencegah keributan jangka pendek di wilayah kerja',
                    'B' => 'Meminta kelompok minoritas mencari lokasi lain yang lebih homogen agar tidak memicu konflik',
                    'C' => 'Memberikan pemahaman bahwa kebebasan beribadah dijamin konstitusi serta mendorong dialog konstruktif antarumat beragama',
                    'D' => 'Langsung menindak seluruh warga tanpa membuka ruang komunikasi atau mediasi sosial',
                    'E' => 'Membiarkan persoalan tersebut diselesaikan sendiri oleh masyarakat karena menyangkut urusan keyakinan',
                ],
                'correct' => 'C',
                'exp'     => 'Nasionalisme Indonesia berlandaskan Pancasila dan Pasal 29 ayat (2) UUD 1945 yang menjamin kemerdekaan tiap penduduk beribadah. Opsi C merangkul keberagaman (Bhinneka Tunggal Ika) dengan mengedepankan edukasi konstitusi dan dialog damai.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-nasionalisme', 'code' => 'TWK-022', 'diff' => 'sedang',
                'ref' => 'FR TWK 2025/2026 - Politik Luar Negeri Bebas Aktif',
                'q'   => 'Politik luar negeri Indonesia bersifat bebas aktif sebagaimana diamanatkan Pembukaan UUD 1945 alinea I dan IV. Wujud nyata peran "aktif" Indonesia dalam kancah internasional yang sesuai amanat konstitusi adalah...',
                'opt' => [
                    'A' => 'Mengirimkan Kontingen Garuda sebagai bagian dari misi pemeliharaan perdamaian PBB di wilayah konflik',
                    'B' => 'Membentuk pakta pertahanan militer eksklusif untuk menyaingi negara adidaya',
                    'C' => 'Ikut mencampuri urusan politik dalam negeri negara sahabat demi kepentingan ekonomi',
                    'D' => 'Menutup diri dari seluruh kerja sama multilateral agar tetap netral',
                    'E' => 'Memasok persenjataan kepada salah satu pihak yang sedang bertikai di luar negeri',
                ],
                'correct' => 'A',
                'exp'     => 'Prinsip "aktif" berarti Indonesia berperan aktif ikut melaksanakan ketertiban dunia berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial — salah satunya melalui pengiriman Pasukan Garuda dalam misi perdamaian PBB.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bela-negara', 'code' => 'TWK-023', 'diff' => 'sedang',
                'ref' => 'FR TWK 2025/2026 - Bela Negara Sesuai Profesi',
                'q'   => 'Seorang peneliti muda Indonesia menemukan inovasi baterai energi terbarukan yang sangat efisien. Perusahaan multinasional asing menawarkan dana besar dengan syarat hak paten diserahkan penuh dan ia berpindah kewarganegaraan. Ia memilih menolak dan mengembangkan risetnya bersama talenta muda di Indonesia. Tindakan tersebut merupakan wujud bela negara berupa...',
                'opt' => [
                    'A' => 'Pengabdian sesuai dengan profesi dan keahlian demi kemandirian bangsa',
                    'B' => 'Pelatihan dasar kemiliteran secara wajib bagi warga sipil',
                    'C' => 'Kewajiban menjadi komponen cadangan pertahanan bersenjata',
                    'D' => 'Penolakan mutlak terhadap kerja sama riset internasional',
                    'E' => 'Pengutamaan kepentingan kelompok akademisi semata',
                ],
                'correct' => 'A',
                'exp'     => 'Sesuai UU No. 3 Tahun 2002 tentang Pertahanan Negara, wujud bela negara bagi masyarakat sipil/profesional di masa damai adalah pengabdian sesuai profesi yang berdampak strategis bagi kedaulatan dan kemajuan Indonesia.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-integritas', 'code' => 'TWK-024', 'diff' => 'sulit',
                'ref' => 'FR TWK 2025/2026 - Dilema Etika Integritas ASN',
                'q'   => 'Seorang pejabat pembuat komitmen (PPK) pengadaan barang ditekan oleh atasannya untuk memenangkan perusahaan milik kerabat atasan, padahal harga penawarannya lebih mahal dan mutunya kalah dibanding peserta tender lain. Sikap yang paling mencerminkan integritas ASN adalah...',
                'opt' => [
                    'A' => 'Memenangkan perusahaan kerabat atasan demi menjaga stabilitas karier dan keharmonisan kerja',
                    'B' => 'Menolak secara tegas intervensi tersebut dan tetap memutus pemenang tender secara objektif, transparan, dan sesuai aturan',
                    'C' => 'Meloloskan perusahaan kerabat atasan dengan catatan informal agar memperbaiki kualitas di kemudian hari',
                    'D' => 'Meminta staf bawahan yang menandatangani berita acara pemenang agar dirinya tidak terkena risiko hukum',
                    'E' => 'Membatalkan proyek secara sepihak tanpa dasar hukum untuk menghindari konflik dengan atasan',
                ],
                'correct' => 'B',
                'exp'     => 'Integritas menuntut keberanian moral menegakkan kebenaran dan aturan hukum meski menghadapi tekanan atasan. Menolak intervensi konflik kepentingan (nepotisme) serta menjaga transparansi pengadaan adalah standar mutlak ASN.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'TWK-025', 'diff' => 'sulit',
                'ref' => 'FR TWK 2025/2026 - Hierarki Hukum & Prinsip NKRI',
                'q'   => 'Suatu pemerintah daerah menerbitkan Peraturan Daerah (Perda) yang membatasi hak berusaha warga pendatang dari provinsi lain demi melindungi pelaku usaha lokal. Ditinjau dari sistem hukum nasional dan Pilar NKRI, kedudukan Perda tersebut adalah...',
                'opt' => [
                    'A' => 'Sah secara mutlak karena daerah memiliki otonomi penuh membuat aturan ekonomi',
                    'B' => 'Dapat diberlakukan selama disetujui mayoritas tokoh masyarakat setempat',
                    'C' => 'Bertentangan dengan UUD 1945 dan prinsip NKRI sehingga dapat diuji dan dibatalkan melalui judicial review di Mahkamah Agung',
                    'D' => 'Harus dibiarkan berlaku dahulu hingga dievaluasi oleh mekanisme pasar bebas',
                    'E' => 'Hanya dapat dibatalkan melalui referendum warga daerah tersebut',
                ],
                'correct' => 'C',
                'exp'     => 'Berdasarkan hierarki peraturan perundang-undangan (UU No. 12/2011) dan prinsip NKRI, Perda tidak boleh diskriminatif atau bertentangan dengan UUD 1945 maupun UU di atasnya. Pengujian Perda terhadap UU menjadi kewenangan Mahkamah Agung (judicial review).',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'TWK-026', 'diff' => 'sedang',
                'ref' => 'FR TWK 2025/2026 - Otonomi Daerah Pasal 18 UUD 1945',
                'q'   => 'Pelaksanaan otonomi daerah berdasarkan Pasal 18, 18A, dan 18B UUD 1945 memberikan kewenangan luas kepada daerah, namun tetap memiliki batasan urusan pemerintahan absolut di tangan pusat. Tujuan utama pemberian rambu-rambu tersebut adalah agar...',
                'opt' => [
                    'A' => 'Pemerintah pusat dapat menyerahkan urusan pertahanan dan moneter kepada provinsi',
                    'B' => 'Daerah dapat bertindak sepenuhnya terpisah dari kebijakan nasional',
                    'C' => 'Terwujud pemerataan kesejahteraan sekaligus mencegah kesenjangan ekstrem dan potensi separatisme dalam bingkai NKRI',
                    'D' => 'Pendapatan Asli Daerah (PAD) seluruhnya ditarik kembali ke kas pusat',
                    'E' => 'Kepala daerah tidak lagi memerlukan koordinasi dengan kementerian terkait',
                ],
                'correct' => 'C',
                'exp'     => 'Desentralisasi di Indonesia berjalan dalam koridor Negara Kesatuan (NKRI). Urusan absolut (politik luar negeri, pertahanan, keamanan, yustisi, moneter/fiskal nasional, dan agama) tetap di pusat guna menjaga keutuhan bangsa dan mencegah disintegrasi.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'TWK-027', 'diff' => 'mudah',
                'ref' => 'FR TWK 2025/2026 - Hak Prerogatif Presiden UUD 1945',
                'q'   => 'Dalam sistem pemerintahan presidensial menurut UUD 1945, Presiden memiliki kewenangan istimewa untuk mengangkat dan memberhentikan menteri-menteri negara tanpa dapat diintervensi langsung oleh DPR. Kewenangan istimewa tersebut dikenal sebagai...',
                'opt' => [
                    'A' => 'Hak angket',
                    'B' => 'Hak interpelasi',
                    'C' => 'Hak prerogatif',
                    'D' => 'Hak imunitas',
                    'E' => 'Hak inisiatif',
                ],
                'correct' => 'C',
                'exp'     => 'Hak prerogatif Presiden (Pasal 17 ayat 2 UUD 1945) adalah kewenangan istimewa Presiden sebagai kepala pemerintahan untuk mengangkat dan memberhentikan menteri. Sementara hak angket, interpelasi, dan imunitas adalah hak DPR.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'TWK-028', 'diff' => 'sedang',
                'ref' => 'UU No. 59 Tahun 2024 tentang RPJPN 2025–2045',
                'q'   => 'Berdasarkan Undang-Undang Nomor 59 Tahun 2024 tentang Rencana Pembangunan Jangka Panjang Nasional (RPJPN) 2025–2045, rumusan **Visi Indonesia Emas 2045** menetapkan Indonesia sebagai Negara Kesatuan Republik Indonesia yang...',
                'opt' => [
                    'A' => 'Tertutup dari perdagangan global dengan sistem ekonomi terpusat',
                    'B' => 'Bersatu, berdaulat, maju, dan berkelanjutan',
                    'C' => 'Berbentuk negara federal maritim dengan otonomi penuh di tiap pulau',
                    'D' => 'Berfokus tunggal pada sektor industri berat dan meninggalkan sektor pangan',
                    'E' => 'Menjadi pusat aliansi pakta militer di kawasan Asia Pasifik',
                ],
                'correct' => 'B',
                'exp'     => 'UU No. 59 Tahun 2024 tentang RPJPN 2025–2045 secara resmi merumuskan Visi Indonesia Emas 2045 sebagai "Negara Kesatuan Republik Indonesia yang Bersatu, Berdaulat, Maju, dan Berkelanjutan", dijabarkan dalam 8 misi, 17 arah pembangunan, dan 45 indikator utama.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bahasa-negara', 'code' => 'TWK-029', 'diff' => 'sedang',
                'ref' => 'FR TWK 2025/2026 - Kalimat Efektif EYD V',
                'q'   => 'Cermati kalimat berikut: *"Berdasarkan hasil survei menunjukkan bahwa tingkat literasi digital masyarakat meningkat signifikan pada tahun ini."* Perbaikan paling tepat agar kalimat tersebut menjadi **kalimat efektif** adalah...',
                'opt' => [
                    'A' => 'Menghilangkan kata "Berdasarkan" di awal kalimat',
                    'B' => 'Menghilangkan kata "bahwa" sebelum kata "tingkat"',
                    'C' => 'Mengubah kata "survei" menjadi "survey"',
                    'D' => 'Menambahkan tanda koma setelah kata "menunjukkan"',
                    'E' => 'Mengganti kata "meningkat" menjadi "ditingkatkan"',
                ],
                'correct' => 'A',
                'exp'     => 'Kata depan "Berdasarkan" di awal menyebabkan unsur "hasil survei" berubah fungsi menjadi Keterangan sehingga kalimat kehilangan Subjek. Menghapus "Berdasarkan" menjadikan "Hasil survei" (S) + "menunjukkan" (P) + "bahwa..." (O) — efektif dan lengkap.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bahasa-negara', 'code' => 'TWK-030', 'diff' => 'sedang',
                'ref' => 'FR TWK 2025/2026 - EYD Edisi V & Tanda Baca',
                'q'   => 'Manakah penulisan kalimat di bawah ini yang **sepenuhnya benar** sesuai kaidah Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?',
                'opt' => [
                    'A' => 'Pada tahun 1990an, Gubernur baru itu menyerahkan kwitansi pembayaran.',
                    'B' => 'Pada tahun 1990-an, gubernur baru itu menyerahkan kuitansi pembayaran.',
                    'C' => 'Pada tahun 1990-an, Gubernur baru itu menyerahkan kwitansi pembayaran.',
                    'D' => 'Pada tahun 1990an, gubernur baru itu menyerahkan kuitansi pembayaran.',
                    'E' => 'Pada tahun 1990-an, Gubernur Baru itu menyerahkan kuitansi pembayaran.',
                ],
                'correct' => 'B',
                'exp'     => 'Menurut EYD V: (1) Tanda hubung (-) wajib dipakai merangkai angka dengan akhiran `-an` → `1990-an`; (2) Nama jabatan yang tidak diikuti nama orang/instansi/daerah ditulis huruf kecil → `gubernur baru itu`; (3) Bentuk baku KBBI adalah `kuitansi` (bukan kwitansi).',
            ],

            // ==================== TIU FR 2025/2026 (12 soal) ====================
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU-024', 'diff' => 'sulit',
                'ref' => 'FR TIU 2025/2026 - Silogisme Kontraposisi',
                'q'   => 'Semua pegawai yang disiplin selalu datang tepat waktu dan mengenakan atribut lengkap. Sebagian staf administrasi tidak mengenakan atribut lengkap. Kesimpulan yang paling sah adalah...',
                'opt' => [
                    'A' => 'Semua staf administrasi adalah pegawai yang disiplin',
                    'B' => 'Sebagian staf administrasi bukan pegawai yang disiplin',
                    'C' => 'Sebagian pegawai yang disiplin tidak mengenakan atribut lengkap',
                    'D' => 'Semua staf administrasi datang tepat waktu',
                    'E' => 'Tidak ada staf administrasi yang datang tepat waktu',
                ],
                'correct' => 'B',
                'exp'     => 'Premis 1: Disiplin → (Tepat Waktu ∧ Atribut Lengkap). Kontraposisinya: (¬Tepat Waktu ∨ ¬Atribut Lengkap) → ¬Disiplin. Karena sebagian staf administrasi ¬Atribut Lengkap, maka sebagian staf administrasi pasti bukan pegawai yang disiplin.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-analitis', 'code' => 'TIU-025', 'diff' => 'sedang',
                'ref' => 'FR TIU 2025/2026 - Penalaran Analitis Urutan',
                'q'   => 'Enam orang pelari (A, B, C, D, E, dan F) finis berurutan dengan ketentuan: (1) D finis di urutan pertama; (2) B finis tepat di belakang D; (3) C finis tepat di depan A; (4) E finis di belakang A dan di depan F. Pelari yang finis di urutan **keempat** adalah...',
                'opt' => [
                    'A' => 'B',
                    'B' => 'C',
                    'C' => 'A',
                    'D' => 'E',
                    'E' => 'F',
                ],
                'correct' => 'C',
                'exp'     => 'Susun urutan pasti dari ke-1 hingga ke-6: (1) D, (2) B (tepat di belakang D). Tersisa posisi 3, 4, 5, 6 untuk C, A, E, F dengan syarat C tepat di depan A (C-A) serta A > E > F. Maka urutan lengkap: 1. D, 2. B, 3. C, 4. A, 5. E, 6. F. Urutan ke-4 adalah A.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU-026', 'diff' => 'sedang',
                'ref' => 'FR TIU 2025/2026 - Perbandingan Kuantitatif Persen & Akar',
                'q'   => 'Jika X = 0,25% dari 800 dan Y = ∛125 + 2, maka hubungan antara X dan Y yang tepat adalah...',
                'opt' => [
                    'A' => 'X > Y',
                    'B' => 'X < Y',
                    'C' => 'X = Y',
                    'D' => 'X = 2Y',
                    'E' => 'Hubungan X dan Y tidak dapat ditentukan',
                ],
                'correct' => 'B',
                'exp'     => 'Hitung X = (0,25/100) × 800 = 0,25 × 8 = 2. Hitung Y = ∛125 + 2 = 5 + 2 = 7. Karena 2 < 7, maka X < Y.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU-027', 'diff' => 'sedang',
                'ref' => 'FR TIU 2025/2026 - Perbandingan Kuantitatif Aljabar',
                'q'   => 'Diketahui a = 5 dan b = −3. Jika P = (a + b)² dan Q = a² + b², maka hubungan antara P dan Q adalah...',
                'opt' => [
                    'A' => 'P > Q',
                    'B' => 'P < Q',
                    'C' => 'P = Q',
                    'D' => 'P = Q − 10',
                    'E' => 'Hubungan P dan Q tidak dapat ditentukan',
                ],
                'correct' => 'B',
                'exp'     => 'P = (5 + (−3))² = 2² = 4. Sedangkan Q = 5² + (−3)² = 25 + 9 = 34. Karena 4 < 34, maka P < Q.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-deret', 'code' => 'TIU-028', 'diff' => 'sulit',
                'ref' => 'FR TIU 2025/2026 - Deret Pecahan',
                'q'   => 'Tentukan pecahan selanjutnya dari deret berikut: 2/3, 4/6, 6/11, 8/18, ...',
                'opt' => [
                    'A' => '10/24',
                    'B' => '10/25',
                    'C' => '10/27',
                    'D' => '12/27',
                    'E' => '10/29',
                ],
                'correct' => 'C',
                'exp'     => 'Pisahkan pola pembilang dan penyebut. Pembilang: 2, 4, 6, 8 (+2 konstan) → berikutnya 10. Penyebut: 3, 6, 11, 18 (selisih +3, +5, +7, bilangan ganjil naik) → selisih berikutnya +9 → 18 + 9 = 27. Jadi hasilnya 10/27.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-deret', 'code' => 'TIU-029', 'diff' => 'mudah',
                'ref' => 'FR TIU 2025/2026 - Deret Bilangan Persegi Panjang',
                'q'   => 'Bilangan selanjutnya yang tepat pada barisan 2, 6, 12, 20, 30, 42, ... adalah...',
                'opt' => [
                    'A' => '50',
                    'B' => '52',
                    'C' => '54',
                    'D' => '56',
                    'E' => '60',
                ],
                'correct' => 'D',
                'exp'     => 'Selisih antar suku: +4, +6, +8, +10, +12 (bertambah +2). Maka selisih berikutnya +14, sehingga 42 + 14 = 56 (atau rumus n(n+1) untuk n=7 → 7×8 = 56).',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU-030', 'diff' => 'mudah',
                'ref' => 'FR TIU 2025/2026 - Hitung Cepat Pecahan & Desimal',
                'q'   => 'Berapakah hasil dari 0,125 + (3/4) − 35% = ...',
                'opt' => [
                    'A' => '0,475',
                    'B' => '0,525',
                    'C' => '0,575',
                    'D' => '0,625',
                    'E' => '0,675',
                ],
                'correct' => 'B',
                'exp'     => 'Samakan ke desimal: 0,125 + 0,750 − 0,350 = 0,875 − 0,350 = 0,525.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-cerita', 'code' => 'TIU-031', 'diff' => 'sulit',
                'ref' => 'FR TIU 2025/2026 - Soal Cerita Proyek Terhenti',
                'q'   => 'Renovasi gedung kantor direncanakan selesai dalam 30 hari oleh 16 orang pekerja. Setelah berjalan 10 hari, pekerjaan terhenti selama 4 hari karena kendala cuaca. Agar proyek tetap selesai tepat waktu, berapa **tambahan pekerja** yang dibutuhkan?',
                'opt' => [
                    'A' => '4 orang',
                    'B' => '5 orang',
                    'C' => '6 orang',
                    'D' => '8 orang',
                    'E' => '20 orang',
                ],
                'correct' => 'A',
                'exp'     => 'Gunakan konsep sisa hari: Sisa normal = 30 − 10 = 20 hari (16 pekerja). Karena terhenti 4 hari, sisa efektif = 20 − 4 = 16 hari. Pekerja total yang dibutuhkan = (20/16) × 16 = 20 orang. Tambahan pekerja = 20 − 16 = 4 orang.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-cerita', 'code' => 'TIU-032', 'diff' => 'sedang',
                'ref' => 'FR TIU 2025/2026 - Soal Cerita Kecepatan Menyusul',
                'q'   => 'Andi berangkat menuju kantor menggunakan sepeda pukul 07.00 dengan kecepatan rata-rata 15 km/jam. Boni menyusul melalui jalur yang sama pukul 07.30 dengan kecepatan 25 km/jam. Pada pukul berapakah Boni berhasil menyusul Andi?',
                'opt' => [
                    'A' => '08.00',
                    'B' => '08.10',
                    'C' => '08.15',
                    'D' => '08.20',
                    'E' => '08.30',
                ],
                'correct' => 'C',
                'exp'     => 'Selisih waktu = 30 menit = 0,5 jam. Jarak yang sudah ditempuh Andi = 15 × 0,5 = 7,5 km. Waktu menyusul = Selisih jarak ÷ (v2 − v1) = 7,5 ÷ (25 − 15) = 0,75 jam = 45 menit. Jadi Boni menyusul pukul 07.30 + 45 menit = 08.15.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-cerita', 'code' => 'TIU-033', 'diff' => 'sedang',
                'ref' => 'FR TIU 2025/2026 - Statistika Rata-Rata Gabungan',
                'q'   => 'Nilai rata-rata ujian 25 orang peserta pelatihan adalah 70. Setelah 1 orang peserta ujian susulan bergabung, rata-rata keseluruhan menjadi 71. Berapakah nilai peserta ujian susulan tersebut?',
                'opt' => [
                    'A' => '86',
                    'B' => '90',
                    'C' => '94',
                    'D' => '96',
                    'E' => '98',
                ],
                'correct' => 'D',
                'exp'     => 'Jumlah nilai awal (25 orang) = 25 × 70 = 1.750. Jumlah nilai baru (26 orang) = 26 × 71 = 1.846. Maka nilai peserta susulan = 1.846 − 1.750 = 96.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-cerita', 'code' => 'TIU-034', 'diff' => 'sulit',
                'ref' => 'FR TIU 2025/2026 - Peluang Kombinasi',
                'q'   => 'Sebuah kotak berisi 4 bola merah dan 6 bola putih. Jika diambil 2 bola sekaligus secara acak, berapakah peluang terambilnya **kedua bola berwarna merah**?',
                'opt' => [
                    'A' => '1/15',
                    'B' => '2/15',
                    'C' => '3/15',
                    'D' => '4/15',
                    'E' => '2/5',
                ],
                'correct' => 'B',
                'exp'     => 'Total bola = 10. Ruang sampel n(S) = C(10, 2) = (10 × 9) / 2 = 45. Kejadian 2 merah n(A) = C(4, 2) = (4 × 3) / 2 = 6. Peluang P(A) = 6/45 = 2/15.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-figural', 'code' => 'TIU-035', 'diff' => 'mudah',
                'ref' => 'FR TIU 2025/2026 - Figural Serial Penambahan Elemen',
                'q'   => 'Amati pola pertambahan jumlah titik pada serial gambar berikut. Jumlah titik yang tepat untuk mengisi kotak bertanda tanya (?) adalah...',
                'svg' => $svgDots,
                'opt' => [
                    'A' => '5 titik biru',
                    'B' => '6 titik biru',
                    'C' => '8 titik biru',
                    'D' => '9 titik biru',
                    'E' => '10 titik biru',
                ],
                'correct' => 'C',
                'exp'     => 'Jumlah titik berlipat ganda (×2) pada setiap kotak: Kotak 1 = 1 titik, Kotak 2 = 2 titik, Kotak 3 = 4 titik, maka Kotak 4 = 4 × 2 = 8 titik biru.',
            ],

            // ==================== TKP FR 2025/2026 (8 soal, bobot 1-5) ====================
            [
                'cat' => 'TKP', 'topic' => 'tkp-pelayanan-publik', 'code' => 'TKP-019', 'diff' => 'sedang',
                'ref' => 'FR TKP 2025/2026 - Pelayanan Publik & Gangguan Sistem',
                'q'   => 'Anda bertugas di loket pelayanan terpadu. Seorang warga datang marah-marah karena sistem antrean daring sedang mengalami gangguan dan berkasnya gagal terunggah berulang kali. Sikap Anda yang paling tepat adalah...',
                'opt' => [
                    'A' => 'Mendengarkan keluhannya dengan empati, meminta maaf atas ketidaknyamanan, membantu memproses berkas secara manual sesuai prosedur darurat, serta melaporkan kendala ke tim TI',
                    'B' => 'Meminta warga tenang dan menyarankannya pulang dulu lalu mencoba mengunggah ulang keesokan harinya',
                    'C' => 'Memproses berkas secara manual sambil menunjukkan raut wajah kesal karena menyalahi alur utama',
                    'D' => 'Menyalahkan koneksi internet pada ponsel warga tersebut agar ia mengurus sendiri',
                    'E' => 'Meminta petugas keamanan mengeluarkan warga tersebut karena mengganggu ketertiban antrean',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Pelayanan publik responsif mengutamakan empati, solusi cepat dan tuntas saat terjadi gangguan teknis, serta tindak lanjut perbaikan sistem kepada tim terkait (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-tik', 'code' => 'TKP-020', 'diff' => 'sedang',
                'ref' => 'FR TKP 2025/2026 - TIK & Integrasi AI dalam Birokrasi',
                'q'   => 'Instansi Anda mulai menerapkan sistem otomatisasi berbasis kecerdasan buatan (AI) untuk klasifikasi surat masuk agar layanan lebih cepat. Sebagian rekan senior merasa cemas dan berniat mengabaikannya. Sikap Anda adalah...',
                'opt' => [
                    'A' => 'Mempelajari sistem AI tersebut secara cepat, lalu berinisiatif mendampingi dan membagikan panduan praktis kepada rekan senior agar seluruh tim beradaptasi bersama',
                    'B' => 'Mempelajari sistem AI dengan baik untuk pekerjaan pribadi dan membantu rekan senior jika mereka bertanya',
                    'C' => 'Menggunakan sistem AI sekadar menggugurkan kewajiban perintah pimpinan tanpa peduli kesulitan rekan lain',
                    'D' => 'Ikut merasa terbebani karena lebih nyaman dengan cara pengarsipan manual sebelumnya',
                    'E' => 'Menolak penerapan AI dan mengajak rekan lain tetap memakai metode manual lama',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'ASN modern di era AI dituntut cepat beradaptasi, antusias terhadap efisiensi digital, serta proaktif membantu kolega dalam transisi teknologi (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-tik', 'code' => 'TKP-021', 'diff' => 'sulit',
                'ref' => 'FR TKP 2025/2026 - Satu Data Indonesia & Ego Sektoral',
                'q'   => 'Di Dinas Kominfo tempat Anda bertugas, setiap bidang menyusun laporan dengan format data berbeda dan enggan berbagi data sehingga pimpinan kesulitan mengambil kebijakan cepat. Sikap Anda sesuai semangat Satu Data Indonesia adalah...',
                'opt' => [
                    'A' => 'Menunggu beberapa tahun sampai ada konsultan eksternal yang membenahi sistem data dinas',
                    'B' => 'Menginisiasi koordinasi lintas bidang untuk menyepakati standar format, metadata, dan kode referensi data terpadu yang mudah diakses bersama',
                    'C' => 'Membuat laporan versi perkiraan sendiri tanpa meminta data dari bidang lain agar cepat selesai',
                    'D' => 'Membiarkan saja karena ego sektoral sudah menjadi budaya lama di kantor',
                    'E' => 'Ikut menutup akses data bidang saya agar seimbang dengan bidang lainnya',
                ],
                'scores' => ['A' => 3, 'B' => 5, 'C' => 4, 'D' => 2, 'E' => 1],
                'exp'    => 'Prinsip Satu Data Indonesia menuntut standarisasi, interoperabilitas, dan keterbukaan lintas unit demi kebijakan berbasis data (Opsi B = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-jejaring-kerja', 'code' => 'TKP-022', 'diff' => 'sedang',
                'ref' => 'FR TKP 2025/2026 - Jejaring Kerja Lintas Divisi',
                'q'   => 'Dalam proyek strategis lintas divisi, tim dari divisi lain mengalami hambatan besar karena kekurangan data pendukung menjelang tenggat akhir. Sikap Anda adalah...',
                'opt' => [
                    'A' => 'Proaktif menawarkan bantuan dengan membagikan data relevan dari divisi Anda serta berdiskusi bersama mencari solusi tercepat',
                    'B' => 'Memberikan data hanya setelah mereka mengirimkan surat permintaan resmi berjenjang',
                    'C' => 'Fokus menyelesaikan tugas divisi sendiri terlebih dahulu baru membantu jika masih ada waktu tersisa',
                    'D' => 'Mengabaikan kendala mereka karena itu bukan bagian tanggung jawab divisi saya',
                    'E' => 'Melaporkan ke pimpinan bahwa divisi lain tidak kompeten sehingga menghambat jadwal proyek',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Jejaring kerja dan kolaborasi menilai kesigapan bersinergi lintas divisi demi keberhasilan target bersama instansi (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-sosial-budaya', 'code' => 'TKP-023', 'diff' => 'sedang',
                'ref' => 'FR TKP 2025/2026 - Sosial Budaya & Kearifan Lokal',
                'q'   => 'Anda ditugaskan menyosialisasikan program pembangunan desa di wilayah yang sangat menjunjung tinggi forum musyawarah adat sebelum warga menerima program baru. Langkah terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Menghormati kearifan lokal dengan bersilaturahmi kepada tokoh adat, menjelaskan manfaat program secara santun, dan melibatkan mereka dalam forum sosialisasi',
                    'B' => 'Tetap menjalankan sosialisasi langsung ke warga sesuai jadwal kantor tanpa melibatkan tokoh adat',
                    'C' => 'Menyerahkan seluruh anggaran dan pelaksanaan program kepada tokoh adat tanpa pendampingan',
                    'D' => 'Menunda program tanpa kepastian karena merasa pendekatan budaya terlalu rumit',
                    'E' => 'Meminta mutasi ke wilayah perkotaan karena tidak cocok dengan adat setempat',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Kepekaan sosial budaya memadukan penghormatan terhadap kearifan lokal dan tokoh masyarakat dengan tetap menjaga akuntabilitas program pemerintah (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-profesionalisme', 'code' => 'TKP-024', 'diff' => 'sedang',
                'ref' => 'FR TKP 2025/2026 - Profesionalisme & Ketelitian Laporan',
                'q'   => 'Menjelang jam pulang kantor, Anda menemukan kesalahan hitung kecil pada laporan keuangan yang wajib diserahkan esok pagi, sementara Anda sudah berjanji menjemput keluarga. Sikap paling profesional Anda adalah...',
                'opt' => [
                    'A' => 'Menuntaskan perbaikan laporan keuangan secara teliti terlebih dahulu, lalu segera menghubungi keluarga menjelaskan kondisinya dengan baik',
                    'B' => 'Memperbaiki bagian paling penting saja dan membawa sisa pekerjaan ke rumah',
                    'C' => 'Meminta rekan lain memperbaiki kesalahan saya agar bisa pulang tepat waktu',
                    'D' => 'Menyerahkan laporan apa adanya karena menganggap kesalahan kecil tidak akan disadari',
                    'E' => 'Langsung pulang dan membiarkan laporan tanpa koreksi',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Profesionalisme mengutamakan akurasi, tanggung jawab penuh atas hasil kerja, dan komunikasi yang bijak dengan pihak keluarga (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-anti-radikalisme', 'code' => 'TKP-025', 'diff' => 'sulit',
                'ref' => 'FR TKP 2025/2026 - Anti Radikalisme & Media Sosial',
                'q'   => 'Seorang rekan kerja kerap membagikan video provokatif di grup percakapan kantor yang mengajak mengganti ideologi Pancasila dan memusuhi kelompok warga tertentu. Sikap Anda adalah...',
                'opt' => [
                    'A' => 'Menegur secara tegas namun santun secara pribadi agar menghentikan aksinya, serta melaporkannya kepada pimpinan/pejabat berwenang jika tetap berlanjut demi menjaga keutuhan NKRI',
                    'B' => 'Mengingatkan secara umum di grup bahwa konten tersebut tidak layak dibagikan di lingkungan ASN',
                    'C' => 'Mengabaikan pesan dan keluar dari grup agar tidak ikut terlibat masalah',
                    'D' => 'Membiarkan saja atas nama kebebasan berpendapat pribadi',
                    'E' => 'Ikut meneruskan video tersebut ke grup lain agar menjadi bahan diskusi',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Sikap Anti Radikalisme tertinggi menuntut ketegasan menolak paham anti-Pancasila, langkah preventif yang santun, serta keberanian melapor melalui jalur formal instansi jika tidak diindahkan (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-pelayanan-publik', 'code' => 'TKP-026', 'diff' => 'mudah',
                'ref' => 'FR TKP 2025/2026 - Pelayanan Inklusif Disabilitas',
                'q'   => 'Seorang warga penyandang disabilitas tuli datang seorang diri ke loket Anda untuk mengurus administrasi kependudukan dan tampak ragu untuk berkomunikasi. Tindakan Anda yang paling tepat adalah...',
                'opt' => [
                    'A' => 'Menyambut dengan senyum ramah, menyediakan alat bantu komunikasi tertulis/visual yang jelas, dan mendampingi prosesnya dengan sabar hingga selesai',
                    'B' => 'Menuliskan daftar persyaratan singkat di kertas lalu memintanya membaca sendiri di ruang tunggu',
                    'C' => 'Meminta warga tersebut pulang dulu untuk mengajak anggota keluarga yang bisa berbicara',
                    'D' => 'Berbicara dengan suara sangat keras agar ia memahami maksud saya',
                    'E' => 'Mengalihkan antreannya ke akhir jam pelayanan agar tidak menghambat warga lain',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 2, 'D' => 3, 'E' => 1],
                'exp'    => 'Pelayanan publik yang inklusif dan ramah disabilitas menyediakan alternatif komunikasi yang efektif, penuh kesabaran, dan tanpa diskriminasi (Opsi A = 5 poin).',
            ],

            // ==================== PPPK & SKB 2025/2026 (10 soal) ====================
            [
                'cat' => 'PPPK_MANAJERIAL', 'topic' => 'pppk-manajerial', 'code' => 'MAN-006', 'diff' => 'sedang',
                'ref' => 'FR PPPK 2025/2026 - Manajerial Kepemimpinan Tim',
                'q'   => 'Anda ditunjuk memimpin tim kerja dengan tenggat waktu sangat sempit, namun sebagian anggota tampak pasif dan kurang peduli terhadap target. Tindakan kepemimpinan terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Membagi tugas secara adil sesuai keahlian, memberikan arahan target yang jelas, serta aktif memotivasi dan memantau progres tim bersama',
                    'B' => 'Melaporkan seluruh anggota yang pasif kepada pimpinan puncak agar segera diganti',
                    'C' => 'Mengancam akan memberikan nilai kinerja buruk jika mereka tidak segera bekerja',
                    'D' => 'Mengambil alih dan mengerjakan hampir seluruh bagian mereka sendirian agar cepat selesai',
                    'E' => 'Membiarkan mereka pasif dan melaporkan proyek gagal karena kurang dukungan tim',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Pemimpin yang efektif mampu menggerakkan, membagi peran secara adil, dan memotivasi tim di bawah tekanan tenggat (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'PPPK_MANAJERIAL', 'topic' => 'pppk-manajerial', 'code' => 'MAN-007', 'diff' => 'sulit',
                'ref' => 'FR PPPK 2025/2026 - Manajerial Pengambilan Keputusan Berbasis Data',
                'q'   => 'Anggaran operasional unit kerja Anda mengalami efisiensi sebesar 20% pada tahun berjalan. Sebagai koordinator perencanaan, dasar pengambilan keputusan terbaik dalam menyusun ulang prioritas program adalah...',
                'opt' => [
                    'A' => 'Menganalisis data capaian dan dampak layanan publik, lalu memprioritaskan program berdampak paling besar bagi masyarakat serta mengefisienkan kegiatan seremonial',
                    'B' => 'Memotong anggaran semua program secara merata sebesar 20% tanpa mengevaluasi urgensi masing-masing',
                    'C' => 'Mempertahankan kegiatan rutin internal kantor dan memangkas program pelayanan lapangan',
                    'D' => 'Menunda seluruh pelaksanaan program sampai ada tambahan anggaran perubahan',
                    'E' => 'Meminta setiap staf memilih kegiatan favoritnya masing-masing',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 2, 'D' => 3, 'E' => 1],
                'exp'    => 'Pengambilan keputusan manajerial berbasis data dan berorientasi hasil/pelayanan publik menempatkan program berdampak tinggi bagi masyarakat sebagai prioritas utama (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'PPPK_SOSKUL', 'topic' => 'pppk-soskul', 'code' => 'SOS-005', 'diff' => 'sedang',
                'ref' => 'FR PPPK 2025/2026 - Sosial Kultural Mediasi Konflik',
                'q'   => 'Dalam rapat proyek lintas unit yang diikuti pegawai dari berbagai daerah, terjadi perdebatan panas hanya karena kesalahpahaman intonasi bicara yang dianggap terlalu keras oleh peserta lain. Sikap Anda adalah...',
                'opt' => [
                    'A' => 'Mendinginkan suasana, menjadi penengah yang objektif dengan menjelaskan perbedaan gaya komunikasi antarbudaya, dan mengembalikan fokus pada tujuan rapat',
                    'B' => 'Melaporkan kedua pihak kepada moderator agar segera ditegur',
                    'C' => 'Diam saja dan menarik diri dari diskusi sampai suasana tenang sendiri',
                    'D' => 'Membela rekan yang berasal dari daerah yang sama dengan saya',
                    'E' => 'Ikut memanas-manasi perdebatan agar salah satu pihak mengalah',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Fungsi ASN sebagai perekat bangsa diwujudkan melalui kemampuan meredam konflik lintas budaya secara empatik dan objektif (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'PPPK_SOSKUL', 'topic' => 'pppk-soskul', 'code' => 'SOS-006', 'diff' => 'mudah',
                'ref' => 'FR PPPK 2025/2026 - Sosial Kultural Komunikasi Inklusif',
                'q'   => 'Anda bertugas mensosialisasikan kebijakan layanan kesehatan baru kepada warga pedesaan yang sebagian besar berusia lanjut dan kurang akrab dengan istilah teknis medis. Pendekatan sosial kultural terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Menyampaikan materi dengan bahasa sederhana, contoh keseharian, alat peraga visual, serta melibatkan kader posyandu setempat',
                    'B' => 'Membacakan langsung teks peraturan resmi sambil sesekali menjawab pertanyaan',
                    'C' => 'Membagikan brosur berisi istilah teknis lengkap agar warga mempelajarinya di rumah',
                    'D' => 'Hanya mengundang warga yang berpendidikan tinggi agar diskusi berjalan cepat',
                    'E' => 'Mempersingkat acara karena merasa warga sulit memahami materi teknis',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Komunikasi inklusif menyesuaikan gaya penyampaian dengan kondisi sosial dan tingkat pemahaman masyarakat tanpa mengurangi substansi layanan (Opsi A = 5 poin).',
            ],
            [
                'cat' => 'PPPK_WAWANCARA', 'topic' => 'pppk-wawancara', 'code' => 'WAW-005', 'diff' => 'sedang',
                'ref' => 'FR PPPK 2025/2026 - Wawancara Integritas & Kejujuran',
                'q'   => 'Anda mengetahui rekan kerja terdekat Anda melakukan manipulasi kecil pada laporan absensi dan perjalanan dinas demi keuntungan pribadi, sementara atasan belum mengetahuinya. Apa yang akan Anda lakukan?',
                'opt' => [
                    'A' => 'Menegur rekan secara baik-baik dan pribadi agar segera memperbaiki laporan sesuai fakta, serta melaporkannya sesuai prosedur jika ia tetap mengulangi',
                    'B' => 'Langsung melaporkannya ke atasan tanpa memberikan kesempatan klarifikasi kepada rekan',
                    'C' => 'Membiarkannya saja karena tidak ingin merusak hubungan pertemanan di kantor',
                    'D' => 'Ikut memanfaatkan celah yang sama karena merasa pengawasan sedang longgar',
                ],
                'scores' => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'exp'    => 'Integritas tinggi memadukan ketegasan menolak kecurangan dengan etika komunikasi persuasif sebelum eskalasi pelaporan formal (Opsi A = 4 poin).',
            ],
            [
                'cat' => 'PPPK_WAWANCARA', 'topic' => 'pppk-wawancara', 'code' => 'WAW-006', 'diff' => 'mudah',
                'ref' => 'FR PPPK 2025/2026 - Wawancara Keterbukaan Evaluasi',
                'q'   => 'Bagaimana sikap Anda apabila kinerja tim Anda mendapatkan kritik keras dari pimpinan maupun masyarakat karena dinilai masih lambat dalam merespons permohonan layanan?',
                'opt' => [
                    'A' => 'Menerima kritik dengan lapang dada, mengevaluasi titik hambatan secara objektif bersama tim, dan segera menerapkan langkah perbaikan terukur',
                    'B' => 'Menerima kritik tersebut sambil menjelaskan kendala keterbatasan jumlah pegawai di unit kami',
                    'C' => 'Mendengarkan kritik tersebut namun tetap bekerja seperti biasa karena sudah sesuai jam kerja',
                    'D' => 'Merasa tidak terima karena menganggap masyarakat tidak memahami beban kerja kami',
                ],
                'scores' => ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1],
                'exp'    => 'Komitmen perbaikan berkelanjutan dan keterbukaan menerima masukan adalah ciri integritas serta moralitas ASN unggul (Opsi A = 4 poin).',
            ],
            [
                'cat' => 'SKB_UMUM', 'topic' => 'skb-uu-asn-berakhlak', 'code' => 'SKB-007', 'diff' => 'sedang',
                'ref' => 'Perpres No. 82 Tahun 2023 - GovTech Indonesia (INA Digital)',
                'q'   => 'Pemerintah menerbitkan Peraturan Presiden Nomor 82 Tahun 2023 yang melahirkan GovTech Indonesia (*INA Digital*). Peran strategis utama GovTech Indonesia dalam kerangka SPBE adalah...',
                'opt' => [
                    'A' => 'Mengambil alih seluruh kewenangan penegakan hukum siber dari aparat kepolisian',
                    'B' => 'Mewajibkan setiap instansi membuat aplikasi mandiri sebanyak-banyaknya agar bersaing',
                    'C' => 'Mengintegrasikan dan mewujudkan keterpaduan layanan digital nasional lintas sektor agar birokrasi lincah, efisien, dan transparan',
                    'D' => 'Membatasi akses masyarakat terhadap informasi pelayanan publik secara daring',
                    'E' => 'Menghapus seluruh peran aparatur sipil negara dalam pelayanan langsung',
                ],
                'correct' => 'C',
                'exp'     => 'Perpres No. 82 Tahun 2023 menugaskan penyelenggaraan GovTech Indonesia (INA Digital) untuk mengintegrasikan aplikasi-aplikasi layanan prioritas lintas sektor ke dalam portal terpadu sehingga mengakhiri fragmentasi aplikasi pemerintah.',
            ],
            [
                'cat' => 'SKB_UMUM', 'topic' => 'skb-uu-asn-berakhlak', 'code' => 'SKB-008', 'diff' => 'mudah',
                'ref' => 'Perpres No. 95 Tahun 2018 tentang SPBE',
                'q'   => 'Esensi utama dari penerapan Sistem Pemerintahan Berbasis Elektronik (SPBE) berdasarkan Perpres Nomor 95 Tahun 2018 adalah...',
                'opt' => [
                    'A' => 'Memindahkan dokumen fisik ke penyimpanan pribadi pegawai',
                    'B' => 'Keterpaduan, efisiensi, dan interoperabilitas layanan digital antarinstansi pemerintah untuk menghilangkan sekat (silo) data',
                    'C' => 'Menghapus kewajiban pelaporan akuntabilitas kinerja instansi',
                    'D' => 'Membatasi interaksi masyarakat hanya melalui surat kertas konvensional',
                    'E' => 'Menyerahkan seluruh data kependudukan negara kepada pihak komersial',
                ],
                'correct' => 'B',
                'exp'     => 'SPBE bertujuan mewujudkan tata kelola pemerintahan yang bersih, efektif, transparan, dan akuntabel melalui keterpaduan dan interoperabilitas data/layanan digital antarinstansi pusat dan daerah.',
            ],
            [
                'cat' => 'SKB_UMUM', 'topic' => 'skb-uu-asn-berakhlak', 'code' => 'SKB-009', 'diff' => 'mudah',
                'ref' => 'Grand Design Reformasi Birokrasi Nasional',
                'q'   => 'Visi besar *Grand Design* Reformasi Birokrasi Nasional di Indonesia diarahkan untuk mewujudkan...',
                'opt' => [
                    'A' => 'Penambahan jumlah struktur birokrasi secara masif di setiap kementerian',
                    'B' => 'Birokrasi Kelas Dunia (World Class Bureaucracy) yang bersih, akuntabel, kapabel, dan berorientasi pelayanan publik prima',
                    'C' => 'Sentralisasi penuh seluruh kewenangan pelayanan kecamatan ke pemerintah pusat',
                    'D' => 'Penghapusan seluruh indikator penilaian kinerja instansi pemerintah',
                    'E' => 'Belanja modal teknologi tanpa evaluasi manfaat pelayanan',
                ],
                'correct' => 'B',
                'exp'     => 'Grand Design Reformasi Birokrasi Indonesia menargetkan terwujudnya Pemerintahan / Birokrasi Kelas Dunia (World Class Bureaucracy) dengan birokrasi bersih & akuntabel, kapabel, serta pelayanan publik yang prima.',
            ],
            [
                'cat' => 'SKB_UMUM', 'topic' => 'skb-uu-asn-berakhlak', 'code' => 'SKB-010', 'diff' => 'sedang',
                'ref' => 'Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia',
                'q'   => 'Berdasarkan Perpres Nomor 39 Tahun 2019 tentang Satu Data Indonesia, data yang dihasilkan produsen data pemerintah wajib memenuhi empat prinsip utama, yaitu...',
                'opt' => [
                    'A' => 'Standar Data, Metadata, Interoperabilitas Data, serta Kode Referensi dan/atau Data Induk',
                    'B' => 'Kerahasiaan Mutlak, Format Bebas, Pengarsipan Kertas, dan Akses Tertutup',
                    'C' => 'Kecepatan Publikasi, Monopoli Data, Biaya Berlangganan, dan Lisensi Tertutup',
                    'D' => 'Standar Lokal, Aplikasi Terpisah, Input Manual, dan Penyimpanan Luring',
                    'E' => 'Enkripsi Pribadi, Data Tidak Terstruktur, Duplikasi Basis Data, dan Akses Terbatas',
                ],
                'correct' => 'A',
                'exp'     => 'Pasal 3 Perpres No. 39 Tahun 2019 menetapkan 4 prinsip Satu Data Indonesia: (1) Memenuhi Standar Data; (2) Memiliki Metadata; (3) Memenuhi kaidah Interoperabilitas Data; dan (4) Menggunakan Kode Referensi dan/atau Data Induk.',
            ],
        ];

        $qTable     = $this->db->table('questions');
        $insertedByCat = [];

        foreach ($newQuestions as $item) {
            $exists = $qTable->where('question_code', $item['code'])->get()->getRowArray();
            if ($exists) {
                $insertedByCat[$item['cat']][] = (int) $exists['id'];
                continue;
            }

            $isWeighted = isset($item['scores']);
            if ($isWeighted) {
                $s = $item['scores'];
                $best = array_keys($s, max($s))[0];
                $scoreA = $s['A'] ?? 0;
                $scoreB = $s['B'] ?? 0;
                $scoreC = $s['C'] ?? 0;
                $scoreD = $s['D'] ?? 0;
                $scoreE = $s['E'] ?? 0;
            } else {
                $best   = $item['correct'];
                $scoreA = $best === 'A' ? 5 : 0;
                $scoreB = $best === 'B' ? 5 : 0;
                $scoreC = $best === 'C' ? 5 : 0;
                $scoreD = $best === 'D' ? 5 : 0;
                $scoreE = ($best === 'E' && ! empty($item['opt']['E'])) ? 5 : 0;
            }

            $qTable->insert([
                'category_id'      => $catMap[$item['cat']],
                'topic_id'         => $topicMap[$item['topic']],
                'question_code'    => $item['code'],
                'question_text'    => $item['q'],
                'question_svg'     => $item['svg'] ?? null,
                'option_a'         => $item['opt']['A'],
                'option_b'         => $item['opt']['B'],
                'option_c'         => $item['opt']['C'],
                'option_d'         => $item['opt']['D'],
                'option_e'         => $item['opt']['E'] ?? null,
                'score_a'          => $scoreA,
                'score_b'          => $scoreB,
                'score_c'          => $scoreC,
                'score_d'          => $scoreD,
                'score_e'          => $scoreE,
                'correct_option'   => $best,
                'explanation'      => $item['exp'],
                'difficulty'       => $item['diff'],
                'source_reference' => $item['ref'],
                'year_tag'         => '2026',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);

            $insertedByCat[$item['cat']][] = (int) $this->db->insertID();
        }

        // 4. Create new featured Exam Package: Tryout FR SKD CPNS 2025/2026 Terbaru (30 soal)
        $pkgTable = $this->db->table('exam_packages');
        $frSlug   = 'tryout-fr-skd-cpns-2025-2026';
        $frPkg    = $pkgTable->where('slug', $frSlug)->get()->getRowArray();

        if (! $frPkg) {
            $pkgTable->insert([
                'slug'             => $frSlug,
                'title'            => 'Tryout FR SKD CPNS 2025/2026 Terbaru (30 Soal HOTS)',
                'subtitle'         => 'Kompilasi Field Report TWK Penalaran, TIU HOTS & TKP AI/SPBE Terbaru',
                'exam_group'       => 'SKD',
                'mode'             => 'tryout',
                'duration_minutes' => 35,
                'passing_info'     => 'Proporsional Passing Grade SKD 2025/2026 (TWK ≥ 43%, TIU ≥ 46%, TKP ≥ 74%)',
                'badge_color'      => 'success',
                'is_featured'      => 1,
                'description'      => 'Paket terbaru berisi 30 soal Field Report 2025/2026: 10 TWK HOTS (RPJPN 2045, Otonomi Daerah, EYD V), 12 TIU (Silogisme Kontraposisi, Deret Pecahan, Proyek Terhenti, Kecepatan Menyusul, Peluang), dan 8 TKP (AI, Satu Data, Disabilitas, Anti Radikalisme).',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
            $frPkgId = (int) $this->db->insertID();
        } else {
            $frPkgId = (int) $frPkg['id'];
        }

        // 5. Attach new questions to the new FR package AND append to matching existing packages (idempotent)
        $pqTable = $this->db->table('package_questions');
        $appendToPackage = static function (int $packageId, array $qIds) use ($pqTable) {
            $maxOrder = (int) ($pqTable->selectMax('sort_order')->where('package_id', $packageId)->get()->getRow('sort_order') ?? 0);
            foreach ($qIds as $qId) {
                $exists = $pqTable->where('package_id', $packageId)->where('question_id', $qId)->get()->getRowArray();
                if (! $exists) {
                    $maxOrder++;
                    $pqTable->insert([
                        'package_id'  => $packageId,
                        'question_id' => $qId,
                        'sort_order'  => $maxOrder,
                    ]);
                }
            }
        };

        $twkNew = $insertedByCat['TWK'] ?? [];
        $tiuNew = $insertedByCat['TIU'] ?? [];
        $tkpNew = $insertedByCat['TKP'] ?? [];
        $pppkNew = array_merge(
            $insertedByCat['PPPK_MANAJERIAL'] ?? [],
            $insertedByCat['PPPK_SOSKUL'] ?? [],
            $insertedByCat['PPPK_WAWANCARA'] ?? []
        );
        $skbNew = $insertedByCat['SKB_UMUM'] ?? [];

        // New FR SKD 2025/2026 package = 30 soal (10 TWK + 12 TIU + 8 TKP)
        $appendToPackage($frPkgId, array_merge($twkNew, $tiuNew, $tkpNew));

        // Append to existing category & full packages
        $pkgBySlug = [];
        foreach ($pkgTable->get()->getResultArray() as $p) {
            $pkgBySlug[$p['slug']] = (int) $p['id'];
        }

        if (isset($pkgBySlug['simulasi-cat-skd-cpns-lengkap'])) {
            $appendToPackage($pkgBySlug['simulasi-cat-skd-cpns-lengkap'], array_merge($twkNew, $tiuNew, $tkpNew));
        }
        if (isset($pkgBySlug['latihan-intensif-twk-hots'])) {
            $appendToPackage($pkgBySlug['latihan-intensif-twk-hots'], $twkNew);
        }
        if (isset($pkgBySlug['latihan-intensif-tiu-lengkap'])) {
            $appendToPackage($pkgBySlug['latihan-intensif-tiu-lengkap'], $tiuNew);
        }
        if (isset($pkgBySlug['latihan-intensif-tkp-bobot-5'])) {
            $appendToPackage($pkgBySlug['latihan-intensif-tkp-bobot-5'], $tkpNew);
        }
        if (isset($pkgBySlug['tryout-pppk-manajerial-soskul-wawancara'])) {
            $appendToPackage($pkgBySlug['tryout-pppk-manajerial-soskul-wawancara'], $pppkNew);
        }
        if (isset($pkgBySlug['latihan-skb-uu-asn-berakhlak'])) {
            $appendToPackage($pkgBySlug['latihan-skb-uu-asn-berakhlak'], $skbNew);
        }
    }
}

