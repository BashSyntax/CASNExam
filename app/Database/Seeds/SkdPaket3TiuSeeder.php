<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket3TiuSeeder extends Seeder
{
    public function run()
    {
        $catRow = $this->db->table('categories')->where('code', 'TIU')->get()->getRowArray();
        if (! $catRow) {
            return;
        }
        $catId = (int) $catRow['id'];

        $topicMap = [];
        foreach ($this->db->table('topics')->where('category_id', $catId)->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        // 4 Custom Brand-New SVG Figural Graphics for Paket 3
        // 1. 2x2 Grid Clockwise Shift: Top-Left -> Top-Right -> Bottom-Right -> ? (Bottom-Left)
        $svgGridShift = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Top-Left filled
            . '<rect x="18" y="18" width="74" height="74" fill="#fff"/>'
            . '<line x1="55" y1="18" x2="55" y2="92"/><line x1="18" y1="55" x2="92" y2="55"/>'
            . '<rect x="20" y="20" width="33" height="33" fill="#2563eb" stroke="none"/>'
            // Box 2: Top-Right filled
            . '<rect x="118" y="18" width="74" height="74" fill="#fff"/>'
            . '<line x1="155" y1="18" x2="155" y2="92"/><line x1="118" y1="55" x2="192" y2="55"/>'
            . '<rect x="157" y="20" width="33" height="33" fill="#2563eb" stroke="none"/>'
            // Box 3: Bottom-Right filled
            . '<rect x="218" y="18" width="74" height="74" fill="#fff"/>'
            . '<line x1="255" y1="18" x2="255" y2="92"/><line x1="218" y1="55" x2="292" y2="55"/>'
            . '<rect x="257" y="57" width="33" height="33" fill="#2563eb" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Dual-rule Arrow Rotation + Color Alternation: Left(Blue) -> Up(Green) -> Right(Blue) -> ? (Down/Green)
        $svgArrowDual = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Arrow Left (Blue)
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="30,55 56,36 56,47 80,47 80,63 56,63 56,74" fill="#2563eb" stroke="none"/>'
            // Box 2: Arrow Up (Green)
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="155,30 174,56 163,56 163,80 147,80 147,56 136,56" fill="#16a34a" stroke="none"/>'
            // Box 3: Arrow Right (Blue)
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="280,55 254,36 254,47 230,47 230,63 254,63 254,74" fill="#2563eb" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Odd-One-Out: 4 Quadrilaterals (A Square, B Rhombus, C Trapezoid, D Parallelogram) vs E Circle
        $svgOddShape = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2" fill="#dbeafe">'
            // A: Square
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<rect x="34" y="32" width="36" height="36" fill="#3b82f6"/>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: Rhombus
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="140,28 162,50 140,72 118,50" fill="#3b82f6"/>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: Trapezoid
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="214,34 242,34 252,66 204,66" fill="#3b82f6"/>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: Parallelogram
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="302,34 342,34 330,66 290,66" fill="#3b82f6"/>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Circle (Odd one out!)
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<circle cx="404" cy="50" r="20" fill="#3b82f6"/>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Figural Analogy: 1 Big Circle with dot -> 2 Small Circles (no dot) :: 1 Big Square with dot -> ? (2 Small Squares, no dot)
        $svgSplitAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // 1 big circle + dot
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="54" cy="55" r="24" fill="#e0f2fe"/><circle cx="54" cy="55" r="5" fill="#dc2626" stroke="none"/>'
            . '<text x="105" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // 2 small circles no dot
            . '<rect x="122" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="145" cy="55" r="13" fill="#e0f2fe"/><circle cx="179" cy="55" r="13" fill="#e0f2fe"/>'
            . '<text x="212" y="60" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // 1 big square + dot
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="252" y="31" width="48" height="48" fill="#dcfce7"/><circle cx="276" cy="55" r="5" fill="#dc2626" stroke="none"/>'
            . '<text x="327" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // ?
            . '<rect x="346" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="379" y="65" font-size="28" font-weight="bold" fill="#16a34a" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 3 Questions
        $items = [
            // === VERBAL ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU3-001', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analogi — Tempat & Profesi',
                'q'     => '**OBSERVATORIUM : ASTRONOM** = **LABORATORIUM : ...**',
                'a'     => 'Mikroskop', 'b' => 'Eksperimen', 'c' => 'Peneliti', 'd' => 'Universitas', 'e' => 'Kimia',
                'exp'   => 'Hubungan tempat kerja utama dan profesinya: observatorium adalah tempat kerja astronom, sebagaimana laboratorium adalah tempat kerja **peneliti**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU3-002', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Bahan Baku & Produk',
                'q'     => '**GETAH KARET : BAN** = **KAPAS : ...**',
                'a'     => 'Kain katun', 'b' => 'Pohon', 'c' => 'Putih', 'd' => 'Perkebunan', 'e' => 'Mesin jahit',
                'exp'   => 'Getah karet diolah menjadi ban, sebagaimana kapas diolah menjadi **kain katun**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU3-003', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analogi Kalimat',
                'q'     => 'Hubungan kata pada kalimat *"Auditor memeriksa laporan keuangan sebelum rapat evaluasi"* setara dengan kalimat...',
                'a'     => 'Hujan deras turun di wilayah pegunungan sepanjang malam',
                'b'     => 'Proposal anggaran disetujui oleh pimpinan pada awal bulan',
                'c'     => 'Gedung arsip dibangun menggunakan dana daerah tahun lalu',
                'd'     => 'Peserta ujian duduk tenang di dalam ruang komputer',
                'e'     => 'Editor menyunting naskah buku sebelum proses pencetakan',
                'exp'   => 'Pola aktif **Profesi + melakukan verifikasi/koreksi + dokumen/karya + sebelum tahap berikutnya**: Auditor/memeriksa/laporan keuangan/sebelum rapat evaluasi setara dengan Editor/menyunting/naskah buku/sebelum proses pencetakan.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU3-004', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Alat Ukur & Besaran',
                'q'     => '**BAROMETER : TEKANAN UDARA** = **SEISMOGRAF : ...**',
                'a'     => 'Kecepatan angin', 'b' => 'Getaran gempa', 'c' => 'Curah hujan', 'd' => 'Suhu ruangan', 'e' => 'Kedalaman laut',
                'exp'   => 'Barometer adalah alat pengukur tekanan udara, sedangkan seismograf adalah alat pencatat **getaran gempa bumi**.',
            ],

            // === VERBAL SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU3-005', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Silogisme — Modus Ponens & Rantai Implikasi',
                'q'     => "Jika server cadangan aktif, maka layanan pengaduan tetap berjalan normal.\nJika layanan pengaduan berjalan normal, maka kepuasan masyarakat terjaga.\nSaat ini, server cadangan aktif.\n\nSimpulan yang **pasti benar** adalah...",
                'a'     => 'Server utama sedang mengalami kerusakan berat',
                'b'     => 'Layanan pengaduan ditutup sementara',
                'c'     => 'Kepuasan masyarakat menurun drastis',
                'd'     => 'Kepuasan masyarakat terjaga',
                'e'     => 'Tidak dapat ditarik simpulan apa pun',
                'exp'   => 'Dari $P \to Q$ dan $Q \to R$ diperoleh $P \to R$. Karena $P$ benar (server cadangan aktif), maka menurut Modus Ponens pasti $R$ (**kepuasan masyarakat terjaga**).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU3-006', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Silogisme — Kuantor Universal & Negatif',
                'q'     => "Tidak ada peserta yang terlambat diperbolehkan masuk ruang ujian.\nSebagian pendaftar dari luar kota datang terlambat.\n\nSimpulan yang **paling sah** adalah...",
                'a'     => 'Semua pendaftar dari luar kota tidak diperbolehkan masuk ruang ujian',
                'b'     => 'Sebagian pendaftar dari luar kota tidak diperbolehkan masuk ruang ujian',
                'c'     => 'Sebagian peserta yang terlambat tetap boleh masuk ruang ujian',
                'd'     => 'Semua yang tidak masuk ruang ujian berasal dari luar kota',
                'e'     => 'Tidak ada pendaftar dari luar kota yang mengikuti ujian',
                'exp'   => 'Premis 1: "Semua yang terlambat tidak boleh masuk". Premis 2: "Sebagian pendaftar luar kota terlambat". Simpulan sah: **Sebagian pendaftar dari luar kota tidak diperbolehkan masuk ruang ujian**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU3-007', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Silogisme — Kontraposisi (Ekuivalensi Logis)',
                'q'     => "Pernyataan yang **ekuivalen (setara secara logika)** dengan kalimat:\n*\"Jika sebuah instansi menerapkan sistem merit, maka promosi jabatan berlangsung objektif\"*\nadalah...",
                'a'     => 'Jika promosi jabatan tidak berlangsung objektif, maka instansi tersebut tidak menerapkan sistem merit',
                'b'     => 'Jika instansi tidak menerapkan sistem merit, maka promosi jabatan tidak objektif',
                'c'     => 'Jika promosi jabatan berlangsung objektif, maka instansi pasti menerapkan sistem merit',
                'd'     => 'Instansi menerapkan sistem merit dan promosi jabatan tidak objektif',
                'e'     => 'Promosi jabatan berlangsung objektif meskipun tanpa sistem merit',
                'exp'   => 'Implikasi $P \to Q$ selalu ekuivalen dengan **kontraposisinya** $\neg Q \to \neg P$: *Jika promosi jabatan tidak objektif, maka instansi tidak menerapkan sistem merit*.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU3-008', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Silogisme — Ingkaran Kuantor Universal',
                'q'     => "Ingkaran (negasi) yang tepat dari pernyataan:\n*\"Semua arsip digital di kantor ini sudah terenkripsi\"*\nadalah...",
                'a'     => 'Tidak ada arsip digital di kantor ini yang terenkripsi',
                'b'     => 'Semua arsip kertas di kantor ini belum terenkripsi',
                'c'     => 'Ada arsip digital di kantor ini yang belum terenkripsi',
                'd'     => 'Sebagian arsip digital di kantor ini sudah terenkripsi',
                'e'     => 'Semua arsip digital di kantor ini harus dienkripsi',
                'exp'   => 'Negasi dari kuantor universal *"Semua X bersifat Y"* ($\forall x, Y(x)$) adalah kuantor eksistensial *"Ada/Beberapa X yang tidak bersifat Y"* ($\exists x, \neg Y(x)$).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU3-009', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Silogisme — Implikasi Disjungtif',
                'q'     => "Apabila curah hujan tinggi, maka debit sungai naik.\nDebit sungai tidak naik **atau** pintu air dibuka.\nKenyataannya, pintu air **tidak dibuka**.\n\nSimpulan yang sah adalah...",
                'a'     => 'Curah hujan hari ini sangat tinggi',
                'b'     => 'Debit sungai sedang naik tinggi',
                'c'     => 'Pintu air sedang dalam perbaikan',
                'd'     => 'Curah hujan tinggi tetapi debit sungai stabil',
                'e'     => 'Curah hujan tidak tinggi',
                'exp'   => 'Dari ($\neg Q \lor R$) dan $\neg R$ diperoleh $\neg Q$ (debit sungai tidak naik). Gabungkan dengan $P \to Q$ via Modus Tollens → $\neg P$ (**curah hujan tidak tinggi**).',
            ],

            // === VERBAL PENALARAN ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU3-010', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Penalaran Analitis — Pemeringkatan',
                'q'     => "Lima kabupaten (K1, K2, K3, K4, K5) dinilai indeks layanan digitalnya dengan skor berbeda:\n- Skor K3 lebih tinggi daripada K1, tetapi lebih rendah daripada K5.\n- Skor K2 lebih tinggi daripada K5.\n- Skor K4 berada tepat di antara K1 dan K3.\n\nUrutan kabupaten dari skor **tertinggi ke terendah** adalah...",
                'a'     => 'K2, K3, K5, K4, K1',
                'b'     => 'K2, K5, K3, K4, K1',
                'c'     => 'K5, K2, K3, K4, K1',
                'd'     => 'K2, K5, K4, K3, K1',
                'e'     => 'K1, K4, K3, K5, K2',
                'exp'   => 'Dari syarat: $K2 > K5 > K3 > K1$, lalu $K4$ tepat di antara $K3$ dan $K1$ ($K3 > K4 > K1$). Urutan lengkap: **K2, K5, K3, K4, K1**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU3-011', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Penalaran Analitis — Urutan Ruang Wawancara',
                'q'     => "Lima peserta seleksi (Laras, Mega, Nando, Oki, dan Putri) menempati 5 ruang wawancara berderet nomor 1 sampai 5:\n- Nando berada di ruang nomor 3.\n- Putri berada di ruang nomor 5.\n- Laras menempati ruang tepat di sebelah kiri (nomor lebih kecil 1 tingkat) dari Mega.\n\nSiapakah peserta yang menempati **ruang nomor 4**?",
                'a'     => 'Laras', 'b' => 'Mega', 'c' => 'Nando', 'd' => 'Oki', 'e' => 'Putri',
                'exp'   => 'Ruang 3 = Nando dan Ruang 5 = Putri. Tersisa ruang 1, 2, dan 4. Karena Laras tepat di sebelah kiri Mega (berurutan), keduanya pasti di ruang 1 dan 2 (Laras = 1, Mega = 2). Maka **ruang 4 ditempati Oki**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU3-012', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Penalaran Analitis — Posisi Duduk Dua Baris',
                'q'     => "Enam peserta diskusi duduk saling berhadapan dalam dua baris sejajar (Baris Utara: A, B, C; Baris Selatan: D, E, F) dari kiri ke kanan posisi 1, 2, 3:\n- B duduk di posisi 1 Baris Utara.\n- D duduk di posisi 3 Baris Selatan.\n- A duduk tepat berhadapan dengan E.\n- C duduk tepat berhadapan dengan D.\n\nSiapakah yang duduk tepat berhadapan dengan **B**?",
                'a'     => 'A', 'b' => 'C', 'c' => 'D', 'd' => 'E', 'e' => 'F',
                'exp'   => 'C berhadapan dengan D(3) → C = Utara(3). B = Utara(1), sehingga tersisa A = Utara(2). Karena A(2) berhadapan dengan E → E = Selatan(2). Tersisa posisi Selatan(1) untuk **F**, yang tepat berhadapan dengan **B**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU3-013', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Penalaran Analitis — Syarat Pemilihan Modul',
                'q'     => "Dari 5 mata pelatihan (P, Q, R, S, T), seorang peserta diklat wajib memilih tepat **3 mata pelatihan** dengan aturan:\n- Mata pelatihan T wajib diambil.\n- Jika mengambil P, maka wajib mengambil Q.\n- R dan S tidak boleh diambil secara bersamaan.\n\nJika seorang peserta memutuskan mengambil **P**, maka dua mata pelatihan lain yang **pasti** diambilnya adalah...",
                'a'     => 'Q dan T', 'b' => 'Q dan R', 'c' => 'R dan T', 'd' => 'S dan T', 'e' => 'Q dan S',
                'exp'   => 'T wajib diambil (+1), peserta memilih P (+1), dan aturan mensyaratkan jika memilih P wajib memilih Q (+1). Total sudah genap 3 mata pelatihan: **{P, Q, T}**. Jadi dua lainnya pasti **Q dan T**.',
            ],

            // === NUMERIK BERHITUNG CEPAT (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU3-014', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Numerik — Pecahan & Persen Istimewa',
                'q'     => 'Hasil dari $62{,}5\% \times 320 - \frac{3}{4} \times 120$ adalah...',
                'a'     => '100', 'b' => '110', 'c' => '120', 'd' => '130', 'e' => '140',
                'exp'   => 'Ingat pecahan istimewa $62{,}5\% = \frac{5}{8}$. Maka $\frac{5}{8} \times 320 = 200$, dan $\frac{3}{4} \times 120 = 90$. Hasil $= 200 - 90 = \mathbf{110}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU3-015', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik — Aljabar Selisih Kuadrat',
                'q'     => 'Nilai dari $\frac{96^2 - 4^2}{96 + 4}$ adalah...',
                'a'     => '88', 'b' => '90', 'c' => '92', 'd' => '96', 'e' => '100',
                'exp'   => 'Gunakan $a^2 - b^2 = (a - b)(a + b)$. Maka $\frac{(96 - 4)(96 + 4)}{96 + 4} = 96 - 4 = \mathbf{92}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU3-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik — Desimal & Urutan Operasi',
                'q'     => 'Hasil dari $2{,}5 \times 16 + 0{,}75 \times 80 - \frac{15^2}{5}$ adalah...',
                'a'     => '55', 'b' => '60', 'c' => '65', 'd' => '70', 'e' => '75',
                'exp'   => '$2{,}5 \times 16 = 40$; $0{,}75 \times 80 = 60$; $\frac{225}{5} = 45$. Total $= 40 + 60 - 45 = \mathbf{55}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU3-017', 'diff' => 'mudah', 'ans' => 'D',
                'ref'   => 'TIU Numerik — Akar Kuadrat, Akar Pangkat Tiga & Pangkat',
                'q'     => 'Hasil dari $\sqrt{625} + \sqrt[3]{216} \times 3 - 4^2$ adalah...',
                'a'     => '21', 'b' => '23', 'c' => '25', 'd' => '27', 'e' => '29',
                'exp'   => '$\sqrt{625} = 25$, $\sqrt[3]{216} = 6$, dan $4^2 = 16$. Hitung perkalian dahulu: $25 + (6 \times 3) - 16 = 25 + 18 - 16 = \mathbf{27}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU3-018', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik — Substitusi Persamaan Linear',
                'q'     => 'Jika $4a - 7 = 21$ dan $b = \frac{3}{7}a + 5$, maka nilai $a + b$ adalah...',
                'a'     => '11', 'b' => '12', 'c' => '13', 'd' => '14', 'e' => '15',
                'exp'   => 'Dari $4a - 7 = 21 \Rightarrow 4a = 28 \Rightarrow a = 7$. Substitusi ke $b$: $b = \frac{3}{7}(7) + 5 = 3 + 5 = 8$. Jadi $a + b = 7 + 8 = \mathbf{15}$.',
            ],

            // === NUMERIK DERET ANGKA & HURUF (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU3-019', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Deret — Aritmetika Bertingkat',
                'q'     => "Lanjutkan pola deret bilangan berikut:\n**6, 11, 18, 27, 38, ...**",
                'a'     => '47', 'b' => '49', 'c' => '51', 'd' => '53', 'e' => '55',
                'exp'   => 'Selisih antarsuku berupa bilangan ganjil naik: $+5, +7, +9, +11$, maka berikutnya $+13$: $38 + 13 = \mathbf{51}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU3-020', 'diff' => 'mudah', 'ans' => 'D',
                'ref'   => 'TIU Deret — Geometri Rasio Tetap',
                'q'     => "Suku selanjutnya dari barisan berikut adalah...\n**2, 6, 18, 54, 162, ...**",
                'a'     => '324', 'b' => '432', 'c' => '468', 'd' => '486', 'e' => '512',
                'exp'   => 'Deret geometri dengan rasio tetap $\times 3$: $162 \times 3 = \mathbf{486}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU3-021', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Deret — Pengurangan Bertingkat',
                'q'     => "Angka yang tepat untuk melengkapi barisan berikut:\n**80, 76, 68, 56, 40, ...**",
                'a'     => '24', 'b' => '20', 'c' => '18', 'd' => '16', 'e' => '12',
                'exp'   => 'Pola pengurangan kelipatan 4: $-4, -8, -12, -16$, maka langkah berikutnya $-20$: $40 - 20 = \mathbf{20}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU3-022', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Deret — Dua Larik Berselang-Seling',
                'q'     => "Dua angka berikutnya pada deret berikut adalah...\n**4, 30, 8, 25, 16, 20, ..., ...**",
                'a'     => '32, 15', 'b' => '24, 15', 'c' => '32, 10', 'd' => '28, 15', 'e' => '32, 18',
                'exp'   => "Deret 2 larik:\n- Larik ganjil (\$\\times 2\$): \$4 \\to 8 \\to 16 \\to \\mathbf{32}\$.\n- Larik genap (\$-5\$): \$30 \\to 25 \\to 20 \\to \\mathbf{15}\$.",
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU3-023', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Deret Huruf — Lompatan Bertingkat',
                'q'     => "Huruf berikutnya yang melengkapi pola alfabet berikut:\n**A, D, H, M, S, ...**",
                'a'     => 'V', 'b' => 'W', 'c' => 'X', 'd' => 'Y', 'e' => 'Z',
                'exp'   => 'Konversi ke urutan alfabet: A(1), D(4), H(8), M(13), S(19). Lompatannya $+3, +4, +5, +6$, maka berikutnya $+7$: $19 + 7 = 26$ = huruf **Z**.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU3-024', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Perbandingan Kuantitatif — Persen & Pecahan',
                'q'     => "Diketahui:\n\$P = 40\\% \\text{ dari } 175\$\n\$Q = \\frac{7}{9} \\text{ dari } 90\$\n\nHubungan yang tepat antara \$P\$ dan \$Q\$ adalah...",
                'a'     => '$P > Q$', 'b' => '$P < Q$', 'c' => '$P = Q$', 'd' => '$P = 2Q$', 'e' => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => '$P = 0{,}4 \times 175 = 70$, dan $Q = \frac{7}{9} \times 90 = 70$. Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU3-025', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Perbandingan Senilai Majemuk',
                'q'     => "Sebanyak 8 mesin cetak mampu menghasilkan 240 paket soal dalam waktu 3 jam dengan kecepatan identik.\n- \$X\$ = jumlah paket soal yang dihasilkan oleh 10 mesin dalam waktu 4 jam.\n- \$Y = 380\$.\n\nHubungan antara \$X\$ dan \$Y\$ adalah...",
                'a'     => '$X > Y$', 'b' => '$X < Y$', 'c' => '$X = Y$', 'd' => '$X = Y - 20$', 'e' => 'Tidak dapat ditentukan',
                'exp'   => 'Kapasitas 1 mesin per jam $= \frac{240}{8 \times 3} = 10$ paket/jam. Maka $X = 10 \text{ mesin} \times 4 \text{ jam} \times 10 = 400$ paket. Karena $Y = 380$, maka **$X > Y$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU3-026', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Diskon Beruntun vs Tunggal',
                'q'     => "Sebuah buku persiapan CASN berharga awal Rp300.000:\n- \$A\$ = harga akhir setelah mendapat diskon beruntun \$20\\% + 10\\%\$.\n- \$B\$ = harga akhir setelah mendapat diskon tunggal \$30\\%\$.\n\nManakah pernyataan yang benar?",
                'a'     => '$A > B$', 'b' => '$A < B$', 'c' => '$A = B$', 'd' => '$A = B - 6.000$', 'e' => 'Hubungan tidak dapat ditentukan',
                'exp'   => 'Diskon beruntun $20\% + 10\%$: $A = 300.000 \times 0{,}8 \times 0{,}9 = \text{Rp}216.000$ (setara diskon efektif $28\%$). Diskon tunggal $30\%$: $B = 300.000 \times 0{,}7 = \text{Rp}210.000$. Jadi **$A > B$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU3-027', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Pertidaksamaan Aljabar',
                'q'     => "Diketahui bilangan real \$x > 2\$ dan \$y < -1\$.\nJika \$P = x - y\$ dan \$Q = 3\$, maka hubungan yang pasti benar adalah...",
                'a'     => '$P > Q$', 'b' => '$P < Q$', 'c' => '$P = Q$', 'd' => '$P \le Q$', 'e' => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Karena $y < -1$, maka $-y > 1$. Jumlahkan dengan $x > 2$: $x - y > 2 + 1 = 3$. Jadi pasti **$P > Q$**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU3-028', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Soal Cerita — Jarak, Kecepatan & Waktu',
                'q'     => 'Sebuah mobil dinas menempuh perjalanan sejauh 210 km dengan kecepatan rata-rata 60 km/jam. Di tengah perjalanan, pengemudi beristirahat selama 25 menit. Jika mobil berangkat pukul 07.15 WIB, pukul berapakah mobil tiba di tujuan?',
                'a'     => '10.45 WIB', 'b' => '10.55 WIB', 'c' => '11.05 WIB', 'd' => '11.10 WIB', 'e' => '11.15 WIB',
                'exp'   => 'Waktu tempuh di jalan $= \frac{210}{60} = 3{,}5\text{ jam} = 3\text{ jam } 30\text{ menit}$. Ditambah istirahat 25 menit $= 3\text{ jam } 55\text{ menit}$. Tiba $= 07.15 + 03.55 = \mathbf{11.10\text{ WIB}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU3-029', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Soal Cerita — Kecepatan Kerja Gabungan',
                'q'     => 'Pompa air A dapat mengisi tandon sampai penuh dalam 6 jam, sedangkan Pompa air B dapat mengisi tandon yang sama dalam 12 jam. Jika kedua pompa dinyalakan bersamaan sejak tandon kosong, berapa jam tandon akan terisi penuh?',
                'a'     => '3 jam', 'b' => '4 jam', 'c' => '4,5 jam', 'd' => '5 jam', 'e' => '9 jam',
                'exp'   => 'Laju gabungan $= \frac{1}{6} + \frac{1}{12} = \frac{2 + 1}{12} = \frac{3}{12} = \frac{1}{4}$ tandon/jam. Maka waktu penuh $= \mathbf{4\text{ jam}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU3-030', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Soal Cerita — Rasio & Selisih',
                'q'     => 'Perbandingan tabungan Andi dan Budi adalah $4 : 7$. Jika selisih tabungan mereka sebesar Rp45.000, berapakah **jumlah total** tabungan Andi dan Budi?',
                'a'     => 'Rp135.000', 'b' => 'Rp150.000', 'c' => 'Rp165.000', 'd' => 'Rp180.000', 'e' => 'Rp195.000',
                'exp'   => 'Selisih rasio $= 7 - 4 = 3$ bagian $= \text{Rp}45.000 \Rightarrow 1\text{ bagian} = \text{Rp}15.000$. Jumlah rasio $= 4 + 7 = 11$ bagian $= 11 \times 15.000 = \mathbf{\text{Rp}165.000}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU3-031', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Soal Cerita — Kombinatorika Pemilihan Tim',
                'q'     => 'Dari 6 orang pegawai di sebuah subbagian, pimpinan akan memilih 2 orang tanpa memperhatikan urutan jabatan untuk menjadi perwakilan lomba inovasi pelayanan publik. Berapa banyak pasangan perwakilan berbeda yang mungkin terbentuk?',
                'a'     => '10 pasangan', 'b' => '12 pasangan', 'c' => '18 pasangan', 'd' => '30 pasangan', 'e' => '15 pasangan',
                'exp'   => 'Karena urutan tidak diperhatikan, gunakan kombinasi: $C(6, 2) = \frac{6 \times 5}{2 \times 1} = \mathbf{15\text{ pasangan}}$.',
            ],

            // === FIGURAL SVG (4 soal) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU3-032', 'diff' => 'mudah', 'ans' => 'C', 'svg' => $svgGridShift,
                'ref'   => 'TIU Figural — Serial Pergeseran Posisi Grid 2×2',
                'q'     => 'Perhatikan pergerakan kotak berwarna biru di dalam petak $2 \times 2$ pada gambar di atas. Posisi kotak biru yang tepat untuk mengisi petak tanda tanya (`?`) adalah...',
                'a'     => 'Pojok kiri atas',
                'b'     => 'Pojok kanan atas',
                'c'     => 'Pojok kiri bawah',
                'd'     => 'Pojok kanan bawah',
                'e'     => 'Tepat di tengah garis perpotongan',
                'exp'   => 'Kotak biru bergeser satu kuadran searah jarum jam pada setiap langkah: Kiri Atas → Kanan Atas → Kanan Bawah → **Kiri Bawah**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU3-033', 'diff' => 'sedang', 'ans' => 'B', 'svg' => $svgArrowDual,
                'ref'   => 'TIU Figural — Serial Ganda (Rotasi + Alternasi Warna)',
                'q'     => 'Perhatikan perubahan **arah panah** sekaligus **warna panah** pada tiga kotak pertama di atas. Gambar yang tepat untuk mengisi kotak tanda tanya (`?`) adalah...',
                'a'     => 'Panah menghadap ke bawah berwarna biru',
                'b'     => 'Panah menghadap ke bawah berwarna hijau',
                'c'     => 'Panah menghadap ke kiri berwarna hijau',
                'd'     => 'Panah menghadap ke atas berwarna biru',
                'e'     => 'Panah menghadap ke kanan berwarna hijau',
                'exp'   => "Terdapat 2 aturan simultan:\n1) Arah panah berputar \$90^\\circ\$ searah jarum jam: Kiri → Atas → Kanan → **Bawah**.\n2) Warna bergantian: Biru → Hijau → Biru → **Hijau**.\nMaka jawabannya **panah ke bawah berwarna hijau**.",
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU3-034', 'diff' => 'mudah', 'ans' => 'E', 'svg' => $svgOddShape,
                'ref'   => 'TIU Figural — Ketidaksamaan Bangun Geometris',
                'q'     => 'Perhatikan kelima bangun datar berlabel A sampai E pada gambar di atas. Manakah satu gambar yang **berbeda klasifikasi geometrisnya** dari keempat gambar lainnya?',
                'a'     => 'Gambar A (Persegi)',
                'b'     => 'Gambar B (Belah ketupat)',
                'c'     => 'Gambar C (Trapesium)',
                'd'     => 'Gambar D (Jajar genjang)',
                'e'     => 'Gambar E (Lingkaran)',
                'exp'   => 'Gambar A, B, C, dan D semuanya adalah **bangun datar segiempat (poligon bersisi 4)**, sedangkan **Gambar E (Lingkaran)** adalah kurva tertutup tanpa sisi lurus dan tanpa titik sudut.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU3-035', 'diff' => 'sulit', 'ans' => 'D', 'svg' => $svgSplitAnalogy,
                'ref'   => 'TIU Figural — Analogi Pemecahan & Penghilangan Elemen',
                'q'     => 'Perhatikan analogi gambar di atas: **1 lingkaran besar bertitik merah** berubah menjadi **2 lingkaran kecil berdampingan tanpa titik**. Dengan pola transformasi yang sama, **1 persegi besar hijau bertitik merah** berubah menjadi...',
                'a'     => '1 persegi kecil hijau dengan dua titik merah',
                'b'     => '2 lingkaran kecil hijau tanpa titik merah',
                'c'     => '2 segitiga kecil hijau tanpa titik merah',
                'd'     => '2 persegi kecil hijau berdampingan tanpa titik merah',
                'e'     => '1 persegi besar hijau tanpa titik merah',
                'exp'   => 'Aturan transformasinya: bangun induk digandakan menjadi **2 bangun sejenis berukuran lebih kecil** dengan warna sama, dan **titik merah di tengah dihilangkan**. Maka 1 persegi besar hijau bertitik merah menjadi **2 persegi kecil hijau berdampingan tanpa titik merah**.',
            ],
        ];

        $this->insertQuestions($catId, $topicMap, $items);
    }

    private function insertQuestions(int $catId, array $topicMap, array $items): void
    {
        $now = date('Y-m-d H:i:s');
        foreach ($items as $it) {
            if ($this->db->table('questions')->where('question_code', $it['code'])->countAllResults() > 0) {
                continue;
            }
            $ans = strtoupper($it['ans']);
            $this->db->table('questions')->insert([
                'category_id'      => $catId,
                'topic_id'         => $topicMap[$it['topic']] ?? reset($topicMap),
                'question_code'    => $it['code'],
                'question_text'    => $it['q'],
                'question_svg'     => $it['svg'] ?? null,
                'option_a'         => $it['a'],
                'option_b'         => $it['b'],
                'option_c'         => $it['c'],
                'option_d'         => $it['d'],
                'option_e'         => $it['e'],
                'score_a'          => $ans === 'A' ? 5 : 0,
                'score_b'          => $ans === 'B' ? 5 : 0,
                'score_c'          => $ans === 'C' ? 5 : 0,
                'score_d'          => $ans === 'D' ? 5 : 0,
                'score_e'          => $ans === 'E' ? 5 : 0,
                'correct_option'   => $ans,
                'explanation'      => $it['exp'],
                'difficulty'       => $it['diff'],
                'source_reference' => $it['ref'],
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }
    }
}
