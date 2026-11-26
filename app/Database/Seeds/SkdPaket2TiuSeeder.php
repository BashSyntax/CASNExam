<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket2TiuSeeder extends Seeder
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

        // 4 SVG Figural diagrams (verified visual patterns)
        $svgRot = '<svg viewBox="0 0 460 110" width="100%" style="max-width:460px;background:#f8fafc;border-radius:10px;border:1px solid #cbd5e1;" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0f294a" stroke-width="2" fill="none">'
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<line x1="54" y1="55" x2="54" y2="25" stroke="#1d4ed8" stroke-width="4"/><circle cx="54" cy="25" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="106" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="128" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<line x1="168" y1="55" x2="198" y2="55" stroke="#1d4ed8" stroke-width="4"/><circle cx="198" cy="55" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="220" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="242" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<line x1="282" y1="55" x2="282" y2="85" stroke="#1d4ed8" stroke-width="4"/><circle cx="282" cy="85" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="334" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="356" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="389" y="65" font-size="28" font-weight="bold" fill="#1d4ed8" stroke="none">?</text>'
            . '</g></svg>';

        $svgSides = '<svg viewBox="0 0 460 110" width="100%" style="max-width:460px;background:#f8fafc;border-radius:10px;border:1px solid #cbd5e1;" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0f294a" stroke-width="2.5">'
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="54,26 80,76 28,76" fill="#dbeafe"/>'
            . '<text x="106" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="128" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="146" y="33" width="44" height="44" fill="#dcfce7"/>'
            . '<text x="220" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="242" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="282,27 308,46 298,77 266,77 256,46" fill="#fef3c7"/>'
            . '<text x="334" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="356" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="389" y="65" font-size="28" font-weight="bold" fill="#1d4ed8" stroke="none">?</text>'
            . '</g></svg>';

        $svgDots = '<svg viewBox="0 0 460 110" width="100%" style="max-width:460px;background:#f8fafc;border-radius:10px;border:1px solid #cbd5e1;" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0f294a" stroke-width="2">'
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="34" cy="35" r="7" fill="#0f294a"/>'
            . '<text x="106" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="128" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="148" cy="35" r="7" fill="#0f294a"/><circle cx="188" cy="35" r="7" fill="#0f294a"/><circle cx="168" cy="72" r="7" fill="#0f294a"/>'
            . '<text x="220" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="242" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="262" cy="32" r="6" fill="#0f294a"/><circle cx="302" cy="32" r="6" fill="#0f294a"/><circle cx="282" cy="55" r="6" fill="#0f294a"/><circle cx="262" cy="78" r="6" fill="#0f294a"/><circle cx="302" cy="78" r="6" fill="#0f294a"/>'
            . '<text x="334" y="60" font-size="18" fill="#64748b" stroke="none">→</text>'
            . '<rect x="356" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="389" y="65" font-size="28" font-weight="bold" fill="#1d4ed8" stroke="none">?</text>'
            . '</g></svg>';

        $svgAnalogy = '<svg viewBox="0 0 460 110" width="100%" style="max-width:460px;background:#f8fafc;border-radius:10px;border:1px solid #cbd5e1;" xmlns="http://www.w3.org/2000/svg">'
            . '<g stroke="#0f294a" stroke-width="2">'
            . '<rect x="14" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<rect x="28" y="29" width="52" height="52" fill="#1d4ed8"/><circle cx="54" cy="55" r="14" fill="#ffffff"/>'
            . '<text x="105" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            . '<rect x="122" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<circle cx="162" cy="55" r="26" fill="#1d4ed8"/><rect x="150" y="43" width="24" height="24" fill="#ffffff"/>'
            . '<text x="212" y="60" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">::</text>'
            . '<rect x="236" y="15" width="80" height="80" rx="8" fill="#fff"/>'
            . '<polygon points="276,25 306,82 246,82" fill="#16a34a"/><rect x="266" y="54" width="20" height="20" fill="#ffffff"/>'
            . '<text x="327" y="60" font-size="18" fill="#64748b" stroke="none">:</text>'
            . '<rect x="346" y="15" width="80" height="80" rx="8" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="379" y="65" font-size="28" font-weight="bold" fill="#1d4ed8" stroke="none">?</text>'
            . '</g></svg>';

        $items = [
            // === VERBAL ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU2-001', 'diff' => 'mudah', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analogi — Hubungan Alat & Objek',
                'q'     => "**STETOSKOP : DOKTER** = **KOMPAS : ...**",
                'a'     => 'Peta', 'b' => 'Nakhoda', 'c' => 'Utara', 'd' => 'Pelabuhan', 'e' => 'Samudra',
                'exp'   => 'Hubungan alat kerja dan profesinya: stetoskop digunakan oleh dokter, sedangkan kompas digunakan oleh **nakhoda** (penunjuk arah pelayaran).',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU2-002', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Hubungan Sebab Akibat',
                'q'     => "**KEMARAU : KEKERINGAN** = **ABRASI : ...**",
                'a'     => 'Hujan', 'b' => 'Pegunungan', 'c' => 'Gempa', 'd' => 'Pengikisan pantai', 'e' => 'Reboisasi',
                'exp'   => 'Kemarau panjang mengakibatkan kekeringan, sebagaimana abrasi mengakibatkan **pengikisan pantai**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU2-003', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi Kalimat',
                'q'     => "Hubungan objek pada kalimat *\"Hakim menjatuhkan vonis di ruang sidang\"* setara dengan kalimat...",
                'a'     => 'Koki menyajikan hidangan di dapur restoran',
                'b'     => 'Buku dibaca oleh mahasiswa di perpustakaan',
                'c'     => 'Hujan mengguyur kota sejak pagi hari',
                'd'     => 'Pesawat terbang melintasi samudra luas',
                'e'     => 'Padi dipanen petani pada musim kemarau',
                'exp'   => 'Pola aktif **Profesi + melakukan aksi khas + objek hasil + keterangan tempat**: Hakim/menjatuhkan/vonis/di ruang sidang setara dengan Koki/menyajikan/hidangan/di dapur restoran.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU2-004', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analogi — Hubungan Bagian & Keseluruhan',
                'q'     => "**BAIT : PUISI** = **PASAL : ...**",
                'a'     => 'Hakim', 'b' => 'Pengadilan', 'c' => 'Sanksi', 'd' => 'Penjara', 'e' => 'Undang-Undang',
                'exp'   => 'Bait adalah bagian penyusun puisi, sedangkan pasal adalah bagian penyusun **Undang-Undang**.',
            ],

            // === VERBAL SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU2-005', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Silogisme — Modus Tollens',
                'q'     => "Jika berkas peserta lengkap, maka peserta lolos seleksi administrasi.\nRaka tidak lolos seleksi administrasi.\n\nSimpulan yang **paling sah** adalah...",
                'a'     => 'Raka terlambat mendaftar seleksi',
                'b'     => 'Sebagian berkas Raka sudah lengkap',
                'c'     => 'Berkas Raka tidak lengkap',
                'd'     => 'Raka mengundurkan diri dari seleksi',
                'e'     => 'Tidak dapat ditarik kesimpulan',
                'exp'   => 'Modus Tollens: $P \to Q$ dan $\neg Q$, maka sah disimpulkan $\neg P$ (**berkas Raka tidak lengkap**).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU2-006', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Silogisme — Kuantor Universal & Partikular',
                'q'     => "Semua peserta pelatihan kepemimpinan wajib menyusun proyek perubahan.\nSebagian pegawai Dinas Pendidikan adalah peserta pelatihan kepemimpinan.\n\nSimpulan yang tepat adalah...",
                'a'     => 'Sebagian pegawai Dinas Pendidikan wajib menyusun proyek perubahan',
                'b'     => 'Semua pegawai Dinas Pendidikan wajib menyusun proyek perubahan',
                'c'     => 'Tidak ada pegawai Dinas Pendidikan yang menyusun proyek perubahan',
                'd'     => 'Semua yang menyusun proyek perubahan adalah pegawai Dinas Pendidikan',
                'e'     => 'Sebagian peserta pelatihan kepemimpinan tidak wajib menyusun proyek perubahan',
                'exp'   => 'Dari premis "Semua A adalah B" dan "Sebagian C adalah A", kesimpulan logis yang sah adalah **"Sebagian C adalah B"**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU2-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Silogisme — Silogisme Hipotetis & Ekuivalensi',
                'q'     => "Jika anggaran disetujui, maka laboratorium baru dibangun.\nJika laboratorium baru dibangun, maka kapasitas pengujian meningkat.\nKenyataannya, kapasitas pengujian **tidak meningkat**.\n\nSimpulan yang pasti benar adalah...",
                'a'     => 'Anggaran disetujui tetapi pembangunan tertunda',
                'b'     => 'Laboratorium baru sedang dibangun',
                'c'     => 'Kapasitas pengujian meningkat tahun depan',
                'd'     => 'Anggaran tidak disetujui',
                'e'     => 'Laboratorium lama mengalami kerusakan',
                'exp'   => 'Rantai implikasi $P \to Q$ dan $Q \to R$ menghasilkan $P \to R$. Karena $\neg R$ (kapasitas tidak meningkat), maka menurut Modus Tollens pasti $\neg P$ (**anggaran tidak disetujui**).',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU2-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Silogisme — Negasi Implikasi',
                'q'     => "Negasi (ingkaran) dari pernyataan:\n*\"Jika peserta melanggar tata tertib ujian, maka peserta didiskualifikasi\"*\nadalah...",
                'a'     => 'Jika peserta tidak melanggar tata tertib ujian, maka peserta tidak didiskualifikasi',
                'b'     => 'Peserta melanggar tata tertib ujian dan peserta tidak didiskualifikasi',
                'c'     => 'Peserta tidak melanggar tata tertib ujian atau peserta didiskualifikasi',
                'd'     => 'Jika peserta didiskualifikasi, maka peserta melanggar tata tertib ujian',
                'e'     => 'Peserta tidak melanggar tata tertib ujian dan peserta tidak didiskualifikasi',
                'exp'   => 'Ingkaran dari implikasi $P \to Q$ secara logika adalah $P \land \neg Q$: **Peserta melanggar tata tertib ujian dan tidak didiskualifikasi**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU2-009', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Silogisme — Disjungsi',
                'q'     => "Setiap Jumat pagi, pegawai mengikuti senam bersama **atau** kerja bakti lingkungan.\nPada Jumat pagi ini, pegawai tidak mengikuti senam bersama.\n\nSimpulan yang tepat adalah...",
                'a'     => 'Pegawai libur pada Jumat pagi ini',
                'b'     => 'Pegawai mengikuti senam bersama di siang hari',
                'c'     => 'Pegawai tidak melaksanakan kegiatan apa pun',
                'd'     => 'Sebagian pegawai tetap melaksanakan senam',
                'e'     => 'Pada Jumat pagi ini, pegawai mengikuti kerja bakti lingkungan',
                'exp'   => 'Silogisme disjungtif: $P \lor Q$ dan $\neg P$, maka sah disimpulkan $Q$ (**mengikuti kerja bakti lingkungan**).',
            ],

            // === VERBAL PENALARAN ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU2-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Penalaran Analitis — Urutan Skor',
                'q'     => "Lima peserta tryout (Arif, Bima, Citra, Dinda, dan Eka) memperoleh skor SKD berbeda:\n- Skor Citra lebih tinggi daripada Bima, tetapi lebih rendah daripada Eka.\n- Skor Arif lebih tinggi daripada Eka.\n- Skor Dinda berada tepat di antara Bima dan Citra.\n\nUrutan peserta dari skor **tertinggi ke terendah** adalah...",
                'a'     => 'Arif, Citra, Eka, Dinda, Bima',
                'b'     => 'Eka, Arif, Citra, Dinda, Bima',
                'c'     => 'Arif, Eka, Citra, Dinda, Bima',
                'd'     => 'Arif, Eka, Dinda, Citra, Bima',
                'e'     => 'Bima, Dinda, Citra, Eka, Arif',
                'exp'   => 'Dari premis: $A > E > C > B$, dan $D$ tepat di antara $C$ dan $B$ ($C > D > B$). Urutan lengkap: **Arif > Eka > Citra > Dinda > Bima**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU2-011', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Penalaran Analitis — Jadwal Piket',
                'q'     => "Jadwal piket layanan 5 hari kerja (Senin–Jumat) diisi oleh Fajar, Gita, Hadi, Intan, dan Joko masing-masing tepat 1 hari:\n- Fajar piket tepat satu hari sebelum Gita.\n- Hadi piket pada hari Rabu.\n- Joko tidak piket pada hari Senin dan tidak berdekatan dengan Hadi.\n\nSiapakah yang bertugas piket pada hari **Jumat**?",
                'a'     => 'Joko', 'b' => 'Intan', 'c' => 'Gita', 'd' => 'Fajar', 'e' => 'Hadi',
                'exp'   => 'Hadi = Rabu. Joko tidak boleh Senin dan tidak boleh berdekatan dengan Rabu (Selasa/Kamis), sehingga satu-satunya hari yang tersisa untuk **Joko adalah Jumat**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU2-012', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Penalaran Analitis — Meja Bundar',
                'q'     => "Enam peserta rapat (P, Q, R, S, T, U) duduk melingkar menghadap pusat meja bundar:\n- P duduk tepat berhadapan dengan S.\n- Q duduk tepat di sebelah kanan P.\n- T duduk tepat di sebelah kiri S.\n- R duduk di antara Q dan S.\n\nSiapakah yang duduk tepat berhadapan dengan **Q**?",
                'a'     => 'P', 'b' => 'R', 'c' => 'S', 'd' => 'T', 'e' => 'U',
                'exp'   => 'Posisi searah jarum jam (menghadap pusat, kanan = berlawanan jarum jam): Misal P di posisi 1, S di posisi 4. Kanan P adalah posisi 2 = Q. Antara Q(2) dan S(4) adalah R(3). Kiri S(4) adalah posisi 5 = T (karena menghadap pusat, kiri S searah ke posisi 5), dan U di posisi 6. Maka Q(2) berhadapan dengan posisi 5 = **T**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU2-013', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Penalaran Analitis — Kombinasi Pilihan',
                'q'     => "Dari 4 modul pelatihan (M1, M2, M3, M4), seorang peserta harus memilih tepat 2 modul dengan syarat:\n- Jika memilih M1, maka wajib memilih M3.\n- M2 dan M4 tidak boleh dipilih bersamaan.\n\nManakah pasangan modul yang **tidak mungkin** dipilih peserta?",
                'a'     => 'M1 dan M3', 'b' => 'M1 dan M2', 'c' => 'M2 dan M3', 'd' => 'M3 dan M4', 'e' => 'M3 saja jika aturan dilonggarkan',
                'exp'   => 'Jika memilih M1, peserta wajib memilih M3. Karena hanya boleh memilih 2 modul, pasangan M1 harus (M1, M3). Maka **M1 dan M2** melanggar syarat pertama.',
            ],

            // === NUMERIK BERHITUNG CEPAT (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU2-014', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Numerik — Operasi Pecahan & Persen',
                'q'     => 'Hasil dari $37{,}5\% \times 240 + \frac{5}{8} \times 160$ adalah...',
                'a'     => '170', 'b' => '180', 'c' => '190', 'd' => '200', 'e' => '210',
                'exp'   => '$37{,}5\% = \frac{3}{8}$. Maka $\frac{3}{8} \times 240 = 90$, dan $\frac{5}{8} \times 160 = 100$. Total = $90 + 100 = 190$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU2-015', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik — Selisih Kuadrat Aljabar',
                'q'     => 'Nilai dari $\frac{87^2 - 13^2}{87 - 13}$ adalah...',
                'a'     => '100', 'b' => '74', 'c' => '87', 'd' => '113', 'e' => '148',
                'exp'   => 'Gunakan sifat selisih kuadrat $a^2 - b^2 = (a - b)(a + b)$. Maka $\frac{(87 - 13)(87 + 13)}{87 - 13} = 87 + 13 = 100$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU2-016', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik — Akar & Pangkat',
                'q'     => 'Hasil dari $\sqrt{144} + \sqrt[3]{125} \times 4 - 2^3$ adalah...',
                'a'     => '18', 'b' => '20', 'c' => '22', 'd' => '24', 'e' => '28',
                'exp'   => '$\sqrt{144} = 12$, $\sqrt[3]{125} = 5$, dan $2^3 = 8$. Dahulukan perkalian: $12 + (5 \times 4) - 8 = 12 + 20 - 8 = 24$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU2-017', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik — Distributif Cepat',
                'q'     => 'Hasil dari $125 \times 18 + 125 \times 34 - 125 \times 12$ adalah...',
                'a'     => '4.500', 'b' => '5.000', 'c' => '5.250', 'd' => '5.500', 'e' => '6.000',
                'exp'   => 'Gunakan sifat distributif: $125 \times (18 + 34 - 12) = 125 \times 40 = 5.000$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU2-018', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik — Persamaan Linear',
                'q'     => 'Jika $\frac{3x - 5}{4} = 7$, maka nilai dari $2x + 3$ adalah...',
                'a'     => '19', 'b' => '21', 'c' => '22', 'd' => '23', 'e' => '25',
                'exp'   => '$3x - 5 = 28 \Rightarrow 3x = 33 \Rightarrow x = 11$. Maka $2x + 3 = 2(11) + 3 = 25$.',
            ],

            // === NUMERIK DERET ANGKA (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU2-019', 'diff' => 'mudah', 'ans' => 'C',
                'ref'   => 'TIU Deret — Bertingkat',
                'q'     => "Lanjutkan pola deret angka berikut:\n**4, 7, 12, 19, 28, ...**",
                'a'     => '35', 'b' => '37', 'c' => '39', 'd' => '41', 'e' => '43',
                'exp'   => 'Selisih antarsuku bertambah ganjil: $+3, +5, +7, +9$, maka berikutnya $+11$. Jadi $28 + 11 = 39$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU2-020', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Deret — Pola Fibonacci',
                'q'     => "Angka yang tepat untuk melengkapi deret berikut:\n**3, 5, 8, 13, 21, 34, ...**",
                'a'     => '55', 'b' => '47', 'c' => '52', 'd' => '58', 'e' => '60',
                'exp'   => 'Pola Fibonacci (tiap suku = jumlah 2 suku sebelumnya): $21 + 34 = 55$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU2-021', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Deret — Larik Ganda',
                'q'     => "Dua angka berikutnya pada deret:\n**5, 40, 10, 35, 15, 30, ..., ...**",
                'a'     => '20, 20', 'b' => '25, 25', 'c' => '18, 25', 'd' => '20, 25', 'e' => '20, 35',
                'exp'   => 'Larik ganjil: $5, 10, 15, \mathbf{20}$ ($+5$). Larik genap: $40, 35, 30, \mathbf{25}$ ($-5$). Jawabannya **20, 25**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU2-022', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Deret — Operasi Campuran',
                'q'     => "Tentukan suku selanjutnya dari deret:\n**2, 5, 11, 23, 47, ...**",
                'a'     => '91', 'b' => '95', 'c' => '94', 'd' => '89', 'e' => '97',
                'exp'   => 'Pola tiap suku adalah $(\times 2) + 1$: $2\times2+1=5$, $5\times2+1=11$, $11\times2+1=23$, $23\times2+1=47$, maka $47\times2+1 = 95$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU2-023', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Deret — Huruf & Pola Lompat',
                'q'     => "Huruf berikutnya yang melengkapi pola:\n**B, E, H, K, N, ...**",
                'a'     => 'O', 'b' => 'P', 'c' => 'R', 'd' => 'S', 'e' => 'Q',
                'exp'   => 'Posisi abjad: B(2), E(5), H(8), K(11), N(14) — selalu bertambah $+3$. Maka $14 + 3 = 17$, yaitu huruf **Q**.',
            ],

            // === NUMERIK PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU2-024', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Perbandingan Kuantitatif',
                'q'     => "Diketahui:\n\$P = 25\\% \\text{ dari } 320\$\n\$Q = \\frac{3}{5} \\text{ dari } 125\$\n\nHubungan yang tepat antara \$P\$ dan \$Q\$ adalah...",
                'a'     => '$P > Q$', 'b' => '$P < Q$', 'c' => '$P = Q$', 'd' => '$P = 2Q$', 'e' => 'Hubungan tidak dapat ditentukan',
                'exp'   => '$P = 0{,}25 \times 320 = 80$, sedangkan $Q = \frac{3}{5} \times 125 = 75$. Jadi **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU2-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Perbandingan Kuantitatif — Pekerja & Waktu',
                'q'     => "Sebuah proyek renovasi gedung diselesaikan oleh 12 pekerja dalam waktu 15 hari.\n- \$X\$ = waktu (hari) yang dibutuhkan jika proyek dikerjakan oleh 18 pekerja dengan kecepatan kerja sama.\n- \$Y = 10\$.\n\nHubungan antara \$X\$ dan \$Y\$ adalah...",
                'a'     => '$X > Y$', 'b' => '$X < Y$', 'c' => '$X = Y$', 'd' => '$2X = Y$', 'e' => 'Tidak dapat ditentukan',
                'exp'   => 'Perbandingan berbalik nilai: $12 \times 15 = 18 \times X \Rightarrow 180 = 18X \Rightarrow X = 10$. Karena $Y = 10$, maka **$X = Y$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU2-026', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Perbandingan Kuantitatif — Geometri',
                'q'     => "Sebuah persegi memiliki keliling 36 cm, dan sebuah persegi panjang berukuran panjang 12 cm dan lebar 8 cm.\n- \$P\$ = Luas persegi (\$\\text{cm}^2\$)\n- \$Q\$ = Luas persegi panjang (\$\\text{cm}^2\$)\n\nHubungan yang benar adalah...",
                'a'     => '$P > Q$', 'b' => '$P < Q$', 'c' => '$P = Q$', 'd' => '$P - Q = 15$', 'e' => 'Tidak dapat ditentukan',
                'exp'   => 'Sisi persegi $= 36 / 4 = 9$ cm, luas $P = 9 \times 9 = 81\text{ cm}^2$. Luas persegi panjang $Q = 12 \times 8 = 96\text{ cm}^2$. Jadi **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU2-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Perbandingan Kuantitatif — Pertidaksamaan',
                'q'     => "Diketahui \$x\$ dan \$y\$ adalah bilangan real dengan \$x > 0\$ dan \$y < 0\$.\n- \$A = x + y\$\n- \$B = 0\$\n\nHubungan antara \$A\$ dan \$B\$ adalah...",
                'a'     => '$A > B$', 'b' => '$A < B$', 'c' => '$A = B$', 'd' => '$A = 2B$', 'e' => 'Hubungan antara $A$ dan $B$ tidak dapat ditentukan',
                'exp'   => 'Jika $x = 5, y = -2$, maka $A = 3 > 0$. Namun jika $x = 2, y = -5$, maka $A = -3 < 0$. Karena nilai $A$ bisa positif, nol, atau negatif, **hubungan tidak dapat ditentukan**.',
            ],

            // === NUMERIK SOAL CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU2-028', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TIU Soal Cerita — Jarak, Kecepatan & Waktu',
                'q'     => 'Sebuah mobil dinas berangkat dari Kota A menuju Kota B yang berjarak 210 km pada pukul 07.30 WIB dengan kecepatan rata-rata 60 km/jam. Jika di tengah perjalanan mobil beristirahat selama 30 menit, pada pukul berapa mobil tiba di Kota B?',
                'a'     => '11.00 WIB', 'b' => '11.30 WIB', 'c' => '11.45 WIB', 'd' => '12.00 WIB', 'e' => '10.30 WIB',
                'exp'   => 'Waktu tempuh berkendara $= \frac{210}{60} = 3{,}5$ jam (3 jam 30 menit). Ditambah istirahat 30 menit = total 4 jam. Tiba pukul $07.30 + 04.00 = \mathbf{11.30\text{ WIB}}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU2-029', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Soal Cerita — Aritmetika Sosial & Diskon',
                'q'     => 'Sebuah koperasi menjual buku modul persiapan CPNS seharga Rp80.000 dengan diskon 15%. Jika pembeli membeli 4 buku sekaligus, berapa total uang yang harus dibayar?',
                'a'     => 'Rp256.000', 'b' => 'Rp264.000', 'c' => 'Rp268.000', 'd' => 'Rp272.000', 'e' => 'Rp280.000',
                'exp'   => 'Harga setelah diskon 15% per buku $= 85\% \times 80.000 = \text{Rp}68.000$. Untuk 4 buku $= 4 \times 68.000 = \mathbf{\text{Rp}272.000}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU2-030', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Soal Cerita — Rata-Rata Gabungan',
                'q'     => 'Rata-rata nilai tryout 15 peserta kelas A adalah 82, sedangkan rata-rata nilai 10 peserta kelas B adalah 87. Berapakah rata-rata nilai gabungan seluruh 25 peserta tersebut?',
                'a'     => '84', 'b' => '84,5', 'c' => '85', 'd' => '83,5', 'e' => '85,5',
                'exp'   => 'Jumlah nilai kelas A $= 15 \times 82 = 1.230$. Kelas B $= 10 \times 87 = 870$. Total $= 2.100$. Rata-rata gabungan $= \frac{2.100}{25} = \mathbf{84}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU2-031', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Soal Cerita — Perbandingan Umur',
                'q'     => 'Perbandingan umur Nadia dan Sinta saat ini adalah $3 : 5$. Jika selisih umur mereka 8 tahun, berapakah jumlah umur mereka **4 tahun yang akan datang**?',
                'a'     => '32 tahun', 'b' => '36 tahun', 'c' => '40 tahun', 'd' => '44 tahun', 'e' => '48 tahun',
                'exp'   => 'Selisih rasio $= 5 - 3 = 2$ bagian $= 8$ tahun $\Rightarrow 1$ bagian $= 4$ tahun. Umur saat ini: Nadia $12$ tahun, Sinta $20$ tahun (jumlah $32$ tahun). Empat tahun lagi keduanya bertambah $4$: $32 + 4 + 4 = \mathbf{40\text{ tahun}}$.',
            ],

            // === FIGURAL SVG (4 soal) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU2-032', 'diff' => 'mudah', 'ans' => 'D', 'svg' => $svgRot,
                'ref'   => 'TIU Figural — Serial Rotasi 90 Derajat',
                'q'     => "Perhatikan rangkaian gambar rotasi jarum bertitik merah di atas. Arah jarum yang tepat untuk mengisi kotak tanda tanya (`?`) adalah...",
                'a'     => 'Menghadap ke atas (pukul 12)',
                'b'     => 'Menghadap ke kanan (pukul 3)',
                'c'     => 'Menghadap ke bawah (pukul 6)',
                'd'     => 'Menghadap ke kiri (pukul 9)',
                'e'     => 'Menghadap serong kanan atas',
                'exp'   => 'Jarum berputar $90^\circ$ searah jarum jam pada setiap langkah: Atas (12) → Kanan (3) → Bawah (6) → **Kiri (9)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU2-033', 'diff' => 'mudah', 'ans' => 'B', 'svg' => $svgSides,
                'ref'   => 'TIU Figural — Serial Pertambahan Sisi Poligon',
                'q'     => "Perhatikan pola bangun datar beraturan pada gambar di atas (segitiga → persegi → segilima → `?`). Bangun yang tepat mengisi kotak tanda tanya adalah...",
                'a'     => 'Lingkaran tanpa sudut',
                'b'     => 'Segienam beraturan (heksagon, 6 sisi)',
                'c'     => 'Segitiga sama sisi terbalik',
                'd'     => 'Segidelapan beraturan (oktagon, 8 sisi)',
                'e'     => 'Belah ketupat (4 sisi)',
                'exp'   => 'Jumlah sisi bangun datar bertambah $+1$ pada tiap kotak: 3 sisi (segitiga) → 4 sisi (persegi) → 5 sisi (segilima) → **6 sisi (segienam beraturan)**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU2-034', 'diff' => 'sedang', 'ans' => 'C', 'svg' => $svgDots,
                'ref'   => 'TIU Figural — Serial Penambahan Elemen',
                'q'     => "Perhatikan pola pertambahan titik hitam pada tiga kotak pertama (1 titik → 3 titik → 5 titik → `?`). Jumlah titik hitam yang tepat pada kotak keempat adalah...",
                'a'     => '6 titik hitam',
                'b'     => '8 titik hitam',
                'c'     => '7 titik hitam',
                'd'     => '9 titik hitam',
                'e'     => '10 titik hitam',
                'exp'   => 'Jumlah titik mengikuti pola bilangan ganjil ($+2$ tiap langkah): $1 \to 3 \to 5 \to \mathbf{7\text{ titik hitam}}$.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU2-035', 'diff' => 'sulit', 'ans' => 'A', 'svg' => $svgAnalogy,
                'ref'   => 'TIU Figural — Analogi Pertukaran Bangun Luar & Dalam',
                'q'     => "Perhatikan analogi gambar di atas: **Persegi biru berisi lingkaran putih** berubah menjadi **Lingkaran biru berisi persegi putih**. Dengan pola transformasi yang sama, gambar **Segitiga hijau berisi persegi putih** berubah menjadi...",
                'a'     => 'Persegi hijau berisi segitiga putih di dalamnya',
                'b'     => 'Segitiga putih berisi lingkaran hijau di dalamnya',
                'c'     => 'Lingkaran hijau berisi segitiga putih di dalamnya',
                'd'     => 'Persegi biru berisi segitiga hijau di dalamnya',
                'e'     => 'Dua segitiga hijau saling berdampingan',
                'exp'   => 'Pola transformasi menukar bangun luar dan bangun dalam sambil mempertahankan warna bidang luar (berwarna) dan bidang dalam (putih). Maka segitiga hijau berisi persegi putih menjadi **persegi hijau berisi segitiga putih**.',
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
                'year_tag'         => '2026',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }
    }
}
