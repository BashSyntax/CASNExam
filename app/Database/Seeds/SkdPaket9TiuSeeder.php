<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket9TiuSeeder extends Seeder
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

        // 4 Brand-New Custom SVG Figural Graphics for Paket 9
        // 1. Seri Rotasi 45 derajat CW + Tambah 1 Garis Vertikal (Utara+1 -> Timur Laut+2 -> Timur+3 -> ? Tenggara+4)
        $svgRotateAddLine = '<svg viewBox="0 0 420 112" width="420" height="112" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="112" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Utara (0 deg) + 1 garis merah
            . '<rect x="18" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<line x1="25" y1="24" x2="25" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<circle cx="56" cy="56" r="20" fill="none" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="56" y1="56" x2="56" y2="36" stroke="#2563eb" stroke-width="3"/>'
            . '<circle cx="56" cy="36" r="3.5" fill="#2563eb" stroke="none"/>'
            . '<circle cx="56" cy="56" r="3" fill="#0f294a" stroke="none"/>'
            // Box 2: Timur Laut (45 deg) + 2 garis merah
            . '<rect x="118" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<line x1="125" y1="24" x2="125" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<line x1="131" y1="24" x2="131" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<circle cx="156" cy="56" r="20" fill="none" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="156" y1="56" x2="170" y2="42" stroke="#2563eb" stroke-width="3"/>'
            . '<circle cx="170" cy="42" r="3.5" fill="#2563eb" stroke="none"/>'
            . '<circle cx="156" cy="56" r="3" fill="#0f294a" stroke="none"/>'
            // Box 3: Timur (90 deg) + 3 garis merah
            . '<rect x="218" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<line x1="225" y1="24" x2="225" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<line x1="231" y1="24" x2="231" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<line x1="237" y1="24" x2="237" y2="38" stroke="#dc2626" stroke-width="2.5"/>'
            . '<circle cx="256" cy="56" r="20" fill="none" stroke="#94a3b8" stroke-width="1.5"/>'
            . '<line x1="256" y1="56" x2="276" y2="56" stroke="#2563eb" stroke-width="3"/>'
            . '<circle cx="276" cy="56" r="3.5" fill="#2563eb" stroke="none"/>'
            . '<circle cx="256" cy="56" r="3" fill="#0f294a" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="76" height="76" rx="6" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="65" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 2. Ketidaksamaan Posisi Titik Relatif terhadap Diagonal: A, B, D, E berlawanan sisi; C sepihak (sama sisi)
        $svgDiagonalOdd = '<svg viewBox="0 0 460 116" width="460" height="116" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="460" height="116" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // A: berlawanan sisi
            . '<rect x="16" y="16" width="72" height="72" rx="6" fill="#fff"/>'
            . '<line x1="16" y1="88" x2="88" y2="16" stroke="#64748b" stroke-width="2"/>'
            . '<circle cx="36" cy="38" r="6" fill="#2563eb" stroke="none"/>'
            . '<circle cx="70" cy="68" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="47" y="106" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">A</text>'
            // B: berlawanan sisi
            . '<rect x="104" y="16" width="72" height="72" rx="6" fill="#fff"/>'
            . '<line x1="104" y1="88" x2="176" y2="16" stroke="#64748b" stroke-width="2"/>'
            . '<circle cx="156" cy="64" r="6" fill="#2563eb" stroke="none"/>'
            . '<circle cx="126" cy="40" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="135" y="106" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">B</text>'
            // C: SAMA SISI (keduanya di kiri-atas diagonal -> berbeda!)
            . '<rect x="192" y="16" width="72" height="72" rx="6" fill="#fff"/>'
            . '<line x1="192" y1="88" x2="264" y2="16" stroke="#64748b" stroke-width="2"/>'
            . '<circle cx="210" cy="36" r="6" fill="#2563eb" stroke="none"/>'
            . '<circle cx="228" cy="38" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="223" y="106" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">C</text>'
            // D: berlawanan sisi
            . '<rect x="280" y="16" width="72" height="72" rx="6" fill="#fff"/>'
            . '<line x1="280" y1="88" x2="352" y2="16" stroke="#64748b" stroke-width="2"/>'
            . '<circle cx="304" cy="34" r="6" fill="#2563eb" stroke="none"/>'
            . '<circle cx="328" cy="72" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="311" y="106" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">D</text>'
            // E: berlawanan sisi
            . '<rect x="368" y="16" width="72" height="72" rx="6" fill="#fff"/>'
            . '<line x1="368" y1="88" x2="440" y2="16" stroke="#64748b" stroke-width="2"/>'
            . '<circle cx="424" cy="62" r="6" fill="#2563eb" stroke="none"/>'
            . '<circle cx="386" cy="46" r="6" fill="#dc2626" stroke="none"/>'
            . '<text x="399" y="106" font-size="13" font-weight="bold" fill="#0f294a" stroke="none">E</text>'
            . '</g></svg>';

        // 3. Analogi Rotasi 180 derajat + Ubah Bentuk Dalam (Lingkaran putih -> Persegi kuning)
        $svgAnalogy180 = '<svg viewBox="0 0 440 112" width="440" height="112" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="440" height="112" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // 1: Segitiga biru ke atas + lingkaran putih di dalam
            . '<rect x="14" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<polygon points="52,26 80,82 24,82" fill="#2563eb"/>'
            . '<circle cx="52" cy="64" r="8" fill="#fff" stroke="#0f294a" stroke-width="1.5"/>'
            // Arrow ->
            . '<text x="97" y="62" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">&#8594;</text>'
            // 2: Segitiga biru ke bawah (180 deg) + persegi kuning di dalam
            . '<rect x="120" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<polygon points="158,86 130,30 186,30" fill="#2563eb"/>'
            . '<rect x="150" y="42" width="16" height="16" fill="#facc15" stroke="#0f294a" stroke-width="1.5"/>'
            // Separator ::
            . '<text x="208" y="64" font-size="22" font-weight="bold" fill="#64748b" stroke="none">::</text>'
            // 3: Panah hijau ke kiri + lingkaran putih di dalam
            . '<rect x="234" y="18" width="76" height="76" rx="6" fill="#fff"/>'
            . '<polygon points="244,56 270,32 270,45 300,45 300,67 270,67 270,80" fill="#16a34a"/>'
            . '<circle cx="278" cy="56" r="7" fill="#fff" stroke="#0f294a" stroke-width="1.5"/>'
            // Arrow ->
            . '<text x="317" y="62" font-size="18" font-weight="bold" fill="#0f294a" stroke="none">&#8594;</text>'
            // 4: ?
            . '<rect x="342" y="18" width="76" height="76" rx="6" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="372" y="65" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 4. Seri Pergeseran Dua Objek Berlawanan Arah pada Grid 2x2:
        // Lingkaran Biru (CW): TL -> TR -> BR -> ?(BL)
        // Segitiga Oranye (CCW): TR -> TL -> BL -> ?(BR)
        $svgOppositeMotion = '<svg viewBox="0 0 420 112" width="420" height="112" xmlns="http://www.w3.org/2000/svg">'
            . '<rect x="0" y="0" width="420" height="112" rx="10" fill="#f8fafc" stroke="#cbd5e1"/>'
            . '<g stroke="#0f294a" stroke-width="2">'
            // Box 1: Blue=TL, Orange=TR
            . '<rect x="18" y="18" width="76" height="76" fill="#fff"/>'
            . '<line x1="56" y1="18" x2="56" y2="94"/><line x1="18" y1="56" x2="94" y2="56"/>'
            . '<circle cx="37" cy="37" r="10" fill="#2563eb" stroke="none"/>'
            . '<polygon points="75,26 86,47 64,47" fill="#f97316" stroke="none"/>'
            // Box 2: Blue=TR, Orange=TL
            . '<rect x="118" y="18" width="76" height="76" fill="#fff"/>'
            . '<line x1="156" y1="18" x2="156" y2="94"/><line x1="118" y1="56" x2="194" y2="56"/>'
            . '<circle cx="175" cy="37" r="10" fill="#2563eb" stroke="none"/>'
            . '<polygon points="137,26 148,47 126,47" fill="#f97316" stroke="none"/>'
            // Box 3: Blue=BR, Orange=BL
            . '<rect x="218" y="18" width="76" height="76" fill="#fff"/>'
            . '<line x1="256" y1="18" x2="256" y2="94"/><line x1="218" y1="56" x2="294" y2="56"/>'
            . '<circle cx="275" cy="75" r="10" fill="#2563eb" stroke="none"/>'
            . '<polygon points="237,64 248,85 226,85" fill="#f97316" stroke="none"/>'
            // Box 4: ?
            . '<rect x="318" y="18" width="76" height="76" fill="#eff6ff" stroke-dasharray="5,4"/>'
            . '<text x="348" y="65" font-size="28" font-weight="bold" fill="#2563eb" stroke="none">?</text>'
            . '</g></svg>';

        // 35 Original TIU Paket 9 Questions
        $items = [
            // === VERBAL: ANALOGI (4 soal) ===
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU9-001', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'KepmenPANRB 321/2024 — TIU Verbal Analogi Kalimat',
                'q'     => 'Kalimat yang memiliki pola hubungan makna paling setara dengan kalimat **"Katalisator mempercepat reaksi kimia tanpa ikut habis bereaksi."** adalah...',
                'a'     => 'Bahan bakar menggerakkan mesin kendaraan hingga habis terbakar di ruang bakar.',
                'b'     => 'Mediator memperlancar penyelesaian sengketa tanpa menjadi pihak yang bersengketa.',
                'c'     => 'Hakim menjatuhkan vonis pidana setelah terdakwa mengakui kesalahannya di pengadilan.',
                'd'     => 'Pupuk menyuburkan tanah pertanian sehingga hasil panen meningkat tajam.',
                'e'     => 'Pelarut melarutkan garam dapur hingga membentuk larutan homogen.',
                'exp'   => 'Hubungan inti kalimat adalah **peran fasilitator eksternal yang mempercepat/memperlancar proses tanpa ikut terlibat/habis sebagai subjek proses**. **Mediator** menjalankan peran analogis tersebut terhadap sengketa.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU9-002', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analogi — Hubungan Fungsi Pelindung',
                'q'     => '**ANTIBODI : PATOGEN = ... : ...**',
                'a'     => 'Kompas : Utara',
                'b'     => 'Barometer : Tekanan',
                'c'     => 'Kabel : Listrik',
                'd'     => 'Enkripsi : Penyadapan',
                'e'     => 'Jurnal : Peneliti',
                'exp'   => '**Antibodi** berfungsi sebagai mekanisme pertahanan untuk menangkal **patogen**; analoginya **enkripsi** berfungsi sebagai mekanisme pengamanan data untuk menangkal **penyadapan**.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU9-003', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analogi — Kalimat Kompleks',
                'q'     => 'Hubungan kalimat **"Arsitek merancang cetak biru gedung sebelum kontraktor membangun fisiknya."** sepadan dengan kalimat...',
                'a'     => 'Komponis menyusun partitur musik sebelum orkestra memainkannya di panggung.',
                'b'     => 'Dokter memeriksa pasien setelah apoteker menyerahkan resep obat.',
                'c'     => 'Petani memanen padi ketika hujan deras mengguyur persawahan.',
                'd'     => 'Wartawan mencetak surat kabar sebelum peristiwa berita terjadi.',
                'e'     => 'Pilot menerbangkan pesawat sementara penumpang membeli tiket di loket.',
                'exp'   => 'Polanya adalah **[Perancang] menghasilkan [dokumen rancangan] sebelum [Pelaksana] mengeksekusinya**. **Komponis $\to$ partitur $\to$ orkestra** tepat mengikuti urutan logis dan peran tersebut.',
            ],
            [
                'topic' => 'tiu-verbal-analogi', 'code' => 'TIU9-004', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analogi — Relasi Abstrak Pengujian',
                'q'     => '**HIPOTESIS : EKSPERIMEN = ... : ...**',
                'a'     => 'Definisi : Kamus',
                'b'     => 'Simpulan : Pendahuluan',
                'c'     => 'Peta : Wilayah',
                'd'     => 'Aksioma : Kebetulan',
                'e'     => 'Dakwaan : Persidangan',
                'exp'   => '**Hipotesis** merupakan dugaan awal yang kebenarannya diuji melalui **eksperimen**; sepadan dengan **dakwaan** sebagai tuduhan awal yang pembuktiannya diuji melalui **persidangan**.',
            ],

            // === VERBAL: SILOGISME (5 soal) ===
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU9-005', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Verbal Silogisme — Modus Tollens & Hukum De Morgan',
                'q'     => 'Perhatikan premis berikut:
1) Jika sistem kelistrikan stabil **dan** cadangan bahan bakar cukup, maka operasional bandara berjalan normal.
2) Hari ini operasional bandara **tidak** berjalan normal.
Simpulan yang paling sah adalah...',
                'a'     => 'Sistem kelistrikan tidak stabil dan cadangan bahan bakar tidak cukup.',
                'b'     => 'Sistem kelistrikan stabil tetapi cadangan bahan bakar cukup.',
                'c'     => 'Sistem kelistrikan tidak stabil atau cadangan bahan bakar tidak cukup.',
                'd'     => 'Sistem kelistrikan pasti rusak total hari ini.',
                'e'     => 'Jika cadangan bahan bakar cukup, operasional bandara pasti berjalan normal.',
                'exp'   => 'Misalkan $P$: kelistrikan stabil, $Q$: bahan bakar cukup, $R$: operasional normal. Premis: $(P \land Q) \to R$ dan $\neg R$. Dengan Modus Tollens diperoleh $\neg(P \land Q)$, yang menurut Hukum De Morgan ekuivalen dengan $\neg P \lor \neg Q$: **sistem kelistrikan tidak stabil atau cadangan bahan bakar tidak cukup**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU9-006', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Silogisme — Kuantor Universal, Eksistensial & Negasi',
                'q'     => 'Diketahui tiga premis:
1) Semua peserta yang lolos seleksi tahap akhir telah lulus uji integritas.
2) Sebagian pendaftar formasi analis adalah peserta yang lolos seleksi tahap akhir.
3) Tidak ada pegawai yang melanggar kode etik lulus uji integritas.
Simpulan yang **pasti benar** dari ketiga premis tersebut adalah...',
                'a'     => 'Sebagian pendaftar formasi analis tidak melanggar kode etik.',
                'b'     => 'Semua pendaftar formasi analis lulus uji integritas.',
                'c'     => 'Sebagian peserta lolos seleksi tahap akhir melanggar kode etik.',
                'd'     => 'Semua pegawai yang tidak melanggar kode etik adalah pendaftar formasi analis.',
                'e'     => 'Tidak ada pendaftar formasi analis yang melanggar kode etik.',
                'exp'   => 'Dari Premis 2 ada anggota pendaftar analis yang lolos tahap akhir. Menurut Premis 1, kelompok tersebut lulus uji integritas. Menurut Premis 3 (kontraposisi), yang lulus uji integritas tidak melanggar kode etik. Jadi, **sebagian pendaftar formasi analis tidak melanggar kode etik**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU9-007', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Verbal Silogisme — Disjungsi & Modus Tollens',
                'q'     => 'Perhatikan premis-premis berikut:
1) Rapat evaluasi dilakukan secara daring **atau** dipindahkan ke aula lantai 4.
2) Jika rapat dipindahkan ke aula lantai 4, maka seluruh peserta wajib membawa kartu akses gedung.
3) Hari ini sebagian peserta tidak membawa kartu akses gedung.
Simpulan yang sah adalah...',
                'a'     => 'Rapat evaluasi dibatalkan sampai besok.',
                'b'     => 'Rapat evaluasi dipindahkan ke aula lantai 4 tanpa kartu akses.',
                'c'     => 'Sebagian peserta mengikuti rapat di aula lantai 4.',
                'd'     => 'Rapat evaluasi dilakukan secara daring sekaligus di aula lantai 4.',
                'e'     => 'Rapat evaluasi dilakukan secara daring.',
                'exp'   => 'Misalkan $D$: daring, $A$: aula lantai 4, $K$: seluruh peserta membawa kartu akses. Premis: $D \lor A$, $A \to K$, dan $\neg K$ (karena sebagian peserta tidak membawa kartu akses). Dari $A \to K$ dan $\neg K$ didapat $\neg A$. Dari $D \lor A$ dan $\neg A$ (silogisme disjungtif) disimpulkan **$D$ (rapat evaluasi dilakukan secara daring)**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU9-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Silogisme — Negasi Pernyataan Berkuantor',
                'q'     => 'Negasi (ingkaran) yang paling tepat secara logika dari pernyataan **"Semua inovasi layanan digital mempercepat proses verifikasi atau menurunkan biaya administrasi."** adalah...',
                'a'     => 'Semua inovasi layanan digital tidak mempercepat proses verifikasi dan tidak menurunkan biaya administrasi.',
                'b'     => 'Ada inovasi layanan digital yang tidak mempercepat proses verifikasi dan tidak menurunkan biaya administrasi.',
                'c'     => 'Ada inovasi layanan digital yang tidak mempercepat proses verifikasi atau tidak menurunkan biaya administrasi.',
                'd'     => 'Tidak ada inovasi layanan digital yang mempercepat proses verifikasi.',
                'e'     => 'Sebagian inovasi layanan digital mempercepat proses verifikasi tetapi menaikkan biaya administrasi.',
                'exp'   => 'Bentuk logika pernyataan awal adalah $\forall x\,(P(x) \lor Q(x))$. Ingkarannya adalah $\exists x\,\neg(P(x) \lor Q(x)) \equiv \exists x\,(\neg P(x) \land \neg Q(x))$, yaitu: **Ada inovasi layanan digital yang tidak mempercepat proses verifikasi dan tidak menurunkan biaya administrasi**.',
            ],
            [
                'topic' => 'tiu-verbal-silogisme', 'code' => 'TIU9-009', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Verbal Silogisme — Rantai Implikasi & Kontraposisi',
                'q'     => 'Diketahui rangkaian pernyataan berikut:
1) Jika anggaran riset energi terbarukan meningkat, maka kapasitas pembangkit surya bertambah.
2) Jika kapasitas pembangkit surya bertambah, maka ketergantungan pada impor batu bara menurun.
3) Jika ketergantungan pada impor batu bara menurun, maka defisit neraca energi menyusut.
Simpulan yang **ekuivalen** dengan rangkaian premis tersebut adalah...',
                'a'     => 'Jika defisit neraca energi menyusut, maka anggaran riset energi terbarukan pasti meningkat.',
                'b'     => 'Jika anggaran riset energi terbarukan tidak meningkat, maka defisit neraca energi tidak menyusut.',
                'c'     => 'Kapasitas pembangkit surya bertambah meskipun anggaran riset menurun.',
                'd'     => 'Jika defisit neraca energi tidak menyusut, maka anggaran riset energi terbarukan tidak meningkat.',
                'e'     => 'Defisit neraca energi hanya disebabkan oleh impor batu bara.',
                'exp'   => 'Silogisme hipotetis menghasilkan $P \to Q \to R \to S \implies (P \to S)$. Pernyataan yang ekuivalen dengan $P \to S$ adalah kontraposisinya ($\neg S \to \neg P$): **Jika defisit neraca energi tidak menyusut, maka anggaran riset energi terbarukan tidak meningkat**.',
            ],

            // === VERBAL: ANALITIS (4 soal) ===
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU9-010', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Verbal Analitis — Penjadwalan 6 Kegiatan',
                'q'     => 'Enam kegiatan instansi — **Audit (A), Bimtek (B), Evaluasi (E), Forum (F), Kunjungan (K), dan Rapat (R)** — dijadwalkan satu kegiatan per hari dari **Senin sampai Sabtu** dengan ketentuan:
- Kunjungan dilaksanakan tepat satu hari setelah Forum.
- Bimtek dilaksanakan pada hari Kamis.
- Audit dilaksanakan sebelum Evaluasi, dan keduanya dipisahkan tepat satu hari.
- Rapat dilaksanakan pada hari Sabtu.
Kegiatan yang dilaksanakan pada hari **Rabu** dan **Jumat** secara berturut-turut adalah...',
                'a'     => 'Kunjungan dan Evaluasi',
                'b'     => 'Audit dan Evaluasi',
                'c'     => 'Forum dan Audit',
                'd'     => 'Audit dan Kunjungan',
                'e'     => 'Evaluasi dan Forum',
                'exp'   => 'Posisi tetap: Kamis (4) = B, Sabtu (6) = R. Hari tersisa: Senin(1), Selasa(2), Rabu(3), Jumat(5). Pasangan berurutan $(F, K)$ hanya mungkin menempati $(1, 2)$ atau $(2, 3)$. Agar $A$ sebelum $E$ dipisahkan tepat satu hari ($\text{pos}(E)-\text{pos}(A)=2$), maka haruslah $A=3$ (Rabu) dan $E=5$ (Jumat), sehingga $F=1$ (Senin) dan $K=2$ (Selasa). Jadi Rabu = **Audit** dan Jumat = **Evaluasi**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU9-011', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Verbal Analitis — Denah Gedung 5 Lantai',
                'q'     => 'Sebuah gedung pelayanan publik berlantai 5 (Lantai 1 paling bawah hingga Lantai 5 paling atas) ditempati lima divisi berbeda: **Arsip, Humas, Keuangan, Layanan, dan TI** (satu divisi per lantai) dengan syarat:
- Divisi Layanan berada tepat satu lantai di bawah Divisi Keuangan.
- Divisi TI berada tepat satu lantai di bawah Divisi Humas.
- Divisi Arsip berada di lantai yang bersebelahan langsung dengan Divisi Keuangan sekaligus bersebelahan langsung dengan Divisi TI.
Divisi yang menempati **Lantai 2** dan **Lantai 4** secara berturut-turut adalah...',
                'a'     => 'Layanan dan Humas',
                'b'     => 'Arsip dan TI',
                'c'     => 'TI dan Keuangan',
                'd'     => 'Keuangan dan TI',
                'e'     => 'Keuangan dan Humas',
                'exp'   => 'Syarat ketiga membuat blok 3 lantai berurutan `(Keuangan, Arsip, TI)` ke atas atau `(TI, Arsip, Keuangan)` ke atas. Jika `(TI, Arsip, Keuangan)` ke atas, lantai tepat di atas TI adalah Arsip, bertentangan dengan syarat kedua bahwa Humas tepat di atas TI. Jadi urutan naik pasti `(Keuangan, Arsip, TI)`. Digabung dengan Layanan tepat di bawah Keuangan dan Humas tepat di atas TI, susunan Lantai 1–5 adalah: **1=Layanan, 2=Keuangan, 3=Arsip, 4=TI, 5=Humas**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU9-012', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Verbal Analitis — Kombinasi Tim Bersyarat Ganda',
                'q'     => 'Dari enam pegawai (**Dina, Eka, Fajar, Gita, Hendra, dan Intan**) akan dipilih **4 orang** untuk tim satgas bencana dengan ketentuan:
1) Jika Dina dipilih, maka Fajar juga harus dipilih.
2) Eka dan Gita tidak boleh dipilih bersamaan.
3) Jika Hendra tidak dipilih, maka Intan harus dipilih.
4) Fajar dan Intan tidak boleh dipilih bersamaan.
Jika **Dina** dipastikan masuk dalam tim satgas, dua pegawai lain yang **pasti ikut terpilih** bersamanya adalah...',
                'a'     => 'Fajar dan Hendra',
                'b'     => 'Fajar dan Eka',
                'c'     => 'Hendra dan Intan',
                'd'     => 'Eka dan Gita',
                'e'     => 'Fajar dan Gita',
                'exp'   => 'Dina dipilih $\xrightarrow{(1)}$ **Fajar** pasti dipilih. Fajar dipilih $\xrightarrow{(4)}$ **Intan** pasti tidak dipilih. Intan tidak dipilih $\xrightarrow{(3)}$ **Hendra** pasti dipilih (kontraposisi $\neg H \to I$ adalah $\neg I \to H$). Satu kursi sisanya diisi Eka *atau* Gita. Jadi yang pasti ikut terpilih adalah **Fajar dan Hendra**.',
            ],
            [
                'topic' => 'tiu-verbal-analitis', 'code' => 'TIU9-013', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Verbal Analitis — Pemeringkatan Tak Lengkap',
                'q'     => 'Enam pegawai ($P, Q, R, S, T, U$) memperoleh skor evaluasi kinerja yang seluruhnya berbeda dengan keterangan:
- Skor $P$ lebih tinggi daripada $Q$, tetapi lebih rendah daripada $R$.
- Skor $S$ lebih tinggi daripada $T$, tetapi lebih rendah daripada $Q$.
- Skor $U$ lebih rendah daripada $P$, tetapi lebih tinggi daripada $S$.
Berdasarkan informasi tersebut, pernyataan yang **pasti benar** adalah...',
                'a'     => 'Skor $U$ lebih tinggi daripada skor $Q$.',
                'b'     => 'Skor $Q$ lebih tinggi daripada skor $U$.',
                'c'     => 'Skor $P$ merupakan skor paling tinggi.',
                'd'     => 'Skor $S$ menempati peringkat paling rendah.',
                'e'     => 'Skor $R$ paling tinggi dan skor $T$ paling rendah.',
                'exp'   => 'Dari ketentuan 1 dan 2 didapat $R > P > Q > S > T$. Ketentuan 3 menempatkan $U$ di antara $P$ dan $S$ (bisa $P > U > Q > S$ atau $P > Q > U > S$), sehingga posisi relatif $Q$ dan $U$ tidak dapat dipastikan. Yang pasti: **$R$ tertinggi (peringkat 1)** dan **$T$ terendah (peringkat 6)**.',
            ],

            // === NUMERIK: BERHITUNG CEPAT (5 soal) ===
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU9-014', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Berhitung — Trik Selisih Kuadrat',
                'q'     => 'Hasil dari $\frac{87{,}5^2 - 12{,}5^2}{75 \times 25}$ adalah...',
                'a'     => '2',
                'b'     => '3',
                'c'     => '4',
                'd'     => '5',
                'e'     => '8',
                'exp'   => 'Gunakan identitas $a^2 - b^2 = (a - b)(a + b)$:
$$\frac{(87{,}5 - 12{,}5)(87{,}5 + 12{,}5)}{75 \times 25} = \frac{75 \times 100}{75 \times 25} = \frac{100}{25} = 4.$$',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU9-015', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Berhitung — Pecahan & Persentase Istimewa',
                'q'     => 'Nilai dari $37{,}5\% \times 640 - \frac{5}{12} \times 288 + 0{,}25 \times 120$ adalah...',
                'a'     => '150',
                'b'     => '140',
                'c'     => '160',
                'd'     => '180',
                'e'     => '120',
                'exp'   => 'Konversi ke pecahan istimewa: $37{,}5\% = \frac{3}{8}$ dan $0{,}25 = \frac{1}{4}$.
- $\frac{3}{8} \times 640 = 3 \times 80 = 240$
- $\frac{5}{12} \times 288 = 5 \times 24 = 120$
- $\frac{1}{4} \times 120 = 30$
Maka hasilnya adalah $240 - 120 + 30 = \mathbf{150}$.',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU9-016', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Berhitung — Sifat Distributif Desimal',
                'q'     => 'Nilai dari $18{,}4 \times 6{,}25 + 18{,}4 \times 3{,}75 - 8{,}4 \times 10$ adalah...',
                'a'     => '84',
                'b'     => '92',
                'c'     => '96',
                'd'     => '100',
                'e'     => '108',
                'exp'   => 'Gunakan sifat distributif:
$$18{,}4 \times (6{,}25 + 3{,}75) - 84 = 18{,}4 \times 10 - 84 = 184 - 84 = \mathbf{100}.$$',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU9-017', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Berhitung — Penyederhanaan Eksponen',
                'q'     => 'Hasil paling sederhana dari $\frac{2^{12} + 2^{10}}{2^{9} \times 5}$ adalah...',
                'a'     => '1',
                'b'     => '2',
                'c'     => '4',
                'd'     => '5',
                'e'     => '8',
                'exp'   => 'Faktorkan pembilang dengan mengeluarkan $2^{10}$:
$$\frac{2^{10}(2^2 + 1)}{2^9 \times 5} = \frac{2^{10} \times 5}{2^9 \times 5} = 2^{10-9} = \mathbf{2}.$$',
            ],
            [
                'topic' => 'tiu-numerik-berhitung', 'code' => 'TIU9-018', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Berhitung — Trik Aljabar Simetris',
                'q'     => 'Jika $x + y = 14$ dan $xy = 45$, maka nilai dari $x^2 + y^2 - xy$ adalah...',
                'a'     => '45',
                'b'     => '51',
                'c'     => '56',
                'd'     => '60',
                'e'     => '61',
                'exp'   => 'Gunakan identitas $x^2 + y^2 - xy = (x + y)^2 - 3xy$:
$$(14)^2 - 3(45) = 196 - 135 = \mathbf{61}.$$',
            ],

            // === NUMERIK: DERET ANGKA & HURUF (5 soal) ===
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU9-019', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Deret — Deret 3 Larik',
                'q'     => 'Tentukan dua bilangan berikutnya pada deret berikut:
**4, 100, 5, 8, 93, 11, 16, 86, 17, ..., ...**',
                'a'     => '24 dan 79',
                'b'     => '32 dan 79',
                'c'     => '32 dan 80',
                'd'     => '23 dan 79',
                'e'     => '32 dan 23',
                'exp'   => 'Deret terdiri atas **3 larik**:
- Larik 1 (suku 1, 4, 7, 10): $4 \xrightarrow{\times 2} 8 \xrightarrow{\times 2} 16 \xrightarrow{\times 2} \mathbf{32}$
- Larik 2 (suku 2, 5, 8, 11): $100 \xrightarrow{-7} 93 \xrightarrow{-7} 86 \xrightarrow{-7} \mathbf{79}$
- Larik 3 (suku 3, 6, 9): $5 \xrightarrow{+6} 11 \xrightarrow{+6} 17$
Jadi dua suku berikutnya adalah **32 dan 79**.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU9-020', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TIU Numerik Deret — Selisih Bilangan Kuadrat',
                'q'     => 'Bilangan yang tepat untuk melengkapi deret **3, 4, 8, 17, 33, 58, ...** adalah...',
                'a'     => '83',
                'b'     => '88',
                'c'     => '92',
                'd'     => '94',
                'e'     => '96',
                'exp'   => 'Perhatikan selisih antarsuku berturut-turut: $+1\,(1^2),\; +4\,(2^2),\; +9\,(3^2),\; +16\,(4^2),\; +25\,(5^2)$. Maka selisih berikutnya adalah $+6^2 = +36$, sehingga suku berikutnya $58 + 36 = \mathbf{94}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU9-021', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Deret — Selisih Bilangan Kubik',
                'q'     => 'Bilangan selanjutnya pada deret **2, 3, 11, 38, 102, ...** adalah...',
                'a'     => '227',
                'b'     => '217',
                'c'     => '202',
                'd'     => '232',
                'e'     => '247',
                'exp'   => 'Selisih antarsuku membentuk deret pangkat tiga ($n^3$):
$3 - 2 = 1^3$, $11 - 3 = 2^3$, $38 - 11 = 3^3$, $102 - 38 = 4^3$.
Suku berikutnya adalah $102 + 5^3 = 102 + 125 = \mathbf{227}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU9-022', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TIU Numerik Deret — Pola Operasi Bergantian',
                'q'     => 'Dua bilangan yang tepat untuk melanjutkan deret **5, 10, 7, 14, 11, 22, 19, ..., ...** adalah...',
                'a'     => '36 dan 33',
                'b'     => '38 dan 36',
                'c'     => '28 dan 25',
                'd'     => '38 dan 41',
                'e'     => '38 dan 35',
                'exp'   => 'Pola operasi bergantian $\times 2$ lalu $-3$:
$5 \xrightarrow{\times 2} 10 \xrightarrow{-3} 7 \xrightarrow{\times 2} 14 \xrightarrow{-3} 11 \xrightarrow{\times 2} 22 \xrightarrow{-3} 19 \xrightarrow{\times 2} \mathbf{38} \xrightarrow{-3} \mathbf{35}$.',
            ],
            [
                'topic' => 'tiu-numerik-deret', 'code' => 'TIU9-023', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Deret — Deret Huruf Kombinasi 2 Larik',
                'q'     => 'Dua huruf yang tepat untuk melanjutkan pola **B, Z, E, X, H, V, K, T, ..., ...** adalah...',
                'a'     => 'M dan R',
                'b'     => 'N dan S',
                'c'     => 'N dan R',
                'd'     => 'O dan R',
                'e'     => 'N dan Q',
                'exp'   => 'Konversi huruf ke urutan abjad ($A=1, \dots, Z=26$):
- Larik ganjil ($+3$): $B(2) \to E(5) \to H(8) \to K(11) \to \mathbf{N(14)}$
- Larik genap ($-2$): $Z(26) \to X(24) \to V(22) \to T(20) \to \mathbf{R(18)}$
Jadi dua huruf berikutnya adalah **N dan R**.',
            ],

            // === NUMERIK: PERBANDINGAN KUANTITATIF (4 soal) ===
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU9-024', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TIU Numerik Perbandingan — Luas & Keliling Bangun Datar',
                'q'     => 'Sebuah persegi panjang berukuran panjang $18\text{ cm}$ dan lebar $8\text{ cm}$. Sebuah persegi memiliki luas yang sama dengan luas persegi panjang tersebut.
- $P$ = Keliling persegi panjang tersebut
- $Q$ = Keliling persegi tersebut
Hubungan kuantitatif yang benar antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Luas persegi panjang $= 18 \times 8 = 144\text{ cm}^2$, sehingga sisi persegi $= \sqrt{144} = 12\text{ cm}$.
- $P = 2(18 + 8) = 52\text{ cm}$
- $Q = 4 \times 12 = 48\text{ cm}$
Karena $52 > 48$, maka **$P > Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU9-025', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Perbandingan — Kecepatan Rata-Rata Pulang-Pergi',
                'q'     => 'Seorang kurir dinas berkendara dari Kota A ke Kota B dengan kecepatan rata-rata $60\text{ km/jam}$, lalu langsung kembali ke Kota A melalui rute yang sama dengan kecepatan rata-rata $40\text{ km/jam}$.
- $P$ = Kecepatan rata-rata seluruh perjalanan pulang-pergi (dalam $\text{km/jam}$)
- $Q = 50\text{ km/jam}$
Hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = Q + 2$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Untuk jarak pulang-pergi sama, kecepatan rata-rata menggunakan rata-rata harmonik:
$$P = \frac{2 v_1 v_2}{v_1 + v_2} = \frac{2 \times 60 \times 40}{60 + 40} = \frac{4800}{100} = 48\text{ km/jam}.$$
Karena $48 < 50$, maka **$P < Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU9-026', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TIU Numerik Perbandingan — Operasi Pecahan',
                'q'     => 'Diketahui dua besaran berikut:
- $P = \frac{7}{12} + \frac{5}{8}$
- $Q = 1\frac{5}{24}$
Hubungan yang tepat antara $P$ dan $Q$ adalah...',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$2P = Q$',
                'e'     => 'Hubungan $P$ dan $Q$ tidak dapat ditentukan',
                'exp'   => 'Samakan penyebut menjadi $24$:
$$P = \frac{14}{24} + \frac{15}{24} = \frac{29}{24} = 1\frac{5}{24} = Q.$$
Jadi **$P = Q$**.',
            ],
            [
                'topic' => 'tiu-numerik-perbandingan', 'code' => 'TIU9-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TIU Numerik Perbandingan — Akar Kuadrat & Ketidakpastian Tanda',
                'q'     => 'Diketahui $x$ dan $y$ adalah bilangan real dengan $x^2 = 36$ dan $y = 4$.
- $P = x + y$
- $Q = 5$
Manakah hubungan yang benar antara $P$ dan $Q$?',
                'a'     => '$P > Q$',
                'b'     => '$P < Q$',
                'c'     => '$P = Q$',
                'd'     => '$P = 2Q$',
                'e'     => 'Informasi yang diberikan tidak cukup untuk memutuskan hubungan $P$ dan $Q$',
                'exp'   => 'Dari $x^2 = 36$ diperoleh dua kemungkinan nilai real, yaitu $x = 6$ atau $x = -6$.
- Jika $x = 6$, maka $P = 6 + 4 = 10 > Q$.
- Jika $x = -6$, maka $P = -6 + 4 = -2 < Q$.
Karena hasil perbandingannya dapat berbeda, **hubungan $P$ dan $Q$ tidak dapat ditentukan**.',
            ],

            // === NUMERIK: SOAL CERITA (4 soal) ===
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU9-028', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TIU Numerik Soal Cerita — Harga Beli, Diskon & Margin Untung',
                'q'     => 'Sebuah koperasi pegawai membeli satu paket alat tulis kantor seharga **Rp240.000**. Pengurus menetapkan harga label sedemikian rupa sehingga setelah memberikan **diskon 20%** kepada anggota, koperasi tetap memperoleh **keuntungan 25%** dari harga beli. Harga label yang harus dipasang koperasi adalah...',
                'a'     => 'Rp320.000',
                'b'     => 'Rp350.000',
                'c'     => 'Rp360.000',
                'd'     => 'Rp375.000',
                'e'     => 'Rp400.000',
                'exp'   => 'Harga jual bersih (untung $25\%$): $125\% \times 240.000 = \text{Rp}300.000$.
Karena harga jual bersih merupakan $80\%$ dari harga label ($L$) setelah diskon $20\%$:
$$0{,}8 \times L = 300.000 \implies L = \frac{300.000}{0{,}8} = \mathbf{\text{Rp}375.000}.$$',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU9-029', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TIU Numerik Soal Cerita — Rasio Tiga Besaran',
                'q'     => 'Anggaran pelatihan sebesar **Rp153.000.000** dibagi kepada Divisi A, Divisi B, dan Divisi C. Perbandingan alokasi Divisi A dan Divisi B adalah **$3 : 4$**, sedangkan perbandingan alokasi Divisi B dan Divisi C adalah **$2 : 5$**. Selisih alokasi anggaran antara Divisi C dan Divisi A adalah...',
                'a'     => 'Rp54.000.000',
                'b'     => 'Rp63.000.000',
                'c'     => 'Rp72.000.000',
                'd'     => 'Rp81.000.000',
                'e'     => 'Rp90.000.000',
                'exp'   => 'Samakan perbandingan $B$: $A : B = 3 : 4$ dan $B : C = 2 : 5 = 4 : 10$, sehingga $A : B : C = 3 : 4 : 10$ (total $17$ bagian).
Nilai $1$ bagian $= \frac{153.000.000}{17} = \text{Rp}9.000.000$.
Selisih $C - A = (10 - 3) \times 9.000.000 = 7 \times 9.000.000 = \mathbf{\text{Rp}63.000.000}$.',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU9-030', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TIU Numerik Soal Cerita — Kerja Bersama 3 Orang',
                'q'     => 'Ardi dapat menyelesaikan digitalisasi satu bundel arsip dalam **12 jam**, Bima dalam **15 jam**, dan Citra dalam **20 jam**. Apabila ketiganya bekerja bersama-sama secara bersamaan, waktu yang diperlukan untuk menyelesaikan satu bundel arsip tersebut adalah...',
                'a'     => '5 jam',
                'b'     => '4 jam',
                'c'     => '6 jam',
                'd'     => '5,5 jam',
                'e'     => '4,5 jam',
                'exp'   => 'Laju kerja gabungan per jam:
$$\frac{1}{t} = \frac{1}{12} + \frac{1}{15} + \frac{1}{20} = \frac{5 + 4 + 3}{60} = \frac{12}{60} = \frac{1}{5} \implies t = \mathbf{5\text{ jam}}.$$',
            ],
            [
                'topic' => 'tiu-numerik-cerita', 'code' => 'TIU9-031', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TIU Numerik Soal Cerita — Peluang Bersyarat Sederhana',
                'q'     => 'Sebuah kotak penyimpanan berisi 12 map berkas: **7 map Prioritas** (terdiri atas 4 map merah dan 3 map biru) serta **5 map Reguler** (terdiri atas 2 map merah dan 3 map biru). Satu map diambil secara acak dan diketahui bahwa map yang terambil berwarna **merah**. Peluang bahwa map tersebut berlabel **Prioritas** adalah...',
                'a'     => '$\frac{1}{3}$',
                'b'     => '$\frac{4}{7}$',
                'c'     => '$\frac{2}{3}$',
                'd'     => '$\frac{7}{12}$',
                'e'     => '$\frac{1}{2}$',
                'exp'   => 'Karena sudah diketahui map yang terambil berwarna **merah**, ruang sampel tereduksi menjadi seluruh map merah, yaitu $4 + 2 = 6$ map. Dari $6$ map merah tersebut, $4$ di antaranya berlabel Prioritas:
$$P(\text{Prioritas} \mid \text{Merah}) = \frac{4}{6} = \mathbf{\frac{2}{3}}.$$',
            ],

            // === FIGURAL (4 soal SVG baru) ===
            [
                'topic' => 'tiu-figural', 'code' => 'TIU9-032', 'diff' => 'sulit', 'ans' => 'D', 'svg' => $svgRotateAddLine,
                'ref'   => 'TIU Figural — Seri Rotasi 45° & Penambahan Elemen Garis',
                'q'     => 'Perhatikan pola deret gambar di atas secara saksama. Gambar yang paling tepat untuk mengisi kotak bertanda tanya (**?**) adalah...',
                'a'     => 'Jarum mengarah ke Selatan ($180^\circ$) dengan 4 garis vertikal merah di pojok kiri atas',
                'b'     => 'Jarum mengarah ke Tenggara ($135^\circ$) dengan 3 garis vertikal merah di pojok kiri atas',
                'c'     => 'Jarum mengarah ke Barat Daya ($225^\circ$) dengan 4 garis vertikal merah di pojok kiri atas',
                'd'     => 'Jarum mengarah ke Tenggara ($135^\circ$) dengan 4 garis vertikal merah di pojok kiri atas',
                'e'     => 'Jarum mengarah ke Timur Laut ($45^\circ$) dengan 4 garis vertikal merah di pojok kiri atas',
                'exp'   => 'Terdapat dua aturan serempak: (1) jarum biru berputar **$45^\circ$ searah jarum jam** di tiap langkah: Utara ($0^\circ$) $\to$ Timur Laut ($45^\circ$) $\to$ Timur ($90^\circ$) $\to$ **Tenggara ($135^\circ$)**; (2) jumlah garis vertikal merah di pojok kiri atas bertambah $+1$: $1 \to 2 \to 3 \to \mathbf{4}$.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU9-033', 'diff' => 'sulit', 'ans' => 'C', 'svg' => $svgDiagonalOdd,
                'ref'   => 'TIU Figural — Ketidaksamaan Posisi Relatif terhadap Garis Diagonal',
                'q'     => 'Dari lima gambar berlabel **A, B, C, D, dan E** di atas, empat gambar mengikuti satu aturan posisi titik yang sama terhadap garis diagonal. Gambar manakah yang **berbeda**?',
                'a'     => 'Gambar A',
                'b'     => 'Gambar B',
                'c'     => 'Gambar C',
                'd'     => 'Gambar D',
                'e'     => 'Gambar E',
                'exp'   => 'Pada Gambar A, B, D, dan E, titik biru dan titik merah selalu berada di **sisi yang berlawanan** (terpisah) oleh garis diagonal. Hanya pada **Gambar C** kedua titik berada pada **sisi yang sama** (keduanya di wilayah kiri-atas garis diagonal).',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU9-034', 'diff' => 'sulit', 'ans' => 'E', 'svg' => $svgAnalogy180,
                'ref'   => 'TIU Figural — Analogi Rotasi 180° & Transformasi Bentuk Dalam',
                'q'     => 'Amati hubungan perubahan pasangan gambar sebelah kiri pada ilustrasi di atas. Dengan pola transformasi yang sama, gambar yang tepat untuk mengisi kotak bertanda tanya (**?**) adalah...',
                'a'     => 'Tanda panah besar hijau menunjuk ke kiri dengan persegi kuning di dalamnya',
                'b'     => 'Tanda panah besar hijau menunjuk ke kanan dengan lingkaran putih di dalamnya',
                'c'     => 'Tanda panah besar biru menunjuk ke kanan dengan persegi kuning di dalamnya',
                'd'     => 'Tanda panah besar hijau menunjuk ke atas dengan persegi kuning di dalamnya',
                'e'     => 'Tanda panah besar hijau menunjuk ke kanan dengan persegi kuning di dalamnya',
                'exp'   => 'Aturan analogi: (1) bangun luar diputar **$180^\circ$** dengan warna tetap (segitiga biru menghadap atas $\to$ menghadap bawah; maka tanda panah hijau menghadap kiri $\to$ **menghadap kanan**); (2) bangun kecil di dalamnya berubah dari **lingkaran putih** menjadi **persegi kuning**.',
            ],
            [
                'topic' => 'tiu-figural', 'code' => 'TIU9-035', 'diff' => 'sulit', 'ans' => 'B', 'svg' => $svgOppositeMotion,
                'ref'   => 'TIU Figural — Seri Pergeseran Dua Objek Berlawanan Arah',
                'q'     => 'Perhatikan pergerakan **lingkaran biru** dan **segitiga oranye** pada grid $2 \times 2$ di atas. Posisi kedua objek pada kotak bertanda tanya (**?**) adalah...',
                'a'     => 'Lingkaran biru di petak kiri-atas dan segitiga oranye di petak kanan-bawah',
                'b'     => 'Lingkaran biru di petak kiri-bawah dan segitiga oranye di petak kanan-bawah',
                'c'     => 'Lingkaran biru di petak kanan-bawah dan segitiga oranye di petak kiri-bawah',
                'd'     => 'Lingkaran biru di petak kiri-bawah dan segitiga oranye di petak kanan-atas',
                'e'     => 'Lingkaran biru di petak kanan-atas dan segitiga oranye di petak kiri-bawah',
                'exp'   => 'Dua objek bergerak berlawanan arah satu petak tiap langkah:
- **Lingkaran biru** (searah jarum jam): Kiri-Atas $\to$ Kanan-Atas $\to$ Kanan-Bawah $\to$ **Kiri-Bawah**.
- **Segitiga oranye** (berlawanan jarum jam): Kanan-Atas $\to$ Kiri-Atas $\to$ Kiri-Bawah $\to$ **Kanan-Bawah**.',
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
