<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket4TiuSeeder extends Seeder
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

        // 4 Brand-New Custom Inline SVG Figural Graphics for Paket 4
        // 1. Rotasi Segitiga 90 derajat CCW + Pergantian Warna (Biru -> Merah -> Biru -> ? Merah menghadap Kanan)
        $svgTriRotate = '<svg viewBox="0 0 420 110" width="420" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Segitiga Biru menunjuk Atas + titik hitam di puncak
            . '<rect x="18" y="18" width="74" height="74" rx="8" fill="#ffffff"/>'
            . '<polygon points="55,27 32,77 78,77" fill="#2563eb"/>'
            . '<circle cx="55" cy="36" r="4" fill="#0f172a" stroke="none"/>'
            // Box 2: Segitiga Merah menunjuk Kiri + titik hitam di puncak
            . '<rect x="118" y="18" width="74" height="74" rx="8" fill="#ffffff"/>'
            . '<polygon points="127,55 177,32 177,78" fill="#dc2626"/>'
            . '<circle cx="136" cy="55" r="4" fill="#0f172a" stroke="none"/>'
            // Box 3: Segitiga Biru menunjuk Bawah + titik hitam di puncak
            . '<rect x="218" y="18" width="74" height="74" rx="8" fill="#ffffff"/>'
            . '<polygon points="255,83 232,33 278,33" fill="#2563eb"/>'
            . '<circle cx="255" cy="74" r="4" fill="#0f172a" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="74" height="74" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Pencerminan Simetri Horizontal (Cermin mendatar di tengah antara objek atas dan bayangan bawah)
        $svgMirrorHoriz = '<svg viewBox="0 0 380 200" width="380" height="200" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="380" height="200" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Kotak Asal (Atas)
            . '<rect x="110" y="14" width="160" height="72" rx="8" fill="#ffffff"/>'
            . '<polygon points="128,24 144,24 144,58 180,58 180,74 128,74" fill="#2563eb"/>'
            . '<circle cx="242" cy="36" r="11" fill="#dc2626"/>'
            // Sumbu Cermin Horizontal
            . '<line x1="30" y1="100" x2="350" y2="100" stroke="#dc2626" stroke-width="2" stroke-dasharray="6,4"/>'
            . '<text x="278" y="94" font-size="10" font-weight="bold" fill="#dc2626" stroke="none">Cermin Horizontal</text>'
            // Kotak Bayangan (Bawah)
            . '<rect x="110" y="114" width="160" height="72" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="182" y="160" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 3. Ketidaksamaan Simetri Lipat: A Segitiga sama sisi, B Persegi, C Segilima beraturan, D Jajar genjang miring (0 sumbu simetri), E Segienam beraturan
        $svgOddSymmetry = '<svg viewBox="0 0 460 115" width="460" height="115" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="115" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // A: Segitiga sama sisi (3 sumbu simetri)
            . '<rect x="16" y="16" width="72" height="68" rx="6" fill="#ffffff"/>'
            . '<polygon points="52,27 29,67 75,67" fill="#0ea5e9"/>'
            . '<text x="47" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: Persegi (4 sumbu simetri)
            . '<rect x="104" y="16" width="72" height="68" rx="6" fill="#ffffff"/>'
            . '<rect x="121" y="31" width="38" height="38" fill="#0ea5e9"/>'
            . '<text x="135" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: Segilima beraturan (5 sumbu simetri)
            . '<rect x="192" y="16" width="72" height="68" rx="6" fill="#ffffff"/>'
            . '<polygon points="228,28 249,43 241,68 215,68 207,43" fill="#0ea5e9"/>'
            . '<text x="223" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: Jajar genjang miring (0 sumbu simetri — berbeda!)
            . '<rect x="280" y="16" width="72" height="68" rx="6" fill="#ffffff"/>'
            . '<polygon points="301,34 345,34 331,66 287,66" fill="#0ea5e9"/>'
            . '<text x="311" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: Segienam beraturan (6 sumbu simetri)
            . '<rect x="368" y="16" width="72" height="68" rx="6" fill="#ffffff"/>'
            . '<polygon points="426,50 415,69 393,69 382,50 393,31 415,31" fill="#0ea5e9"/>'
            . '<text x="399" y="102" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 4. Analogi Perubahan Isian / Arsiran:
        // Persegi kosong + Lingkaran arsir biru : Persegi arsir biru + Lingkaran kosong :: Segitiga kosong + Belah ketupat arsir hijau : ?
        $svgHatchAnalogy = '<svg viewBox="0 0 440 110" width="440" height="110" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="110" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Kotak 1: Persegi besar kosong + Lingkaran kecil berarsir miring biru
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#ffffff"/>'
            . '<rect x="28" y="29" width="52" height="52" fill="#ffffff"/>'
            . '<circle cx="54" cy="55" r="15" fill="#dbeafe"/>'
            . '<line x1="40" y1="59" x2="58" y2="41" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="43" y1="66" x2="65" y2="44" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="50" y1="69" x2="68" y2="51" stroke="#2563eb" stroke-width="1.8"/>'
            . '<text x="105" y="61" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Kotak 2: Persegi besar berarsir miring biru + Lingkaran kecil kosong
            . '<rect x="122" y="15" width="80" height="80" rx="8" fill="#ffffff"/>'
            . '<rect x="136" y="29" width="52" height="52" fill="#dbeafe"/>'
            . '<line x1="136" y1="45" x2="152" y2="29" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="136" y1="61" x2="168" y2="29" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="136" y1="77" x2="184" y2="29" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="148" y1="81" x2="188" y2="41" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="164" y1="81" x2="188" y2="57" stroke="#2563eb" stroke-width="1.8"/>'
            . '<line x1="180" y1="81" x2="188" y2="73" stroke="#2563eb" stroke-width="1.8"/>'
            . '<circle cx="162" cy="55" r="15" fill="#ffffff"/>'
            . '<text x="212" y="61" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            // Kotak 3: Segitiga besar kosong + Belah ketupat kecil berarsir miring hijau
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#ffffff"/>'
            . '<polygon points="276,25 246,83 306,83" fill="#ffffff"/>'
            . '<polygon points="276,51 289,64 276,77 263,64" fill="#dcfce7"/>'
            . '<line x1="267" y1="67" x2="279" y2="55" stroke="#16a34a" stroke-width="1.8"/>'
            . '<line x1="270" y1="70" x2="282" y2="58" stroke="#16a34a" stroke-width="1.8"/>'
            . '<line x1="273" y1="73" x2="285" y2="61" stroke="#16a34a" stroke-width="1.8"/>'
            . '<text x="327" y="61" font-size="18" fill="#64748b" stroke="none">:</text>'
            // Kotak 4: ?
            . '<rect x="344" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="377" y="64" font-size="28" font-weight="bold" fill="#0f294a" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 4 Questions
        // Distribution: Analogi(4), Silogisme(5), Analitis(4), Berhitung(5), Deret(5), Perbandingan(4), Cerita(4), Figural(4)
        $items = [
            // === VERBAL ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU4-001', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Instrumen Sains',
                'q'     => '**ANEMOMETER : KECEPATAN ANGIN = HIGROMETER : ...**',
                'a'     => 'Tekanan atmosfer',
                'b'     => 'Kelembapan udara',
                'c'     => 'Curah hujan',
                'd'     => 'Intensitas cahaya',
                'e'     => 'Getaran gempa',
                'exp'   => 'Hubungannya adalah **alat ukur : besaran fisis yang diukur**. Anemometer mengukur kecepatan angin, sedangkan **higrometer** mengukur **kelembapan udara**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU4-002', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Bidang Kepakaran Sains',
                'q'     => '**ENTOMOLOG : SERANGGA = ORNITOLOG : ...**',
                'a'     => 'Reptil',
                'b'     => 'Fosil purba',
                'c'     => 'Tumbuhan obat',
                'd'     => 'Burung',
                'e'     => 'Terumbu karang',
                'exp'   => 'Hubungannya adalah **ilmuwan/ahli : objek kajian ilmiahnya**. Entomolog adalah ahli serangga, sedangkan **ornitolog** adalah ahli **burung**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU4-003', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Fungsi Agen Sains',
                'q'     => '**KATALIS : MEMPERCEPAT REAKSI = ... : ...**',
                'a'     => 'ANTIBODI : MELAWAN PATOGEN',
                'b'     => 'TERMOMETER : MENURUNKAN SUHU',
                'c'     => 'PRISMA : MENGHILANGKAN CAHAYA',
                'd'     => 'MAGNET : MENCAIRKAN LOGAM',
                'e'     => 'BAROMETER : MENCIPTAKAN BADAI',
                'exp'   => 'Hubungannya adalah **zat/agen : fungsi utamanya dalam proses ilmiah**. Katalis berfungsi mempercepat reaksi kimia, sepadan dengan **antibodi** yang berfungsi **melawan patogen**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU4-004', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analogi — Profesi & Objek Tanggung Jawab',
                'q'     => '**KURATOR : KOLEKSI MUSEUM = AUDITOR : ...**',
                'a'     => 'Rancangan jembatan',
                'b'     => 'Resep obat generik',
                'c'     => 'Skenario film dokumenter',
                'd'     => 'Jaringan pipa air',
                'e'     => 'Laporan keuangan',
                'exp'   => 'Hubungannya adalah **profesi : objek resmi yang dikelola/diperiksa keabsahan dan kualitasnya**. Kurator mengelola dan menelaah koleksi museum, sedangkan **auditor** memeriksa **laporan keuangan**.',
            ],

            // === VERBAL SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU4-005', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — Modus Tollens Kebijakan SPBE',
                'q'     => 'Perhatikan dua premis berikut:
1) Jika suatu pemerintah daerah telah menerapkan Sistem Pemerintahan Berbasis Elektronik (SPBE) secara penuh, maka seluruh layanan perizinannya terintegrasi dalam satu portal nasional.
2) Sebagian layanan perizinan di Kabupaten X belum terintegrasi dalam satu portal nasional.

Simpulan yang paling sah adalah...',
                'a'     => 'Kabupaten X telah menerapkan SPBE secara penuh pada sebagian dinas',
                'b'     => 'Seluruh layanan perizinan di Kabupaten X masih menggunakan berkas manual',
                'c'     => 'Kabupaten X belum menerapkan SPBE secara penuh',
                'd'     => 'Portal nasional sedang mengalami gangguan jaringan di Kabupaten X',
                'e'     => 'Tidak ada layanan perizinan Kabupaten X yang terintegrasi secara daring',
                'exp'   => 'Bentuk logika Modus Tollens: $P \to Q$ dan $\neg Q$ (karena "sebagian belum" adalah negasi dari "seluruhnya terintegrasi"). Maka simpulan sahnya adalah $\neg P$: **Kabupaten X belum menerapkan SPBE secara penuh**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU4-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — Kuantor Universal & Eksistensial',
                'q'     => 'Perhatikan premis berikut:
1) Semua petugas yang ditempatkan di loket Mal Pelayanan Publik wajib mengikuti pelatihan pelayanan prima.
2) Sebagian pegawai kontrak daerah ditempatkan di loket Mal Pelayanan Publik.

