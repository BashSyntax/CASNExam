<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiuQuestionsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $catId = (int) $this->db->table('categories')->where('code', 'TIU')->get()->getRow('id');

        $topicMap = [];
        foreach ($this->db->table('topics')->where('category_id', $catId)->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        $svgRotasi = '<svg viewBox="0 0 420 96" class="img-fluid rounded border bg-white p-2" style="max-height:110px" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0d6efd" stroke-width="2" fill="none">'
            . '<rect x="10" y="10" width="76" height="76" rx="8" fill="#f8f9fa"/>'
            . '<path d="M48 68 V28 M36 40 L48 28 L60 40" stroke="#0d6efd" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
            . '<rect x="114" y="10" width="76" height="76" rx="8" fill="#f8f9fa"/>'
            . '<path d="M132 48 H172 M160 36 L172 48 L160 60" stroke="#0d6efd" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
            . '<rect x="218" y="10" width="76" height="76" rx="8" fill="#f8f9fa"/>'
            . '<path d="M256 28 V68 M244 56 L256 68 L268 56" stroke="#0d6efd" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
            . '<rect x="322" y="10" width="76" height="76" rx="8" stroke-dasharray="5,4" stroke="#6c757d" fill="#eef4ff"/>'
            . '</g>'
            . '<text x="360" y="57" text-anchor="middle" font-size="28" font-weight="bold" fill="#0d6efd">?</text>'
            . '</svg>';

        $svgPoligon = '<svg viewBox="0 0 420 96" class="img-fluid rounded border bg-white p-2" style="max-height:110px" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="10" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<polygon points="48,22 24,70 72,70" fill="#cfe2ff" stroke="#0d6efd" stroke-width="3"/>'
            . '<rect x="114" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<rect x="130" y="26" width="44" height="44" fill="#cfe2ff" stroke="#0d6efd" stroke-width="3"/>'
            . '<rect x="218" y="10" width="76" height="76" rx="8" fill="#f8f9fa" stroke="#dee2e6" stroke-width="2"/>'
            . '<polygon points="256,22 280,40 271,69 241,69 232,40" fill="#cfe2ff" stroke="#0d6efd" stroke-width="3"/>'
            . '<rect x="322" y="10" width="76" height="76" rx="8" fill="#eef4ff" stroke="#6c757d" stroke-width="2" stroke-dasharray="5,4"/>'
            . '<text x="360" y="57" text-anchor="middle" font-size="28" font-weight="bold" fill="#0d6efd">?</text>'
            . '</svg>';

        $svgBeda = '<svg viewBox="0 0 510 100" class="img-fluid rounded border bg-white p-2" style="max-height:110px" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0d6efd" stroke-width="2.5" fill="#e7f1ff">'
            . '<rect x="10" y="8" width="82" height="72" rx="8" fill="#f8f9fa" stroke="#dee2e6"/>'
            . '<polygon points="51,18 27,66 75,66"/>'
            . '<rect x="110" y="8" width="82" height="72" rx="8" fill="#f8f9fa" stroke="#dee2e6"/>'
            . '<rect x="130" y="24" width="42" height="42"/>'
            . '<rect x="210" y="8" width="82" height="72" rx="8" fill="#f8f9fa" stroke="#dee2e6"/>'
            . '<polygon points="251,18 275,44 251,70 227,44"/>'
            . '<rect x="310" y="8" width="82" height="72" rx="8" fill="#f8f9fa" stroke="#dee2e6"/>'
            . '<circle cx="351" cy="44" r="22"/>'
            . '<rect x="410" y="8" width="82" height="72" rx="8" fill="#f8f9fa" stroke="#dee2e6"/>'
            . '<polygon points="451,18 474,36 465,65 437,65 428,36"/>'
            . '</g>'
            . '<g font-size="13" font-weight="bold" fill="#495057" text-anchor="middle">'
            . '<text x="51" y="95">(A)</text><text x="151" y="95">(B)</text><text x="251" y="95">(C)</text><text x="351" y="95">(D)</text><text x="451" y="95">(E)</text>'
            . '</g>'
            . '</svg>';

        $items = [
            // === VERBAL: ANALOGI (3 soal) ===
            [
                'topic'       => 'tiu-verbal-analogi',
                'code'        => 'TIU-001',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Kisi-kisi TIU Verbal BKN - Analogi',
                'question'    => 'KOMPAS : ARAH = TERMOMETER : ...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Udara',
                    'B' => 'Panas',
                    'C' => 'Suhu',
                    'D' => 'Cuaca',
                    'E' => 'Derajat',
                ],
                'correct'     => 'C',
                'explanation' => 'Hubungan kata adalah "Alat : Besaran/Sesuatu yang diukur". Kompas digunakan untuk menunjukkan arah, sedangkan termometer digunakan untuk mengukur suhu.',
            ],
            [
                'topic'       => 'tiu-verbal-analogi',
                'code'        => 'TIU-002',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'Bank Soal TIU Verbal - Analogi Profesi',
                'question'    => 'HAKIM : PENGADILAN = ARSIPARIS : ...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Perpustakaan',
                    'B' => 'Depo Arsip',
                    'C' => 'Laboratorium',
                    'D' => 'Kantor Pos',
                    'E' => 'Kejaksaan',
                ],
                'correct'     => 'B',
                'explanation' => 'Hubungan kata adalah "Profesi : Tempat kerja utama". Hakim bertugas di pengadilan, sedangkan arsiparis bertugas mengelola dokumen di depo arsip.',
            ],
            [
                'topic'       => 'tiu-verbal-analogi',
                'code'        => 'TIU-003',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Verbal - Analogi Hubungan Kata',
                'question'    => 'PENGEMUDI : STIR = NAHKODA : ...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Jangkar',
                    'B' => 'Layar',
                    'C' => 'Pelabuhan',
                    'D' => 'Kemudi',
                    'E' => 'Mercusuar',
                ],
                'correct'     => 'D',
                'explanation' => 'Pengemudi mengendalikan arah kendaraan menggunakan stir; dengan analogi yang sama, nahkoda mengendalikan arah kapal menggunakan kemudi.',
            ],

            // === VERBAL: SILOGISME (3 soal) ===
            [
                'topic'       => 'tiu-verbal-silogisme',
                'code'        => 'TIU-004',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Kisi-kisi TIU Verbal - Silogisme Kuantor',
                'question'    => 'Semua peserta pelatihan dasar menerima modul digital. Sebagian pegawai baru mengikuti pelatihan dasar. Kesimpulan yang paling tepat adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Semua pegawai baru menerima modul digital',
                    'B' => 'Sebagian pegawai baru menerima modul digital',
                    'C' => 'Semua peserta pelatihan dasar adalah pegawai baru',
                    'D' => 'Tidak ada pegawai baru yang menerima modul digital',
                    'E' => 'Sebagian penerima modul digital bukan peserta pelatihan',
                ],
                'correct'     => 'B',
                'explanation' => 'Premis 1: Semua A adalah B. Premis 2: Sebagian C adalah A. Dengan aturan silogisme, kesimpulan yang sah adalah Sebagian C adalah B (Sebagian pegawai baru menerima modul digital).',
            ],
            [
                'topic'       => 'tiu-verbal-silogisme',
                'code'        => 'TIU-005',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU SKD - Logika Implikasi',
                'question'    => 'Jika hujan turun deras, maka upacara bendera dipindahkan ke aula kantor. Hari ini upacara bendera tidak dipindahkan ke aula kantor. Kesimpulan yang sah adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Hari ini hujan tidak turun deras',
                    'B' => 'Hari ini upacara bendera dibatalkan',
                    'C' => 'Hari ini hujan turun rintik-rintik',
                    'D' => 'Aula kantor sedang digunakan untuk rapat',
                    'E' => 'Hari ini hujan turun deras namun upacara tetap di lapangan',
                ],
                'correct'     => 'A',
                'explanation' => 'Menggunakan kaidah Modus Tollens: Jika P → Q, dan diketahui ~Q (bukan Q), maka kesimpulan sah adalah ~P (bukan P), yakni "Hari ini hujan tidak turun deras".',
            ],
            [
                'topic'       => 'tiu-verbal-silogisme',
                'code'        => 'TIU-006',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU HOTS - Ekuivalensi Logika',
                'question'    => 'Semua pegawai teladan memperoleh penghargaan dari pimpinan. Sebagian pegawai yang memperoleh penghargaan dikirim mengikuti studi banding ke luar negeri. Simpulan yang paling tepat adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'Semua pegawai teladan dikirim studi banding ke luar negeri',
                    'B' => 'Tidak ada pegawai teladan yang dikirim studi banding',
                    'C' => 'Sebagian pegawai yang memperoleh penghargaan adalah pegawai teladan',
                    'D' => 'Semua peserta studi banding pasti pegawai teladan',
                    'E' => 'Sebagian pegawai teladan tidak memperoleh penghargaan',
                ],
                'correct'     => 'C',
                'explanation' => 'Dari Premis 1 (Semua A adalah B), kita tidak dapat memastikan irisan pasti antara A dan C hanya dari "Sebagian B adalah C" (fallacy of undistributed middle). Namun dari Premis 1 saja, konversi parsial yang pasti sah secara logika adalah "Sebagian B adalah A" (Sebagian pegawai yang memperoleh penghargaan adalah pegawai teladan).',
            ],

            // === VERBAL: ANALITIS (3 soal) ===
            [
                'topic'       => 'tiu-verbal-analitis',
                'code'        => 'TIU-007',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Analitis - Urutan Peringkat',
                'question'    => 'Lima orang peserta ujian—A, B, C, D, dan E—memperoleh peringkat dengan ketentuan: (1) Peringkat A berada tepat di atas B; (2) Peringkat C berada di bawah B, tetapi di atas D; (3) Peringkat E berada di bawah D. Urutan peserta dari peringkat **terendah ke tertinggi** adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'E, D, C, B, A',
                    'B' => 'A, B, C, D, E',
                    'C' => 'B, A, C, D, E',
                    'D' => 'E, C, D, B, A',
                    'E' => 'A, C, B, E, D',
                ],
                'correct'     => 'A',
                'explanation' => 'Urutan dari tertinggi ke terendah: A > B > C > D > E. Karena soal meminta urutan dari **terendah ke tertinggi**, urutannya dibalik menjadi E, D, C, B, A.',
            ],
            [
                'topic'       => 'tiu-verbal-analitis',
                'code'        => 'TIU-008',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Analitis - Posisi Antrean',
                'question'    => 'Lima warga (P, Q, R, S, dan T) mengantre di loket pelayanan. Diketahui: P berada tepat di depan Q; S berada pada urutan paling belakang; T berada di belakang Q; dan R berada di belakang T. Warga yang berada di urutan **ketiga dari depan** adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'P',
                    'B' => 'Q',
                    'C' => 'R',
                    'D' => 'T',
                    'E' => 'S',
                ],
                'correct'     => 'D',
                'explanation' => 'Susunan syarat: S posisi ke-5 (paling belakang). Urutan lainnya: P tepat di depan Q (P-Q), T di belakang Q, dan R di belakang T. Maka urutan lengkap dari depan ke belakang adalah: 1. P, 2. Q, 3. T, 4. R, 5. S. Urutan ketiga adalah T.',
            ],
            [
                'topic'       => 'tiu-verbal-analitis',
                'code'        => 'TIU-009',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Analitis - Penjadwalan',
                'question'    => 'Bimbel CASN menjadwalkan 5 materi (TWK, TIU, TKP, Manajerial, Soskul) pada hari Senin sampai Jumat (masing-masing satu materi per hari): (1) TIU dijadwalkan pada hari Selasa; (2) TKP dilaksanakan tepat dua hari setelah TIU; (3) Soskul dijadwalkan pada hari Jumat; (4) TWK dilaksanakan sebelum Manajerial. Materi yang dilaksanakan pada hari **Rabu** adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'TWK',
                    'B' => 'TIU',
                    'C' => 'Manajerial',
                    'D' => 'TKP',
                    'E' => 'Soskul',
                ],
                'correct'     => 'C',
                'explanation' => 'Mari petakan hari: Selasa = TIU; Kamis = TKP (2 hari setelah Selasa); Jumat = Soskul. Tersisa hari Senin dan Rabu untuk TWK dan Manajerial. Karena TWK sebelum Manajerial, maka Senin = TWK dan Rabu = Manajerial.',
            ],

            // === NUMERIK: BERHITUNG CEPAT (3 soal) ===
            [
                'topic'       => 'tiu-numerik-berhitung',
                'code'        => 'TIU-010',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Trik Aljabar TIU Numerik CPNS',
                'question'    => 'Berapakah hasil dari 123² − 122² + 121² − 120² = ...',
                'svg'         => null,
                'options'     => [
                    'A' => '484',
                    'B' => '486',
                    'C' => '490',
                    'D' => '492',
                    'E' => '496',
                ],
                'correct'     => 'B',
                'explanation' => 'Gunakan sifat selisih kuadrat a² − b² = (a − b)(a + b). Maka (123 − 122)(123 + 122) + (121 − 120)(121 + 120) = (1)(245) + (1)(241) = 245 + 241 = 486.',
            ],
            [
                'topic'       => 'tiu-numerik-berhitung',
                'code'        => 'TIU-011',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'TIU Numerik - Pecahan & Persentase Istimewa',
                'question'    => 'Hasil dari 37,5% × 240 + (1/4) × 120 adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => '100',
                    'B' => '110',
                    'C' => '115',
                    'D' => '120',
                    'E' => '130',
                ],
                'correct'     => 'D',
                'explanation' => 'Ingat pecahan istimewa: 37,5% = 3/8. Maka (3/8 × 240) + (1/4 × 120) = (3 × 30) + 30 = 90 + 30 = 120.',
            ],
            [
                'topic'       => 'tiu-numerik-berhitung',
                'code'        => 'TIU-012',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'TIU Numerik - Operasi Campuran',
                'question'    => 'Nilai dari (0,75 × 80) ÷ 0,5 − 45 adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => '55',
                    'B' => '65',
                    'C' => '75',
                    'D' => '85',
                    'E' => '95',
                ],
                'correct'     => 'C',
                'explanation' => 'Hitung bertahap: 0,75 × 80 = 3/4 × 80 = 60. Lalu 60 ÷ 0,5 = 60 × 2 = 120. Terakhir 120 − 45 = 75.',
            ],

            // === NUMERIK: DERET ANGKA (3 soal) ===
            [
                'topic'       => 'tiu-numerik-deret',
                'code'        => 'TIU-013',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Deret Angka BKN',
                'question'    => 'Tentukan angka selanjutnya dari deret bilangan berikut: 3, 6, 5, 10, 9, 18, 17, ...',
                'svg'         => null,
                'options'     => [
                    'A' => '20',
                    'B' => '26',
                    'C' => '32',
                    'D' => '34',
                    'E' => '36',
                ],
                'correct'     => 'D',
                'explanation' => 'Pola operasi berselang-seling: ×2, −1, ×2, −1, ×2, −1. Cek: 3×2=6, 6−1=5, 5×2=10, 10−1=9, 9×2=18, 18−1=17. Maka suku berikutnya adalah 17 × 2 = 34.',
            ],
            [
                'topic'       => 'tiu-numerik-deret',
                'code'        => 'TIU-014',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Bank Soal TIU Deret Bertingkat',
                'question'    => 'Tentukan bilangan yang tepat untuk melanjutkan deret: 3, 5, 9, 17, 33, ...',
                'svg'         => null,
                'options'     => [
                    'A' => '49',
                    'B' => '55',
                    'C' => '65',
                    'D' => '67',
                    'E' => '71',
                ],
                'correct'     => 'C',
                'explanation' => 'Amati selisih antar suku: +2, +4, +8, +16 (selisih selalu dikali 2). Selisih berikutnya adalah 16 × 2 = +32. Jadi 33 + 32 = 65.',
            ],
            [
                'topic'       => 'tiu-numerik-deret',
                'code'        => 'TIU-015',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'Bank Soal TIU Deret Aritmatika Tingkat 2',
                'question'    => 'Angka selanjutnya pada barisan bilangan 4, 6, 9, 13, 18, ... adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => '22',
                    'B' => '23',
                    'C' => '24',
                    'D' => '25',
                    'E' => '26',
                ],
                'correct'     => 'C',
                'explanation' => 'Selisih antar suku berturut-turut: +2, +3, +4, +5. Maka penambahan selanjutnya adalah +6, sehingga 18 + 6 = 24.',
            ],

            // === NUMERIK: PERBANDINGAN KUANTITATIF (2 soal) ===
            [
                'topic'       => 'tiu-numerik-perbandingan',
                'code'        => 'TIU-016',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'TIU Perbandingan Kuantitatif BKN',
                'question'    => 'Diketahui P = √144 + √25 dan Q = √169. Manakah pernyataan hubungan antara P dan Q yang benar?',
                'svg'         => null,
                'options'     => [
                    'A' => 'P > Q',
                    'B' => 'P < Q',
                    'C' => 'P = Q',
                    'D' => 'P = 2Q',
                    'E' => 'Hubungan P dan Q tidak dapat ditentukan',
                ],
                'correct'     => 'A',
                'explanation' => 'Hitung masing-masing: P = √144 + √25 = 12 + 5 = 17. Sedangkan Q = √169 = 13. Karena 17 > 13, maka P > Q.',
            ],
            [
                'topic'       => 'tiu-numerik-perbandingan',
                'code'        => 'TIU-017',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'TIU Perbandingan Kuantitatif Pecahan',
                'question'    => 'Jika X = (1/6) + (1/3) dan Y = 25% × 2, maka hubungan antara X dan Y yang tepat adalah...',
                'svg'         => null,
                'options'     => [
                    'A' => 'X > Y',
                    'B' => 'X < Y',
                    'C' => 'X = Y',
                    'D' => '2X = Y',
                    'E' => 'Hubungan X dan Y tidak dapat ditentukan',
                ],
                'correct'     => 'C',
                'explanation' => 'X = 1/6 + 2/6 = 3/6 = 1/2 = 0,5. Sedangkan Y = 25% × 2 = 0,25 × 2 = 0,5. Jadi X = Y.',
            ],

            // === NUMERIK: SOAL CERITA (3 soal) ===
            [
                'topic'       => 'tiu-numerik-cerita',
                'code'        => 'TIU-018',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'TIU Soal Cerita - Persamaan Pecahan',
                'question'    => 'Sebuah tangki air mula-mula berisi 1/4 bagian. Setelah dituangkan 30 liter air ke dalamnya, tangki tersebut kini terisi 2/3 bagian. Berapa liter kapasitas total tangki air tersebut?',
                'svg'         => null,
                'options'     => [
                    'A' => '60 liter',
                    'B' => '72 liter',
                    'C' => '84 liter',
                    'D' => '96 liter',
                    'E' => '108 liter',
                ],
                'correct'     => 'B',
                'explanation' => 'Misalkan kapasitas tangki = X. Maka (1/4)X + 30 = (2/3)X → 30 = (2/3 − 1/4)X = (8/12 − 3/12)X = (5/12)X → X = 30 × 12 / 5 = 72 liter.',
            ],
            [
                'topic'       => 'tiu-numerik-cerita',
                'code'        => 'TIU-019',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'TIU Soal Cerita - Perbandingan Usia',
                'question'    => 'Perbandingan umur Ayah dan Ibu saat ini adalah 8 : 7. Jika selisih umur mereka adalah 6 tahun, berapakah umur Ayah 4 tahun yang akan datang?',
                'svg'         => null,
                'options'     => [
                    'A' => '48 tahun',
                    'B' => '52 tahun',
                    'C' => '56 tahun',
                    'D' => '60 tahun',
                    'E' => '64 tahun',
                ],
                'correct'     => 'B',
                'explanation' => 'Selisih rasio = 8 − 7 = 1 bagian = 6 tahun. Umur Ayah sekarang = 8 × 6 = 48 tahun. Maka umur Ayah 4 tahun mendatang = 48 + 4 = 52 tahun.',
            ],
            [
                'topic'       => 'tiu-numerik-cerita',
                'code'        => 'TIU-020',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'TIU Soal Cerita - Perbandingan Berbalik Nilai',
                'question'    => 'Renovasi ruang pelayanan publik diperkirakan selesai dalam 24 hari jika dikerjakan oleh 15 orang pekerja. Jika pimpinan meminta pekerjaan selesai lebih cepat dalam 18 hari, berapa **tambahan** pekerja yang dibutuhkan?',
                'svg'         => null,
                'options'     => [
                    'A' => '5 orang',
                    'B' => '8 orang',
                    'C' => '10 orang',
                    'D' => '15 orang',
                    'E' => '20 orang',
                ],
                'correct'     => 'A',
                'explanation' => 'Ini perbandingan berbalik nilai (waktu lebih singkat butuh pekerja lebih banyak). Total beban = 24 × 15 = 360 orang-hari. Untuk 18 hari diperlukan 360 ÷ 18 = 20 pekerja. Maka tambahan pekerja = 20 − 15 = 5 orang.',
            ],

            // === FIGURAL: SERIAL & KETIDAKSAMAAN (3 soal dengan SVG) ===
            [
                'topic'       => 'tiu-figural',
                'code'        => 'TIU-021',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Kisi-kisi TIU Figural BKN - Serial Rotasi',
                'question'    => 'Perhatikan pola serial gambar panah di bawah ini. Arah panah yang paling tepat untuk mengisi kotak bertanda tanya (?) adalah...',
                'svg'         => $svgRotasi,
                'options'     => [
                    'A' => 'Panah mengarah ke Atas (↑)',
                    'B' => 'Panah mengarah ke Kiri (←)',
                    'C' => 'Panah mengarah ke Kanan (→)',
                    'D' => 'Panah mengarah ke Bawah (↓)',
                    'E' => 'Panah mengarah diagonal ke Kanan Atas (↗)',
                ],
                'correct'     => 'B',
                'explanation' => 'Pola serial berotasi 90° searah jarum jam pada setiap langkah: Atas (0°) → Kanan (90°) → Bawah (180°) → langkah ke-4 adalah Kiri (270°).',
            ],
            [
                'topic'       => 'tiu-figural',
                'code'        => 'TIU-022',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Kisi-kisi TIU Figural BKN - Serial Penambahan Sisi',
                'question'    => 'Amati perubahan bentuk bangun datar berurutan berikut. Bangun datar yang paling tepat untuk melanjutkan pola pada kotak (?) adalah...',
                'svg'         => $svgPoligon,
                'options'     => [
                    'A' => 'Lingkaran (0 sudut)',
                    'B' => 'Trapesium (4 sisi)',
                    'C' => 'Segi Enam / Heksagon (6 sisi)',
                    'D' => 'Segi Tujuh / Heptagon (7 sisi)',
                    'E' => 'Segi Delapan / Oktagon (8 sisi)',
                ],
                'correct'     => 'C',
                'explanation' => 'Jumlah sisi bangun datar bertambah +1 secara teratur: Segitiga (3 sisi) → Persegi (4 sisi) → Segi Lima (5 sisi) → berikutnya adalah Segi Enam / Heksagon (6 sisi).',
            ],
            [
                'topic'       => 'tiu-figural',
                'code'        => 'TIU-023',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Kisi-kisi TIU Figural BKN - Ketidaksamaan',
                'question'    => 'Dari lima gambar bangun datar berikut (A sampai E), manakah satu gambar yang **paling berbeda** sifat geometrisnya dari keempat gambar lainnya?',
                'svg'         => $svgBeda,
                'options'     => [
                    'A' => 'Gambar (A) — Segitiga',
                    'B' => 'Gambar (B) — Persegi',
                    'C' => 'Gambar (C) — Belah Ketupat',
                    'D' => 'Gambar (D) — Lingkaran',
                    'E' => 'Gambar (E) — Segi Lima',
                ],
                'correct'     => 'D',
                'explanation' => 'Gambar (A), (B), (C), dan (E) semuanya merupakan poligon (bangun datar yang tersusun dari ruas garis lurus dan memiliki titik sudut). Hanya Gambar (D) Lingkaran yang dibentuk oleh garis lengkung tertutup tanpa sudut.',
            ],
        ];

        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'category_id'      => $catId,
                'topic_id'         => $topicMap[$item['topic']],
                'question_code'    => $item['code'],
                'question_text'    => $item['question'],
                'question_svg'     => $item['svg'],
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
                'year_tag'         => $item['year'],
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        $this->db->table('questions')->insertBatch($rows);
    }
}

