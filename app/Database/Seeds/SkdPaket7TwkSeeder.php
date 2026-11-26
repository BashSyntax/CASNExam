<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket7TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 7 Questions (6 per sub-topic)
        // Thematic Focus: Geopolitik & Wawasan Nusantara, Integritas WBK/WBBM, Bela Negara Era AI & Keamanan Data, Nilai Praksis Sila 1-5, EYD V
        $items = [
            // === NASIONALISME (6 soal) — Geopolitik & Wawasan Nusantara ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Deklarasi Djuanda & Negara Kepulauan',
                'q'     => 'Makna geopolitik paling mendasar dari **Deklarasi Djuanda 13 Desember 1957** yang kemudian diakui dalam Konvensi Hukum Laut PBB (UNCLOS 1982) bagi keutuhan NKRI adalah...',
                'a'     => 'Menetapkan seluruh jalur perdagangan maritim di Asia Tenggara berada di bawah kendali mutlak Indonesia',
                'b'     => 'Mengubah batas wilayah darat Indonesia dengan negara tetangga berdasarkan garis pantai kolonial',
                'c'     => 'Menjadikan laut di antara pulau-pulau sebagai unsur penghubung yang menyatukan wilayah darat, laut, dan udara dalam satu kesatuan utuh',
                'd'     => 'Menutup seluruh perairan Nusantara dari hak lintas damai kapal niaga asing',
                'e'     => 'Menghapus kewajiban Indonesia berunding mengenai batas landas kontinen dengan negara tetangga',
                'exp'   => 'Deklarasi Djuanda melahirkan konsep **Negara Kepulauan (*Archipelagic State*)** yang memandang laut bukan sebagai pemisah antar-pulau, melainkan **penghubung** yang menyatukan darat, laut, dan ruang udara sebagai satu kesatuan wilayah NKRI.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Zona Ekonomi Eksklusif (UNCLOS 1982)',
                'q'     => 'Ketika kapal penangkap ikan berbendera asing melakukan eksploitasi ikan secara ilegal pada jarak 170 mil laut dari garis pangkal kepulauan Indonesia di Laut Natuna Utara, landasan hukum internasional yang memberikan **hak berdaulat** kepada Indonesia untuk menindak tegas adalah...',
                'a'     => 'Ketentuan Zona Ekonomi Eksklusif (ZEE) sejauh 200 mil laut dalam UNCLOS 1982 dan UU No. 5 Tahun 1983',
                'b'     => 'Ketentuan Laut Teritorial sejauh 12 mil laut yang melarang seluruh kapal asing melintas',
                'c'     => 'Asas kebebasan laut lepas yang menyerahkan penegakan hukum kepada negara bendera kapal',
                'd'     => 'Perjanjian bilateral perbatasan darat antarnegara di kawasan ASEAN',
                'e'     => 'Klaim sepihak tanpa dasar konvensi hukum laut internasional',
                'exp'   => 'Pada jarak hingga **200 mil laut** dari garis pangkal, Indonesia memiliki **hak berdaulat (*sovereign rights*)** dalam ZEE untuk mengeksplorasi, mengeksploitasi, mengonservasi, dan mengelola sumber daya alam hayati maupun nonhayati sesuai UNCLOS 1982 dan UU No. 5 Tahun 1983.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-003', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Ketahanan Nasional (Astagatra)',
                'q'     => 'Dalam konsepsi Ketahanan Nasional Indonesia, ketimpangan distribusi pangan antarwilayah dan tingginya ketergantungan impor komoditas strategis termasuk kelemahan yang harus diperkuat melalui interaksi **Trigatra** dan **Pancagatra**, khususnya antara gatra...',
                'a'     => 'Demografi dengan batas ruang udara nasional semata',
                'b'     => 'Ideologi dengan sejarah kerajaan kuno Nusantara',
                'c'     => 'Geografi dengan sistem kepartaian di parlemen',
                'd'     => 'Pertahanan bersenjata dengan kesusastraan daerah',
                'e'     => 'Sumber kekayaan alam (Trigatra) dengan gatra ekonomi dan sosial budaya (Pancagatra)',
                'exp'   => '**Astagatra** terdiri atas **Trigatra** (aspek alamiah: geografi, demografi, sumber kekayaan alam) dan **Pancagatra** (aspek sosial: ideologi, politik, ekonomi, sosial budaya, pertahanan keamanan). Kemandirian pangan merupakan sinergi pengelolaan **sumber kekayaan alam** dengan tata kelola **ekonomi** dan pola konsumsi **sosial budaya**.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-004', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Penataan Wilayah Perbatasan Darat',
                'q'     => 'Pembangunan **Pos Lintas Batas Negara (PLBN)** modern beserta pasar rakyat dan akses jalan logistik di perbatasan Kalimantan, Papua, dan Nusa Tenggara Timur merupakan implementasi Wawasan Nusantara yang bertujuan...',
                'a'     => 'Memindahkan pusat pemerintahan nasional ke seluruh titik perbatasan darat',
                'b'     => 'Mengubah wajah perbatasan dari halaman belakang menjadi beranda depan negara guna memperkuat kedaulatan dan kesejahteraan warga',
                'c'     => 'Menghentikan seluruh interaksi ekonomi lintas batas masyarakat lokal secara permanen',
                'd'     => 'Mengurangi kewenangan pemerintah daerah dalam pelayanan publik dasar',
                'e'     => 'Menjadikan wilayah perbatasan sebagai zona tertutup bagi kegiatan perdagangan',
                'exp'   => 'Paradigma **membangun dari pinggiran** menempatkan perbatasan sebagai **beranda depan NKRI** sehingga warga perbatasan merasakan kehadiran negara, pemerataan ekonomi, dan rasa kebangsaan yang kokoh.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-005', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Alur Laut Kepulauan Indonesia (ALKI)',
                'q'     => 'Penetapan **Alur Laut Kepulauan Indonesia (ALKI I, II, dan III)** menunjukkan sikap geopolitik Indonesia yang bijaksana karena berhasil menyeimbangkan antara...',
                'a'     => 'Kepentingan industri perikanan asing dengan penghapusan bea cukai nasional',
                'b'     => 'Pembukaan pangkalan militer asing dengan pengurangan patroli maritim',
                'c'     => 'Privatisasi pelabuhan strategis dengan penutupan jalur pelayaran domestik',
                'd'     => 'Penghormatan terhadap hak lintas pelayaran internasional dengan penjagaan kedaulatan dan keamanan perairan nasional',
                'e'     => 'Penyerahan yurisdiksi hukum maritim kepada mahkamah internasional secara permanen',
                'exp'   => 'Melalui penetapan **ALKI**, Indonesia memenuhi kewajiban UNCLOS 1982 terkait hak lintas alur laut kepulauan internasional secara tertib dan terawasi tanpa mengorbankan kedaulatan serta keamanan maritim nasional.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK7-006', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Wawasan Nusantara & Integrasi Maritim',
                'q'     => 'Program **Tol Laut** yang menghubungkan pelabuhan utama di barat Indonesia dengan pelabuhan pengumpan di kawasan timur secara langsung memperkuat Wawasan Nusantara pada dimensi kesatuan ekonomi karena...',
                'a'     => 'Menurunkan disparitas harga kebutuhan pokok antarwilayah sehingga keadilan ekonomi dirasakan merata di seluruh kepulauan',
                'b'     => 'Mewajibkan seluruh distribusi logistik darat di Pulau Jawa dihentikan',
                'c'     => 'Mengganti seluruh fungsi pemerintahan daerah di kawasan kepulauan',
                'd'     => 'Menghapus kewajiban standar keselamatan pelayaran niaga nasional',
                'e'     => 'Memusatkan seluruh kegiatan ekspor nasional hanya di satu pelabuhan',
                'exp'   => 'Konektivitas maritim lewat **Tol Laut** menekan biaya logistik dan **disparitas harga** antar-pulau, memperkokoh Indonesia sebagai satu kesatuan ekonomi yang berkeadilan.',
            ],

            // === INTEGRITAS (6 soal) — Bebas Pungli & Zona Integritas WBK/WBBM ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-007', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Zona Integritas Menuju WBK/WBBM',
                'q'     => 'Sebuah unit pelayanan pemerintah telah menyandang predikat **Wilayah Bebas dari Korupsi (WBK)** dan kini menargetkan predikat **Wilayah Birokrasi Bersih dan Melayani (WBBM)**. Persyaratan pembeda utama yang harus dibuktikan unit tersebut adalah...',
                'a'     => 'Menambah jumlah baliho kampanye antikorupsi di seluruh lorong kantor',
                'b'     => 'Konsistensi pencegahan korupsi yang terinternalisasi dibarengi peningkatan kualitas pelayanan publik yang nyata dan terukur kepuasannya',
                'c'     => 'Menghapus seluruh kanal pengaduan masyarakat agar indeks keluhan menjadi nol',
                'd'     => 'Membatasi jumlah layanan harian agar beban kerja pegawai berkurang drastis',
                'e'     => 'Mengganti seluruh pegawai senior dengan tenaga kontrak baru setiap tahun',
                'exp'   => 'Sesuai PermenPANRB tentang Zona Integritas, **WBBM** merupakan tingkatan lebih tinggi dari WBK yang menuntut bukan hanya birokrasi bersih dari korupsi, melainkan juga **kualitas pelayanan publik prima** yang berdampak langsung dan dirasakan masyarakat.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-008', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Pencegahan Pungutan Liar',
                'q'     => 'Di sebuah kantor pengujian kendaraan bermotor, ditemukan praktik pemberian "uang pelicin" melalui calo agar kendaraan yang tidak laik jalan tetap diluluskan. Upaya struktural paling efektif untuk memutus mata rantai pungli tersebut adalah...',
                'a'     => 'Mengimbau masyarakat secara lisan agar tidak membawa uang tunai ke kantor',
                'b'     => 'Memindahkan petugas loket ke ruangan tertutup yang tidak terlihat pengunjung',
                'c'     => 'Memberikan toleransi bagi kendaraan milik kenalan pejabat setempat',
                'd'     => 'Menerapkan pendaftaran daring, pembayaran nontunai langsung ke kas daerah, transparansi hasil uji otomatis, serta pengawasan ketat dan sanksi tegas',
                'e'     => 'Menyerahkan seluruh proses pengujian kepada asosiasi bengkel tanpa pengawasan',
                'exp'   => 'Pemberantasan pungli paling efektif dilakukan secara **sistemik**: digitalisasi layanan, **pembayaran nontunai (*cashless*)**, minimalisasi tatap muka transaksional, transparansi hasil uji, dan penegakan sanksi tegas.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-009', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Pengendalian Gratifikasi (UU Tipikor)',
                'q'     => 'Seorang ketua tim evaluasi tender menerima parsel mewah dari salah satu penyedia barang yang diantar ke rumahnya saat ia sedang dinas luar kota. Agar tetap menjaga integritas dan terhindar dari pidana gratifikasi sesuai Pasal 12B UU Tipikor, tindakan wajib yang harus dilakukan adalah...',
                'a'     => 'Membagikan isi parsel kepada seluruh staf kantor agar tidak dinikmati sendiri',
                'b'     => 'Menyimpan parsel tersebut di gudang rumah hingga proses tender selesai',
                'c'     => 'Menyumbangkannya secara diam-diam tanpa membuat berita acara pelaporan',
                'd'     => 'Menganggapnya sebagai hadiah hari raya biasa karena tidak ada janji tertulis',
                'e'     => 'Segera melaporkan penerimaan gratifikasi tersebut kepada Unit Pengendalian Gratifikasi (UPG) atau KPK paling lambat 30 hari kerja sejak diterima',
                'exp'   => 'Gratifikasi yang berhubungan dengan jabatan dan berlawanan dengan kewajiban dianggap suap kecuali penerima **melaporkannya ke KPK** (atau melalui UPG instansi) paling lambat **30 hari kerja** sejak tanggal diterima.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-010', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Pengelolaan Benturan Kepentingan',
                'q'     => 'Anda ditunjuk sebagai anggota panitia seleksi pengadaan jasa konsultansi IT. Saat membuka dokumen penawaran, Anda mengetahui bahwa direktur salah satu perusahaan peserta adalah kakak kandung Anda. Tindakan yang paling mencerminkan integritas ASN adalah...',
                'a'     => 'Menyampaikan deklarasi benturan kepentingan secara tertulis kepada pimpinan dan mengundurkan diri dari kepanitiaan tersebut',
                'b'     => 'Tetap menjadi panitia namun berjanji dalam hati akan menilai secara objektif',
                'c'     => 'Memberikan nilai rendah secara sengaja kepada perusahaan kakak agar tidak dicurigai',
                'd'     => 'Meminta kakak menggunakan nama perusahaan lain agar hubungan keluarga tidak terlacak',
                'e'     => 'Merahasiakan hubungan keluarga tersebut selama tidak ada peserta lain yang protes',
                'exp'   => 'Penanganan **benturan kepentingan (*conflict of interest*)** yang berintegritas mengharuskan keterbukaan (**deklarasi tertulis**) dan penarikan diri (*recusal*) dari proses pengambilan keputusan agar objektivitas dan kepercayaan publik terjaga.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-011', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Whistleblowing System (WBS)',
                'q'     => 'Keberadaan **Whistleblowing System (WBS)** dalam pembangunan Zona Integritas sangat krusial bagi terciptanya birokrasi bersih karena sistem ini berfungsi untuk...',
                'a'     => 'Menyebarkan rumor internal kantor secara terbuka di media sosial',
                'b'     => 'Menggantikan fungsi pengadilan tindak pidana korupsi secara penuh',
                'c'     => 'Menyediakan kanal pelaporan pelanggaran yang aman, rahasia, dan terlindungi bagi pelapor sehingga penyimpangan dapat dideteksi serta ditindaklanjuti sejak dini',
                'd'     => 'Menilai kehadiran apel pagi pegawai setiap hari Senin',
                'e'     => 'Mempercepat promosi jabatan bagi pelapor tanpa melalui uji kompetensi',
                'exp'   => '**Whistleblowing System** menjamin kerahasiaan dan perlindungan pelapor (*whistleblower*) agar pegawai maupun publik berani melaporkan dugaan kecurangan atau pungli secara bertanggung jawab.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK7-012', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Akuntabilitas Anggaran Perjalanan Dinas',
                'q'     => 'Setelah melaksanakan perjalanan dinas luar kota, seorang rekan menyarankan agar Anda menggunakan kuitansi hotel bernilai lebih tinggi dari tarif sebenarnya (*mark-up*) dengan alasan pagu anggaran masih tersisa. Sikap berintegritas yang harus Anda ambil adalah...',
                'a'     => 'Mengikuti sarannya karena pagu anggaran memang sudah disahkan dalam DIPA',
                'b'     => 'Menolak tegas dan mempertanggungjawabkan biaya perjalanan dinas secara riil (*at cost*) sesuai bukti transaksi asli yang sah',
                'c'     => 'Menyetujui sebagian selisihnya lalu memasukkannya ke kas arisan bidang',
                'd'     => 'Meminta bendahara menandatangani kuitansi fiktif tersebut agar tanggung jawab terbagi',
                'e'     => 'Menggunakan kuitansi fiktif sekali saja lalu mengembalikannya jika ada pemeriksaan BPK',
                'exp'   => 'Pertanggungjawaban keuangan negara wajib mengikuti prinsip **at cost** (sesuai pengeluaran riil dan bukti sah). *Mark-up* kuitansi perjalanan dinas merupakan bentuk kecurangan (*fraud*) yang merugikan keuangan negara.',
            ],

            // === BELA NEGARA (6 soal) — Era AI & Keamanan Data ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-013', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Keamanan Data & UU PDP No. 27/2022',
                'q'     => 'Sebagai wujud **bela negara nonfisik** di bidang kedaulatan digital, tindakan ASN yang paling selaras dengan Undang-Undang Pelindungan Data Pribadi (UU No. 27 Tahun 2022) saat memanfaatkan aplikasi kecerdasan buatan (AI) generatif publik untuk menyusun laporan kerja adalah...',
                'a'     => 'Mengunggah seluruh berkas berisi NIK, alamat, dan rekam medis warga agar ringkasan AI lebih akurat',
                'b'     => 'Menyimpan kata sandi aplikasi internal instansi di dalam riwayat obrolan AI publik',
                'c'     => 'Membagikan akun AI berbayar milik instansi kepada pihak luar kantor',
                'd'     => 'Tidak memasukkan data pribadi warga maupun dokumen rahasia negara ke layanan AI publik, melainkan hanya mengolah kerangka umum yang teranonimisasi serta memverifikasi keluarannya',
                'e'     => 'Menolak seluruh pemanfaatan teknologi digital dan kembali ke pencatatan manual sepenuhnya',
                'exp'   => 'Menjaga kerahasiaan **data pribadi warga** dan informasi negara dari kebocoran ke server pihak ketiga merupakan wujud konkret **bela negara siber** dan kepatuhan terhadap **UU No. 27 Tahun 2022 (UU PDP)**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-014', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Menghadapi Ancaman Deepfake & Disinformasi',
                'q'     => 'Menjelang agenda strategis nasional, beredar video rekayasa AI (*deepfake*) yang seolah-olah menampilkan pejabat negara menyampaikan kebijakan kontroversial sehingga memicu kepanikan publik. Peran ASN dalam bela negara menghadapi ancaman perang informasi tersebut adalah...',
                'a'     => 'Tidak ikut menyebarkan konten belum terverifikasi, melaporkan tautan manipulatif ke kanal resmi/Komdigi, serta membantu mengedukasi masyarakat melalui rujukan sumber resmi',
                'b'     => 'Meneruskan video tersebut ke grup warga dengan tambahan catatan agar warga menilai sendiri',
                'c'     => 'Membuat video tandingan berbasis *deepfake* serupa untuk membalas pembuat konten',
                'd'     => 'Membiarkan video beredar luas karena klarifikasi hanya tugas kepolisian siber',
                'e'     => 'Menghapus seluruh akun media sosial resmi instansi agar tidak diserang komentar warganet',
                'exp'   => 'Disinformasi berbasis *deepfake* merupakan **ancaman nirmiliter** yang dapat mengganggu stabilitas nasional. Bela negara ASN dilakukan dengan menahan penyebaran hoaks, melaporkannya ke otoritas berwenang, dan memperkuat literasi publik dari sumber resmi.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-015', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Pertahanan Siber Infrastruktur Vital',
                'q'     => 'Serangan *ransomware* terhadap pusat data layanan publik dapat melumpuhkan administrasi kependudukan, kesehatan, hingga keimigrasian. Kesiapsiagaan bela negara yang paling tepat dibangun oleh setiap unit kerja pemerintah adalah...',
                'a'     => 'Mematikan seluruh jaringan internet kantor selama jam pelayanan publik',
                'b'     => 'Membayar tebusan kepada peretas secara diam-diam agar data segera kembali',
                'c'     => 'Menerapkan keamanan siber berlapis (autentikasi ganda, pencadangan data terisolasi, pembaruan sistem berkala) dan koordinasi cepat dengan CSIRT/BSSN',
                'd'     => 'Menyalahkan vendor jaringan tanpa menyusun rencana pemulihan bencana (*disaster recovery plan*)',
                'e'     => 'Menggunakan satu kata sandi bersama bagi seluruh operator demi kemudahan akses',
                'exp'   => 'Ketahanan siber layanan publik menuntut **kesiapsiagaan preventif** (MFA, *backup* terenkripsi/terisolasi, *patching*) dan koordinasi respons insiden bersama **CSIRT/BSSN**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-016', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Dasar Konstitusional & UU PSDN',
                'q'     => 'Pasal 27 ayat (3) UUD NRI Tahun 1945 menegaskan bahwa *"Setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara."* Dalam konteks pengabdian ASN di era transformasi digital, nilai dasar bela negara **kemampuan awal bela negara** diwujudkan melalui...',
                'a'     => 'Kewajiban seluruh ASN meninggalkan tugas pelayanan publik untuk bertugas di garis depan militer',
                'b'     => 'Penguasaan senjata api pribadi oleh setiap pegawai pemerintahan',
                'c'     => 'Pembatasan akses informasi publik bagi warga di wilayah terpencil',
                'd'     => 'Penolakan terhadap seluruh kerja sama riset teknologi internasional',
                'e'     => 'Kesiapan fisik, mental, etika, serta kecakapan literasi digital dan keamanan informasi untuk melindungi keberlangsungan layanan negara',
                'exp'   => '**Kemampuan awal bela negara** tidak terbatas pada aspek fisik/militer, melainkan mencakup kesiapan psikis, integritas, dan **kecakapan profesional/digital** sesuai profesi masing-masing dalam menjaga kedaulatan negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-017', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Rekayasa Sosial (Phishing) di Instansi',
                'q'     => 'Anda menerima surel yang tampak seperti berasal dari bagian kepegawaian berisi tautan pemutakhiran data gaji dengan batas waktu 1 jam, namun alamat domain pengirim tampak janggal. Tindakan yang mencerminkan kesadaran bela negara bidang keamanan informasi adalah...',
                'a'     => 'Segera mengeklik tautan dan mengisi NIP serta kata sandi agar gaji tidak tertunda',
                'b'     => 'Tidak mengeklik tautan, memverifikasi keaslian informasi langsung ke bagian kepegawaian melalui kanal resmi, dan melaporkan surel *phishing* tersebut ke tim TI/CSIRT instansi',
                'c'     => 'Meneruskan surel tersebut kepada seluruh rekan kerja agar mereka ikut memeriksa tautannya',
                'd'     => 'Membalas surel tersebut dengan menanyakan identitas pengirimnya secara langsung',
                'e'     => 'Mengunduh lampirannya di komputer kantor untuk memastikan isinya aman',
                'exp'   => 'Serangan *phishing* memanfaatkan kepanikan (*urgency*). Sikap waspada dengan **tidak mengeklik tautan mencurigakan**, memverifikasi via kanal resmi, dan melapor ke tim keamanan TI melindungi jaringan instansi dari peretasan.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK7-018', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Kedaulatan Digital & Produk Teknologi Nasional',
                'q'     => 'Pemanfaatan perangkat lunak terbuka (*open-source*) yang diaudit keamanannya serta dukungan terhadap pengembangan talenta dan inovasi teknologi karya anak bangsa di lingkungan pemerintahan mencerminkan nilai bela negara terutama aspek...',
                'a'     => 'Isolasi total dari perkembangan ilmu pengetahuan dunia',
                'b'     => 'Penghapusan standar kualitas keamanan sistem informasi',
                'c'     => 'Sentralisasi anggaran belanja perangkat keras pada satu pemasok asing',
                'd'     => 'Cinta tanah air dan kemandirian bangsa guna mengurangi kerentanan ketergantungan teknologi strategis',
                'e'     => 'Pengurangan transparansi pengadaan barang dan jasa pemerintah',
                'exp'   => 'Mendorong kemandirian teknologi nasional dan mengurangi ketergantungan pada sistem tertutup asing mencerminkan **cinta tanah air** sekaligus memperkuat **kemandirian serta ketahanan nasional** di era digital.',
            ],

            // === PILAR NEGARA (6 soal) — Nilai Praksis Sila 1–5 dalam Kebijakan Sosial ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-019', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — Nilai Praksis Sila Ke-1 Pancasila',
                'q'     => 'Pemerintah daerah menyediakan ruang laktasi sekaligus fasilitas ruang ibadah yang bersih di pusat layanan publik terpadu serta menjamin kelancaran perayaan hari besar seluruh agama yang diakui. Kebijakan sosial tersebut merupakan aktualisasi **nilai praksis Sila Pertama Pancasila** karena...',
                'a'     => 'Menyeragamkan tata cara ibadah seluruh umat beragama di ruang publik',
                'b'     => 'Mengutamakan kepentingan satu kelompok mayoritas di atas kelompok lain',
                'c'     => 'Menjamin kebebasan beribadah dan menciptakan suasana saling menghormati antarumat beragama secara setara',
                'd'     => 'Menghapus peran pemuka agama dalam forum kerukunan masyarakat',
                'e'     => 'Memisahkan nilai moral ketuhanan dari etika pelayanan publik',
                'exp'   => '**Nilai praksis Sila ke-1** (Ketuhanan Yang Maha Esa) tercermin dalam kebijakan negara yang memfasilitasi hak beribadah setiap pemeluk agama dan merawat kerukunan tanpa diskriminasi (selaras Pasal 29 ayat (2) UUD 1945).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-020', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — Nilai Praksis Sila Ke-2 Pancasila',
                'q'     => 'Kebijakan pemerintah mewajibkan pembangunan jalur pemandu (*guiding block*), ram kursi roda, layanan juru bahasa isyarat di kantor pelayanan publik, serta kuota formasi khusus bagi penyandang disabilitas dalam seleksi ASN merupakan wujud nyata **nilai praksis Sila Kedua Pancasila** karena...',
                'a'     => 'Menekankan pertumbuhan industri konstruksi perkotaan semata',
                'b'     => 'Mengutamakan pertimbangan efisiensi anggaran di atas aksesibilitas warga',
                'c'     => 'Mengelompokkan warga negara ke dalam kelas pelayanan yang terpisah',
                'd'     => 'Mengganti prinsip meritokrasi dengan belas kasihan tanpa standar kompetensi',
                'e'     => 'Mengakui kesetaraan harkat dan martabat manusia serta melindungi hak asasi kelompok rentan secara beradab',
                'exp'   => '**Sila ke-2** (Kemanusiaan yang Adil dan Beradab) menuntut pengakuan persamaan derajat dan hak asasi setiap manusia, termasuk pemenuhan aksesibilitas dan kesempatan kerja yang setara bagi penyandang disabilitas.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-021', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Nilai Praksis Sila Ke-3 & NKRI',
                'q'     => 'Dalam penyelenggaraan otonomi daerah sesuai Pasal 18 UUD NRI Tahun 1945, pemerintah daerah berwenang membuat Peraturan Daerah (Perda) tentang pelestarian budaya lokal, namun Perda tersebut **tidak boleh** mendiskriminasi warga pendatang dari daerah lain. Prinsip ini mencerminkan harmonisasi antara...',
                'a'     => 'Penghargaan terhadap keragaman daerah dengan penguatan Persatuan Indonesia dalam bingkai NKRI',
                'b'     => 'Pembentukan negara bagian federal dengan penghapusan hukum nasional',
                'c'     => 'Dominasi pemerintah pusat dengan penghapusan kearifan lokal',
                'd'     => 'Kebebasan mutlak daerah dengan peniadaan pengawasan konstitusi',
                'e'     => 'Sentralisasi budaya tunggal dengan penolakan mobilitas penduduk',
                'exp'   => 'Otonomi daerah dalam **NKRI** dan **Sila ke-3** menghormati kekhasan daerah (*Bhinneka Tunggal Ika*), tetapi seluruh regulasi daerah tetap tunduk pada hukum nasional dan wajib menjaga persatuan tanpa diskriminasi antardaerah.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-022', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Nilai Praksis Sila Ke-4 Pancasila',
                'q'     => 'Sebelum menetapkan rencana penataan kawasan pasar tradisional, pemerintah kota menyelenggarakan forum **Musyawarah Perencanaan Pembangunan (Musrenbang)** yang melibatkan perwakilan pedagang, konsumen, akademisi, dan tokoh masyarakat hingga tercapai kesepakatan bersama. Praktik tersebut mencerminkan nilai praksis **Sila Keempat Pancasila**, yaitu...',
                'a'     => 'Penyerahan keputusan publik sepenuhnya kepada pemodal terbesar',
                'b'     => 'Pengambilan kebijakan sepihak demi memangkas waktu pembahasan',
                'c'     => 'Pemaksaan kehendak mayoritas tanpa mendengarkan aspirasi warga terdampak',
                'd'     => 'Demokrasi partisipatif yang mengutamakan musyawarah mufakat dan tanggung jawab atas kepentingan bersama',
                'e'     => 'Penundaan seluruh pembangunan hingga tidak ada satu pun perbedaan pendapat',
                'exp'   => '**Sila ke-4** menekankan pengambilan keputusan publik melalui **musyawarah untuk mufakat** secara partisipatif, rasional, dan bertanggung jawab demi kepentingan rakyat banyak.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-023', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Nilai Praksis Sila Ke-5 & Pasal 34 UUD 1945',
                'q'     => 'Penyelenggaraan **Jaminan Kesehatan Nasional (JKN)** dengan skema Penerima Bantuan Iuran (PBI) bagi fakir miskin dan orang tidak mampu, disertai pemutakhiran Data Terpadu Kesejahteraan Sosial (DTKS) secara berkala, merupakan implementasi konkret **Sila Kelima Pancasila** dan **Pasal 34 UUD NRI Tahun 1945** karena...',
                'a'     => 'Menghapus peran rumah sakit swasta dalam pelayanan kesehatan nasional',
                'b'     => 'Mewujudkan jaminan sosial yang berkeadilan agar negara hadir melindungi warga kurang mampu secara tepat sasaran',
                'c'     => 'Memberikan subsidi terbesar kepada kelompok berpenghasilan tinggi',
                'd'     => 'Menghilangkan kewajiban gotong royong peserta mampu dalam sistem jaminan sosial',
                'e'     => 'Menyerahkan pembiayaan kesehatan warga miskin sepenuhnya kepada mekanisme pasar bebas',
                'exp'   => 'Pasal 34 ayat (1) dan (2) UUD 1945 mengamanatkan negara memelihara fakir miskin dan mengembangkan sistem jaminan sosial; pemutakhiran DTKS menjamin subsidi **tepat sasaran** sesuai **Sila ke-5 (Keadilan Sosial)**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK7-024', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — Hierarki Nilai Pancasila (Dasar, Instrumental, Praksis)',
                'q'     => 'Dalam kajian ketatanegaraan, perbedaan mendasar antara **nilai instrumental** dan **nilai praksis** Pancasila terletak pada...',
                'a'     => 'Nilai instrumental bersifat tetap selamanya, sedangkan nilai dasar berubah setiap lima tahun',
                'b'     => 'Nilai praksis hanya berlaku bagi pejabat legislatif, sedangkan nilai instrumental bagi masyarakat umum',
                'c'     => 'Nilai instrumental berupa penjabaran dalam norma hukum/kebijakan (seperti UUD, UU, PP), sedangkan nilai praksis adalah realisasi nyata dalam perilaku dan tindakan sehari-hari',
                'd'     => 'Nilai instrumental berasal dari budaya asing, sedangkan nilai praksis berasal dari hukum adat semata',
                'e'     => 'Nilai praksis selalu bertentangan dengan nilai instrumental karena bersifat fleksibel',
                'exp'   => '**Nilai dasar** (lima sila) bersifat universal/tetap; **nilai instrumental** adalah penjabaran ke dalam peraturan perundang-undangan dan kebijakan; **nilai praksis** adalah perwujudan konkretnya dalam tindakan nyata sehari-hari.',
            ],

            // === BAHASA NEGARA (6 soal) — Serapan, Daftar Pustaka, Kalimat Baku EYD V ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-025', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Penulisan Kata Serapan Baku (EYD V & KBBI)',
                'q'     => 'Kelompok kata serapan yang **seluruhnya ditulis baku** sesuai kaidah EYD V dan KBBI adalah...',
                'a'     => 'risiko, sistem, praktik, apotek, analisis',
                'b'     => 'resiko, sistim, praktek, apotik, analisa',
                'c'     => 'risiko, sistem, praktek, apotek, analisis',
                'd'     => 'resiko, sistem, praktik, apotek, analisa',
                'e'     => 'risiko, sistim, praktik, apotik, analisis',
                'exp'   => 'Bentuk baku dalam KBBI dan EYD V adalah **risiko** (bukan *resiko*), **sistem** (bukan *sistim*), **praktik** (bukan *praktek*), **apotek** (bukan *apotik*), dan **analisis** (bukan *analisa*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-026', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Penulisan Daftar Pustaka (EYD V)',
                'q'     => 'Berdasarkan kaidah penulisan daftar pustaka berstandar bahasa Indonesia (EYD V), penulisan rujukan buku karya **Hendra Wijaya** terbitan tahun **2024** berjudul *Tata Kelola Pemerintahan Digital* oleh penerbit **Pustaka Nusantara** di **Jakarta** yang paling **tepat** adalah...',
                'a'     => 'Hendra Wijaya. 2024. *Tata Kelola Pemerintahan Digital*. Jakarta: Pustaka Nusantara.',
                'b'     => 'Wijaya, Hendra, 2024, "Tata Kelola Pemerintahan Digital", Jakarta; Pustaka Nusantara.',
                'c'     => 'Wijaya. Hendra. (2024). Tata Kelola Pemerintahan Digital. Pustaka Nusantara: Jakarta.',
                'd'     => 'Wijaya, Hendra. 2024. *Tata Kelola Pemerintahan Digital*. Jakarta: Pustaka Nusantara.',
                'e'     => 'Wijaya, Hendra: 2024. *Tata Kelola Pemerintahan Digital*. Jakarta, Pustaka Nusantara.',
                'exp'   => 'Urutan baku daftar pustaka EYD V: **Nama belakang, Nama depan. Tahun terbit. *Judul buku (cetak miring)*. Kota terbit: Nama penerbit.** Dengan tanda titik pemisah antarunsur dan tanda titik dua setelah kota terbit.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-027', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Kalimat Baku & Efektif Naskah Dinas',
                'q'     => 'Manakah di antara kalimat berikut yang paling **baku dan efektif** untuk digunakan dalam surat dinas pemerintahan?',
                'a'     => 'Bagi seluruh pegawai-pegawai yang mana belum mengumpulkan laporan kinerja diharap segera mengumpulkannya.',
                'b'     => 'Seluruh pegawai yang belum menyerahkan laporan kinerja diharapkan segera mengirimkannya paling lambat Jumat, 15 Agustus 2025.',
                'c'     => 'Untuk menyingkat waktu, maka rapat koordinasi ini kita langsung mulai sekarang juga.',
                'd'     => 'Dalam rapat tersebut membahas tentang peningkatan kualitas layanan publik yang sangat efektif sekali.',
                'e'     => 'Atas perhatiannya Bapak/Ibu sekalian, kami mengucapkan banyak terima kasih yang sebesar-besarnya.',
                'exp'   => 'Opsi B memenuhi kejelasan subjek-predikat, hemat kata, dan baku. Opsi A pleonastis (*seluruh pegawai-pegawai*, *yang mana*, *bagi* di awal subjek); C mengandung *maka* setelah *untuk* dan tidak baku (*menyingkat waktu*); D kehilangan subjek (*dalam rapat... membahas tentang*) serta pleonasme (*sangat efektif sekali*); E salah pronomina (*perhatiannya* untuk sapaan langsung) dan pleonastis.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-028', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Penulisan Gelar Akademik & Singkatan (EYD V)',
                'q'     => 'Penulisan nama lengkap beserta gelar akademik dan sapaan pada dokumen resmi yang **paling sesuai** dengan kaidah EYD V adalah...',
                'a'     => 'Dr. Ir. Ratna Kumala M.Si.',
                'b'     => 'Dr, Ir. Ratna Kumala, M.Si',
                'c'     => 'Dr. Ir. Ratna Kumala, M.Si..',
                'd'     => 'DR. Ir. Ratna Kumala, M.Si.',
                'e'     => 'Dr. Ir. Ratna Kumala, M.Si.',
                'exp'   => 'Menurut EYD V: singkatan gelar doktor adalah **Dr.** (bukan DR.), setiap singkatan gelar diakhiri titik, tanda koma memisahkan nama dan gelar di belakang nama, dan penulisan **M.Si.** diakhiri satu titik saja.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-029', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Kata Depan & Imbuhan (di-/ke-)',
                'q'     => 'Perhatikan kalimat berikut: *"Dokumen hasil audit internal telah (1) **diarsipkan** (2) **di ruang** penyimpanan khusus dan akan (3) **diserahkan** (4) **kepada** pimpinan (5) **di mana** rapat evaluasi berlangsung."* Bagian bernomor yang penggunaannya **tidak baku** dalam bahasa Indonesia resmi adalah...',
                'a'     => '(1) diarsipkan',
                'b'     => '(2) di ruang',
                'c'     => '(5) di mana',
                'd'     => '(3) diserahkan',
                'e'     => '(4) kepada',
                'exp'   => 'Kata tanya **di mana** tidak baku digunakan sebagai kata penghubung (*konjungsi*) dalam kalimat berita resmi (terpengaruh bahasa Inggris *where*). Seharusnya diganti menjadi **tempat** (*"...pimpinan di tempat rapat evaluasi berlangsung"* atau *"...pada saat rapat evaluasi berlangsung"*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK7-030', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Penalaran Paragraf & Simpulan Teks',
                'q'     => 'Bacalah paragraf berikut dengan saksama! *"Integrasi satu data antarinstansi memungkinkan pemerintah memetakan wilayah rawan kemiskinan secara akurat hingga tingkat desa. Namun, keakuratan peta digital tidak akan berdampak nyata apabila validasi lapangan oleh aparat daerah masih lamban dan ego sektoral belum dihapuskan. Oleh karena itu, keberhasilan kebijakan berbasis data menuntut sinergi antara kecanggihan teknologi dan disiplin tata kelola kelembagaan."* **Simpulan utama** paragraf tersebut adalah...',
                'a'     => 'Teknologi satu data sudah cukup menyelesaikan kemiskinan tanpa validasi lapangan',
                'b'     => 'Aparat daerah tidak memerlukan peta digital karena validasi manual lebih cepat',
                'c'     => 'Ego sektoral antarinstansi mustahil dihilangkan di era digital',
                'd'     => 'Integrasi data hanya berguna bagi pemerintah pusat, bukan pemerintah desa',
                'e'     => 'Efektivitas kebijakan berbasis data bergantung pada perpaduan teknologi akurat dan tata kelola kolaboratif yang disiplin',
                'exp'   => 'Kalimat penutup (*"Oleh karena itu..."*) merangkum inti paragraf bahwa kecanggihan teknologi data harus dibarengi **validasi lapangan dan disiplin kolaborasi kelembagaan** agar kebijakan berdampak nyata.',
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
