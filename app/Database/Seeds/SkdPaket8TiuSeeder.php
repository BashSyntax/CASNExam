<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket8TiuSeeder extends Seeder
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

        // 4 Custom Brand-New SVG Figural Graphics for Paket 8
        // 1. Dual-hand clock rotation: Blue long hand +90° CW (12->3->6->?9), Red short hand -90° CCW (9->6->3->?12)
        $svgDualClock = '<svg viewBox="0 0 420 115" width="420" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            // Box 1: Blue=12 (Up), Red=9 (Left)
            . '<rect x="16" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="55" cy="55" r="31" fill="#f8fafc" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="55" y1="24" x2="55" y2="29" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="86" y1="55" x2="81" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="55" y1="86" x2="55" y2="81" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="24" y1="55" x2="29" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="55" y1="55" x2="55" y2="30" stroke="#2563eb" stroke-width="3.2" stroke-linecap="round"/>'
            . '<line x1="55" y1="55" x2="39" y2="55" stroke="#dc2626" stroke-width="4" stroke-linecap="round"/>'
            . '<circle cx="55" cy="55" r="3.5" fill="#0f294a"/>'
            . '<text x="51" y="108" font-size="11" font-weight="bold" fill="#475569">1</text>'
            // Box 2: Blue=3 (Right), Red=6 (Down)
            . '<rect x="116" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="155" cy="55" r="31" fill="#f8fafc" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="155" y1="24" x2="155" y2="29" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="186" y1="55" x2="181" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="155" y1="86" x2="155" y2="81" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="124" y1="55" x2="129" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="155" y1="55" x2="180" y2="55" stroke="#2563eb" stroke-width="3.2" stroke-linecap="round"/>'
            . '<line x1="155" y1="55" x2="155" y2="71" stroke="#dc2626" stroke-width="4" stroke-linecap="round"/>'
            . '<circle cx="155" cy="55" r="3.5" fill="#0f294a"/>'
            . '<text x="151" y="108" font-size="11" font-weight="bold" fill="#475569">2</text>'
            // Box 3: Blue=6 (Down), Red=3 (Right)
            . '<rect x="216" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="255" cy="55" r="31" fill="#f8fafc" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="255" y1="24" x2="255" y2="29" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="286" y1="55" x2="281" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="255" y1="86" x2="255" y2="81" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="224" y1="55" x2="229" y2="55" stroke="#64748b" stroke-width="1.5"/>'
            . '<line x1="255" y1="55" x2="255" y2="80" stroke="#2563eb" stroke-width="3.2" stroke-linecap="round"/>'
            . '<line x1="255" y1="55" x2="271" y2="55" stroke="#dc2626" stroke-width="4" stroke-linecap="round"/>'
            . '<circle cx="255" cy="55" r="3.5" fill="#0f294a"/>'
            . '<text x="251" y="108" font-size="11" font-weight="bold" fill="#475569">3</text>'
            // Box 4: ?
            . '<rect x="316" y="16" width="78" height="78" rx="8" fill="#eff6ff" stroke="#2563eb" stroke-width="1.8" stroke-dasharray="5,4"/>'
            . '<text x="346" y="65" font-size="30" font-weight="bold" fill="#2563eb">?</text>'
            . '<text x="351" y="108" font-size="11" font-weight="bold" fill="#475569">4</text>'
            . '</svg>';

        // 2. Circle Quadrant Filling Series: 1/4 -> 2/4 -> 3/4 -> ? (4/4 full circle shaded)
        $svgQuadrantFill = '<svg viewBox="0 0 420 115" width="420" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            // Box 1: 1/4 (Top-Right)
            . '<rect x="16" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="55" cy="55" r="28" fill="#ffffff"/>'
            . '<path d="M 55,55 L 55,27 A 28,28 0 0,1 83,55 Z" fill="#0284c7"/>'
            . '<circle cx="55" cy="55" r="28" fill="none" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="55" y1="27" x2="55" y2="83" stroke="#0f294a" stroke-width="1.5"/>'
            . '<line x1="27" y1="55" x2="83" y2="55" stroke="#0f294a" stroke-width="1.5"/>'
            . '<text x="47" y="108" font-size="11" font-weight="bold" fill="#475569">1/4</text>'
            // Box 2: 2/4 (Top-Right + Bottom-Right)
            . '<rect x="116" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="155" cy="55" r="28" fill="#ffffff"/>'
            . '<path d="M 155,55 L 155,27 A 28,28 0 0,1 155,83 Z" fill="#0284c7"/>'
            . '<circle cx="155" cy="55" r="28" fill="none" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="155" y1="27" x2="155" y2="83" stroke="#0f294a" stroke-width="1.5"/>'
            . '<line x1="127" y1="55" x2="183" y2="55" stroke="#0f294a" stroke-width="1.5"/>'
            . '<text x="147" y="108" font-size="11" font-weight="bold" fill="#475569">2/4</text>'
            // Box 3: 3/4 (TR + BR + BL)
            . '<rect x="216" y="16" width="78" height="78" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="255" cy="55" r="28" fill="#ffffff"/>'
            . '<path d="M 255,55 L 255,27 A 28,28 0 1,1 227,55 Z" fill="#0284c7"/>'
            . '<circle cx="255" cy="55" r="28" fill="none" stroke="#0f294a" stroke-width="2"/>'
            . '<line x1="255" y1="27" x2="255" y2="83" stroke="#0f294a" stroke-width="1.5"/>'
            . '<line x1="227" y1="55" x2="283" y2="55" stroke="#0f294a" stroke-width="1.5"/>'
            . '<text x="247" y="108" font-size="11" font-weight="bold" fill="#475569">3/4</text>'
            // Box 4: ?
            . '<rect x="316" y="16" width="78" height="78" rx="8" fill="#eff6ff" stroke="#0284c7" stroke-width="1.8" stroke-dasharray="5,4"/>'
            . '<text x="346" y="65" font-size="30" font-weight="bold" fill="#0284c7">?</text>'
            . '<text x="351" y="108" font-size="11" font-weight="bold" fill="#475569">?</text>'
            . '</svg>';

        // 3. Odd-One-Out Axis of Symmetry: A Isosceles Triangle, B Rectangle, C Parallelogram (0 symmetry axes!), D Isosceles Trapezoid, E Rhombus
        $svgSymmetryOdd = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            // A: Isosceles Triangle (1 vertical axis)
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<polygon points="52,26 74,70 30,70" fill="#0d9488" stroke="#0f294a" stroke-width="2"/>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a">A</text>'
            // B: Rectangle (2 axes)
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<rect x="120" y="34" width="40" height="32" fill="#0d9488" stroke="#0f294a" stroke-width="2"/>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a">B</text>'
            // C: Slanted Parallelogram (0 axes of symmetry!)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<polygon points="215,36 255,36 241,64 201,64" fill="#0d9488" stroke="#0f294a" stroke-width="2"/>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a">C</text>'
            // D: Isosceles Trapezoid (1 vertical axis)
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<polygon points="302,34 330,34 342,66 290,66" fill="#0d9488" stroke="#0f294a" stroke-width="2"/>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a">D</text>'
            // E: Rhombus (2 axes)
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<polygon points="404,26 426,50 404,74 382,50" fill="#0d9488" stroke="#0f294a" stroke-width="2"/>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a">E</text>'
            . '</svg>';

        // 4. Dark-Light Color Inversion Analogy:
        // Dark Circle + White Square : White Circle + Dark Square :: Dark Triangle + White Circle : ? (White Triangle + Dark Circle)
        $svgInvertAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            // Box 1: Dark circle + white square
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="54" cy="55" r="26" fill="#0f294a"/>'
            . '<rect x="44" y="45" width="20" height="20" fill="#ffffff"/>'
            . '<text x="103" y="61" font-size="20" font-weight="bold" fill="#64748b">:</text>'
            // Box 2: White circle (dark border) + dark square
            . '<rect x="120" y="15" width="80" height="80" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<circle cx="160" cy="55" r="26" fill="#ffffff" stroke="#0f294a" stroke-width="2.5"/>'
            . '<rect x="150" y="45" width="20" height="20" fill="#0f294a"/>'
            . '<text x="209" y="61" font-size="20" font-weight="bold" fill="#0f294a">::</text>'
            // Box 3: Dark triangle + white circle
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#ffffff" stroke="#0f294a" stroke-width="1.8"/>'
            . '<polygon points="276,25 306,81 246,81" fill="#0f294a"/>'
            . '<circle cx="276" cy="63" r="10" fill="#ffffff"/>'
            . '<text x="325" y="61" font-size="20" font-weight="bold" fill="#64748b">:</text>'
            // Box 4: ?
            . '<rect x="342" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke="#2563eb" stroke-width="1.8" stroke-dasharray="5,4"/>'
            . '<text x="373" y="65" font-size="30" font-weight="bold" fill="#2563eb">?</text>'
            . '</svg>';

        // 35 Original TIU Paket 8 Questions
        $items = [
            // === VERBAL ANALOGI (4 soal: TIU8-001..004) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU8-001', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal — Analogi Ekonomi & Pertanian',
                'q'     => '**INFLASI : DAYA BELI = EROSI : ...**',
                'a'     => 'Curah hujan',
                'b'     => 'Bendungan',
                'c'     => 'Lereng bukit',
                'd'     => 'Kesuburan tanah',
                'e'     => 'Pupuk organik',
                'exp'   => 'Hubungan sebab-akibat negatif (menurunkan): **inflasi** menurunkan **daya beli**, sebagaimana **erosi** menurunkan **kesuburan tanah**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU8-002', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Verbal — Analogi Kedokteran & Pertanian',
                'q'     => '**VAKSIN : IMUNITAS = PUPUK : ...**',
                'a'     => 'Hama',
                'b'     => 'Kesuburan tanaman',
                'c'     => 'Musim kemarau',
                'd'     => 'Gulma',
                'e'     => 'Cangkul',
                'exp'   => 'Hubungan fungsi peningkat kualitas: **vaksin** diberikan untuk meningkatkan **imunitas** tubuh, sedangkan **pupuk** diberikan untuk meningkatkan **kesuburan tanaman**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU8-003', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal — Analogi Ekonomi & Kedokteran',
                'q'     => '**DEFLASI : HARGA = ANEMIA : ...**',
                'a'     => 'Kolesterol',
                'b'     => 'Tekanan darah',
                'c'     => 'Gula darah',
                'd'     => 'Asam urat',
                'e'     => 'Hemoglobin',
                'exp'   => 'Hubungan definisi kondisi penurunan indikator: **deflasi** adalah kondisi penurunan tingkat **harga** secara umum, sedangkan **anemia** adalah kondisi rendahnya kadar **hemoglobin** (sel darah merah) dalam darah.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU8-004', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal — Analogi Tahapan Pengolahan Pertanian',
                'q'     => '**PADI : GABAH : BERAS = ...**',
                'a'     => 'Tebu : Nira : Gula',
                'b'     => 'Kopi : Kebun : Kafe',
                'c'     => 'Jagung : Pupuk : Panen',
                'd'     => 'Karet : Hutan : Ban',
                'e'     => 'Teh : Cangkir : Air',
                'exp'   => 'Hubungan urutan pengolahan hasil pertanian: **padi** dipanen menjadi **gabah** lalu digiling menjadi **beras**; sejajar dengan **tebu** diperas menjadi **nira** lalu diolah menjadi **gula**.',
            ],

            // === VERBAL SILOGISME (5 soal: TIU8-005..009) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU8-005', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal — Silogisme Hipotesis Rantai Panjang',
                'q'     => 'Perhatikan premis-premis berikut:
