<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket7TiuSeeder extends Seeder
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

        // 4 Custom Brand-New SVG Figural Graphics for Paket 7
        // 1. Seri Skala Membesar-Mengecil + Warna Selang-Seling: Kecil(Hijau) -> Sedang(Biru) -> Besar(Hijau) -> Sedang(Biru) -> ? (Kecil/Hijau)
        $svgScaleSeries = '<svg viewBox="0 0 500 110" width="500" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="500" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Kecil Hijau (r=8)
            . '<rect x="16" y="18" width="76" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="54" cy="55" r="8" fill="#16a34a"/>'
            // Box 2: Sedang Biru (r=16)
            . '<rect x="112" y="18" width="76" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="150" cy="55" r="16" fill="#2563eb"/>'
            // Box 3: Besar Hijau (r=25)
            . '<rect x="208" y="18" width="76" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="246" cy="55" r="25" fill="#16a34a"/>'
            // Box 4: Sedang Biru (r=16)
            . '<rect x="304" y="18" width="76" height="74" rx="8" fill="#fff"/>'
            . '<circle cx="342" cy="55" r="16" fill="#2563eb"/>'
            // Box 5: ?
            . '<rect x="400" y="18" width="76" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="431" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Pergeseran 3x3 Diagonal Pantul: (1,1) -> (2,2) -> (3,3) -> (2,2) -> ? (1,1)
        $svgDiagShift3x3 = '<svg viewBox="0 0 500 110" width="500" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="500" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="1.8">'
            // Grid 1: (1,1) Kiri Atas
            . '<rect x="18" y="19" width="72" height="72" fill="#fff"/>'
            . '<line x1="42" y1="19" x2="42" y2="91"/><line x1="66" y1="19" x2="66" y2="91"/>'
            . '<line x1="18" y1="43" x2="90" y2="43"/><line x1="18" y1="67" x2="90" y2="67"/>'
            . '<circle cx="30" cy="31" r="7" fill="#2563eb" stroke="none"/>'
            // Grid 2: (2,2) Tengah
            . '<rect x="114" y="19" width="72" height="72" fill="#fff"/>'
            . '<line x1="138" y1="19" x2="138" y2="91"/><line x1="162" y1="19" x2="162" y2="91"/>'
            . '<line x1="114" y1="43" x2="186" y2="43"/><line x1="114" y1="67" x2="186" y2="67"/>'
            . '<circle cx="150" cy="55" r="7" fill="#2563eb" stroke="none"/>'
            // Grid 3: (3,3) Kanan Bawah
            . '<rect x="210" y="19" width="72" height="72" fill="#fff"/>'
            . '<line x1="234" y1="19" x2="234" y2="91"/><line x1="258" y1="19" x2="258" y2="91"/>'
            . '<line x1="210" y1="43" x2="282" y2="43"/><line x1="210" y1="67" x2="282" y2="67"/>'
            . '<circle cx="270" cy="79" r="7" fill="#2563eb" stroke="none"/>'
            // Grid 4: (2,2) Tengah (memantul kembali)
            . '<rect x="306" y="19" width="72" height="72" fill="#fff"/>'
            . '<line x1="330" y1="19" x2="330" y2="91"/><line x1="354" y1="19" x2="354" y2="91"/>'
            . '<line x1="306" y1="43" x2="378" y2="43"/><line x1="306" y1="67" x2="378" y2="67"/>'
            . '<circle cx="342" cy="55" r="7" fill="#2563eb" stroke="none"/>'
            // Grid 5: ?
            . '<rect x="402" y="19" width="72" height="72" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="431" y="64" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Ketidaksamaan Jumlah Sudut Poligon: A Persegi(4), B Segienam(6), C Segidelapan(8), D Segilima(5 - Ganjil!), E Trapesium(4)
        $svgOddPolygon = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // A: Persegi (4 sudut)
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<rect x="34" y="32" width="36" height="36" fill="#60a5fa"/>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: Segienam (6 sudut)
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="161,50 150,68 130,68 119,50 130,32 150,32" fill="#60a5fa"/>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: Segidelapan (8 sudut)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="236,31 247,42 247,58 236,69 220,69 209,58 209,42 220,31" fill="#60a5fa"/>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: Segilima (5 sudut - GANJIL)
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="316,29 336,44 328,67 304,67 296,44" fill="#60a5fa"/>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Trapesium (4 sudut)
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="390,34 418,34 428,66 380,66" fill="#60a5fa"/>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Analogi Penambahan Bingkai Luar Sejenis: Segitiga Biru Penuh -> Segitiga Biru di dalam Bingkai Segitiga Besar :: Persegi Hijau Penuh -> ?
        $svgOuterFrameAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Segitiga kecil biru penuh
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="54,39 70,69 38,69" fill="#2563eb"/>'
            . '<text x="104" y="61" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Box 2: Segitiga kecil biru penuh di dalam bingkai luar segitiga besar tanpa isi
            . '<rect x="120" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="160,24 190,80 130,80" fill="none" stroke="#0f294a" stroke-width="2.2"/>'
            . '<polygon points="160,44 174,70 146,70" fill="#2563eb"/>'
            . '<text x="210" y="61" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // Box 3: Persegi kecil hijau penuh
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="262" y="41" width="28" height="28" fill="#16a34a"/>'
            . '<text x="326" y="61" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Box 4: ?
            . '<rect x="342" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="375" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 7 Questions
        // Distribution: Analogi (4), Silogisme (5), Analitis (4), Berhitung (5), Deret (5), Perbandingan (4), Cerita (4), Figural (4)
        $items = [
            // === VERBAL ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU7-001', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Ekosistem & Biologi',
                'q'     => '**KLOROFIL : FOTOSINTESIS** = ... : ...',
                'a'     => 'AKAR : PENYERBUKAN',
                'b'     => 'HEMOGLOBIN : PENGANGKUTAN OKSIGEN',
                'c'     => 'DAUN : PENYIRAMAN',
                'd'     => 'TULANG : PENCERNAAN',
                'e'     => 'BATANG : PENGUAPAN TANAH',
                'exp'   => 'Hubungan kata adalah **zat/pigmen biologis : fungsi utama yang dijalankan**. Klorofil berperan esensial dalam fotosintesis; **hemoglobin** berperan esensial dalam **pengangkutan oksigen**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU7-002', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analogi — Teknologi & Keamanan',
                'q'     => '**FIREWALL : PERETASAN** = ... : ...',
                'a'     => 'BATERAI : PENGISIAN',
                'b'     => 'SERVER : PENYIMPANAN',
                'c'     => 'VAKSIN : INFEKSI PENYAKIT',
                'd'     => 'MODEM : JARINGAN',
                'e'     => 'KOMPUTER : PEMROGRAMAN',
                'exp'   => 'Hubungan kata adalah **sistem pelindung : ancaman yang dicegah**. Firewall mencegah peretasan jaringan; **vaksin** mencegah **infeksi penyakit**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU7-003', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Sastra & Ketatanegaraan',
                'q'     => '**PROLOG : NOVEL** = ... : ...',
                'a'     => 'EPILOG : CERPEN',
                'b'     => 'INDEKS : BUKU',
                'c'     => 'BAIT : SYAIR',
                'd'     => 'PREAMBULE : KONSTITUSI',
                'e'     => 'CATATAN KAKI : MAKALAH',
                'exp'   => 'Hubungan kata adalah **bagian pembuka : karya/dokumen utuh**. Prolog merupakan pengantar/pembuka pada novel atau drama; **preambule** merupakan bagian pembukaan pada **konstitusi**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU7-004', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Rantai Makanan Ekosistem',
                'q'     => '**FITOPLANKTON : ZOOPLANKTON** = ... : ...',
                'a'     => 'RUMPUT : RUSA',
                'b'     => 'SINGA : KIJANG',
                'c'     => 'ELANG : ULAR',
                'd'     => 'HARIMAU : KAMBING',
                'e'     => 'HIU : IKAN KECIL',
                'exp'   => 'Hubungan kata adalah **produsen/sumber makanan : konsumen tingkat pertama yang memakannya**. Fitoplankton dimakan oleh zooplankton; **rumput** dimakan oleh **rusa** (opsi lain terbalik urutannya).',
            ],

            // === VERBAL SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU7-005', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Disjungtif',
                'q'     => 'Premis 1: Setiap berkas permohonan izin usaha diproses melalui loket daring **atau** loket terpadu kecamatan.
