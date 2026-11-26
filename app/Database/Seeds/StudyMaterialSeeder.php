<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudyMaterialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $c) {
            $catMap[$c['code']] = (int) $c['id'];
        }
        $topicMap = [];
        foreach ($this->db->table('topics')->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        $modules = [
            // ==================== TWK (5 MODUL) ====================
            [
                'cat'        => 'TWK',
                'topic'      => 'twk-pilar-negara',
                'slug'       => 'twk-pancasila-sejarah-kedudukan-pengamalan',
                'title'      => 'Pancasila: Sejarah Perumusan, Ideologi Terbuka & Pengamalan 5 Sila',
                'summary'    => 'Memahami sejarah BPUPKI–PPKI, kedudukan Pancasila sebagai sumber segala sumber hukum, tiga dimensi nilai ideologi terbuka, dan implementasi butir-butir 5 sila dalam kasus TWK HOTS.',
                'minutes'    => 7,
                'difficulty' => 'dasar',
                'order'      => 1,
                'source'     => 'BPIP RI, MPR RI & Tap MPR No. I/MPR/2003',
                'url'        => 'https://bpip.go.id/',
                'takeaways'  => [
                    'Sidang BPUPKI I (29 Mei–1 Juni 1945) merumuskan dasar negara; Piagam Jakarta disusun 22 Juni 1945; PPKI mengesahkan UUD 1945 & Pancasila pada 18 Agustus 1945.',
                    'Pancasila sebagai ideologi terbuka memiliki 3 lapisan: Nilai Dasar (tetap, Pembukaan UUD 1945 alinea 4), Nilai Instrumental (UU/PP/Perpres), dan Nilai Praksis (perilaku nyata).',
                    'Pasal 2 UU No. 12/2011: Pancasila adalah sumber dari segala sumber hukum negara.',
                    'Dalam soal TWK HOTS, bedakan Sila 2 (HAM & kemanusiaan universal) vs Sila 5 (keadilan sosial, hak milik tidak memeras, kerja keras, menghargai karya).',
                ],
                'html'       => <<<'HTML'
<h4>1. Sejarah Singkat Perumusan &amp; Pengesahan Pancasila</h4>
<ul>
  <li><strong>Sidang BPUPKI I (29 Mei – 1 Juni 1945):</strong> Diketuai dr. K.R.T. Radjiman Wedyodiningrat dengan agenda merumuskan dasar negara. Gagasan disampaikan oleh Moh. Yamin, Prof. Soepomo, dan Ir. Soekarno (1 Juni 1945 diperingati sebagai <em>Hari Lahir Pancasila</em>).</li>
  <li><strong>Panitia Sembilan (22 Juni 1945):</strong> Menghasilkan <em>Piagam Jakarta (Jakarta Charter)</em> sebagai rancangan Pembukaan UUD.</li>
  <li><strong>Sidang PPKI I (18 Agustus 1945):</strong> Mengesahkan UUD 1945 dan Pancasila sebagai dasar negara setelah penyempurnaan tujuh kata pada sila pertama menjadi <em>"Ketuhanan Yang Maha Esa"</em> demi persatuan seluruh bangsa Indonesia.</li>
</ul>

<h4>2. Kedudukan &amp; Dimensi Pancasila sebagai Ideologi Terbuka</h4>
<p>Pancasila mampu beradaptasi dengan perkembangan zaman tanpa mengubah nilai dasarnya. Tiga tingkatan nilainya:</p>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Tingkatan Nilai</th><th>Sifat</th><th>Contoh Wujud</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Nilai Dasar</strong></td><td>Tetap, tidak dapat diubah</td><td>Kelima sila dalam Pembukaan UUD 1945 alinea IV</td></tr>
    <tr><td><strong>Nilai Instrumental</strong></td><td>Dinamis sesuai kebutuhan hukum</td><td>UUD 1945 (batang tubuh), UU, PP, Perpres, Perda</td></tr>
    <tr><td><strong>Nilai Praksis</strong></td><td>Kontekstual dalam keseharian</td><td>Sikap toleransi, gotong royong, pelayanan publik adil</td></tr>
  </tbody>
</table>

<h4>3. Peta Cepat Pengamalan 5 Sila pada Soal Kasus TWK</h4>
<ul>
  <li><strong>Sila 1 (Ketuhanan YME):</strong> Kebebasan beribadah, toleransi antarumat beragama, tidak memaksakan keyakinan kepada orang lain.</li>
  <li><strong>Sila 2 (Kemanusiaan yang Adil &amp; Beradab):</strong> Perlindungan HAM, persamaan derajat, empati kemanusiaan, menolak perundungan dan diskriminasi.</li>
  <li><strong>Sila 3 (Persatuan Indonesia):</strong> Cinta tanah air, mengutamakan kepentingan bangsa di atas golongan, bangga produk dalam negeri, menjaga keutuhan NKRI.</li>
  <li><strong>Sila 4 (Kerakyatan):</strong> Musyawarah untuk mufakat, menghargai perbedaan pendapat, tidak memaksakan kehendak, menjalankan keputusan bersama secara bertanggung jawab.</li>
  <li><strong>Sila 5 (Keadilan Sosial):</strong> Bersikap adil, menjaga keseimbangan hak &amp; kewajiban, suka bekerja keras, tidak bergaya hidup mewah/boros, menghargai hasil karya orang lain.</li>
</ul>
HTML,
            ],
            [
                'cat'        => 'TWK',
                'topic'      => 'twk-pilar-negara',
                'slug'       => 'twk-uud-1945-amandemen-pasal-penting-lembaga-negara',
                'title'      => 'UUD 1945 Hasil Amandemen I–IV: Pasal Krusial & Kewenangan 8 Lembaga Negara',
                'summary'    => 'Rangkuman pasal-pasal paling sering keluar di SKD CPNS (Pasal 1, 18, 27–34) serta pembagian kewenangan MPR, DPR, DPD, Presiden, MA, MK, KY, dan BPK pasca-amandemen.',
                'minutes'    => 8,
                'difficulty' => 'menengah',
                'order'      => 2,
                'source'     => 'MPR RI — Naskah Resmi UUD NRI Tahun 1945',
                'url'        => 'https://www.mpr.go.id/',
                'takeaways'  => [
                    'Amandemen UUD 1945 dilakukan 4 kali (1999, 2000, 2001, 2002) dengan kesepakatan tidak mengubah Pembukaan UUD 1945 dan tetap mempertahankan bentuk NKRI.',
                    'Uji UU terhadap UUD 1945 → kewenangan Mahkamah Konstitusi (MK). Uji peraturan di bawah UU (PP/Perpres/Perda) terhadap UU → Mahkamah Agung (MA).',
                    'Mekanisme pemakzulan Presiden/Wapres: Usul DPR → diperiksa & diputus MK → diputus final oleh MPR (Pasal 7A–7B).',
                    'Pasal 27(2) = pekerjaan & penghidupan layak; Pasal 27(3) & 30 = bela negara & Sishankamrata; Pasal 31 = pendidikan (minimal 20% APBN/APBD).',
                ],
                'html'       => <<<'HTML'
<h4>1. Pasal-Pasal UUD 1945 yang Paling Sering Diujikan</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th style="width:22%">Pasal</th><th>Substansi Utama</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Pasal 1 (1–3)</strong></td><td>Negara Kesatuan berbentuk Republik; Kedaulatan di tangan rakyat dilaksanakan menurut UUD; Indonesia adalah Negara Hukum.</td></tr>
    <tr><td><strong>Pasal 17 (2)</strong></td><td>Hak prerogatif Presiden mengangkat dan memberhentikan menteri-menteri negara.</td></tr>
    <tr><td><strong>Pasal 18, 18A, 18B</strong></td><td>Pemerintahan Daerah &amp; Otonomi seluas-luasnya dalam kerangka NKRI (kecuali urusan absolut pemerintah pusat).</td></tr>
    <tr><td><strong>Pasal 27 (1–3)</strong></td><td>(1) Persamaan di dalam hukum &amp; pemerintahan; (2) Hak atas pekerjaan &amp; penghidupan layak; (3) Hak &amp; kewajiban bela negara.</td></tr>
    <tr><td><strong>Pasal 28A–28J</strong></td><td>Jaminan menyeluruh Hak Asasi Manusia (HAM) beserta kewajiban menghormati HAM orang lain (Pasal 28J).</td></tr>
    <tr><td><strong>Pasal 29 (1–2)</strong></td><td>Negara berdasar Ketuhanan YME; jaminan kemerdekaan tiap penduduk memeluk agama &amp; beribadah.</td></tr>
    <tr><td><strong>Pasal 30 (1–2)</strong></td><td>Pertahanan &amp; keamanan melalui Sishankamrata: TNI &amp; Polri sebagai kekuatan utama, rakyat sebagai kekuatan pendukung.</td></tr>
    <tr><td><strong>Pasal 31–34</strong></td><td>Pasal 31 Pendidikan (anggaran min. 20%); Pasal 33 Perekonomian nasional; Pasal 34 Fakir miskin &amp; jaminan sosial.</td></tr>
  </tbody>
</table>

<h4>2. Kewenangan 8 Lembaga Negara Pasca-Amandemen</h4>
<p>Indonesia menerapkan prinsip <em>checks and balances</em> (saling mengawasi dan mengimbangi) tanpa lembaga tertinggi tunggal:</p>
<ul>
  <li><strong>MPR (DPR + DPD):</strong> Mengubah &amp; menetapkan UUD, melantik Presiden/Wapres, memberhentikan Presiden/Wapres atas usul DPR setelah putusan MK.</li>
  <li><strong>Presiden &amp; Wapres:</strong> Pemegang kekuasaan pemerintahan (eksekutif), mengajukan RUU, menetapkan PP/Perpres, hak prerogatif (menteri, grasi/rehabilitasi dengan pertimbangan MA, amnesti/abolisi dengan pertimbangan DPR).</li>
  <li><strong>DPR:</strong> Fungsi legislasi (membentuk UU bersama Presiden), anggaran (APBN), dan pengawasan (hak interpelasi, hak angket, hak menyatakan pendapat).</li>
  <li><strong>DPD:</strong> Mengajukan, membahas, dan mengawasi UU terkait otonomi daerah, hubungan pusat-daerah, pemekaran wilayah, dan pengelolaan SDA.</li>
  <li><strong>Mahkamah Agung (MA):</strong> Mengadili tingkat kasasi serta menguji peraturan perundang-undangan <em>di bawah UU</em> terhadap UU.</li>
  <li><strong>Mahkamah Konstitusi (MK):</strong> Menguji UU terhadap UUD 1945, memutus sengketa kewenangan lembaga negara, pembubaran parpol, dan perselisihan hasil pemilu.</li>
  <li><strong>Komisi Yudisial (KY):</strong> Mengusulkan pengangkatan hakim agung dan menjaga kehormatan serta perilaku hakim.</li>
  <li><strong>BPK:</strong> Memeriksa pengelolaan dan tanggung jawab keuangan negara secara bebas dan mandiri.</li>
</ul>
HTML,
            ],
            [
                'cat'        => 'TWK',
                'topic'      => 'twk-bela-negara',
                'slug'       => 'twk-bela-negara-nasionalisme-politik-bebas-aktif',
                'title'      => 'Bela Negara & Nasionalisme: 5 Nilai Dasar, Ancaman Non-Militer & Politik Bebas Aktif',
                'summary'    => 'Panduan lengkap memahami 5 nilai dasar bela negara (UU No. 23/2019 & UU No. 3/2002), nasionalisme inklusif vs chauvinisme, serta landasan politik luar negeri bebas aktif.',
                'minutes'    => 6,
                'difficulty' => 'dasar',
                'order'      => 3,
                'source'     => 'Kemhan RI, LAN RI, UU No. 3/2002 & UU No. 23/2019',
                'url'        => 'https://peraturan.bpk.go.id/',
                'takeaways'  => [
                    '4 Wujud Bela Negara (UU 3/2002 Pasal 9): Pendidikan kewarganegaraan, pelatihan dasar kemiliteran, pengabdian prajurit TNI, dan pengabdian sesuai profesi.',
                    '5 Nilai Dasar Bela Negara (UU 23/2019): Cinta Tanah Air, Sadar Berbangsa & Bernegara, Setia pada Pancasila, Rela Berkorban, Kemampuan Awal Bela Negara.',
                    'Nasionalisme sehat = inklusif & menghargai keragaman (Bhinneka Tunggal Ika), BUKAN chauvinisme (mengagungkan bangsa/suku sendiri sambil merendahkan pihak lain).',
                    'Politik Luar Negeri Bebas Aktif: Bebas (tidak terikat blok kekuatan), Aktif (berperan menciptakan perdamaian dunia, mis. Pasukan Garuda PBB).',
                ],
                'html'       => <<<'HTML'
<h4>1. Lima Nilai Dasar Bela Negara (UU No. 23 Tahun 2019)</h4>
<ol>
  <li><strong>Cinta Tanah Air:</strong> Bangga menggunakan produk UMKM dalam negeri, melestarikan budaya Nusantara, menjaga lingkungan hidup dan kedaulatan wilayah.</li>
  <li><strong>Kesadaran Berbangsa dan Bernegara:</strong> Taat hukum, membayar pajak tepat waktu, menjaga kerukunan lintas SARA, berpartisipasi aktif dalam pemilu.</li>
  <li><strong>Setia pada Pancasila sebagai Ideologi Negara:</strong> Menjadikan Pancasila pemersatu bangsa dan tegas menolak paham radikalisme/ekstremisme.</li>
  <li><strong>Rela Berkorban untuk Bangsa dan Negara:</strong> Mendahulukan kepentingan publik di atas kepentingan pribadi/golongan, siap bertugas di wilayah 3T.</li>
  <li><strong>Kemampuan Awal Bela Negara:</strong> Menjaga kesehatan jasmani &amp; rohani, meningkatkan literasi digital/keamanan siber, serta kesiapsiagaan menghadapi bencana.</li>
</ol>

<h4>2. Bela Negara Non-Militer di Era Digital</h4>
<p>Ancaman kontemporer tidak hanya bersifat militer, melainkan juga <strong>ancaman non-militer</strong> seperti serangan siber, pencurian data negara, penyebaran hoaks pemecah belah, korupsi, dan narkotika. Bagi ASN, guru, dokter, maupun peneliti, wujud bela negara paling konkret adalah <strong>pengabdian sesuai profesi</strong> secara jujur, profesional, dan melindungi aset/data bangsa.</p>

<h4>3. Nasionalisme Pancasila vs Paham Menyimpang</h4>
<ul>
  <li><strong>Nasionalisme Inklusif (Tepat):</strong> Merangkul seluruh suku, agama, ras, dan golongan serta menyaring budaya global secara kritis tanpa kehilangan jati diri bangsa.</li>
  <li><strong>Etnosentrisme / Primordialisme Sempit (Salah):</strong> Menganggap suku/daerah sendiri paling unggul dan mendiskriminasi warga lain.</li>
  <li><strong>Chauvinisme (Salah):</strong> Cinta tanah air secara fanatik berlebihan hingga merendahkan bangsa lain.</li>
</ul>
HTML,
            ],
            [
                'cat'        => 'TWK',
                'topic'      => 'twk-integritas',
                'slug'       => 'twk-integritas-9-nilai-kpk-gratifikasi-netralitas',
                'title'      => 'Integritas ASN: 9 Nilai Antikorupsi KPK, Aturan Gratifikasi & Asas Netralitas',
                'summary'    => 'Membedah 9 nilai integritas KPK (Nilai Inti, Sikap, Etos Kerja), batas waktu pelaporan gratifikasi 30 hari kerja, serta aturan netralitas ASN di ruang publik dan media sosial.',
                'minutes'    => 5,
                'difficulty' => 'dasar',
                'order'      => 4,
                'source'     => 'ACLC KPK RI & UU No. 20 Tahun 2001 tentang Tipikor',
                'url'        => 'https://aclc.kpk.go.id/',
                'takeaways'  => [
                    '9 Nilai Integritas KPK (ingat akronim JU-DI-TA + BE-PE-AD + KE-MA-SE): Inti (Jujur, Disiplin, Tanggung Jawab), Sikap (Berani, Peduli, Adil), Etos Kerja (Kerja Keras, Mandiri, Sederhana).',
                    'Gratifikasi yang berhubungan dengan jabatan wajib ditolak atau dilaporkan ke UPG/KPK maksimal 30 hari kerja sejak diterima (Pasal 12C UU Tipikor).',
                    'Netralitas ASN: dilarang ikut kampanye, memposting, membagikan, atau memberi "like" pada konten dukungan pasangan calon politik meski di luar jam kerja.',
                ],
                'html'       => <<<'HTML'
<h4>1. Pengelompokan 9 Nilai Integritas KPK</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Kelompok</th><th>Nilai Integritas</th><th>Contoh Implementasi ASN</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Nilai Inti (3)</strong></td><td>Jujur, Disiplin, Tanggung Jawab</td><td>Tidak memanipulasi absensi/SPJ, hadir tepat waktu, menuntaskan tugas sesuai SOP.</td></tr>
    <tr><td><strong>Nilai Sikap (3)</strong></td><td>Adil, Berani, Peduli</td><td>Melayani tanpa pandang bulu, berani menolak suap/intervensi atasan, peka pada kesulitan warga.</td></tr>
    <tr><td><strong>Etos Kerja (3)</strong></td><td>Kerja Keras, Mandiri, Sederhana</td><td>Bekerja tuntas tanpa jalan pintas, tidak bergantung pada kolusi, hidup tidak bergaya mewah.</td></tr>
  </tbody>
</table>

<h4>2. Membedakan Suap, Pemerasan, dan Gratifikasi</h4>
<ul>
  <li><strong>Suap:</strong> Pemberian dengan kesepakatan transaksional (<em>meeting of minds</em>) agar pejabat berbuat/tidak berbuat sesuatu yang bertentangan dengan kewajibannya.</li>
  <li><strong>Pemerasan:</strong> Pejabat menyalahgunakan kekuasaan memaksa warga/mitra menyerahkan sesuatu (pungli).</li>
  <li><strong>Gratifikasi:</strong> Pemberian dalam arti luas (uang, parsel, tiket, diskon, fasilitas) yang berhubungan dengan jabatan. Jika tidak bisa ditolak saat diterima, wajib dilaporkan ke KPK / Unit Pengendalian Gratifikasi (UPG) paling lambat <strong>30 hari kerja</strong>.</li>
</ul>

<h4>3. Prinsip Netralitas ASN</h4>
<p>Pegawai ASN wajib bebas dari pengaruh dan intervensi seluruh golongan dan partai politik. Di media sosial pribadi sekalipun, ASN dilarang membuat unggahan, berkomentar dukungan, membagikan, atau menyukai konten kampanye calon tertentu.</p>
HTML,
            ],
            [
                'cat'        => 'TWK',
                'topic'      => 'twk-bahasa-negara',
                'slug'       => 'twk-bahasa-indonesia-eyd-v-kalimat-efektif',
                'title'      => 'Bahasa Negara (EYD Edisi V): Huruf Kapital, Tanda Baca, Kata Baku & Kalimat Efektif',
                'summary'    => 'Rangkuman kaidah EYD Edisi V yang paling sering menjebak di soal TWK: pelesapan subjek, pleonasme, kata baku KBBI, penulisan partikel -pun, kata depan di/ke/dari, dan tanda baca.',
                'minutes'    => 6,
                'difficulty' => 'menengah',
                'order'      => 5,
                'source'     => 'Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek (EYD V)',
                'url'        => 'https://ejaan.kemdikbud.go.id/',
                'takeaways'  => [
                    'Hindari kata depan (Bagi, Untuk, Kepada, Berdasarkan, Dalam) di awal kalimat yang menghilangkan Subjek!',
                    'Hindari pleonasme (pemborosan makna): "seluruh para peserta", "sangat besar sekali", "agar supaya", "hanya ... saja".',
                    'Kata baku langganan soal: analisis, apotek, praktik, risiko, sistem, kuitansi, hakikat, nasihat, kualitas, jadwal, izin.',
                    'Huruf kapital nama jabatan dipakai HANYA jika diikuti nama orang/daerah/instansi (Gubernur Jawa Tengah vs gubernur baru itu).',
                ],
                'html'       => <<<'HTML'
<h4>1. Syarat Kalimat Efektif (Langganan Soal TWK)</h4>
<ul>
  <li><strong>Kesepadanan Struktur (Wajib Punya S + P):</strong> Salah: <em>"Berdasarkan hasil survei menunjukkan bahwa..."</em> (tidak ada Subjek). Benar: <em>"Hasil survei menunjukkan bahwa..."</em></li>
  <li><strong>Kehematan Kata (Anti Pleonasme):</strong> Salah: <em>"Bagi para seluruh peserta diharap agar segera masuk."</em> Benar: <em>"Seluruh peserta diharapkan segera masuk."</em></li>
  <li><strong>Kesejajaran Bentuk (Paralelisme):</strong> Jika predikat pertama berimbuhan <em>me-</em>, unsur sejajar berikutnya juga memakai <em>me-</em> (mis. <em>merencanakan, melaksanakan, dan mengevaluasi</em>).</li>
</ul>

<h4>2. Daftar Kata Baku vs Tidak Baku (KBBI)</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Baku (Benar)</th><th>Tidak Baku (Salah)</th><th>Baku (Benar)</th><th>Tidak Baku (Salah)</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>analisis</strong></td><td>analisa</td><td><strong>kuitansi</strong></td><td>kwitansi</td></tr>
    <tr><td><strong>apotek</strong></td><td>apotik</td><td><strong>risiko</strong></td><td>resiko</td></tr>
    <tr><td><strong>praktik</strong></td><td>praktek</td><td><strong>sistem</strong></td><td>sistim</td></tr>
    <tr><td><strong>hakikat</strong></td><td>hakekat</td><td><strong>nasihat</strong></td><td>nasehat</td></tr>
    <tr><td><strong>izin</strong></td><td>ijin</td><td><strong>jadwal</strong></td><td>jadual</td></tr>
  </tbody>
</table>

<h4>3. Poin Penting EYD Edisi V</h4>
<ul>
  <li><strong>Tanda Hubung (-):</strong> Merangkai angka dengan akhiran (<em>tahun 1990-an, abad ke-21</em>) dan imbuhan dengan singkatan kapital (<em>ber-KTP, di-PHK</em>).</li>
  <li><strong>Partikel <em>-pun</em>:</strong> Ditulis terpisah (<em>apa pun, siapa pun</em>), KECUALI 12 kata penghubung yang ditulis serangkai: <em>adapun, andaipun, ataupun, bagaimanapun, biarpun, kalaupun, kendatipun, maupun, meskipun, sekalipun (bermakna walau), sungguhpun, walaupun</em>.</li>
  <li><strong>Kata Depan (di, ke, dari):</strong> Dipisah jika menunjukkan tempat/arah (<em>di kantor, ke aula</em>), disambung jika berupa imbuhan kata kerja pasif (<em>dikerjakan, dilaporkan</em>).</li>
</ul>
HTML,
            ],

            // ==================== TIU (4 MODUL) ====================
            [
                'cat'        => 'TIU',
                'topic'      => 'tiu-verbal-silogisme',
                'slug'       => 'tiu-verbal-silogisme-analogi-analitis',
                'title'      => 'TIU Verbal: Kaidah Silogisme, Modus Ponens/Tollens, Analogi & Penalaran Analitis',
                'summary'    => 'Menguasai aturan penarikan kesimpulan logis tanpa terjebak pengecoh kuantor (Semua/Sebagian), ekuivalensi kontraposisi, teknik jembatan kalimat analogi, dan pemetaan soal analitis.',
                'minutes'    => 7,
                'difficulty' => 'menengah',
                'order'      => 1,
                'source'     => 'Kisi-Kisi TIU Verbal BKN & Referensi Logika Matematika',
                'url'        => 'https://cat.bkn.go.id/',
                'takeaways'  => [
                    'Modus Ponens: (P → Q) dan P ⟹ Q. Modus Tollens: (P → Q) dan ~Q ⟹ ~P. Silogisme: (P → Q) dan (Q → R) ⟹ (P → R).',
                    'Ekuivalensi Kontraposisi: (P → Q) ≡ (~Q → ~P). Ingkaran (P ∧ Q) adalah (~P ∨ ~Q) — Hukum De Morgan!',
                    'Kuantor: Semua + Semua → Semua; Semua + Sebagian → Sebagian; Sebagian + Sebagian → Tidak dapat disimpulkan pasti.',
                    'Untuk Penalaran Analitis (urutan/jadwal), gambar garis posisi 1..N dan masukkan syarat yang paling pasti/tetap lebih dahulu.',
                ],
                'html'       => <<<'HTML'
<h4>1. Tiga Kaidah Utama Penarikan Kesimpulan</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Kaidah</th><th>Premis 1</th><th>Premis 2</th><th>Kesimpulan Sah</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Modus Ponens</strong></td><td>Jika P maka Q</td><td>P terjadi</td><td><strong>Q terjadi</strong></td></tr>
    <tr><td><strong>Modus Tollens</strong></td><td>Jika P maka Q</td><td>Q TIDAK terjadi (~Q)</td><td><strong>P TIDAK terjadi (~P)</strong></td></tr>
    <tr><td><strong>Silogisme</strong></td><td>Jika P maka Q</td><td>Jika Q maka R</td><td><strong>Jika P maka R</strong></td></tr>
  </tbody>
</table>

<h4>2. Trik Cepat Kuantor &amp; Hukum De Morgan</h4>
<ul>
  <li><strong>Semua A adalah B</strong> + <strong>Sebagian C adalah A</strong> ⟹ <strong>Sebagian C adalah B</strong>.</li>
  <li><strong>Hati-hati jebakan:</strong> Jika Premis 1 "Semua A adalah B" dan Premis 2 "Sebagian B adalah C", kita <em>tidak bisa menyimpulkan</em> "Sebagian A adalah C" (irisan belum tentu bertemu).</li>
  <li><strong>Hukum De Morgan:</strong> Jika "Disiplin → (Tepat Waktu DAN Atribut Lengkap)", lalu seseorang <em>tidak mengenakan atribut lengkap</em>, maka menurut kontraposisi ia <strong>bukan pegawai disiplin</strong>.</li>
</ul>

<h4>3. Strategi Analogi &amp; Penalaran Analitis</h4>
<ul>
  <li><strong>Analogi Kata:</strong> Buat 1 kalimat singkat penghubung yang spesifik (mis. "KOMPAS adalah alat untuk menunjukkan ARAH" → "TERMOMETER adalah alat untuk mengukur SUHU"). Pastikan arah hubungannya sama (kiri → kanan).</li>
  <li><strong>Penalaran Analitis:</strong> Gunakan sketsa slot nomor (1, 2, 3, 4, 5) di kertas buram. Kunci posisi yang mutlak dulu (mis. "S paling belakang" atau "TIU hari Selasa"), baru tempelkan pasangan berdekatan (mis. "P tepat di depan Q").</li>
</ul>
HTML,
            ],
            [
                'cat'        => 'TIU',
                'topic'      => 'tiu-numerik-berhitung',
                'slug'       => 'tiu-numerik-pecahan-istimewa-aljabar-deret',
                'title'      => 'TIU Numerik Cepat: Tabel Pecahan Istimewa, Trik Aljabar & Pola Deret Bilangan',
                'summary'    => 'Hafalan wajib pecahan istimewa (1/8 sampai 7/8, 1/3, 1/6), trik selisih kuadrat a² − b², serta panduan membaca pola deret 1 larik, 2 larik, bertingkat, dan deret pecahan.',
                'minutes'    => 7,
                'difficulty' => 'dasar',
                'order'      => 2,
                'source'     => 'Kisi-Kisi TIU Numerik BKN & Modul Hitung Cepat CPNS',
                'url'        => 'https://cat.bkn.go.id/',
                'takeaways'  => [
                    'Hafalkan kelipatan 1/8: 12,5% = 1/8; 37,5% = 3/8; 62,5% = 5/8; 87,5% = 7/8.',
                    'Hafalkan kelipatan 1/3 & 1/6: 33,33% = 1/3; 66,67% = 2/3; 16,67% = 1/6; 83,33% = 5/6.',
                    'Rumus emas hitung cepat: a² − b² = (a − b)(a + b). Contoh: 123² − 122² = (1)(245) = 245.',
                    'Untuk Deret Pecahan, cek pola pembilang dan penyebut secara terpisah dulu sebelum menyamakan penyebut!',
                ],
                'html'       => <<<'HTML'
<h4>1. Tabel Pecahan Istimewa (Wajib Hafal untuk Hemat Waktu)</h4>
<table class="table table-bordered table-sm text-center">
  <thead class="table-light">
    <tr><th>Pecahan</th><th>Desimal</th><th>Persen</th><th>Pecahan</th><th>Desimal</th><th>Persen</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>1/2</strong></td><td>0,5</td><td>50%</td><td><strong>1/8</strong></td><td>0,125</td><td>12,5%</td></tr>
    <tr><td><strong>1/3</strong></td><td>0,333...</td><td>33,33%</td><td><strong>3/8</strong></td><td>0,375</td><td>37,5%</td></tr>
    <tr><td><strong>2/3</strong></td><td>0,667...</td><td>66,67%</td><td><strong>5/8</strong></td><td>0,625</td><td>62,5%</td></tr>
    <tr><td><strong>1/4</strong></td><td>0,25</td><td>25%</td><td><strong>7/8</strong></td><td>0,875</td><td>87,5%</td></tr>
    <tr><td><strong>3/4</strong></td><td>0,75</td><td>75%</td><td><strong>1/6</strong></td><td>0,167...</td><td>16,67%</td></tr>
    <tr><td><strong>1/5</strong></td><td>0,2</td><td>20%</td><td><strong>5/6</strong></td><td>0,833...</td><td>83,33%</td></tr>
  </tbody>
</table>

<h4>2. Identitas Aljabar Super Cepat</h4>
<ul>
  <li><strong>Selisih Dua Kuadrat:</strong> <code>a² − b² = (a − b)(a + b)</code></li>
  <li><strong>Kuadrat Jumlah/Selisih:</strong> <code>(a ± b)² = a² ± 2ab + b²</code></li>
  <li><strong>Trik Perkalian Persen:</strong> <code>a% × b = b% × a</code> (mis. <code>37,5% × 240 = 3/8 × 240 = 90</code>).</li>
</ul>

<h4>3. Lima Jenis Pola Deret Angka yang Paling Sering Muncul</h4>
<ol>
  <li><strong>Bertingkat:</strong> Selisih antar suku membentuk pola baru (mis. +2, +3, +4, +5 atau +2, +4, +8, +16).</li>
  <li><strong>Operasi Berselang:</strong> Kombinasi 2 operasi bergantian (mis. ×2, −1, ×2, −1).</li>
  <li><strong>Lompat 1 / Lompat 2 (Multi-larik):</strong> Cek suku ganjil (1, 3, 5) terpisah dari suku genap (2, 4, 6).</li>
  <li><strong>Fibonacci:</strong> Suku berikutnya adalah penjumlahan 2 suku sebelumnya (1, 1, 2, 3, 5, 8, 13...).</li>
  <li><strong>Deret Pecahan:</strong> Analisislah barisan pembilang (atas) dan penyebut (bawah) secara terpisah.</li>
</ol>
HTML,
            ],
            [
                'cat'        => 'TIU',
                'topic'      => 'tiu-numerik-cerita',
                'slug'       => 'tiu-soal-cerita-perbandingan-kecepatan-statistika-peluang',
                'title'      => 'TIU Soal Cerita: Perbandingan, Proyek Terhenti, Kecepatan, Statistika & Peluang',
                'summary'    => 'Kumpulan rumus siap pakai untuk soal cerita favorit FR SKD CPNS: perbandingan senilai/berbalik nilai, tambahan pekerja proyek terhenti, waktu berpapasan/menyusul, rata-rata gabungan, dan kombinasi peluang.',
                'minutes'    => 8,
                'difficulty' => 'menengah',
                'order'      => 3,
                'source'     => 'Field Report TIU SKD CPNS 2024–2026',
                'url'        => 'https://cat.bkn.go.id/',
                'takeaways'  => [
                    'Perbandingan Berbalik Nilai (pekerja vs hari): P1 × W1 = P2 × W2.',
                    'Proyek Terhenti: Tambahan Pekerja = (Hari Berhenti × Pekerja Awal) ÷ Sisa Hari Efektif.',
                    'Waktu Berpapasan (berangkat sama) = Jarak ÷ (V1 + V2). Waktu Menyusul = Selisih Jarak ÷ (V2 − V1).',
                    'Rata-rata gabungan: Total Nilai Baru − Total Nilai Lama = Nilai Anggota Tambahan.',
                    'Peluang kombinasi pengambilan acak tanpa urutan: P(A) = C(target, r) ÷ C(total, r).',
                ],
                'html'       => <<<'HTML'
<h4>1. Perbandingan Senilai vs Berbalik Nilai</h4>
<ul>
  <li><strong>Senilai</strong> (makin banyak barang → makin mahal harga): <code>a₁ / b₁ = a₂ / b₂</code></li>
  <li><strong>Berbalik Nilai</strong> (makin banyak pekerja → makin singkat waktu): <code>P₁ × W₁ = P₂ × W₂</code></li>
  <li><strong>Rumus Kilat Proyek Terhenti:</strong> Misal proyek 30 hari (16 pekerja), jalan 10 hari (sisa normal 20 hari), lalu berhenti 4 hari (sisa efektif 16 hari). Maka <code>Tambahan = (4 × 16) ÷ 16 = 4 pekerja</code>!</li>
</ul>

<h4>2. Rumus Kecepatan, Jarak, dan Waktu (J = K × W)</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Kasus</th><th>Rumus Cepat</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Berpapasan (jam berangkat sama)</strong></td><td><code>t = Jarak Total ÷ (V₁ + V₂)</code></td></tr>
    <tr><td><strong>Menyusul (orang 1 berangkat duluan)</strong></td><td><code>Selisih Jarak = V₁ × Δt</code> → <code>t = Selisih Jarak ÷ (V₂ − V₁)</code></td></tr>
    <tr><td><strong>Kecepatan Rata-rata Bolak-balik</strong></td><td><code>V_rata = (2 × V₁ × V₂) ÷ (V₁ + V₂)</code></td></tr>
  </tbody>
</table>

<h4>3. Statistika (Rata-Rata Gabungan) &amp; Peluang</h4>
<ul>
  <li><strong>Rata-Rata Gabungan:</strong> <code>X̄_gab = (n₁·X̄₁ + n₂·X̄₂) ÷ (n₁ + n₂)</code>. Untuk mencari 1 nilai susulan: cukup hitung <code>(n_baru × X̄_baru) − (n_lama × X̄_lama)</code>.</li>
  <li><strong>Kombinasi Peluang:</strong> Pengambilan acak 2 bola sekaligus menggunakan kombinasi <code>C(n, r) = n! ÷ [r!(n − r)!]</code>. Peluang = <code>n(A) ÷ n(S)</code>.</li>
</ul>
HTML,
            ],
            [
                'cat'        => 'TIU',
                'topic'      => 'tiu-figural',
                'slug'       => 'tiu-figural-strategi-rotasi-serial-ketidaksamaan',
                'title'      => 'TIU Figural: Strategi Cepat Membaca Rotasi, Pencerminan, Serial & Ketidaksamaan',
                'summary'    => 'Cara menghemat waktu pada 3 jenis soal Figural BKN (Analogi, Ketidaksamaan, dan Serial) dengan teknik eliminasi satu elemen agar tak terjebak menatap gambar terlalu lama.',
                'minutes'    => 5,
                'difficulty' => 'dasar',
                'order'      => 4,
                'source'     => 'Kisi-Kisi TIU Figural KepmenPANRB 321/2024',
                'url'        => 'https://cat.bkn.go.id/',
                'takeaways'  => [
                    'Jangan melihat gambar secara keseluruhan sekaligus — fokus pada 1 elemen kunci (panah, titik hitam, atau sudut arsiran) untuk mengeliminasi 2–3 opsi salah dalam 5 detik!',
                    'Cek arah rotasi: 45°, 90°, atau 180° searah jarum jam (CW) atau berlawanan jarum jam (CCW).',
                    'Cek perubahan kuantitas: jumlah sisi bangun (+1), jumlah titik (×2), atau perubahan warna hitam ↔ putih berselang-seling.',
                    'Pada Ketidaksamaan, uji sifat paling fundamental: simetri, jumlah sudut/sisi, arah rotasi gambar (bukan pencerminan!), atau ganjil-genap elemen.',
                ],
                'html'       => <<<'HTML'
<h4>1. Tiga Sub-Materi Resmi TIU Figural</h4>
<ol>
  <li><strong>Analogi Gambar:</strong> Mencari hubungan perubahan dari Gambar 1 ke Gambar 2, lalu terapkan transformasi identik pada Gambar 3 untuk menemukan Gambar 4 (misal: dicerminkan horizontal, dibalik warna, atau ukuran kecil-besar ditukar).</li>
  <li><strong>Ketidaksamaan Gambar:</strong> Dari 5 pilihan A–E, ada 4 gambar yang identik jika diputar (rotasi) atau berbagi sifat sama, sedangkan 1 gambar berbeda (misalnya hasil pencerminan, jumlah sisi beda, atau bangun lengkung vs bersudut).</li>
  <li><strong>Serial Gambar:</strong> Urutan 3–4 kotak yang berubah secara konsisten mengikuti pola langkah (rotasi 90° per kotak, pergeseran titik searah jarum jam, atau penambahan sisi 3 → 4 → 5 → 6).</li>
</ol>

<h4>2. Checklist 4 Langkah Anti-Bingung Saat CAT</h4>
<ul>
  <li><strong>Langkah 1 (Arah Rotasi):</strong> Pilih satu ujung runcing/panah, ikuti perputarannya (0° → 90° → 180° → 270°).</li>
  <li><strong>Langkah 2 (Jumlah Elemen):</strong> Hitung jumlah titik, garis, atau sisi pada tiap kotak.</li>
  <li><strong>Langkah 3 (Warna/Arsiran):</strong> Amati apakah warna berganti hitam → putih → hitam secara periodik.</li>
  <li><strong>Langkah 4 (Eliminasi Opsi):</strong> Segera coret opsi yang jelas melanggar aturan Langkah 1 sehingga Anda hanya membandingkan 2 opsi tersisa.</li>
</ul>
HTML,
            ],

            // ==================== TKP (2 MODUL) ====================
            [
                'cat'        => 'TKP',
                'topic'      => 'tkp-pelayanan-publik',
                'slug'       => 'tkp-strategi-poin-5-6-aspek-berakhlak',
                'title'      => 'Strategi Poin 5 TKP: Bedah 6 Aspek Resmi & Kata Kunci Jawaban Terbaik',
                'summary'    => 'Panduan praktis menembus Passing Grade TKP (166+) dengan mengenali pola opsi bernilai 5 pada Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, dan Anti Radikalisme.',
                'minutes'    => 7,
                'difficulty' => 'dasar',
                'order'      => 1,
                'source'     => 'KepmenPANRB No. 321/2024 & SE MenPANRB No. 20/2021 (BerAKHLAK)',
                'url'        => 'https://www.menpan.go.id/',
                'takeaways'  => [
                    'TKP memiliki 45 soal dengan skor 1–5 (Passing Grade Umum = 166, rata-rata minimal ~3,7 per soal). Jangan pernah mengosongkan soal TKP!',
                    'Opsi Poin 5 selalu: PROAKTIF (inisiatif sendiri), SOLUTIF (menuntaskan masalah), SESUAI SOP (tidak melanggar aturan), dan BEREMPATI/SANTUN.',
                    'Hindari opsi pasif ("menunggu diminta", "diam saja"), opsi menyalahkan orang lain, atau opsi mengambil alih semua pekerjaan orang lain tanpa memberdayakan tim.',
                ],
                'html'       => <<<'HTML'
<h4>Peta Kata Kunci Poin 5 untuk 6 Aspek Resmi TKP</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th style="width:24%">Aspek TKP</th><th>Kata Kunci Poin 5 (Terbaik)</th><th>Jebakan Poin Rendah (Hindari)</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>1. Pelayanan Publik</strong></td><td>Ramah, sabar, cepat, solutif, tuntas, sesuai SOP, prioritas kelompok rentan (lansia/disabilitas), tidak diskriminatif.</td><td>Defensif/membentak warga, melanggar SOP demi cepat, membiarkan keluhan tanpa tindak lanjut.</td></tr>
    <tr><td><strong>2. Jejaring Kerja</strong></td><td>Kolaboratif, komunikasi personal hangat, berbagi informasi/ilmu (<em>knowledge sharing</em>), solusi <em>win-win</em> lintas unit.</td><td>Ego sektoral, menyindir di rapat umum, membiarkan mitra kesulitan, memutus kerja sama.</td></tr>
    <tr><td><strong>3. Sosial Budaya</strong></td><td>Adaptif, menghargai adat/kearifan lokal, toleran, menjadi penengah konflik, tetap menjaga profesionalisme.</td><td>Eksklusif hanya bergaul dengan sesuku, meremehkan budaya daerah, memaksakan kebiasaan lama.</td></tr>
    <tr><td><strong>4. TIK &amp; Digitalisasi</strong></td><td>Antusias belajar teknologi/AI baru, proaktif mengajari rekan senior, peduli keamanan data/anti-phishing.</td><td>Menolak digitalisasi, kembali ke cara manual, pasif menunggu diminta baru membantu.</td></tr>
    <tr><td><strong>5. Profesionalisme</strong></td><td>Tanggung jawab penuh, menuntaskan target berkualitas, jujur mengakui &amp; merevisi kesalahan, disiplin waktu.</td><td>Menolak tugas tanpa solusi, melempar tanggung jawab, bekerja asal-asalan, menyembunyikan kesalahan.</td></tr>
    <tr><td><strong>6. Anti Radikalisme</strong></td><td>Tegas menolak paham anti-Pancasila, mengingatkan santun, berani melapor ke pihak berwenang jika berlanjut, menjaga moderasi.</td><td>Membiarkan atas nama kebebasan berpendapat, diam saja, apalagi ikut menyebarkan konten provokatif.</td></tr>
  </tbody>
</table>
HTML,
            ],
            [
                'cat'        => 'TKP',
                'topic'      => 'tkp-anti-radikalisme',
                'slug'       => 'tkp-anti-radikalisme-moderasi-keamanan-digital',
                'title'      => 'Anti Radikalisme, Moderasi Beragama & Literasi Keamanan Digital/AI bagi ASN',
                'summary'    => 'Pendalaman khusus dua sub-materi TKP yang paling sering menentukan skor tinggi di FR 2025/2026: ketahanan ideologi Pancasila di media sosial serta literasi keamanan siber & AI.',
                'minutes'    => 6,
                'difficulty' => 'menengah',
                'order'      => 2,
                'source'     => 'BNPT, Kemenag (Moderasi Beragama) & BSSN',
                'url'        => 'https://bssn.go.id/',
                'takeaways'  => [
                    '4 Indikator Moderasi Beragama: Komitmen Kebangsaan, Toleransi, Anti-Kekerasan, dan Penerimaan terhadap Tradisi Lokal.',
                    'Jika menemukan ujaran kebencian/radikalisme di grup kantor: ingatkan tegas & santun + laporkan melalui jalur resmi jika berulang (jangan hanya keluar grup diam-diam!).',
                    'Keamanan Siber ASN: jangan klik tautan phishing, verifikasi ke unit TI resmi, lindungi data kependudukan/negara, dan gunakan AI secara etis & akurat.',
                ],
                'html'       => <<<'HTML'
<h4>1. Deteksi Dini &amp; Sikap Tegas Anti Radikalisme</h4>
<p>Soal Anti Radikalisme menilai apakah calon ASN memiliki ketahanan diri terhadap paham ekstrem, intoleran, dan anti-NKRI. Urutan kualitas sikap dari skor tertinggi ke terendah:</p>
<ol>
  <li><strong>Skor 5:</strong> Menolak tegas berlandaskan Pancasila/UUD 1945, mengedukasi/mengingatkan secara santun, dan melapor ke pejabat/saluran resmi bila ada indikasi pelanggaran hukum.</li>
  <li><strong>Skor 4:</strong> Mengingatkan secara umum atau mengajak verifikasi fakta tanpa menindaklanjuti pelaporan.</li>
  <li><strong>Skor 3:</strong> Menghindar/keluar grup diam-diam (pasif).</li>
  <li><strong>Skor 2:</strong> Membiarkan karena merasa bukan urusan pribadi atau membalas dengan makian emosional.</li>
  <li><strong>Skor 1:</strong> Mendukung, membenarkan, atau ikut menyebarkan konten intoleran/radikal.</li>
</ol>

<h4>2. Literasi Digital, Keamanan Informasi &amp; Adopsi AI</h4>
<ul>
  <li><strong>Anti-Phishing &amp; Perlindungan Data:</strong> Jangan pernah memasukkan NIP/password pada tautan tidak resmi. Segera konfirmasi ke unit TI dan peringatkan rekan kerja.</li>
  <li><strong>Adopsi AI dalam Birokrasi:</strong> Manfaatkan AI untuk efisiensi analisis &amp; layanan publik dengan tetap melakukan verifikasi manusia (<em>human-in-the-loop</em>) dan tidak mengunggah data rahasia negara ke layanan publik tak terotorisasi.</li>
</ul>
HTML,
            ],

            // ==================== PPPK (1 MODUL KOMPREHENSIF) ====================
            [
                'cat'        => 'PPPK_MANAJERIAL',
                'topic'      => 'pppk-manajerial',
                'slug'       => 'pppk-manajerial-sosiokultural-wawancara-cat',
                'title'      => 'Panduan Lengkap PPPK: 8 Kompetensi Manajerial, Sosial Kultural & Wawancara CAT',
                'summary'    => 'Memahami struktur seleksi PPPK sesuai KepmenPANRB No. 347/2024: 8 indikator Manajerial, peran Perekat Bangsa Sosial Kultural, serta strategi meraih poin 4 pada Wawancara berbasis komputer.',
                'minutes'    => 7,
                'difficulty' => 'menengah',
                'order'      => 1,
                'source'     => 'KepmenPANRB No. 347 Tahun 2024 & BKN',
                'url'        => 'https://jdih.menpan.go.id/',
                'takeaways'  => [
                    'Kompetensi Manajerial (25 soal) + Sosial Kultural (20 soal) dinilai dalam satu ambang batas gabungan (bobot bertingkat).',
                    '8 Indikator Manajerial: Integritas, Kerja Sama, Komunikasi, Orientasi Hasil, Pelayanan Publik, Pengembangan Diri & Orang Lain, Mengelola Perubahan, Pengambilan Keputusan.',
                    'Kompetensi Sosial Kultural berfokus pada 1 inti utama: Perekat Bangsa (kepekaan keberagaman, empati, mediasi konflik sosial).',
                    'Wawancara CAT (10 soal, 4 opsi, skor 1–4, PG = 24): fokus pada kejujuran, komitmen pengabdian, keadilan, etika birokrasi, dan kepatuhan.',
                ],
                'html'       => <<<'HTML'
<h4>1. Delapan Indikator Kompetensi Manajerial PPPK</h4>
<ol>
  <li><strong>Integritas:</strong> Jujur, konsisten antara ucapan &amp; tindakan, patuh kode etik, berani melaporkan pelanggaran.</li>
  <li><strong>Kerja Sama:</strong> Membangun sinergi tim dan lintas instansi demi tujuan bersama.</li>
  <li><strong>Komunikasi:</strong> Menyampaikan informasi jelas sesuai audiens, mendengarkan aktif, dialog dua arah.</li>
  <li><strong>Orientasi pada Hasil:</strong> Menetapkan standar mutu tinggi, mengevaluasi progres, tidak menyerah saat kendala muncul.</li>
  <li><strong>Pelayanan Publik:</strong> Melayani objektif, ramah, transparan, dan cepat menindaklanjuti keluhan.</li>
  <li><strong>Pengembangan Diri &amp; Orang Lain:</strong> Terus belajar mandiri sekaligus aktif membimbing (<em>coaching/mentoring</em>) rekan atau bawahan.</li>
  <li><strong>Mengelola Perubahan:</strong> Proaktif menyosialisasikan dan mendampingi tim beradaptasi terhadap kebijakan/teknologi baru.</li>
  <li><strong>Pengambilan Keputusan:</strong> Mengambil keputusan cepat berbasis data dan mitigasi risiko yang terukur.</li>
</ol>

<h4>2. Strategi Menjawab Sosial Kultural &amp; Wawancara CAT</h4>
<ul>
  <li><strong>Sosial Kultural:</strong> Posisikan diri sebagai <em>perekat bangsa</em> yang menghormati keragaman suku/bahasa/agama, bersikap netral saat konflik, dan mengedepankan kesetaraan layanan.</li>
  <li><strong>Wawancara CAT (Skor 1–4):</strong> Pilih jawaban yang menunjukkan motivasi tulus mengabdi pada masyarakat, kesiapan ditempatkan di seluruh wilayah NKRI, serta keberanian menegakkan aturan dengan cara yang santun dan prosedural.</li>
</ul>
HTML,
            ],

            // ==================== SKB UMUM & REGULASI TERBARU (2 MODUL) ====================
            [
                'cat'        => 'SKB_UMUM',
                'topic'      => 'skb-uu-asn-berakhlak',
                'slug'       => 'skb-uu-20-2023-asn-sistem-merit-berakhlak',
                'title'      => 'UU Nomor 20 Tahun 2023 tentang ASN, Sistem Merit & Core Values BerAKHLAK',
                'summary'    => 'Ringkasan komprehensif UU ASN terbaru pengganti UU No. 5/2014: penyetaraan hak PNS & PPPK, 3 fungsi ASN, Sistem Merit, digitalisasi manajemen ASN, dan panduan perilaku 7 nilai BerAKHLAK.',
                'minutes'    => 7,
                'difficulty' => 'dasar',
                'order'      => 1,
                'source'     => 'UU No. 20 Tahun 2023 tentang ASN & SE MenPANRB No. 20/2021',
                'url'        => 'https://peraturan.bpk.go.id/',
                'takeaways'  => [
                    'UU No. 20 Tahun 2023 menggantikan UU No. 5 Tahun 2014 tentang ASN.',
                    'Pasal 1 & 5: Pegawai ASN terdiri atas PNS dan PPPK dengan kesetaraan hak penghargaan, pengakuan, jaminan sosial (termasuk pensiun & hari tua), dan pengembangan kompetensi.',
                    'Pasal 10: 3 Fungsi ASN = (1) Pelaksana kebijakan publik, (2) Pelayan publik, (3) Perekat dan pemersatu bangsa.',
                    'Core Values ASN BerAKHLAK (Employer Branding: "Bangga Melayani Bangsa") resmi dikukuhkan dalam UU No. 20 Tahun 2023.',
                ],
                'html'       => <<<'HTML'
<h4>1. Poin-Poin Perubahan Penting UU No. 20 Tahun 2023 tentang ASN</h4>
<ul>
  <li><strong>Penyetaraan Hak &amp; Pengakuan PNS dan PPPK:</strong> Baik PNS maupun PPPK berhak memperoleh komponen penghargaan dan pengakuan berupa penghasilan, motivasi, tunjangan/fasilitas, jaminan sosial (kesehatan, kecelakaan kerja, kematian, pensiun, dan hari tua), lingkungan kerja, pengembangan diri, serta bantuan hukum.</li>
  <li><strong>3 Fungsi Utama Pegawai ASN (Pasal 10):</strong> Pelaksana kebijakan publik, Pelayan publik, dan Perekat serta pemersatu bangsa.</li>
  <li><strong>Sistem Merit:</strong> Kebijakan dan manajemen ASN berdasarkan kualifikasi, kompetensi, potensi, dan kinerja secara adil dan wajar tanpa diskriminasi SARA, gender, maupun politik.</li>
  <li><strong>Digitalisasi Manajemen ASN &amp; Mobilitas Talenta:</strong> Pengelolaan karier, pembelajaran berkelanjutan, serta pengisian jabatan tertentu secara fleksibel dan berbasis kompetensi.</li>
</ul>

<h4>2. Tujuh Core Values ASN "BerAKHLAK"</h4>
<table class="table table-bordered table-sm">
  <thead class="table-light">
    <tr><th>Nilai</th><th>Panduan Perilaku Kunci</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Berorientasi Pelayanan</strong></td><td>Memahami &amp; memenuhi kebutuhan masyarakat; ramah, cekatan, solutif, dapat diandalkan; perbaikan tiada henti.</td></tr>
    <tr><td><strong>Akuntabel</strong></td><td>Jujur, bertanggung jawab, cermat, disiplin, berintegritas tinggi; gunakan BMN efektif/efisien; tidak menyalahgunakan wewenang.</td></tr>
    <tr><td><strong>Kompeten</strong></td><td>Meningkatkan kompetensi diri; membantu orang lain belajar; melaksanakan tugas dengan kualitas terbaik.</td></tr>
    <tr><td><strong>Harmonis</strong></td><td>Menghargai setiap orang apa pun latar belakangnya; suka menolong; membangun lingkungan kerja kondusif.</td></tr>
    <tr><td><strong>Loyal</strong></td><td>Memegang teguh Pancasila, UUD 1945, NKRI &amp; pemerintahan sah; menjaga nama baik ASN/pimpinan/negara; menjaga rahasia jabatan.</td></tr>
    <tr><td><strong>Adaptif</strong></td><td>Cepat menyesuaikan diri menghadapi perubahan; terus berinovasi &amp; kreatif; bertindak proaktif.</td></tr>
    <tr><td><strong>Kolaboratif</strong></td><td>Memberi kesempatan berbagai pihak berkontribusi; terbuka bekerja sama; menggerakkan pemanfaatan sumber daya bersama.</td></tr>
  </tbody>
</table>
HTML,
            ],
            [
                'cat'        => 'SKB_UMUM',
                'topic'      => 'skb-uu-asn-berakhlak',
                'slug'       => 'skb-spbe-govtech-satu-data-indonesia-emas-2045',
                'title'      => 'Transformasi Digital Birokrasi: SPBE, GovTech (INA Digital), Satu Data & RPJPN 2045',
                'summary'    => 'Materi regulasi strategis terbaru yang banyak keluar pada seleksi CPNS/PPPK 2025–2026: UU No. 59/2024 RPJPN 2025–2045, Perpres No. 82/2023 GovTech, Perpres No. 95/2018 SPBE, dan Perpres No. 39/2019 Satu Data.',
                'minutes'    => 6,
                'difficulty' => 'lanjutan',
                'order'      => 2,
                'source'     => 'UU No. 59/2024, Perpres No. 82/2023, Perpres No. 95/2018 & Perpres No. 39/2019',
                'url'        => 'https://data.go.id/',
                'takeaways'  => [
                    'UU No. 59/2024 (RPJPN 2025–2045) menetapkan Visi Indonesia Emas 2045: "NKRI yang Bersatu, Berdaulat, Maju, dan Berkelanjutan" (8 Misi, 17 Arah, 45 Indikator).',
                    'Perpres No. 82/2023 melahirkan GovTech Indonesia (INA Digital) untuk mengintegrasikan layanan digital lintas instansi dan mengakhiri fragmentasi aplikasi.',
                    'Perpres No. 95/2018 (SPBE) menekankan keterpaduan & interoperabilitas layanan digital pemerintahan.',
                    'Perpres No. 39/2019 (Satu Data Indonesia) punya 4 prinsip: Standar Data, Metadata, Interoperabilitas Data, dan Kode Referensi/Data Induk.',
                ],
                'html'       => <<<'HTML'
<h4>1. Visi Indonesia Emas 2045 (UU No. 59 Tahun 2024 tentang RPJPN 2025–2045)</h4>
<p>RPJPN 2025–2045 merupakan pedoman pembangunan jangka panjang 20 tahun dengan visi <strong>"Negara Kesatuan Republik Indonesia yang Bersatu, Berdaulat, Maju, dan Berkelanjutan"</strong>. Kerangkanya mencakup <strong>8 Misi Pembangunan, 17 Arah Pembangunan, dan 45 Indikator Utama</strong> termasuk target pendapatan per kapita setara negara maju dan tata kelola birokrasi berkelas dunia.</p>

<h4>2. SPBE &amp; GovTech Indonesia (INA Digital)</h4>
<ul>
  <li><strong>SPBE (Perpres No. 95/2018):</strong> Tata kelola pemerintahan berbasis teknologi informasi yang bersih, efektif, transparan, dan akuntabel melalui interoperabilitas antarinstansi.</li>
  <li><strong>GovTech Indonesia / INA Digital (Perpres No. 82/2023):</strong> Mempercepat keterpaduan layanan digital nasional (pendidikan, kesehatan, bansos, administrasi kependudukan, aparatur negara, transaksi keuangan) ke dalam portal terpadu agar masyarakat tidak dibingungkan oleh ribuan aplikasi terpisah.</li>
</ul>

<h4>3. Satu Data Indonesia (Perpres No. 39 Tahun 2019)</h4>
<p>Kebijakan tata kelola data pemerintah untuk menghasilkan data yang akurat, mutakhir, terpadu, dan dapat dipertanggungjawabkan sebagai dasar kebijakan berbasis bukti (<em>evidence-based policy</em>). Empat prinsip wajibnya:</p>
<ol>
  <li>Memenuhi <strong>Standar Data</strong></li>
  <li>Memiliki <strong>Metadata</strong> baku</li>
  <li>Memenuhi kaidah <strong>Interoperabilitas Data</strong></li>
  <li>Menggunakan <strong>Kode Referensi</strong> dan/atau <strong>Data Induk</strong></li>
</ol>
HTML,
            ],
        ];

        $table = $this->db->table('study_materials');
        foreach ($modules as $m) {
            if ($table->where('slug', $m['slug'])->get()->getRowArray()) {
                continue;
            }

            $table->insert([
                'category_id'     => $catMap[$m['cat']],
                'topic_id'        => isset($topicMap[$m['topic']]) ? $topicMap[$m['topic']] : null,
                'slug'            => $m['slug'],
                'title'           => $m['title'],
                'summary'         => $m['summary'],
                'content_html'    => $m['html'],
                'key_takeaways'   => json_encode($m['takeaways'], JSON_UNESCAPED_UNICODE),
                'source_name'     => $m['source'],
                'source_url'      => $m['url'],
                'reading_minutes' => $m['minutes'],
                'difficulty'      => $m['difficulty'],
                'sort_order'      => $m['order'],
                'is_published'    => 1,
                'created_by'      => null,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        }
    }
}

