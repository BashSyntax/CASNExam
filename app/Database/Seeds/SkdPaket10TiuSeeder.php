<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket10TiuSeeder extends Seeder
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

        // 4 Custom Brand-New SVG Figural Graphics for Paket 10
        // 1. Seri Rotasi Panah 45° Searah Jarum Jam + Warna Pusat Bergantian (Biru -> Kuning -> Biru -> ? [135°/Tenggara, Kuning])
        $svgStarRotate = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: 0 deg (Atas), pusat Biru
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="55" cy="55" r="28" fill="none" stroke="#cbd5e1" stroke-width="1.2" stroke-dasharray="3,3"/>'
            . '<g transform="translate(55,55) rotate(0)">'
            . '<line x1="0" y1="-10" x2="0" y2="-23" stroke="#dc2626" stroke-width="3"/>'
            . '<polygon points="0,-31 -6,-21 6,-21" fill="#dc2626" stroke="none"/>'
            . '</g>'
            . '<circle cx="55" cy="55" r="9" fill="#2563eb"/>'
            // Box 2: 45 deg (Kanan-Atas), pusat Kuning
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="155" cy="55" r="28" fill="none" stroke="#cbd5e1" stroke-width="1.2" stroke-dasharray="3,3"/>'
            . '<g transform="translate(155,55) rotate(45)">'
            . '<line x1="0" y1="-10" x2="0" y2="-23" stroke="#dc2626" stroke-width="3"/>'
            . '<polygon points="0,-31 -6,-21 6,-21" fill="#dc2626" stroke="none"/>'
            . '</g>'
            . '<circle cx="155" cy="55" r="9" fill="#f59e0b"/>'
            // Box 3: 90 deg (Kanan), pusat Biru
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="255" cy="55" r="28" fill="none" stroke="#cbd5e1" stroke-width="1.2" stroke-dasharray="3,3"/>'
            . '<g transform="translate(255,55) rotate(90)">'
            . '<line x1="0" y1="-10" x2="0" y2="-23" stroke="#dc2626" stroke-width="3"/>'
            . '<polygon points="0,-31 -6,-21 6,-21" fill="#dc2626" stroke="none"/>'
            . '</g>'
            . '<circle cx="255" cy="55" r="9" fill="#2563eb"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="347" y="64" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Seri Penambahan Lingkaran Konsentris (1 solid -> 2 solid+putus -> 3 solid+putus+solid -> ? [4 cincin, terluar putus-putus])
        $svgConcentricCircles = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2" fill="none">'
            // Box 1: 1 ring (solid)
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="55" cy="55" r="3" fill="#0f294a" stroke="none"/>'
            . '<circle cx="55" cy="55" r="11" stroke="#2563eb"/>'
            // Box 2: 2 rings (solid, dashed)
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="155" cy="55" r="3" fill="#0f294a" stroke="none"/>'
            . '<circle cx="155" cy="55" r="11" stroke="#2563eb"/>'
            . '<circle cx="155" cy="55" r="19" stroke="#16a34a" stroke-dasharray="4,3"/>'
            // Box 3: 3 rings (solid, dashed, solid)
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="255" cy="55" r="3" fill="#0f294a" stroke="none"/>'
            . '<circle cx="255" cy="55" r="11" stroke="#2563eb"/>'
            . '<circle cx="255" cy="55" r="19" stroke="#16a34a" stroke-dasharray="4,3"/>'
            . '<circle cx="255" cy="55" r="27" stroke="#2563eb"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="347" y="64" font-size="28" font-weight="bold" fill="#16a34a" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Ketidaksamaan Arah Arsir & Rotasi: A,B,C,D arsir sejajar arah panah; E arsir tegak lurus arah panah!
        $hatchSlash = '<line x1="-22" y1="-6" x2="-6" y2="-22" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="-22" y1="10" x2="10" y2="-22" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="-18" y1="22" x2="22" y2="-18" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="-2" y1="22" x2="22" y2="-2" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="14" y1="22" x2="22" y2="14" stroke="#94a3b8" stroke-width="1.5"/>';
        $arrowDiag = '<line x1="-12" y1="12" x2="8" y2="-8" stroke="#dc2626" stroke-width="3"/>'
            . '<polygon points="13,-13 3,-11 11,-3" fill="#dc2626" stroke="none"/>';

        $svgOddHatch = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // A: rotate 0 (arrow NE, hatch / parallel)
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="translate(52,50) rotate(0)"><rect x="-22" y="-22" width="44" height="44" fill="#f8fafc"/>' . $hatchSlash . $arrowDiag . '</g>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: rotate 90 (arrow SE, hatch \ parallel)
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="translate(140,50) rotate(90)"><rect x="-22" y="-22" width="44" height="44" fill="#f8fafc"/>' . $hatchSlash . $arrowDiag . '</g>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: rotate 180 (arrow SW, hatch / parallel)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="translate(228,50) rotate(180)"><rect x="-22" y="-22" width="44" height="44" fill="#f8fafc"/>' . $hatchSlash . $arrowDiag . '</g>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: rotate 270 (arrow NW, hatch \ parallel)
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="translate(316,50) rotate(270)"><rect x="-22" y="-22" width="44" height="44" fill="#f8fafc"/>' . $hatchSlash . $arrowDiag . '</g>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Odd one out! Arrow NE (rotate 0) but hatch \ (rotate 90) -> PERPENDICULAR!
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<g transform="translate(404,50)"><rect x="-22" y="-22" width="44" height="44" fill="#f8fafc"/><g transform="rotate(90)">' . $hatchSlash . '</g>' . $arrowDiag . '</g>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Analogi Pertukaran Ukuran Besar-Kecil: [Persegi Besar Biru + Lingkaran Kecil Oranye] : [Persegi Kecil Biru + Lingkaran Besar Oranye] :: [Segitiga Besar Hijau + Belah Ketupat Kecil Ungu] : ?
        $svgSizeSwapAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Big blue square (left) + Small orange circle (right)
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="22" y="37" width="34" height="34" fill="#3b82f6"/>'
            . '<circle cx="74" cy="54" r="10" fill="#f97316"/>'
            . '<text x="103" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Box 2: Small blue square (left) + Big orange circle (right)
            . '<rect x="120" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="128" y="45" width="18" height="18" fill="#3b82f6"/>'
            . '<circle cx="174" cy="54" r="18" fill="#f97316"/>'
            . '<text x="209" y="60" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // Box 3: Big green triangle (left) + Small purple rhombus (right)
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="260,34 242,72 278,72" fill="#16a34a"/>'
            . '<polygon points="296,44 306,54 296,64 286,54" fill="#9333ea"/>'
            . '<text x="326" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Box 4: ?
            . '<rect x="344" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="376" y="65" font-size="28" font-weight="bold" fill="#9333ea" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 10 Questions
        $items = [
            // === VERBAL ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU10-001', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Alat Ukur & Besaran',
                'q'     => '**SEISMOGRAF : GEMPA BUMI** = **ANEMOMETER : ...**',
                'a'     => 'Tekanan udara',
                'b'     => 'Kecepatan angin',
                'c'     => 'Curah hujan',
                'd'     => 'Kelembapan tanah',
                'e'     => 'Intensitas cahaya',
                'exp'   => 'Hubungan alat ukur dan objek yang diukur: seismograf digunakan untuk mengukur getaran gempa bumi, sedangkan **anemometer** digunakan untuk mengukur **kecepatan angin**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU10-002', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Sarana & Fungsi Lintas Disiplin',
                'q'     => '**VAKSIN : IMUNITAS** = **PUPUK : ...**',
                'a'     => 'Hama tanaman',
                'b'     => 'Irigasi sawah',
                'c'     => 'Masa panen',
                'd'     => 'Kesuburan tanah',
                'e'     => 'Alat bajak',
                'exp'   => 'Hubungan sarana dan hasil/manfaat langsungnya: vaksin diberikan untuk meningkatkan **imunitas** tubuh, sebagaimana pupuk diberikan untuk meningkatkan **kesuburan tanah**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU10-003', 'diff' => 'mudah', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Cabang Ilmu & Objek Kajian',
                'q'     => '**GEOLOGI : BATUAN** = **BOTANI : ...**',
                'a'     => 'Tumbuhan',
                'b'     => 'Serangga',
                'c'     => 'Bintang',
                'd'     => 'Cuaca',
                'e'     => 'Fosil hewan',
                'exp'   => 'Hubungan cabang ilmu dan objek kajian utamanya: geologi mengkaji batuan/lapisan bumi, sedangkan **botani** secara khusus mengkaji **tumbuhan**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU10-004', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analogi — Proses Verifikasi & Objek',
                'q'     => '**AUDIT : LAPORAN KEUANGAN** = **KALIBRASI : ...**',
                'a'     => 'Bahan baku pabrik',
                'b'     => 'Jadwal pelatihan',
                'c'     => 'Kode etik profesi',
                'd'     => 'Struktur organisasi',
                'e'     => 'Alat ukur',
                'exp'   => 'Hubungan tindakan pemeriksaan ketepatan/kesesuaian standar dan objeknya: audit dilakukan untuk memastikan akurasi laporan keuangan, sedangkan **kalibrasi** dilakukan untuk memastikan akurasi **alat ukur**.',
            ],

            // === VERBAL SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU10-005', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — Modus Tollens (Seleksi CASN)',
                'q'     => 'Premis 1: Jika seorang pelamar CPNS memenuhi seluruh nilai ambang batas (*passing grade*) TWK, TIU, dan TKP, maka ia berhak masuk pemeringkatan SKB.
