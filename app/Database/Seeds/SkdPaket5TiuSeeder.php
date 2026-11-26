<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket5TiuSeeder extends Seeder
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

        // 4 Custom Brand-New SVG Figural Graphics for Paket 5
        // 1. Dual Dot Shift in Square: Blue CW (TL->TR->BR->BL), Red CCW (BL->BR->TR->TL)
        $svgDualDotSquare = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Blue TL (34,34), Red BL (34,76)
            . '<rect x="18" y="18" width="74" height="74" rx="4" fill="#fff"/>'
            . '<line x1="55" y1="18" x2="55" y2="92" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<line x1="18" y1="55" x2="92" y2="55" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<circle cx="36" cy="36" r="8" fill="#2563eb" stroke="none"/>'
            . '<circle cx="36" cy="74" r="8" fill="#dc2626" stroke="none"/>'
            // Box 2: Blue TR (174,36), Red BR (174,74)
            . '<rect x="118" y="18" width="74" height="74" rx="4" fill="#fff"/>'
            . '<line x1="155" y1="18" x2="155" y2="92" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<line x1="118" y1="55" x2="192" y2="55" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<circle cx="174" cy="36" r="8" fill="#2563eb" stroke="none"/>'
            . '<circle cx="174" cy="74" r="8" fill="#dc2626" stroke="none"/>'
            // Box 3: Blue BR (274,74), Red TR (274,36)
            . '<rect x="218" y="18" width="74" height="74" rx="4" fill="#fff"/>'
            . '<line x1="255" y1="18" x2="255" y2="92" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<line x1="218" y1="55" x2="292" y2="55" stroke="#e2e8f0" stroke-width="1.5"/>'
            . '<circle cx="274" cy="74" r="8" fill="#2563eb" stroke="none"/>'
            . '<circle cx="274" cy="36" r="8" fill="#dc2626" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="4" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Circle Diameter Addition Series: 1 diameter (2 sectors) -> 2 diameters (4 sectors) -> 3 diameters (6 sectors) -> ? (4 diameters / 8 sectors)
        $svgCircleLines = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: 1 diameter
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="55" cy="55" r="26" fill="#fef3c7"/>'
            . '<line x1="55" y1="29" x2="55" y2="81" stroke="#b45309" stroke-width="2.2"/>'
            // Box 2: 2 diameters
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="155" cy="55" r="26" fill="#fef3c7"/>'
            . '<line x1="155" y1="29" x2="155" y2="81" stroke="#b45309" stroke-width="2.2"/>'
            . '<line x1="129" y1="55" x2="181" y2="55" stroke="#b45309" stroke-width="2.2"/>'
            // Box 3: 3 diameters (60 deg each)
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="255" cy="55" r="26" fill="#fef3c7"/>'
            . '<line x1="255" y1="29" x2="255" y2="81" stroke="#b45309" stroke-width="2.2"/>'
            . '<line x1="232.5" y1="42" x2="277.5" y2="68" stroke="#b45309" stroke-width="2.2"/>'
            . '<line x1="232.5" y1="68" x2="277.5" y2="42" stroke="#b45309" stroke-width="2.2"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#fffbeb" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#b45309" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Odd-One-Out Arrow Angles: A=Up(0), B=Right(90), C=Diagonal 45 deg (Odd!), D=Down(180), E=Left(270)
        $svgOddArrowAngle = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // A: Up (0 deg)
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="rotate(0 52 50)">'
            . '<line x1="52" y1="68" x2="52" y2="42" stroke="#0f766e" stroke-width="4"/>'
            . '<polygon points="52,30 42,45 62,45" fill="#0f766e" stroke="none"/>'
            . '</g>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: Right (90 deg)
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="rotate(90 140 50)">'
            . '<line x1="140" y1="68" x2="140" y2="42" stroke="#0f766e" stroke-width="4"/>'
            . '<polygon points="140,30 130,45 150,45" fill="#0f766e" stroke="none"/>'
            . '</g>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: Diagonal 45 deg (Odd!)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="rotate(45 228 50)">'
            . '<line x1="228" y1="68" x2="228" y2="42" stroke="#0f766e" stroke-width="4"/>'
            . '<polygon points="228,30 218,45 238,45" fill="#0f766e" stroke="none"/>'
            . '</g>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: Down (180 deg)
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="rotate(180 316 50)">'
            . '<line x1="316" y1="68" x2="316" y2="42" stroke="#0f766e" stroke-width="4"/>'
            . '<polygon points="316,30 306,45 326,45" fill="#0f766e" stroke="none"/>'
            . '</g>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Left (270 deg)
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="rotate(270 404 50)">'
            . '<line x1="404" y1="68" x2="404" y2="42" stroke="#0f766e" stroke-width="4"/>'
            . '<polygon points="404,30 394,45 414,45" fill="#0f766e" stroke="none"/>'
            . '</g>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Figural Analogy (90 deg CW rotation + Blue -> Orange):
        // Blue Triangle Up -> Orange Triangle Right :: Blue Pentagon Down -> ? (Orange Pentagon Left)
        $svgRotateColorAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // 1: Blue Triangle pointing Up
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="54,29 31,75 77,75" fill="#2563eb"/>'
            . '<text x="105" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // 2: Orange Triangle pointing Right (90 deg CW)
            . '<rect x="122" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="188,55 142,32 142,78" fill="#f59e0b"/>'
            . '<text x="212" y="60" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // 3: Blue Pentagon pointing Down
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="256,33 296,33 296,57 276,79 256,57" fill="#2563eb"/>'
            . '<text x="327" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // 4: ?
            . '<rect x="346" y="15" width="80" height="80" rx="8" fill="#fffbeb" stroke-dasharray="5,4"/>'
            . '<text x="379" y="65" font-size="28" font-weight="bold" fill="#d97706" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 5 Questions
        $items = [
            // === VERBAL ANALOGI (4 soal) — Biologi, Geografi, Hukum ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU5-001', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analogi — Biologi (Organel & Fungsi)',
                'q'     => '**KLOROPLAS : FOTOSINTESIS** = **MITOKONDRIA : ...**',
                'a'     => 'Pembelahan sel',
                'b'     => 'Sintesis protein',
                'c'     => 'Respirasi seluler',
                'd'     => 'Pencernaan intraseluler',
                'e'     => 'Penyimpanan air',
                'exp'   => 'Hubungan organel sel dan fungsi utamanya: kloroplas berperan sebagai tempat **fotosintesis**, sedangkan mitokondria berperan sebagai tempat **respirasi seluler** penghasil energi (ATP).',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU5-002', 'diff' => 'mudah', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Geografi (Bentang Alam)',
                'q'     => '**TELUK : LAUT** = **TANJUNG : ...**',
                'a'     => 'Daratan',
                'b'     => 'Danau',
                'c'     => 'Palung',
                'd'     => 'Gletser',
                'e'     => 'Selat',
                'exp'   => 'Teluk adalah bagian **laut** yang menjorok ke arah darat, sebagaimana tanjung adalah bagian **daratan** yang menjorok ke arah laut.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU5-003', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Hukum & Kewenangan Peradilan',
                'q'     => '**KASASI : MAHKAMAH AGUNG** = **UJI MATERI UNDANG-UNDANG : ...**',
                'a'     => 'Komisi Yudisial',
                'b'     => 'Kejaksaan Agung',
                'c'     => 'Pengadilan Negeri',
                'd'     => 'Mahkamah Konstitusi',
                'e'     => 'Dewan Perwakilan Rakyat',
                'exp'   => 'Hubungan kewenangan peradilan: pemeriksaan kasasi merupakan wewenang **Mahkamah Agung**, sebagaimana pengujian undang-undang terhadap UUD 1945 (uji materi UU) merupakan wewenang **Mahkamah Konstitusi**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU5-004', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Biologi (Jaringan Pengangkut)',
                'q'     => '**XILEM : AIR** = **FLOEM : ...**',
                'a'     => 'Klorofil',
                'b'     => 'Hasil fotosintesis',
                'c'     => 'Karbon dioksida',
                'd'     => 'Oksigen',
                'e'     => 'Akar serabut',
                'exp'   => 'Jaringan xilem berfungsi mengangkut **air** dan mineral dari akar ke daun, sedangkan jaringan floem berfungsi mengedarkan **hasil fotosintesis** dari daun ke seluruh bagian tumbuhan.',
            ],

            // === VERBAL SILOGISME (5 soal) — Kuantor & Ekuivalensi Implikasi ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU5-005', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — Ekuivalensi Kontraposisi',
                'q'     => 'Pernyataan: *"Jika anggaran daerah disetujui tepat waktu, maka pembangunan jembatan dimulai bulan depan."*' . "\n\n" . 'Pernyataan yang **ekuivalen** secara logika dengan pernyataan tersebut adalah...',
                'a'     => 'Jika anggaran daerah tidak disetujui tepat waktu, maka pembangunan jembatan tidak dimulai bulan depan.',
                'b'     => 'Jika pembangunan jembatan dimulai bulan depan, maka anggaran daerah disetujui tepat waktu.',
                'c'     => 'Anggaran daerah disetujui tepat waktu dan pembangunan jembatan tidak dimulai bulan depan.',
                'd'     => 'Pembangunan jembatan dimulai bulan depan atau anggaran daerah disetujui tepat waktu.',
                'e'     => 'Jika pembangunan jembatan tidak dimulai bulan depan, maka anggaran daerah tidak disetujui tepat waktu.',
                'exp'   => 'Suatu implikasi $P \to Q$ selalu ekuivalen dengan kontraposisinya $\neg Q \to \neg P$. Jadi ekuivalennya adalah: *"Jika pembangunan jembatan tidak dimulai bulan depan, maka anggaran daerah tidak disetujui tepat waktu."*',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU5-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — Kuantor Universal & Eksistensial',
                'q'     => 'Premis 1: Semua berkas yang lulus verifikasi administrasi berstempel digital resmi.' . "\n" . 'Premis 2: Sebagian proposal hibah yang masuk hari ini tidak berstempel digital resmi.' . "\n\n" . 'Kesimpulan yang paling tepat adalah...',
                'a'     => 'Sebagian proposal hibah yang masuk hari ini tidak lulus verifikasi administrasi.',
                'b'     => 'Semua proposal hibah yang masuk hari ini lulus verifikasi administrasi.',
                'c'     => 'Sebagian berkas yang lulus verifikasi administrasi tidak berstempel digital resmi.',
                'd'     => 'Semua proposal hibah yang masuk hari ini tidak berstempel digital resmi.',
                'e'     => 'Semua yang berstempel digital resmi adalah proposal hibah.',
                'exp'   => 'Karena setiap berkas lulus verifikasi pasti berstempel digital ($V \to S$), maka proposal hibah yang **tidak** berstempel digital ($\neg S$) pasti **tidak lulus verifikasi administrasi** ($\neg V$). Karena hanya *sebagian* proposal, kesimpulannya: **sebagian proposal hibah yang masuk hari ini tidak lulus verifikasi administrasi**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU5-007', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — Negasi Implikasi Majemuk',
                'q'     => 'Ingkaran (negasi) dari pernyataan: *"Jika seorang pelamar memiliki sertifikat kompetensi dan lulus tes substansi, maka ia lolos seleksi tahap akhir"* adalah...',
                'a'     => 'Jika seorang pelamar tidak memiliki sertifikat kompetensi atau tidak lulus tes substansi, maka ia tidak lolos seleksi tahap akhir.',
                'b'     => 'Seorang pelamar tidak memiliki sertifikat kompetensi, tetapi ia lolos seleksi tahap akhir.',
                'c'     => 'Seorang pelamar memiliki sertifikat kompetensi dan lulus tes substansi, tetapi ia tidak lolos seleksi tahap akhir.',
                'd'     => 'Jika seorang pelamar tidak lolos seleksi tahap akhir, maka ia tidak lulus tes substansi.',
                'e'     => 'Seorang pelamar memiliki sertifikat kompetensi atau tidak lulus tes substansi, dan ia lolos seleksi tahap akhir.',
                'exp'   => 'Ingkaran dari implikasi $(P \land Q) \to R$ adalah $(P \land Q) \land \neg R$. Jadi negasinya: **Seorang pelamar memiliki sertifikat kompetensi dan lulus tes substansi, tetapi ia tidak lolos seleksi tahap akhir**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU5-008', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Hipotetis & Modus Tollens',
                'q'     => 'Premis 1: Jika curah hujan tinggi di hulu, maka debit sungai meningkat drastis.' . "\n" . 'Premis 2: Jika debit sungai meningkat drastis, maka pintu air bendungan dibuka seluruhnya.' . "\n" . 'Premis 3: Pintu air bendungan tidak dibuka seluruhnya.' . "\n\n" . 'Kesimpulan yang sah adalah...',
                'a'     => 'Debit sungai meningkat drastis meskipun pintu air tertutup.',
                'b'     => 'Curah hujan tinggi di hulu tetapi debit sungai tetap normal.',
                'c'     => 'Pintu air bendungan akan dibuka esok hari.',
                'd'     => 'Curah hujan tidak tinggi di hulu.',
                'e'     => 'Tidak ada curah hujan sama sekali di wilayah hilir.',
                'exp'   => 'Dari Premis 1 ($P \to Q$) dan Premis 2 ($Q \to R$) diperoleh $P \to R$. Dengan Premis 3 ($\neg R$), menurut **Modus Tollens** disimpulkan $\neg P$: **Curah hujan tidak tinggi di hulu**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU5-009', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Disjungtif',
                'q'     => 'Premis 1: Semua anggota tim inspektorat wajib menguasai audit keuangan atau audit kinerja.' . "\n" . 'Premis 2: Raka adalah anggota tim inspektorat yang tidak menguasai audit keuangan.' . "\n\n" . 'Kesimpulan yang pasti benar adalah...',
                'a'     => 'Raka bukan anggota tim inspektorat yang aktif.',
                'b'     => 'Raka wajib menguasai audit kinerja.',
                'c'     => 'Raka tidak menguasai audit kinerja maupun audit keuangan.',
                'd'     => 'Semua penguasa audit kinerja adalah rekan satu tim Raka.',
                'e'     => 'Sebagian anggota tim inspektorat tidak menguasai keduanya.',
                'exp'   => 'Karena Raka anggota tim inspektorat, berlaku $K \lor N$ (audit keuangan atau audit kinerja). Karena diketahui $\neg K$ (tidak menguasai audit keuangan), berdasarkan **silogisme disjungtif** pasti berlaku $N$: **Raka wajib menguasai audit kinerja**.',
            ],

            // === VERBAL ANALITIS (4 soal) — Penempatan Ruangan, Urutan Prestasi, Tim Audit, Jadwal Piket ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU5-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Penempatan Ruangan',
                'q'     => 'Lima unit kerja (Arsip, Bendahara, Humas, Kepegawaian, dan Perencanaan) menempati lima ruangan berderet bernomor 1 hingga 5 dari kiri ke kanan dengan ketentuan:' . "\n" . '1) Ruang Humas berada di salah satu ujung (ruang 1 atau ruang 5).' . "\n" . '2) Ruang Perencanaan berada tepat di sebelah kanan Ruang Bendahara.' . "\n" . '3) Ruang Arsip berada di ruang nomor 3.' . "\n" . '4) Ruang Kepegawaian berada tepat di sebelah kiri Ruang Humas.' . "\n\n" . 'Unit kerja yang menempati **ruang nomor 2** adalah...',
                'a'     => 'Bendahara',
                'b'     => 'Kepegawaian',
                'c'     => 'Perencanaan',
                'd'     => 'Humas',
                'e'     => 'Arsip',
                'exp'   => 'Ruang 3 = **Arsip**. Karena Kepegawaian tepat di sebelah kiri Humas dan Humas di ujung, Humas tidak mungkin di ruang 1; maka Humas = ruang 5 dan Kepegawaian = ruang 4. Sisa ruang 1 dan 2 diisi oleh Bendahara (1) dan Perencanaan tepat di kanannya (2). Urutan lengkap: 1-Bendahara, **2-Perencanaan**, 3-Arsip, 4-Kepegawaian, 5-Humas.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU5-011', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Urutan Prestasi',
                'q'     => 'Lima peserta diklat (Dina, Eko, Fajar, Gita, dan Hadi) memperoleh nilai ujian akhir yang seluruhnya berbeda (peringkat 1 tertinggi hingga peringkat 5 terendah):' . "\n" . '1) Nilai Gita lebih tinggi daripada Fajar, tetapi lebih rendah daripada Dina.' . "\n" . '2) Nilai Hadi lebih tinggi daripada Fajar, tetapi tidak lebih tinggi daripada Gita.' . "\n" . '3) Nilai Eko hanya lebih rendah daripada satu peserta lainnya.' . "\n\n" . 'Peserta yang menempati **peringkat ke-3** adalah...',
                'a'     => 'Gita',
                'b'     => 'Hadi',
                'c'     => 'Eko',
                'd'     => 'Dina',
                'e'     => 'Fajar',
                'exp'   => 'Dari syarat (1) dan (2) diperoleh urutan ketat empat peserta: $\text{Dina} > \text{Gita} > \text{Hadi} > \text{Fajar}$. Syarat (3) berarti **Eko berada di peringkat ke-2**. Karena hanya ada satu peserta di atas Eko dan Dina lebih tinggi dari ketiga peserta lain, maka Dina peringkat 1. Urutan akhir: 1-Dina, 2-Eko, **3-Gita**, 4-Hadi, 5-Fajar.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU5-012', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analitis — Pembentukan Tim Audit',
                'q'     => 'Akan dibentuk tim audit beranggotakan **3 orang** dari enam auditor (A, B, C, D, E, dan F) dengan ketentuan:' . "\n" . '1) Jika A dipilih, maka B juga harus dipilih.' . "\n" . '2) C dan D tidak boleh berada dalam tim yang sama.' . "\n" . '3) E wajib dipilih sebagai ketua tim.' . "\n" . '4) Jika B tidak dipilih, maka F harus dipilih.' . "\n\n" . 'Apabila **D dipilih** dan **B tidak dipilih**, maka susunan 3 anggota tim audit yang pasti terbentuk adalah...',
                'a'     => 'A, D, dan E',
                'b'     => 'C, D, dan E',
                'c'     => 'A, E, dan F',
                'd'     => 'C, E, dan F',
                'e'     => 'D, E, dan F',
                'exp'   => 'Diketahui D dipilih dan B tidak dipilih. Dari syarat (3), **E** wajib dipilih. Karena D dipilih, syarat (2) menggugurkan C. Karena B tidak dipilih, kontraposisi syarat (1) menggugurkan A, sedangkan syarat (4) mewajibkan **F** dipilih. Maka 3 anggota yang pasti terbentuk adalah **D, E, dan F**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU5-013', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Penjadwalan Piket',
                'q'     => 'Lima pegawai (Lia, Miko, Nanda, Oki, dan Putri) mendapat jadwal piket masing-masing tepat satu hari dari Senin hingga Jumat dengan ketentuan:' . "\n" . '1) Miko piket tepat satu hari sebelum Oki.' . "\n" . '2) Putri piket pada hari Rabu.' . "\n" . '3) Lia tidak piket pada hari Senin maupun Jumat.' . "\n" . '4) Nanda piket lebih awal daripada Lia.' . "\n\n" . 'Pegawai yang mendapat jadwal piket pada hari **Kamis** adalah...',
                'a'     => 'Lia',
                'b'     => 'Miko',
                'c'     => 'Nanda',
                'd'     => 'Oki',
                'e'     => 'Putri',
                'exp'   => 'Rabu = Putri. Pasangan berurutan (Miko, Oki) hanya dapat mengisi (Senin, Selasa) atau (Kamis, Jumat). Jika (Miko, Oki) = (Senin, Selasa), maka sisa Kamis & Jumat diisi Lia (Kamis, karena bukan Jumat) dan Nanda (Jumat) — ini melanggar syarat (4) bahwa Nanda lebih awal dari Lia. Maka (Miko, Oki) wajib di **(Kamis, Jumat)**, sehingga Nanda = Senin dan Lia = Selasa. Jadi hari Kamis adalah **Miko**.',
            ],

            // === NUMERIK BERHITUNG (5 soal) — Desimal/Pecahan, Aljabar, Akar, Selisih Kuadrat, Eksponen ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU5-014', 'diff' => 'mudah', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Operasi Pecahan & Desimal',
                'q'     => 'Hasil dari $3{,}75 \times \frac{4}{5} + 1{,}25 \div 0{,}25 - 2{,}5$ adalah...',
                'a'     => '$4{,}5$',
                'b'     => '$5{,}0$',
                'c'     => '$6{,}0$',
                'd'     => '$5{,}5$',
                'e'     => '$6{,}5$',
                'exp'   => 'Hitung operasi perkalian dan pembagian terlebih dahulu:' . "\n" . '$3{,}75 \times \frac{4}{5} = \frac{15}{4} \times \frac{4}{5} = 3$' . "\n" . '$1{,}25 \div 0{,}25 = 5$' . "\n" . 'Maka hasil akhirnya: $3 + 5 - 2{,}5 = \mathbf{5{,}5}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU5-015', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Identitas Aljabar',
                'q'     => 'Jika diketahui $a + b = 11$ dan $ab = 24$, maka nilai dari $a^2 + b^2 - ab$ adalah...',
                'a'     => '$37$',
                'b'     => '$49$',
                'c'     => '$61$',
                'd'     => '$73$',
                'e'     => '$97$',
                'exp'   => 'Gunakan identitas $(a + b)^2 = a^2 + 2ab + b^2$, sehingga:' . "\n" . '$a^2 + b^2 - ab = (a + b)^2 - 3ab = 11^2 - 3(24) = 121 - 72 = \mathbf{49}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU5-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Penyederhanaan Bentuk Akar',
                'q'     => 'Nilai dari $\sqrt{147} + \sqrt{75} - \sqrt{48} - \sqrt{27}$ adalah...',
                'a'     => '$5\sqrt{3}$',
                'b'     => '$4\sqrt{3}$',
                'c'     => '$6\sqrt{3}$',
                'd'     => '$7\sqrt{3}$',
                'e'     => '$3\sqrt{3}$',
                'exp'   => 'Sederhanakan tiap suku ke bentuk $\sqrt{3}$:' . "\n" . '$\sqrt{147} = 7\sqrt{3}$, $\sqrt{75} = 5\sqrt{3}$, $\sqrt{48} = 4\sqrt{3}$, $\sqrt{27} = 3\sqrt{3}$.' . "\n" . 'Jumlahkan koefisiennya: $(7 + 5 - 4 - 3)\sqrt{3} = \mathbf{5\sqrt{3}}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU5-017', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Faktorisasi Selisih Kuadrat',
                'q'     => 'Nilai dari $\frac{64^2 - 36^2}{64 - 36} + \frac{25^2 - 15^2}{25 + 15}$ adalah...',
                'a'     => '$90$',
                'b'     => '$100$',
                'c'     => '$120$',
                'd'     => '$140$',
                'e'     => '$110$',
                'exp'   => 'Gunakan sifat $x^2 - y^2 = (x - y)(x + y)$:' . "\n" . '$\frac{(64-36)(64+36)}{64-36} = 64 + 36 = 100$' . "\n" . '$\frac{(25-15)(25+15)}{25+15} = 25 - 15 = 10$' . "\n" . 'Total: $100 + 10 = \mathbf{110}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU5-018', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Persamaan Eksponen & Persentase',
                'q'     => 'Jika $2^{3x - 1} = 32$, maka nilai dari $40\%$ dari $(15x + 20)$ adalah...',
                'a'     => '$15$',
                'b'     => '$18$',
                'c'     => '$20$',
                'd'     => '$24$',
                'e'     => '$25$',
                'exp'   => 'Ubah $32 = 2^5$, sehingga $3x - 1 = 5 \implies 3x = 6 \implies x = 2$.' . "\n" . 'Substitusikan ke $15x + 20 = 15(2) + 20 = 50$.' . "\n" . 'Maka $40\% \times 50 = 0{,}4 \times 50 = \mathbf{20}$.',
            ],

            // === NUMERIK DERET (5 soal) — Fibonacci, Bertingkat, Campuran, Larik Ganda, Huruf Unik ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU5-019', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Pola Fibonacci',
                'q'     => 'Tentukan angka selanjutnya pada deret berikut:' . "\n" . '**2, 5, 7, 12, 19, 31, 50, ...**',
                'a'     => '79',
                'b'     => '81',
                'c'     => '83',
                'd'     => '85',
                'e'     => '89',
                'exp'   => 'Pola **Fibonacci**: setiap suku adalah jumlah dua suku tepat sebelumnya ($2+5=7$, $5+7=12$, $7+12=19$, $12+19=31$, $19+31=50$). Suku berikutnya: $31 + 50 = \mathbf{81}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU5-020', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Aritmetika Bertingkat Dua',
                'q'     => 'Bilangan yang tepat untuk melengkapi deret berikut adalah:' . "\n" . '**4, 7, 13, 22, 34, 49, ...**',
                'a'     => '61',
                'b'     => '64',
                'c'     => '65',
                'd'     => '67',
                'e'     => '70',
                'exp'   => 'Selisih antarsuku membentuk kelipatan 3: $+3, +6, +9, +12, +15$, sehingga selisih berikutnya adalah $+18$. Maka $49 + 18 = \mathbf{67}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU5-021', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Pola Perkalian/Geometri Selisih',
                'q'     => 'Angka yang tepat untuk melanjutkan deret berikut adalah:' . "\n" . '**5, 7, 11, 19, 35, 67, ...**',
                'a'     => '131',
                'b'     => '129',
                'c'     => '133',
                'd'     => '127',
                'e'     => '135',
                'exp'   => 'Pola dapat dilihat dengan dua cara identik: (1) aturan $\times 2 - 3$: $67 \times 2 - 3 = 131$; atau (2) selisih berlipat dua ($+2, +4, +8, +16, +32, +64$): $67 + 64 = \mathbf{131}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU5-022', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Dua Larik Berselang',
                'q'     => 'Dua bilangan yang tepat untuk melengkapi deret berikut secara berurutan adalah:' . "\n" . '**12, 48, 17, 42, 22, 36, 27, ..., ...**',
                'a'     => '32 dan 30',
                'b'     => '31 dan 32',
                'c'     => '28 dan 32',
                'd'     => '30 dan 34',
                'e'     => '30 dan 32',
                'exp'   => 'Deret terdiri dari dua larik berselang:' . "\n" . '• Larik ganjil ($+5$): $12, 17, 22, 27, \mathbf{32}$.' . "\n" . '• Larik genap ($-6$): $48, 42, 36, \mathbf{30}$.' . "\n" . 'Maka dua angka berikutnya secara berurutan adalah **30 dan 32**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU5-023', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Bertingkat',
                'q'     => 'Huruf yang tepat untuk melanjutkan seri berikut adalah:' . "\n" . '**B, C, E, H, L, Q, ...**',
                'a'     => 'U',
                'b'     => 'V',
                'c'     => 'W',
                'd'     => 'X',
                'e'     => 'Y',
                'exp'   => 'Ubah huruf menjadi posisi alfabet (A=1..Z=26): B(2), C(3), E(5), H(8), L(12), Q(17). Selisih posisi bertambah secara berurutan: $+1, +2, +3, +4, +5$, sehingga langkah berikutnya $+6$: $17 + 6 = 23$, yaitu huruf **W**.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) — Bunga Bank, Rasio, Geometri, Aljabar ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU5-024', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Perbandingan — Bunga Tunggal',
                'q'     => 'Dita menyimpan uang sebesar Rp6.000.000 di sebuah bank dengan suku bunga tunggal $8\%$ per tahun selama 9 bulan.' . "\n" . '• $P$ = total bunga yang diperoleh Dita selama 9 bulan.' . "\n" . '• $Q$ = Rp360.000.' . "\n\n" . 'Hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Hubungan antara $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Hitung bunga tunggal 9 bulan:' . "\n" . '$P = 6.000.000 \times \frac{8}{100} \times \frac{9}{12} = 480.000 \times \frac{3}{4} = \text{Rp}360.000$.' . "\n" . 'Karena $Q = \text{Rp}360.000$, maka **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU5-025', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Perbandingan — Rasio & Selisih',
                'q'     => 'Perbandingan jumlah peserta ujian di Ruang A dan Ruang B adalah $5 : 7$. Jika selisih jumlah peserta kedua ruangan adalah 18 orang, diketahui:' . "\n" . '• $X$ = jumlah peserta di Ruang A.' . "\n" . '• $Y = 48$.' . "\n\n" . 'Manakah hubungan yang benar antara $X$ dan $Y$?',
                'a'     => '$X > Y$',
                'b'     => '$X < Y$',
                'c'     => '$X = Y$',
                'd'     => '$2X = Y$',
                'e'     => 'Hubungan antara $X$ dan $Y$ tidak dapat ditentukan',
                'exp'   => 'Selisih rasio $= 7 - 5 = 2$ bagian setara 18 orang $\implies 1$ bagian $= 9$ orang.' . "\n" . 'Maka $X = 5 \times 9 = 45$. Karena $Y = 48$, jelas **$X < Y$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU5-026', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Perbandingan — Geometri Luas & Keliling',
                'q'     => 'Sebuah persegi panjang berukuran panjang $16\text{ cm}$ dan lebar $9\text{ cm}$. Sebuah persegi memiliki keliling yang sama dengan keliling persegi panjang tersebut.' . "\n" . '• $P$ = luas persegi (dalam $\text{cm}^2$).' . "\n" . '• $Q$ = luas persegi panjang (dalam $\text{cm}^2$).' . "\n\n" . 'Hubungan yang benar antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Hubungan antara $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Keliling persegi panjang $= 2(16 + 9) = 50\text{ cm}$, sehingga sisi persegi $= 50 \div 4 = 12{,}5\text{ cm}$.' . "\n" . '$P = 12{,}5^2 = 156{,}25\text{ cm}^2$, sedangkan $Q = 16 \times 9 = 144\text{ cm}^2$.' . "\n" . 'Jadi **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU5-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Perbandingan — Persamaan Pangkat Genap & Ganjil',
                'q'     => 'Diketahui bilangan real $x$ dan $y$ memenuhi $x^2 = 25$ dan $y^3 = 27$. Hubungan yang tepat antara $x$ dan $y$ adalah...',
                'a'     => '$x > y$',
                'b'     => '$x < y$',
                'c'     => '$x = y$',
                'd'     => '$x + y = 8$',
                'e'     => 'Hubungan antara $x$ dan $y$ tidak dapat ditentukan',
                'exp'   => 'Dari $x^2 = 25$ diperoleh dua kemungkinan nilai: $x = 5$ atau $x = -5$. Dari $y^3 = 27$ diperoleh nilai tunggal $y = 3$.' . "\n" . 'Jika $x = 5$, maka $x > y$; namun jika $x = -5$, maka $x < y$. Karena menghasilkan dua hubungan berbeda, **hubungan antara $x$ dan $y$ tidak dapat ditentukan**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal) — Debit Air, Pekerja Terhenti, Rata-rata Gabungan, Diskon Berjenjang ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU5-028', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Soal Cerita — Debit & Waktu Gabungan',
                'q'     => 'Pipa A dapat mengisi penuh sebuah tangki air dalam waktu 6 jam, sedangkan Pipa B dapat mengisi penuh tangki yang sama dalam waktu 12 jam. Jika kedua pipa dibuka secara bersamaan mulai pukul **08.00**, pada pukul berapakah tangki tersebut terisi penuh?',
                'a'     => '10.30',
                'b'     => '11.00',
                'c'     => '11.30',
                'd'     => '12.00',
                'e'     => '13.00',
                'exp'   => 'Kecepatan gabungan pengisian per jam: $\frac{1}{t} = \frac{1}{6} + \frac{1}{12} = \frac{2 + 1}{12} = \frac{3}{12} = \frac{1}{4}$, sehingga $t = 4\text{ jam}$.' . "\n" . 'Mulai pukul 08.00 + 4 jam = **pukul 12.00**.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU5-029', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Soal Cerita — Perbandingan Berbalik Nilai (Proyek Terhenti)',
                'q'     => 'Suatu proyek renovasi gedung dijadwalkan selesai dalam 24 hari oleh 15 pekerja. Setelah dikerjakan selama 6 hari, pekerjaan terpaksa dihentikan selama 3 hari karena cuaca ekstrem. Agar proyek tetap selesai tepat waktu, banyak **tambahan pekerja** yang dibutuhkan adalah...',
                'a'     => '3 orang',
                'b'     => '4 orang',
                'c'     => '5 orang',
                'd'     => '6 orang',
                'e'     => '18 orang',
                'exp'   => 'Total beban kerja $= 24 \times 15 = 360$ orang-hari. Sudah selesai 6 hari $= 6 \times 15 = 90$ orang-hari, tersisa $270$ orang-hari.' . "\n" . 'Sisa waktu $= 24 - 6 - 3 = 15$ hari, sehingga pekerja dibutuhkan $= 270 \div 15 = 18$ orang.' . "\n" . 'Jadi **tambahan pekerja** $= 18 - 15 = \mathbf{3\text{ orang}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU5-030', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Soal Cerita — Rata-Rata Gabungan',
                'q'     => 'Rata-rata nilai tes kompetensi 12 peserta gelombang pertama adalah 78. Setelah digabungkan dengan nilai 8 peserta gelombang kedua, rata-rata keseluruhan 20 peserta menjadi 80. Rata-rata nilai peserta gelombang kedua adalah...',
                'a'     => '81',
                'b'     => '82',
                'c'     => '83',
                'd'     => '84',
                'e'     => '85',
                'exp'   => 'Total nilai 20 peserta $= 20 \times 80 = 1.600$.' . "\n" . 'Total nilai 12 peserta gelombang pertama $= 12 \times 78 = 936$.' . "\n" . 'Total nilai 8 peserta gelombang kedua $= 1.600 - 936 = 664$, sehingga rata-ratanya $= 664 \div 8 = \mathbf{83}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU5-031', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Numerik Soal Cerita — Diskon Berjenjang',
                'q'     => 'Sebuah unit layanan membeli perangkat pencetak kartu seharga label Rp4.000.000 dengan diskon berjenjang $20\% + 10\%$ (diskon kedua dihitung dari harga setelah diskon pertama). Harga bersih yang harus dibayarkan adalah...',
                'a'     => 'Rp2.800.000',
                'b'     => 'Rp2.880.000',
                'c'     => 'Rp2.960.000',
                'd'     => 'Rp3.000.000',
                'e'     => 'Rp3.120.000',
                'exp'   => 'Harga setelah diskon $20\%$: $\text{Rp}4.000.000 \times 80\% = \text{Rp}3.200.000$.' . "\n" . 'Harga setelah diskon kedua $10\%$: $\text{Rp}3.200.000 \times 90\% = \mathbf{\text{Rp}2.880.000}$.',
            ],

            // === FIGURAL (4 soal, masing-masing dilengkapi SVG inline baru) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU5-032', 'diff' => 'sulit', 'ans' => 'D', 'svg' => $svgDualDotSquare,
                'ref'   => 'TIU Figural — Serial Pergeseran Dua Titik Berlawanan Arah',
                'q'     => 'Perhatikan pergerakan **titik biru** dan **titik merah** pada tiga persegi pertama di atas. Posisi kedua titik yang tepat untuk mengisi kotak tanda tanya (`?`) adalah...',
                'a'     => 'Titik biru di sudut kiri atas dan titik merah di sudut kiri bawah',
                'b'     => 'Titik biru di sudut kanan atas dan titik merah di sudut kiri bawah',
                'c'     => 'Titik biru di sudut kiri bawah dan titik merah di sudut kanan bawah',
                'd'     => 'Titik biru di sudut kiri bawah dan titik merah di sudut kiri atas',
                'e'     => 'Titik biru di sudut kiri atas dan titik merah di sudut kanan atas',
                'exp'   => 'Kedua titik bergerak dengan arah rotasi berlawanan satu kuadran setiap langkah:' . "\n" . '1) **Titik biru** bergeser **searah jarum jam**: Kiri Atas → Kanan Atas → Kanan Bawah → **Kiri Bawah**.' . "\n" . '2) **Titik merah** bergeser **berlawanan arah jarum jam**: Kiri Bawah → Kanan Bawah → Kanan Atas → **Kiri Atas**.' . "\n" . 'Maka jawaban tepat adalah **titik biru di kiri bawah dan titik merah di kiri atas**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU5-033', 'diff' => 'mudah', 'ans' => 'A', 'svg' => $svgCircleLines,
                'ref'   => 'TIU Figural — Serial Penambahan Garis Diameter dalam Lingkaran',
                'q'     => 'Perhatikan pola penambahan garis lurus yang melalui titik pusat lingkaran pada tiga kotak pertama di atas. Gambar yang tepat untuk mengisi kotak tanda tanya (`?`) adalah...',
                'a'     => 'Lingkaran dengan 4 garis diameter yang membagi lingkaran menjadi 8 juring sama besar',
                'b'     => 'Lingkaran dengan 3 garis diameter yang membagi lingkaran menjadi 6 juring sama besar',
                'c'     => 'Lingkaran dengan 5 garis diameter yang membagi lingkaran menjadi 10 juring sama besar',
                'd'     => 'Lingkaran dengan 4 garis jari-jari yang tidak saling terhubung',
                'e'     => 'Lingkaran kosong tanpa garis diameter di dalamnya',
                'exp'   => 'Pada setiap langkah, jumlah garis diameter yang melalui pusat bertambah 1 secara teratur: 1 diameter (2 juring) → 2 diameter (4 juring) → 3 diameter (6 juring) → **4 garis diameter yang membagi lingkaran menjadi 8 juring sama besar**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU5-034', 'diff' => 'sedang', 'ans' => 'C', 'svg' => $svgOddArrowAngle,
                'ref'   => 'TIU Figural — Ketidaksamaan Arah Sudut Panah',
                'q'     => 'Perhatikan arah sudut kelima panah berlabel **A** sampai **E** pada gambar di atas. Manakah satu gambar yang **berbeda orientasi sudutnya** dibandingkan keempat gambar lainnya?',
                'a'     => 'Gambar A (panah mengarah vertikal ke atas)',
                'b'     => 'Gambar B (panah mengarah horizontal ke kanan)',
                'c'     => 'Gambar C (panah mengarah diagonal $45^\circ$ ke kanan atas)',
                'd'     => 'Gambar D (panah mengarah vertikal ke bawah)',
                'e'     => 'Gambar E (panah mengarah horizontal ke kiri)',
                'exp'   => 'Gambar A, B, D, dan E seluruhnya sejajar dengan sumbu tegak atau mendatar (arah mata angin utama kelipatan $90^\circ$), sedangkan **Gambar C** satu-satunya panah yang mengarah **diagonal $45^\circ$** ke kanan atas.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU5-035', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgRotateColorAnalogy,
                'ref'   => 'TIU Figural — Analogi Rotasi 90° Searah Jarum Jam + Perubahan Warna',
                'q'     => 'Perhatikan analogi transformasi pada gambar di atas: **segitiga biru menghadap ke atas** berubah menjadi **segitiga oranye menghadap ke kanan**. Dengan aturan transformasi yang sama, **bangun segilima runcing biru menghadap ke bawah** akan berubah menjadi...',
                'a'     => 'Bangun segilima runcing berwarna biru dengan puncak menghadap ke kiri',
                'b'     => 'Bangun segilima runcing berwarna oranye dengan puncak menghadap ke atas',
                'c'     => 'Bangun segilima runcing berwarna oranye dengan puncak menghadap ke kanan',
                'd'     => 'Bangun segitiga berwarna oranye dengan puncak menghadap ke kiri',
                'e'     => 'Bangun segilima runcing berwarna oranye dengan puncak menghadap ke kiri',
                'exp'   => 'Aturan analogi menggabungkan 2 perubahan sekaligus:' . "\n" . '1) Bangun diputar **$90^\circ$ searah jarum jam** (Atas → Kanan; maka Bawah → **Kiri**).' . "\n" . '2) Warna berubah dari **biru → oranye** tanpa mengubah bentuk bangun.' . "\n" . 'Jadi hasilnya adalah **bangun segilima runcing berwarna oranye dengan puncak menghadap ke kiri**.',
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
