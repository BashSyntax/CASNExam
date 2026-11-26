-- ==========================================================================
-- CASNEXAM — SQL Update Bank Soal FR CPNS & PPPK 2025/2026 (+40 Soal Baru)
-- Aman dijalankan berulang (Idempotent / INSERT IGNORE + relasi by code/slug)
-- Generated at: 2026-11-24 10:43:05
-- ==========================================================================
USE `casnexam`;

-- 1. Tambah 3 Referensi Regulasi Terbaru 2024-2026
INSERT INTO `references_catalog` (`title`, `ref_type`, `issuer`, `year`, `summary`, `key_points`, `url`, `created_at`)
SELECT 'UU Nomor 59 Tahun 2024 tentang RPJPN 2025–2045 (Visi Indonesia Emas 2045)', 'Perundang-undangan', 'Pemerintah RI & DPR RI', '2024', 'Menetapkan arah pembangunan nasional 20 tahun menuju Visi Indonesia Emas 2045: Negara Kesatuan Republik Indonesia yang Bersatu, Berdaulat, Maju, dan Berkelanjutan dengan 8 misi pembangunan, 17 arah pembangunan, dan 45 indikator utama.', '[\"Visi 2045: NKRI yang Bersatu, Berdaulat, Maju, dan Berkelanjutan\",\"Target pendapatan per kapita setara negara maju dan kemiskinan menuju 0%\",\"Menjadi rujukan strategis baru pada soal TWK HOTS dan SKB 2025\\/2026\"]', 'https://peraturan.bpk.go.id/', '2026-11-24 10:43:05'
WHERE NOT EXISTS (SELECT 1 FROM `references_catalog` WHERE `title` = 'UU Nomor 59 Tahun 2024 tentang RPJPN 2025–2045 (Visi Indonesia Emas 2045)');
INSERT INTO `references_catalog` (`title`, `ref_type`, `issuer`, `year`, `summary`, `key_points`, `url`, `created_at`)
SELECT 'Perpres Nomor 82 Tahun 2023 tentang Percepatan Transformasi Digital & GovTech Indonesia (INA Digital)', 'Regulasi Resmi', 'Presiden RI', '2023', 'Mengatur percepatan transformasi digital dan keterpaduan layanan digital nasional melalui penyelenggaraan GovTech Indonesia (INA Digital) untuk mengintegrasikan layanan prioritas publik lintas sektor.', '[\"Mengakhiri ego sektoral ribuan aplikasi terpisah di instansi pemerintah\",\"Menyatukan layanan kesehatan, pendidikan, bantuan sosial, kependudukan, dan aparatur negara\",\"Fokus utama materi TIK, TKP Adaptasi Teknologi, dan SKB Reformasi Birokrasi\"]', 'https://peraturan.bpk.go.id/', '2026-11-24 10:43:05'
WHERE NOT EXISTS (SELECT 1 FROM `references_catalog` WHERE `title` = 'Perpres Nomor 82 Tahun 2023 tentang Percepatan Transformasi Digital & GovTech Indonesia (INA Digital)');
INSERT INTO `references_catalog` (`title`, `ref_type`, `issuer`, `year`, `summary`, `key_points`, `url`, `created_at`)
SELECT 'Perpres Nomor 95 Tahun 2018 (SPBE) & Perpres Nomor 39 Tahun 2019 (Satu Data Indonesia)', 'Regulasi Resmi', 'Presiden RI & KemenPANRB', '2019', 'Landasan hukum Sistem Pemerintahan Berbasis Elektronik (SPBE) dan tata kelola Satu Data Indonesia (SDI) untuk menjamin interoperabilitas layanan digital serta pengambilan kebijakan berbasis data (evidence-based policy).', '[\"4 Prinsip Satu Data Indonesia: Standar Data, Metadata, Interoperabilitas, dan Kode Referensi\\/Data Induk\",\"Visi Grand Design Reformasi Birokrasi: Mewujudkan Birokrasi Kelas Dunia (World Class Bureaucracy)\",\"Sering diujikan pada SKB Umum, PPPK Teknis, dan TKP TIK\"]', 'https://data.go.id/', '2026-11-24 10:43:05'
WHERE NOT EXISTS (SELECT 1 FROM `references_catalog` WHERE `title` = 'Perpres Nomor 95 Tahun 2018 (SPBE) & Perpres Nomor 39 Tahun 2019 (Satu Data Indonesia)');