Premis 2: Raka tidak berhak masuk pemeringkatan SKB.

Kesimpulan yang **paling tepat dan sah** adalah...',
                'a'     => 'Raka tidak mengikuti ujian SKD CPNS',
                'b'     => 'Raka pasti gagal pada subtes TWK',
                'c'     => 'Raka tidak memenuhi seluruh nilai ambang batas TWK, TIU, dan TKP',
                'd'     => 'Sebagian pelamar tidak berhak masuk pemeringkatan SKB',
                'e'     => 'Raka hanya memenuhi nilai ambang batas TKP saja',
                'exp'   => 'Gunakan kaidah **Modus Tollens**: dari $P \to Q$ dan $\neg Q$, kesimpulan sahnya adalah $\neg P$. Jadi Raka **tidak memenuhi seluruh nilai ambang batas TWK, TIU, dan TKP** (minimal ada satu subtes yang tidak terpenuhi, belum tentu pasti TWK).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU10-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Kategorik',
                'q'     => 'Premis 1: Semua peserta yang lulus verifikasi administrasi CPNS wajib mencetak kartu ujian CAT.
Premis 2: Sebagian pendaftar formasi Analis Kebijakan lulus verifikasi administrasi CPNS.

Kesimpulan yang **sah** berdasarkan kedua premis di atas adalah...',
                'a'     => 'Sebagian pendaftar formasi Analis Kebijakan wajib mencetak kartu ujian CAT',
                'b'     => 'Semua pendaftar formasi Analis Kebijakan wajib mencetak kartu ujian CAT',
                'c'     => 'Semua yang mencetak kartu ujian CAT adalah pendaftar formasi Analis Kebijakan',
                'd'     => 'Sebagian pendaftar formasi Analis Kebijakan pasti lulus seleksi akhir CPNS',
                'e'     => 'Tidak ada pendaftar formasi Analis Kebijakan yang mencetak kartu ujian CAT',
                'exp'   => 'Jika semua $A$ adalah $B$ dan sebagian $C$ adalah $A$, maka **sebagian $C$ pasti adalah $B$**. Oleh karena itu, sebagian pendaftar formasi Analis Kebijakan wajib mencetak kartu ujian CAT.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU10-007', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Hipotesis Berantai',
                'q'     => 'Premis 1: Jika panitia memperpanjang masa sanggah, maka pengumuman hasil akhir ditunda.