Simpulan yang tepat adalah...',
                'a'     => 'Sebagian pegawai kontrak daerah wajib mengikuti pelatihan pelayanan prima',
                'b'     => 'Semua pegawai kontrak daerah wajib mengikuti pelatihan pelayanan prima',
                'c'     => 'Sebagian petugas Mal Pelayanan Publik tidak wajib mengikuti pelatihan pelayanan prima',
                'd'     => 'Semua peserta pelatihan pelayanan prima adalah pegawai kontrak daerah',
                'e'     => 'Tidak ada pegawai kontrak daerah yang bekerja di Mal Pelayanan Publik',
                'exp'   => 'Premis universal ($A \subset B$) digabung premis eksistensial ($\exists x \in C \cap A$) menghasilkan simpulan partikular sah: **Sebagian pegawai kontrak daerah wajib mengikuti pelatihan pelayanan prima** ($\exists x \in C \cap B$).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU4-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Hipotetis & Kontraposisi',
                'q'     => 'Diketahui premis-premis kebijakan pembangunan berikut:
1) Jika serapan anggaran belanja modal melebihi 90%, maka target pembangunan jalan desa tercapai.
2) Jika target pembangunan jalan desa tercapai, maka indeks konektivitas antarwilayah meningkat.
3) Pada akhir tahun, indeks konektivitas antarwilayah di Kecamatan Y tidak meningkat.

Simpulan yang sah adalah...',
                'a'     => 'Serapan anggaran belanja modal Kecamatan Y tepat sebesar 90%',
                'b'     => 'Target pembangunan jalan desa tercapai namun konektivitas menurun',
                'c'     => 'Anggaran belanja modal Kecamatan Y dialihkan ke sektor kesehatan',
                'd'     => 'Serapan anggaran belanja modal di Kecamatan Y tidak melebihi 90%',
                'e'     => 'Indeks konektivitas hanya dipengaruhi oleh belanja operasional kantor',
                'exp'   => 'Dari silogisme hipotetis: $P \to Q$ dan $Q \to R$ menghasilkan $P \to R$. Diketahui $\neg R$, maka dengan Modus Tollens diperoleh $\neg P$: **serapan anggaran belanja modal di Kecamatan Y tidak melebihi 90%**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU4-008', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — Silogisme Disjungtif',
                'q'     => 'Perhatikan aturan verifikasi bantuan sosial berikut:
1) Setiap berkas permohonan bantuan sosial harus diverifikasi secara faktual di lapangan atau divalidasi melalui basis data kependudukan terpadu.
2) Berkas permohonan dari Kelurahan M tidak dapat divalidasi melalui basis data kependudukan terpadu karena gangguan peladen.

Simpulan yang sah adalah...',
                'a'     => 'Berkas permohonan dari Kelurahan M otomatis dibatalkan',
                'b'     => 'Berkas permohonan dari Kelurahan M harus diverifikasi secara faktual di lapangan',
                'c'     => 'Seluruh kelurahan lain juga mengalami gangguan peladen',
                'd'     => 'Verifikasi faktual di lapangan tidak diperlukan lagi untuk Kelurahan M',
                'e'     => 'Bantuan sosial Kelurahan M ditunda hingga tahun anggaran berikutnya',
                'exp'   => 'Aturan Silogisme Disjungtif: dari $P \lor Q$ dan $\neg Q$, simpulan yang pasti benar adalah $P$: **Berkas permohonan dari Kelurahan M harus diverifikasi secara faktual di lapangan**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU4-009', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — Negasi Himpunan',
                'q'     => 'Perhatikan dua ketentuan keamanan siber berikut:
1) Semua aplikasi layanan publik yang terhubung ke Portal Nasional wajib lulus uji keamanan siber.
2) Tidak ada aplikasi yang memiliki celah kebocoran data kritis yang dapat lulus uji keamanan siber.

Simpulan yang sah berdasarkan kedua premis tersebut adalah...',
                'a'     => 'Sebagian aplikasi dengan celah kebocoran data kritis terhubung ke Portal Nasional',
                'b'     => 'Semua aplikasi yang lulus uji keamanan siber pasti terhubung ke Portal Nasional',
                'c'     => 'Sebagian aplikasi yang terhubung ke Portal Nasional belum diuji keamanan sibernya',
                'd'     => 'Semua aplikasi layanan publik di daerah memiliki celah kebocoran data kritis',
                'e'     => 'Tidak ada aplikasi yang memiliki celah kebocoran data kritis yang terhubung ke Portal Nasional',
                'exp'   => 'Misalkan $A$ = aplikasi terhubung Portal Nasional, $B$ = lulus uji keamanan siber, $C$ = memiliki celah kritis. Diketahui $A \subset B$ dan $C \cap B = \emptyset$. Akibatnya $C \cap A = \emptyset$: **tidak ada aplikasi bercelah kritis yang terhubung ke Portal Nasional**.',
            ],

            // === VERBAL ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU4-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Analitis — Penjadwalan Rapat Evaluasi',
                'q'     => 'Lima bidang kerja (**Anggaran, Kepegawaian, Hukum, TIK, dan Pengawasan**) dijadwalkan mengikuti rapat evaluasi masing-masing tepat satu hari dari **Senin sampai Jumat** dengan ketentuan:
- Rapat **TIK** dilaksanakan tepat satu hari setelah rapat **Anggaran**.
- Rapat **Pengawasan** dilaksanakan pada hari **Jumat**.
- Rapat **Hukum** tidak dilaksanakan pada hari Senin maupun Selasa.
- Rapat **Kepegawaian** dilaksanakan sebelum rapat **Anggaran**.

Urutan jadwal rapat dari hari **Senin hingga Kamis** berturut-turut adalah...',
                'a'     => 'Anggaran, TIK, Hukum, Kepegawaian',
                'b'     => 'Kepegawaian, Hukum, Anggaran, TIK',
                'c'     => 'Kepegawaian, Anggaran, TIK, Hukum',
                'd'     => 'Kepegawaian, Anggaran, Hukum, TIK',
                'e'     => 'Hukum, Kepegawaian, Anggaran, TIK',
                'exp'   => 'Jumat = Pengawasan. Sisa Senin–Kamis untuk {Kepegawaian, Anggaran, TIK, Hukum}. Hukum harus Rabu atau Kamis. Jika Hukum = Rabu, maka pasangan berurutan (Anggaran, TIK) hanya bisa menempati Senin–Selasa, sehingga tidak tersisa hari sebelum Anggaran untuk Kepegawaian (kontradiksi). Maka **Hukum = Kamis**, dan urutan Senin–Rabu yang unik adalah **Kepegawaian, Anggaran, TIK**. Jadi Senin–Kamis: **Kepegawaian, Anggaran, TIK, Hukum**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU4-011', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Urutan Distribusi Bantuan Logistik',
                'q'     => 'Lima desa (**Desa P, Q, R, S, dan T**) menerima distribusi paket bantuan logistik dengan jumlah yang seluruhnya berbeda:
- Desa R menerima lebih banyak daripada Desa P, tetapi lebih sedikit daripada Desa T.
- Desa S menerima lebih banyak daripada Desa T.
- Desa Q menerima lebih banyak daripada Desa P, tetapi lebih sedikit daripada Desa R.

Desa yang menerima paket bantuan **terbanyak kedua** dan **paling sedikit** berturut-turut adalah...',
                'a'     => 'Desa T dan Desa P',
                'b'     => 'Desa S dan Desa Q',
                'c'     => 'Desa R dan Desa P',
                'd'     => 'Desa T dan Desa Q',
                'e'     => 'Desa R dan Desa Q',
                'exp'   => 'Dari syarat 1: $P < R < T$. Syarat 2: $T < S$, sehingga $P < R < T < S$. Syarat 3: $P < Q < R$. Gabungan urutan lengkap dari sedikit ke banyak: $P < Q < R < T < S$. Maka terbanyak kedua adalah **Desa T** dan paling sedikit adalah **Desa P**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU4-012', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analitis — Posisi Antrean Loket PTSP',
                'q'     => 'Enam warga (**Andi, Bella, Citra, Dimas, Eko, dan Farah**) mengantre dalam satu barisan di loket PTSP dari urutan ke-1 (terdepan) sampai ke-6 (terbelakang):
- Citra berada tepat di depan Dimas.
- Terdapat tepat dua orang di antara Andi dan Farah, dengan Andi berada di depan Farah.
- Bella berada di urutan ke-1.
- Eko berada di urutan ke-6.

Siapakah warga yang berada pada **urutan antrean ke-4**?',
                'a'     => 'Andi',
                'b'     => 'Citra',
                'c'     => 'Farah',
                'd'     => 'Dimas',
                'e'     => 'Bella',
                'exp'   => 'Posisi 1 = Bella dan posisi 6 = Eko. Sisa posisi adalah {2, 3, 4, 5}. Karena ada tepat dua orang di antara Andi dan Farah (Andi di depan Farah), selisih posisi mereka adalah 3, sehingga satu-satunya kemungkinan adalah **Andi = 2** dan **Farah = 5**. Posisi {3, 4} diisi pasangan berurutan Citra–Dimas: **Citra = 3** dan **Dimas = 4**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU4-013', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Tata Letak Loket Layanan',
                'q'     => 'Lima loket layanan (**Kependudukan, Perizinan, Pajak, Kesehatan, dan Pertanahan**) disusun berderet dari kiri (posisi 1) ke kanan (posisi 5):
- Loket Perizinan berada tepat di tengah deretan.
- Loket Pertanahan berada tepat di sebelah kanan loket Perizinan.
- Loket Kependudukan berada di sebelah kiri loket Pajak, namun tidak berada di ujung paling kiri.
- Loket Kesehatan tidak bersebelahan dengan loket Pertanahan.