-- 2. Tambah 40 Soal Terbaru FR SKD CPNS, PPPK & SKB 2025/2026
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-nasionalisme' LIMIT 1),
  'TWK-021', 'Di sebuah kawasan perkotaan yang multikultural, sekelompok warga menolak rencana pembangunan rumah ibadah kelompok minoritas dengan alasan khawatir tradisi lokal akan tergerus. Sebagai ASN yang bertugas di wilayah tersebut, sikap nasionalisme konstitusional yang paling tepat adalah...', NULL, 'Mendukung penolakan warga lokal demi mencegah keributan jangka pendek di wilayah kerja', 'Meminta kelompok minoritas mencari lokasi lain yang lebih homogen agar tidak memicu konflik', 'Memberikan pemahaman bahwa kebebasan beribadah dijamin konstitusi serta mendorong dialog konstruktif antarumat beragama', 'Langsung menindak seluruh warga tanpa membuka ruang komunikasi atau mediasi sosial', 'Membiarkan persoalan tersebut diselesaikan sendiri oleh masyarakat karena menyangkut urusan keyakinan', 0, 0, 5, 0, 0, 'C', 'Nasionalisme Indonesia berlandaskan Pancasila dan Pasal 29 ayat (2) UUD 1945 yang menjamin kemerdekaan tiap penduduk beribadah. Opsi C merangkul keberagaman (Bhinneka Tunggal Ika) dengan mengedepankan edukasi konstitusi dan dialog damai.', 'sulit', 'FR SKD CPNS 2025/2026 - TWK Penalaran Nasionalisme', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-nasionalisme' LIMIT 1),
  'TWK-022', 'Politik luar negeri Indonesia bersifat bebas aktif sebagaimana diamanatkan Pembukaan UUD 1945 alinea I dan IV. Wujud nyata peran \"aktif\" Indonesia dalam kancah internasional yang sesuai amanat konstitusi adalah...', NULL, 'Mengirimkan Kontingen Garuda sebagai bagian dari misi pemeliharaan perdamaian PBB di wilayah konflik', 'Membentuk pakta pertahanan militer eksklusif untuk menyaingi negara adidaya', 'Ikut mencampuri urusan politik dalam negeri negara sahabat demi kepentingan ekonomi', 'Menutup diri dari seluruh kerja sama multilateral agar tetap netral', 'Memasok persenjataan kepada salah satu pihak yang sedang bertikai di luar negeri', 5, 0, 0, 0, 0, 'A', 'Prinsip \"aktif\" berarti Indonesia berperan aktif ikut melaksanakan ketertiban dunia berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial — salah satunya melalui pengiriman Pasukan Garuda dalam misi perdamaian PBB.', 'sedang', 'FR TWK 2025/2026 - Politik Luar Negeri Bebas Aktif', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-bela-negara' LIMIT 1),
  'TWK-023', 'Seorang peneliti muda Indonesia menemukan inovasi baterai energi terbarukan yang sangat efisien. Perusahaan multinasional asing menawarkan dana besar dengan syarat hak paten diserahkan penuh dan ia berpindah kewarganegaraan. Ia memilih menolak dan mengembangkan risetnya bersama talenta muda di Indonesia. Tindakan tersebut merupakan wujud bela negara berupa...', NULL, 'Pengabdian sesuai dengan profesi dan keahlian demi kemandirian bangsa', 'Pelatihan dasar kemiliteran secara wajib bagi warga sipil', 'Kewajiban menjadi komponen cadangan pertahanan bersenjata', 'Penolakan mutlak terhadap kerja sama riset internasional', 'Pengutamaan kepentingan kelompok akademisi semata', 5, 0, 0, 0, 0, 'A', 'Sesuai UU No. 3 Tahun 2002 tentang Pertahanan Negara, wujud bela negara bagi masyarakat sipil/profesional di masa damai adalah pengabdian sesuai profesi yang berdampak strategis bagi kedaulatan dan kemajuan Indonesia.', 'sedang', 'FR TWK 2025/2026 - Bela Negara Sesuai Profesi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-integritas' LIMIT 1),
  'TWK-024', 'Seorang pejabat pembuat komitmen (PPK) pengadaan barang ditekan oleh atasannya untuk memenangkan perusahaan milik kerabat atasan, padahal harga penawarannya lebih mahal dan mutunya kalah dibanding peserta tender lain. Sikap yang paling mencerminkan integritas ASN adalah...', NULL, 'Memenangkan perusahaan kerabat atasan demi menjaga stabilitas karier dan keharmonisan kerja', 'Menolak secara tegas intervensi tersebut dan tetap memutus pemenang tender secara objektif, transparan, dan sesuai aturan', 'Meloloskan perusahaan kerabat atasan dengan catatan informal agar memperbaiki kualitas di kemudian hari', 'Meminta staf bawahan yang menandatangani berita acara pemenang agar dirinya tidak terkena risiko hukum', 'Membatalkan proyek secara sepihak tanpa dasar hukum untuk menghindari konflik dengan atasan', 0, 5, 0, 0, 0, 'B', 'Integritas menuntut keberanian moral menegakkan kebenaran dan aturan hukum meski menghadapi tekanan atasan. Menolak intervensi konflik kepentingan (nepotisme) serta menjaga transparansi pengadaan adalah standar mutlak ASN.', 'sulit', 'FR TWK 2025/2026 - Dilema Etika Integritas ASN', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-pilar-negara' LIMIT 1),
  'TWK-025', 'Suatu pemerintah daerah menerbitkan Peraturan Daerah (Perda) yang membatasi hak berusaha warga pendatang dari provinsi lain demi melindungi pelaku usaha lokal. Ditinjau dari sistem hukum nasional dan Pilar NKRI, kedudukan Perda tersebut adalah...', NULL, 'Sah secara mutlak karena daerah memiliki otonomi penuh membuat aturan ekonomi', 'Dapat diberlakukan selama disetujui mayoritas tokoh masyarakat setempat', 'Bertentangan dengan UUD 1945 dan prinsip NKRI sehingga dapat diuji dan dibatalkan melalui judicial review di Mahkamah Agung', 'Harus dibiarkan berlaku dahulu hingga dievaluasi oleh mekanisme pasar bebas', 'Hanya dapat dibatalkan melalui referendum warga daerah tersebut', 0, 0, 5, 0, 0, 'C', 'Berdasarkan hierarki peraturan perundang-undangan (UU No. 12/2011) dan prinsip NKRI, Perda tidak boleh diskriminatif atau bertentangan dengan UUD 1945 maupun UU di atasnya. Pengujian Perda terhadap UU menjadi kewenangan Mahkamah Agung (judicial review).', 'sulit', 'FR TWK 2025/2026 - Hierarki Hukum & Prinsip NKRI', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-pilar-negara' LIMIT 1),
  'TWK-026', 'Pelaksanaan otonomi daerah berdasarkan Pasal 18, 18A, dan 18B UUD 1945 memberikan kewenangan luas kepada daerah, namun tetap memiliki batasan urusan pemerintahan absolut di tangan pusat. Tujuan utama pemberian rambu-rambu tersebut adalah agar...', NULL, 'Pemerintah pusat dapat menyerahkan urusan pertahanan dan moneter kepada provinsi', 'Daerah dapat bertindak sepenuhnya terpisah dari kebijakan nasional', 'Terwujud pemerataan kesejahteraan sekaligus mencegah kesenjangan ekstrem dan potensi separatisme dalam bingkai NKRI', 'Pendapatan Asli Daerah (PAD) seluruhnya ditarik kembali ke kas pusat', 'Kepala daerah tidak lagi memerlukan koordinasi dengan kementerian terkait', 0, 0, 5, 0, 0, 'C', 'Desentralisasi di Indonesia berjalan dalam koridor Negara Kesatuan (NKRI). Urusan absolut (politik luar negeri, pertahanan, keamanan, yustisi, moneter/fiskal nasional, dan agama) tetap di pusat guna menjaga keutuhan bangsa dan mencegah disintegrasi.', 'sedang', 'FR TWK 2025/2026 - Otonomi Daerah Pasal 18 UUD 1945', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-pilar-negara' LIMIT 1),
  'TWK-027', 'Dalam sistem pemerintahan presidensial menurut UUD 1945, Presiden memiliki kewenangan istimewa untuk mengangkat dan memberhentikan menteri-menteri negara tanpa dapat diintervensi langsung oleh DPR. Kewenangan istimewa tersebut dikenal sebagai...', NULL, 'Hak angket', 'Hak interpelasi', 'Hak prerogatif', 'Hak imunitas', 'Hak inisiatif', 0, 0, 5, 0, 0, 'C', 'Hak prerogatif Presiden (Pasal 17 ayat 2 UUD 1945) adalah kewenangan istimewa Presiden sebagai kepala pemerintahan untuk mengangkat dan memberhentikan menteri. Sementara hak angket, interpelasi, dan imunitas adalah hak DPR.', 'mudah', 'FR TWK 2025/2026 - Hak Prerogatif Presiden UUD 1945', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-pilar-negara' LIMIT 1),
  'TWK-028', 'Berdasarkan Undang-Undang Nomor 59 Tahun 2024 tentang Rencana Pembangunan Jangka Panjang Nasional (RPJPN) 2025–2045, rumusan **Visi Indonesia Emas 2045** menetapkan Indonesia sebagai Negara Kesatuan Republik Indonesia yang...', NULL, 'Tertutup dari perdagangan global dengan sistem ekonomi terpusat', 'Bersatu, berdaulat, maju, dan berkelanjutan', 'Berbentuk negara federal maritim dengan otonomi penuh di tiap pulau', 'Berfokus tunggal pada sektor industri berat dan meninggalkan sektor pangan', 'Menjadi pusat aliansi pakta militer di kawasan Asia Pasifik', 0, 5, 0, 0, 0, 'B', 'UU No. 59 Tahun 2024 tentang RPJPN 2025–2045 secara resmi merumuskan Visi Indonesia Emas 2045 sebagai \"Negara Kesatuan Republik Indonesia yang Bersatu, Berdaulat, Maju, dan Berkelanjutan\", dijabarkan dalam 8 misi, 17 arah pembangunan, dan 45 indikator utama.', 'sedang', 'UU No. 59 Tahun 2024 tentang RPJPN 2025–2045', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-bahasa-negara' LIMIT 1),
  'TWK-029', 'Cermati kalimat berikut: *\"Berdasarkan hasil survei menunjukkan bahwa tingkat literasi digital masyarakat meningkat signifikan pada tahun ini.\"* Perbaikan paling tepat agar kalimat tersebut menjadi **kalimat efektif** adalah...', NULL, 'Menghilangkan kata \"Berdasarkan\" di awal kalimat', 'Menghilangkan kata \"bahwa\" sebelum kata \"tingkat\"', 'Mengubah kata \"survei\" menjadi \"survey\"', 'Menambahkan tanda koma setelah kata \"menunjukkan\"', 'Mengganti kata \"meningkat\" menjadi \"ditingkatkan\"', 5, 0, 0, 0, 0, 'A', 'Kata depan \"Berdasarkan\" di awal menyebabkan unsur \"hasil survei\" berubah fungsi menjadi Keterangan sehingga kalimat kehilangan Subjek. Menghapus \"Berdasarkan\" menjadikan \"Hasil survei\" (S) + \"menunjukkan\" (P) + \"bahwa...\" (O) — efektif dan lengkap.', 'sedang', 'FR TWK 2025/2026 - Kalimat Efektif EYD V', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TWK' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'twk-bahasa-negara' LIMIT 1),
  'TWK-030', 'Manakah penulisan kalimat di bawah ini yang **sepenuhnya benar** sesuai kaidah Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?', NULL, 'Pada tahun 1990an, Gubernur baru itu menyerahkan kwitansi pembayaran.', 'Pada tahun 1990-an, gubernur baru itu menyerahkan kuitansi pembayaran.', 'Pada tahun 1990-an, Gubernur baru itu menyerahkan kwitansi pembayaran.', 'Pada tahun 1990an, gubernur baru itu menyerahkan kuitansi pembayaran.', 'Pada tahun 1990-an, Gubernur Baru itu menyerahkan kuitansi pembayaran.', 0, 5, 0, 0, 0, 'B', 'Menurut EYD V: (1) Tanda hubung (-) wajib dipakai merangkai angka dengan akhiran `-an` → `1990-an`; (2) Nama jabatan yang tidak diikuti nama orang/instansi/daerah ditulis huruf kecil → `gubernur baru itu`; (3) Bentuk baku KBBI adalah `kuitansi` (bukan kwitansi).', 'sedang', 'FR TWK 2025/2026 - EYD Edisi V & Tanda Baca', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-verbal-silogisme' LIMIT 1),
  'TIU-024', 'Semua pegawai yang disiplin selalu datang tepat waktu dan mengenakan atribut lengkap. Sebagian staf administrasi tidak mengenakan atribut lengkap. Kesimpulan yang paling sah adalah...', NULL, 'Semua staf administrasi adalah pegawai yang disiplin', 'Sebagian staf administrasi bukan pegawai yang disiplin', 'Sebagian pegawai yang disiplin tidak mengenakan atribut lengkap', 'Semua staf administrasi datang tepat waktu', 'Tidak ada staf administrasi yang datang tepat waktu', 0, 5, 0, 0, 0, 'B', 'Premis 1: Disiplin → (Tepat Waktu ∧ Atribut Lengkap). Kontraposisinya: (¬Tepat Waktu ∨ ¬Atribut Lengkap) → ¬Disiplin. Karena sebagian staf administrasi ¬Atribut Lengkap, maka sebagian staf administrasi pasti bukan pegawai yang disiplin.', 'sulit', 'FR TIU 2025/2026 - Silogisme Kontraposisi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-verbal-analitis' LIMIT 1),
  'TIU-025', 'Enam orang pelari (A, B, C, D, E, dan F) finis berurutan dengan ketentuan: (1) D finis di urutan pertama; (2) B finis tepat di belakang D; (3) C finis tepat di depan A; (4) E finis di belakang A dan di depan F. Pelari yang finis di urutan **keempat** adalah...', NULL, 'B', 'C', 'A', 'E', 'F', 0, 0, 5, 0, 0, 'C', 'Susun urutan pasti dari ke-1 hingga ke-6: (1) D, (2) B (tepat di belakang D). Tersisa posisi 3, 4, 5, 6 untuk C, A, E, F dengan syarat C tepat di depan A (C-A) serta A > E > F. Maka urutan lengkap: 1. D, 2. B, 3. C, 4. A, 5. E, 6. F. Urutan ke-4 adalah A.', 'sedang', 'FR TIU 2025/2026 - Penalaran Analitis Urutan', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-perbandingan' LIMIT 1),
  'TIU-026', 'Jika X = 0,25% dari 800 dan Y = ∛125 + 2, maka hubungan antara X dan Y yang tepat adalah...', NULL, 'X > Y', 'X < Y', 'X = Y', 'X = 2Y', 'Hubungan X dan Y tidak dapat ditentukan', 0, 5, 0, 0, 0, 'B', 'Hitung X = (0,25/100) × 800 = 0,25 × 8 = 2. Hitung Y = ∛125 + 2 = 5 + 2 = 7. Karena 2 < 7, maka X < Y.', 'sedang', 'FR TIU 2025/2026 - Perbandingan Kuantitatif Persen & Akar', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-perbandingan' LIMIT 1),
  'TIU-027', 'Diketahui a = 5 dan b = −3. Jika P = (a + b)² dan Q = a² + b², maka hubungan antara P dan Q adalah...', NULL, 'P > Q', 'P < Q', 'P = Q', 'P = Q − 10', 'Hubungan P dan Q tidak dapat ditentukan', 0, 5, 0, 0, 0, 'B', 'P = (5 + (−3))² = 2² = 4. Sedangkan Q = 5² + (−3)² = 25 + 9 = 34. Karena 4 < 34, maka P < Q.', 'sedang', 'FR TIU 2025/2026 - Perbandingan Kuantitatif Aljabar', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-deret' LIMIT 1),
  'TIU-028', 'Tentukan pecahan selanjutnya dari deret berikut: 2/3, 4/6, 6/11, 8/18, ...', NULL, '10/24', '10/25', '10/27', '12/27', '10/29', 0, 0, 5, 0, 0, 'C', 'Pisahkan pola pembilang dan penyebut. Pembilang: 2, 4, 6, 8 (+2 konstan) → berikutnya 10. Penyebut: 3, 6, 11, 18 (selisih +3, +5, +7, bilangan ganjil naik) → selisih berikutnya +9 → 18 + 9 = 27. Jadi hasilnya 10/27.', 'sulit', 'FR TIU 2025/2026 - Deret Pecahan', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-deret' LIMIT 1),
  'TIU-029', 'Bilangan selanjutnya yang tepat pada barisan 2, 6, 12, 20, 30, 42, ... adalah...', NULL, '50', '52', '54', '56', '60', 0, 0, 0, 5, 0, 'D', 'Selisih antar suku: +4, +6, +8, +10, +12 (bertambah +2). Maka selisih berikutnya +14, sehingga 42 + 14 = 56 (atau rumus n(n+1) untuk n=7 → 7×8 = 56).', 'mudah', 'FR TIU 2025/2026 - Deret Bilangan Persegi Panjang', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-berhitung' LIMIT 1),
  'TIU-030', 'Berapakah hasil dari 0,125 + (3/4) − 35% = ...', NULL, '0,475', '0,525', '0,575', '0,625', '0,675', 0, 5, 0, 0, 0, 'B', 'Samakan ke desimal: 0,125 + 0,750 − 0,350 = 0,875 − 0,350 = 0,525.', 'mudah', 'FR TIU 2025/2026 - Hitung Cepat Pecahan & Desimal', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-cerita' LIMIT 1),
  'TIU-031', 'Renovasi gedung kantor direncanakan selesai dalam 30 hari oleh 16 orang pekerja. Setelah berjalan 10 hari, pekerjaan terhenti selama 4 hari karena kendala cuaca. Agar proyek tetap selesai tepat waktu, berapa **tambahan pekerja** yang dibutuhkan?', NULL, '4 orang', '5 orang', '6 orang', '8 orang', '20 orang', 5, 0, 0, 0, 0, 'A', 'Gunakan konsep sisa hari: Sisa normal = 30 − 10 = 20 hari (16 pekerja). Karena terhenti 4 hari, sisa efektif = 20 − 4 = 16 hari. Pekerja total yang dibutuhkan = (20/16) × 16 = 20 orang. Tambahan pekerja = 20 − 16 = 4 orang.', 'sulit', 'FR TIU 2025/2026 - Soal Cerita Proyek Terhenti', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-cerita' LIMIT 1),
  'TIU-032', 'Andi berangkat menuju kantor menggunakan sepeda pukul 07.00 dengan kecepatan rata-rata 15 km/jam. Boni menyusul melalui jalur yang sama pukul 07.30 dengan kecepatan 25 km/jam. Pada pukul berapakah Boni berhasil menyusul Andi?', NULL, '08.00', '08.10', '08.15', '08.20', '08.30', 0, 0, 5, 0, 0, 'C', 'Selisih waktu = 30 menit = 0,5 jam. Jarak yang sudah ditempuh Andi = 15 × 0,5 = 7,5 km. Waktu menyusul = Selisih jarak ÷ (v2 − v1) = 7,5 ÷ (25 − 15) = 0,75 jam = 45 menit. Jadi Boni menyusul pukul 07.30 + 45 menit = 08.15.', 'sedang', 'FR TIU 2025/2026 - Soal Cerita Kecepatan Menyusul', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-cerita' LIMIT 1),
  'TIU-033', 'Nilai rata-rata ujian 25 orang peserta pelatihan adalah 70. Setelah 1 orang peserta ujian susulan bergabung, rata-rata keseluruhan menjadi 71. Berapakah nilai peserta ujian susulan tersebut?', NULL, '86', '90', '94', '96', '98', 0, 0, 0, 5, 0, 'D', 'Jumlah nilai awal (25 orang) = 25 × 70 = 1.750. Jumlah nilai baru (26 orang) = 26 × 71 = 1.846. Maka nilai peserta susulan = 1.846 − 1.750 = 96.', 'sedang', 'FR TIU 2025/2026 - Statistika Rata-Rata Gabungan', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-numerik-cerita' LIMIT 1),
  'TIU-034', 'Sebuah kotak berisi 4 bola merah dan 6 bola putih. Jika diambil 2 bola sekaligus secara acak, berapakah peluang terambilnya **kedua bola berwarna merah**?', NULL, '1/15', '2/15', '3/15', '4/15', '2/5', 0, 5, 0, 0, 0, 'B', 'Total bola = 10. Ruang sampel n(S) = C(10, 2) = (10 × 9) / 2 = 45. Kejadian 2 merah n(A) = C(4, 2) = (4 × 3) / 2 = 6. Peluang P(A) = 6/45 = 2/15.', 'sulit', 'FR TIU 2025/2026 - Peluang Kombinasi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TIU' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tiu-figural' LIMIT 1),
  'TIU-035', 'Amati pola pertambahan jumlah titik pada serial gambar berikut. Jumlah titik yang tepat untuk mengisi kotak bertanda tanya (?) adalah...', '<svg viewBox=\"0 0 420 96\" class=\"img-fluid rounded border bg-white p-2\" style=\"max-height:110px\" xmlns=\"http://www.w3.org/2000/svg\"><rect x=\"10\" y=\"10\" width=\"76\" height=\"76\" rx=\"8\" fill=\"#f8f9fa\" stroke=\"#dee2e6\" stroke-width=\"2\"/><circle cx=\"48\" cy=\"48\" r=\"7\" fill=\"#0d6efd\"/><rect x=\"114\" y=\"10\" width=\"76\" height=\"76\" rx=\"8\" fill=\"#f8f9fa\" stroke=\"#dee2e6\" stroke-width=\"2\"/><circle cx=\"138\" cy=\"48\" r=\"7\" fill=\"#0d6efd\"/><circle cx=\"166\" cy=\"48\" r=\"7\" fill=\"#0d6efd\"/><rect x=\"218\" y=\"10\" width=\"76\" height=\"76\" rx=\"8\" fill=\"#f8f9fa\" stroke=\"#dee2e6\" stroke-width=\"2\"/><circle cx=\"242\" cy=\"34\" r=\"6.5\" fill=\"#0d6efd\"/><circle cx=\"270\" cy=\"34\" r=\"6.5\" fill=\"#0d6efd\"/><circle cx=\"242\" cy=\"62\" r=\"6.5\" fill=\"#0d6efd\"/><circle cx=\"270\" cy=\"62\" r=\"6.5\" fill=\"#0d6efd\"/><rect x=\"322\" y=\"10\" width=\"76\" height=\"76\" rx=\"8\" fill=\"#eef4ff\" stroke=\"#6c757d\" stroke-width=\"2\" stroke-dasharray=\"5,4\"/><text x=\"360\" y=\"57\" text-anchor=\"middle\" font-size=\"28\" font-weight=\"bold\" fill=\"#0d6efd\">?</text></svg>', '5 titik biru', '6 titik biru', '8 titik biru', '9 titik biru', '10 titik biru', 0, 0, 5, 0, 0, 'C', 'Jumlah titik berlipat ganda (×2) pada setiap kotak: Kotak 1 = 1 titik, Kotak 2 = 2 titik, Kotak 3 = 4 titik, maka Kotak 4 = 4 × 2 = 8 titik biru.', 'mudah', 'FR TIU 2025/2026 - Figural Serial Penambahan Elemen', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-pelayanan-publik' LIMIT 1),
  'TKP-019', 'Anda bertugas di loket pelayanan terpadu. Seorang warga datang marah-marah karena sistem antrean daring sedang mengalami gangguan dan berkasnya gagal terunggah berulang kali. Sikap Anda yang paling tepat adalah...', NULL, 'Mendengarkan keluhannya dengan empati, meminta maaf atas ketidaknyamanan, membantu memproses berkas secara manual sesuai prosedur darurat, serta melaporkan kendala ke tim TI', 'Meminta warga tenang dan menyarankannya pulang dulu lalu mencoba mengunggah ulang keesokan harinya', 'Memproses berkas secara manual sambil menunjukkan raut wajah kesal karena menyalahi alur utama', 'Menyalahkan koneksi internet pada ponsel warga tersebut agar ia mengurus sendiri', 'Meminta petugas keamanan mengeluarkan warga tersebut karena mengganggu ketertiban antrean', 5, 4, 3, 2, 1, 'A', 'Pelayanan publik responsif mengutamakan empati, solusi cepat dan tuntas saat terjadi gangguan teknis, serta tindak lanjut perbaikan sistem kepada tim terkait (Opsi A = 5 poin).', 'sedang', 'FR TKP 2025/2026 - Pelayanan Publik & Gangguan Sistem', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-tik' LIMIT 1),
  'TKP-020', 'Instansi Anda mulai menerapkan sistem otomatisasi berbasis kecerdasan buatan (AI) untuk klasifikasi surat masuk agar layanan lebih cepat. Sebagian rekan senior merasa cemas dan berniat mengabaikannya. Sikap Anda adalah...', NULL, 'Mempelajari sistem AI tersebut secara cepat, lalu berinisiatif mendampingi dan membagikan panduan praktis kepada rekan senior agar seluruh tim beradaptasi bersama', 'Mempelajari sistem AI dengan baik untuk pekerjaan pribadi dan membantu rekan senior jika mereka bertanya', 'Menggunakan sistem AI sekadar menggugurkan kewajiban perintah pimpinan tanpa peduli kesulitan rekan lain', 'Ikut merasa terbebani karena lebih nyaman dengan cara pengarsipan manual sebelumnya', 'Menolak penerapan AI dan mengajak rekan lain tetap memakai metode manual lama', 5, 4, 3, 2, 1, 'A', 'ASN modern di era AI dituntut cepat beradaptasi, antusias terhadap efisiensi digital, serta proaktif membantu kolega dalam transisi teknologi (Opsi A = 5 poin).', 'sedang', 'FR TKP 2025/2026 - TIK & Integrasi AI dalam Birokrasi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-tik' LIMIT 1),
  'TKP-021', 'Di Dinas Kominfo tempat Anda bertugas, setiap bidang menyusun laporan dengan format data berbeda dan enggan berbagi data sehingga pimpinan kesulitan mengambil kebijakan cepat. Sikap Anda sesuai semangat Satu Data Indonesia adalah...', NULL, 'Menunggu beberapa tahun sampai ada konsultan eksternal yang membenahi sistem data dinas', 'Menginisiasi koordinasi lintas bidang untuk menyepakati standar format, metadata, dan kode referensi data terpadu yang mudah diakses bersama', 'Membuat laporan versi perkiraan sendiri tanpa meminta data dari bidang lain agar cepat selesai', 'Membiarkan saja karena ego sektoral sudah menjadi budaya lama di kantor', 'Ikut menutup akses data bidang saya agar seimbang dengan bidang lainnya', 3, 5, 4, 2, 1, 'B', 'Prinsip Satu Data Indonesia menuntut standarisasi, interoperabilitas, dan keterbukaan lintas unit demi kebijakan berbasis data (Opsi B = 5 poin).', 'sulit', 'FR TKP 2025/2026 - Satu Data Indonesia & Ego Sektoral', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-jejaring-kerja' LIMIT 1),
  'TKP-022', 'Dalam proyek strategis lintas divisi, tim dari divisi lain mengalami hambatan besar karena kekurangan data pendukung menjelang tenggat akhir. Sikap Anda adalah...', NULL, 'Proaktif menawarkan bantuan dengan membagikan data relevan dari divisi Anda serta berdiskusi bersama mencari solusi tercepat', 'Memberikan data hanya setelah mereka mengirimkan surat permintaan resmi berjenjang', 'Fokus menyelesaikan tugas divisi sendiri terlebih dahulu baru membantu jika masih ada waktu tersisa', 'Mengabaikan kendala mereka karena itu bukan bagian tanggung jawab divisi saya', 'Melaporkan ke pimpinan bahwa divisi lain tidak kompeten sehingga menghambat jadwal proyek', 5, 4, 3, 2, 1, 'A', 'Jejaring kerja dan kolaborasi menilai kesigapan bersinergi lintas divisi demi keberhasilan target bersama instansi (Opsi A = 5 poin).', 'sedang', 'FR TKP 2025/2026 - Jejaring Kerja Lintas Divisi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-sosial-budaya' LIMIT 1),
  'TKP-023', 'Anda ditugaskan menyosialisasikan program pembangunan desa di wilayah yang sangat menjunjung tinggi forum musyawarah adat sebelum warga menerima program baru. Langkah terbaik Anda adalah...', NULL, 'Menghormati kearifan lokal dengan bersilaturahmi kepada tokoh adat, menjelaskan manfaat program secara santun, dan melibatkan mereka dalam forum sosialisasi', 'Tetap menjalankan sosialisasi langsung ke warga sesuai jadwal kantor tanpa melibatkan tokoh adat', 'Menyerahkan seluruh anggaran dan pelaksanaan program kepada tokoh adat tanpa pendampingan', 'Menunda program tanpa kepastian karena merasa pendekatan budaya terlalu rumit', 'Meminta mutasi ke wilayah perkotaan karena tidak cocok dengan adat setempat', 5, 4, 3, 2, 1, 'A', 'Kepekaan sosial budaya memadukan penghormatan terhadap kearifan lokal dan tokoh masyarakat dengan tetap menjaga akuntabilitas program pemerintah (Opsi A = 5 poin).', 'sedang', 'FR TKP 2025/2026 - Sosial Budaya & Kearifan Lokal', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-profesionalisme' LIMIT 1),
  'TKP-024', 'Menjelang jam pulang kantor, Anda menemukan kesalahan hitung kecil pada laporan keuangan yang wajib diserahkan esok pagi, sementara Anda sudah berjanji menjemput keluarga. Sikap paling profesional Anda adalah...', NULL, 'Menuntaskan perbaikan laporan keuangan secara teliti terlebih dahulu, lalu segera menghubungi keluarga menjelaskan kondisinya dengan baik', 'Memperbaiki bagian paling penting saja dan membawa sisa pekerjaan ke rumah', 'Meminta rekan lain memperbaiki kesalahan saya agar bisa pulang tepat waktu', 'Menyerahkan laporan apa adanya karena menganggap kesalahan kecil tidak akan disadari', 'Langsung pulang dan membiarkan laporan tanpa koreksi', 5, 4, 3, 2, 1, 'A', 'Profesionalisme mengutamakan akurasi, tanggung jawab penuh atas hasil kerja, dan komunikasi yang bijak dengan pihak keluarga (Opsi A = 5 poin).', 'sedang', 'FR TKP 2025/2026 - Profesionalisme & Ketelitian Laporan', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-anti-radikalisme' LIMIT 1),
  'TKP-025', 'Seorang rekan kerja kerap membagikan video provokatif di grup percakapan kantor yang mengajak mengganti ideologi Pancasila dan memusuhi kelompok warga tertentu. Sikap Anda adalah...', NULL, 'Menegur secara tegas namun santun secara pribadi agar menghentikan aksinya, serta melaporkannya kepada pimpinan/pejabat berwenang jika tetap berlanjut demi menjaga keutuhan NKRI', 'Mengingatkan secara umum di grup bahwa konten tersebut tidak layak dibagikan di lingkungan ASN', 'Mengabaikan pesan dan keluar dari grup agar tidak ikut terlibat masalah', 'Membiarkan saja atas nama kebebasan berpendapat pribadi', 'Ikut meneruskan video tersebut ke grup lain agar menjadi bahan diskusi', 5, 4, 3, 2, 1, 'A', 'Sikap Anti Radikalisme tertinggi menuntut ketegasan menolak paham anti-Pancasila, langkah preventif yang santun, serta keberanian melapor melalui jalur formal instansi jika tidak diindahkan (Opsi A = 5 poin).', 'sulit', 'FR TKP 2025/2026 - Anti Radikalisme & Media Sosial', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'TKP' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'tkp-pelayanan-publik' LIMIT 1),
  'TKP-026', 'Seorang warga penyandang disabilitas tuli datang seorang diri ke loket Anda untuk mengurus administrasi kependudukan dan tampak ragu untuk berkomunikasi. Tindakan Anda yang paling tepat adalah...', NULL, 'Menyambut dengan senyum ramah, menyediakan alat bantu komunikasi tertulis/visual yang jelas, dan mendampingi prosesnya dengan sabar hingga selesai', 'Menuliskan daftar persyaratan singkat di kertas lalu memintanya membaca sendiri di ruang tunggu', 'Meminta warga tersebut pulang dulu untuk mengajak anggota keluarga yang bisa berbicara', 'Berbicara dengan suara sangat keras agar ia memahami maksud saya', 'Mengalihkan antreannya ke akhir jam pelayanan agar tidak menghambat warga lain', 5, 4, 2, 3, 1, 'A', 'Pelayanan publik yang inklusif dan ramah disabilitas menyediakan alternatif komunikasi yang efektif, penuh kesabaran, dan tanpa diskriminasi (Opsi A = 5 poin).', 'mudah', 'FR TKP 2025/2026 - Pelayanan Inklusif Disabilitas', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_MANAJERIAL' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-manajerial' LIMIT 1),
  'MAN-006', 'Anda ditunjuk memimpin tim kerja dengan tenggat waktu sangat sempit, namun sebagian anggota tampak pasif dan kurang peduli terhadap target. Tindakan kepemimpinan terbaik Anda adalah...', NULL, 'Membagi tugas secara adil sesuai keahlian, memberikan arahan target yang jelas, serta aktif memotivasi dan memantau progres tim bersama', 'Melaporkan seluruh anggota yang pasif kepada pimpinan puncak agar segera diganti', 'Mengancam akan memberikan nilai kinerja buruk jika mereka tidak segera bekerja', 'Mengambil alih dan mengerjakan hampir seluruh bagian mereka sendirian agar cepat selesai', 'Membiarkan mereka pasif dan melaporkan proyek gagal karena kurang dukungan tim', 5, 4, 3, 2, 1, 'A', 'Pemimpin yang efektif mampu menggerakkan, membagi peran secara adil, dan memotivasi tim di bawah tekanan tenggat (Opsi A = 5 poin).', 'sedang', 'FR PPPK 2025/2026 - Manajerial Kepemimpinan Tim', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_MANAJERIAL' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-manajerial' LIMIT 1),
  'MAN-007', 'Anggaran operasional unit kerja Anda mengalami efisiensi sebesar 20% pada tahun berjalan. Sebagai koordinator perencanaan, dasar pengambilan keputusan terbaik dalam menyusun ulang prioritas program adalah...', NULL, 'Menganalisis data capaian dan dampak layanan publik, lalu memprioritaskan program berdampak paling besar bagi masyarakat serta mengefisienkan kegiatan seremonial', 'Memotong anggaran semua program secara merata sebesar 20% tanpa mengevaluasi urgensi masing-masing', 'Mempertahankan kegiatan rutin internal kantor dan memangkas program pelayanan lapangan', 'Menunda seluruh pelaksanaan program sampai ada tambahan anggaran perubahan', 'Meminta setiap staf memilih kegiatan favoritnya masing-masing', 5, 4, 2, 3, 1, 'A', 'Pengambilan keputusan manajerial berbasis data dan berorientasi hasil/pelayanan publik menempatkan program berdampak tinggi bagi masyarakat sebagai prioritas utama (Opsi A = 5 poin).', 'sulit', 'FR PPPK 2025/2026 - Manajerial Pengambilan Keputusan Berbasis Data', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_SOSKUL' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-soskul' LIMIT 1),
  'SOS-005', 'Dalam rapat proyek lintas unit yang diikuti pegawai dari berbagai daerah, terjadi perdebatan panas hanya karena kesalahpahaman intonasi bicara yang dianggap terlalu keras oleh peserta lain. Sikap Anda adalah...', NULL, 'Mendinginkan suasana, menjadi penengah yang objektif dengan menjelaskan perbedaan gaya komunikasi antarbudaya, dan mengembalikan fokus pada tujuan rapat', 'Melaporkan kedua pihak kepada moderator agar segera ditegur', 'Diam saja dan menarik diri dari diskusi sampai suasana tenang sendiri', 'Membela rekan yang berasal dari daerah yang sama dengan saya', 'Ikut memanas-manasi perdebatan agar salah satu pihak mengalah', 5, 4, 3, 2, 1, 'A', 'Fungsi ASN sebagai perekat bangsa diwujudkan melalui kemampuan meredam konflik lintas budaya secara empatik dan objektif (Opsi A = 5 poin).', 'sedang', 'FR PPPK 2025/2026 - Sosial Kultural Mediasi Konflik', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_SOSKUL' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-soskul' LIMIT 1),
  'SOS-006', 'Anda bertugas mensosialisasikan kebijakan layanan kesehatan baru kepada warga pedesaan yang sebagian besar berusia lanjut dan kurang akrab dengan istilah teknis medis. Pendekatan sosial kultural terbaik Anda adalah...', NULL, 'Menyampaikan materi dengan bahasa sederhana, contoh keseharian, alat peraga visual, serta melibatkan kader posyandu setempat', 'Membacakan langsung teks peraturan resmi sambil sesekali menjawab pertanyaan', 'Membagikan brosur berisi istilah teknis lengkap agar warga mempelajarinya di rumah', 'Hanya mengundang warga yang berpendidikan tinggi agar diskusi berjalan cepat', 'Mempersingkat acara karena merasa warga sulit memahami materi teknis', 5, 4, 3, 2, 1, 'A', 'Komunikasi inklusif menyesuaikan gaya penyampaian dengan kondisi sosial dan tingkat pemahaman masyarakat tanpa mengurangi substansi layanan (Opsi A = 5 poin).', 'mudah', 'FR PPPK 2025/2026 - Sosial Kultural Komunikasi Inklusif', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_WAWANCARA' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-wawancara' LIMIT 1),
  'WAW-005', 'Anda mengetahui rekan kerja terdekat Anda melakukan manipulasi kecil pada laporan absensi dan perjalanan dinas demi keuntungan pribadi, sementara atasan belum mengetahuinya. Apa yang akan Anda lakukan?', NULL, 'Menegur rekan secara baik-baik dan pribadi agar segera memperbaiki laporan sesuai fakta, serta melaporkannya sesuai prosedur jika ia tetap mengulangi', 'Langsung melaporkannya ke atasan tanpa memberikan kesempatan klarifikasi kepada rekan', 'Membiarkannya saja karena tidak ingin merusak hubungan pertemanan di kantor', 'Ikut memanfaatkan celah yang sama karena merasa pengawasan sedang longgar', NULL, 4, 3, 2, 1, 0, 'A', 'Integritas tinggi memadukan ketegasan menolak kecurangan dengan etika komunikasi persuasif sebelum eskalasi pelaporan formal (Opsi A = 4 poin).', 'sedang', 'FR PPPK 2025/2026 - Wawancara Integritas & Kejujuran', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'PPPK_WAWANCARA' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'pppk-wawancara' LIMIT 1),
  'WAW-006', 'Bagaimana sikap Anda apabila kinerja tim Anda mendapatkan kritik keras dari pimpinan maupun masyarakat karena dinilai masih lambat dalam merespons permohonan layanan?', NULL, 'Menerima kritik dengan lapang dada, mengevaluasi titik hambatan secara objektif bersama tim, dan segera menerapkan langkah perbaikan terukur', 'Menerima kritik tersebut sambil menjelaskan kendala keterbatasan jumlah pegawai di unit kami', 'Mendengarkan kritik tersebut namun tetap bekerja seperti biasa karena sudah sesuai jam kerja', 'Merasa tidak terima karena menganggap masyarakat tidak memahami beban kerja kami', NULL, 4, 3, 2, 1, 0, 'A', 'Komitmen perbaikan berkelanjutan dan keterbukaan menerima masukan adalah ciri integritas serta moralitas ASN unggul (Opsi A = 4 poin).', 'mudah', 'FR PPPK 2025/2026 - Wawancara Keterbukaan Evaluasi', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'SKB_UMUM' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'skb-uu-asn-berakhlak' LIMIT 1),
  'SKB-007', 'Pemerintah menerbitkan Peraturan Presiden Nomor 82 Tahun 2023 yang melahirkan GovTech Indonesia (*INA Digital*). Peran strategis utama GovTech Indonesia dalam kerangka SPBE adalah...', NULL, 'Mengambil alih seluruh kewenangan penegakan hukum siber dari aparat kepolisian', 'Mewajibkan setiap instansi membuat aplikasi mandiri sebanyak-banyaknya agar bersaing', 'Mengintegrasikan dan mewujudkan keterpaduan layanan digital nasional lintas sektor agar birokrasi lincah, efisien, dan transparan', 'Membatasi akses masyarakat terhadap informasi pelayanan publik secara daring', 'Menghapus seluruh peran aparatur sipil negara dalam pelayanan langsung', 0, 0, 5, 0, 0, 'C', 'Perpres No. 82 Tahun 2023 menugaskan penyelenggaraan GovTech Indonesia (INA Digital) untuk mengintegrasikan aplikasi-aplikasi layanan prioritas lintas sektor ke dalam portal terpadu sehingga mengakhiri fragmentasi aplikasi pemerintah.', 'sedang', 'Perpres No. 82 Tahun 2023 - GovTech Indonesia (INA Digital)', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'SKB_UMUM' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'skb-uu-asn-berakhlak' LIMIT 1),
  'SKB-008', 'Esensi utama dari penerapan Sistem Pemerintahan Berbasis Elektronik (SPBE) berdasarkan Perpres Nomor 95 Tahun 2018 adalah...', NULL, 'Memindahkan dokumen fisik ke penyimpanan pribadi pegawai', 'Keterpaduan, efisiensi, dan interoperabilitas layanan digital antarinstansi pemerintah untuk menghilangkan sekat (silo) data', 'Menghapus kewajiban pelaporan akuntabilitas kinerja instansi', 'Membatasi interaksi masyarakat hanya melalui surat kertas konvensional', 'Menyerahkan seluruh data kependudukan negara kepada pihak komersial', 0, 5, 0, 0, 0, 'B', 'SPBE bertujuan mewujudkan tata kelola pemerintahan yang bersih, efektif, transparan, dan akuntabel melalui keterpaduan dan interoperabilitas data/layanan digital antarinstansi pusat dan daerah.', 'mudah', 'Perpres No. 95 Tahun 2018 tentang SPBE', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'SKB_UMUM' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'skb-uu-asn-berakhlak' LIMIT 1),
  'SKB-009', 'Visi besar *Grand Design* Reformasi Birokrasi Nasional di Indonesia diarahkan untuk mewujudkan...', NULL, 'Penambahan jumlah struktur birokrasi secara masif di setiap kementerian', 'Birokrasi Kelas Dunia (World Class Bureaucracy) yang bersih, akuntabel, kapabel, dan berorientasi pelayanan publik prima', 'Sentralisasi penuh seluruh kewenangan pelayanan kecamatan ke pemerintah pusat', 'Penghapusan seluruh indikator penilaian kinerja instansi pemerintah', 'Belanja modal teknologi tanpa evaluasi manfaat pelayanan', 0, 5, 0, 0, 0, 'B', 'Grand Design Reformasi Birokrasi Indonesia menargetkan terwujudnya Pemerintahan / Birokrasi Kelas Dunia (World Class Bureaucracy) dengan birokrasi bersih & akuntabel, kapabel, serta pelayanan publik yang prima.', 'mudah', 'Grand Design Reformasi Birokrasi Nasional', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);