Premis 2: Jika pengumuman hasil akhir ditunda, maka pemberkasan NIP dimulai bulan depan.
Premis 3: Pemberkasan NIP tidak dimulai bulan depan.

Kesimpulan yang **sah** adalah...',
                'a'     => 'Panitia memperpanjang masa sanggah',
                'b'     => 'Pengumuman hasil akhir tetap ditunda',
                'c'     => 'Sebagian peserta mengajukan sanggahan',
                'd'     => 'Pemberkasan NIP dibatalkan seluruhnya',
                'e'     => 'Panitia tidak memperpanjang masa sanggah',
                'exp'   => 'Dari silogisme berantai $P \to Q$ dan $Q \to R$ diperoleh $P \to R$. Karena diketahui $\neg R$ (pemberkasan NIP tidak dimulai bulan depan), berdasarkan Modus Tollens diperoleh $\neg P$: **panitia tidak memperpanjang masa sanggah**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU10-008', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — Kontraposisi',
                'q'     => 'Premis 1: Setiap peserta CAT yang datang terlambat melewati batas registrasi tidak diperbolehkan masuk ruang ujian.
Premis 2: Dina diperbolehkan masuk ruang ujian.

Kesimpulan yang **paling tepat** adalah...',
                'a'     => 'Dina adalah peserta dengan nilai tertinggi di ruang ujian',
                'b'     => 'Dina tidak datang terlambat melewati batas registrasi',
                'c'     => 'Sebagian peserta yang terlambat tetap diperbolehkan masuk',
                'd'     => 'Dina datang terlambat tetapi mendapat dispensasi panitia',
                'e'     => 'Semua peserta yang datang tepat waktu pasti lulus CAT',
                'exp'   => 'Premis 1 berbentuk $P \to \neg Q$. Kontraposisinya adalah $Q \to \neg P$. Karena Dina diperbolehkan masuk ruang ujian ($Q$), maka dapat disimpulkan $\neg P$: **Dina tidak datang terlambat melewati batas registrasi**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU10-009', 'diff' => 'mudah', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Disjungtif',
                'q'     => 'Premis 1: Peserta SKB jalur umum harus mengikuti tes wawancara atau tes praktik kerja.
Premis 2: Pada formasi Pranata Komputer, peserta tidak mengikuti tes praktik kerja.

Kesimpulan yang **sah** adalah...',
                'a'     => 'Peserta formasi Pranata Komputer tidak mengikuti SKB',
                'b'     => 'Peserta formasi Pranata Komputer mengikuti tes wawancara sekaligus tes praktik kerja',
                'c'     => 'Sebagian peserta formasi Pranata Komputer bebas dari seluruh tes SKB',
                'd'     => 'Peserta SKB formasi Pranata Komputer harus mengikuti tes wawancara',
                'e'     => 'Formasi Pranata Komputer bukan termasuk jalur umum',
                'exp'   => 'Berdasarkan **Silogisme Disjungtif**: dari $P \lor Q$ dan $\neg Q$, kesimpulan sahnya adalah $P$. Jadi peserta SKB formasi Pranata Komputer **harus mengikuti tes wawancara**.',
            ],

            // === VERBAL ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU10-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Pemeringkatan 6 Peserta',
                'q'     => 'Enam peserta tryout SKD—Alya, Bima, Citra, Dimas, Eka, dan Farhan—memperoleh nilai yang seluruhnya berbeda dengan ketentuan:
1) Nilai Alya lebih tinggi daripada Bima, tetapi lebih rendah daripada Citra.
2) Nilai Dimas tepat satu peringkat di atas Eka.
3) Nilai Farhan lebih tinggi daripada Citra, namun lebih rendah daripada Eka.

Siapakah yang menempati **peringkat ketiga** dari atas?',
                'a'     => 'Dimas',
                'b'     => 'Eka',
                'c'     => 'Farhan',
                'd'     => 'Citra',
                'e'     => 'Alya',
                'exp'   => 'Susun urutan dari tertinggi ke terendah:
- Syarat (2): Dimas tepat di atas Eka ($D > E$).
- Syarat (3): $E > F > C$.
- Syarat (1): $C > A > B$.
Urutan lengkap 1 s.d. 6: **1. Dimas, 2. Eka, 3. Farhan, 4. Citra, 5. Alya, 6. Bima**. Jadi peringkat ketiga adalah **Farhan**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU10-011', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Penjadwalan Sidang/Presentasi',
                'q'     => 'Lima tim evaluasi kebijakan (Tim P, Q, R, S, dan T) dijadwalkan melakukan presentasi sidang pada hari **Senin sampai Jumat** (satu tim per hari) dengan aturan:
1) Tim T presentasi pada hari Selasa.
2) Tim R presentasi tepat dua hari setelah Tim P.
3) Tim S presentasi tepat sehari setelah Tim Q.

Tim manakah yang dijadwalkan presentasi pada hari **Senin**?',
                'a'     => 'Tim P',
                'b'     => 'Tim Q',
                'c'     => 'Tim R',
                'd'     => 'Tim S',
                'e'     => 'Tim T',
                'exp'   => 'Hari yang tersedia setelah Tim T di **Selasa (2)** adalah $\{1, 3, 4, 5\}$ (Senin, Rabu, Kamis, Jumat).
- Agar $R = P + 2$, hanya ada dua kandidat: $(P=1, R=3)$ atau $(P=3, R=5)$.
- Jika $(P=3, R=5)$, sisa hari adalah Senin (1) dan Kamis (4), tidak berurutan sehingga syarat (3) $S = Q + 1$ mustahil terpenuhi.
- Jika $(P=1, R=3)$, sisa hari adalah Kamis (4) dan Jumat (5) sehingga $Q = 4$ dan $S = 5$.
Jadwal tunggal: **Senin=P, Selasa=T, Rabu=R, Kamis=Q, Jumat=S**. Jadi hari Senin adalah **Tim P**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU10-012', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analitis — Aturan Pembentukan Komite',
                'q'     => 'Sebuah komite beranggotakan tepat **4 orang** akan dipilih dari 6 calon: F, G, H, I, J, dan K dengan syarat:
1) Jika F dipilih, maka G juga harus dipilih.
2) H dan I tidak boleh dipilih bersamaan.
3) Jika J tidak dipilih, maka K harus dipilih.
4) I pasti dipilih dalam komite.

Jika **F dipilih** dan **J tidak dipilih**, maka keempat anggota komite tersebut adalah...',
                'a'     => 'F, G, H, dan I',
                'b'     => 'F, H, I, dan K',
                'c'     => 'F, G, I, dan J',
                'd'     => 'G, H, I, dan K',
                'e'     => 'F, G, I, dan K',
                'exp'   => 'Analisis deduktif:
- Syarat (4): **I terpilih**. Karena H dan I tidak boleh bersama (syarat 2), maka **H gugur**.
- Diketahui **F terpilih** $\implies$ dari syarat (1), **G harus terpilih**.
- Diketahui **J tidak terpilih** $\implies$ dari syarat (3), **K harus terpilih**.
Maka keempat anggota komite yang sah adalah **F, G, I, dan K**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU10-013', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Penempatan Ruang Berderet',
                'q'     => 'Enam unit kerja (L, M, N, O, P, dan Q) menempati **Ruang 1 sampai Ruang 6** yang berderet lurus dari kiri ke kanan dengan ketentuan:
1) Unit L berada di ujung paling kiri (Ruang 1).
2) Unit N bersebelahan langsung dengan Unit L.
3) Unit P berada tepat di antara Unit N dan Unit Q.
4) Unit O berada di sebelah kanan Unit M.

Unit manakah yang menempati **Ruang 5**?',
                'a'     => 'Unit Q',
                'b'     => 'Unit M',
                'c'     => 'Unit O',
                'd'     => 'Unit P',
                'e'     => 'Unit N',
                'exp'   => 'Urutkan ruang dari kiri (1) ke kanan (6):
