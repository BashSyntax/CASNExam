<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket9TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 9 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme (Diplomasi Linggarjati)',
                'q'     => 'Meskipun **Perjanjian Linggarjati (1946–1947)** sempat menuai penolakan keras dari sebagian faksi politik dalam negeri karena wilayah *de facto* Republik Indonesia hanya diakui atas Jawa, Madura, dan Sumatra, kabinet Sutan Sjahrir tetap menempuh jalur tersebut. Penalaran strategis yang mendasari langkah diplomasi itu bagi perjuangan nasional adalah...',
                'a'     => 'Menyerahkan seluruh wilayah Kalimantan dan Indonesia Timur secara permanen kepada Belanda demi menghentikan perang',
                'b'     => 'Menghapus peran Tentara Keamanan Rakyat agar seluruh perjuangan hanya dilakukan melalui perundingan di Eropa',
                'c'     => 'Memperoleh pengakuan *de facto* internasional sebagai pijakan hukum agar Indonesia diakui sebagai subjek perundingan yang setara dan membuka ruang dukungan dunia',
                'd'     => 'Membentuk pemerintahan kolonial bersama agar Indonesia memperoleh pinjaman jangka panjang dari pemerintah Belanda',
                'e'     => 'Menunda proklamasi kemerdekaan sampai struktur negara federal selesai disusun oleh komisi internasional',
                'exp'   => 'Perjanjian Linggarjati merupakan **strategi diplomasi bertahap**: pengakuan *de facto* dari Belanda menjadi modal legal dan politik di forum internasional untuk menggalang pengakuan *de jure* dari negara-negara lain.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Perjanjian Renville & Garis Van Mook',
                'q'     => 'Dampak paling krusial dari ditandatanganinya **Perjanjian Renville (1948)** terhadap posisi wilayah Republik Indonesia sekaligus dinamika perjuangan nasional adalah...',
                'a'     => 'Wilayah Republik menyempit di balik Garis Van Mook dan pasukan TNI dari kantong gerilya harus hijrah, namun perjuangan Indonesia mulai berada di bawah pengawasan PBB melalui KTN',
                'b'     => 'Belanda segera mengakui kedaulatan penuh Republik Indonesia Serikat atas seluruh bekas wilayah Hindia Belanda termasuk Irian Barat',
                'c'     => 'Ibu kota Republik Indonesia langsung dipindahkan dari Yogyakarta ke Bukittinggi melalui mandat resmi Dewan Keamanan PBB',
                'd'     => 'Seluruh negara bagian bentukan Belanda di luar Jawa langsung membubarkan diri dan bergabung kembali dengan NKRI pada tahun 1948',
                'e'     => 'Tentara Belanda ditarik seluruhnya dari Nusantara dalam waktu tiga puluh hari setelah perjanjian ditandatangani',
                'exp'   => 'Secara teritorial **Perjanjian Renville** sangat merugikan (wilayah RI menyempit di balik Garis Van Mook dan memicu hijrah Divisi Siliwangi), tetapi secara diplomatik mengukuhkan keterlibatan PBB (KTN/UNCI) yang kelak menekan Belanda.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-003', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Pernyataan Roem-Royen',
                'q'     => 'Kesepakatan **Roem-Royen (7 Mei 1949)** menjadi titik balik penting pasca-Agresi Militer Belanda II karena berhasil memulihkan legitimasi politik Republik Indonesia melalui ketentuan utama berupa...',
                'a'     => 'Penghapusan seluruh utang Hindia Belanda dan penyerahan langsung wilayah Irian Barat kepada pemerintahan darurat',
                'b'     => 'Pembentukan tentara gabungan permanen Indonesia–Belanda untuk menjaga keamanan di seluruh kawasan Asia Tenggara',
                'c'     => 'Penetapan batas wilayah laut teritorial Indonesia sejauh 12 mil laut sesuai hukum laut internasional',
                'd'     => 'Pengembalian pemerintahan Republik Indonesia ke Yogyakarta serta kesepakatan menyelenggarakan Konferensi Meja Bundar secara cepat',
                'e'     => 'Pembubaran PDRI di Sumatra sebelum pimpinan Republik dibebaskan dari pengasingan di Bangka',
                'exp'   => 'Pernyataan **Roem-Royen** menyepakati penghentian tembak-menembak, **pengembalian pemerintah RI ke Yogyakarta** (dari pengasingan Bangka), dan kesiapan menggelar **KMB** di Den Haag.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-004', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — KMB & Mosi Integral Natsir',
                'q'     => 'Hasil **Konferensi Meja Bundar (KMB) 1949** melahirkan Republik Indonesia Serikat (RIS) dengan sejumlah kompromi berat, seperti pengambilalihan utang dan penundaan status Irian Barat. Namun kurang dari setahun kemudian, rakyat di berbagai negara bagian menuntut kembali ke NKRI pada 17 Agustus 1950. Fenomena ini menunjukkan bahwa...',
                'a'     => 'Struktur negara federal gagal semata-mata karena tidak adanya dukungan finansial dari luar negeri',
                'b'     => 'Masyarakat daerah menolak prinsip otonomi daerah dalam bentuk apa pun di bawah sistem republik',
                'c'     => 'Hasil KMB dibatalkan sepihak melalui operasi militer terbuka di seluruh negara bagian RIS',
                'd'     => 'Bentuk negara serikat bertentangan dengan hukum internasional sehingga dilarang oleh Perserikatan Bangsa-Bangsa',
                'e'     => 'Kesadaran nasionalisme kesatuan bangsa jauh lebih kuat daripada skema politik pecah belah (*divide et impera*) yang tercermin dalam negara bagian buatan kolonial',
                'exp'   => 'Kembalinya RIS ke **NKRI (17 Agustus 1950)** melalui **Mosi Integral Mohammad Natsir** membuktikan daya rekat nasionalisme kebangsaan yang menolak fragmentasi politik warisan kolonial.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-005', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Sinergi Perjuangan Fisik dan Diplomasi',
                'q'     => 'Dalam sejarah mempertahankan kemerdekaan (1945–1949), **Serangan Umum 1 Maret 1949** di Yogyakarta memiliki keterkaitan erat dengan perjuangan diplomasi Indonesia di luar negeri, yaitu...',
                'a'     => 'Membuktikan bahwa Republik Indonesia tidak membutuhkan bantuan forum internasional untuk merdeka',
                'b'     => 'Mematahkan propaganda Belanda di PBB bahwa RI dan TNI sudah hancur, sehingga memperkuat posisi tawar delegasi diplomasi Indonesia',
                'c'     => 'Memaksa Belanda menandatangani pengakuan kedaulatan langsung di Yogyakarta pada hari yang sama',
                'd'     => 'Mengalihkan seluruh kendali pemerintahan sipil ke tangan komando militer secara permanen',
                'e'     => 'Mengakhiri seluruh perundingan dengan Belanda dan menutup perwakilan diplomatik Indonesia di luar negeri',
                'exp'   => 'Serangan Umum 1 Maret 1949 membuktikan kepada dunia (melalui siaran radio hingga PBB) bahwa **RI dan TNI masih eksis**, sehingga mengubah peta tekanan diplomatik terhadap Belanda.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK9-006', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Persatuan di Tengah Polarisasi Pemilu',
                'q'     => 'Menjelang pemungutan suara pemilu, polarisasi berbasis identitas suku dan daerah mulai memanas di media sosial warga binaan sebuah kecamatan. Sebagai ASN yang menjiwai nasionalisme Pancasila, langkah paling konstruktif untuk meredam perpecahan tanpa melanggar netralitas adalah...',
                'a'     => 'Menyampaikan dukungan terbuka kepada calon yang dianggap paling nasionalis agar warga tidak salah pilih',
                'b'     => 'Melarang seluruh warga mendiskusikan isu politik di ruang publik selama masa kampanye',
                'c'     => 'Memfasilitasi literasi demokrasi yang netral bersama tokoh lintas elemen guna menekankan bahwa perbedaan pilihan politik tidak boleh mengoyak persaudaraan kebangsaan',
                'd'     => 'Membiarkan konflik opini di media sosial karena kebebasan berekspresi tidak dapat disentuh edukasi publik',
                'e'     => 'Menghapus akun media sosial warga yang berbeda pandangan dengan kebijakan pemerintah daerah',
                'exp'   => 'Nasionalisme ASN dalam kontestasi demokrasi diwujudkan dengan menjaga **netralitas penuh** sekaligus aktif merawat kohesi sosial dan edukasi anti-polarisasi lintas kelompok.',
            ],

            // === INTEGRITAS (6 soal) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-007', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Integritas (Anti-Nepotisme Rekrutmen)',
                'q'     => 'Anda ditunjuk menjadi salah satu pewawancara seleksi tenaga kontrak profesional di instansi pemerintah. Pada hari pelaksanaan, Anda mendapati keponakan kandung Anda masuk daftar peserta di ruang wawancara Anda. Tindakan yang paling mencerminkan **integritas tinggi dan pencegahan konflik kepentingan** adalah...',
                'a'     => 'Tetap mewawancarainya dengan sikap lebih keras agar tidak dicurigai rekan panitia lain',
                'b'     => 'Tetap memberi nilai apa adanya tanpa memberi tahu ketua panitia karena merasa mampu bersikap objektif',
                'c'     => 'Meminta rekan pewawancara lain membantu menaikkan nilai keponakan agar tidak memalukan keluarga besar',
                'd'     => 'Membatalkan keikutsertaan keponakan secara sepihak tanpa dasar aturan seleksi yang sah',
                'e'     => 'Segera mendeklarasikan adanya hubungan kekerabatan kepada ketua panitia dan mengajukan pengunduran diri dari panel penilai peserta tersebut agar dialihkan ke pewawancara independen',
                'exp'   => 'Standar integritas anti-nepotisme mewajibkan **deklarasi konflik kepentingan (*conflict of interest disclosure*)** dan *recusal* (menarik diri dari penilaian) guna menjamin objektivitas sekaligus kepercayaan publik.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Integritas Digital & Jejak Audit',
                'q'     => 'Sebagai administrator basis data perizinan daerah, Anda diminta secara lisan oleh seorang pejabat untuk mengubah tanggal pencatatan pengajuan (*backdate*) sebuah berkas dalam sistem agar lolos batas waktu anggaran, sekaligus menghapus log aktivitas (*audit trail*). Sikap berintegritas yang harus Anda ambil adalah...',
                'a'     => 'Mengubah tanggal berkas tetapi membiarkan log aktivitas tetap tercatat sebagai bukti pribadi',
                'b'     => 'Menolak permintaan manipulasi data dan penghapusan *audit trail* secara tegas namun santun, menjelaskan konsekuensi hukumnya, dan melaporkan upaya penyimpangan melalui mekanisme pengawasan internal',
                'c'     => 'Menjalankan perintah tersebut asalkan pejabat bersangkutan mengirimkan pesan tertulis melalui aplikasi percakapan',
                'd'     => 'Menyerahkan kata sandi akun administrator kepada pejabat tersebut agar ia mengubah sendiri datanya',
                'e'     => 'Menonaktifkan sistem sementara dengan alasan gangguan teknis hingga batas waktu anggaran terlewati',
                'exp'   => 'Integritas digital menuntut penjagaan keutuhan data dan **audit trail**. Memanipulasi catatan elektronik atau menyerahkan kredensial melanggar kode etik ASN dan berpotensi menjadi tindak pidana pemalsuan dokumen elektronik.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-009', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Gratifikasi Digital & Elektronik',
                'q'     => 'Sehari setelah Anda menuntaskan verifikasi berkas pengadaan barang secara daring, seorang penyedia mengirimkan saldo dompet digital (*e-wallet*) sebesar Rp1.500.000 ke nomor pribadi Anda disertai pesan *"terima kasih atas pelayanan cepatnya"*. Langkah paling tepat sesuai regulasi pengendalian gratifikasi adalah...',
                'a'     => 'Menyumbangkan seluruh saldo tersebut secara diam-diam ke rumah ibadah agar tidak menjadi beban moral',
                'b'     => 'Membiarkan saldo mengendap di akun tanpa digunakan karena Anda tidak pernah memintanya',
                'c'     => 'Mengembalikan sebagian saldo dan menyisakan nominal kecil sebagai bentuk sopan santun',
                'd'     => 'Tidak menggunakan dana tersebut, segera mengembalikan kepada pengirim dengan bukti transaksi jelas atau melaporkannya kepada UPG/KPK paling lambat 30 hari kerja sesuai ketentuan',
                'e'     => 'Membagikannya merata kepada seluruh staf tim verifikasi agar tidak dinikmati sendirian',
                'exp'   => 'Pemberian dalam bentuk elektronik (*e-wallet*, *voucher*, transfer) dari pihak terkait jabatan merupakan **gratifikasi**. ASN wajib menolak/mengembalikan atau melaporkan ke UPG/KPK maksimal 30 hari kerja.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-010', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Pelindungan Data Pribadi Warga',
                'q'     => 'Seorang kenalan yang bekerja di perusahaan pemasaran meminta salinan daftar nomor telepon dan alamat email pemohon layanan publik di kantor Anda untuk keperluan promosi produk dengan imbalan komisi. Tindakan yang mencerminkan integritas digital ASN adalah...',
                'a'     => 'Menolak tegas karena data pribadi warga dilindungi hukum dan hanya boleh digunakan sesuai tujuan layanan resmi',
                'b'     => 'Memberikan data nomor telepon saja tanpa mencantumkan nama lengkap pemohon',
                'c'     => 'Menyerahkan data pemohon yang sudah lebih dari dua tahun tidak mengakses layanan kantor',
                'd'     => 'Meminta kenalan tersebut mengajukan surat permohonan pribadi kepada rekan kerja Anda',
                'e'     => 'Memberikan sebagian data secara gratis agar tidak termasuk transaksi suap',
                'exp'   => 'Membocorkan data pribadi warga melanggar **UU Pelindungan Data Pribadi** dan integritas jabatan publik. Penolakan tegas tanpa kompromi adalah satu-satunya sikap berintegritas.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-011', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Anti-Nepotisme Promosi Jabatan',
                'q'     => 'Dalam rapat tim penilai kinerja kepegawaian, muncul usulan untuk meloloskan seorang kandidat promosi jabatan yang sebenarnya belum memenuhi syarat kompetensi teknis, semata-mata karena ia merupakan kerabat dekat tokoh berpengaruh di daerah. Sebagai anggota tim penilai, sikap berintegritas Anda adalah...',
                'a'     => 'Mengikuti suara mayoritas rapat demi menjaga keharmonisan hubungan dengan pimpinan daerah',
                'b'     => 'Memilih abstain tanpa memberikan catatan keberatan agar tidak menanggung risiko jabatan',
                'c'     => 'Menyampaikan penilaian objektif berbasis data sistem merit dalam rapat dan memastikan catatan profesional tersebut terdokumentasi dalam berita acara',
                'd'     => 'Menyebarkan rekaman rapat secara anonim ke media sosial sebelum keputusan resmi disahkan',
                'e'     => 'Menyetujui usulan tersebut dengan syarat kandidat lain pilihan Anda juga ikut dipromosikan',
                'exp'   => 'Sistem **merit** dalam manajemen ASN menuntut keberanian moral menyuarakan objektivitas berbasis kualifikasi, kompetensi, dan kinerja serta mendokumentasikannya secara akuntabel.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK9-012', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Kredensial Akun & Akuntabilitas',
                'q'     => 'Karena sedang dinas luar kota, rekan sekantor meminta Anda meminjamkan akun tanda tangan elektronik (*e-signature*) pribadi Anda agar surat dinas bisa segera diterbitkan. Sikap Anda yang mencerminkan integritas adalah...',
                'a'     => 'Meminjamkan kata sandi sekali pakai asalkan rekan tersebut berjanji segera keluar dari sistem',
                'b'     => 'Menolak meminjamkan kredensial pribadi dan memproses persetujuan melalui kanal resmi atau mekanisme pelimpahan wewenang (Plh.) yang sah',
                'c'     => 'Mengizinkan rekan menggunakan akun Anda khusus untuk surat-surat rutin berisiko rendah',
                'd'     => 'Meminta staf honorer menandatangani secara manual lalu memindai tanda tangan Anda',
                'e'     => 'Menunda seluruh layanan kantor sampai Anda kembali meskipun ada mekanisme Plh.',
                'exp'   => 'Kredensial dan tanda tangan elektronik melekat pada **tanggung jawab hukum personal**. Pelimpahan tugas harus melalui prosedur resmi seperti penunjukan Pelaksana Harian (Plh.), bukan berbagi kata sandi.',
            ],

            // === BELA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-013', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Bela Negara (Ketahanan Energi)',
                'q'     => 'Ketergantungan tinggi suatu negara pada impor bahan bakar fosil dapat mengancam stabilitas fiskal dan kedaulatan nasional ketika terjadi krisis geopolitik global. Dalam perspektif **bela negara nonfisik**, upaya strategis pemerintah mengembangkan energi baru terbarukan (EBT) berbasis potensi lokal seperti panas bumi, surya, dan bioenergi bermakna...',
                'a'     => 'Mengalihkan tugas pertahanan negara dari TNI kepada kementerian sektor energi sepenuhnya',
                'b'     => 'Menutup kerja sama perdagangan energi internasional dalam seluruh bidang industri',
                'c'     => 'Menghapus kebutuhan infrastruktur listrik konvensional dalam waktu satu tahun anggaran',
                'd'     => 'Memperkuat kemandirian dan ketahanan energi nasional guna melindungi keberlangsungan ekonomi serta keamanan publik dari guncangan eksternal',
                'e'     => 'Mengutamakan ekspor seluruh sumber daya mineral mentah sebelum dimanfaatkan di dalam negeri',
                'exp'   => 'Ketahanan energi merupakan bagian penting dari **ketahanan nasional (bela negara nonfisik)**: diversifikasi EBT lokal mengurangi kerentanan impor dan menjaga kedaulatan ekonomi.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-014', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Mitigasi Perubahan Iklim & Ketahanan Pangan',
                'q'     => 'Perubahan iklim ekstrem menyebabkan kekeringan berkepanjangan dan ancaman gagal panen di sejumlah sentra produksi beras nasional. Peran ASN di dinas pertanian dan lingkungan hidup dalam mewujudkan **kesadaran bela negara** menghadapi ancaman ekologis tersebut adalah...',
                'a'     => 'Mendorong adaptasi pertanian tahan iklim, konservasi sumber daya air, dan edukasi mitigasi emisi bersama petani secara berkelanjutan',
                'b'     => 'Menunggu datangnya musim hujan alami tanpa mengubah pola tanam tradisional masyarakat',
                'c'     => 'Mengalihkan seluruh lahan pertanian produktif menjadi kawasan permukiman agar kerugian petani berkurang',
                'd'     => 'Menyimpan informasi prediksi cuaca ekstrem secara tertutup agar masyarakat tidak cemas',
                'e'     => 'Mengandalkan impor pangan jangka panjang sebagai satu-satunya solusi tanpa pendampingan petani lokal',
                'exp'   => 'Ancaman **nirmiliter** mencakup krisis iklim dan pangan. Kontribusi nyata bela negara ASN adalah menyiapkan adaptasi iklim, menjaga kelestarian lingkungan, dan memperkuat kemandirian pangan.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-015', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Tanggap Darurat Bencana',
                'q'     => 'Gempa bumi bermagnitudo besar melanda wilayah pesisir di kabupaten tempat Anda bertugas dan merusak sebagian jalur distribusi logistik. Sebagai ASN non-BPBD yang selamat di lokasi, wujud **rela berkorban dan kemampuan awal bela negara** yang paling tepat dan terkoordinasi adalah...',
                'a'     => 'Langsung membagikan bantuan secara acak tanpa pendataan agar terlihat cepat membantu',
                'b'     => 'Menyebarkan foto korban luka di media sosial pribadi untuk menarik perhatian donatur secara cepat',
                'c'     => 'Meninggalkan wilayah tugas tanpa melapor kepada atasan hingga seluruh jaringan listrik pulih',
                'd'     => 'Membuka posko tandingan secara mandiri tanpa berkoordinasi dengan komando tanggap darurat daerah',
                'e'     => 'Bergabung di bawah komando posko tanggap darurat resmi, membantu pendataan pengungsi rentan, dan menjaga kelancaran distribusi bantuan secara tertib',
                'exp'   => 'Dalam manajemen krisis bencana, bela negara menuntut **kesiapsiagaan, empati, dan kedisiplinan koordinasi** di bawah sistem komando tanggap darurat agar bantuan tepat sasaran dan tidak menimbulkan kekacauan.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-016', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Perilaku Hemat Energi di Instansi',
                'q'     => 'Nilai dasar bela negara **Cinta Tanah Air** dapat diimplementasikan secara konkret dalam keseharian operasional kantor pemerintahan terkait isu energi dan iklim melalui...',
                'a'     => 'Menyalakan pendingin ruangan sepanjang malam agar ruang arsip selalu dingin',
                'b'     => 'Mencetak seluruh dokumen draf berulang kali di atas kertas baru untuk memudahkan koreksi',
                'c'     => 'Menerapkan kebijakan kantor ramah lingkungan (*green office*) seperti efisiensi listrik, digitalisasi arsip untuk menekan penggunaan kertas, dan pengelolaan sampah terpilah',
                'd'     => 'Menunda seluruh layanan masyarakat setiap hari Jumat demi menghemat biaya operasional gedung',
                'e'     => 'Menggunakan kendaraan dinas untuk keperluan perjalanan pribadi di akhir pekan',
                'exp'   => 'Implementasi **green office** mencerminkan kepedulian terhadap lingkungan hidup dan efisiensi energi nasional sebagai wujud nyata cinta tanah air.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-017', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Literasi Kebencanaan & Anti-Hoaks Krisis',
                'q'     => 'Saat erupsi gunung api terjadi, beredar pesan berantai palsu mengenai jebolnya bendungan utama yang memicu kepanikan warga di jalur evakuasi. Tindakan ASN yang paling mencerminkan **tanggung jawab bela negara di ruang informasi** adalah...',
                'a'     => 'Meneruskan pesan tersebut ke grup keluarga sebagai bentuk kewaspadaan dini tanpa memeriksa kebenarannya',
                'b'     => 'Segera memverifikasi ke otoritas resmi (BMKG/PVMBG/BPBD), meluruskan informasi secara tenang melalui kanal kredibel, dan mengarahkan warga mengikuti rute evakuasi resmi',
                'c'     => 'Menutup seluruh akses komunikasi warga selama masa tanggap darurat berlangsung',
                'd'     => 'Menunggu klarifikasi muncul di media internasional sebelum memberi penjelasan kepada masyarakat',
                'e'     => 'Mengabaikan pesan palsu tersebut karena masyarakat seharusnya mampu menyaring berita sendiri',
                'exp'   => 'Disinformasi saat bencana dapat merenggut nyawa akibat kepanikan massal. Verifikasi cepat dan diseminasi info resmi adalah bentuk konkret **bela negara informasi**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK9-018', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Pengelolaan Sumber Daya Alam Pasal 33 UUD 1945',
                'q'     => 'Upaya menjaga kawasan hutan lindung dan ekosistem gambut dari pembakaran ilegal serta perambahan tak terkendali berkorelasi langsung dengan bela negara karena...',
                'a'     => 'Hutan lindung semata-mata difungsikan sebagai area latihan militer tertutup',
                'b'     => 'Eksploitasi hutan secara maksimal dibutuhkan untuk mempercepat pertumbuhan pendapatan daerah jangka pendek',
                'c'     => 'Kerusakan hutan hanya berdampak pada sektor pariwisata lokal tanpa memengaruhi kesehatan publik',
                'd'     => 'Kelestarian ekosistem merupakan penyangga kehidupan, pencegah bencana hidrometeorologi dan kabut asap lintas batas, serta warisan kedaulatan sumber daya bagi generasi mendatang',
                'e'     => 'Pengelolaan kawasan hutan sepenuhnya menjadi kewenangan organisasi lingkungan luar negeri',
                'exp'   => 'Menjaga kelestarian hutan dan gambut melindungi keselamatan warga dari banjir, longsor, dan kabut asap sekaligus menegakkan amanat **Pasal 33 ayat (3) & (4) UUD 1945** tentang pembangunan berkelanjutan.',
            ],

            // === PILAR NEGARA (6 soal) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-019', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Pilar Negara (Pasal 22E UUD 1945)',
                'q'     => 'Dalam sebuah kasus pemilihan kepala daerah, seorang oknum aparat desa mengarahkan warga penerima bantuan sosial agar memfoto surat suara di dalam bilik suara sebagai bukti dukungan kepada kandidat tertentu. Praktik tersebut secara langsung melanggar asas pemilu dalam **Pasal 22E ayat (1) UUD NRI Tahun 1945**, khususnya asas...',
                'a'     => 'Bebas dan Rahasia (serta Jujur dan Adil)',
                'b'     => 'Langsung dan Umum semata tanpa menyentuh asas Rahasia',
                'c'     => 'Otonomi daerah dan Desentralisasi fiskal',
                'd'     => 'Perwakilan berimbang dan Proporsional tertutup',
                'e'     => 'Keterbukaan informasi publik dan Transparansi suara pemilih',
                'exp'   => 'Memaksa pemilih memilih kandidat tertentu dengan ancaman bansos melanggar asas **Bebas**, sedangkan mewajibkan memfoto surat suara di bilik melanggar asas **Rahasia**, sekaligus mencederai asas **Jujur dan Adil** (Pasal 22E ayat 1 UUD 1945).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-020', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — Kewenangan MK dalam Sengketa Pemilu',
                'q'     => 'Pasca-penetapan rekapitulasi suara nasional oleh KPU, salah satu pasangan calon merasa terdapat perselisihan hasil penghitungan suara yang signifikan. Berdasarkan **Pasal 24C ayat (1) UUD NRI Tahun 1945**, lembaga negara yang berwenang memutus perselisihan tentang hasil pemilihan umum pada tingkat pertama dan terakhir yang putusannya bersifat final adalah...',
                'a'     => 'Mahkamah Agung melalui mekanisme kasasi khusus pemilu',
                'b'     => 'Dewan Perwakilan Rakyat melalui pembentukan panitia angket',
                'c'     => 'Badan Pengawas Pemilihan Umum melalui putusan administratif tertinggi',
                'd'     => 'Majelis Permusyawaratan Rakyat dalam sidang paripurna luar biasa',
                'e'     => 'Mahkamah Konstitusi',
                'exp'   => 'Sesuai **Pasal 24C ayat (1) UUD NRI Tahun 1945**, **Mahkamah Konstitusi (MK)** berwenang mengadili pada tingkat pertama dan terakhir yang putusannya bersifat final, salah satunya memutus perselisihan tentang hasil pemilihan umum.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-021', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Netralitas ASN dalam Demokrasi Konstitusional',
                'q'     => 'Seorang ASN berpendapat bahwa menekan tombol *like*, berkomentar mendukung, dan membagikan poster kampanye pasangan calon tertentu melalui akun media sosial pribadinya di luar jam kerja adalah hak politik yang tidak melanggar aturan. Penilaian konstitusional dan yuridis yang tepat atas pandangan tersebut adalah...',
                'a'     => 'Benar, karena aturan netralitas ASN hanya berlaku di dalam gedung kantor selama jam dinas',
                'b'     => 'Keliru, karena ASN memang memiliki hak pilih di bilik suara, tetapi wajib menjaga netralitas dari segala bentuk keberpihakan kampanye termasuk di ruang digital agar pelayanan publik tetap imparsial',
                'c'     => 'Benar, asalkan ASN tersebut tidak mengenakan seragam dinas dalam foto profil akunnya',
                'd'     => 'Keliru, karena ASN tidak diperbolehkan menggunakan hak pilihnya sama sekali dalam pemilu',
                'e'     => 'Benar, apabila kandidat yang didukung merupakan petahana di instansi tempatnya bekerja',
                'exp'   => 'Berdasarkan **UU ASN** dan regulasi pemilu, ASN tetap memiliki hak pilih secara rahasia di TPS, tetapi **dilarang menunjukkan keberpihakan politik/kampanye** (termasuk *like/share/comment* dukungan di media sosial) demi menjaga profesionalitas birokrasi.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-022', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — Kedaulatan Rakyat & Negara Hukum (Pasal 1 UUD 1945)',
                'q'     => 'Dalam demokrasi konstitusional Indonesia, prinsip **kedaulatan rakyat** (Pasal 1 ayat 2 UUD 1945) tidak boleh dijalankan secara liar berdasarkan kehendak mayoritas semata, karena dibatasi secara harmonis oleh prinsip **negara hukum** (Pasal 1 ayat 3). Contoh konkret perpaduan kedua prinsip tersebut adalah...',
                'a'     => 'Kebijakan kepala daerah dapat langsung mencabut hak konstitusional kelompok minoritas jika disetujui petisi mayoritas warga',
                'b'     => 'Undang-undang yang disahkan DPR dan Presiden tidak dapat diuji lagi oleh lembaga peradilan mana pun',
                'c'     => 'Keputusan politik mayoritas di parlemen tetap tunduk pada UUD 1945 dan dapat diuji konstitusionalitasnya (*judicial review*) demi melindungi hak asasi setiap warga negara',
                'd'     => 'Pemilihan umum dapat ditunda tanpa batas waktu berdasarkan kesepakatan lisan para pimpinan partai politik',
                'e'     => 'Hakim dapat memutus perkara berdasarkan tekanan opini massa di media sosial',
                'exp'   => 'Demokrasi konstitusional (*constitutional democracy*) menyandingkan kedaulatan rakyat dengan supremasi konstitusi: produk mayoritas tetap terikat hukum dan HAM serta dapat dikontrol lewat **judicial review**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-023', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Checks and Balances Pembentukan UU',
                'q'     => 'Mekanisme pembentukan undang-undang berdasarkan **Pasal 20 ayat (2) UUD NRI Tahun 1945** mengharuskan setiap rancangan undang-undang dibahas oleh DPR dan Presiden untuk mendapat persetujuan bersama. Jika suatu RUU tidak mendapat persetujuan bersama, ketentuan konstitusional yang berlaku adalah...',
                'a'     => 'Presiden tetap dapat mengesahkannya secara sepihak dalam waktu 30 hari',
                'b'     => 'DPR dapat langsung memberlakukannya melalui keputusan pimpinan DPR',
                'c'     => 'RUU tersebut otomatis diserahkan kepada Mahkamah Konstitusi untuk disahkan',
                'd'     => 'RUU tersebut tidak boleh diajukan lagi dalam persidangan DPR masa itu',
                'e'     => 'RUU tersebut langsung berlaku sementara sebagai Peraturan Pemerintah Pengganti Undang-Undang',
                'exp'   => 'Sesuai **Pasal 20 ayat (3) UUD NRI Tahun 1945**: *"Jika rancangan undang-undang itu tidak mendapat persetujuan bersama, rancangan undang-undang itu tidak boleh diajukan lagi dalam persidangan Dewan Perwakilan Rakyat masa itu."* Ini wujud nyata *checks and balances*.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK9-024', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Sila ke-4 Pancasila & Etika Berdemokrasi',
                'q'     => 'Pengamalan **Sila ke-4 Pancasila** dalam kehidupan demokrasi konstitusional tidak hanya berhenti pada proses pemungutan suara, melainkan menuntut pula sikap politik pasca-pemilu berupa...',
                'a'     => 'Menghormati hasil pemilu yang sah secara konstitusional, menempuh jalur hukum bila ada sengketa, dan kembali bersatu membangun kepentingan bersama',
                'b'     => 'Menolak seluruh program pembangunan publik jika kandidat pilihan tidak terpilih',
                'c'     => 'Menggelar aksi intimidasi terhadap penyelenggara pemilu di daerah yang perolehan suaranya rendah',
                'd'     => 'Menghapus peran oposisi yang kritis karena dianggap menghambat musyawarah mufakat',
                'e'     => 'Menyerahkan seluruh keputusan publik kepada pemenang pemilu tanpa pengawasan masyarakat sipil',
                'exp'   => 'Etika demokrasi **Sila ke-4** mencakup kedewasaan berpolitik: menerima hasil sah dengan lapang dada, menyelesaikan perselisihan melalui mekanisme konstitusional, dan tetap menjaga kontrol demokratis yang sehat.',
            ],

            // === BAHASA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-025', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Bahasa Negara (Penalaran Sintaksis)',
                'q'     => 'Cermati kalimat berikut: *"Di ruang rapat utama gedung kementerian yang baru diresmikan itu sedang membahas rancangan peta jalan transisi energi nasional."* Kesalahan sintaksis utama pada kalimat tersebut adalah...',
                'a'     => 'Tidak memiliki keterangan tempat yang jelas',
                'b'     => 'Menggunakan kata serapan asing yang belum dibakukan dalam KBBI',
                'c'     => 'Predikatnya berbentuk kalimat pasif yang tidak sesuai dengan objek',
                'd'     => 'Menggunakan dua objek sekaligus dalam satu klausa tunggal',
                'e'     => 'Tidak memiliki subjek karena unsur pelaku didahului preposisi *"di"* sehingga seluruh frasa awal berubah menjadi keterangan tempat',
                'exp'   => 'Preposisi **"di"** di awal kalimat mengubah frasa *ruang rapat utama...* menjadi **Keterangan (K)**, sementara predikat aktif *"sedang membahas"* menuntut **Subjek (S)** pelaku (misalnya: *Para pejabat sedang membahas... di ruang rapat...*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-026', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Kata Baku Tingkat Tinggi (KBBI VI)',
                'q'     => 'Deretan kata berikut yang **seluruhnya baku** sesuai Kamus Besar Bahasa Indonesia (KBBI) adalah...',
                'a'     => 'hierarki, cendekiawan, sekedar, kuitansi, risiko',
                'b'     => 'hirarki, cendekiawan, sekadar, kwitansi, risiko',
                'c'     => 'hierarki, cendekiawan, sekadar, kuitansi, risiko',
                'd'     => 'hierarki, cendikiawan, sekadar, kuitansi, resiko',
                'e'     => 'hirarki, cendikiawan, sekedar, kuitansi, risiko',
                'exp'   => 'Bentuk baku dalam KBBI adalah **hierarki** (bukan *hirarki*), **cendekiawan** (bukan *cendikiawan*), **sekadar** (bukan *sekedar*), **kuitansi** (bukan *kwitansi*), dan **risiko** (bukan *resiko*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-027', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Kalimat Efektif (Kesejajaran & Kehematan)',
                'q'     => 'Manakah di antara kalimat dinas berikut yang paling **efektif** (memenuhi syarat kesejajaran bentuk, kehematan kata, dan kelogisan)?',
                'a'     => 'Tahapan audit digital meliputi pengumpulan log sistem, menganalisis anomali akses, dan penyusunan rekomendasi perbaikan.',
                'b'     => 'Tahapan audit digital meliputi pengumpulan log sistem, analisis anomali akses, dan penyusunan rekomendasi perbaikan.',
                'c'     => 'Tahapan daripada audit digital meliputi pengumpulan log sistem, analisis anomali akses, dan penyusunan rekomendasi perbaikan.',
                'd'     => 'Untuk mempersingkat waktu, tahapan audit digital hanya meliputi pengumpulan log sistem dan menyusun rekomendasi.',
                'e'     => 'Dalam tahapan audit digital itu meliputi pengumpulan log sistem, analisis anomali akses, dan penyusunan rekomendasi perbaikan.',
                'exp'   => 'Opsi B memenuhi **kesejajaran (paralelisme)** seluruh perincian berbentuk nomina (*pengumpulan, analisis, penyusunan*), **hemat** tanpa kata mubazir (*daripada*), dan **berstruktur S-P-O** utuh tanpa preposisi pengganggu subjek.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-028', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Penulisan Unsur Serapan, Gelar & EYD V',
                'q'     => 'Penulisan nama beserta gelar akademik dan tanda baca yang **benar** sesuai pedoman EYD Edisi V adalah...',
                'a'     => 'Prof. Dr. Ratna Kusuma M.Si.',
                'b'     => 'Prof. DR. Ratna Kusuma, M.Si',
                'c'     => 'Prof. Dr. Ratna Kusuma, M.Si..',
                'd'     => 'Prof. Dr. Ratna Kusuma, M.Si.',
                'e'     => 'Prof, Dr, Ratna Kusuma, M.Si.',
                'exp'   => 'Sesuai EYD V: singkatan gelar doktor adalah **Dr.** (bukan *DR.*), antara nama orang dan gelar di belakangnya dibubuhi **tanda koma**, dan gelar diakhiri satu tanda titik (**Prof. Dr. Ratna Kusuma, M.Si.**).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-029', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Tanda Titik Koma & Konjungsi Antarkalimat',
                'q'     => 'Cermati kalimat berikut: *"Anggaran pemulihan pascabencana telah disalurkan ke seluruh kecamatan; ..., laporan pertanggungjawaban dari dua posko masih memerlukan verifikasi ulang."* Konjungsi antarklausa/penggunaan tanda baca yang paling tepat untuk melengkapi kalimat tersebut adalah...',
                'a'     => 'akan tetapi (didahului tanda titik koma atau titik, diikuti tanda koma)',
                'b'     => 'melainkan (tanpa tanda koma di belakangnya)',
                'c'     => 'sedangkan (diikuti tanda titik koma di belakangnya)',
                'd'     => 'sehingga (diikuti tanda koma di belakangnya)',
                'e'     => 'bahkan (tanpa tanda baca sebelum maupun sesudahnya)',
                'exp'   => 'Kedua klausa menunjukkan hubungan **pertentangan**. Konjungsi **akan tetapi** dapat dipakai untuk mempertentangkan dua klausa setara yang dipisahkan tanda titik koma (atau kalimat baru) dan diikuti tanda koma (*; akan tetapi, ...*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK9-030', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Penalaran Simpulan Paragraf Ilmiah',
                'q'     => 'Bacalah paragraf berikut!