INSERT IGNORE INTO `questions` (`category_id`, `topic_id`, `question_code`, `question_text`, `question_svg`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `score_a`, `score_b`, `score_c`, `score_d`, `score_e`, `correct_option`, `explanation`, `difficulty`, `source_reference`, `year_tag`, `created_at`, `updated_at`) VALUES (
  (SELECT `id` FROM `categories` WHERE `code` = 'SKB_UMUM' LIMIT 1),
  (SELECT `id` FROM `topics` WHERE `slug` = 'skb-uu-asn-berakhlak' LIMIT 1),
  'SKB-010', 'Berdasarkan Perpres Nomor 39 Tahun 2019 tentang Satu Data Indonesia, data yang dihasilkan produsen data pemerintah wajib memenuhi empat prinsip utama, yaitu...', NULL, 'Standar Data, Metadata, Interoperabilitas Data, serta Kode Referensi dan/atau Data Induk', 'Kerahasiaan Mutlak, Format Bebas, Pengarsipan Kertas, dan Akses Tertutup', 'Kecepatan Publikasi, Monopoli Data, Biaya Berlangganan, dan Lisensi Tertutup', 'Standar Lokal, Aplikasi Terpisah, Input Manual, dan Penyimpanan Luring', 'Enkripsi Pribadi, Data Tidak Terstruktur, Duplikasi Basis Data, dan Akses Terbatas', 5, 0, 0, 0, 0, 'A', 'Pasal 3 Perpres No. 39 Tahun 2019 menetapkan 4 prinsip Satu Data Indonesia: (1) Memenuhi Standar Data; (2) Memiliki Metadata; (3) Memenuhi kaidah Interoperabilitas Data; dan (4) Menggunakan Kode Referensi dan/atau Data Induk.', 'sedang', 'Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia', '2026', '2026-11-24 10:43:05', '2026-11-24 10:43:05'
);