- Syarat (1): Ruang 1 = **L**.
- Syarat (2): N bersebelahan dengan L $\implies$ Ruang 2 = **N**.
- Syarat (3): P tepat di antara N dan Q $\implies$ karena Ruang 1 sudah terisi L, maka Ruang 3 = **P** dan Ruang 4 = **Q**.
- Syarat (4): Sisa Ruang 5 dan 6 diisi M dan O dengan O di kanan M $\implies$ Ruang 5 = **M**, Ruang 6 = **O**.
Jadi Ruang 5 ditempati **Unit M**.',
            ],

            // === NUMERIK BERHITUNG (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU10-014', 'diff' => 'mudah', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Pecahan & Desimal',
                'q'     => 'Hasil dari $2\frac{3}{4} + 1,85 - \frac{3}{5} \times 2,5$ adalah...',
                'a'     => '$2,80$',
                'b'     => '$2,95$',
                'c'     => '$3,05$',
                'd'     => '$3,10$',
                'e'     => '$3,25$',
                'exp'   => 'Kerjakan perkalian terlebih dahulu dan ubah ke bentuk desimal:
- $2\frac{3}{4} = 2,75$
- $\frac{3}{5} \times 2,5 = 0,6 \times 2,5 = 1,50$
- $2,75 + 1,85 - 1,50 = 4,60 - 1,50 = \mathbf{3,10}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU10-015', 'diff' => 'mudah', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Persentase Cepat',
                'q'     => 'Nilai dari $35\% \text{ dari } 240 + 18\% \text{ dari } 150$ adalah...',
                'a'     => '$111$',
                'b'     => '$109$',
                'c'     => '$113$',
                'd'     => '$115$',
                'e'     => '$121$',
                'exp'   => 'Hitung masing-masing suku:
- $35\% \times 240 = \frac{7}{20} \times 240 = 7 \times 12 = 84$
- $18\% \times 150 = 18 \times 1,5 = 27$
- Total $= 84 + 27 = \mathbf{111}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU10-016', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Akar Kuadrat & Akar Pangkat Tiga',
                'q'     => 'Nilai dari $\sqrt{676} + \sqrt[3]{1.728} - \sqrt{289}$ adalah...',
                'a'     => '$17$',
                'b'     => '$18$',
                'c'     => '$19$',
                'd'     => '$20$',
                'e'     => '$21$',
                'exp'   => 'Tentukan nilai setiap bentuk akar:
- $\sqrt{676} = 26$ (karena $26^2 = 676$)
- $\sqrt[3]{1.728} = 12$ (karena $12^3 = 1.728$)
- $\sqrt{289} = 17$ (karena $17^2 = 289$)
Maka $26 + 12 - 17 = 38 - 17 = \mathbf{21}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU10-017', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Identitas Selisih Kuadrat',
                'q'     => 'Nilai dari $\frac{63^2 - 37^2}{26} + 15$ adalah...',
                'a'     => '$100$',
                'b'     => '$110$',
                'c'     => '$115$',
                'd'     => '$125$',
                'e'     => '$135$',
                'exp'   => 'Gunakan identitas $a^2 - b^2 = (a + b)(a - b)$:
- $\frac{63^2 - 37^2}{26} = \frac{(63 + 37)(63 - 37)}{26} = \frac{100 \times 26}{26} = 100$
- $100 + 15 = \mathbf{115}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU10-018', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Aljabar Linear Dua Variabel',
                'q'     => 'Jika $3x - 2y = 14$ dan $x + 2y = 18$, maka nilai dari $x^2 - y^2$ adalah...',
                'a'     => '$33$',
                'b'     => '$39$',
                'c'     => '$45$',
                'd'     => '$48$',
                'e'     => '$51$',
                'exp'   => 'Jumlahkan kedua persamaan untuk mengeliminasi $y$:
- $(3x - 2y) + (x + 2y) = 14 + 18 \implies 4x = 32 \implies x = 8$.
- Substitusi ke $x + 2y = 18 \implies 8 + 2y = 18 \implies 2y = 10 \implies y = 5$.
- Maka $x^2 - y^2 = 8^2 - 5^2 = 64 - 25 = \mathbf{39}$.',
            ],

            // === NUMERIK DERET (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU10-019', 'diff' => 'mudah', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Deret Bertingkat',
                'q'     => 'Lanjutan bilangan yang tepat untuk deret berikut adalah:
**5, 9, 16, 26, 39, 55, ...**',
                'a'     => '$74$',
                'b'     => '$71$',
                'c'     => '$73$',
                'd'     => '$76$',
                'e'     => '$78$',
                'exp'   => 'Selisih antarsuku berturut-turut adalah $+4, +7, +10, +13, +16$ (setiap langkah selisih bertambah konstan $+3$).
Maka selisih berikutnya adalah $+19$, sehingga suku selanjutnya $= 55 + 19 = \mathbf{74}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU10-020', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Deret Dua Larik',
                'q'     => 'Dua bilangan berikutnya pada deret **4, 60, 12, 54, 36, 48, ..., ...** adalah...',
                'a'     => '$72$ dan $42$',
                'b'     => '$96$ dan $40$',
                'c'     => '$108$ dan $44$',
                'd'     => '$108$ dan $42$',
                'e'     => '$114$ dan $42$',
                'exp'   => 'Deret terdiri dari dua larik berselang-seling:
- Larik ganjil ($\times 3$): $4, 12, 36, \mathbf{108}$.
- Larik genap ($-6$): $60, 54, 48, \mathbf{42}$.
Jadi dua bilangan berikutnya adalah **108 dan 42**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU10-021', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Operasi Bergantian',
                'q'     => 'Bilangan yang tepat untuk melengkapi deret **5, 10, 7, 14, 11, 22, 19, ...** adalah...',
                'a'     => '$16$',
                'b'     => '$35$',
                'c'     => '$38$',
                'd'     => '$40$',
                'e'     => '$42$',
                'exp'   => 'Polanya bergantian antara **dikali 2** dan **dikurangi 3**:
$5 \xrightarrow{\times 2} 10 \xrightarrow{-3} 7 \xrightarrow{\times 2} 14 \xrightarrow{-3} 11 \xrightarrow{\times 2} 22 \xrightarrow{-3} 19 \xrightarrow{\times 2} \mathbf{38}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU10-022', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Bertingkat',
                'q'     => 'Huruf yang tepat untuk melanjutkan pola **B, D, G, K, P, ...** adalah...',
                'a'     => 'T',
                'b'     => 'U',
                'c'     => 'W',
                'd'     => 'X',
                'e'     => 'V',
                'exp'   => 'Konversikan ke urutan alfabet: B(2), D(4), G(7), K(11), P(16).
Selisih antarsuku adalah $+2, +3, +4, +5$. Langkah berikutnya $+6$: $16 + 6 = 22$, yaitu huruf **V**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU10-023', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Pola Penjumlahan Dua Suku Sebelumnya',
                'q'     => 'Angka berikutnya pada deret **3, 4, 7, 11, 18, 29, 47, ...** adalah...',
                'a'     => '$74$',
                'b'     => '$76$',
                'c'     => '$78$',
                'd'     => '$80$',
                'e'     => '$82$',
                'exp'   => 'Deret ini mengikuti pola Fibonacci/Lucas (setiap suku adalah jumlah dua suku sebelumnya):
$3+4=7$, $4+7=11$, $7+11=18$, $11+18=29$, $18+29=47$, maka suku berikutnya $29 + 47 = \mathbf{76}$.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU10-024', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Rasio Aljabar',
                'q'     => 'Diketahui $a > 0$ dan $b > 0$ dengan $a = 3b$.
Jika $P = \frac{2a + 3b}{a - b}$ dan $Q = 4$, manakah hubungan yang benar antara kuantitas $P$ dan $Q$?',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$2P = 3Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Substitusikan $a = 3b$ ke dalam $P$:
$P = \frac{2(3b) + 3b}{3b - b} = \frac{9b}{2b} = 4,5$.
Karena $P = 4,5$ dan $Q = 4$, maka **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU10-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Perbandingan Kuantitatif — Diskon Bertingkat vs Tunggal',
                'q'     => 'Sebuah perangkat kerja berharga awal Rp8.000.000. Di Toko X perangkat tersebut dijual dengan diskon bertingkat $25\% + 20\%$, sedangkan di Toko Y dijual dengan diskon tunggal $40\%$.
Jika $P$ adalah harga bayar di Toko X dan $Q$ adalah harga bayar di Toko Y, maka...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = Q + 400.000$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Hitung kedua harga bayar:
- Toko X (diskon bertingkat $25\% + 20\%$): $P = 8.000.000 \times 0,75 \times 0,80 = 8.000.000 \times 0,60 = \text{Rp4.800.000}$.
- Toko Y (diskon tunggal $40\%$): $Q = 8.000.000 \times 0,60 = \text{Rp4.800.000}$.
Jadi diskon bertingkat $25\% + 20\%$ setara dengan diskon tunggal $40\%$, sehingga **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU10-026', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Perbandingan Kuantitatif — Kecepatan & Waktu Tempuh',
                'q'     => 'Jarak Kota A ke Kota B adalah $180\text{ km}$. Kendaraan pertama menempuh jarak tersebut dengan kecepatan rata-rata $75\text{ km/jam}$ tanpa berhenti, sedangkan kendaraan kedua menempuhnya dalam waktu $2\text{ jam } 30\text{ menit}$.
Jika $P$ adalah waktu tempuh kendaraan pertama (menit) dan $Q$ adalah waktu tempuh kendaraan kedua (menit), maka...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = Q + 6$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Hitung masing-masing waktu tempuh dalam menit:
- $P = \frac{180}{75}\text{ jam} = 2,4\text{ jam} = 2,4 \times 60 = 144\text{ menit}$.
- $Q = 2\text{ jam } 30\text{ menit} = 150\text{ menit}$.
Karena $144 < 150$, maka **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU10-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Perbandingan Kuantitatif — Persamaan Kuadrat Tak Bertanda',
                'q'     => 'Diketahui $x^2 = 49$ dan $y^2 = 36$.
