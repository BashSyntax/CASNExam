<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket6TiuSeeder extends Seeder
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

        // 4 Custom Brand-New SVG Figural Graphics for Paket 6
        // 1. Seri Pengurangan Bintang & Penambahan Kotak: (4★,1■) -> (3★,2■) -> (2★,3■) -> ? (1★,4■)
        $svgStarBoxMinus = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: 4 bintang emas + 1 kotak biru
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . $this->starPolygon(31, 38) . $this->starPolygon(47, 38) . $this->starPolygon(63, 38) . $this->starPolygon(79, 38)
            . '<rect x="49" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            // Box 2: 3 bintang emas + 2 kotak biru
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . $this->starPolygon(139, 38) . $this->starPolygon(155, 38) . $this->starPolygon(171, 38)
            . '<rect x="141" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            . '<rect x="157" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            // Box 3: 2 bintang emas + 3 kotak biru
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . $this->starPolygon(247, 38) . $this->starPolygon(263, 38)
            . '<rect x="233" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            . '<rect x="249" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            . '<rect x="265" y="64" width="12" height="12" fill="#2563eb" stroke="#1e3a8a" stroke-width="1.2"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Rotasi Huruf L Berlawanan Arah Jarum Jam (90 derajat CCW tiap langkah) dengan titik merah di siku
        $svgLetterLRotate = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: L tegak (siku kiri bawah)
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="37,33 48,33 48,66 69,66 69,77 37,77" fill="#0ea5e9" stroke="#0f294a" stroke-width="1.5"/>'
            . '<circle cx="42.5" cy="71.5" r="3.5" fill="#dc2626" stroke="none"/>'
            // Box 2: Putar 90 derajat CCW (siku kanan bawah, batang panjang mendatar ke kiri, kaki pendek ke atas)
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="133,73 133,62 166,62 166,41 177,41 177,73" fill="#0ea5e9" stroke="#0f294a" stroke-width="1.5"/>'
            . '<circle cx="171.5" cy="67.5" r="3.5" fill="#dc2626" stroke="none"/>'
            // Box 3: Putar 180 derajat CCW (siku kanan atas, batang panjang ke bawah di kanan, kaki pendek ke kiri di atas)
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#fff"/>'
            . '<polygon points="273,77 262,77 262,44 241,44 241,33 273,33" fill="#0ea5e9" stroke="#0f294a" stroke-width="1.5"/>'
            . '<circle cx="267.5" cy="38.5" r="3.5" fill="#dc2626" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Ketidaksamaan Bangun Berlubang vs Solid: A, B, D, E berlubang di tengah; C segitiga solid penuh
        $svgHollowVsSolid = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="1.8">'
            // A: Lingkaran berlubang
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<circle cx="52" cy="50" r="22" fill="#3b82f6"/>'
            . '<circle cx="52" cy="50" r="10" fill="#fff"/>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: Persegi berlubang
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<rect x="120" y="30" width="40" height="40" fill="#3b82f6"/>'
            . '<rect x="131" y="41" width="18" height="18" fill="#fff"/>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: Segitiga solid penuh (BERBEDA)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="228,27 251,69 205,69" fill="#3b82f6"/>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: Segienam berlubang
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="316,28 335,39 335,61 316,72 297,61 297,39" fill="#3b82f6"/>'
            . '<polygon points="316,40 325,45 325,55 316,60 307,55 307,45" fill="#fff"/>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Belah ketupat berlubang
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#fff"/>'
            . '<polygon points="404,27 426,50 404,73 382,50" fill="#3b82f6"/>'
            . '<polygon points="404,39 414,50 404,61 394,50" fill="#fff"/>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Analogi Pencerminan Vertikal (sumbu cermin vertikal putus-putus merah)
        $svgMirrorAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Kiri 1: Segitiga siku-siku biru (siku di kiri bawah, titik merah di kanan bawah)
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="30,33 30,77 78,77" fill="#93c5fd"/>'
            . '<circle cx="76" cy="77" r="4.5" fill="#dc2626" stroke="none"/>'
            // Garis cermin vertikal 1
            . '<line x1="108" y1="18" x2="108" y2="92" stroke="#dc2626" stroke-width="2" stroke-dasharray="4,3"/>'
            // Kanan 1: Hasil cermin vertikal (siku di kanan bawah, titik merah di kiri bawah)
            . '<rect x="122" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="186,33 186,77 138,77" fill="#93c5fd"/>'
            . '<circle cx="140" cy="77" r="4.5" fill="#dc2626" stroke="none"/>'
            // Pemisah ::
            . '<text x="211" y="61" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // Kiri 2: Trapesium siku-siku hijau (sisi tegak di kiri, titik oranye di sudut kanan atas)
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="252,33 284,33 300,77 252,77" fill="#86efac"/>'
            . '<circle cx="284" cy="33" r="4.5" fill="#ea580c" stroke="none"/>'
            // Garis cermin vertikal 2
            . '<line x1="331" y1="18" x2="331" y2="92" stroke="#dc2626" stroke-width="2" stroke-dasharray="4,3"/>'
            // Kanan 2: ?
            . '<rect x="346" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="379" y="65" font-size="28" font-weight="bold" fill="#16a34a" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 6 Questions (Balanced answers: 7A, 7B, 7C, 7D, 7E)
        $items = [
            // === VERBAL ANALOGI (4 soal: Alat Musik, Arsitektur, Fisika) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU6-001', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analogi — Alat Musik & Cara Memainkan',
                'q'     => '**ANGKLUNG : DIGOYANG** = **SASANDO : ...**',
                'a'     => 'Ditiup',
                'b'     => 'Digesek',
                'c'     => 'Dipetik',
                'd'     => 'Dipukul',
                'e'     => 'Ditekan',
                'exp'   => 'Hubungan alat musik tradisional dan cara memainkannya: angklung dimainkan dengan cara digoyang, sebagaimana sasando (alat musik berdawai asal Pulau Rote, NTT) dimainkan dengan cara **dipetik**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU6-002', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Arsitektur & Struktur Penyangga',
                'q'     => '**PILAR : ATAP** = **FONDASI : ...**',
                'a'     => 'Bangunan',
                'b'     => 'Semen',
                'c'     => 'Tukang',
                'd'     => 'Cat',
                'e'     => 'Pagar',
                'exp'   => 'Hubungan elemen struktur dan objek yang disangganya: pilar berfungsi menyangga atap, sedangkan fondasi berfungsi menyangga keseluruhan **bangunan**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU6-003', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Fisika (Besaran & Alat Ukur)',
                'q'     => '**TEKANAN UDARA : BAROMETER** = **KUAT ARUS LISTRIK : ...**',
                'a'     => 'Higrometer',
                'b'     => 'Anemometer',
                'c'     => 'Voltmeter',
                'd'     => 'Amperemeter',
                'e'     => 'Kalorimeter',
                'exp'   => 'Hubungan besaran fisika dan alat ukurnya: tekanan udara diukur menggunakan barometer, sedangkan kuat arus listrik diukur menggunakan **amperemeter**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU6-004', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Profesi & Karya Rancangan',
                'q'     => '**ARSITEK : DENAH** = **KOMPONIS : ...**',
                'a'     => 'Panggung',
                'b'     => 'Partitur',
                'c'     => 'Konduktor',
                'd'     => 'Penonton',
                'e'     => 'Mikrofon',
                'exp'   => 'Hubungan perancang dan cetak biru/notasi karyanya: arsitek menyusun denah rancangan bangunan, sedangkan komponis menyusun **partitur** (naskah notasi musik).',
            ],

            // === VERBAL SILOGISME 3 PREMIS (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU6-005', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — 3 Premis (Silogisme Hipotetis & Modus Tollens)',
                'q'     => 'Premis 1: Jika seorang ASN mengikuti diklat kepemimpinan, maka ia menyusun proyek perubahan. Premis 2: Jika ia menyusun proyek perubahan, maka proyek tersebut diuji di hadapan penguji. Premis 3: Proyek milik Dimas tidak diuji di hadapan penguji. Kesimpulan yang paling sah adalah...',
                'a'     => 'Dimas mengikuti diklat kepemimpinan tanpa menyusun proyek perubahan',
                'b'     => 'Dimas menyusun proyek perubahan tetapi jadwal ujiannya ditunda',
                'c'     => 'Sebagian proyek perubahan tidak diuji di hadapan penguji',
                'd'     => 'Dimas adalah penguji dalam diklat kepemimpinan',
                'e'     => 'Dimas tidak mengikuti diklat kepemimpinan',
                'exp'   => 'Dari $P \to Q$ dan $Q \to R$ diperoleh $P \to R$. Karena diketahui $\neg R$ (proyek Dimas tidak diuji), dengan **modus tollens** disimpulkan $\neg P$, yaitu **Dimas tidak mengikuti diklat kepemimpinan**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU6-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — 3 Premis (Kuantor Universal & Eksistensial)',
                'q'     => 'Premis 1: Semua anggota tim audit internal menguasai standar akuntansi pemerintahan. Premis 2: Semua orang yang menguasai standar akuntansi pemerintahan memahami penyusunan laporan neraca. Premis 3: Sebagian pegawai bagian perencanaan adalah anggota tim audit internal. Kesimpulan yang sah adalah...',
                'a'     => 'Sebagian pegawai bagian perencanaan memahami penyusunan laporan neraca',
                'b'     => 'Semua pegawai bagian perencanaan adalah anggota tim audit internal',
                'c'     => 'Tidak ada pegawai bagian perencanaan yang memahami laporan neraca',
                'd'     => 'Semua orang yang memahami laporan neraca bekerja di bagian perencanaan',
                'e'     => 'Sebagian anggota tim audit internal tidak memahami laporan neraca',
                'exp'   => 'Dari Premis 1 & 2, setiap anggota tim audit internal ($A \subset B \subset C$) pasti memahami penyusunan laporan neraca. Karena sebagian pegawai bagian perencanaan termasuk anggota tim audit internal, maka **sebagian pegawai bagian perencanaan memahami penyusunan laporan neraca**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU6-007', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — 3 Premis (Negasi Universal)',
                'q'     => 'Premis 1: Semua naskah dinas yang bersifat rahasia diberi kode sandi khusus. Premis 2: Tidak ada dokumen berkode sandi khusus yang boleh dikirim melalui surel pribadi. Premis 3: Surat keputusan mutasi pejabat tertentu merupakan naskah dinas yang bersifat rahasia. Kesimpulan yang paling tepat adalah...',
                'a'     => 'Surat keputusan mutasi pejabat boleh dikirim melalui surel pribadi jika disetujui rekan kerja',
                'b'     => 'Sebagian naskah dinas rahasia tidak diberi kode sandi khusus',
                'c'     => 'Surat keputusan mutasi pejabat tertentu tidak boleh dikirim melalui surel pribadi',
                'd'     => 'Semua dokumen yang dikirim melalui surel resmi adalah surat mutasi pejabat',
                'e'     => 'Tidak ada naskah dinas yang menggunakan kode sandi khusus',
                'exp'   => 'Surat keputusan mutasi pejabat termasuk naskah rahasia $\implies$ diberi kode sandi khusus $\implies$ **tidak boleh dikirim melalui surel pribadi**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU6-008', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — 3 Premis (Disjungsi & Modus Ponens)',
                'q'     => 'Premis 1: Rapat koordinasi dilaksanakan di Ruang Melati atau dilaksanakan secara daring. Premis 2: Jika rapat koordinasi dilaksanakan secara daring, maka seluruh peserta wajib menyalakan kamera. Premis 3: Rapat koordinasi hari ini tidak dilaksanakan di Ruang Melati. Kesimpulan yang sah adalah...',
                'a'     => 'Rapat koordinasi hari ini dibatalkan seluruhnya',
                'b'     => 'Sebagian peserta diperbolehkan mematikan kamera',
                'c'     => 'Ruang Melati digunakan untuk rapat koordinasi secara daring',
                'd'     => 'Seluruh peserta rapat koordinasi hari ini wajib menyalakan kamera',
                'e'     => 'Rapat koordinasi tidak dilaksanakan secara daring',
                'exp'   => 'Dari $P \lor Q$ dan $\neg P$ (silogisme disjungtif) diperoleh $Q$ (rapat dilaksanakan secara daring). Dengan $Q \to R$ (modus ponens) disimpulkan $R$: **seluruh peserta wajib menyalakan kamera**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU6-009', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — 3 Premis (Sebagian & Kontrapositif)',
                'q'     => 'Premis 1: Semua penerima beasiswa tugas belajar wajib lulus tes bahasa Inggris. Premis 2: Semua peserta yang lulus tes bahasa Inggris memperoleh sertifikat kompetensi. Premis 3: Sebagian pendaftar beasiswa tidak memperoleh sertifikat kompetensi. Kesimpulan yang paling sah adalah...',
                'a'     => 'Semua pendaftar beasiswa tidak lulus tes bahasa Inggris',
                'b'     => 'Sebagian pendaftar beasiswa bukan penerima beasiswa tugas belajar',
                'c'     => 'Semua pemilik sertifikat kompetensi adalah penerima beasiswa tugas belajar',
                'd'     => 'Sebagian penerima beasiswa tugas belajar tidak memperoleh sertifikat kompetensi',
                'e'     => 'Tidak ada pendaftar beasiswa yang menerima beasiswa tugas belajar',
                'exp'   => 'Setiap penerima beasiswa ($A$) pasti lulus tes bahasa Inggris ($B$) dan pasti mendapat sertifikat kompetensi ($C$). Kontrapositifnya: siapa pun yang **tidak** memperoleh sertifikat kompetensi ($\neg C$) pasti **bukan** penerima beasiswa ($\neg A$). Karena sebagian pendaftar termasuk $\neg C$, maka **sebagian pendaftar beasiswa bukan penerima beasiswa tugas belajar**.',
            ],

            // === VERBAL ANALITIS (4 soal: Meja Melingkar, Rute Kunjungan, Jadwal Piket Lab, Peringkat) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU6-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Posisi Meja Melingkar',
                'q'     => 'Enam kepala bidang — **Arif, Bela, Candra, Dini, Eko, dan Fajar** — duduk mengelilingi meja bundar dengan enam kursi berjarak sama. Ketentuan tempat duduknya adalah: (1) Arif duduk tepat berhadapan dengan Dini; (2) Bela duduk bersebelahan dengan Arif; (3) Candra duduk tepat berhadapan dengan Bela; (4) Eko tidak duduk bersebelahan dengan Arif. Siapakah yang duduk **tepat di antara Bela dan Dini**?',
                'a'     => 'Arif',
                'b'     => 'Candra',
                'c'     => 'Eko',
                'd'     => 'Fajar',
                'e'     => 'Tidak dapat ditentukan',
                'exp'   => 'Misalkan kursi bernomor 1–6 melingkar. Letakkan Arif di kursi 1, maka Dini di kursi 4 (berhadapan). Bela di sebelah Arif (misal kursi 2), maka Candra di kursi 5 (berhadapan dengan Bela). Tersisa kursi 3 dan 6 untuk Eko dan Fajar. Karena Eko tidak bersebelahan dengan Arif (kursi 1), Eko tidak mungkin di kursi 6, sehingga **Eko = kursi 3** dan Fajar = kursi 6. Dengan demikian kursi di antara Bela (2) dan Dini (4) ditempati **Eko** (hasil identik meski arah putaran dibalik).',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU6-011', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Rute Kunjungan Dinas',
                'q'     => 'Tim inspektorat akan mengunjungi lima kecamatan (**K, L, M, N, O**) secara berurutan dari tujuan ke-1 sampai ke-5 dalam satu hari dengan ketentuan: (1) Kecamatan O menjadi tujuan pertama; (2) Kecamatan O dikunjungi lebih awal daripada N dengan tepat satu kecamatan di antara keduanya; (3) Kecamatan M harus dikunjungi tepat sebelum Kecamatan K; (4) Kecamatan L tidak boleh menjadi tujuan pertama maupun terakhir. Kecamatan yang dikunjungi pada **urutan kedua dan keempat** berturut-turut adalah...',
                'a'     => 'L dan M',
                'b'     => 'M dan K',
                'c'     => 'L dan K',
                'd'     => 'N dan M',
                'e'     => 'K dan N',
                'exp'   => 'Dari syarat (1) dan (2): urutan 1 = **O** dan urutan 3 = **N** (tepat satu kecamatan di antara O dan N). Slot tersisa adalah 2, 4, dan 5. Syarat (3) mengharuskan pasangan berurutan **M–K**, yang hanya muat di urutan 4 dan 5 (M = 4, K = 5). Slot terakhir yaitu urutan 2 ditempati **L** (memenuhi syarat bukan pertama/terakhir). Urutan lengkap: **O – L – N – M – K**, sehingga urutan ke-2 dan ke-4 adalah **L dan M**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU6-012', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analitis — Jadwal Piket Laboratorium',
                'q'     => 'Lima analis laboratorium (**P, Q, R, S, T**) dijadwalkan piket masing-masing tepat satu hari dari **Senin hingga Jumat**. Aturannya: (1) Q bertugas pada hari Kamis; (2) R bertugas tepat dua hari setelah P; (3) S bertugas lebih awal daripada T, tetapi S tidak bertugas pada hari Senin. Analis yang bertugas pada hari **Selasa dan Jumat** berturut-turut adalah...',
                'a'     => 'P dan T',
                'b'     => 'R dan S',
                'c'     => 'T dan R',
                'd'     => 'P dan S',
                'e'     => 'S dan T',
                'exp'   => 'Hari tersedia selain Kamis (Q) adalah Senin (1), Selasa (2), Rabu (3), dan Jumat (5). Pasangan $R = P + 2$ yang mungkin hanyalah (P=Senin, R=Rabu) atau (P=Rabu, R=Jumat). Jika P=Rabu dan R=Jumat, tersisa Senin & Selasa untuk S < T sehingga S=Senin (melanggar syarat S bukan Senin). Maka satu-satunya jadwal sah adalah: **Senin=P, Selasa=S, Rabu=R, Kamis=Q, Jumat=T**. Jadi Selasa dan Jumat adalah **S dan T**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU6-013', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Peringkat Uji Kompetensi',
                'q'     => 'Lima peserta uji kompetensi penyuluh (**Ayu, Bagas, Citra, Doni, dan Erna**) memperoleh skor yang semuanya berbeda. Diketahui: (1) Skor Citra lebih tinggi daripada Ayu, tetapi lebih rendah daripada Erna; (2) Skor Doni lebih rendah daripada Bagas, tetapi lebih tinggi daripada Ayu; (3) Skor Bagas lebih rendah daripada Citra. Siapakah peserta yang meraih **skor tertinggi ketiga**?',
                'a'     => 'Citra',
                'b'     => 'Bagas',
                'c'     => 'Doni',
                'd'     => 'Ayu',
                'e'     => 'Erna',
                'exp'   => 'Gabungkan seluruh pertidaksamaan: dari (1) $E > C > A$, dari (3) $C > B$, dan dari (2) $B > D > A$. Urutan tunggal dari tertinggi ke terendah adalah **Erna > Citra > Bagas > Doni > Ayu**. Maka peringkat ketiga adalah **Bagas**.',
            ],

            // === NUMERIK BERHITUNG (5 soal: Persen Bertingkat, Aljabar Kuadrat, Operasi Campuran, Akar) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU6-014', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Persen Bertingkat (Diskon & Pajak)',
                'q'     => 'Harga dasar sebuah proyektor ruang rapat adalah Rp4.000.000. Penyedia memberikan diskon bertingkat **20%**, kemudian tambahan diskon **10%** dari harga setelah diskon pertama. Setelah itu dikenakan pajak **10%** dari harga setelah kedua diskon. Harga akhir yang harus dibayar adalah...',
                'a'     => 'Rp2.880.000',
                'b'     => 'Rp3.080.000',
                'c'     => 'Rp3.120.000',
                'd'     => 'Rp3.168.000',
                'e'     => 'Rp3.200.000',
                'exp'   => 'Setelah diskon 20%: $4.000.000 \times 0,8 = 3.200.000$. Setelah diskon tambahan 10%: $3.200.000 \times 0,9 = 2.880.000$. Ditambah pajak 10%: $2.880.000 \times 1,1 = \mathbf{Rp3.168.000}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU6-015', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Aljabar Selisih Kuadrat',
                'q'     => 'Nilai dari $\frac{87^2 - 13^2}{87 - 13} + (25^2 - 24^2)$ adalah...',
                'a'     => '149',
                'b'     => '139',
                'c'     => '125',
                'd'     => '151',
                'e'     => '147',
                'exp'   => 'Gunakan identitas $a^2 - b^2 = (a - b)(a + b)$: $\frac{(87 - 13)(87 + 13)}{87 - 13} = 87 + 13 = 100$. Sementara $25^2 - 24^2 = (25 - 24)(25 + 24) = 1 \times 49 = 49$. Jadi totalnya $100 + 49 = \mathbf{149}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU6-016', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Operasi Campuran Pecahan & Desimal',
                'q'     => 'Hasil dari $3\frac{3}{4} \div 1,25 + 2\frac{2}{5} \times 1,5 - 0,6$ adalah...',
                'a'     => '5,4',
                'b'     => '5,8',
                'c'     => '6,0',
                'd'     => '6,4',
                'e'     => '7,2',
                'exp'   => 'Ubah ke desimal: $3,75 \div 1,25 = 3$. Lalu $2,4 \times 1,5 = 3,6$. Maka hasilnya $3 + 3,6 - 0,6 = \mathbf{6,0}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU6-017', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Identitas Aljabar Kuadrat',
                'q'     => 'Jika diketahui $a + b = 14$ dan $ab = 45$, maka nilai dari $a^2 + b^2 - ab$ adalah...',
                'a'     => '106',
                'b'     => '151',
                'c'     => '71',
                'd'     => '51',
                'e'     => '61',
                'exp'   => 'Perhatikan bahwa $a^2 + b^2 = (a + b)^2 - 2ab = 14^2 - 2(45) = 196 - 90 = 106$. Maka $a^2 + b^2 - ab = 106 - 45 = \mathbf{61}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU6-018', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Akar, Persen & Pecahan',
                'q'     => 'Hasil dari $\sqrt{2,25} + 40\% \times 35 - \frac{3}{8} \times 24$ adalah...',
                'a'     => '5,5',
                'b'     => '6,5',
                'c'     => '7,5',
                'd'     => '8,5',
                'e'     => '9,5',
                'exp'   => 'Hitung tiap suku: $\sqrt{2,25} = 1,5$; $40\% \times 35 = 0,4 \times 35 = 14$; dan $\frac{3}{8} \times 24 = 9$. Jadi $1,5 + 14 - 9 = \mathbf{6,5}$.',
            ],

            // === NUMERIK DERET (5 soal: 2 Larik, Pangkat, Alfabet, Bergantian, Selisih Kuadrat) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU6-019', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Deret 2 Larik Bertingkat',
                'q'     => 'Dua bilangan berikutnya dari barisan: **5, 40, 9, 36, 15, 30, 23, 22, ..., ...** adalah...',
                'a'     => '31 dan 14',
                'b'     => '33 dan 14',
                'c'     => '31 dan 12',
                'd'     => '33 dan 12',
                'e'     => '35 dan 10',
                'exp'   => 'Deret terdiri atas 2 larik selang-seling. Larik ganjil: $5 \xrightarrow{+4} 9 \xrightarrow{+6} 15 \xrightarrow{+8} 23 \xrightarrow{+10} \mathbf{33}$. Larik genap: $40 \xrightarrow{-4} 36 \xrightarrow{-6} 30 \xrightarrow{-8} 22 \xrightarrow{-10} \mathbf{12}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU6-020', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Deret Bilangan Pangkat Tiga',
                'q'     => 'Bilangan yang tepat untuk melanjutkan barisan **7, 26, 63, 124, 215, ...** adalah...',
                'a'     => '342',
                'b'     => '343',
                'c'     => '344',
                'd'     => '324',
                'e'     => '312',
                'exp'   => 'Pola suku ke-$k$ adalah $n^3 - 1$ mulai $n = 2$: $2^3 - 1 = 7$, $3^3 - 1 = 26$, $4^3 - 1 = 63$, $5^3 - 1 = 124$, $6^3 - 1 = 215$. Maka suku berikutnya $7^3 - 1 = 343 - 1 = \mathbf{342}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU6-021', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Deret Alfabet 2 Larik',
                'q'     => 'Dua huruf yang tepat untuk melanjutkan deret **B, Y, D, W, G, T, K, P, ..., ...** adalah...',
                'a'     => 'O dan L',
                'b'     => 'P dan L',
                'c'     => 'P dan K',
                'd'     => 'Q dan K',
                'e'     => 'O dan K',
                'exp'   => 'Konversi ke urutan abjad (A=1..Z=26). Larik ganjil: B(2) $\xrightarrow{+2}$ D(4) $\xrightarrow{+3}$ G(7) $\xrightarrow{+4}$ K(11) $\xrightarrow{+5}$ **P(16)**. Larik genap: Y(25) $\xrightarrow{-2}$ W(23) $\xrightarrow{-3}$ T(20) $\xrightarrow{-4}$ P(16) $\xrightarrow{-5}$ **K(11)**. Jadi jawabannya **P dan K**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU6-022', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Deret Operasi Bergantian',
                'q'     => 'Dua bilangan berikutnya dari barisan **4, 8, 5, 10, 7, 14, 11, ..., ...** adalah...',
                'a'     => '22 dan 18',
                'b'     => '20 dan 17',
                'c'     => '24 dan 21',
                'd'     => '18 dan 15',
                'e'     => '22 dan 19',
                'exp'   => 'Polanya bergantian **dikali 2** lalu **dikurangi 3**: $4 \times 2 = 8$, $8 - 3 = 5$, $5 \times 2 = 10$, $10 - 3 = 7$, $7 \times 2 = 14$, $14 - 3 = 11$. Maka berikutnya $11 \times 2 = \mathbf{22}$ dan $22 - 3 = \mathbf{19}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU6-023', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Deret Selisih Bilangan Kuadrat',
                'q'     => 'Bilangan yang tepat untuk melanjutkan barisan **3, 4, 8, 17, 33, 58, ...** adalah...',
                'a'     => '89',
                'b'     => '94',
                'c'     => '96',
                'd'     => '84',
                'e'     => '92',
                'exp'   => 'Selisih antarsuku berurutan membentuk bilangan kuadrat: $+1\,(1^2)$, $+4\,(2^2)$, $+9\,(3^2)$, $+16\,(4^2)$, $+25\,(5^2)$. Selisih berikutnya adalah $+36\,(6^2)$, sehingga $58 + 36 = \mathbf{94}$.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal: Untung-Rugi, Waktu Tempuh, Aljabar) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU6-024', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Perbandingan Kuantitatif — Untung-Rugi',
                'q'     => 'Sebuah koperasi pegawai membeli 40 rim kertas dengan harga beli total Rp1.600.000, lalu menjual seluruhnya dengan harga Rp46.000 per rim. Jika **$X$ = persentase keuntungan koperasi** dan **$Y = 18\%$**, maka hubungan yang benar adalah...',
                'a'     => '$X > Y$',
                'b'     => '$X < Y$',
                'c'     => '$X = Y$',
                'd'     => '$X = 2Y$',
                'e'     => 'Hubungan $X$ dan $Y$ tidak dapat ditentukan',
                'exp'   => 'Harga beli per rim $= \frac{1.600.000}{40} = \text{Rp}40.000$. Keuntungan per rim $= 46.000 - 40.000 = \text{Rp}6.000$. Persentase untung $X = \frac{6.000}{40.000} \times 100\% = 15\%$. Karena $15\% < 18\%$, maka **$X < Y$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU6-025', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Perbandingan Kuantitatif — Waktu Tempuh & Kecepatan',
                'q'     => 'Rina menempuh jarak 180 km dengan kecepatan rata-rata 72 km/jam dalam waktu **$P$ menit**. Sementara itu, Budi menempuh jarak 150 km dengan kecepatan rata-rata 60 km/jam dalam waktu **$Q$ menit**. Hubungan antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$2P = 3Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Waktu Rina $P = \frac{180}{72} \text{ jam} = 2,5 \text{ jam} = 150 \text{ menit}$. Waktu Budi $Q = \frac{150}{60} \text{ jam} = 2,5 \text{ jam} = 150 \text{ menit}$. Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU6-026', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Perbandingan Kuantitatif — Pertidaksamaan Aljabar',
                'q'     => 'Diketahui $x$ dan $y$ adalah bilangan real yang memenuhi $x > 2$ dan $y < -1$. Jika **$P = 2x - y$** dan **$Q = 5$**, maka hubungan yang pasti benar adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = Q - 1$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Dari $x > 2$ diperoleh $2x > 4$. Dari $y < -1$ diperoleh $-y > 1$. Jumlahkan kedua pertidaksamaan searah tersebut: $2x - y > 4 + 1 = 5$. Artinya $P > 5 = Q$, sehingga pasti **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU6-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Perbandingan Kuantitatif — Persamaan Kuadrat',
                'q'     => 'Diketahui $a^2 = 16$ dan $b = 4$. Jika **$P = a + b$** dan **$Q = 4$**, maka hubungan antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Persamaan $a^2 = 16$ memiliki dua penyelesaian, yaitu $a = 4$ atau $a = -4$. Jika $a = 4$, maka $P = 8 > Q$; namun jika $a = -4$, maka $P = 0 < Q$. Karena tidak tunggal, **hubungan $P$ dan $Q$ tidak dapat ditentukan**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal: Berbalik Nilai, Kombinasi Panitia, Umur 5 Tahun Lalu, Rata-Rata) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU6-028', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Numerik Soal Cerita — Perbandingan Berbalik Nilai (Proyek Terhenti)',
                'q'     => 'Proyek renovasi ruang arsip direncanakan selesai dalam **24 hari** oleh **15 pekerja**. Setelah berjalan selama **8 hari**, pekerjaan terhenti selama **4 hari** akibat keterlambatan material. Agar proyek tetap selesai tepat waktu sesuai target awal, berapakah **tambahan pekerja** yang diperlukan?',
                'a'     => '3 pekerja',
                'b'     => '4 pekerja',
                'c'     => '6 pekerja',
                'd'     => '5 pekerja',
                'e'     => '8 pekerja',
                'exp'   => 'Sisa beban kerja setelah 8 hari $= (24 - 8) \times 15 = 16 \times 15 = 240$ orang-hari. Sisa hari kerja efektif $= 24 - 8 - 4 = 12$ hari. Pekerja yang diperlukan $= \frac{240}{12} = 20$ orang. Jadi tambahan pekerja $= 20 - 15 = \mathbf{5}$ **pekerja**.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU6-029', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Soal Cerita — Kombinasi Pembentukan Panitia',
                'q'     => 'Sebuah instansi akan membentuk tim panitia evaluasi beranggotakan **3 orang** yang dipilih dari **5 pegawai pria** dan **4 pegawai wanita**. Jika tim tersebut disyaratkan terdiri atas **2 pegawai pria dan 1 pegawai wanita**, berapa banyak cara membentuk tim panitia tersebut?',
                'a'     => '20 cara',
                'b'     => '24 cara',
                'c'     => '30 cara',
                'd'     => '36 cara',
                'e'     => '40 cara',
                'exp'   => 'Banyak cara memilih 2 pria dari 5 pria: $C(5,2) = \frac{5 \times 4}{2 \times 1} = 10$. Banyak cara memilih 1 wanita dari 4 wanita: $C(4,1) = 4$. Dengan aturan perkalian, total cara $= 10 \times 4 = \mathbf{40}$ **cara**.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU6-030', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Soal Cerita — Persamaan Umur 5 Tahun Lalu',
                'q'     => 'Lima tahun yang lalu, umur seorang ayah sama dengan **4 kali** umur anaknya. Jika jumlah umur ayah dan anak **saat ini** adalah **60 tahun**, maka umur anak tersebut **saat ini** adalah...',
                'a'     => '10 tahun',
                'b'     => '12 tahun',
                'c'     => '14 tahun',
                'd'     => '15 tahun',
                'e'     => '18 tahun',
                'exp'   => 'Misal umur saat ini ayah $= A$ dan anak $= K$, sehingga $A + K = 60$. Lima tahun lalu jumlah umur mereka $(A - 5) + (K - 5) = 60 - 10 = 50$. Karena $A - 5 = 4(K - 5)$, maka $4(K - 5) + (K - 5) = 50 \implies 5(K - 5) = 50 \implies K - 5 = 10 \implies K = \mathbf{15}$ **tahun**.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU6-031', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Soal Cerita — Rata-Rata Gabungan',
                'q'     => 'Rata-rata nilai tes kompetensi dari 18 peserta gelombang pertama adalah **80**. Setelah digabungkan dengan 12 peserta gelombang kedua, rata-rata nilai keseluruhan 30 peserta menjadi **82**. Berapakah rata-rata nilai 12 peserta gelombang kedua?',
                'a'     => '85',
                'b'     => '84',
                'c'     => '86',
                'd'     => '83',
                'e'     => '88',
                'exp'   => 'Total nilai 18 peserta $= 18 \times 80 = 1.440$. Total nilai 30 peserta $= 30 \times 82 = 2.460$. Total nilai 12 peserta gelombang kedua $= 2.460 - 1.440 = 1.020$. Rata-ratanya $= \frac{1.020}{12} = \mathbf{85}$.',
            ],

            // === FIGURAL SVG (4 soal brand-new) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU6-032', 'diff' => 'sedang', 'ans' => 'D', 'svg' => $svgStarBoxMinus,
                'ref'   => 'TIU Figural — Seri Pengurangan Bintang & Penambahan Kotak',
                'q'     => 'Perhatikan deret gambar di atas dari kiri ke kanan. Setiap langkah mengubah jumlah bintang emas di baris atas dan kotak biru di baris bawah secara teratur. Isi kotak bertanda tanya (?) yang tepat adalah...',
                'a'     => '2 bintang emas di atas dan 4 kotak biru di bawah',
                'b'     => '1 bintang emas di atas dan 3 kotak biru di bawah',
                'c'     => '0 bintang emas di atas dan 4 kotak biru di bawah',
                'd'     => '1 bintang emas di atas dan 4 kotak biru di bawah',
                'e'     => '1 bintang emas di atas dan 5 kotak biru di bawah',
                'exp'   => 'Jumlah bintang emas di baris atas berkurang 1 tiap langkah ($4 \to 3 \to 2 \to \mathbf{1}$), sedangkan jumlah kotak biru di baris bawah bertambah 1 tiap langkah ($1 \to 2 \to 3 \to \mathbf{4}$), sehingga total elemen selalu 5. Jadi kotak ke-4 berisi **1 bintang emas di atas dan 4 kotak biru di bawah**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU6-033', 'diff' => 'sulit', 'ans' => 'B', 'svg' => $svgLetterLRotate,
                'ref'   => 'TIU Figural — Seri Rotasi Huruf L Berlawanan Jarum Jam',
                'q'     => 'Perhatikan pola perputaran huruf **L** bertitik merah pada bagian sikunya dari kotak ke-1 hingga kotak ke-3 di atas. Jika pola rotasi **90° berlawanan arah jarum jam** dilanjutkan satu langkah lagi, posisi huruf L pada kotak bertanda tanya (?) adalah...',
                'a'     => 'Siku bertitik merah di kiri bawah, batang panjang vertikal ke atas, kaki pendek ke kanan',
                'b'     => 'Siku bertitik merah di kiri atas, batang panjang mendatar di atas ke kanan, dan kaki pendek vertikal ke bawah di sisi kiri',
                'c'     => 'Siku bertitik merah di kanan atas, batang panjang mendatar ke kiri, kaki pendek ke bawah',
                'd'     => 'Siku bertitik merah di kiri atas, batang panjang vertikal ke bawah di kiri, dan kaki pendek mendatar ke kanan di atas',
                'e'     => 'Siku bertitik merah di kanan bawah, batang panjang vertikal ke atas di kanan, kaki pendek ke kiri',
                'exp'   => 'Setiap langkah huruf L diputar **90° berlawanan arah jarum jam (CCW)**. Posisi siku bertitik merah berpindah: kiri bawah (kotak 1) $\to$ kanan bawah (kotak 2) $\to$ kanan atas (kotak 3) $\to$ **kiri atas (kotak 4)**. Pada kotak 3 batang panjang vertikal mengarah ke bawah dan kaki pendek mendatar ke kiri; diputar 90° CCW menjadi **batang panjang mendatar di atas ke arah kanan dan kaki pendek vertikal ke bawah di sisi kiri**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU6-034', 'diff' => 'mudah', 'ans' => 'C', 'svg' => $svgHollowVsSolid,
                'ref'   => 'TIU Figural — Ketidaksamaan Bangun Berlubang vs Solid',
                'q'     => 'Amati kelima bangun geometris berlabel A sampai E pada gambar di atas. Manakah satu gambar yang **berbeda pola strukturnya** dibandingkan keempat gambar lainnya?',
                'a'     => 'Gambar A (Lingkaran berlubang)',
                'b'     => 'Gambar B (Persegi berlubang)',
                'c'     => 'Gambar C (Segitiga solid tanpa lubang)',
                'd'     => 'Gambar D (Segienam berlubang)',
                'e'     => 'Gambar E (Belah ketupat berlubang)',
                'exp'   => 'Gambar A, B, D, dan E seluruhnya merupakan bangun datar **berlubang (memiliki bangun sejenis berwarna putih di bagian tengah)**, sedangkan **Gambar C** adalah satu-satunya bangun **solid penuh tanpa lubang**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU6-035', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgMirrorAnalogy,
                'ref'   => 'TIU Figural — Analogi Pencerminan Vertikal',
                'q'     => 'Perhatikan pasangan analogi gambar di atas yang dipisahkan oleh garis putus-putus merah (sumbu cermin vertikal). Pasangan pertama menunjukkan segitiga siku-siku biru yang dicerminkan kiri-kanan. Dengan transformasi pencerminan vertikal yang sama, hasil pada kotak bertanda tanya (?) untuk trapesium siku-siku hijau bertitik oranye adalah...',
                'a'     => 'Trapesium siku-siku hijau dengan sisi tegak tetap di kiri dan titik oranye berpindah ke kanan bawah',
                'b'     => 'Trapesium siku-siku hijau terbalik atas-bawah dengan sisi tegak di kiri dan titik oranye di kiri bawah',
                'c'     => 'Trapesium siku-siku hijau dengan sisi tegak di kanan dan titik oranye di sudut kanan bawah',
                'd'     => 'Segitiga siku-siku hijau dengan sisi tegak di kanan dan titik oranye di sudut kiri atas',
                'e'     => 'Trapesium siku-siku hijau dengan sisi tegak berpindah ke kanan dan titik oranye berpindah ke sudut kiri atas',
                'exp'   => 'Pencerminan terhadap **sumbu cermin vertikal** membalik posisi **kiri dan kanan** sambil mempertahankan posisi atas dan bawah. Maka trapesium hijau dengan sisi tegak di kiri dan titik oranye di kanan atas berubah menjadi **trapesium siku-siku hijau dengan sisi tegak di kanan dan titik oranye di sudut kiri atas**.',
            ],
        ];

        $this->insertQuestions($catId, $topicMap, $items);
    }

    private function starPolygon(int $cx, int $cy): string
    {
        $offsets = [
            [0, -6.5], [1.8, -2.1], [6.2, -2.0], [2.7, 0.9], [3.9, 5.4],
            [0, 2.7], [-3.9, 5.4], [-2.7, 0.9], [-6.2, -2.0], [-1.8, -2.1],
        ];
        $pts = [];
        foreach ($offsets as [$dx, $dy]) {
            $pts[] = ($cx + $dx) . ',' . ($cy + $dy);
        }

        return '<polygon points="' . implode(' ', $pts) . '" fill="#f59e0b" stroke="#b45309" stroke-width="0.9"/>';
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