Loket yang terletak di **ujung paling kiri** dan **ujung paling kanan** berturut-turut adalah...',
                'a'     => 'Kependudukan dan Pajak',
                'b'     => 'Kesehatan dan Pajak',
                'c'     => 'Kesehatan dan Pertanahan',
                'd'     => 'Kependudukan dan Pertanahan',
                'e'     => 'Pajak dan Kesehatan',
                'exp'   => 'Posisi 3 = Perizinan dan posisi 4 = Pertanahan. Sisa posisi adalah {1, 2, 5}. Karena Kependudukan bukan di posisi 1 dan berada di kiri Pajak, maka **Kependudukan = 2** dan **Pajak = 5**. Posisi 1 otomatis diisi **Kesehatan** (tidak bersebelahan dengan Pertanahan di posisi 4). Jadi paling kiri **Kesehatan** dan paling kanan **Pajak**.',
            ],

            // === NUMERIK BERHITUNG (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU4-014', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Persen, Pecahan & Desimal',
                'q'     => 'Nilai dari $37,5\% \times 480 + \frac{5}{6} \times 144 - 0,25 \times 240$ adalah...',
                'a'     => '180',
                'b'     => '200',
                'c'     => '216',
                'd'     => '225',
                'e'     => '240',
                'exp'   => 'Ubah persen dan desimal ke pecahan istimewa:
- $37,5\% \times 480 = \frac{3}{8} \times 480 = 3 \times 60 = 180$
- $\frac{5}{6} \times 144 = 5 \times 24 = 120$
- $0,25 \times 240 = \frac{1}{4} \times 240 = 60$
Hasil akhir: $180 + 120 - 60 = \mathbf{240}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU4-015', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Sifat Eksponen',
                'q'     => 'Hasil penyederhanaan dari $\frac{2^{12} + 2^{10}}{2^9 + 2^7}$ adalah...',
                'a'     => '4',
                'b'     => '8',
                'c'     => '12',
                'd'     => '16',
                'e'     => '32',
                'exp'   => 'Faktorkan pangkat terkecil pada pembilang dan penyebut:
$$\frac{2^{10}(2^2 + 1)}{2^7(2^2 + 1)} = \frac{2^{10} \times 5}{2^7 \times 5} = 2^{10-7} = 2^3 = \mathbf{8}.$$',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU4-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Identitas Selisih Kuadrat & Akar',
                'q'     => 'Nilai dari $\frac{127^2 - 73^2}{127 - 73} + \sqrt{1.225}$ adalah...',
                'a'     => '235',
                'b'     => '225',
                'c'     => '245',
                'd'     => '255',
                'e'     => '215',
                'exp'   => 'Gunakan identitas $a^2 - b^2 = (a - b)(a + b)$:
- $\frac{127^2 - 73^2}{127 - 73} = 127 + 73 = 200$
- $\sqrt{1.225} = 35$ (karena $35^2 = 1.225$)
Jumlahnya: $200 + 35 = \mathbf{235}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU4-017', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Operasi Pecahan Campuran',
                'q'     => 'Hasil dari $\left(3\frac{1}{4} - 1\frac{5}{8}\right) \div \frac{13}{16} + 2,5$ adalah...',
                'a'     => '3,5',
                'b'     => '4,0',
                'c'     => '4,25',
                'd'     => '4,5',
                'e'     => '5,0',
                'exp'   => 'Hitung operasi dalam tanda kurung terlebih dahulu:
- $3\frac{1}{4} - 1\frac{5}{8} = \frac{13}{4} - \frac{13}{8} = \frac{26 - 13}{8} = \frac{13}{8}$
- $\frac{13}{8} \div \frac{13}{16} = \frac{13}{8} \times \frac{16}{13} = 2$
- $2 + 2,5 = \mathbf{4,5}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU4-018', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Persamaan Persentase & Pecahan',
                'q'     => 'Jika $40\%$ dari $A$ sama dengan $\frac{3}{5}$ dari $B$, dan diketahui nilai $B = 120$, maka nilai $A - B$ adalah...',
                'a'     => '40',
                'b'     => '48',
                'c'     => '60',
                'd'     => '72',
                'e'     => '80',
                'exp'   => 'Substitusikan $B = 120$:
- $\frac{3}{5} \times 120 = 72$
- $40\% \times A = 72 \implies 0,4A = 72 \implies A = \frac{72}{0,4} = 180$
Maka $A - B = 180 - 120 = \mathbf{60}$.',
            ],

            // === NUMERIK DERET (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU4-019', 'diff' => 'mudah', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Selisih Bertingkat Geometri',
                'q'     => 'Lanjutan bilangan yang tepat untuk deret berikut adalah:
$$5, \; 9, \; 17, \; 33, \; 65, \; \dots$$',
                'a'     => '129',
                'b'     => '127',
                'c'     => '130',
                'd'     => '131',
                'e'     => '133',
                'exp'   => 'Pola selisih antarsuku selalu dikali 2: $+4, +8, +16, +32$, sehingga selisih berikutnya $+64$.
Maka suku selanjutnya adalah $65 + 64 = \mathbf{129}$ (ekuivalen dengan pola $2a_n - 1$).',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU4-020', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Dua Larik Selang-Seling',
                'q'     => 'Dua bilangan yang tepat untuk melengkapi deret berikut berturut-turut adalah:
$$4, \; 40, \; 8, \; 35, \; 16, \; 30, \; 32, \; \dots, \; \dots$$',
                'a'     => '25 dan 48',
                'b'     => '20 dan 64',
                'c'     => '24 dan 64',
                'd'     => '25 dan 64',
                'e'     => '25 dan 56',
                'exp'   => 'Deret terdiri dari dua sub-deret selang-seling:
- Posisi ganjil (1, 3, 5, 7, 9): $4, 8, 16, 32, \mathbf{64}$ (dikali $2$).
- Posisi genap (2, 4, 6, 8): $40, 35, 30, \mathbf{25}$ (dikurangi $5$).
Jadi dua suku berikutnya (posisi ke-8 dan ke-9) adalah **25 dan 64**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU4-021', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Pola Operasi Bergantian',
                'q'     => 'Bilangan yang tepat untuk melanjutkan deret berikut adalah:
$$3, \; 6, \; 9, \; 18, \; 21, \; 42, \; 45, \; \dots$$',
                'a'     => '48',
                'b'     => '90',
                'c'     => '87',
                'd'     => '93',
                'e'     => '96',
                'exp'   => 'Pola operasinya bergantian antara $\times 2$ dan $+3$:
$3 \xrightarrow{\times 2} 6 \xrightarrow{+3} 9 \xrightarrow{\times 2} 18 \xrightarrow{+3} 21 \xrightarrow{\times 2} 42 \xrightarrow{+3} 45 \xrightarrow{\times 2} \mathbf{90}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU4-022', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Selisih Bilangan Prima',
                'q'     => 'Tentukan bilangan selanjutnya pada deret berikut:
$$4, \; 6, \; 9, \; 14, \; 21, \; 32, \; 45, \; \dots$$',
                'a'     => '58',
                'b'     => '60',
                'c'     => '61',
                'd'     => '64',
                'e'     => '62',
                'exp'   => 'Selisih antarsuku membentuk barisan **bilangan prima berurutan**:
- $6 - 4 = 2$
- $9 - 6 = 3$
- $14 - 9 = 5$
- $21 - 14 = 7$
- $32 - 21 = 11$
- $45 - 32 = 13$
Bilangan prima berikutnya adalah $17$, sehingga suku selanjutnya $45 + 17 = \mathbf{62}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU4-023', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Bertingkat',
                'q'     => 'Huruf yang tepat untuk melengkapi barisan berikut adalah:
$$B, \; D, \; G, \; K, \; P, \; \dots$$',
                'a'     => 'T',
                'b'     => 'U',
                'c'     => 'V',
                'd'     => 'W',
                'e'     => 'X',
                'exp'   => 'Konversikan huruf ke urutan abjad ($A=1, \dots, Z=26$):
$B(2) \xrightarrow{+2} D(4) \xrightarrow{+3} G(7) \xrightarrow{+4} K(11) \xrightarrow{+5} P(16)$.
Loncatan berikutnya adalah $+6$: $16 + 6 = 22$, yaitu huruf **V**.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU4-024', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Perbandingan Kuantitatif — Konversi Kecepatan',
                'q'     => 'Seorang kurir dokumen dinas menempuh jarak $180\text{ km}$ dalam waktu $2\text{ jam } 30\text{ menit}$.
- $P =$ kecepatan rata-rata kurir dalam satuan $\text{m/detik}$
- $Q = 25\text{ m/detik}$

Hubungan yang tepat antara kuantitas $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => 'Kecepatan dalam km/jam: $v = \frac{180}{2,5} = 72\text{ km/jam}$.
Konversi ke m/detik: $P = 72 \times \frac{1.000}{3.600} = 72 \times \frac{5}{18} = 20\text{ m/detik}$.
Karena $P = 20$ dan $Q = 25$, maka **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU4-025', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Perbandingan Kuantitatif — Skala Peta & Luas',
                'q'     => 'Pada peta tata ruang berskala $1 : 2.000$, sebidang tanah pemerintah berbentuk persegi panjang tergambar dengan panjang $6\text{ cm}$ dan lebar $4\text{ cm}$.
- $P =$ luas tanah sebenarnya dalam satuan $\text{m}^2$
- $Q = 9.600\text{ m}^2$

Hubungan yang tepat antara kuantitas $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => 'Hitung dimensi sebenarnya terlebih dahulu:
- Panjang sebenarnya $= 6 \times 2.000\text{ cm} = 12.000\text{ cm} = 120\text{ m}$
- Lebar sebenarnya $= 4 \times 2.000\text{ cm} = 8.000\text{ cm} = 80\text{ m}$
Luas sebenarnya $P = 120 \times 80 = 9.600\text{ m}^2$. Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU4-026', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif — Luas Bangun Datar',
                'q'     => 'Sebuah lingkaran berjari-jari $r = 7\text{ cm}$ ($\pi = \frac{22}{7}$) dan sebuah persegi memiliki keliling $48\text{ cm}$.
- $P =$ luas lingkaran tersebut
- $Q =$ luas persegi tersebut

Hubungan yang tepat antara kuantitas $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$2P = Q$',
                'e'     => 'Informasi tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'exp'   => '- Luas lingkaran: $P = \frac{22}{7} \times 7^2 = 154\text{ cm}^2$.
- Sisi persegi: $s = \frac{48}{4} = 12\text{ cm}$, sehingga luas persegi $Q = 12^2 = 144\text{ cm}^2$.
Karena $154 > 144$, maka **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU4-027', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Perbandingan Kuantitatif — Kecukupan Informasi Aljabar',
                'q'     => 'Diketahui $x$ dan $y$ adalah bilangan real yang memenuhi $x^2 = 16$ dan $y = 3$.
- $P = x + y$
- $Q = 5$

Manakah pernyataan yang benar mengenai hubungan $P$ dan $Q$?',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => 'Informasi yang diberikan tidak cukup untuk menentukan hubungan $P$ dan $Q$',
                'e'     => '$P + Q = 12$',
                'exp'   => 'Persamaan $x^2 = 16$ menghasilkan dua kemungkinan nilai real: $x = 4$ atau $x = -4$.