Premis 2: Berkas permohonan milik Pak Rudi tidak diproses melalui loket daring.

Kesimpulan yang **pasti sah** adalah...',
                'a'     => 'Berkas permohonan Pak Rudi ditolak oleh pemerintah daerah',
                'b'     => 'Pak Rudi belum melengkapi persyaratan izin usaha',
                'c'     => 'Semua berkas izin usaha wajib datang ke kantor kecamatan',
                'd'     => 'Loket daring sedang mengalami gangguan jaringan',
                'e'     => 'Berkas permohonan milik Pak Rudi diproses melalui loket terpadu kecamatan',
                'exp'   => 'Berdasarkan **silogisme disjungtif** ($P \lor Q$ dan $\neg P \implies Q$), karena berkas Pak Rudi tidak diproses melalui loket daring ($\neg P$), maka pasti diproses melalui **loket terpadu kecamatan** ($Q$).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU7-006', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — Modus Tollens',
                'q'     => 'Premis 1: Jika suatu unit pelayanan menerapkan pembayaran nontunai secara penuh, maka potensi pungutan liar menurun drastis.
Premis 2: Potensi pungutan liar di Unit X tidak menurun drastis.

Kesimpulan yang **sah** adalah...',
                'a'     => 'Unit X sudah menerapkan pembayaran nontunai secara penuh',
                'b'     => 'Unit X tidak menerapkan pembayaran nontunai secara penuh',
                'c'     => 'Sebagian petugas di Unit X menyukai transaksi tunai',
                'd'     => 'Unit X tidak memiliki loket pelayanan publik',
                'e'     => 'Pembayaran nontunai tidak berpengaruh terhadap pungutan liar',
                'exp'   => 'Menggunakan kaidah **Modus Tollens**: jika $P \to Q$ dan $\neg Q$ benar, maka pasti $\neg P$. Jadi **Unit X tidak menerapkan pembayaran nontunai secara penuh**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU7-007', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Hipotetis & Tollens',
                'q'     => 'Premis 1: Jika suatu instansi lulus evaluasi Zona Integritas, maka indeks kepuasan masyarakatnya minimal 88.