1) Jika anggaran riset ditingkatkan, maka inovasi teknologi pangan berkembang.
2) Jika inovasi teknologi pangan berkembang, maka produktivitas petani meningkat.
3) Jika produktivitas petani meningkat, maka ketahanan pangan daerah terjaga.
4) Pada tahun ini, ketahanan pangan daerah tidak terjaga.

Kesimpulan yang **pasti benar** berdasarkan keempat premis tersebut adalah...',
                'a'     => 'Anggaran riset tetap ditingkatkan pada tahun ini',
                'b'     => 'Produktivitas petani meningkat meskipun ketahanan pangan tidak terjaga',
                'c'     => 'Anggaran riset tidak ditingkatkan',
                'd'     => 'Jika ketahanan pangan daerah terjaga, maka anggaran riset pasti ditingkatkan',
                'e'     => 'Inovasi teknologi pangan berkembang namun petani tetap merugi',
                'exp'   => 'Misalkan $P$ = anggaran riset ditingkatkan, $Q$ = inovasi berkembang, $R$ = produktivitas meningkat, $S$ = ketahanan pangan terjaga.
Rantai silogisme: $P \to Q \to R \to S$, sehingga diperoleh $P \to S$.
Dengan fakta $\neg S$ dan hukum **Modus Tollens**, disimpulkan $\neg P$: **anggaran riset tidak ditingkatkan**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU8-006', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal — Silogisme Modus Tollens & Hukum De Morgan',
                'q'     => 'Diketahui dua premis berikut:
1) Jika seorang peserta lolos seleksi administrasi **dan** memenuhi nilai ambang batas SKD, maka ia berhak mengikuti SKB.
2) Raka tidak berhak mengikuti SKB.

Kesimpulan yang paling sah secara logika adalah...',
                'a'     => 'Raka tidak lolos seleksi administrasi atau tidak memenuhi nilai ambang batas SKD',
                'b'     => 'Raka tidak lolos seleksi administrasi dan tidak memenuhi nilai ambang batas SKD',
                'c'     => 'Raka lolos seleksi administrasi, tetapi tidak memenuhi nilai ambang batas SKD',
                'd'     => 'Raka tidak lolos seleksi administrasi, tetapi memenuhi nilai ambang batas SKD',
                'e'     => 'Raka belum mendaftar pada seleksi CPNS tahun ini',
                'exp'   => 'Bentuk logika: $(A \land B) \to C$, dengan fakta $\neg C$.
Berdasarkan Modus Tollens diperoleh $\neg(A \land B)$.
Dengan Hukum De Morgan, $\neg(A \land B) \equiv \neg A \lor \neg B$, yaitu: **Raka tidak lolos seleksi administrasi atau tidak memenuhi nilai ambang batas SKD**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU8-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal — Silogisme Kuantor Majemuk',
                'q'     => 'Cermati premis berikut:
1) Semua puskesmas percontohan memiliki layanan UGD 24 jam dan laboratorium mandiri.
2) Sebagian puskesmas di Kabupaten Maju adalah puskesmas percontohan.
3) Tidak ada puskesmas berlaboratorium mandiri yang menolak pemeriksaan darah rutin.

Simpulan yang sah dari ketiga premis di atas adalah...',
                'a'     => 'Semua puskesmas di Kabupaten Maju memiliki layanan UGD 24 jam',
                'b'     => 'Tidak ada puskesmas di Kabupaten Maju yang memiliki layanan UGD 24 jam',
                'c'     => 'Sebagian puskesmas percontohan menolak pemeriksaan darah rutin',
                'd'     => 'Sebagian puskesmas di Kabupaten Maju memiliki layanan UGD 24 jam dan tidak menolak pemeriksaan darah rutin',
                'e'     => 'Semua puskesmas yang tidak menolak pemeriksaan darah rutin adalah puskesmas percontohan',
                'exp'   => 'Sebagian puskesmas di Kabupaten Maju adalah puskesmas percontohan (Premis 2), sehingga sebagian puskesmas tersebut memiliki UGD 24 jam dan laboratorium mandiri (Premis 1). Karena yang memiliki laboratorium mandiri tidak menolak pemeriksaan darah rutin (Premis 3), maka **sebagian puskesmas di Kabupaten Maju memiliki layanan UGD 24 jam dan tidak menolak pemeriksaan darah rutin**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU8-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal — Negasi Pernyataan Implikasi Majemuk',
                'q'     => 'Perhatikan pernyataan berikut:
*"Jika sistem arsip digital diterapkan secara menyeluruh, maka seluruh berkas mudah ditelusuri atau biaya cetak menurun drastis."*

**Ingkaran (negasi)** yang secara logis ekuivalen dengan pernyataan tersebut adalah...',
                'a'     => 'Jika sistem arsip digital tidak diterapkan secara menyeluruh, maka tidak seluruh berkas mudah ditelusuri dan biaya cetak tidak menurun drastis',
                'b'     => 'Sistem arsip digital diterapkan secara menyeluruh, tetapi tidak seluruh berkas mudah ditelusuri dan biaya cetak tidak menurun drastis',
                'c'     => 'Sistem arsip digital diterapkan secara menyeluruh, tetapi tidak seluruh berkas mudah ditelusuri atau biaya cetak tidak menurun drastis',
                'd'     => 'Sistem arsip digital tidak diterapkan secara menyeluruh dan biaya cetak menurun drastis',
                'e'     => 'Jika biaya cetak tidak menurun drastis, maka sistem arsip digital tidak diterapkan secara menyeluruh',
                'exp'   => 'Pernyataan berbentuk $P \to (Q \lor R)$.
Ingkaran implikasi adalah $\neg(P \to (Q \lor R)) \equiv P \land \neg(Q \lor R) \equiv P \land (\neg Q \land \neg R)$.
Maka negasinya: **Sistem arsip digital diterapkan secara menyeluruh ($P$), tetapi tidak seluruh berkas mudah ditelusuri ($\neg Q$) dan biaya cetak tidak menurun drastis ($\neg R$)**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU8-009', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal — Silogisme Disjungtif & Implikasi',
                'q'     => 'Diketahui premis-premis berikut:
1) Setiap akhir pekan, Dinas Sosial mengadakan penyaluran logistik di Kecamatan Barat atau pendataan ulang di Kecamatan Timur.
2) Jika penyaluran logistik diadakan di Kecamatan Barat, maka seluruh truk angkut harus siaga di gudang pusat.
3) Pada akhir pekan ini, sebagian truk angkut tidak siaga di gudang pusat.

Kesimpulan yang tepat adalah...',
                'a'     => 'Penyaluran logistik tetap diadakan di Kecamatan Barat',
                'b'     => 'Pendataan ulang di Kecamatan Timur dibatalkan pada akhir pekan ini',
                'c'     => 'Seluruh truk angkut sedang berada di Kecamatan Barat',
                'd'     => 'Dinas Sosial tidak mengadakan kegiatan apa pun pada akhir pekan ini',
                'e'     => 'Pada akhir pekan ini, Dinas Sosial mengadakan pendataan ulang di Kecamatan Timur',
                'exp'   => 'Premis 1: $B \lor T$. Premis 2: $B \to G$. Premis 3: $\neg G$ (karena sebagian tidak siaga merupakan ingkaran dari "seluruh siaga").