Jika $P = x$ dan $Q = y$, maka hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P - Q = 1$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Dari $x^2 = 49$ diperoleh $x = 7$ atau $x = -7$. Dari $y^2 = 36$ diperoleh $y = 6$ atau $y = -6$.
- Jika $x = 7$ dan $y = 6$, maka $P > Q$.
- Jika $x = -7$ dan $y = 6$, maka $P < Q$.
Karena tanda $x$ dan $y$ tidak ditentukan, **hubungan $P$ dan $Q$ tidak dapat ditentukan**.',
            ],

            // === NUMERIK CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU10-028', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Cerita — Rata-Rata Gabungan',
                'q'     => 'Rata-rata skor tryout SKD dari $24$ peserta kelas pagi adalah $385$. Setelah digabungkan dengan $16$ peserta kelas sore, rata-rata skor keseluruhan $40$ peserta menjadi $397$. Berapakah rata-rata skor peserta kelas sore?',
                'a'     => '$405$',
                'b'     => '$409$',
                'c'     => '$412$',
                'd'     => '$415$',
                'e'     => '$420$',
                'exp'   => 'Gunakan rumus total nilai gabungan:
- Total $40$ peserta $= 40 \times 397 = 15.880$.
- Total $24$ peserta pagi $= 24 \times 385 = 9.240$.
- Total $16$ peserta sore $= 15.880 - 9.240 = 6.640$.
- Rata-rata kelas sore $= \frac{6.640}{16} = \mathbf{415}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU10-029', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Cerita — Perbandingan Umur',
                'q'     => 'Perbandingan usia Rini dan Sinta saat ini adalah $4 : 5$. Enam tahun yang akan datang, perbandingan usia mereka menjadi $5 : 6$. Berapakah jumlah usia Rini dan Sinta **4 tahun yang lalu**?',
                'a'     => '$42\text{ tahun}$',
                'b'     => '$46\text{ tahun}$',
                'c'     => '$50\text{ tahun}$',
                'd'     => '$54\text{ tahun}$',
                'e'     => '$58\text{ tahun}$',
                'exp'   => 'Misalkan usia saat ini Rini $= 4k$ dan Sinta $= 5k$.
- Enam tahun lagi: $\frac{4k + 6}{5k + 6} = \frac{5}{6} \implies 6(4k + 6) = 5(5k + 6) \implies 24k + 36 = 25k + 30 \implies k = 6$.
- Usia saat ini: Rini $= 24\text{ tahun}$, Sinta $= 30\text{ tahun}$.
- Empat tahun yang lalu: Rini $= 20\text{ tahun}$, Sinta $= 26\text{ tahun}$.
- Jumlah usia 4 tahun lalu $= 20 + 26 = \mathbf{46\text{ tahun}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU10-030', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Cerita — Kerja Bersama Dua Mesin',
                'q'     => 'Mesin cetak A dapat menyelesaikan pencetakan 1 paket dokumen dalam waktu $6\text{ jam}$, sedangkan mesin cetak B menyelesaikan paket dokumen yang sama dalam waktu $10\text{ jam}$. Jika kedua mesin dioperasikan bersama mulai pukul $08.00$, pada pukul berapakah seluruh dokumen selesai dicetak?',
                'a'     => '$11.45$',
                'b'     => '$11.30$',
                'c'     => '$12.00$',
                'd'     => '$12.15$',
                'e'     => '$12.30$',
                'exp'   => 'Hitung laju kerja gabungan kedua mesin:
- $\frac{1}{t} = \frac{1}{6} + \frac{1}{10} = \frac{5 + 3}{30} = \frac{8}{30} = \frac{4}{15}$ paket/jam.
- Waktu selesai $t = \frac{15}{4}\text{ jam} = 3\frac{3}{4}\text{ jam} = 3\text{ jam } 45\text{ menit}$.
- $08.00 + 3\text{ jam } 45\text{ menit} = \mathbf{11.45}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU10-031', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Cerita — Peluang Pemilihan Acak',
                'q'     => 'Di dalam sebuah kotak penyimpanan terdapat $5$ map biru dan $3$ map kuning yang identik ukurannya. Apabila diambil $2$ map sekaligus secara acak, berapakah peluang terambilnya **keduanya map biru**?',
                'a'     => '$\frac{3}{14}$',
                'b'     => '$\frac{1}{4}$',
                'c'     => '$\frac{5}{14}$',
                'd'     => '$\frac{15}{28}$',
                'e'     => '$\frac{5}{8}$',
                'exp'   => 'Total map $= 5 + 3 = 8$.
- Banyak ruang sampel $n(S) = C(8, 2) = \frac{8 \times 7}{2} = 28$.
- Banyak kejadian terambil 2 map biru $n(A) = C(5, 2) = \frac{5 \times 4}{2} = 10$.
- Peluang $P(A) = \frac{10}{28} = \mathbf{\frac{5}{14}}$.',
            ],

            // === FIGURAL (4 soal dengan SVG unik) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU10-032', 'diff' => 'sedang', 'ans' => 'D', 'svg' => $svgStarRotate,
                'ref'   => 'TIU Figural — Seri Rotasi 45° & Warna Pusat',
                'q'     => 'Perhatikan pola perubahan arah panah merah dan warna lingkaran pusat pada deret gambar di atas. Gambar yang tepat untuk mengisi kotak bertanda **(?)** adalah...',
                'a'     => 'Panah menghadap ke bawah (selatan / $180^\circ$) dengan lingkaran pusat berwarna biru',
                'b'     => 'Panah menghadap ke kanan-bawah (tenggara / $135^\circ$) dengan lingkaran pusat berwarna biru',
                'c'     => 'Panah menghadap ke kiri-bawah (barat daya / $225^\circ$) dengan lingkaran pusat berwarna kuning',
                'd'     => 'Panah menghadap ke kanan-bawah (tenggara / $135^\circ$) dengan lingkaran pusat berwarna kuning',
                'e'     => 'Panah menghadap ke atas (utara / $0^\circ$) dengan lingkaran pusat berwarna kuning',
                'exp'   => 'Terdapat dua aturan serempak pada seri tersebut:
1) Arah panah berputar **$45^\circ$ searah jarum jam** tiap langkah: Atas ($0^\circ$) → Kanan-Atas ($45^\circ$) → Kanan ($90^\circ$) → **Kanan-Bawah ($135^\circ$)**.
2) Warna lingkaran pusat bergantian: Biru → Kuning → Biru → **Kuning**.
Maka jawaban yang tepat adalah **panah ke kanan-bawah ($135^\circ$) dengan lingkaran pusat berwarna kuning**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU10-033', 'diff' => 'sedang', 'ans' => 'B', 'svg' => $svgConcentricCircles,
                'ref'   => 'TIU Figural — Seri Penambahan Lingkaran Konsentris',
                'q'     => 'Perhatikan seri penambahan lingkaran konsentris pada gambar di atas. Pola yang tepat untuk mengisi kotak bertanda **(?)** adalah...',
                'a'     => '4 lingkaran konsentris dengan seluruh garis bertipe utuh (solid)',
                'b'     => '4 lingkaran konsentris dengan lingkaran terluar bergaris putus-putus',
                'c'     => '4 lingkaran konsentris dengan lingkaran terluar bergaris utuh (solid)',
                'd'     => '5 lingkaran konsentris dengan lingkaran terluar bergaris putus-putus',
                'e'     => '3 lingkaran konsentris dengan seluruh garis bergaris putus-putus',
                'exp'   => 'Pada setiap langkah, jumlah lingkaran konsentris bertambah $1$ (dari $1 \to 2 \to 3 \to \mathbf{4}$) dengan jenis garis yang berselang-seling: cincin ke-1 utuh, cincin ke-2 putus-putus, cincin ke-3 utuh, sehingga cincin ke-4 (terluar) bergaris **putus-putus**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU10-034', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgOddHatch,
                'ref'   => 'TIU Figural — Ketidaksamaan Arah Arsir & Rotasi',
                'q'     => 'Perhatikan hubungan antara arah **panah merah** dan arah **garis arsir diagonal** pada kelima gambar berlabel A hingga E di atas. Gambar manakah yang **berbeda pola** dari keempat gambar lainnya?',
                'a'     => 'Gambar A',
                'b'     => 'Gambar B',
                'c'     => 'Gambar C',
                'd'     => 'Gambar D',
                'e'     => 'Gambar E',
                'exp'   => 'Pada Gambar A, B, C, dan D, keseluruhan persegi diputar $90^\circ$ bertahap sehingga **garis arsir diagonal selalu sejajar dengan arah panah merah**. Hanya pada **Gambar E** garis arsir diagonalnya **tegak lurus (berlawanan kemiringan)** terhadap arah panah merah.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU10-035', 'diff' => 'sedang', 'ans' => 'A', 'svg' => $svgSizeSwapAnalogy,
                'ref'   => 'TIU Figural — Analogi Pertukaran Ukuran Besar-Kecil',
                'q'     => 'Perhatikan analogi gambar di atas: **persegi besar biru di kiri & lingkaran kecil oranye di kanan** berubah menjadi **persegi kecil biru di kiri & lingkaran besar oranye di kanan**. Dengan aturan yang sama, pasangan **segitiga besar hijau di kiri & belah ketupat kecil ungu di kanan** berubah menjadi...',
                'a'     => 'Segitiga kecil berwarna hijau di kiri dan belah ketupat besar berwarna ungu di kanan',
                'b'     => 'Belah ketupat kecil berwarna hijau di kiri dan segitiga besar berwarna ungu di kanan',
                'c'     => 'Segitiga besar berwarna ungu di kiri dan belah ketupat kecil berwarna hijau di kanan',
                'd'     => 'Segitiga kecil berwarna ungu di kiri dan belah ketupat besar berwarna hijau di kanan',
                'e'     => 'Belah ketupat besar berwarna ungu di kiri dan segitiga kecil berwarna hijau di kanan',
                'exp'   => 'Aturan transformasinya: **posisi (kiri/kanan), bentuk, dan warna tetap dipertahankan**, sedangkan **ukuran besar dan kecil saling bertukar**. Maka segitiga besar hijau di kiri menjadi **segitiga kecil hijau di kiri**, dan belah ketupat kecil ungu di kanan menjadi **belah ketupat besar ungu di kanan**.',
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