Premis 2: Jika indeks kepuasan masyarakatnya minimal 88, maka instansi tersebut berhak diusulkan menerima predikat WBK.
Premis 3: Dinas Z belum berhak diusulkan menerima predikat WBK.

Kesimpulan yang **pasti benar** adalah...',
                'a'     => 'Dinas Z lulus evaluasi Zona Integritas',
                'b'     => 'Indeks kepuasan masyarakat Dinas Z berada di atas 90',
                'c'     => 'Dinas Z tidak lulus evaluasi Zona Integritas',
                'd'     => 'Dinas Z telah memiliki sistem pengaduan daring',
                'e'     => 'Semua instansi daerah belum berhak menerima predikat WBK',
                'exp'   => 'Dari silogisme hipotetis: $P \to Q$ dan $Q \to R$ menghasilkan $P \to R$. Karena diketahui $\neg R$ (Dinas Z belum berhak diusulkan WBK), berdasarkan Modus Tollens disimpulkan $\neg P$: **Dinas Z tidak lulus evaluasi Zona Integritas**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU7-008', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — Kuantor Universal & Eksistensial',
                'q'     => 'Premis 1: Semua analis kebijakan di Kementerian M wajib menguasai analisis data statistik.
Premis 2: Sebagian pegawai yang bertugas di Biro Perencanaan adalah analis kebijakan di Kementerian M.

Kesimpulan yang **sah** adalah...',
                'a'     => 'Sebagian pegawai yang bertugas di Biro Perencanaan wajib menguasai analisis data statistik',
                'b'     => 'Semua pegawai yang bertugas di Biro Perencanaan adalah analis kebijakan',
                'c'     => 'Pegawai Biro Perencanaan yang bukan analis kebijakan tidak boleh mempelajari statistik',
                'd'     => 'Semua orang yang menguasai analisis data statistik bekerja di Biro Perencanaan',
                'e'     => 'Tidak ada pegawai Biro Perencanaan yang menguasai analisis data statistik',
                'exp'   => 'Karena sebagian pegawai Biro Perencanaan termasuk himpunan analis kebijakan Kementerian M, dan seluruh himpunan tersebut wajib menguasai analisis data statistik, maka **sebagian pegawai Biro Perencanaan wajib menguasai analisis data statistik**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU7-009', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — Kontraposisi & Hukum De Morgan',
                'q'     => 'Pernyataan: *"Jika anggaran daerah disahkan tepat waktu **dan** tidak ada kendala lelang, maka proyek jembatan selesai sebelum Desember."*

Pernyataan yang **ekuivalen secara logis** dengan pernyataan di atas adalah...',
                'a'     => 'Jika proyek jembatan selesai sebelum Desember, maka anggaran daerah pasti disahkan tepat waktu',
                'b'     => 'Jika anggaran daerah tidak disahkan tepat waktu, maka proyek jembatan pasti selesai setelah Desember',
                'c'     => 'Jika proyek jembatan tidak selesai sebelum Desember, maka anggaran daerah tidak disahkan tepat waktu dan ada kendala lelang',
                'd'     => 'Jika proyek jembatan tidak selesai sebelum Desember, maka anggaran daerah tidak disahkan tepat waktu atau ada kendala lelang',
                'e'     => 'Proyek jembatan tidak selesai sebelum Desember jika dan hanya jika ada kendala lelang',
                'exp'   => 'Bentuk $(P \land Q) \to R$ ekuivalen dengan kontraposisinya $\neg R \to \neg(P \land Q)$. Dengan Hukum De Morgan, $\neg(P \land Q) \equiv \neg P \lor \neg Q$, sehingga menjadi: **Jika proyek jembatan tidak selesai sebelum Desember, maka anggaran daerah tidak disahkan tepat waktu atau ada kendala lelang**.',
            ],

            // === VERBAL ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU7-010', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Urutan Lantai Gedung',
                'q'     => 'Sebuah gedung dinas memiliki 5 lantai (lantai 1 terbawah hingga lantai 5 teratas) yang ditempati oleh 5 bidang berbeda: **Arsip, Hukum, Keuangan, Perencanaan, dan Umum** (masing-masing satu lantai) dengan ketentuan:
(1) Bidang Keuangan berada tepat dua lantai di atas Bidang Umum.
(2) Bidang Hukum tidak berada di lantai 1 maupun lantai 5.
(3) Bidang Perencanaan berada tepat satu lantai di bawah Bidang Arsip.
(4) Bidang Umum berada di lantai 1.

Bidang yang menempati **lantai 4** adalah...',
                'a'     => 'Bidang Arsip',
                'b'     => 'Bidang Perencanaan',
                'c'     => 'Bidang Keuangan',
                'd'     => 'Bidang Hukum',
                'e'     => 'Bidang Umum',
                'exp'   => 'Dari (4), **Umum = lantai 1**. Dari (1), **Keuangan = lantai 3**. Sisa lantai adalah $\{2, 4, 5\}$. Dari (3), Perencanaan tepat satu lantai di bawah Arsip sehingga satu-satunya pasangan berurutan adalah **Perencanaan = lantai 4** dan **Arsip = lantai 5**. Tersisa **Hukum = lantai 2** (memenuhi syarat 2). Jadi lantai 4 ditempati **Bidang Perencanaan**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU7-011', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analitis — Pembagian Shift Piket',
                'q'     => 'Lima petugas posko perhubungan (**Dina, Eko, Fajar, Gita, dan Hadi**) mendapat jadwal piket masing-masing satu hari dari **Senin hingga Jumat** dengan ketentuan:
(1) Fajar piket pada hari Rabu.
(2) Dina piket tepat satu hari sebelum Gita.
(3) Eko piket tepat satu hari setelah Hadi.
(4) Dina tidak piket pada hari Kamis.

Petugas yang mendapat jadwal piket pada hari **Kamis** adalah...',
                'a'     => 'Dina',
                'b'     => 'Eko',
                'c'     => 'Fajar',
                'd'     => 'Gita',
                'e'     => 'Hadi',
                'exp'   => 'Karena Fajar di Rabu, dua pasangan berurutan (Dina–Gita) dan (Hadi–Eko) harus mengisi pasangan hari (Senin–Selasa) dan (Kamis–Jumat). Syarat (4) melarang Dina pada Kamis, sehingga **Dina = Senin, Gita = Selasa**, dan otomatis **Hadi = Kamis, Eko = Jumat**. Jadi petugas hari Kamis adalah **Hadi**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU7-012', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Kombinasi Tim Tugas',
                'q'     => 'Sebuah tim inspeksi beranggotakan **4 orang** dibentuk dari 3 auditor senior (**P, Q, R**) dan 3 auditor junior (**S, T, U**) dengan ketentuan:
(1) Tim harus memuat minimal 2 auditor senior.
(2) Jika P terpilih, maka T harus ikut terpilih.
(3) Q dan U tidak dapat berada dalam satu tim.
(4) R selalu terpilih sebagai ketua tim.

Apabila **Q dan S sudah dipastikan masuk tim** bersama R, anggota keempat yang **pasti** terpilih adalah...',
                'a'     => 'P',
                'b'     => 'U',
                'c'     => 'T',
                'd'     => 'P atau T',
                'e'     => 'T atau U',
                'exp'   => 'Tiga anggota sudah terisi: $\{R, Q, S\}$ (tinggal 1 slot dari kandidat $\{P, T, U\}$). Karena Q terpilih, syarat (3) menggugurkan **U**. Jika P dipilih, syarat (2) mewajibkan T juga masuk (butuh 2 slot, tidak muat), sehingga **P tidak mungkin terpilih**. Maka satu-satunya kandidat yang memenuhi seluruh syarat adalah **T** (tim: $\{R, Q, S, T\}$).',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU7-013', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Pemeringkatan Nilai',
                'q'     => 'Enam daerah (**K, L, M, N, O, dan P**) memperoleh skor Indeks SPBE yang seluruhnya berbeda dengan catatan:
(1) Skor M lebih tinggi daripada L, tetapi lebih rendah daripada K.
(2) Skor O lebih tinggi daripada K.
(3) Skor P lebih rendah daripada L, tetapi lebih tinggi daripada N.