*"Peralihan menuju pembangkit listrik tenaga surya atap di gedung pemerintahan mampu menekan beban listrik pada jam kerja hingga 35 persen. Meski investasi awal pemasangan panel dan inverter tergolong besar, biaya tersebut umumnya kembali dalam kurun lima hingga enam tahun melalui penghematan tagihan listrik rutin. Selain manfaat fiskal, langkah ini juga memangkas jejak karbon operasional instansi secara terukur."*
Simpulan yang paling tepat dan menyeluruh berdasarkan isi paragraf tersebut adalah...',
                'a'     => 'Pemasangan panel surya atap hanya cocok diterapkan pada gedung perkantoran swasta bermodal besar',
                'b'     => 'Penggunaan panel surya atap di gedung pemerintahan menguntungkan secara finansial dalam jangka menengah-panjang sekaligus ramah lingkungan',
                'c'     => 'Biaya investasi awal panel surya terlalu mahal sehingga tidak layak diterapkan oleh instansi pemerintah',
                'd'     => 'Pengurangan emisi karbon tidak dapat dicapai tanpa menghapus seluruh pembangkit listrik konvensional',
                'e'     => 'Tagihan listrik gedung pemerintahan akan langsung menjadi nol sejak tahun pertama pemasangan panel surya',
                'exp'   => 'Paragraf memuat dua gagasan pendukung utama: **penghematan biaya jangka menengah-panjang** (balik modal 5–6 tahun, hemat beban 35%) dan **penurunan jejak karbon**, sehingga opsi B merupakan simpulan paling akurat dan menyeluruh.',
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