- Jika $x = 4$, maka $P = 4 + 3 = 7 > 5 = Q$.
- Jika $x = -4$, maka $P = -4 + 3 = -1 < 5 = Q$.
Karena nilai $P$ dapat lebih besar maupun lebih kecil dari $Q$, hubungan $P$ dan $Q$ **tidak dapat ditentukan**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU4-028', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Cerita — Aritmetika Sosial & Target Laba',
                'q'     => 'Sebuah koperasi ASN membeli $20\text{ rim}$ kertas HVS dengan total harga pembelian Rp1.000.000 dan menargetkan keuntungan sebesar $24\%$ dari total modal. Karena kebocoran gudang, $2\text{ rim}$ kertas rusak ringan sehingga hanya terjual Rp35.000 per rim. Agar target keuntungan $24\%$ tetap tercapai, harga jual per rim untuk $18\text{ rim}$ kertas yang masih baik harus sebesar...',
                'a'     => 'Rp60.000',
                'b'     => 'Rp62.500',
                'c'     => 'Rp65.000',
                'd'     => 'Rp67.500',
                'e'     => 'Rp70.000',
                'exp'   => '- Target total penjualan $= 124\% \times \text{Rp}1.000.000 = \text{Rp}1.240.000$.
- Hasil penjualan $2\text{ rim}$ rusak $= 2 \times \text{Rp}35.000 = \text{Rp}70.000$.
- Sisa target dari $18\text{ rim}$ baik $= \text{Rp}1.240.000 - \text{Rp}70.000 = \text{Rp}1.170.000$.
- Harga jual per rim baik $= \frac{\text{Rp}1.170.000}{18} = \mathbf{\text{Rp}65.000}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU4-029', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Cerita — Campuran & Konsentrasi Larutan',
                'q'     => 'Petugas laboratorium kesehatan daerah memiliki $40\text{ liter}$ larutan disinfektan dengan kadar alkohol $30\%$. Berapa liter alkohol murni ($100\%$) yang harus ditambahkan agar kadar alkohol dalam larutan campuran meningkat menjadi $44\%$?',
                'a'     => '10 liter',
                'b'     => '8 liter',
                'c'     => '12 liter',
                'd'     => '14 liter',
                'e'     => '16 liter',
                'exp'   => 'Volume alkohol awal $= 30\% \times 40 = 12\text{ liter}$. Misalkan alkohol murni yang ditambahkan sebanyak $x\text{ liter}$:
$$\frac{12 + x}{40 + x} = \frac{44}{100} = \frac{11}{25}$$
$$25(12 + x) = 11(40 + x) \implies 300 + 25x = 440 + 11x \implies 14x = 140 \implies x = \mathbf{10\text{ liter}}.$$',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU4-030', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Cerita — Peluang Kombinasi',
                'q'     => 'Dalam rapat koordinasi SPBE hadir $6$ pegawai laki-laki dan $4$ pegawai perempuan. Akan dipilih secara acak $2$ orang sebagai tim perwakilan instansi. Peluang terpilihnya **1 pegawai laki-laki dan 1 pegawai perempuan** adalah...',
                'a'     => '$\frac{2}{5}$',
                'b'     => '$\frac{4}{15}$',
                'c'     => '$\frac{1}{2}$',
                'd'     => '$\frac{7}{15}$',
                'e'     => '$\frac{8}{15}$',
                'exp'   => '- Banyak cara memilih 2 dari 10 pegawai: $C(10,2) = \frac{10 \times 9}{2} = 45$.
- Banyak cara memilih 1 laki-laki dan 1 perempuan: $C(6,1) \times C(4,1) = 6 \times 4 = 24$.
- Peluang $= \frac{24}{45} = \mathbf{\frac{8}{15}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU4-031', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Cerita — Kerja Bersama & Penyelesaian Sisa',
                'q'     => 'Tim A dapat mendigitalisasi seluruh arsip kepegawaian dalam waktu $12\text{ hari}$, sedangkan Tim B dapat menyelesaikan pekerjaan yang sama dalam waktu $15\text{ hari}$. Kedua tim bekerja bersama selama $4\text{ hari}$, kemudian Tim A dipindahkan ke tugas lain sehingga sisa pekerjaan diselesaikan oleh Tim B sendirian. Total waktu dari awal hingga seluruh arsip selesai didigitalisasi adalah...',
                'a'     => '6 hari',
                'b'     => '8 hari',
                'c'     => '9 hari',
                'd'     => '12 hari',
                'e'     => '10 hari',
                'exp'   => '- Kecepatan gabungan A dan B per hari $= \frac{1}{12} + \frac{1}{15} = \frac{5 + 4}{60} = \frac{9}{60} = \frac{3}{20}$.
- Pekerjaan selesai dalam $4\text{ hari}$ bersama $= 4 \times \frac{3}{20} = \frac{12}{20} = \frac{3}{5}$.
- Sisa pekerjaan $= 1 - \frac{3}{5} = \frac{2}{5}$.
- Waktu Tim B menyelesaikan sisa $= \frac{2/5}{1/15} = \frac{2}{5} \times 15 = 6\text{ hari}$.
- Total waktu dari awal sampai selesai $= 4 + 6 = \mathbf{10\text{ hari}}$.',
            ],

            // === FIGURAL SVG (4 soal dengan 4 SVG baru) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU4-032', 'diff' => 'sedang', 'ans' => 'B', 'svg' => $svgTriRotate,
                'ref'   => 'TIU Figural — Serial Rotasi Segitiga & Warna',
                'q'     => 'Perhatikan pola perubahan posisi puncak segitiga (bertitik hitam) dan warnanya pada tiga kotak pertama di atas. Gambar yang tepat untuk mengisi kotak keempat bertanda **?** adalah...',
                'a'     => 'Segitiga biru dengan puncak bertitik hitam menghadap ke kanan',
                'b'     => 'Segitiga merah dengan puncak bertitik hitam menghadap ke kanan',
                'c'     => 'Segitiga merah dengan puncak bertitik hitam menghadap ke atas',
                'd'     => 'Segitiga biru dengan puncak bertitik hitam menghadap ke kiri',
                'e'     => 'Segitiga merah dengan puncak bertitik hitam menghadap ke bawah',
                'exp'   => 'Terdapat dua aturan simultan:
1) Segitiga berputar $90^\circ$ **berlawanan arah jarum jam**: Atas $\to$ Kiri $\to$ Bawah $\to$ **Kanan**.
2) Warna segitiga bergantian: Biru $\to$ Merah $\to$ Biru $\to$ **Merah**.
Maka kotak keempat berisi **segitiga merah dengan puncak bertitik hitam menghadap ke kanan**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU4-033', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgMirrorHoriz,
                'ref'   => 'TIU Figural — Pencerminan Simetri Horizontal',
                'q'     => 'Perhatikan bangun huruf **L biru** dan **lingkaran merah** pada kotak atas yang dicerminkan terhadap garis putus-putus **Cermin Horizontal** ke kotak bawah bertanda **?**. Posisi bayangan yang paling tepat adalah...',
                'a'     => 'Batang tegak biru berpindah ke kanan, kaki mendatar tetap di bawah mengarah ke kiri, dan lingkaran merah di kiri atas',
                'b'     => 'Batang tegak biru tetap di kiri, kaki mendatar tetap di bawah mengarah ke kanan, dan lingkaran merah di kanan bawah',
                'c'     => 'Batang tegak biru berpindah ke kanan, kaki mendatar di atas mengarah ke kiri, dan lingkaran merah di kiri bawah',
                'd'     => 'Batang tegak biru tetap di kiri, kaki mendatar di atas mengarah ke kanan, dan lingkaran merah tetap di kanan atas',
                'e'     => 'Batang tegak biru tetap di kiri, kaki mendatar berpindah ke atas mengarah ke kanan, dan lingkaran merah berpindah ke sudut kanan bawah',
                'exp'   => 'Pada **pencerminan terhadap sumbu horizontal**, posisi **kiri–kanan tetap**, sedangkan posisi **atas–bawah bertukar**:
- Batang tegak huruf L tetap di **kiri**, sedangkan kaki mendatarnya yang semula di bawah berpindah ke **atas** mengarah ke kanan.
- Lingkaran merah yang semula di **kanan atas** berpindah menjadi di **kanan bawah**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU4-034', 'diff' => 'sedang', 'ans' => 'D', 'svg' => $svgOddSymmetry,
                'ref'   => 'TIU Figural — Ketidaksamaan Sumbu Simetri',
                'q'     => 'Amati kelima poligon berlabel **A** hingga **E** pada gambar di atas. Manakah satu bangun datar yang **berbeda** berdasarkan sifat simetri lipat dan keberaturannya dibandingkan keempat bangun lainnya?',
                'a'     => 'Gambar A (Segitiga sama sisi)',
                'b'     => 'Gambar B (Persegi)',
                'c'     => 'Gambar C (Segilima beraturan)',
                'd'     => 'Gambar D (Jajar genjang miring)',
                'e'     => 'Gambar E (Segienam beraturan)',
                'exp'   => 'Gambar A (3 sumbu simetri), B (4 sumbu simetri), C (5 sumbu simetri), dan E (6 sumbu simetri) semuanya adalah **poligon beraturan yang memiliki sumbu simetri lipat**, sedangkan **Gambar D (Jajar genjang miring)** adalah satu-satunya bangun yang **tidak memiliki sumbu simetri lipat ($0$ sumbu simetri)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU4-035', 'diff' => 'sulit', 'ans' => 'C', 'svg' => $svgHatchAnalogy,
                'ref'   => 'TIU Figural — Analogi Pertukaran Arsiran Luar–Dalam',
                'q'     => 'Perhatikan analogi gambar di atas: **persegi besar putih kosong berisi lingkaran kecil berarsir miring biru** berubah menjadi **persegi besar berarsir miring biru berisi lingkaran kecil putih kosong**. Dengan pola transformasi yang sama, **segitiga besar putih kosong berisi belah ketupat kecil berarsir miring hijau** akan berubah menjadi...',
                'a'     => 'Belah ketupat besar berarsir miring hijau berisi segitiga kecil putih kosong',
                'b'     => 'Segitiga besar putih kosong berisi belah ketupat kecil putih kosong',
                'c'     => 'Segitiga besar berarsir miring hijau berisi belah ketupat kecil putih kosong',
                'd'     => 'Segitiga besar berarsir miring biru berisi lingkaran kecil putih kosong',
                'e'     => 'Persegi besar berarsir miring hijau berisi belah ketupat kecil putih kosong',
                'exp'   => 'Aturan transformasinya adalah **pertukaran isian/arsiran antara bangun luar dan bangun dalam** tanpa mengubah bentuk maupun ukuran keduanya. Maka segitiga besar kosong + belah ketupat kecil arsir hijau berubah menjadi **segitiga besar berarsir miring hijau berisi belah ketupat kecil putih kosong**.',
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