Daerah yang menempati peringkat **ketiga tertinggi** dan **kedua terendah** berturut-turut adalah...',
                'a'     => 'M dan P',
                'b'     => 'K dan P',
                'c'     => 'M dan L',
                'd'     => 'L dan N',
                'e'     => 'K dan L',
                'exp'   => 'Menggabungkan ketiga syarat diperoleh urutan tunggal dari tertinggi ke terendah: **$O > K > M > L > P > N$**. Peringkat ketiga tertinggi adalah **M**, dan peringkat kedua terendah adalah **P**.',
            ],

            // === NUMERIK BERHITUNG (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU7-014', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Pecahan Bertingkat',
                'q'     => 'Nilai dari $\frac{1}{1 + \frac{1}{2 + \frac{1}{3}}}$ adalah...',
                'a'     => '$0{,}3$',
                'b'     => '$0{,}5$',
                'c'     => '$0{,}6$',
                'd'     => '$0{,}7$',
                'e'     => '$0{,}8$',
                'exp'   => 'Hitung dari bawah ke atas: $2 + \frac{1}{3} = \frac{7}{3}$, lalu $\frac{1}{7/3} = \frac{3}{7}$. Selanjutnya $1 + \frac{3}{7} = \frac{10}{7}$, sehingga $\frac{1}{10/7} = \frac{7}{10} = \mathbf{0{,}7}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU7-015', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Bilangan Berpangkat & Akar',
                'q'     => 'Hasil dari $\frac{2^8 \times 4^3}{8^4} + \sqrt{225}$ adalah...',
                'a'     => '17',
                'b'     => '19',
                'c'     => '21',
                'd'     => '23',
                'e'     => '31',
                'exp'   => 'Ubah ke basis 2: $4^3 = (2^2)^3 = 2^6$ dan $8^4 = (2^3)^4 = 2^{12}$. Maka $\frac{2^8 \times 2^6}{2^{12}} = \frac{2^{14}}{2^{12}} = 2^2 = 4$. Ditambah $\sqrt{225} = 15$, hasilnya $4 + 15 = \mathbf{19}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU7-016', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Persen & Desimal',
                'q'     => 'Nilai dari $37{,}5\% \times 160 + 0{,}25 \times 48 - \frac{3}{5} \times 35$ adalah...',
                'a'     => '45',
                'b'     => '47',
                'c'     => '48',
                'd'     => '49',
                'e'     => '51',
                'exp'   => 'Ubah ke pecahan sederhana: $37{,}5\% = \frac{3}{8}$, sehingga $\frac{3}{8} \times 160 = 60$. Kemudian $0{,}25 \times 48 = 12$ dan $\frac{3}{5} \times 35 = 21$. Hasil akhir: $60 + 12 - 21 = \mathbf{51}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU7-017', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Sifat Aljabar Selisih Kuadrat',
                'q'     => 'Hasil dari $\frac{73^2 - 27^2}{46} + 14 \times 5$ adalah...',
                'a'     => '170',
                'b'     => '160',
                'c'     => '150',
                'd'     => '146',
                'e'     => '124',
                'exp'   => 'Gunakan identitas $a^2 - b^2 = (a - b)(a + b)$: $\frac{(73 - 27)(73 + 27)}{46} = \frac{46 \times 100}{46} = 100$. Maka $100 + (14 \times 5) = 100 + 70 = \mathbf{170}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU7-018', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Operasi Pecahan Campuran',
                'q'     => 'Nilai dari $4\frac{1}{3} - 1\frac{5}{6} + 2\frac{1}{2}$ adalah...',
                'a'     => '$4\frac{1}{3}$',
                'b'     => '$4\frac{2}{3}$',
                'c'     => '$5$',
                'd'     => '$5\frac{1}{6}$',
                'e'     => '$5\frac{1}{3}$',
                'exp'   => 'Samakan penyebut menjadi 6: $4\frac{2}{6} - 1\frac{5}{6} + 2\frac{3}{6} = \frac{26 - 11 + 15}{6} = \frac{30}{6} = \mathbf{5}$.',
            ],

            // === NUMERIK DERET (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU7-019', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Kombinasi Kali & Tambah',
                'q'     => 'Tentukan dua bilangan berikutnya pada barisan berikut:
**3, 6, 8, 16, 18, 36, 38, ..., ...**',
                'a'     => '40, 80',
                'b'     => '76, 78',
                'c'     => '74, 76',
                'd'     => '76, 152',
                'e'     => '42, 84',
                'exp'   => 'Pola operasi bergantian adalah **$\times 2$, lalu $+2$**: $3 \xrightarrow{\times 2} 6 \xrightarrow{+2} 8 \xrightarrow{\times 2} 16 \xrightarrow{+2} 18 \xrightarrow{\times 2} 36 \xrightarrow{+2} 38$. Maka dua suku berikutnya: $38 \times 2 = \mathbf{76}$ dan $76 + 2 = \mathbf{78}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU7-020', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Pengurangan Bertingkat',
                'q'     => 'Bilangan yang tepat untuk melanjutkan barisan berikut adalah:
**120, 117, 111, 102, 90, 75, ...**',
                'a'     => '63',
                'b'     => '60',
                'c'     => '59',
                'd'     => '57',
                'e'     => '54',
                'exp'   => 'Selisih antarsuku berkurang kelipatan 3: $-3, -6, -9, -12, -15$. Maka selisih berikutnya adalah $-18$, sehingga $75 - 18 = \mathbf{57}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU7-021', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Dua Larik Selang-Seling',
                'q'     => 'Tentukan dua bilangan berikutnya pada barisan:
**5, 40, 10, 34, 20, 28, 40, 22, ..., ...**',
                'a'     => '80, 16',
                'b'     => '60, 16',
                'c'     => '80, 18',
                'd'     => '64, 16',
                'e'     => '80, 14',
                'exp'   => 'Terdapat dua larik berselang-seling: larik ganjil ($5, 10, 20, 40, \dots$ berpola $\times 2 \implies \mathbf{80}$) dan larik genap ($40, 34, 28, 22, \dots$ berpola $-6 \implies \mathbf{16}$).',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU7-022', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Pola Rekursif & Eksponensial',
                'q'     => 'Bilangan yang tepat untuk melanjutkan barisan berikut adalah:
**2, 5, 14, 41, 122, ...**',
                'a'     => '243',
                'b'     => '245',
                'c'     => '363',
                'd'     => '364',
                'e'     => '365',
                'exp'   => 'Pola suku berikutnya adalah $U_{n+1} = 3U_n - 1$ (atau selisih $+3, +9, +27, +81, +243$). Maka $122 \times 3 - 1 = 366 - 1 = \mathbf{365}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU7-023', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Bertingkat',
                'q'     => 'Huruf yang tepat untuk melanjutkan barisan berikut adalah:
**A, C, F, J, O, ...**',
                'a'     => 'S',
                'b'     => 'T',
                'c'     => 'U',
                'd'     => 'V',
                'e'     => 'W',
                'exp'   => 'Konversi ke urutan alfabet: A(1), C(3), F(6), J(10), O(15). Beda posisi meningkat bertahap: $+2, +3, +4, +5$. Selanjutnya $+6 \implies 15 + 6 = 21$, yaitu huruf **U**.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU7-024', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Volume Bangun Ruang',
                'q'     => 'Sebuah wadah berbentuk kubus memiliki panjang rusuk $10\text{ cm}$, sedangkan sebuah kotak berbentuk balok berukuran panjang $12\text{ cm}$, lebar $10\text{ cm}$, dan tinggi $8\text{ cm}$.
Jika $P$ adalah volume kubus ($\text{cm}^3$) dan $Q$ adalah volume balok ($\text{cm}^3$), hubungan yang benar antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => 'Volume kubus $P = 10^3 = 1.000\text{ cm}^3$. Volume balok $Q = 12 \times 10 \times 8 = 960\text{ cm}^3$. Karena $1.000 > 960$, maka **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU7-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Perbandingan Kuantitatif — Diskon Bertingkat',
                'q'     => 'Harga awal sebuah perangkat tablet adalah Rp4.000.000. Toko M memberikan diskon tunggal sebesar $40\%$, sedangkan Toko N memberikan diskon bertingkat $25\% + 20\%$.
Jika $P$ adalah harga bayar di Toko M dan $Q$ adalah harga bayar di Toko N, hubungan yang benar antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P - Q = \text{Rp}200.000$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => 'Di Toko M: $P = 4.000.000 \times (1 - 0{,}40) = \text{Rp}2.400.000$. Di Toko N: setelah diskon $25\%$ menjadi $75\%$, lalu diskon $20\%$ dari sisanya menjadi $0{,}75 \times 0{,}80 = 0{,}60$, sehingga $Q = 4.000.000 \times 0{,}60 = \text{Rp}2.400.000$. Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU7-026', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Perbandingan Kuantitatif — Statistika Rata-Rata Gabungan',
                'q'     => 'Nilai rata-rata evaluasi $12$ peserta Kelas A adalah $75$, sedangkan nilai rata-rata evaluasi $8$ peserta Kelas B adalah $85$.
Jika $P$ adalah nilai rata-rata gabungan seluruh peserta Kelas A dan Kelas B, serta $Q = 80$, hubungan yang tepat adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = Q + 2$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => 'Rata-rata gabungan $P = \frac{(12 \times 75) + (8 \times 85)}{12 + 8} = \frac{900 + 680}{20} = \frac{1.580}{20} = 79$. Karena $Q = 80$, maka **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU7-027', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Perbandingan Kuantitatif — Persamaan Kuadrat & Ketidaktentuan',
                'q'     => 'Diketahui bilangan real $x$ memenuhi $x^2 = 16$ dan $y = 4$.
