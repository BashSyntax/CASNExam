<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket4TwkSeeder extends Seeder
{
    public function run()
    {
        $catRow = $this->db->table('categories')->where('code', 'TWK')->get()->getRowArray();
        if (! $catRow) {
            return;
        }
        $catId = (int) $catRow['id'];

        $topicMap = [];
        foreach ($this->db->table('topics')->where('category_id', $catId)->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        // 30 Original HOTS TWK Paket 4 Questions (6 per sub-topic)
        // Theme: Birokrasi Digital & SPBE, Sejarah BPUPKI/PPKI, Etika ASN, Tata Kelola Pemda, Surat Dinas & EYD V
        $items = [
            // === NASIONALISME (6 soal) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme & Kedaulatan Digital',
                'q'     => 'Dalam pengembangan aplikasi Sistem Pemerintahan Berbasis Elektronik (SPBE) di sebuah pemerintah daerah, tim teknis dihadapkan pada pilihan menyimpan basis data kependudukan di server luar negeri yang lebih murah atau bermigrasi ke **Pusat Data Nasional (PDN)** serta memanfaatkan perangkat lunak karya anak bangsa yang memenuhi standar keamanan. Pilihan yang paling mencerminkan **nasionalisme di era birokrasi digital** adalah...',
                'a'     => 'Memilih server luar negeri demi efisiensi anggaran jangka pendek tanpa memperhatikan lokasi penyimpanan data',
                'b'     => 'Menunda seluruh digitalisasi layanan publik agar data tidak perlu disimpan dalam sistem elektronik',
                'c'     => 'Menggunakan Pusat Data Nasional dan produk teknologi dalam negeri yang laik standar demi menjaga kedaulatan data serta kemandirian teknologi bangsa',
                'd'     => 'Menyerahkan pengelolaan penuh data kependudukan kepada perusahaan asing agar beban kerja ASN berkurang',
                'e'     => 'Menggunakan server luar negeri secara diam-diam sambil melaporkan penggunaan server lokal dalam dokumen administrasi',
                'exp'   => 'Nasionalisme di era birokrasi digital diwujudkan melalui penjagaan **kedaulatan data nasional** (penempatan data strategis di wilayah yurisdiksi Indonesia/PDN) serta keberpihakan pada inovasi teknologi dalam negeri.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Sidang Pertama BPUPKI',
                'q'     => 'Pada Sidang Pertama BPUPKI (29 Mei–1 Juni 1945), para tokoh bangsa seperti Mohammad Yamin, Soepomo, dan Soekarno mengemukakan gagasan dasar negara dengan penekanan yang berbeda-beda, namun tetap bersepakat membentuk Panitia Sembilan untuk merumuskan titik temu. Nilai nasionalisme paling utama yang dapat diteladani ASN dari peristiwa tersebut adalah...',
                'a'     => 'Mengutamakan musyawarah inklusif dan kepentingan persatuan bangsa di atas ego pemikiran maupun golongan',
                'b'     => 'Memaksakan gagasan kelompok mayoritas agar keputusan dapat segera disahkan tanpa perdebatan',
                'c'     => 'Menghindari penyampaian pendapat berbeda dalam forum resmi agar tidak memicu diskusi panjang',
                'd'     => 'Menyerahkan seluruh perumusan kebijakan strategis hanya kepada satu tokoh paling senior',
                'e'     => 'Menunda pembentukan negara merdeka hingga seluruh perbedaan ideologis hilang sepenuhnya',
                'exp'   => 'Sidang Pertama BPUPKI mencontohkan **jiwa kenegarawanan dan musyawarah kebangsaan**: perbedaan pandangan dikelola secara konstruktif untuk melahirkan konsensus dasar negara bagi seluruh rakyat Indonesia.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-003', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Piagam Jakarta & Sidang PPKI 18 Agustus 1945',
                'q'     => 'Menjelang pengesahan UUD 1945 pada 18 Agustus 1945, Mohammad Hatta bersama tokoh-tokoh Islam seperti Ki Bagus Hadikusumo dan Kasman Singodimedjo menyepakati perubahan tujuh kata pada sila pertama Piagam Jakarta menjadi **"Ketuhanan Yang Maha Esa"** setelah menerima aspirasi wakil Indonesia bagian timur. Makna strategis keputusan tersebut bagi integrasi nasional adalah...',
                'a'     => 'Menghapus peran nilai-nilai agama dari kehidupan berbangsa dan bernegara',
                'b'     => 'Mengubah bentuk negara kesatuan menjadi negara serikat berbasis keagamaan',
                'c'     => 'Memperlemah kedudukan Pancasila sebagai sumber dari segala sumber hukum',
                'd'     => 'Menunjukkan kelapangan dada dan komitmen luhur menjaga keutuhan NKRI yang majemuk tanpa diskriminasi',
                'e'     => 'Menjadikan keputusan tersebut bersifat sementara hingga pemilu pertama dilaksanakan',
                'exp'   => 'Kesepakatan perubahan rumusan sila pertama pada 18 Agustus 1945 merupakan puncak **komitmen kebangsaan dan toleransi** para pendiri bangsa demi menjaga persatuan seluruh wilayah Nusantara dalam wadah NKRI.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-004', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Literasi Digital & Persatuan Bangsa',
                'q'     => 'Di tengah maraknya konten media sosial yang sengaja membenturkan antarwilayah dan antarsuku menjelang perhelatan nasional, peran aktif ASN dalam memperkuat nasionalisme di ruang digital adalah...',
                'a'     => 'Ikut menyebarkan konten tandingan yang menyerang kelompok berbeda pandangan',
                'b'     => 'Memverifikasi informasi sebelum dibagikan, memproduksi narasi kebangsaan yang menyejukkan, serta mengedukasi masyarakat tentang bahaya polarisasi SARA',
                'c'     => 'Menutup seluruh akses media sosial bagi masyarakat umum tanpa dasar hukum',
                'd'     => 'Bersikap acuh tak acuh karena dinamika ruang digital bukan tanggung jawab aparatur sipil',
                'e'     => 'Hanya berinteraksi dengan komunitas sesama daerah asal agar terhindar dari perbedaan opini',
                'exp'   => 'Sebagai perekat dan pemersatu bangsa, ASN wajib merawat **persatuan di ruang digital** melalui literasi informasi, komunikasi publik yang inklusif, dan penolakan terhadap narasi pemecah belah.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-005', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Kebijakan Satu Peta & Wawasan Nusantara',
                'q'     => 'Implementasi **Kebijakan Satu Peta (One Map Policy)** yang mengintegrasikan data geospasial seluruh kementerian dan pemerintah daerah dari Sabang sampai Merauke mencerminkan penguatan nasionalisme dalam kerangka Wawasan Nusantara karena...',
                'a'     => 'Memusatkan seluruh kewenangan perizinan desa hanya di ibu kota negara',
                'b'     => 'Menghapus batas administratif antarprovinsi di seluruh wilayah Indonesia',
                'c'     => 'Menggantikan seluruh hukum adat pertanahan dengan sistem kepemilikan korporasi',
                'd'     => 'Mewajibkan setiap warga negara memiliki sertifikat pemetaan internasional',
                'e'     => 'Mewujudkan kesatuan tata ruang wilayah nasional yang akurat, mencegah tumpang tindih lahan, dan memperkokoh keutuhan teritorial NKRI',
                'exp'   => 'Kebijakan Satu Peta menyatukan referensi geospasial nasional sehingga pembangunan merata, konflik agraria berkurang, dan **kesatuan wilayah NKRI** terjaga secara presisi.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK4-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Perhimpunan Indonesia & Identitas Kebangsaan',
                'q'     => 'Langkah organisasi mahasiswa **Perhimpunan Indonesia** di Belanda pada tahun 1922–1925 yang mengganti nama *Indische Vereeniging* menjadi *Perhimpunan Indonesia* serta mengubah majalah *Hindia Poetra* menjadi *Indonesia Merdeka* memiliki arti penting bagi sejarah nasionalisme, yaitu...',
                'a'     => 'Menegaskan identitas politik "Indonesia" secara eksplisit sebagai bangsa yang berdaulat dan memperjuangkan kemerdekaan penuh',
                'b'     => 'Mengajak pemerintah kolonial Belanda membentuk parlemen bersama di Eropa',
                'c'     => 'Mengubah orientasi perjuangan mahasiswa menjadi gerakan ekonomi perdagangan semata',
                'd'     => 'Memisahkan gerakan pelajar luar negeri dari perjuangan tokoh pergerakan di tanah air',
                'e'     => 'Menjadikan bahasa Belanda sebagai bahasa resmi organisasi pergerakan nasional',
                'exp'   => '**Perhimpunan Indonesia** (dipimpin antara lain oleh Moh. Hatta) memelopori penggunaan nama **Indonesia** sebagai simbol identitas politik kebangsaan dan cita-cita kemerdekaan penuh (*non-kooperasi*).',
            ],

            // === INTEGRITAS (6 soal) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Etika SPBE & Akuntabilitas Log Sistem',
                'q'     => 'Menjelang penutupan tahun anggaran, seorang operator aplikasi *e-budgeting* diminta atasannya mengubah stempel waktu (*timestamp*) pada jejak audit (*audit trail*) sistem agar pengajuan dokumen yang terlambat tampak dikirim tepat waktu. Sikap yang paling mencerminkan **integritas ASN** adalah...',
                'a'     => 'Menuruti perintah tersebut satu kali saja demi menjaga citra kinerja unit kerja',
                'b'     => 'Mengubah stempel waktu lalu mencatat perubahannya di buku catatan pribadi',
                'c'     => 'Meminta rekan operator lain yang melakukannya agar tidak terlibat langsung',
                'd'     => 'Menolak secara santun namun tegas manipulasi *audit trail* dan melaporkan kondisi keterlambatan secara objektif sesuai prosedur resmi',
                'e'     => 'Mematikan sementara fitur pencatatan log sistem agar tidak ada bukti keterlambatan',
                'exp'   => 'Integritas dalam birokrasi digital menuntut penjagaan **keutuhan data dan *audit trail***. Memanipulasi log sistem adalah pelanggaran hukum dan kode etik yang tidak dapat dibenarkan meskipun atas perintah atasan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Pencegahan Konflik Kepentingan Pengadaan',
                'q'     => 'Anda ditunjuk sebagai anggota kelompok kerja (Pokja) pemilihan penyedia pengembangan portal SPBE. Saat tahap evaluasi penawaran, Anda mengetahui bahwa direktur salah satu perusahaan peserta tender adalah saudara kandung Anda. Tindakan paling berintegritas adalah...',
                'a'     => 'Tetap menilai seluruh peserta seperti biasa sambil berusaha bersikap seobjektif mungkin tanpa melapor',
                'b'     => 'Segera mendeklarasikan adanya konflik kepentingan secara tertulis kepada pimpinan/PPK dan mengundurkan diri dari proses evaluasi paket tersebut',
                'c'     => 'Langsung menggugurkan perusahaan saudara kandung Anda secara sepihak tanpa dasar evaluasi teknis',
                'd'     => 'Memberi tahu saudara kandung Anda agar menarik penawarannya secara diam-diam',
                'e'     => 'Menyerahkan skor evaluasi perusahaan saudara kepada anggota Pokja lain tanpa membuat pernyataan resmi',
                'exp'   => 'Penanganan **konflik kepentingan** yang sesuai standar tata kelola pemerintahan bersih adalah **deklarasi tertulis (*disclosure*)** dan menarik diri (*recusal*) dari pengambilan keputusan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-009', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Pengendalian Gratifikasi Digital (UU Tipikor)',
                'q'     => 'Setelah berhasil menyelesaikan penerbitan izin mendirikan bangunan secara daring lebih cepat dari perkiraan, seorang verifikator menerima transfer saldo dompet digital senilai Rp1.500.000 dari pemohon disertai pesan *"terima kasih atas bantuannya"*. Langkah hukum dan etika yang tepat sesuai ketentuan pengendalian gratifikasi adalah...',
                'a'     => 'Menyimpan saldo tersebut karena tidak pernah memintanya kepada pemohon',
                'b'     => 'Membagikan saldo tersebut kepada seluruh rekan satu ruangan agar dianggap adil',
                'c'     => 'Menyumbangkan langsung seluruh dana ke kotak amal tanpa membuat laporan resmi',
                'd'     => 'Menunggu hingga akhir tahun untuk melihat apakah ada pemeriksaan dari inspektorat',
                'e'     => 'Mengembalikan atau melaporkan penerimaan gratifikasi tersebut kepada Unit Pengendalian Gratifikasi (UPG) atau KPK paling lambat 30 hari kerja sejak diterima',
                'exp'   => 'Berdasarkan **Pasal 12B dan 12C UU Pemberantasan Tipikor**, gratifikasi yang berhubungan dengan jabatan (termasuk dalam bentuk digital/uang elektronik) wajib dilaporkan ke **KPK/UPG maksimal 30 hari kerja** untuk menghindari pidana suap/gratifikasi.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-010', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Sistem Pelaporan Pelanggaran (Whistleblowing System)',
                'q'     => 'Seorang analis data menemukan pola pengadaan perangkat jaringan yang secara sistematis memecah paket anggaran di bawah batas lelang terbuka untuk memenangkan vendor tertentu. Langkah berintegritas yang paling bertanggung jawab adalah...',
                'a'     => 'Menyebarkan tangkapan layar data mentah anggaran tersebut ke media sosial dengan akun anonim',
                'b'     => 'Mendiamkan temuan tersebut karena bukan bagian dari uraian tugas jabatan utamanya',
                'c'     => 'Mengumpulkan bukti dukung yang valid dan melaporkannya melalui saluran *Whistleblowing System* (WBS) resmi Inspektorat atau APIP',
                'd'     => 'Menemui vendor yang dimenangkan untuk meminta klarifikasi secara pribadi di luar kantor',
                'e'     => 'Menghapus laporan analisis agar tidak menimbulkan ketegangan di lingkungan kerja',
                'exp'   => 'Pemecahan paket untuk menghindari tender terbuka merupakan indikasi kecurangan pengadaan. Pelaporan berbasis bukti melalui **WBS resmi/APIP** menjaga akuntabilitas sekaligus melindungi integritas kelembagaan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-011', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Perlindungan Data Pribadi Warga',
                'q'     => 'Seorang kenalan yang bekerja di perusahaan pemasaran meminta salinan daftar nomor telepon dan alamat warga penerima bantuan sosial dari basis data instansi tempat Anda bekerja, dengan imbalan komisi menarik. Sikap ASN yang menjunjung tinggi integritas adalah...',
                'a'     => 'Menolak tegas permintaan tersebut karena data pribadi warga dilindungi hukum dan hanya boleh digunakan sesuai kepentingan dinas yang sah',
                'b'     => 'Memberikan sebagian data tanpa mencantumkan nama lengkap warga agar dianggap aman',
                'c'     => 'Memberikan data tersebut secara gratis demi menjaga hubungan baik tanpa menerima komisi',
                'd'     => 'Mengarahkan kenalan tersebut untuk meminta data kepada staf honorer di bagian arsip',
                'e'     => 'Mengizinkannya memotret layar komputer secara cepat asalkan tidak menyalin berkas digital',
                'exp'   => 'Menjaga kerahasiaan data pribadi warga adalah kewajiban hukum (UU Perlindungan Data Pribadi) dan sumpah jabatan ASN. Menolak tegas segala bentuk penyalahgunaan data merupakan wujud inti **integritas**.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK4-012', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Core Values ASN BerAKHLAK (Akuntabel)',
                'q'     => 'Dalam penyusunan laporan pertanggungjawaban perjalanan dinas, seorang pegawai mengetahui bahwa biaya penginapan riil lebih rendah Rp400.000 dibandingkan pagu maksimal standar biaya. Praktik yang sesuai nilai **Akuntabel** dalam *Core Values* ASN BerAKHLAK adalah...',
                'a'     => 'Meminta pihak hotel menerbitkan kuitansi sebesar pagu maksimal agar sisa dana bisa dimanfaatkan',
                'b'     => 'Menambahkan biaya konsumsi pribadi untuk menggenapkan nominal hingga menyamai pagu maksimal',
                'c'     => 'Mengalokasikan selisih anggaran tersebut sebagai kas tidak resmi unit kerja tanpa pencatatan',
                'd'     => 'Melaporkan dan mempertanggungjawabkan biaya sesuai bukti pengeluaran riil (*at cost*) serta mengembalikan sisa dana ke kas negara/daerah',
                'e'     => 'Membiarkan bendahara menentukan nominal pertanggungjawaban agar pencairan lebih cepat',
                'exp'   => 'Prinsip ***at cost*** dalam pertanggungjawaban keuangan negara mewajibkan ASN melaporkan pengeluaran sesuai fakta riil yang sah dan menyetorkan kelebihannya kembali ke kas negara.',
            ],

            // === BELA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-013', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Ketahanan Siber Nasional',
                'q'     => 'Serangan *ransomware* yang melumpuhkan portal layanan rumah sakit daerah dan menuntut tebusan dalam mata uang kripto merupakan bentuk ancaman nir-militer di ruang siber. Kontribusi bela negara yang paling tepat bagi setiap ASN—tidak hanya pranata komputer—untuk mencegah ancaman serupa adalah...',
                'a'     => 'Membayar tebusan secepatnya menggunakan dana tak terduga agar layanan segera pulih',
                'b'     => 'Menerapkan disiplin keamanan informasi (kata sandi kuat, autentikasi ganda, tidak mengeklik tautan *phishing*) dan segera melapor ke tim CSIRT bila menemukan anomali',
                'c'     => 'Menggunakan komputer pribadi tanpa antivirus untuk mengakses jaringan internal kantor',
                'd'     => 'Menyerahkan seluruh tanggung jawab keamanan siber sepenuhnya kepada TNI dan Polri',
                'e'     => 'Menghentikan seluruh penggunaan internet di lingkungan kantor pemerintah secara permanen',
                'exp'   => 'Keamanan siber instansi publik merupakan bagian dari **bela negara nonmiliter**. Kepatuhan setiap ASN pada kebersihan siber (*cyber hygiene*) dan koordinasi cepat dengan CSIRT/BSSN mencegah kelumpuhan layanan vital negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-014', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Pasal 27 ayat (3) & Pasal 30 UUD NRI Tahun 1945',
                'q'     => 'Berdasarkan **Pasal 27 ayat (3)** dan **Pasal 30 ayat (1)–(2) UUD NRI Tahun 1945**, hubungan antara peran warga negara sipil dengan TNI dan Polri dalam sistem pertahanan dan keamanan rakyat semesta (Sishankamrata) adalah...',
                'a'     => 'Upaya bela negara hanya menjadi kewajiban prajurit TNI dan anggota Polri yang aktif berdinas',
                'b'     => 'Warga negara sipil berhak mengambil alih fungsi penegakan hukum bersenjata dari Polri',
                'c'     => 'Pertahanan dan keamanan negara sepenuhnya bergantung pada kekuatan komponen cadangan',
                'd'     => 'Kewajiban bela negara bagi warga sipil hanya berlaku apabila negara berada dalam status darurat perang',
                'e'     => 'Setiap warga negara berhak dan wajib ikut serta dalam upaya bela negara, dengan TNI dan Polri sebagai kekuatan utama serta rakyat sebagai kekuatan pendukung',
                'exp'   => 'Pasal 27 ayat (3) menegaskan hak dan kewajiban tiap warga negara dalam bela negara, sementara Pasal 30 ayat (2) menetapkan **Sishankamrata** dengan TNI dan Polri sebagai kekuatan utama dan rakyat sebagai kekuatan pendukung.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-015', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Nilai Rela Berkorban untuk Bangsa dan Negara',
                'q'     => 'Ketika gempa bumi memutus jaringan listrik dan komunikasi di sebuah kecamatan terpencil, seorang ASN dinas komunikasi dengan sigap bersedia menunda cuti tahunannya untuk berangkat bersama tim teknis memulihkan perangkat komunikasi darurat posko pengungsian. Tindakan tersebut paling tepat merepresentasikan nilai dasar bela negara berupa...',
                'a'     => 'Kemampuan awal bela negara secara fisik semata',
                'b'     => 'Kepatuhan administratif terhadap jadwal apel kantor',
                'c'     => 'Rela berkorban untuk bangsa dan negara dengan mendahulukan keselamatan serta kepentingan masyarakat luas di atas kepentingan pribadi',
                'd'     => 'Pencarian pengakuan prestasi di media massa lokal',
                'e'     => 'Kemandirian ekonomi keluarga aparatur negara',
                'exp'   => 'Kesediaan mengorbankan waktu, tenaga, dan kenyamanan pribadi demi memulihkan layanan publik darurat bagi masyarakat merupakan perwujudan nyata indikator **Rela Berkorban untuk Bangsa dan Negara**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-016', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Ketahanan Informasi & Disinformasi',
                'q'     => 'Beredarnya pesan berantai palsu (hoaks) yang mengatasnamakan Kementerian Kesehatan tentang bahaya program imunisasi nasional dapat menurunkan kepercayaan publik dan mengancam kesehatan masyarakat. Dalam perspektif bela negara, langkah strategis ASN menghadapi perang informasi tersebut adalah...',
                'a'     => 'Melakukan klarifikasi cepat berbasis data resmi, menyebarkan konten edukasi terverifikasi, dan melaporkan akun penyebar hoaks melalui kanal aduan resmi',
                'b'     => 'Membiarkan pesan beredar karena masyarakat dianggap mampu menilai sendiri kebenarannya',
                'c'     => 'Membalas penyebar hoaks dengan ancaman pribadi di kolom komentar media sosial',
                'd'     => 'Menghentikan sementara program imunisasi hingga isu mereda dengan sendirinya',
                'e'     => 'Meneruskan pesan tersebut ke grup kantor dengan tambahan kata "mohon dicek kebenarannya"',
                'exp'   => 'Disinformasi yang melemahkan kesehatan publik adalah ancaman nir-militer. Menangkalnya lewat **klarifikasi berbasis data resmi dan edukasi terverifikasi** merupakan wujud konkret bela negara di bidang informasi.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-017', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Kesadaran Berbangsa dan Bernegara',
                'q'     => 'Kepatuhan aparatur negara dan warga masyarakat dalam melaporkan SPT tahunan pajak tepat waktu melalui sistem *e-filing* serta ketertiban penyelenggara negara melaporkan LHKPN merupakan wujud bela negara pada dimensi...',
                'a'     => 'Pertahanan teritorial di wilayah perbatasan laut',
                'b'     => 'Pelestarian seni tradisional di tingkat internasional',
                'c'     => 'Penguatan kekuatan alutsista militer secara langsung',
                'd'     => 'Kesadaran berbangsa dan bernegara dalam menopang kemandirian fiskal serta pemerintahan yang bersih',
                'e'     => 'Keterampilan baris-berbaris dan kesiapsiagaan jasmani',
                'exp'   => 'Kepatuhan membayar pajak dan transparansi LHKPN memperkuat **kemandirian fiskal APBN/APBD** dan kepercayaan publik, yang merupakan indikator utama **kesadaran berbangsa dan bernegara**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK4-018', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Ketahanan Pangan & Kemandirian Nasional',
                'q'     => 'Di tengah krisis pangan global akibat perubahan iklim dan konflik geopolitik, upaya dinas pertanian daerah bersama petani lokal mengembangkan diversifikasi pangan berbasis komoditas lokal (sagu, sorgum, dan singkong) termasuk wujud bela negara karena...',
                'a'     => 'Menghapus seluruh perdagangan komoditas pertanian antarnegara secara total',
                'b'     => 'Memaksa seluruh warga mengganti pola konsumsi pangan dalam satu hari',
                'c'     => 'Mengalihkan seluruh lahan industri menjadi lahan perkebunan negara',
                'd'     => 'Menurunkan standar gizi masyarakat demi menghemat anggaran impor',
                'e'     => 'Memperkuat ketahanan pangan dan kemandirian ekonomi nasional agar bangsa tidak rentan terhadap tekanan gejolak pasokan global',
                'exp'   => 'Ketahanan pangan adalah pilar strategis ketahanan nasional. Diversifikasi pangan lokal mengurangi kerentanan ketergantungan impor dan memperkuat **kedaulatan ekonomi bangsa**.',
            ],

            // === PILAR NEGARA (6 soal) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-019', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — UU No. 23 Tahun 2014 tentang Pemerintahan Daerah',
                'q'     => 'Menurut **UU Nomor 23 Tahun 2014 tentang Pemerintahan Daerah**, terdapat enam urusan pemerintahan absolut yang sepenuhnya menjadi kewenangan Pemerintah Pusat dan tidak didesentralisasikan kepada pemerintah daerah. Kelompok urusan yang seluruhnya termasuk **urusan pemerintahan absolut** adalah...',
                'a'     => 'Pendidikan, kesehatan, pekerjaan umum, dan penataan ruang',
                'b'     => 'Pertanian, kelautan, pariwisata, dan perdagangan daerah',
                'c'     => 'Politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama',
                'd'     => 'Kependudukan, perhubungan, lingkungan hidup, dan ketenagakerjaan',
                'e'     => 'Koperasi, pemberdayaan masyarakat desa, perumahan rakyat, dan sosial',
                'exp'   => 'Pasal 10 ayat (1) UU 23/2014 menetapkan 6 **urusan pemerintahan absolut**: (1) politik luar negeri, (2) pertahanan, (3) keamanan, (4) yustisi, (5) moneter dan fiskal nasional, serta (6) agama.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-020', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Otonomi Daerah dalam Kerangka NKRI (Pasal 18 UUD 1945)',
                'q'     => 'Sebuah pemerintah kabupaten merancang Peraturan Daerah (Perda) yang mengenakan pungutan khusus melintas jalan nasional bagi kendaraan barang dari provinsi lain guna meningkatkan Pendapatan Asli Daerah (PAD). Ditinjau dari prinsip **otonomi daerah dalam NKRI**, rancangan Perda tersebut tidak dapat dibenarkan karena...',
                'a'     => 'Pemerintah daerah sama sekali tidak berwenang memungut pajak maupun retribusi daerah',
                'b'     => 'Otonomi daerah bukan kedaulatan terpisah; Perda tidak boleh bertentangan dengan peraturan perundang-undangan lebih tinggi dan tidak boleh menghambat kelancaran arus ekonomi nasional',
                'c'     => 'Setiap Perda harus disahkan langsung oleh Mahkamah Konstitusi sebelum berlaku',
                'd'     => 'Kepala daerah tidak memiliki wewenang mengajukan rancangan Perda kepada DPRD',
                'e'     => 'Jalan nasional hanya boleh dilalui oleh kendaraan dinas milik pemerintah pusat',
                'exp'   => 'Dalam negara kesatuan (NKRI), otonomi daerah dilaksanakan secara luas, nyata, dan bertanggung jawab namun **tunduk pada hierarki hukum nasional** serta tidak boleh mengganggu kepentingan umum dan kesatuan ekonomi nasional.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-021', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Pancasila sebagai Staatsfundamentalnorm',
                'q'     => 'Dalam teori jenjang norma hukum (*Stufenbau Theory*) yang dikemukakan Hans Nawiasky, Pembukaan UUD NRI Tahun 1945 yang memuat Pancasila berkedudukan sebagai ***Staatsfundamentalnorm*** (pokok kaidah negara yang fundamental). Konsekuensi konstitusional dari kedudukan tersebut adalah...',
                'a'     => 'Pancasila dan Pembukaan UUD 1945 menjadi landasan filosofis-yuridis tertinggi yang menjiwai seluruh pasal UUD serta peraturan di bawahnya, dan tidak dapat diubah secara hukum oleh MPR',
                'b'     => 'Pancasila dapat diubah sewaktu-waktu melalui Peraturan Pemerintah Pengganti Undang-Undang',
                'c'     => 'Kedudukan Pancasila berada sejajar dengan Undang-Undang yang dibentuk DPR dan Presiden',
                'd'     => 'Setiap pasal dalam UUD 1945 memiliki derajat lebih tinggi daripada nilai-nilai Pembukaan UUD 1945',
                'e'     => 'Peraturan Daerah dapat menyimpangi nilai Pancasila sepanjang disetujui mayoritas DPRD',
                'exp'   => 'Sebagai ***Staatsfundamentalnorm***, Pembukaan UUD 1945 (termasuk Pancasila) adalah norma dasar pembentuk negara yang menjadi sumber legitimasi seluruh aturan di bawahnya; mengubah Pembukaan berarti membubarkan negara proklamasi 1945.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-022', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Mekanisme Checks and Balances UUD 1945',
                'q'     => 'Setelah amandemen UUD NRI Tahun 1945, sistem ketatanegaraan Indonesia menerapkan prinsip ***checks and balances*** antarlembaga negara yang sejajar. Contoh penerapan mekanisme saling mengawasi dan mengimbangi tersebut adalah...',
                'a'     => 'MPR berwenang mengangkat dan memberhentikan Presiden setiap tahun berdasarkan laporan kinerja',
                'b'     => 'Presiden dapat membekukan atau membubarkan DPR apabila RUU APBN tidak disetujui',
                'c'     => 'Mahkamah Agung berwenang menyusun rancangan APBN bersama Kementerian Keuangan',
                'd'     => 'DPR bersama Presiden membentuk Undang-Undang, sedangkan Mahkamah Konstitusi berwenang menguji konstitusionalitas Undang-Undang terhadap UUD 1945',
                'e'     => 'BPK berwenang mengadili sengketa hasil pemilihan umum secara final dan mengikat',
                'exp'   => 'Pascaamandemen, tidak ada lembaga tertinggi negara. **DPR & Presiden** berbagi fungsi legislasi, sementara **MK** menjalankan *judicial review* UU terhadap UUD 1945 sebagai wujud *checks and balances*.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-023', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — Bhinneka Tunggal Ika & Pelayanan Inklusif',
                'q'     => 'Sebuah Mal Pelayanan Publik (MPP) menyediakan jalur pemandu tunanetra (*guiding block*), juru bahasa isyarat digital, serta layanan jemput bola pencatatan sipil bagi masyarakat adat di pedalaman. Kebijakan tersebut paling tepat mencerminkan pengamalan semboyan **Bhinneka Tunggal Ika** dan Pancasila khususnya...',
                'a'     => 'Menyeragamkan seluruh kebutuhan masyarakat agar biaya operasional kantor lebih murah',
                'b'     => 'Memberikan hak istimewa berlebihan kepada satu kelompok sambil mengurangi hak warga lain',
                'c'     => 'Memisahkan secara permanen loket pelayanan berdasarkan latar belakang suku bangsa',
                'd'     => 'Mengutamakan kecepatan layanan digital hanya bagi warga perkotaan yang melek teknologi',
                'e'     => 'Mengakui keberagaman kondisi warga negara dan menjamin kesetaraan akses layanan publik yang adil dan beradab bagi semua',
                'exp'   => 'Bhinneka Tunggal Ika dalam pelayanan publik diwujudkan melalui **inklusivitas dan keadilan substantif** (Sila ke-2 dan ke-5): negara hadir memastikan setiap warga—termasuk disabilitas dan masyarakat adat—mendapat akses setara.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK4-024', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Hasil Sidang PPKI 18 Agustus 1945',
                'q'     => 'Sehari setelah Proklamasi Kemerdekaan, Panitia Persiapan Kemerdekaan Indonesia (PPKI) menyelenggarakan sidang pertama pada **18 Agustus 1945** yang melahirkan tiga keputusan fundamental bagi berdirinya negara RI, yaitu...',
                'a'     => 'Membagi wilayah Indonesia menjadi 8 provinsi, membentuk 12 kementerian, dan membentuk BKR',
                'b'     => 'Mengesahkan UUD 1945, memilih Soekarno dan Mohammad Hatta sebagai Presiden dan Wakil Presiden, serta menetapkan Presiden sementara dibantu Komite Nasional',
                'c'     => 'Membentuk Partai Nasional Indonesia, membentuk Tentara Keamanan Rakyat, dan menerbitkan Maklumat X',
                'd'     => 'Menetapkan Piagam Jakarta, membentuk Panitia Sembilan, dan menyusun rancangan hukum dasar',
                'e'     => 'Mengesahkan Dekrit Presiden, membentuk DPR-GR, dan menetapkan sistem demokrasi terpimpin',
                'exp'   => 'Tiga keputusan **Sidang PPKI I (18 Agustus 1945)**: (1) Mengesahkan UUD 1945, (2) Memilih Soekarno–Hatta sebagai Presiden dan Wapres, (3) Membentuk Komite Nasional untuk membantu tugas Presiden sementara. (Opsi A adalah hasil Sidang PPKI II tanggal 19 Agustus 1945).',
            ],

            // === BAHASA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Kaidah Tata Naskah Dinas & EYD V',
                'q'     => 'Manakah penulisan alamat tujuan dan tanggal dalam **surat dinas resmi** instansi pemerintah yang paling tepat sesuai kaidah tata naskah dinas dan EYD V?',
                'a'     => 'Kepada Yth. Bapak Kepala Dinas Komunikasi dan Informatika Prov. Jawa Tengah; Semarang, 14-08-2025',
                'b'     => 'Yth: Kepala Dinas Komunikasi dan Informatika Provinsi Jawa Tengah; 14 Agustus 2025 (tanpa nama kota jika sudah ada di kop surat)',
                'c'     => 'Yth. Kepala Dinas Komunikasi dan Informatika Provinsi Jawa Tengah; 14 Agustus 2025 (tanpa mengulang nama kota yang sudah tercantum pada kop surat)',
                'd'     => 'Kepada Yang Terhormat. Kepala Dinas Komunikasi dan Informatika Provinsi Jawa Tengah; Semarang, 14 Agustus 2025.',
                'e'     => 'Yth. Bapak/Ibu Kepala Dinas Komunikasi dan Informatika Provinsi Jawa Tengah.; 14 Agustus, 2025',
                'exp'   => 'Dalam tata naskah dinas resmi & EYD V: (1) tidak menggunakan *Kepada* bersamaan dengan *Yth.*, (2) *Yth.* diikuti tanda titik (bukan titik dua) dan tidak diikuti sapaan *Bapak/Ibu* bila langsung diikuti nama jabatan, (3) tanggal tidak perlu mengulang nama kota bila sudah tercantum di kop surat serta tanpa tanda titik di akhir.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-026', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Kalimat Efektif dalam Nota Dinas',
                'q'     => 'Perhatikan beberapa rancangan kalimat penutup nota dinas berikut. Manakah kalimat yang paling **efektif, lugas, dan bebas pleonasme**?',
                'a'     => 'Demikian laporan ini kami sampaikan. Atas perhatian Bapak/Ibu, kami mengucapkan terima kasih.',
                'b'     => 'Demikian laporan ini kami sampaikan agar supaya menjadi maklum adanya, dan atas perhatiannya kami ucapkan banyak-banyak terima kasih.',
                'c'     => 'Demikianlah yang dapat kami sampaikan kepada para hadirin sekalian, atas perhatiannya dihaturkan terima kasih yang sebesar-besarnya.',
                'd'     => 'Untuk menyingkat waktu, maka demikianlah laporan ini kami sampaikan demi untuk ditindaklanjuti sebagaimana mestinya.',
                'e'     => 'Atas segala perhatian dan kerja samanya yang sangat baik sekali, kami ucapkan terima kasih banyak.',
                'exp'   => 'Opsi A efektif dan sesuai ragam resmi: menggunakan sapaan jelas (*Bapak/Ibu*, bukan *-nya*), subjek jelas (*kami mengucapkan*), serta bebas bentuk mubazir (*agar supaya*, *para hadirin sekalian*, *demi untuk*, *sangat baik sekali*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Huruf Kapital & Huruf Miring (EYD V)',
                'q'     => 'Penulisan **huruf kapital dan huruf miring** yang seluruhnya tepat sesuai kaidah EYD V terdapat pada kalimat...',
                'a'     => 'Gubernur jawa barat meresmikan layanan *Mal Pelayanan Publik* di kota Bandung pada hari senin.',
                'b'     => 'Bapak kepala biro hukum sedang meninjau rancangan Peraturan gubernur tentang *sistem pemerintahan berbasis elektronik*.',
                'c'     => 'Setiap Pegawai Negeri Sipil wajib mematuhi protokol *cyber security* dan mengunggah laporan di Portal Nasional.',
                'd'     => 'Tim audit dari badan pemeriksa keuangan memeriksa sistem *e-procurement* di provinsi Sulawesi selatan.',
                'e'     => 'Kepala Dinas Kesehatan Provinsi Bali meninjau implementasi aplikasi *e-rekam medis* di Kabupaten Gianyar.',
                'exp'   => 'Pada opsi E: nama jabatan diikuti nama instansi/daerah dikapitalkan (**Kepala Dinas Kesehatan Provinsi Bali**), nama geografi resmi dikapitalkan (**Kabupaten Gianyar**), dan ungkapan berbahasa/berunsur asing dimiringkan (***e-rekam medis***).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-028', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Tanda Baca (EYD V)',
                'q'     => 'Kalimat berikut yang menggunakan **tanda koma dan tanda titik dua** secara tepat sesuai EYD V adalah...',
                'a'     => 'Anggaran operasional dialokasikan untuk: pemeliharaan server, pelatihan operator dan pengadaan perangkat jaringan.',
                'b'     => 'Meskipun jaringan sempat terganggu namun, petugas tetap melayani masyarakat dengan ramah.',
                'c'     => 'Oleh karena itu seluruh unit kerja wajib menyelesaikan integrasi data sebelum bulan Oktober.',
                'd'     => 'Tim SPBE memerlukan tiga perangkat utama: peladen cadangan, peranti lunak enkripsi, dan sistem pemantau jaringan.',
                'e'     => 'Kepala bidang menyampaikan, bahwa rapat evaluasi kinerja akan dilaksanakan besok pagi.',
                'exp'   => 'Pada opsi D: tanda titik dua dipakai setelah pernyataan lengkap (*memerlukan tiga perangkat utama*) yang diikuti pemerian, dan tanda koma digunakan tepat sebelum *dan* pada perincian lebih dari dua unsur. Opsi A salah karena titik dua memisahkan preposisi *untuk* dari objeknya; opsi C lupa koma setelah *Oleh karena itu*; opsi E salah memakai koma sebelum *bahwa*.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-029', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Penalaran Paragraf & Simpulan Tersirat',
                'q'     => "Bacalah paragraf berikut dengan cermat:\n*\"Selama satu dekade terakhir, ribuan aplikasi layanan publik dibangun secara terpisah oleh berbagai kementerian dan pemerintah daerah. Akibatnya, masyarakat kerap diminta mengunggah ulang dokumen kependudukan yang sama di setiap aplikasi berbeda, sementara anggaran pemeliharaan infrastruktur digital membengkak. Oleh sebab itu, kebijakan arsitektur SPBE nasional kini mengarahkan instansi agar tidak lagi membuat aplikasi baru secara terisolasi, melainkan mengintegrasikan layanan melalui portal terpadu dan pertukaran data antarsistem (interoperabilitas).\"*\n\nSimpulan yang paling tepat berdasarkan paragraf tersebut adalah...",
                'a'     => 'Pemerintah akan menghapus seluruh layanan daring dan kembali menggunakan sistem berkas kertas',
                'b'     => 'Integrasi layanan melalui portal terpadu dan interoperabilitas diperlukan untuk mengatasi pemborosan anggaran serta duplikasi unggah dokumen akibat fragmentasi aplikasi',
                'c'     => 'Setiap pemerintah daerah didorong menambah jumlah aplikasi baru agar pilihan layanan warga semakin beragam',
                'd'     => 'Masyarakat tidak lagi membutuhkan dokumen kependudukan saat mengurus layanan pemerintah',
                'e'     => 'Pemeliharaan infrastruktur digital menjadi semakin murah ketika setiap instansi membangun aplikasinya sendiri',
                'exp'   => 'Paragraf menguraikan masalah fragmentasi ribuan aplikasi (duplikasi unggah dokumen & pembengkakan biaya) lalu menawarkan solusi utama berupa **integrasi portal terpadu dan interoperabilitas data**.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK4-030', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Kata Baku & Peluluhan Imbuhan meN- (KBBI/EYD V)',
                'q'     => 'Kelompok kata berimbuhan dan kata baku yang **seluruhnya tepat** sesuai kaidah KBBI dan EYD V adalah...',
                'a'     => 'mempengaruhi, menterjemahkan, merubah, mensukseskan, aktivitas',
                'b'     => 'memengaruhi, menerjemahkan, mengubah, menyukseskan, aktifitas',
                'c'     => 'memengaruhi, menerjemahkan, mengubah, menyukseskan, aktivitas',
                'd'     => 'mempengaruhi, menerjemahkan, mengubah, mensukseskan, aktivitas',
                'e'     => 'memengaruhi, menterjemahkan, merubah, menyukseskan, efektivitas',
                'exp'   => 'Kaidah peluluhan fonem K-T-S-P pada kata dasar berawal konsonan tunggal + vokal: *meN- + pengaruh* → **memengaruhi**, *meN- + terjemah + -kan* → **menerjemahkan**, *meN- + ubah* → **mengubah** (bukan *merubah*), *meN- + sukses + -kan* → **menyukseskan**, dan bentuk baku serapan adalah **aktivitas**.',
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