-- 3. Tambah Paket Tryout Baru: Tryout FR SKD CPNS 2025/2026 Terbaru
INSERT IGNORE INTO `exam_packages` (`slug`, `title`, `subtitle`, `exam_group`, `mode`, `duration_minutes`, `passing_info`, `badge_color`, `is_featured`, `description`, `created_at`, `updated_at`) VALUES ('tryout-fr-skd-cpns-2025-2026', 'Tryout FR SKD CPNS 2025/2026 Terbaru (30 Soal HOTS)', 'Kompilasi Field Report TWK Penalaran, TIU HOTS & TKP AI/SPBE Terbaru', 'SKD', 'tryout', 35, 'Proporsional Passing Grade SKD 2025/2026 (TWK ≥ 43%, TIU ≥ 46%, TKP ≥ 74%)', 'success', 1, 'Paket terbaru berisi 30 soal Field Report 2025/2026: 10 TWK HOTS (RPJPN 2045, Otonomi Daerah, EYD V), 12 TIU (Silogisme Kontraposisi, Deret Pecahan, Proyek Terhenti, Kecepatan Menyusul, Peluang), dan 8 TKP (AI, Satu Data, Disabilitas, Anti Radikalisme).', '2026-11-24 10:43:05', '2026-11-24 10:43:05');