Jika $P = x + 2$ dan $Q = y + 2$, maka hubungan yang paling tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => 'Hubungan antara $P$ dan $Q$ tidak dapat ditentukan secara pasti',
                'e'     => '$P - Q = 4$',
                'exp'   => 'Dari $x^2 = 16$ diperoleh dua kemungkinan: $x = 4$ atau $x = -4$, sedangkan $Q = 4 + 2 = 6$. Jika $x = 4$, maka $P = 6$ ($P = Q$). Jika $x = -4$, maka $P = -2$ ($P < Q$). Karena terdapat lebih dari satu kemungkinan hubungan, **hubungan $P$ dan $Q$ tidak dapat ditentukan secara pasti**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU7-028', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Cerita — Kecepatan Berpapasan',
                'q'     => 'Kota A dan Kota B berjarak $270\text{ km}$. Pada pukul $07.00$, mobil patroli berangkat dari Kota A menuju Kota B dengan kecepatan rata-rata $50\text{ km/jam}$. Pada waktu yang sama, bus dinas berangkat dari Kota B menuju Kota A melalui jalur yang sama dengan kecepatan rata-rata $40\text{ km/jam}$. Pada pukul berapakah kedua kendaraan tersebut berpapasan?',
                'a'     => 'Pukul 09.00',
                'b'     => 'Pukul 09.15',
                'c'     => 'Pukul 09.30',
                'd'     => 'Pukul 09.45',
                'e'     => 'Pukul 10.00',
                'exp'   => 'Waktu berpapasan dengan jam berangkat sama: $t = \frac{S}{v_1 + v_2} = \frac{270}{50 + 40} = \frac{270}{90} = 3\text{ jam}$. Jadi keduanya berpapasan pada $07.00 + 3\text{ jam} = \mathbf{10.00}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU7-029', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Cerita — Kecepatan Menyusul',
                'q'     => 'Sebuah truk logistik berangkat dari gudang pada pukul $07.30$ dengan kecepatan rata-rata $60\text{ km/jam}$. Tiga puluh menit kemudian (pukul $08.00$), mobil pengawal berangkat dari gudang yang sama melalui jalur yang sama dengan kecepatan rata-rata $80\text{ km/jam}$ untuk menyusul truk tersebut. Pada pukul berapakah mobil pengawal tepat menyusul truk?',
                'a'     => 'Pukul 09.00',
                'b'     => 'Pukul 09.30',
                'c'     => 'Pukul 09.45',
                'd'     => 'Pukul 10.00',
                'e'     => 'Pukul 10.30',
                'exp'   => 'Saat pukul $08.00$, truk sudah menempuh selisih jarak $S_0 = 60 \times 0{,}5 = 30\text{ km}$. Waktu menyusul: $t = \frac{S_0}{v_2 - v_1} = \frac{30}{80 - 60} = 1{,}5\text{ jam}$ ($1\text{ jam } 30\text{ menit}$). Maka mobil menyusul pada $08.00 + 1\text{ jam } 30\text{ menit} = \mathbf{09.30}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU7-030', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Cerita — Persentase Kenaikan',
                'q'     => 'Jumlah penumpang harian bus angkutan perkotaan meningkat dari $1.250$ orang pada bulan Januari menjadi $1.550$ orang pada bulan Februari. Persentase kenaikan jumlah penumpang harian tersebut adalah...',
                'a'     => '$18\%$',
                'b'     => '$20\%$',
                'c'     => '$22\%$',
                'd'     => '$24\%$',
                'e'     => '$25\%$',
                'exp'   => 'Kenaikan = $1.550 - 1.250 = 300$ penumpang. Persentase kenaikan = $\frac{300}{1.250} \times 100\% = \frac{6}{25} \times 100\% = \mathbf{24\%}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU7-031', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Cerita — Peluang Dua Dadu',
                'q'     => 'Dua buah dadu bersisi enam yang setimbang dilempar secara bersamaan satu kali. Peluang munculnya kedua mata dadu berjumlah **8** adalah...',
                'a'     => '$\frac{5}{36}$',
                'b'     => '$\frac{1}{6}$',
                'c'     => '$\frac{1}{9}$',
                'd'     => '$\frac{7}{36}$',
                'e'     => '$\frac{2}{9}$',
                'exp'   => 'Total ruang sampel $n(S) = 6 \times 6 = 36$. Pasangan mata dadu berjumlah 8 ada $5$ kejadian: $(2,6), (3,5), (4,4), (5,3), (6,2)$. Jadi peluangnya adalah $\mathbf{\frac{5}{36}}$.',
            ],

            // === FIGURAL SVG (4 soal) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU7-032', 'diff' => 'sedang', 'ans' => 'C', 'svg' => $svgScaleSeries,
                'ref'   => 'TIU Figural — Seri Skala Membesar-Mengecil & Warna',
                'q'     => 'Perhatikan urutan empat kotak pada gambar di atas dari kiri ke kanan. Gambar yang paling tepat untuk mengisi kotak kelima bertanda **(?)** adalah...',
                'a'     => 'Lingkaran besar berwarna biru',
                'b'     => 'Lingkaran kecil berwarna biru',
                'c'     => 'Lingkaran kecil berwarna hijau',
                'd'     => 'Lingkaran besar berwarna hijau',
                'e'     => 'Lingkaran sedang berwarna hijau',
                'exp'   => 'Terdapat dua pola simultan: ukuran lingkaran mengikuti siklus simetris **kecil $\to$ sedang $\to$ besar $\to$ sedang $\to$ kecil**, dan warna berganti selang-seling **hijau $\to$ biru $\to$ hijau $\to$ biru $\to$ hijau**. Jadi kotak kelima adalah **lingkaran kecil berwarna hijau**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU7-033', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgDiagShift3x3,
                'ref'   => 'TIU Figural — Pergeseran Kisi 3x3 Diagonal',
                'q'     => 'Perhatikan perpindahan titik biru pada kisi $3 \times 3$ dari kotak pertama hingga keempat di atas. Posisi titik biru yang tepat pada kotak kelima bertanda **(?)** adalah...',
                'a'     => 'Baris 1, Kolom 3 (Kanan Atas)',
                'b'     => 'Baris 3, Kolom 1 (Kiri Bawah)',
                'c'     => 'Baris 3, Kolom 3 (Kanan Bawah)',
                'd'     => 'Baris 2, Kolom 3 (Tengah Kanan)',
                'e'     => 'Baris 1, Kolom 1 (Kiri Atas)',
                'exp'   => 'Titik biru bergerak maju lalu memantul sepanjang **diagonal utama** kisi $3 \times 3$: $(1,1) \to (2,2) \to (3,3) \to (2,2) \to \mathbf{(1,1)}$. Jadi posisi kelima kembali ke **Baris 1, Kolom 1 (Kiri Atas)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU7-034', 'diff' => 'sedang', 'ans' => 'D', 'svg' => $svgOddPolygon,
                'ref'   => 'TIU Figural — Ketidaksamaan Jumlah Sudut Poligon',
                'q'     => 'Perhatikan kelima poligon berlabel A sampai E pada gambar di atas. Berdasarkan sifat **jumlah sudutnya**, manakah satu bangun yang **berbeda** dari keempat bangun lainnya?',
                'a'     => 'Gambar A (Persegi)',
                'b'     => 'Gambar B (Segienam)',
                'c'     => 'Gambar C (Segidelapan)',
                'd'     => 'Gambar D (Segilima)',
                'e'     => 'Gambar E (Trapesium)',
                'exp'   => 'Gambar A ($4$ sudut), B ($6$ sudut), C ($8$ sudut), dan E ($4$ sudut) seluruhnya merupakan poligon berjumlah sudut **genap**, sedangkan **Gambar D (Segilima)** adalah satu-satunya poligon berjumlah sudut **ganjil ($5$ sudut)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU7-035', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgOuterFrameAnalogy,
                'ref'   => 'TIU Figural — Analogi Penambahan Bingkai Luar',
                'q'     => 'Perhatikan analogi gambar di atas: **segitiga kecil biru penuh** berubah menjadi **segitiga kecil biru penuh di dalam bingkai luar segitiga lebih besar tanpa isi warna**. Dengan pola transformasi yang sama, **persegi kecil hijau penuh** akan berubah menjadi...',
                'a'     => 'Persegi besar hijau penuh tanpa bingkai luar',
                'b'     => 'Persegi kecil hijau penuh di dalam bingkai lingkaran besar',
                'c'     => 'Segitiga kecil hijau penuh di dalam bingkai persegi besar',
                'd'     => 'Dua persegi kecil hijau berdampingan tanpa bingkai',
                'e'     => 'Persegi kecil hijau penuh di dalam bingkai luar persegi lebih besar tanpa isi warna',
                'exp'   => 'Transformasi analoginya adalah **mempertahankan bangun asli di bagian dalam** (bentuk dan warna tetap) lalu **menambahkan bingkai luar berbentuk bangun sejenis berukuran lebih besar tanpa isi warna**. Maka persegi kecil hijau penuh menjadi **persegi kecil hijau penuh di dalam bingkai luar persegi lebih besar tanpa isi warna**.',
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
