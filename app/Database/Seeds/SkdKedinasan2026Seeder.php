<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdKedinasan2026Seeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Add Official Reference: KepmenPANRB No. 406 Tahun 2026 (idempotent)
        $refTitle = 'KepmenPANRB Nomor 406 Tahun 2026 tentang Nilai Ambang Batas SKD Sekolah Kedinasan TA 2026';
        $refTable = $this->db->table('references_catalog');
        if (! $refTable->where('title', $refTitle)->get()->getRowArray()) {
            $refTable->insert([
                'title'      => $refTitle,
                'ref_type'   => 'Regulasi Resmi',
                'issuer'     => 'Kementerian PANRB',
                'year'       => '2026',
                'summary'    => 'Menetapkan kisi-kisi, komposisi 110 soal (100 menit), sistem penilaian CAT BKN, serta Nilai Ambang Batas (Passing Grade) SKD Seleksi Penerimaan Mahasiswa/Praja/Taruna Sekolah Kedinasan Tahun Anggaran 2026 (PKN STAN, IPDN, Polstat STIS, STIN, STMKG, Poltekip/Poltekim, PTDI-STTD, dan Poltek SSN).',
                'key_points' => json_encode([
                    'Komposisi 110 Soal (100 Menit): TWK 30 soal, TIU 35 soal, TKP 45 soal',
                    'Passing Grade Reguler 2026: TWK ≥ 65, TIU ≥ 80, TKP ≥ 156 (wajib lulus ketiganya sekaligus)',
                    'Passing Grade Jalur Afirmasi: Nilai kumulatif ≥ 281 dengan TIU minimal 55',
                    'Skoring: TWK & TIU (Benar +5, Salah/Kosong 0); TKP (Skala 1–5, Kosong 0)',
                ], JSON_UNESCAPED_UNICODE),
                'url'        => 'https://www.menpan.go.id/',
                'created_at' => $now,
            ]);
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

        // Inline SVG for Kedinasan TIU Figural question (KED-TIU-012):
        // Arrow rotates 90 degrees clockwise each step (Up -> Right -> Down -> ? = Left)
        // Center dot alternates Filled (#0d6efd) -> Hollow -> Filled -> ? = Hollow
        $svgFigural = '<svg viewBox="0 0 420 96" class="img-fluid rounded border bg-white p-2" style="max-height:110px" xmlns="http://www.w3.org/2000/svg">'
            // Box 1: Arrow UP, Filled dot
            . '<rect x="10" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<line x1="48" y1="68" x2="48" y2="28" stroke="#212529" stroke-width="3.5" stroke-linecap="round"/>'
            . '<polygon points="48,19 40,32 56,32" fill="#212529"/>'
            . '<circle cx="48" cy="54" r="7" fill="#0d6efd"/>'
            // Box 2: Arrow RIGHT, Hollow dot
            . '<rect x="114" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<line x1="132" y1="48" x2="172" y2="48" stroke="#212529" stroke-width="3.5" stroke-linecap="round"/>'
            . '<polygon points="181,48 168,40 168,56" fill="#212529"/>'
            . '<circle cx="146" cy="48" r="7" fill="#ffffff" stroke="#0d6efd" stroke-width="2.5"/>'
            // Box 3: Arrow DOWN, Filled dot
            . '<rect x="218" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<line x1="256" y1="28" x2="256" y2="68" stroke="#212529" stroke-width="3.5" stroke-linecap="round"/>'
            . '<polygon points="256,77 248,64 264,64" fill="#212529"/>'
            . '<circle cx="256" cy="42" r="7" fill="#0d6efd"/>'
            // Box 4: Question Mark
            . '<rect x="322" y="10" width="76" height="76" rx="8" fill="#eef4ff" stroke="#6c757d" stroke-width="2" stroke-dasharray="5,4"/>'
            . '<text x="360" y="57" text-anchor="middle" font-size="28" font-weight="bold" fill="#0d6efd">?</text>'
            . '</svg>';

        // 3. 36 Verified SKD Sekolah Kedinasan 2026 Questions (12 TWK + 12 TIU + 12 TKP)
        $questions = [
            // ==================== TWK SKD KEDINASAN 2026 (12 soal) ====================
            [
                'cat' => 'TWK', 'topic' => 'twk-nasionalisme', 'code' => 'KED-TWK-001', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 (KepmenPANRB 406/2026) - TWK Nasionalisme',
                'q'   => 'Arus globalisasi membawa masuk beragam budaya populer asing yang sangat digemari generasi muda, sehingga perhatian terhadap warisan budaya daerah kian menurun. Sebagai calon kader aparatur negara dari sekolah kedinasan, sikap nasionalisme yang paling konstruktif menghadapi fenomena tersebut adalah...',
                'opt' => [
                    'A' => 'Menolak seluruh produk dan perkembangan teknologi dari luar negeri agar budaya asli tetap murni',
                    'B' => 'Mengadopsi seluruh tren budaya global secara utuh agar Indonesia dipandang sejajar dengan negara maju',
                    'C' => 'Menyaring budaya asing sesuai nilai Pancasila sembari mempromosikan budaya lokal secara kreatif di ruang digital',
                    'D' => 'Menyerahkan sepenuhnya pelestarian budaya lokal kepada pemerintah daerah dan seniman tradisional',
                    'E' => 'Mengutamakan budaya suku sendiri di atas budaya daerah lain agar identitas asli tidak luntur',
                ],
                'correct' => 'C',
                'exp'     => 'Nasionalisme modern bersifat terbuka namun selektif (bukan chauvinisme/isolasionisme). Menyaring pengaruh asing dengan filter Pancasila serta aktif mempromosikan budaya Nusantara di media digital mencerminkan jati diri bangsa sekaligus daya saing global.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-nasionalisme', 'code' => 'KED-TWK-002', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Sejarah Kebangsaan & Nasionalisme',
                'q'   => 'Kongres Pemuda II pada 28 Oktober 1928 menghasilkan ikrar Sumpah Pemuda yang menjadi tonggak persatuan bangsa. Makna strategis terpenting dari perubahan orientasi organisasi pergerakan sebelum dan sesudah 1928 adalah...',
                'opt' => [
                    'A' => 'Peralihan dari perjuangan yang bersifat kedaerahan dan primordial menuju perjuangan kebangsaan yang bersatu',
                    'B' => 'Penghapusan seluruh organisasi keagamaan agar digantikan oleh satu partai politik tunggal',
                    'C' => 'Dimulainya perlawanan bersenjata serentak di seluruh wilayah Hindia Belanda pada tahun 1928',
                    'D' => 'Penyeragaman seluruh bahasa daerah menjadi satu bahasa sehingga bahasa daerah tidak lagi digunakan',
                    'E' => 'Penghentian jalur diplomasi dan pendidikan modern karena dianggap tidak efektif melawan kolonialisme',
                ],
                'correct' => 'A',
                'exp'     => 'Sumpah Pemuda menyatukan semangat organisasi kepemudaan yang semula bersifat kedaerahan (Jong Java, Jong Sumatranen Bond, Jong Celebes, dll.) menjadi satu kesadaran kolektif nasional: satu tanah air, satu bangsa, dan menjunjung bahasa persatuan Bahasa Indonesia.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-integritas', 'code' => 'KED-TWK-003', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TWK Integritas (PKN STAN / Keuangan Negara)',
                'q'   => 'Seorang calon auditor lulusan sekolah kedinasan menemukan selisih pencatatan anggaran belanja perjalanan dinas fiktif pada instansi yang sedang diaudit. Pihak pengelola anggaran menawarkan "uang terima kasih" agar temuan tersebut cukup diselesaikan secara kekeluargaan tanpa ditulis dalam laporan hasil pemeriksaan. Tindakan yang paling mencerminkan integritas adalah...',
                'opt' => [
                    'A' => 'Menerima uang tersebut sebagian lalu tetap mencatat temuan kecil agar terlihat objektif',
                    'B' => 'Menolak pemberian tersebut, mencatat temuan secara objektif sesuai bukti, dan melaporkannya melalui mekanisme resmi',
                    'C' => 'Menolak uang tersebut namun menghapus temuan dari laporan karena pengelola berjanji akan mengembalikan dana',
                    'D' => 'Menunda pelaporan temuan sampai ada instruksi lisan dari pejabat daerah setempat',
                    'E' => 'Mengundurkan diri dari tim audit tanpa menyerahkan kertas kerja pemeriksaan agar terhindar dari konflik',
                ],
                'correct' => 'B',
                'exp'     => 'Integritas menuntut keselarasan antara pikiran, perkataan, dan perbuatan yang jujur, berani, serta taat aturan. Menolak gratifikasi/suap sekaligus tetap melaporkan temuan berbasis bukti adalah standar mutlak integritas aparatur negara.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-integritas', 'code' => 'KED-TWK-004', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TWK Integritas & Antikorupsi',
                'q'   => 'Menurut UU Nomor 31 Tahun 1999 jo. UU Nomor 20 Tahun 2001 tentang Pemberantasan Tindak Pidana Korupsi, pegawai negeri atau penyelenggara negara yang menerima gratifikasi yang berhubungan dengan jabatannya wajib melaporkannya kepada KPK paling lambat...',
                'opt' => [
                    'A' => '7 hari kerja sejak tanggal gratifikasi diterima',
                    'B' => '14 hari kerja sejak tanggal gratifikasi diterima',
                    'C' => '30 hari kerja sejak tanggal gratifikasi diterima',
                    'D' => '60 hari kalender sejak tanggal gratifikasi diterima',
                    'E' => '90 hari kerja sebelum akhir tahun anggaran berjalan',
                ],
                'correct' => 'C',
                'exp'     => 'Berdasarkan Pasal 12C ayat (2) UU No. 20 Tahun 2001, laporan penerimaan gratifikasi wajib disampaikan kepada KPK paling lambat 30 (tiga puluh) hari kerja terhitung sejak tanggal gratifikasi tersebut diterima agar ketentuan pidana suap Pasal 12B tidak berlaku.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bela-negara', 'code' => 'KED-TWK-005', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TWK Bela Negara (UU PSDN)',
                'q'   => 'Berdasarkan UU Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara, unsur pertahanan negara yang disiapkan untuk dikerahkan melalui mobilisasi guna memperbesar dan memperkuat kekuatan TNI disebut...',
                'opt' => [
                    'A' => 'Komponen Utama',
                    'B' => 'Komponen Cadangan',
                    'C' => 'Komponen Pendukung',
                    'D' => 'Satuan Keamanan Khusus',
                    'E' => 'Komponen Nonmiliter Strategis',
                ],
                'correct' => 'B',
                'exp'     => 'UU No. 23 Tahun 2019 membagi pertahanan negara menjadi 3 komponen: Komponen Utama (TNI), Komponen Cadangan (sumber daya nasional yang disiapkan untuk dikerahkan melalui mobilisasi guna memperkuat Komponen Utama), dan Komponen Pendukung.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bela-negara', 'code' => 'KED-TWK-006', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Bela Negara Nonmiliter & Ketahanan Siber',
                'q'   => 'Menjelang agenda strategis nasional, beredar luas disinformasi terstruktur di media sosial yang memprovokasi perpecahan antargolongan dan melemahkan kepercayaan publik terhadap konstitusi. Bagi taruna/mahasiswa sekolah kedinasan, bentuk bela negara nonmiliter yang paling tepat adalah...',
                'opt' => [
                    'A' => 'Membalas akun penyebar hoaks dengan komentar agresif agar mereka jera',
                    'B' => 'Memblokir akses internet di lingkungan kampus agar informasi tidak tersebar',
                    'C' => 'Menerapkan literasi digital, memverifikasi sumber resmi, melaporkan konten hoaks, dan menyebarkan narasi persatuan',
                    'D' => 'Bersikap pasif dan tidak ikut berkomentar karena isu digital hanya tanggung jawab aparat siber',
                    'E' => 'Meneruskan informasi tersebut ke grup keluarga terlebih dahulu untuk menanyakan kebenarannya',
                ],
                'correct' => 'C',
                'exp'     => 'Ancaman nir-militer di era digital mencakup perang informasi dan hoaks yang merusak persatuan. Bela negara di ruang siber diwujudkan melalui verifikasi fakta, pelaporan konten disinformasi melalui kanal resmi, serta produksi narasi positif yang memperkuat persatuan.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bela-negara', 'code' => 'KED-TWK-007', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Landasan Konstitusional Bela Negara',
                'q'   => 'Kewajiban dan hak setiap warga negara untuk ikut serta dalam upaya pembelaan negara secara eksplisit diatur dalam UUD NRI Tahun 1945 pada pasal...',
                'opt' => [
                    'A' => 'Pasal 27 ayat (1)',
                    'B' => 'Pasal 27 ayat (2)',
                    'C' => 'Pasal 27 ayat (3)',
                    'D' => 'Pasal 28A ayat (1)',
                    'E' => 'Pasal 31 ayat (1)',
                ],
                'correct' => 'C',
                'exp'     => 'Pasal 27 ayat (3) UUD NRI Tahun 1945 berbunyi: "Setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara." (Sedangkan Pasal 30 ayat (1) mengatur usaha pertahanan dan keamanan negara).',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'KED-TWK-008', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Pilar Negara (UUD 1945 & Lembaga Negara)',
                'q'   => 'Apabila terdapat suatu Undang-Undang yang dinilai bertentangan dengan hak konstitusional warga negara sebagaimana dijamin dalam UUD NRI Tahun 1945, lembaga negara yang berwenang melakukan pengujian materiil (judicial review) terhadap Undang-Undang tersebut adalah...',
                'opt' => [
                    'A' => 'Mahkamah Agung (MA)',
                    'B' => 'Mahkamah Konstitusi (MK)',
                    'C' => 'Komisi Yudisial (KY)',
                    'D' => 'Majelis Permusyawaratan Rakyat (MPR)',
                    'E' => 'Dewan Perwakilan Rakyat (DPR)',
                ],
                'correct' => 'B',
                'exp'     => 'Sesuai Pasal 24C ayat (1) UUD 1945, Mahkamah Konstitusi berwenang mengadili pada tingkat pertama dan terakhir yang putusannya bersifat final untuk menguji Undang-Undang terhadap UUD 1945. Adapun Mahkamah Agung menguji peraturan perundang-undangan di bawah UU terhadap UU.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'KED-TWK-009', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Pilar Negara (Fungsi Pengawasan DPR)',
                'q'   => 'DPR menemukan dugaan pelanggaran serius terhadap peraturan perundang-undangan dalam pelaksanaan kebijakan strategis pemerintah yang berdampak luas pada kehidupan masyarakat. Hak DPR yang secara khusus digunakan untuk melakukan penyelidikan mendalam terhadap pelaksanaan undang-undang/kebijakan pemerintah tersebut adalah...',
                'opt' => [
                    'A' => 'Hak interpelasi',
                    'B' => 'Hak angket',
                    'C' => 'Hak imunitas',
                    'D' => 'Hak inisiatif',
                    'E' => 'Hak protokoler',
                ],
                'correct' => 'B',
                'exp'     => 'Hak angket (Pasal 20A ayat (2) UUD 1945) adalah hak DPR untuk melakukan penyelidikan terhadap pelaksanaan suatu UU dan/atau kebijakan pemerintah yang penting, strategis, dan berdampak luas yang diduga bertentangan dengan peraturan perundang-undangan. Hak interpelasi hanya meminta keterangan.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-pilar-negara', 'code' => 'KED-TWK-010', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Pilar Negara (Otonomi Daerah & NKRI)',
                'q'   => 'Dalam penyelenggaraan pemerintahan daerah di NKRI berdasarkan UU Nomor 23 Tahun 2014, terdapat 6 urusan pemerintahan absolut yang sepenuhnya menjadi kewenangan Pemerintah Pusat dan tidak didesentralisasikan ke daerah. Berikut ini yang BUKAN termasuk urusan pemerintahan absolut adalah...',
                'opt' => [
                    'A' => 'Politik luar negeri dan pertahanan',
                    'B' => 'Keamanan dan yustisi',
                    'C' => 'Moneter dan fiskal nasional',
                    'D' => 'Agama',
                    'E' => 'Pendidikan dasar dan pelayanan kesehatan daerah',
                ],
                'correct' => 'E',
                'exp'     => 'Enam urusan pemerintahan absolut Pemerintah Pusat (Pasal 10 UU No. 23 Tahun 2014) adalah: Politik Luar Negeri, Pertahanan, Keamanan, Yustisi, Moneter & Fiskal Nasional, dan Agama. Pendidikan dan kesehatan merupakan urusan pemerintahan konkuren wajib pelayanan dasar.',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bahasa-negara', 'code' => 'KED-TWK-011', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Bahasa Negara (EYD V & Kalimat Efektif)',
                'q'   => 'Perhatikan kalimat-kalimat berikut ini. Manakah kalimat yang penulisannya paling baku dan efektif sesuai kaidah EYD Edisi V?',
                'opt' => [
                    'A' => 'Para peserta-peserta seleksi kedinasan diwajibkan untuk membawa kartu ujian asli.',
                    'B' => 'Di dalam pelaksanaan SKD tahun 2026 menerapkan sistem penilaian berbasis komputer secara transparan.',
                    'C' => 'Meskipun menghadapi soal penalaran yang kompleks, seluruh peserta tetap mengerjakan ujian dengan tenang.',
                    'D' => 'Kementerian PANRB telah mengesahkan jadwal seleksi, namun tetapi sebagian peserta belum mengunduh kartu ujian.',
                    'E' => 'Agar supaya lulus ambang batas, calon taruna harus mempersiapkan diri sejak jauh hari.',
                ],
                'correct' => 'C',
                'exp'     => 'Opsi C memiliki struktur induk dan anak kalimat yang lengkap, hemat kata, dan menggunakan tanda koma setelah anak kalimat yang mendahului induk kalimat sesuai EYD V. Opsi A (pleonasme "para peserta-peserta"), B (tidak bersubjek karena diawali "Di dalam"), D ("namun tetapi" ganda), E ("agar supaya" pleonasme).',
            ],
            [
                'cat' => 'TWK', 'topic' => 'twk-bahasa-negara', 'code' => 'KED-TWK-012', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - Bahasa Negara (Penulisan Huruf Kapital & Kata Baku)',
                'q'   => 'Penulisan kata baku dan penggunaan huruf kapital yang tepat sesuai EYD V terdapat pada kalimat...',
                'opt' => [
                    'A' => 'Gubernur jawa barat menghadiri pelantikan praja di Kabupaten Sumedang pada Hari Senin.',
                    'B' => 'Presiden Republik Indonesia meresmikan sistem layanan digital terpadu di Istana Negara pada hari Selasa.',
                    'C' => 'Para calon Mahasiswa PKN STAN menjalani aktifitas pembinaan karakter di kampus Bintaro.',
                    'D' => 'Analisis resiko bencana disampaikan oleh kepala BMKG dalam konferensi Pers nasional.',
                    'E' => 'Setiap warga negara harus menghormati hukum yang berlaku di Negara Republik indonesia.',
                ],
                'correct' => 'B',
                'exp'     => 'Opsi B sepenuhnya tepat: nama jabatan yang diikuti nama negara (Presiden Republik Indonesia), nama tempat (Istana Negara), kata "hari" tidak kapital sementara nama hari "Selasa" kapital. Opsi A ("jawa barat", "Hari"), C ("aktifitas" tidak baku -> aktivitas, "Mahasiswa"), D ("resiko" -> risiko, "kepala", "Pers"), E ("indonesia").',
            ],

            // ==================== TIU SKD KEDINASAN 2026 (12 soal) ====================
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-analogi', 'code' => 'KED-TIU-001', 'diff' => 'mudah',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Verbal Analogi',
                'q'   => 'METEOROLOGI : CUACA :: STATISTIKA : ...',
                'opt' => [
                    'A' => 'Peta',
                    'B' => 'Data',
                    'C' => 'Hukum',
                    'D' => 'Sinyal',
                    'E' => 'Fiskal',
                ],
                'correct' => 'B',
                'exp'     => 'Hubungan ilmu dan objek kajian utamanya: Meteorologi adalah ilmu yang mempelajari cuaca (STMKG), sedangkan Statistika adalah ilmu yang mempelajari pengumpulan, analisis, dan interpretasi data (Polstat STIS).',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-analogi', 'code' => 'KED-TIU-002', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Verbal Analogi Kalimat',
                'q'   => 'Hubungan kalimat yang setara dengan: "Auditor memeriksa laporan keuangan instansi untuk menghasilkan opini akuntabilitas" adalah...',
                'opt' => [
                    'A' => 'Hakim menyidangkan perkara di pengadilan untuk menjatuhkan putusan hukum',
                    'B' => 'Pasien membeli obat di apotek setelah membaca buku kesehatan',
                    'C' => 'Nelayan memperbaiki jaring di dermaga ketika ombak sedang tinggi',
                    'D' => 'Siswa mengenakan seragam rapi saat mengikuti upacara hari Senin',
                    'E' => 'Petani menjual hasil panen di pasar untuk membeli kendaraan baru',
                ],
                'correct' => 'A',
                'exp'     => 'Polanya adalah [Profesi] + [menjalankan tugas inti pemeriksaan/penilaian] + [untuk menghasilkan produk keputusan resmi]. Hakim menyidangkan perkara untuk menjatuhkan putusan hukum memiliki struktur logika paling paralel dengan Auditor memeriksa laporan untuk menghasilkan opini.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-silogisme', 'code' => 'KED-TIU-003', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Verbal Silogisme (Modus Tollens)',
                'q'   => 'Premis 1: Jika seorang peserta memenuhi nilai ambang batas TWK, TIU, dan TKP sekaligus, maka ia berhak masuk pemeringkatan tahap lanjutan.\nPremis 2: Raka tidak berhak masuk pemeringkatan tahap lanjutan.\nKesimpulan yang paling sah secara logika adalah...',
                'opt' => [
                    'A' => 'Raka pasti tidak memenuhi nilai ambang batas ketiga subtes sekaligus',
                    'B' => 'Raka tidak memenuhi nilai ambang batas pada minimal satu subtes (TWK, TIU, atau TKP)',
                    'C' => 'Raka hanya gagal pada subtes TIU saja',
                    'D' => 'Raka terlambat hadir pada saat pelaksanaan ujian CAT',
                    'E' => 'Semua peserta selain Raka lolos ke tahap pemeringkatan',
                ],
                'correct' => 'B',
                'exp'     => 'Dengan Modus Tollens: (P ∧ Q ∧ R) → S, dan ~S, maka ~(P ∧ Q ∧ R). Berdasarkan Hukum De Morgan, ingkaran dari konjungsi adalah disjungsi: ~P ∨ ~Q ∨ ~R, artinya Raka tidak memenuhi ambang batas pada minimal satu subtes.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-silogisme', 'code' => 'KED-TIU-004', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Verbal Silogisme Kuantor',
                'q'   => 'Premis 1: Semua taruna tingkat I wajib tinggal di asrama.\nPremis 2: Sebagian anggota paduan suara kampus adalah taruna tingkat I.\nKesimpulan yang tepat adalah...',
                'opt' => [
                    'A' => 'Semua penghuni asrama adalah anggota paduan suara kampus',
                    'B' => 'Semua anggota paduan suara kampus wajib tinggal di asrama',
                    'C' => 'Sebagian anggota paduan suara kampus wajib tinggal di asrama',
                    'D' => 'Tidak ada anggota paduan suara kampus yang tinggal di asrama',
                    'E' => 'Taruna tingkat II tidak boleh menjadi anggota paduan suara kampus',
                ],
                'correct' => 'C',
                'exp'     => 'Karena sebagian anggota paduan suara adalah taruna tingkat I, dan seluruh taruna tingkat I wajib tinggal di asrama, maka pasti sebagian anggota paduan suara kampus wajib tinggal di asrama.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-analitis', 'code' => 'KED-TIU-005', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Penalaran Analitis (Urutan Skor)',
                'q'   => 'Lima peserta seleksi kedinasan (Arif, Bela, Citra, Dimas, dan Eka) memperoleh total skor SKD berbeda:\n(1) Skor Citra lebih tinggi daripada Arif, tetapi lebih rendah daripada Eka.\n(2) Skor Dimas lebih tinggi daripada Bela, tetapi lebih rendah daripada Arif.\nUrutan peserta dari skor tertinggi ke terendah adalah...',
                'opt' => [
                    'A' => 'Eka, Citra, Arif, Dimas, Bela',
                    'B' => 'Eka, Arif, Citra, Dimas, Bela',
                    'C' => 'Citra, Eka, Arif, Bela, Dimas',
                    'D' => 'Eka, Citra, Dimas, Arif, Bela',
                    'E' => 'Arif, Eka, Citra, Dimas, Bela',
                ],
                'correct' => 'A',
                'exp'     => 'Dari syarat (1): Eka > Citra > Arif. Dari syarat (2): Arif > Dimas > Bela. Jika digabungkan diperoleh urutan tunggal dari tertinggi ke terendah: Eka > Citra > Arif > Dimas > Bela.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-verbal-analitis', 'code' => 'KED-TIU-006', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Penalaran Analitis (Jadwal Piket)',
                'q'   => 'Lima praja (Fajar, Gita, Hadi, Intan, dan Joko) dijadwalkan piket masing-masing 1 hari dari Senin hingga Jumat:\n(1) Gita piket tepat satu hari sebelum Hadi.\n(2) Fajar piket pada hari Rabu.\n(3) Intan tidak piket pada hari Senin ataupun Jumat.\n(4) Joko piket pada hari Jumat.\nSiapakah yang piket pada hari Senin?',
                'opt' => [
                    'A' => 'Fajar',
                    'B' => 'Gita',
                    'C' => 'Hadi',
                    'D' => 'Intan',
                    'E' => 'Joko',
                ],
                'correct' => 'B',
                'exp'     => 'Hari Rabu = Fajar, Jumat = Joko. Sisa hari kosong: Senin, Selasa, Kamis. Syarat (1) Gita tepat sebelum Hadi mengharuskan keduanya menempati 2 hari berurutan, yaitu Senin (Gita) dan Selasa (Hadi). Otomatis Intan menempati Kamis (memenuhi syarat tidak Senin/Jumat). Jadi Senin = Gita.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-berhitung', 'code' => 'KED-TIU-007', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Numerik Berhitung Cepat',
                'q'   => 'Nilai dari (125² − 123²) / 4 + 26 adalah...',
                'opt' => [
                    'A' => '124',
                    'B' => '140',
                    'C' => '150',
                    'D' => '164',
                    'E' => '176',
                ],
                'correct' => 'C',
                'exp'     => 'Gunakan sifat selisih kuadrat a² − b² = (a + b)(a − b): (125² − 123²) = (125 + 123)(125 − 123) = 248 × 2 = 496. Lalu 496 / 4 = 124. Terakhir 124 + 26 = 150.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-deret', 'code' => 'KED-TIU-008', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Numerik Deret Bertingkat',
                'q'   => 'Tentukan angka selanjutnya pada barisan bilangan berikut:\n4, 7, 13, 22, 34, 49, ...',
                'opt' => [
                    'A' => '64',
                    'B' => '65',
                    'C' => '67',
                    'D' => '70',
                    'E' => '72',
                ],
                'correct' => 'C',
                'exp'     => 'Hitung selisih antar suku: 7−4 = +3, 13−7 = +6, 22−13 = +9, 34−22 = +12, 49−34 = +15. Selisih naik konstan +3 setiap langkah, sehingga selisih berikutnya +18. Jadi 49 + 18 = 67.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-deret', 'code' => 'KED-TIU-009', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Numerik Deret Dua Larik',
                'q'   => 'Lanjutkan dua angka berikutnya dari deret: 3, 20, 6, 17, 12, 14, 24, 11, ..., ...',
                'opt' => [
                    'A' => '36, 8',
                    'B' => '48, 8',
                    'C' => '48, 9',
                    'D' => '36, 9',
                    'E' => '42, 8',
                ],
                'correct' => 'B',
                'exp'     => 'Deret terdiri dari 2 larik berselang-seling:\n• Larik ganjil (×2): 3, 6, 12, 24 → berikutnya 24 × 2 = 48.\n• Larik genap (−3): 20, 17, 14, 11 → berikutnya 11 − 3 = 8.\nJadi jawabannya 48, 8.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-perbandingan', 'code' => 'KED-TIU-010', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Perbandingan Kuantitatif',
                'q'   => 'Diketahui x adalah bilangan bulat positif dengan 3x − 5 = 16. Jika P = 2x + 1 dan Q = 30% dari 50, maka hubungan yang tepat antara P dan Q adalah...',
                'opt' => [
                    'A' => 'P > Q',
                    'B' => 'P < Q',
                    'C' => 'P = Q',
                    'D' => 'P = 2Q',
                    'E' => 'Hubungan P dan Q tidak dapat ditentukan',
                ],
                'correct' => 'C',
                'exp'     => 'Dari 3x − 5 = 16 → 3x = 21 → x = 7.\nMaka P = 2(7) + 1 = 15.\nSementara Q = 30% × 50 = (30/100) × 50 = 15.\nDengan demikian P = Q.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-numerik-cerita', 'code' => 'KED-TIU-011', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Soal Cerita Kerja Bersama',
                'q'   => 'Tim A dapat menyelesaikan survei pemetaan wilayah dalam 12 hari, sedangkan Tim B dapat menyelesaikan pekerjaan yang sama dalam 20 hari. Kedua tim bekerja bersama selama 5 hari, kemudian Tim B dipindahkan ke lokasi lain. Berapa hari lagi waktu yang dibutuhkan Tim A sendiri untuk menuntaskan sisa pekerjaan?',
                'opt' => [
                    'A' => '2 hari',
                    'B' => '3 hari',
                    'C' => '4 hari',
                    'D' => '5 hari',
                    'E' => '6 hari',
                ],
                'correct' => 'C',
                'exp'     => 'Kecepatan Tim A = 1/12 bagian/hari; Tim B = 1/20 bagian/hari.\nDalam 5 hari bersama: 5 × (1/12 + 1/20) = 5 × (5/60 + 3/60) = 5 × (8/60) = 40/60 = 2/3 bagian selesai.\nSisa pekerjaan = 1 − 2/3 = 1/3 bagian.\nWaktu Tim A sendiri = (1/3) ÷ (1/12) = 12/3 = 4 hari.',
            ],
            [
                'cat' => 'TIU', 'topic' => 'tiu-figural', 'code' => 'KED-TIU-012', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TIU Figural Serial Gambar',
                'q'   => 'Perhatikan pola serial gambar panah dan lingkaran berikut. Gambar ke-4 yang paling tepat menggantikan tanda tanya (?) adalah...',
                'svg' => $svgFigural,
                'opt' => [
                    'A' => 'Panah mengarah ke KIRI dengan lingkaran BERLUBANG (putih bergaris biru)',
                    'B' => 'Panah mengarah ke KIRI dengan lingkaran PENUH berwarna biru',
                    'C' => 'Panah mengarah ke ATAS dengan lingkaran BERLUBANG (putih bergaris biru)',
                    'D' => 'Panah mengarah ke KANAN dengan lingkaran PENUH berwarna biru',
                    'E' => 'Panah mengarah ke BAWAH dengan lingkaran BERLUBANG (putih bergaris biru)',
                ],
                'correct' => 'A',
                'exp'     => 'Terdapat dua aturan simultan:\n1) Arah panah berotasi 90° searah jarum jam setiap langkah: Atas → Kanan → Bawah → KIRI.\n2) Lingkaran di pangkal panah bergantian: Penuh → Berlubang → Penuh → BERLUBANG.\nJadi gambar ke-4 adalah panah ke KIRI dengan lingkaran BERLUBANG (Opsi A).',
            ],

            // ==================== TKP SKD KEDINASAN 2026 (12 soal, bobot 1-5) ====================
            [
                'cat' => 'TKP', 'topic' => 'tkp-pelayanan-publik', 'code' => 'KED-TKP-001', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Pelayanan Publik',
                'q'   => 'Saat bertugas di loket pelayanan terpadu, seorang warga datang dengan nada tinggi karena merasa pengurusan berkasnya terlalu lama, padahal Anda telah memproses sesuai SOP dan urutan antrean. Sikap yang paling tepat Anda lakukan adalah...',
                'opt' => [
                    'A' => 'Mendengarkan keluhannya dengan tenang, berempati, menjelaskan tahapan SOP dengan bahasa santun, serta memberikan estimasi waktu penyelesaian yang jelas',
                    'B' => 'Menjelaskan aturan antrean secara singkat lalu melanjutkan melayani pemohon berikutnya agar antrean tidak macet',
                    'C' => 'Meminta petugas keamanan menenangkan warga tersebut agar tidak mengganggu kenyamanan ruang tunggu',
                    'D' => 'Meminta rekan loket sebelah mengambil alih pelayanan warga tersebut karena suasana mulai tidak kondusif',
                    'E' => 'Menjawab dengan nada sama tegasnya agar warga memahami bahwa petugas sudah bekerja sesuai aturan',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Pelayanan publik prima (skor 5 pada A) menuntut ketenangan, empati, komunikasi persuasif, transparansi SOP, dan kepastian waktu tanpa tersulut emosi maupun mengabaikan warga.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-pelayanan-publik', 'code' => 'KED-TKP-002', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Pelayanan Inklusif',
                'q'   => 'Ketika antrean layanan sedang padat, datang seorang ibu lansia penyandang disabilitas yang tampak kesulitan mengisi formulir digital di layar sentuh antrean. Tindakan Anda sebagai petugas pelayanan adalah...',
                'opt' => [
                    'A' => 'Segera menghampiri atau mengarahkan ke loket prioritas kelompok rentan serta membantu pengisian formulir dengan ramah',
                    'B' => 'Meminta petugas satpam untuk membantu ibu tersebut mengisi formulir di mesin antrean',
                    'C' => 'Memberikan instruksi lisan dari balik meja loket tentang tombol mana saja yang harus ditekan',
                    'D' => 'Meminta keluarga atau pengunjung lain di belakang antrean untuk membantu ibu tersebut',
                    'E' => 'Membiarkannya mencoba sendiri sesuai antrean karena aturan pelayanan berlaku sama untuk semua orang',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'UU Pelayanan Publik menjamin perlakuan khusus/prioritas bagi kelompok rentan (lansia, disabilitas, ibu hamil). Opsi A (skor 5) paling proaktif, ramah, dan responsif.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-jejaring-kerja', 'code' => 'KED-TKP-003', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Jejaring Kerja & Kolaborasi',
                'q'   => 'Instansi Anda baru menerapkan aplikasi pelaporan digital baru. Beberapa pegawai senior di unit Anda kesulitan mengoperasikannya sehingga progres laporan tim terhambat. Sikap Anda sebagai lulusan muda sekolah kedinasan adalah...',
                'opt' => [
                    'A' => 'Menawarkan pendampingan secara sopan dan membuatkan panduan ringkas langkah demi langkah agar rekan senior dapat menguasainya mandiri',
                    'B' => 'Membantu menginputkan sebagian data mereka agar target laporan tim tetap tercapai tepat waktu',
                    'C' => 'Mengusulkan kepada atasan agar diadakan pelatihan resmi dari tim TI bagi pegawai yang belum paham',
                    'D' => 'Fokus menyelesaikan target pribadi terlebih dahulu dan hanya membantu jika mereka datang bertanya',
                    'E' => 'Melaporkan kepada pimpinan bahwa pegawai senior menghambat digitalisasi kinerja unit',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Jejaring kerja unggul (skor 5 pada A) mengutamakan kolaborasi, empati lintas generasi, dan pemberdayaan rekan kerja agar seluruh tim naik kapasitas bersama.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-jejaring-kerja', 'code' => 'KED-TKP-004', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Jejaring Kerja Lintas Instansi',
                'q'   => 'Terjadi bencana cuaca ekstrem yang memerlukan data kependudukan dan prakiraan cuaca terpadu lintas instansi (Pemda, BPS, dan BMKG) dalam waktu singkat. Namun terjadi perbedaan format data antarunit. Langkah kolaboratif terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Menginisiasi rapat koordinasi singkat lintas instansi untuk menyepakati format standar data bersama dan membagi peran pembaruan data secara real-time',
                    'B' => 'Mengirimkan data mentah milik instansi sendiri dan meminta instansi koordinator menyesuaikan formatnya',
                    'C' => 'Menunggu surat edaran resmi dari pimpinan pusat sebelum berbagi data dengan instansi lain',
                    'D' => 'Mengolah data internal saja agar laporan instansi sendiri tetap akurat tanpa bergantung pada pihak lain',
                    'E' => 'Mengkritik format data instansi lain dalam forum terbuka agar mereka mengikuti standar unit Anda',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Dalam situasi darurat lintas sektor, inisiatif membangun komunikasi, menyepakati standar bersama, dan menghilangkan ego sektoral (Opsi A) bernilai maksimal 5.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-sosial-budaya', 'code' => 'KED-TKP-005', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Sosial Budaya (Penempatan Ikatan Dinas 3T)',
                'q'   => 'Setelah lulus ikatan dinas, Anda ditempatkan di kabupaten terpencil dengan bahasa daerah, tradisi, dan pola komunikasi masyarakat yang sangat berbeda dari daerah asal Anda. Sikap adaptasi sosial budaya terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Aktif mempelajari bahasa serta adat setempat, berbaur dengan tokoh masyarakat, dan menyesuaikan cara komunikasi pelayanan tanpa meninggalkan profesionalisme',
                    'B' => 'Menghormati adat istiadat setempat saat bertugas namun lebih banyak bergaul dengan sesama perantau di luar jam kerja',
                    'C' => 'Bekerja sesuai prosedur kantor secara formal agar tidak melakukan kesalahan dalam berinteraksi dengan warga lokal',
                    'D' => 'Meminta rekan putra daerah selalu mendampingi setiap kali harus berinteraksi langsung dengan masyarakat',
                    'E' => 'Segera mengajukan permohonan mutasi ke kota asal karena merasa sulit beradaptasi dengan budaya setempat',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Calon ASN ikatan dinas siap ditempatkan di seluruh wilayah NKRI. Sikap terbuka, proaktif belajar budaya lokal, dan membangun keakraban dengan masyarakat (Opsi A) meraih skor 5.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-sosial-budaya', 'code' => 'KED-TKP-006', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Sosial Budaya (Asrama Multikultural)',
                'q'   => 'Di asrama sekolah kedinasan, terjadi kesalahpahaman kecil antara dua kelompok taruna dari latar belakang daerah berbeda terkait jadwal penggunaan ruang bersama. Sebagai ketua tingkat, sikap Anda adalah...',
                'opt' => [
                    'A' => 'Memfasilitasi musyawarah terbuka secara adil dengan mendengarkan kedua pihak lalu menyepakati jadwal tertulis yang menghormati semua kebutuhan',
                    'B' => 'Menetapkan jadwal baru secara sepihak yang dibagi rata agar perdebatan segera berakhir',
                    'C' => 'Meminta kedua kelompok menyelesaikan masalahnya sendiri secara dewasa tanpa perlu campur tangan pengurus',
                    'D' => 'Langsung melaporkan kedua kelompok ke pengasuh asrama agar diberikan sanksi disiplin',
                    'E' => 'Mendukung kelompok yang anggotanya lebih banyak agar suasana asrama cepat kondusif',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Peran perekat bangsa dalam kemajemukan menuntut sikap adil, tidak memihak, mengedepankan dialog/musyawarah, serta melahirkan kesepakatan yang menghargai semua pihak (Opsi A = 5).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-tik', 'code' => 'KED-TKP-007', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP TIK & Keamanan Siber Instansi',
                'q'   => 'Anda menerima surel (email) yang mengatasnamakan admin sistem kepegawaian dan meminta Anda segera mengklik tautan serta memasukkan kata sandi akun portal dinas agar tunjangan tidak terblokir. Namun alamat pengirim tampak mencurigakan. Tindakan terbaik Anda adalah...',
                'opt' => [
                    'A' => 'Tidak mengklik tautan tersebut, memverifikasi langsung ke unit TI resmi instansi, dan mengingatkan rekan kerja agar waspada terhadap upaya phishing',
                    'B' => 'Langsung menghapus email tersebut dan memblokir alamat pengirimnya tanpa memberitahu siapa pun',
                    'C' => 'Menanyakan di grup percakapan kantor apakah rekan lain menerima email serupa sebelum mengambil tindakan',
                    'D' => 'Membuka tautannya terlebih dahulu untuk memastikan tampilannya asli sebelum memutuskan mengisi kata sandi',
                    'E' => 'Segera mengisi kata sandi sesuai instruksi karena khawatir tunjangan benar-benar terblokir',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Literasi keamanan siber ASN (skor 5 pada A) tidak hanya melindungi akun pribadi (tidak klik tautan mencurigakan), tetapi juga proaktif melapor ke tim TI/CSIRT dan mengedukasi rekan kerja.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-tik', 'code' => 'KED-TKP-008', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP TIK & Efisiensi Kinerja',
                'q'   => 'Proses rekapitulasi laporan bulanan di unit kerja Anda masih dilakukan secara manual dari puluhan berkas spreadsheet terpisah sehingga rawan salah hitung dan memakan waktu tiga hari. Sebagai pegawai baru yang menguasai pengolahan data, langkah Anda adalah...',
                'opt' => [
                    'A' => 'Merancang template otomasi/dashboard sederhana yang aman, mengujinya terlebih dahulu, lalu mengusulkannya kepada atasan beserta panduan penggunaannya',
                    'B' => 'Membuat skrip otomasi untuk mempercepat pekerjaan bagian Anda sendiri agar selesai lebih cepat',
                    'C' => 'Menyampaikan ide digitalisasi saat rapat evaluasi triwulanan sambil menunggu persetujuan anggaran',
                    'D' => 'Tetap mengerjakan secara manual sesuai kebiasaan lama agar tidak dianggap menggurui rekan senior',
                    'E' => 'Langsung mengganti seluruh format file tim tanpa berkoordinasi dengan atasan dan rekan kerja',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Pemanfaatan TIK yang efektif (skor 5 pada A) menggabungkan inisiatif inovasi teknologi, kehati-hatian (pengujian & keamanan), serta koordinasi formal dengan atasan dan tim.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-profesionalisme', 'code' => 'KED-TKP-009', 'diff' => 'sedang',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Profesionalisme & Prioritas Kerja',
                'q'   => 'Dua jam sebelum jam pulang kantor, atasan memberikan tugas tambahan mendesak yang harus selesai malam ini, sementara Anda sudah berjanji menghadiri acara makan malam keluarga. Sikap paling profesional adalah...',
                'opt' => [
                    'A' => 'Mengerjakan tugas mendesak tersebut secara fokus hingga tuntas terlebih dahulu sambil mengabari keluarga dengan baik bahwa Anda akan datang terlambat atau menjadwal ulang',
                    'B' => 'Mengerjakan tugas semaksimal mungkin sampai jam pulang, lalu melanjutkannya dari rumah setelah acara keluarga selesai',
                    'C' => 'Meminta izin atasan untuk menunda penyelesaian tugas hingga esok pagi agar acara keluarga tetap berjalan',
                    'D' => 'Meminta rekan kerja lain menggantikan mengerjakan tugas tersebut agar Anda tetap bisa pulang tepat waktu',
                    'E' => 'Menolak tugas tambahan tersebut karena diberikan mendekati akhir jam kerja resmi',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Profesionalisme menuntut komitmen menuntaskan tanggung jawab dinas yang mendesak dengan tetap menjaga komunikasi santun kepada keluarga (Opsi A = 5).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-profesionalisme', 'code' => 'KED-TKP-010', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Profesionalisme & Benturan Kepentingan',
                'q'   => 'Anda ditunjuk menjadi panitia verifikasi berkas pendaftaran taruna baru. Salah satu berkas yang ternyata tidak memenuhi syarat administratif ternyata milik keponakan dekat Anda, dan keluarga besar meminta Anda "meloloskannya saja". Sikap Anda adalah...',
                'opt' => [
                    'A' => 'Menolak permintaan keluarga secara tegas dan sopan, menyatakan potensi benturan kepentingan ke ketua panitia, serta memproses berkas secara objektif sesuai aturan',
                    'B' => 'Tetap menyatakan berkas tidak memenuhi syarat secara diam-diam tanpa memberitahu keluarga besar',
                    'C' => 'Meminta rekan panitia lain yang memeriksa berkas keponakan Anda agar Anda tidak merasa bersalah',
                    'D' => 'Menghubungi keponakan Anda secara pribadi di luar prosedur untuk memperbaiki berkas setelah tenggat waktu ditutup',
                    'E' => 'Meloloskan tahap administrasi saja karena menganggap penentu akhir tetap ada di nilai ujian CAT',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Profesionalisme & integritas ASN mengharuskan penanganan *conflict of interest* secara transparan, jujur, dan taat prosedur (Opsi A = 5).',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-anti-radikalisme', 'code' => 'KED-TKP-011', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Anti Radikalisme',
                'q'   => 'Di sebuah grup alumni sekolah, seorang anggota aktif membagikan artikel yang merendahkan Pancasila, mengajak membenci kelompok agama lain, dan menyerukan penolakan terhadap pemerintahan yang sah. Sikap paling tepat Anda sebagai calon abdi negara adalah...',
                'opt' => [
                    'A' => 'Memberikan tanggapan sejuk berbasis fakta dan nilai kebangsaan, mengingatkan bahaya narasi ekstremisme, serta melaporkan konten melanggar hukum melalui kanal resmi bila terus berlanjut',
                    'B' => 'Menghubungi admin grup secara pribadi agar menghapus konten provokatif tersebut dan memperingatkan pengirimnya',
                    'C' => 'Langsung keluar dari grup tersebut agar tidak terpengaruh maupun dikaitkan dengan paham radikal',
                    'D' => 'Membiarkan saja pesan tersebut tenggelam tanpa berkomentar agar tidak memperpanjang debat',
                    'E' => 'Ikut membagikan ulang artikel tersebut ke grup lain untuk menanyakan pendapat teman-teman',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'Aspek Anti Radikalisme (skor 5 pada A) menguji keberanian melakukan kontra-narasi secara damai/edukatif, keteguhan pada ideologi Pancasila, serta langkah tegas melapor jika melanggar hukum.',
            ],
            [
                'cat' => 'TKP', 'topic' => 'tkp-anti-radikalisme', 'code' => 'KED-TKP-012', 'diff' => 'sulit',
                'ref' => 'SKD Sekolah Kedinasan 2026 - TKP Anti Radikalisme di Lingkungan Kerja',
                'q'   => 'Seorang rekan kerja baru secara diam-diam mengajak Anda mengikuti forum tertutup yang mengajarkan penolakan terhadap penghormatan bendera Merah Putih dan menganggap sistem negara NKRI harus diganti. Respons Anda adalah...',
                'opt' => [
                    'A' => 'Menolak ajakan tersebut dengan tegas, menjelaskan komitmen sumpah setia ASN pada Pancasila dan NKRI, serta melaporkan indikasi penyebaran paham ekstrem tersebut kepada pimpinan/unit pembinaan',
                    'B' => 'Menolak secara tegas ajakan tersebut dan menjaga jarak dari rekan kerja itu agar tidak terpengaruh',
                    'C' => 'Menolak dengan alasan sedang sibuk mengerjakan tugas kantor agar tidak menyinggung perasaannya',
                    'D' => 'Mendengarkan penjelasannya sekadar untuk mengetahui isi kajian tanpa berniat bergabung',
                    'E' => 'Mengikuti pertemuan tersebut satu kali demi menghargai ajakan rekan kerja baru',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'exp'    => 'ASN/calon ASN terikat kesetiaan mutlak terhadap Pancasila, UUD 1945, dan NKRI. Menolak tegas disertai pelaporan ke pimpinan untuk deteksi dini radikalisme di instansi (Opsi A) adalah respons berpoin 5.',
            ],
        ];

        $qTable        = $this->db->table('questions');
        $insertedByCat = [];

        foreach ($questions as $item) {
            $existing = $qTable->where('question_code', $item['code'])->get()->getRowArray();
            if ($existing) {
                $insertedByCat[$item['cat']][] = (int) $existing['id'];
                continue;
            }

            $catId   = $catMap[$item['cat']] ?? null;
            $topicId = $topicMap[$item['topic']] ?? null;
            if (! $catId) {
                continue;
            }

            $isWeighted = isset($item['scores']);
            if ($isWeighted) {
                $scoreA = (int) $item['scores']['A'];
                $scoreB = (int) $item['scores']['B'];
                $scoreC = (int) $item['scores']['C'];
                $scoreD = (int) $item['scores']['D'];
                $scoreE = (int) $item['scores']['E'];
                $best   = array_keys($item['scores'], max($item['scores']), true)[0];
            } else {
                $best   = $item['correct'];
                $scoreA = $best === 'A' ? 5 : 0;
                $scoreB = $best === 'B' ? 5 : 0;
                $scoreC = $best === 'C' ? 5 : 0;
                $scoreD = $best === 'D' ? 5 : 0;
                $scoreE = $best === 'E' ? 5 : 0;
            }

            $qTable->insert([
                'category_id'      => $catId,
                'topic_id'         => $topicId,
                'question_code'    => $item['code'],
                'question_text'    => $item['q'],
                'question_svg'     => $item['svg'] ?? null,
                'option_a'         => $item['opt']['A'],
                'option_b'         => $item['opt']['B'],
                'option_c'         => $item['opt']['C'],
                'option_d'         => $item['opt']['D'],
                'option_e'         => $item['opt']['E'],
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

        // 4. Create Dedicated Exam Package: Tryout SKD Sekolah Kedinasan 2026 (36 Soal HOTS)
        $pkgTable = $this->db->table('exam_packages');
        $kedSlug  = 'tryout-skd-sekolah-kedinasan-2026';
        $kedPkg   = $pkgTable->where('slug', $kedSlug)->get()->getRowArray();

        if (! $kedPkg) {
            $pkgTable->insert([
                'slug'             => $kedSlug,
                'title'            => 'Tryout SKD Sekolah Kedinasan 2026 (36 Soal HOTS)',
                'subtitle'         => 'PKN STAN, IPDN, Polstat STIS, STIN, STMKG, Poltekip/Poltekim, STTD & Poltek SSN',
                'exam_group'       => 'SKD',
                'mode'             => 'tryout',
                'duration_minutes' => 35,
                'passing_info'     => 'KepmenPANRB 406/2026: TWK ≥ 65 (43%), TIU ≥ 80 (46%), TKP ≥ 156 (69%)',
                'badge_color'      => 'info',
                'is_featured'      => 1,
                'description'      => 'Paket khusus persiapan SKD Sekolah Kedinasan 2026 mengacu pada KepmenPANRB Nomor 406 Tahun 2026: 12 TWK HOTS (Nasionalisme, Integritas, UU PSDN Bela Negara, Pilar Negara, EYD V), 12 TIU (Analogi, Silogisme De Morgan, Analitis, Deret, Perbandingan Kuantitatif, Soal Cerita, Figural SVG), dan 12 TKP Konteks Kedinasan (Pelayanan Publik, Jejaring Lintas Instansi, 3T/Asrama, Siber, Profesionalisme, Anti Radikalisme).',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
            $kedPkgId = (int) $this->db->insertID();
        } else {
            $kedPkgId = (int) $kedPkg['id'];
        }

        // 5. Attach questions to Kedinasan 2026 package & append to relevant existing packages (idempotent)
        $pqTable         = $this->db->table('package_questions');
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
        $allNew = array_merge($twkNew, $tiuNew, $tkpNew);

        $appendToPackage($kedPkgId, $allNew);

        $pkgBySlug = [];
        foreach ($pkgTable->get()->getResultArray() as $p) {
            $pkgBySlug[$p['slug']] = (int) $p['id'];
        }

        if (isset($pkgBySlug['simulasi-cat-skd-cpns-lengkap'])) {
            $appendToPackage($pkgBySlug['simulasi-cat-skd-cpns-lengkap'], $allNew);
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
    }
}