-- 4. Hubungkan Soal Baru ke Paket Simulasi CAT (Paket FR Baru & Paket Existing)
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 62
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 63
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 64
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 65
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 66
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 67
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 68
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 69
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 70
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 71
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TWK-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 72
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 73
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 74
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 75
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 76
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 77
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 78
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 79
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-031'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 80
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-032'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 81
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-033'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 82
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-034'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 83
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TIU-035'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 84
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-019'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 85
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-020'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 86
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 87
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 88
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 89
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 90
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 91
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'simulasi-cat-skd-cpns-lengkap' AND q.`question_code` = 'TKP-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 21
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 22
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 23
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 24
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 25
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 26
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 27
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 28
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 29
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 30
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-twk-hots' AND q.`question_code` = 'TWK-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 24
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 25
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 26
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 27
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 28
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 29
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 30
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 31
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-031'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 32
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-032'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 33
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-033'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 34
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-034'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 35
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tiu-lengkap' AND q.`question_code` = 'TIU-035'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 19
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-019'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 20
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-020'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 21
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 22
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 23
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 24
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 25
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 26
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-intensif-tkp-bobot-5' AND q.`question_code` = 'TKP-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 14
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'MAN-006'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 15
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'MAN-007'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 16
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'SOS-005'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 17
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'SOS-006'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 18
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'WAW-005'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 19
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-pppk-manajerial-soskul-wawancara' AND q.`question_code` = 'WAW-006'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 7
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-skb-uu-asn-berakhlak' AND q.`question_code` = 'SKB-007'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 8
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-skb-uu-asn-berakhlak' AND q.`question_code` = 'SKB-008'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 9
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-skb-uu-asn-berakhlak' AND q.`question_code` = 'SKB-009'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 10
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'latihan-skb-uu-asn-berakhlak' AND q.`question_code` = 'SKB-010'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 1
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 2
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 3
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 4
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 5
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 6
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 7
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 8
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 9
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 10
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TWK-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 11
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 12
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 13
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 14
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-027'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 15
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-028'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 16
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-029'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 17
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-030'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 18
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-031'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 19
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-032'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 20
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-033'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 21
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-034'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 22
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TIU-035'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 23
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-019'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 24
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-020'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 25
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-021'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 26
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-022'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 27
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-023'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 28
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-024'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 29
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-025'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
INSERT INTO `package_questions` (`package_id`, `question_id`, `sort_order`)
SELECT ep.`id`, q.`id`, 30
FROM `exam_packages` ep JOIN `questions` q ON ep.`slug` = 'tryout-fr-skd-cpns-2025-2026' AND q.`question_code` = 'TKP-026'
WHERE NOT EXISTS (SELECT 1 FROM `package_questions` pq WHERE pq.`package_id` = ep.`id` AND pq.`question_id` = q.`id`);