Dari Premis 2 dan 3 (Modus Tollens): $\neg B$.
Dari Premis 1 ($B \lor T$) dan $\neg B$ (Silogisme Disjungtif): **$T$**, yaitu Dinas Sosial mengadakan **pendataan ulang di Kecamatan Timur**.',
            ],

            // === VERBAL ANALITIS (4 soal: TIU8-010..013) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU8-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Pemetaan Ruang Kantor',
                'q'     => 'Enam unit kerja — **Arsip, Bendahara, Humas, Kepegawaian, Layanan, dan Perencanaan** — menempati 6 ruang sejajar bernomor **1 hingga 6** berurutan dari barat ke timur dengan ketentuan:
- Ruang **Layanan** berada di nomor 1 (paling barat).
- Ruang **Humas** bersebelahan langsung dengan ruang Layanan.
- Terdapat tepat **dua ruang** di antara ruang Humas dan ruang **Perencanaan**.
- Ruang **Bendahara** berada tepat di sebelah timur ruang Perencanaan.
- Ruang **Kepegawaian** tidak bersebelahan dengan ruang Humas.

Unit kerja yang menempati ruang **nomor 3 dan nomor 4** secara berturut-turut adalah...',
                'a'     => 'Kepegawaian dan Arsip',
                'b'     => 'Humas dan Arsip',
                'c'     => 'Arsip dan Kepegawaian',
                'd'     => 'Arsip dan Perencanaan',
                'e'     => 'Perencanaan dan Bendahara',
                'exp'   => 'Langkah pemetaan dari barat ke timur (1 sampai 6):
1) Layanan = 1.
2) Humas bersebelahan dengan Layanan $\implies$ Humas = 2.
3) Tepat dua ruang antara Humas (2) dan Perencanaan $\implies$ Perencanaan = 5 (dipisahkan ruang 3 dan 4).
4) Bendahara tepat di sebelah timur Perencanaan (5) $\implies$ Bendahara = 6.
5) Sisa ruang 3 dan 4 untuk Arsip dan Kepegawaian. Karena Kepegawaian tidak boleh bersebelahan dengan Humas (2), maka Kepegawaian = 4 dan Arsip = 3.
Urutan lengkap: **1: Layanan, 2: Humas, 3: Arsip, 4: Kepegawaian, 5: Perencanaan, 6: Bendahara**. Jadi ruang 3 dan 4 adalah **Arsip dan Kepegawaian**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU8-011', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Urutan Peringkat Seleksi',
                'q'     => 'Lima kandidat seleksi jabatan fungsional — **Dina, Eka, Fajar, Gita, dan Hadi** — memperoleh skor berbeda sehingga menempati peringkat **1 (tertinggi) hingga 5 (terendah)** dengan syarat:
- Gita berada tepat **dua peringkat di atas** Fajar.
- Hadi berada **tepat di bawah** Dina.
- Eka berada di antara Gita dan Fajar.
- Dina tidak menempati peringkat ke-4.

Kandidat yang menempati **peringkat ke-2 dan peringkat ke-4** secara berturut-turut adalah...',
                'a'     => 'Gita dan Fajar',
                'b'     => 'Hadi dan Eka',
                'c'     => 'Dina dan Eka',
                'd'     => 'Hadi dan Gita',
                'e'     => 'Eka dan Fajar',
                'exp'   => 'Analisis blok urutan:
1) Gita tepat 2 peringkat di atas Fajar dan Eka di antara keduanya membentuk blok berurutan 3 orang: **(Gita – Eka – Fajar)**.
2) Hadi tepat di bawah Dina membentuk blok berurutan 2 orang: **(Dina – Hadi)**.
3) Terdapat dua kemungkinan penempatan kedua blok pada 5 peringkat:
   - Kemungkinan I: Dina(1), Hadi(2), Gita(3), Eka(4), Fajar(5)
   - Kemungkinan II: Gita(1), Eka(2), Fajar(3), Dina(4), Hadi(5)
4) Karena **Dina tidak menempati peringkat ke-4**, Kemungkinan II gugur.
Urutan tunggal yang valid: **1: Dina, 2: Hadi, 3: Gita, 4: Eka, 5: Fajar**. Maka peringkat ke-2 dan ke-4 adalah **Hadi dan Eka**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU8-012', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analitis — Alokasi Anggaran Program',
                'q'     => 'Pemerintah daerah mengalokasikan total anggaran **Rp110 miliar** untuk empat program prioritas: **Kesehatan, Pendidikan, Infrastruktur, dan Sosial** dengan ketentuan berikut:
- Alokasi **Pendidikan** Rp10 miliar lebih besar daripada alokasi **Kesehatan**.
- Alokasi **Infrastruktur** tepat setengah dari gabungan alokasi Pendidikan dan Kesehatan.
- Alokasi **Sosial** Rp5 miliar lebih kecil daripada alokasi **Kesehatan**.

Program yang memperoleh alokasi anggaran **terbesar kedua** beserta besarannya adalah...',
                'a'     => 'Pendidikan sebesar Rp35 miliar',
                'b'     => 'Kesehatan sebesar Rp25 miliar',
                'c'     => 'Sosial sebesar Rp20 miliar',
                'd'     => 'Infrastruktur sebesar Rp30 miliar',
                'e'     => 'Kesehatan sebesar Rp30 miliar',
                'exp'   => 'Misalkan Kesehatan = $K$ (dalam miliar rupiah):
- Pendidikan: $P = K + 10$
- Infrastruktur: $I = \frac{1}{2}(P + K) = \frac{1}{2}(2K + 10) = K + 5$
- Sosial: $S = K - 5$
Total: $K + (K + 10) + (K + 5) + (K - 5) = 110 \implies 4K + 10 = 110 \implies 4K = 100 \implies K = 25$.
Diperoleh: Pendidikan = Rp35 miliar, **Infrastruktur = Rp30 miliar**, Kesehatan = Rp25 miliar, Sosial = Rp20 miliar.
Alokasi terbesar kedua adalah **Infrastruktur sebesar Rp30 miliar**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU8-013', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Penjadwalan Piket Mingguan',
                'q'     => 'Lima petugas loket — **Rani, Sinta, Tono, Umar, dan Wati** — masing-masing bertugas piket tepat satu hari dari **Senin sampai Jumat** dengan ketentuan:
- **Tono** bertugas pada hari **Rabu**.
- **Rani** bertugas **dua hari sebelum** Umar.
- **Sinta** tidak bertugas pada hari Senin dan tidak bersebelahan dengan hari tugas Tono.

Petugas yang melaksanakan piket pada hari **Senin dan Kamis** secara berturut-turut adalah...',
                'a'     => 'Wati dan Umar',
                'b'     => 'Rani dan Umar',
                'c'     => 'Wati dan Sinta',
                'd'     => 'Umar dan Rani',
                'e'     => 'Sinta dan Wati',
                'exp'   => 'Penentuan jadwal (1=Senin, 2=Selasa, 3=Rabu, 4=Kamis, 5=Jumat):
1) Tono = Rabu (3).
2) Sinta bukan Senin (1) dan tidak bersebelahan dengan Rabu (bukan Selasa/2 dan bukan Kamis/4) $\implies$ **Sinta = Jumat (5)**.
3) Sisa hari: Senin (1), Selasa (2), Kamis (4). Agar Rani dua hari sebelum Umar ($U - R = 2$), satu-satunya pasangan yang memenuhi adalah **Rani = Selasa (2)** dan **Umar = Kamis (4)**.
4) Hari tersisa: **Wati = Senin (1)**.
Jadi petugas hari Senin dan Kamis adalah **Wati dan Umar**.',
            ],

            // === NUMERIK BERHITUNG (5 soal: TIU8-014..018) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU8-014', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik — Operasi Akar Kuadrat',
                'q'     => 'Nilai dari $\dfrac{\sqrt{1.296} + \sqrt{576}}{\sqrt{225} - \sqrt{81}}$ adalah...',
                'a'     => '$6$',
                'b'     => '$7$',
                'c'     => '$8$',
                'd'     => '$9$',
                'e'     => '$10$',
                'exp'   => 'Hitung masing-masing akar kuadrat:
- $\sqrt{1.296} = 36$ (karena $36^2 = 1.296$)
- $\sqrt{576} = 24$ (karena $24^2 = 576$)
- $\sqrt{225} = 15$ dan $\sqrt{81} = 9$
Maka: $\dfrac{36 + 24}{15 - 9} = \dfrac{60}{6} = \mathbf{10}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU8-015', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik — Persen, Pecahan, dan Desimal',
                'q'     => 'Hasil dari $37{,}5\% \times \dfrac{4}{5} + 0{,}45 \div \dfrac{9}{20}$ adalah...',
                'a'     => '$0{,}9$',
                'b'     => '$1{,}15$',
                'c'     => '$1{,}3$',
                'd'     => '$1{,}45$',
                'e'     => '$1{,}6$',
                'exp'   => 'Ubah ke bentuk pecahan istimewa:
- $37{,}5\% = \dfrac{3}{8}$, sehingga $\dfrac{3}{8} \times \dfrac{4}{5} = \dfrac{12}{40} = \dfrac{3}{10} = 0{,}3$.
- $0{,}45 \div \dfrac{9}{20} = \dfrac{45}{100} \times \dfrac{20}{9} = \dfrac{9}{20} \times \dfrac{20}{9} = 1$.
Jumlahkan keduanya: $0{,}3 + 1 = \mathbf{1{,}3}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU8-016', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik — Identitas Aljabar Selisih Kuadrat',
                'q'     => 'Hasil dari $\dfrac{68^2 - 32^2}{68 - 32} - \dfrac{45^2 - 35^2}{45 + 35}$ adalah...',
                'a'     => '$80$',
                'b'     => '$90$',
                'c'     => '$95$',
                'd'     => '$100$',
                'e'     => '$110$',
                'exp'   => 'Gunakan sifat selisih kuadrat $a^2 - b^2 = (a - b)(a + b)$:
- $\dfrac{68^2 - 32^2}{68 - 32} = 68 + 32 = 100$.
- $\dfrac{45^2 - 35^2}{45 + 35} = 45 - 35 = 10$.
Hasil akhir: $100 - 10 = \mathbf{90}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU8-017', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik — Sistem Persamaan Linear Dua Variabel',
                'q'     => 'Diketahui sistem persamaan linear dua variabel $3x + 4y = 43$ dan $5x - 2y = 11$. Nilai dari $4x + 3y$ adalah...',
                'a'     => '$35$',
                'b'     => '$37$',
                'c'     => '$39$',
                'd'     => '$41$',
                'e'     => '$43$',
                'exp'   => 'Eliminasi variabel $y$: kalikan persamaan kedua dengan $2$ menjadi $10x - 4y = 22$.
Jumlahkan dengan persamaan pertama:
$(3x + 4y) + (10x - 4y) = 43 + 22 \implies 13x = 65 \implies x = 5$.
Substitusi $x = 5$ ke $3x + 4y = 43$:
$15 + 4y = 43 \implies 4y = 28 \implies y = 7$.
Maka $4x + 3y = 4(5) + 3(7) = 20 + 21 = \mathbf{41}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU8-018', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik — Operasi Persen dan Pecahan',
                'q'     => 'Jika $24\%$ dari suatu bilangan $M$ adalah $36$, maka nilai dari $\dfrac{2}{5}M - 15\%\text{ dari }M$ adalah...',
                'a'     => '$37{,}5$',
                'b'     => '$42{,}5$',
                'c'     => '$45$',
                'd'     => '$52{,}5$',
                'e'     => '$60$',
                'exp'   => 'Cari nilai $M$ terlebih dahulu:
$0{,}24M = 36 \implies M = \dfrac{36}{0{,}24} = \dfrac{3.600}{24} = 150$.
Perhatikan bahwa $\dfrac{2}{5}M = 40\%M$, sehingga:
$40\%M - 15\%M = 25\%M = \dfrac{1}{4} \times 150 = \mathbf{37{,}5}$.',
            ],

            // === NUMERIK DERET (5 soal: TIU8-019..023) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU8-019', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Pola Bilangan Prima',
                'q'     => 'Dua bilangan berikutnya dari deret $4,\ 6,\ 9,\ 14,\ 21,\ 32,\ \dots,\ \dots$ adalah...',
                'a'     => '$43,\ 58$',
                'b'     => '$44,\ 60$',
                'c'     => '$45,\ 62$',
                'd'     => '$46,\ 63$',
                'e'     => '$47,\ 64$',
                'exp'   => 'Selisih antarsuku membentuk barisan **bilangan prima berurutan**:
$+2,\ +3,\ +5,\ +7,\ +11,\ \dots$
Bilangan prima berikutnya adalah $+13$ dan $+17$:
- $32 + 13 = \mathbf{45}$
- $45 + 17 = \mathbf{62}$',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU8-020', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Deret Bertingkat Dua',
                'q'     => 'Bilangan yang tepat untuk melanjutkan deret $3,\ 8,\ 17,\ 30,\ 47,\ 68,\ \dots$ adalah...',
                'a'     => '$89$',
                'b'     => '$93$',
                'c'     => '$95$',
                'd'     => '$97$',
                'e'     => '$101$',
                'exp'   => 'Cari selisih tingkat pertama:
$8-3 = +5$, $17-8 = +9$, $30-17 = +13$, $47-30 = +17$, $68-47 = +21$.
Selisih tingkat kedua selalu tetap yaitu **$+4$**.
Maka selisih berikutnya $= 21 + 4 = +25$, sehingga suku selanjutnya $= 68 + 25 = \mathbf{93}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU8-021', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Mundur Berpola',
                'q'     => 'Huruf yang tepat untuk melengkapi deret berikut adalah: **Y, X, V, S, O, J, ...**',
                'a'     => 'B',
                'b'     => 'C',
                'c'     => 'E',
                'd'     => 'F',
                'e'     => 'D',
                'exp'   => 'Konversi ke urutan abjad (A=1 hingga Z=26):
$\text{Y}(25),\ \text{X}(24),\ \text{V}(22),\ \text{S}(19),\ \text{O}(15),\ \text{J}(10)$.
Pola selisih mundur bertambah 1 tiap langkah: $-1,\ -2,\ -3,\ -4,\ -5$.
Langkah berikutnya adalah $-6$: $10 - 6 = 4$, yaitu huruf **D**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU8-022', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Deret Larik Ganda',
                'q'     => 'Dua bilangan berikutnya dari deret $80,\ 12,\ 72,\ 24,\ 64,\ 48,\ 56,\ 96,\ \dots,\ \dots$ adalah...',
                'a'     => '$48,\ 192$',
                'b'     => '$48,\ 144$',
                'c'     => '$46,\ 192$',
                'd'     => '$50,\ 180$',
                'e'     => '$44,\ 192$',
                'exp'   => 'Deret terdiri atas 2 larik berselang-seling:
- Larik ganjil (pola $-8$): $80,\ 72,\ 64,\ 56 \to 56 - 8 = \mathbf{48}$.
- Larik genap (pola $\times 2$): $12,\ 24,\ 48,\ 96 \to 96 \times 2 = \mathbf{192}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU8-023', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Pola Operasi Campuran',
                'q'     => 'Bilangan berikutnya dari deret $5,\ 7,\ 11,\ 19,\ 35,\ 67,\ \dots$ adalah...',
                'a'     => '$121$',
                'b'     => '$125$',
                'c'     => '$129$',
                'd'     => '$131$',
                'e'     => '$135$',
                'exp'   => 'Pola operasi tiap suku adalah $\times 2 - 3$ (atau selisihnya berlipat dua: $+2,\ +4,\ +8,\ +16,\ +32,\ +64$):
$67 \times 2 - 3 = 134 - 3 = \mathbf{131}$ (sama dengan $67 + 64 = 131$).',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal: TIU8-024..027) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU8-024', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Perbandingan — Efisiensi Mesin Cetak',
                'q'     => 'Mesin cetak A mampu mencetak $180$ lembar dokumen dalam $12$ menit, sedangkan Mesin cetak B mampu mencetak $280$ lembar dokumen dalam $20$ menit. Bandingkan kuantitas $P$ dan $Q$:
- $P$ = waktu (menit) yang dibutuhkan Mesin A untuk mencetak $450$ lembar
- $Q$ = waktu (menit) yang dibutuhkan Mesin B untuk mencetak $448$ lembar

Hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Informasi yang diberikan tidak cukup untuk memutuskan hubungan $P$ dan $Q$',
                'exp'   => 'Hitung kecepatan masing-masing mesin:
- Mesin A: $\dfrac{180}{12} = 15$ lembar/menit $\implies P = \dfrac{450}{15} = 30$ menit.
- Mesin B: $\dfrac{280}{20} = 14$ lembar/menit $\implies Q = \dfrac{448}{14} = 32$ menit.
Karena $30 < 32$, maka **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU8-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Perbandingan — Pajak PPN & Diskon',
                'q'     => 'Sebuah unit kerja akan membeli proyektor dengan harga dasar Rp5.000.000 dari dua pilihan skema pembayaran:
- $P$ = total bayar di Toko X yang memberi **diskon $10\%$ terlebih dahulu**, lalu mengenakan **PPN $11\%$** dari harga setelah diskon.
- $Q$ = total bayar di Toko Y yang mengenakan **PPN $11\%$ terlebih dahulu**, lalu memberi **diskon $10\%$** dari harga setelah pajak.

Hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P - Q = \text{Rp}55.000$',
                'e'     => 'Hubungan antara $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Berdasarkan sifat komutatif perkalian:
- $P = 5.000.000 \times (1 - 0{,}10) \times (1 + 0{,}11) = 4.500.000 \times 1{,}11 = \text{Rp}4.995.000$.
- $Q = 5.000.000 \times (1 + 0{,}11) \times (1 - 0{,}10) = 5.550.000 \times 0{,}90 = \text{Rp}4.995.000$.
Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU8-026', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Perbandingan — Pertidaksamaan Kuadrat',
                'q'     => 'Diketahui $-3 < x < 2$ dan $y = 4$. Jika $P = x^2$ dan $Q = y$, manakah hubungan yang **pasti benar** antara $P$ dan $Q$?',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P + Q < 4$',
                'e'     => 'Hubungan antara $P$ dan $Q$ tidak dapat ditentukan berdasarkan informasi yang diberikan',
                'exp'   => 'Uji beberapa nilai $x$ yang memenuhi $-3 < x < 2$:
- Jika $x = 0$, maka $P = 0^2 = 0 < Q = 4$.
- Jika $x = -2$, maka $P = (-2)^2 = 4 = Q = 4$.
- Jika $x = -2{,}5$, maka $P = (-2{,}5)^2 = 6{,}25 > Q = 4$.
Karena nilai $P$ bisa lebih kecil, sama dengan, atau lebih besar daripada $Q$, maka **hubungan $P$ dan $Q$ tidak dapat ditentukan**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU8-027', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Perbandingan — Pertidaksamaan Pecahan Positif',
                'q'     => 'Diketahui bilangan real $a$ dan $b$ memenuhi $a > b > 0$. Bandingkan dua kuantitas berikut:
- $P = \dfrac{a + b}{b}$
- $Q = \dfrac{a + b}{a}$

Hubungan yang selalu benar antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Karena $a > b > 0$, maka pembilang $(a + b)$ bernilai positif dan sama pada keduanya, sementara penyebut $b < a$. Pada pecahan positif berpenyebut lebih kecil, nilainya lebih besar.
Atau uraikan: $P = \dfrac{a}{b} + 1 > 2$ (karena $\dfrac{a}{b} > 1$), sedangkan $Q = 1 + \dfrac{b}{a} < 2$ (karena $\dfrac{b}{a} < 1$). Maka selalu berlaku **$P > Q$**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal: TIU8-028..031) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU8-028', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Cerita — Tabungan Bunga Tunggal',
                'q'     => 'Bu Ratna menyimpan dana sebesar **Rp8.000.000** di koperasi pegawai dengan suku **bunga tunggal $9\%$ per tahun**. Setelah beberapa bulan, jumlah tabungan Bu Ratna menjadi **Rp8.480.000**. Lama Bu Ratna menabung adalah...',
                'a'     => '5 bulan',
                'b'     => '6 bulan',
                'c'     => '7 bulan',
                'd'     => '8 bulan',
                'e'     => '9 bulan',
                'exp'   => 'Besar bunga yang diperoleh $= 8.480.000 - 8.000.000 = \text{Rp}480.000$.
Gunakan rumus bunga tunggal $B = M \times r \times \dfrac{n}{12}$:
$480.000 = 8.000.000 \times \dfrac{9}{100} \times \dfrac{n}{12}$
$480.000 = 720.000 \times \dfrac{n}{12} = 60.000n \implies n = \dfrac{480.000}{60.000} = \mathbf{8\text{ bulan}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU8-029', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Cerita — Campuran Larutan',
                'q'     => 'Sebuah laboratorium kesehatan mencampurkan **12 liter** larutan disinfektan berkadar alkohol **$40\%$** dengan **8 liter** larutan disinfektan berkadar alkohol **$65\%$**. Kadar alkohol dalam larutan campuran yang dihasilkan adalah...',
                'a'     => '$48\%$',
                'b'     => '$50\%$',
                'c'     => '$52{,}5\%$',
                'd'     => '$55\%$',
                'e'     => '$57{,}5\%$',
                'exp'   => 'Hitung total alkohol murni dalam campuran:
- Larutan 1: $40\% \times 12 = 4{,}8$ liter.
- Larutan 2: $65\% \times 8 = 5{,}2$ liter.
Total alkohol murni $= 4{,}8 + 5{,}2 = 10$ liter dalam total volume $12 + 8 = 20$ liter.
Kadar campuran $= \dfrac{10}{20} \times 100\% = \mathbf{50\%}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU8-030', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Cerita — Kerja Bergantian',
                'q'     => 'Petugas A dapat menyelesaikan verifikasi satu bundel berkas bantuan sosial sendirian dalam **8 jam**, sedangkan Petugas B dapat menyelesaikannya sendirian dalam **12 jam**. Jika keduanya bekerja secara **bergantian setiap 1 jam** dimulai dari Petugas A pada jam pertama, lalu Petugas B pada jam kedua, dan seterusnya, total waktu hingga seluruh berkas tuntas diverifikasi adalah...',
                'a'     => '8 jam 30 menit',
                'b'     => '9 jam',
                'c'     => '9 jam 30 menit',
                'd'     => '10 jam',
                'e'     => '10 jam 30 menit',
                'exp'   => 'Misalkan total pekerjaan $= \text{KPK}(8, 12) = 24$ unit:
- Laju A $= 24 \div 8 = 3$ unit/jam; Laju B $= 24 \div 12 = 2$ unit/jam.
- Dalam 1 siklus (2 jam: A lalu B) terselesaikan $3 + 2 = 5$ unit.
- Dalam 4 siklus ($8$ jam) terselesaikan $4 \times 5 = 20$ unit, sisa $4$ unit.
- Jam ke-9 (giliran A) menyelesaikan $3$ unit $\implies$ total $23$ unit, sisa $1$ unit.
- Jam ke-10 (giliran B, laju $2$ unit/jam) menyelesaikan sisa $1$ unit dalam $\dfrac{1}{2}$ jam $= 30$ menit.
Total waktu $= \mathbf{9\text{ jam }30\text{ menit}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU8-031', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Cerita — Permutasi Bersyarat',
                'q'     => 'Lima pimpinan instansi — termasuk **Kepala Dinas** dan **Sekretaris Dinas** — akan duduk berjajar pada 5 kursi di panggung utama untuk sesi foto resmi. Jika Kepala Dinas dan Sekretaris Dinas **harus selalu duduk berdampingan**, banyak susunan posisi duduk berbeda yang mungkin adalah...',
                'a'     => '12 susunan',
                'b'     => '24 susunan',
                'c'     => '36 susunan',
                'd'     => '40 susunan',
                'e'     => '48 susunan',
                'exp'   => 'Gabungkan (Kepala Dinas, Sekretaris Dinas) menjadi **1 blok**.
1) Banyak objek yang diatur berjajar $= 1\text{ blok} + 3\text{ pimpinan lain} = 4$ objek $\implies 4! = 24$ cara.
2) Di dalam blok, Kepala Dinas dan Sekretaris Dinas dapat bertukar posisi $\implies 2! = 2$ cara.
Total susunan $= 4! \times 2! = 24 \times 2 = \mathbf{48\text{ susunan}}$.',
            ],

            // === FIGURAL SVG (4 soal: TIU8-032..035) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU8-032', 'diff' => 'sulit', 'ans' => 'B', 'svg' => $svgDualClock,
                'ref'   => 'TIU Figural — Serial Rotasi Jarum Ganda',
                'q'     => 'Perhatikan seri tiga gambar jam di atas yang memiliki **jarum panjang biru** dan **jarum pendek merah**. Berdasarkan pola rotasi kedua jarum tersebut, posisi yang tepat pada kotak ke-4 (?) adalah...',
                'a'     => 'Jarum panjang biru menunjuk ke atas (pukul 12) dan jarum pendek merah menunjuk ke kiri (pukul 9)',
                'b'     => 'Jarum panjang biru menunjuk ke kiri (pukul 9) dan jarum pendek merah menunjuk ke atas (pukul 12)',
                'c'     => 'Jarum panjang biru menunjuk ke kiri (pukul 9) dan jarum pendek merah menunjuk ke bawah (pukul 6)',
                'd'     => 'Jarum panjang biru menunjuk ke kanan (pukul 3) dan jarum pendek merah menunjuk ke atas (pukul 12)',
                'e'     => 'Jarum panjang biru menunjuk ke bawah (pukul 6) dan jarum pendek merah menunjuk ke kiri (pukul 9)',
                'exp'   => 'Terdapat dua aturan rotasi simultan yang berlawanan arah:
1) **Jarum panjang biru** berputar $90^\circ$ **searah jarum jam**: Atas (12) $\to$ Kanan (3) $\to$ Bawah (6) $\to$ **Kiri (9)**.
2) **Jarum pendek merah** berputar $90^\circ$ **berlawanan arah jarum jam**: Kiri (9) $\to$ Bawah (6) $\to$ Kanan (3) $\to$ **Atas (12)**.
Maka pada kotak ke-4, jarum panjang biru menunjuk ke **kiri (pukul 9)** dan jarum pendek merah menunjuk ke **atas (pukul 12)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU8-033', 'diff' => 'mudah', 'ans' => 'D', 'svg' => $svgQuadrantFill,
                'ref'   => 'TIU Figural — Seri Pengisian Kuadran Lingkaran',
                'q'     => 'Perhatikan pola pengisian arsir kuadran lingkaran dari kotak 1 hingga kotak 3 pada gambar di atas ($1/4 \to 2/4 \to 3/4$). Gambar yang tepat untuk mengisi kotak ke-4 (?) adalah...',
                'a'     => '1/4 lingkaran terarsir pada kuadran kiri atas saja',
                'b'     => '2/4 lingkaran terarsir pada sisi kiri saja',
                'c'     => '3/4 lingkaran terarsir dengan kuadran kanan atas kosong',
                'd'     => '4/4 lingkaran (seluruh empat kuadran lingkaran) terarsir penuh',
                'e'     => 'Lingkaran kosong tanpa ada kuadran yang terarsir',
                'exp'   => 'Setiap langkah, arsiran biru bertambah **1 kuadran ($+1/4$ lingkaran)** searah jarum jam:
- Kotak 1: $1/4$ (kanan atas)
- Kotak 2: $2/4$ (kanan atas + kanan bawah)
- Kotak 3: $3/4$ (kanan atas + kanan bawah + kiri bawah)
- Kotak 4: $3/4 + 1/4 = \mathbf{4/4}$ (seluruh empat kuadran lingkaran terarsir penuh).',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU8-034', 'diff' => 'sedang', 'ans' => 'C', 'svg' => $svgSymmetryOdd,
                'ref'   => 'TIU Figural — Ketidaksamaan Pola Simetri Sumbu',
                'q'     => 'Perhatikan lima bangun datar berlabel A sampai E pada gambar di atas. Ditinjau dari kepemilikan **sumbu simetri (simetri lipat)**, manakah satu gambar yang **berbeda** dari keempat gambar lainnya?',
                'a'     => 'Gambar A (Segitiga sama kaki)',
                'b'     => 'Gambar B (Persegi panjang)',
                'c'     => 'Gambar C (Jajar genjang miring)',
                'd'     => 'Gambar D (Trapesium sama kaki)',
                'e'     => 'Gambar E (Belah ketupat)',
                'exp'   => 'Gambar A (segitiga sama kaki, 1 sumbu), B (persegi panjang, 2 sumbu), D (trapesium sama kaki, 1 sumbu), dan E (belah ketupat, 2 sumbu) semuanya **memiliki sumbu simetri lipat**. Sebaliknya, **Gambar C (jajar genjang miring/tak beraturan)** sama sekali **tidak memiliki sumbu simetri lipat** (0 sumbu simetri).',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU8-035', 'diff' => 'sedang', 'ans' => 'A', 'svg' => $svgInvertAnalogy,
                'ref'   => 'TIU Figural — Analogi Pembalikan Warna Gelap-Terang',
                'q'     => 'Perhatikan analogi gambar di atas: **lingkaran besar gelap berisi persegi kecil putih** berubah menjadi **lingkaran besar putih (bergaris tepi gelap) berisi persegi kecil gelap**. Dengan aturan transformasi yang sama, **segitiga besar gelap berisi lingkaran kecil putih** berubah menjadi...',
                'a'     => 'Segitiga besar putih (bergaris tepi gelap) berisi lingkaran kecil gelap di tengahnya',
                'b'     => 'Lingkaran besar putih (bergaris tepi gelap) berisi segitiga kecil gelap di tengahnya',
                'c'     => 'Segitiga besar gelap berisi lingkaran kecil gelap di tengahnya',
                'd'     => 'Segitiga besar putih (bergaris tepi gelap) berisi persegi kecil gelap di tengahnya',
                'e'     => 'Segitiga besar gelap berisi persegi kecil putih di tengahnya',
                'exp'   => 'Aturan analogi adalah **pembalikan warna gelap–terang (*color inversion*)** tanpa mengubah bentuk maupun posisi bangun luar dan dalam: bangun luar gelap menjadi putih bergaris tepi gelap, dan bangun dalam putih menjadi gelap. Maka segitiga besar gelap berisi lingkaran kecil putih menjadi **segitiga besar putih (bergaris tepi gelap) berisi lingkaran kecil gelap**.',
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
