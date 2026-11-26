<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket8TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 8 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal: TWK8-001..006) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme (Diaspora & Diplomasi Budaya)',
                'q'     => 'Komunitas diaspora Indonesia di Eropa secara rutin menyelenggarakan festival kuliner Nusantara, lokakarya membatik, dan temu bisnis produk UMKM tanah air di kota tempat mereka menetap. Kegiatan tersebut mencerminkan wujud **nasionalisme modern** terutama dalam peran...',
                'a'     => 'Mengisolasi komunitas warga Indonesia agar tidak berbaur dengan penduduk negara setempat',
                'b'     => 'Menuntut negara asing mengubah kurikulum pendidikannya mengikuti standar Indonesia',
                'c'     => 'Menjalankan diplomasi lunak (*soft diplomacy*) untuk memperkuat citra, identitas budaya, dan daya saing ekonomi bangsa di kancah global',
                'd'     => 'Menggantikan fungsi perwakilan diplomatik resmi kedutaan besar secara sepihak',
                'e'     => 'Menghapus kewajiban diaspora mematuhi hukum negara tempat mereka bermukim',
                'exp'   => 'Diaspora Indonesia berperan strategis dalam **diplomasi budaya dan ekonomi** (*soft diplomacy*), memperkenalkan kekayaan budaya sekaligus memperluas pasar produk nasional tanpa kehilangan identitas kebangsaan.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Pelestarian Warisan Budaya UNESCO',
                'q'     => 'Pengakuan UNESCO terhadap **Budaya Sehat Jamu**, **Sistem Subak Bali**, dan **Noken Papua** sebagai Warisan Budaya Takbenda Dunia membawa konsekuensi tanggung jawab nasional. Langkah yang paling substansial agar pengakuan tersebut tidak berhenti pada kebanggaan simbolis semata adalah...',
                'a'     => 'Memperkuat inventarisasi, regenerasi pewaris budaya, perlindungan ekosistem pendukung, dan integrasi nilai budaya dalam pendidikan serta ekonomi kreatif',
                'b'     => 'Melarang wisatawan mancanegara mempelajari teknik pembuatan kerajinan tradisional tersebut',
                'c'     => 'Menyimpan seluruh artefak budaya di museum tertutup agar tidak berubah sedikit pun',
                'd'     => 'Menyerahkan seluruh pengelolaan warisan budaya kepada lembaga internasional tanpa keterlibatan masyarakat adat',
                'e'     => 'Menggunakan status UNESCO semata-mata sebagai bahan kampanye slogan pada peringatan hari besar',
                'exp'   => 'Status Warisan Budaya Takbenda UNESCO mensyaratkan **pelestarian hidup (*living heritage*)** melalui pewarisan lintas generasi, perlindungan ekosistem budaya, dan pemberdayaan komunitas pemilik tradisi.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-003', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Kontribusi Talenta Diaspora',
                'q'     => 'Banyak peneliti dan profesional muda Indonesia berkarier di pusat riset kelas dunia di luar negeri. Perspektif nasionalisme yang paling konstruktif dalam menyikapi fenomena tersebut agar bertransformasi dari *brain drain* menjadi *brain gain* adalah...',
                'a'     => 'Mencabut kewarganegaraan setiap lulusan luar negeri yang tidak langsung pulang dalam setahun',
                'b'     => 'Melarang mahasiswa Indonesia menempuh studi pascasarjana di luar negeri',
                'c'     => 'Menganggap warga Indonesia yang berkarier di luar negeri tidak lagi mencintai tanah air',
                'd'     => 'Membatasi kerja sama penelitian universitas dalam negeri dengan ilmuwan diaspora',
                'e'     => 'Membangun ekosistem kolaborasi riset, transfer teknologi, dan jejaring inovasi yang menghubungkan talenta diaspora dengan pembangunan nasional',
                'exp'   => 'Nasionalisme abad ke-21 tidak bersifat sempit; negara memfasilitasi **kolaborasi dan sirkulasi talenta (*brain gain*)** agar keahlian diaspora berkontribusi nyata bagi kemajuan riset dan pembangunan Indonesia.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-004', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Sejarah Pergerakan Inklusif',
                'q'     => 'Penyelenggaraan **Kongres Perempuan Indonesia I** pada 22 Desember 1928 di Yogyakarta memiliki arti penting dalam perkembangan nasionalisme Indonesia karena...',
                'a'     => 'Membentuk kekuatan militer khusus perempuan untuk menggantikan organisasi pemuda',
                'b'     => 'Memperluas gerakan kebangsaan menjadi perjuangan inklusif yang menyatukan organisasi perempuan lintas daerah untuk kemajuan pendidikan, hak sosial, dan kemerdekaan bangsa',
                'c'     => 'Menghapus peran organisasi kebangsaan lain yang didirikan sebelum tahun 1928',
                'd'     => 'Menetapkan pembagian wilayah administratif pemerintahan kolonial di Jawa',
                'e'     => 'Menolak seluruh gagasan Sumpah Pemuda demi kepentingan kelompok sendiri',
                'exp'   => 'Kongres Perempuan Indonesia I (yang kini diperingati sebagai Hari Ibu) memperkokoh **nasionalisme inklusif** dengan menyatukan potensi perempuan Nusantara dalam memperjuangkan kemerdekaan dan kesetaraan sosial.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-005', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Regenerasi Seni Tradisional',
                'q'     => 'Sebuah kesenian tutur tradisional di daerah pedalaman mulai kehilangan penutur muda karena dianggap kuno dibandingkan hiburan digital global. Sikap ASN Dinas Kebudayaan yang paling mencerminkan nasionalisme kultural adalah...',
                'a'     => 'Membiarkan kesenian tersebut punah secara alami karena perubahan zaman tidak dapat dicegah',
                'b'     => 'Mewajibkan seluruh pelajar berhenti mengakses konten digital luar negeri',
                'c'     => 'Mengganti seluruh bahasa dan nilai asli kesenian tersebut dengan bahasa asing agar terlihat modern',
                'd'     => 'Mendokumentasikan karya maestro lokal, mengemas ulang media penyampaiannya secara kreatif di ruang digital, dan memfasilitasi sanggar pembinaan generasi muda',
                'e'     => 'Menampilkan kesenian tersebut hanya ketika ada kunjungan pejabat pusat',
                'exp'   => 'Pelestarian warisan budaya membutuhkan **adaptasi kreatif tanpa menghilangkan akar nilai**, dokumentasi sistematis, dan pemberdayaan generasi penerus agar budaya lokal tetap relevan di era digital.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK8-006', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Karakter Nasionalisme Pancasila',
                'q'     => 'Nasionalisme Indonesia yang berakar pada Pancasila menolak paham *xenofobia* dan *chauvinisme* karena sejak awal dirumuskan para pendiri bangsa, kebangsaan Indonesia bersifat...',
                'a'     => 'Terbuka, menjunjung perikemanusiaan, dan menghormati kesetaraan martabat seluruh bangsa di dunia',
                'b'     => 'Tertutup dari segala bentuk pertukaran ilmu pengetahuan dan perdagangan internasional',
                'c'     => 'Berdasarkan keseragaman etnis dan penghapusan seluruh identitas lokal',
                'd'     => 'Mengutamakan dominasi politik Indonesia atas negara-negara tetangga',
                'e'     => 'Melepaskan kepentingan nasional demi mengikuti seluruh agenda negara maju',
                'exp'   => 'Sebagaimana gagasan Soekarno tentang sosio-nasionalisme dan Sila ke-2 serta ke-3 Pancasila, nasionalisme Indonesia hidup dalam **taman sari perikemanusiaan** — mencintai tanah air tanpa membenci bangsa lain.',
            ],

            // === INTEGRITAS (6 soal: TWK8-007..012) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Independensi Auditor & Konflik Kepentingan',
                'q'     => 'Anda adalah auditor internal pada Inspektorat Daerah yang ditugaskan memeriksa proyek pengadaan alat kesehatan di sebuah RSUD. Saat menerima surat tugas, Anda mengetahui bahwa Pejabat Pembuat Komitmen proyek tersebut adalah saudara kandung Anda. Tindakan berintegritas yang wajib Anda lakukan adalah...',
                'a'     => 'Tetap menjalankan audit secara diam-diam sambil berjanji dalam hati akan bersikap objektif',
                'b'     => 'Meminta saudara kandung Anda segera memperbaiki dokumen sebelum pemeriksaan dimulai',
                'c'     => 'Menerima tugas audit tersebut namun menyerahkan penyusunan kesimpulan akhir kepada anggota tim lain tanpa melapor',
                'd'     => 'Menyampaikan deklarasi konflik kepentingan secara tertulis kepada pimpinan Inspektorat dan mengajukan pengunduran diri dari tim penugasan audit tersebut',
                'e'     => 'Menyelesaikan audit lebih cepat dengan memberikan opini wajar agar tidak menimbulkan polemik keluarga',
                'exp'   => 'Standar Audit Intern Pemerintah Indonesia (SAIPI) mewajibkan auditor menjaga **independensi dan objektivitas**. Adanya hubungan keluarga dengan auditi merupakan konflik kepentingan nyata yang wajib dideklarasikan disertai penarikan diri (*recusal*).',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-008', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Pelaporan Temuan Audit Internal',
                'q'     => 'Dalam audit kepatuhan anggaran, tim pengawas menemukan indikasi pertanggungjawaban perjalanan dinas fiktif pada salah satu bidang yang dipimpin pejabat senior berpengaruh. Pejabat tersebut menghubungi Anda secara pribadi dan meminta temuan dihapus demi menjaga nama baik instansi. Sikap yang paling tepat adalah...',
                'a'     => 'Menghapus temuan tersebut asalkan pejabat yang bersangkutan berjanji tidak mengulanginya tahun depan',
                'b'     => 'Menolak permintaan tersebut secara profesional, mempertahankan temuan sesuai bukti audit yang valid, dan melaporkannya melalui mekanisme berjenjang sesuai standar pengawasan',
                'c'     => 'Mengunggah seluruh kertas kerja audit ke media sosial pribadi agar segera viral',
                'd'     => 'Menurunkan nilai temuan menjadi separuhnya sebagai jalan tengah',
                'e'     => 'Menghentikan proses pemeriksaan sementara hingga pejabat tersebut pensiun',
                'exp'   => 'Integritas pengawasan menuntut **keberanian moral dan kepatuhan pada bukti faktual**. Menutupi penyimpangan justru merusak nama baik instansi dan merugikan keuangan negara.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-009', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Whistleblowing System (WBS)',
                'q'     => 'Seorang staf pengadaan menemukan bukti kuat adanya pengaturan pemenang tender di unit kerjanya. Alasan utama ia harus melaporkan indikasi tersebut melalui **Whistleblowing System (WBS)** resmi instansi/APIP dibandingkan menyebarkan isu secara anonim di grup percakapan umum adalah...',
                'a'     => 'WBS menjamin pelaku langsung dihukum tanpa memerlukan pembuktian lebih lanjut',
                'b'     => 'Grup percakapan umum tidak dapat diakses oleh pimpinan instansi',
                'c'     => 'Laporan melalui WBS pasti diumumkan identitas pelapornya ke seluruh pegawai',
                'd'     => 'WBS berfungsi menyelesaikan sengketa pribadi antarkaryawan di luar urusan dinas',
                'e'     => 'WBS menjamin kerahasiaan identitas pelapor, perlindungan hukum, serta tindak lanjut investigatif yang terstruktur dan dapat dipertanggungjawabkan',
                'exp'   => '**Whistleblowing System (WBS)** dirancang untuk melindungi pelapor beritikad baik (*whistleblower*) sekaligus memastikan bukti ditangani secara profesional, rahasia, dan akuntabel oleh aparat pengawas.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-010', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Pencegahan Benturan Kepentingan',
                'q'     => 'Seorang pejabat yang berwenang menetapkan spesifikasi teknis pengadaan perangkat lunak ternyata juga menjadi pemilik saham pengendali pada salah satu perusahaan peserta tender. Situasi tersebut termasuk pelanggaran integritas berupa **benturan kepentingan (*conflict of interest*)** karena...',
                'a'     => 'Setiap ASN dilarang keras memiliki pengetahuan tentang industri teknologi informasi',
                'b'     => 'Perusahaan peserta tender wajib dimiliki sepenuhnya oleh pemerintah daerah',
                'c'     => 'Kepentingan pribadi untuk memperoleh keuntungan finansial berpotensi memengaruhi objektivitas dan keadilan keputusan jabatannya',
                'd'     => 'Spesifikasi teknis seharusnya disusun langsung oleh vendor pemenang tahun sebelumnya',
                'e'     => 'Kepemilikan saham oleh pejabat selalu diperbolehkan selama harga penawarannya paling murah',
                'exp'   => 'Sesuai PermenPANRB tentang Penanganan Benturan Kepentingan, kondisi ketika kepentingan pribadi/finansial dapat mencederai netralitas keputusan publik merupakan **benturan kepentingan** yang wajib dicegah dan ditindak.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-011', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Kepatuhan LHKPN & Transparansi',
                'q'     => 'Tujuan mendasar kewajiban penyampaian **Laporan Harta Kekayaan Penyelenggara Negara (LHKPN)** secara periodik dan akurat kepada KPK adalah...',
                'a'     => 'Mewujudkan transparansi, menguji kewajaran pertumbuhan harta penyelenggara negara, serta mencegah praktik korupsi dan pencucian uang',
                'b'     => 'Menentukan besaran tunjangan kinerja pegawai berdasarkan total kekayaan pribadi',
                'c'     => 'Menggantikan kewajiban pelaporan Surat Pemberitahuan (SPT) pajak tahunan',
                'd'     => 'Menjadi syarat agar pejabat dapat meminjam aset negara untuk usaha pribadi',
                'e'     => 'Membandingkan gaya hidup antarkementerian sebagai indikator prestasi kerja',
                'exp'   => 'LHKPN merupakan instrumen penting **pencegahan korupsi dan akuntabilitas publik** untuk memantau kewajaran harta penyelenggara negara sebelum, selama, dan sesudah menjabat.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK8-012', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Akuntabilitas Keuangan Negara',
                'q'     => 'Menjelang tutup tahun anggaran, bendahara pengeluaran diminta mencairkan sisa dana kegiatan pelatihan sebesar Rp120 juta meskipun kegiatan tersebut belum dilaksanakan, dengan alasan agar serapan anggaran unit terlihat tinggi. Tindakan yang mencerminkan integritas dan nilai **Akuntabel** adalah...',
                'a'     => 'Mencairkan dana tersebut dan menyimpannya sementara di rekening pribadi hingga pelatihan digelar tahun depan',
                'b'     => 'Membuat kuitansi dan daftar hadir sementara agar pencairan dapat segera diproses',
                'c'     => 'Menyetujui pencairan asalkan ada izin lisan dari atasan langsung',
                'd'     => 'Menolak pencairan tanpa dasar pelaksanaan dan bukti pengeluaran yang sah, serta menjelaskan risiko pelanggaran hukum pengelolaan keuangan negara secara sopan dan tegas',
                'e'     => 'Mengalihkan seluruh dana tersebut untuk membeli perlengkapan kantor tanpa revisi dokumen anggaran',
                'exp'   => 'Pencairan anggaran tanpa realisasi kegiatan/bukti sah merupakan pelanggaran berat pengelolaan keuangan negara (potensi fiktif/korupsi). ASN berintegritas wajib menolak secara tegas dan patuh pada asas akuntabilitas.',
            ],

            // === BELA NEGARA (6 soal: TWK8-013..018) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-013', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'UU No. 23 Tahun 2019 tentang PSDN — Komponen Cadangan',
                'q'     => 'Berdasarkan **UU Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara**, kedudukan dan sifat keikutsertaan warga negara dalam **Komponen Cadangan (Komcad)** yang tepat adalah...',
                'a'     => 'Bersifat wajib militer bagi seluruh warga negara berusia 18 hingga 35 tahun tanpa pengecualian',
                'b'     => 'Bersifat sukarela melalui seleksi dan pelatihan dasar kemiliteran untuk dikerahkan melalui mobilisasi guna memperbesar dan memperkuat kekuatan serta kemampuan Komponen Utama (TNI)',
                'c'     => 'Menggantikan tugas pokok TNI sebagai komponen utama pertahanan negara di masa damai',
                'd'     => 'Hanya diperuntukkan bagi purnawirawan TNI dan Polri yang telah pensiun',
                'e'     => 'Dapat dikerahkan sewaktu-waktu oleh pemerintah daerah tanpa keputusan Presiden dan persetujuan DPR',
                'exp'   => 'UU No. 23 Tahun 2019 menegaskan bahwa Komcad bersifat **sukarela**, dipersiapkan untuk dikerahkan melalui **mobilisasi** oleh Presiden dengan persetujuan DPR guna memperkuat Komponen Utama (TNI).',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-014', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'UU No. 23 Tahun 2019 — Status Hukum Anggota Komcad',
                'q'     => 'Seorang ASN atau karyawan swasta yang telah ditetapkan sebagai anggota Komponen Cadangan (Komcad) tetap memiliki kepastian status hukum dalam kehidupan sehari-hari. Pernyataan yang **tepat** mengenai status anggota Komcad pada masa aktif dan masa tidak aktif adalah...',
                'a'     => 'Selama menjadi anggota Komcad, yang bersangkutan harus berhenti permanen dari pekerjaan sipilnya',
                'b'     => 'Pada masa tidak aktif, anggota Komcad tetap tunduk sepenuhnya pada hukum militer dan wajib mengenakan seragam dinas militer setiap hari',
                'c'     => 'Pada masa aktif pelatihan atau mobilisasi, hak kepegawaian dan status pekerjaan sipilnya otomatis terputus',
                'd'     => 'Anggota Komcad berhak membawa senjata dinas pulang ke rumah saat masa tidak aktif',
                'e'     => 'Pada masa aktif (pelatihan/mobilisasi) tunduk pada hukum militer dengan tetap dilindungi status pekerjaan/haknya, sedangkan pada masa tidak aktif kembali beraktivitas sebagai warga sipil dan tunduk pada hukum sipil',
                'exp'   => 'Sesuai UU PSDN, anggota Komcad hanya tunduk pada hukum militer pada **masa aktif** (pelatihan penyegaran/mobilisasi) tanpa kehilangan status pekerjaan/pendidikannya, dan kembali sebagai **warga sipil** pada masa tidak aktif.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-015', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Partisipasi Warga Sipil Hadapi Ancaman Nonmiliter',
                'q'     => 'Ketika terjadi bencana hidrometeorologi besar yang memutus jalur logistik sekaligus memicu maraknya hoaks mengenai kelangkaan bahan pokok, wujud nyata **bela negara warga sipil dan ASN** yang paling tepat sesuai konteks ancaman nonmiliter adalah...',
                'a'     => 'Memborong bahan kebutuhan pokok sebanyak-banyaknya untuk persediaan keluarga sendiri',
                'b'     => 'Menunggu seluruh penanganan diselesaikan oleh personel militer tanpa mengambil peran apa pun',
                'c'     => 'Berpartisipasi dalam relawan tanggap darurat sesuai keahlian, menjaga distribusi logistik yang adil, serta menyaring dan meluruskan informasi resmi agar masyarakat tetap tenang',
                'd'     => 'Menyebarkan pesan berantai tentang isu kelangkaan pangan agar warga segera panik dan waspada',
                'e'     => 'Menutup akses posko bantuan bagi warga dari kecamatan lain yang terdampak',
                'exp'   => 'Bela negara terhadap ancaman nonmiliter (bencana & disinformasi) diwujudkan melalui **solidaritas kemanusiaan, kesiapsiagaan sipil, dan ketahanan informasi** sesuai profesi masing-masing.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 27 ayat (3) & Pasal 30',
                'q'     => 'Sistem Pertahanan dan Keamanan Rakyat Semesta (**Sishankamrata**) yang diamanatkan Pasal 30 ayat (2) UUD NRI Tahun 1945 menempatkan komponen bangsa dalam pembagian peran konstitusional, yaitu...',
                'a'     => 'TNI dan Kepolisian Negara Republik Indonesia sebagai kekuatan utama, sedangkan rakyat sebagai kekuatan pendukung',
                'b'     => 'Rakyat sebagai kekuatan utama tempur, sedangkan TNI dan Polri sebagai kekuatan cadangan administratif',
                'c'     => 'TNI sebagai satu-satunya pihak yang berkewajiban membela negara tanpa keterlibatan sipil',
                'd'     => 'Pemerintah daerah sebagai pemegang komando pertahanan militer di wilayah masing-masing',
                'e'     => 'Kepolisian Negara RI sebagai kekuatan utama pertahanan perang terbuka antarnegara',
                'exp'   => 'Pasal 30 ayat (2) UUD 1945 menyatakan usaha pertahanan dan keamanan negara dilaksanakan melalui **Sishankamrata** oleh TNI dan Polri sebagai **kekuatan utama**, dan rakyat sebagai **kekuatan pendukung**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-017', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Lima Nilai Dasar Bela Negara',
                'q'     => 'Salah satu dari lima nilai dasar bela negara adalah **memiliki kemampuan awal bela negara**, baik secara psikis maupun fisik. Implementasi paling tepat dari nilai tersebut dalam keseharian seorang ASN sipil adalah...',
                'a'     => 'Mengikuti pelatihan senjata api ilegal di luar pengawasan negara agar siap menghadapi bahaya',
                'b'     => 'Menghafal seluruh teks pidato kenegaraan tanpa menerapkan disiplin kerja di kantor',
                'c'     => 'Menolak penggunaan teknologi modern dalam pelayanan demi menjaga kebiasaan lama',
                'd'     => 'Menjaga kesehatan jasmani dan mental, menguasai kompetensi profesi serta literasi digital, bersikap tangguh menghadapi tekanan kerja, dan siap siaga saat kondisi darurat',
                'e'     => 'Bekerja lembur terus-menerus tanpa memperhatikan kesehatan fisik maupun keselamatan kerja',
                'exp'   => '**Kemampuan awal bela negara** secara fisik diwujudkan melalui kebugaran jasmani/kesiapsiagaan, sedangkan secara psikis melalui kecerdasan emosional, penguasaan keahlian profesi, dan ketangguhan mental.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK8-018', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Pengabdian Sesuai Profesi',
                'q'     => 'Dalam penanganan wabah penyakit menular berskala luas, para tenaga kesehatan di puskesmas terpencil, peneliti farmasi yang mengembangkan kemandirian obat dalam negeri, serta guru yang mengedukasi perilaku hidup bersih sejatinya sedang melaksanakan bela negara melalui jalur...',
                'a'     => 'Mobilisasi tempur militer reguler',
                'b'     => 'Diplomasi perjanjian perbatasan wilayah',
                'c'     => 'Pengabdian sesuai profesi untuk menjaga ketahanan kesehatan dan keselamatan bangsa',
                'd'     => 'Penegakan hukum pidana khusus di pengadilan',
                'e'     => 'Sentralisasi anggaran daerah ke pemerintah pusat',
                'exp'   => 'Sesuai UU No. 3 Tahun 2002 dan UU No. 23 Tahun 2019, salah satu bentuk keikutsertaan warga negara dalam bela negara adalah **pengabdian sesuai profesi** guna memperkuat ketahanan nasional di bidang kesehatan, pendidikan, dan kemandirian bangsa.',
            ],

            // === PILAR NEGARA (6 soal: TWK8-019..024) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-019', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 31 — Kebijakan Pendidikan Dasar',
                'q'     => 'Pasal 31 ayat (4) UUD NRI Tahun 1945 mengamanatkan negara memprioritaskan **anggaran pendidikan sekurang-kurangnya 20% dari APBN serta dari APBD**. Makna konstitusional kebijakan tersebut bagi penyelenggaraan negara adalah...',
                'a'     => 'Menjadikan pendidikan sebagai sektor komersial utama untuk meningkatkan laba badan usaha negara',
                'b'     => 'Membebaskan pemerintah daerah dari kewajiban membiayai sekolah dasar negeri',
                'c'     => 'Memusatkan seluruh anggaran pendidikan hanya untuk pembangunan gedung perkantoran pusat',
                'd'     => 'Menjamin pemenuhan hak dasar setiap warga negara atas pendidikan yang merata dan bermutu guna mencerdaskan kehidupan bangsa',
                'e'     => 'Mengurangi alokasi layanan kesehatan dasar demi membiayai pendidikan di kota besar saja',
                'exp'   => 'Amanat *mandatory spending* minimal 20% dalam **Pasal 31 ayat (4) UUD 1945** memastikan negara konsisten menjamin hak konstitusional warga negara atas pendidikan (Pasal 31 ayat 1–2) serta tujuan mencerdaskan kehidupan bangsa.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-020', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 34 ayat (2) & (3) — Jaminan Sosial & Kesehatan',
                'q'     => 'Penyelenggaraan **Program Jaminan Kesehatan Nasional (JKN)** yang disertai skema Penerima Bantuan Iuran (PBI) bagi masyarakat tidak mampu serta pembangunan puskesmas hingga wilayah kepulauan merupakan perwujudan langsung amanat konstitusi, yaitu...',
                'a'     => 'Pasal 34 ayat (2) dan ayat (3) UUD NRI Tahun 1945 tentang sistem jaminan sosial dan tanggung jawab negara menyediakan fasilitas pelayanan kesehatan yang layak',
                'b'     => 'Pasal 28 ayat (1) UUD NRI Tahun 1945 tentang kemerdekaan berserikat dan berkumpul',
                'c'     => 'Pasal 30 ayat (3) UUD NRI Tahun 1945 tentang tugas pokok Tentara Nasional Indonesia',
                'd'     => 'Pasal 23 ayat (1) UUD NRI Tahun 1945 tentang mekanisme pembahasan APBN bersama DPD',
                'e'     => 'Pasal 36A UUD NRI Tahun 1945 tentang lambang negara Garuda Pancasila',
                'exp'   => '**Pasal 34 ayat (2)** mengamanatkan negara mengembangkan sistem jaminan sosial bagi seluruh rakyat, sedangkan **Pasal 34 ayat (3)** menegaskan negara bertanggung jawab atas penyediaan fasilitas pelayanan kesehatan dan fasilitas pelayanan umum yang layak.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-021', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 34 ayat (1) & Pancasila Sila ke-5',
                'q'     => 'Program rehabilitasi sosial bagi anak terlantar, bantuan pemenuhan kebutuhan dasar bagi lansia miskin, serta pelatihan kemandirian ekonomi keluarga prasejahtera merupakan konkretisasi dari konsep **negara kesejahteraan (*welfare state*)** yang berlandaskan...',
                'a'     => 'Pasal 29 ayat (1) UUD 1945 dan Sila ke-1 Pancasila semata',
                'b'     => 'Pasal 35 UUD 1945 tentang bendera negara',
                'c'     => 'Prinsip pasar bebas mutlak tanpa intervensi kebijakan sosial negara',
                'd'     => 'Pasal 18B ayat (1) UUD 1945 tentang satuan pemerintahan daerah bersifat khusus',
                'e'     => 'Pasal 34 ayat (1) UUD NRI Tahun 1945 (*fakir miskin dan anak-anak terlantar dipelihara oleh negara*) serta Sila ke-5 Pancasila',
                'exp'   => 'Pasal 34 ayat (1) UUD 1945 dan **Sila ke-5 Pancasila** (*Keadilan sosial bagi seluruh rakyat Indonesia*) menegaskan peran aktif negara melindungi kelompok rentan sekaligus memberdayakan mereka secara bermartabat.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-022', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 32 — Kebudayaan & Bahasa Daerah',
                'q'     => 'Pemerintah daerah menerbitkan peraturan revitalisasi bahasa daerah melalui muatan lokal sekolah serta mendukung ruang ekspresi seni masyarakat adat. Kebijakan publik ini sejalan dengan amanat **Pasal 32 UUD NRI Tahun 1945**, yaitu...',
                'a'     => 'Menjadikan bahasa daerah menggantikan kedudukan bahasa Indonesia dalam dokumen resmi negara',
                'b'     => 'Negara memajukan kebudayaan nasional Indonesia di tengah peradaban dunia serta menghormati dan memelihara bahasa daerah sebagai kekayaan budaya nasional',
                'c'     => 'Menyeragamkan seluruh ekspresi seni daerah agar hanya memiliki satu corak tunggal',
                'd'     => 'Membatasi kebebasan masyarakat mengembangkan nilai budaya lokal di ruang publik',
                'e'     => 'Menghapus unsur budaya daerah dari kurikulum pendidikan nasional',
                'exp'   => '**Pasal 32 ayat (1)** menjamin kebebasan masyarakat memelihara dan mengembangkan nilai budaya dalam rangka pemajuan kebudayaan nasional, sedangkan **Pasal 32 ayat (2)** menegaskan negara menghormati dan memelihara bahasa daerah sebagai kekayaan budaya nasional.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-023', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'UUD NRI Tahun 1945 Pasal 33 — Demokrasi Ekonomi & Pelayanan Dasar',
                'q'     => 'Pengelolaan air bersih perkotaan, pasokan listrik nasional, dan sumber daya alam strategis harus tetap berada dalam penguasaan dan regulasi negara agar tarifnya terjangkau masyarakat luas serta tidak merusak kelestarian lingkungan. Prinsip konstitusional ini tercermin dalam **Pasal 33 ayat (2), (3), dan (4) UUD NRI Tahun 1945**, yaitu...',
                'a'     => 'Privatisasi mutlak seluruh cabang produksi vital kepada pemilik modal terbesar',
                'b'     => 'Eksploitasi sumber daya alam maksimal tanpa mempertimbangkan daya dukung lingkungan',
                'c'     => 'Cabang produksi yang menguasai hajat hidup orang banyak dikuasai negara untuk sebesar-besar kemakmuran rakyat dengan prinsip berkelanjutan dan berwawasan lingkungan',
                'd'     => 'Pelarangan seluruh bentuk koperasi dan usaha mikro beroperasi di sektor publik',
                'e'     => 'Penghapusan peran negara dalam mengawasi monopoli kebutuhan dasar warga',
                'exp'   => 'Pasal 33 ayat (2)–(3) menegaskan penguasaan negara atas cabang produksi vital dan sumber daya alam untuk **sebesar-besar kemakmuran rakyat**, dan ayat (4) meneguhkan asas demokrasi ekonomi yang **berkelanjutan dan berwawasan lingkungan**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK8-024', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Hierarki Nilai Pancasila & Kebijakan Publik',
                'q'     => 'Dalam perumusan kebijakan publik layanan dasar di daerah, DPRD dan kepala daerah wajib memastikan peraturan daerah tidak bertentangan dengan Pancasila dan UUD NRI Tahun 1945. Secara tata hukum nasional, kedudukan **Pancasila** dalam hal ini adalah sebagai...',
                'a'     => 'Sumber dari segala sumber hukum negara (*Staatsfundamentalnorm*) yang menjiwai seluruh norma perundang-undangan dan kebijakan publik',
                'b'     => 'Peraturan pelaksana teknis setingkat peraturan menteri yang dapat diubah sesuai kebutuhan daerah',
                'c'     => 'Pedoman moral tidak mengikat yang terpisah dari penyusunan undang-undang dan peraturan daerah',
                'd'     => 'Konvensi ketatanegaraan yang hanya berlaku bagi lembaga eksekutif di tingkat pusat',
                'e'     => 'Dokumen sejarah yang tidak memiliki konsekuensi hukum dalam pengujian peraturan daerah',
                'exp'   => 'Sesuai Pasal 2 UU No. 12 Tahun 2011 tentang Pembentukan Peraturan Perundang-undangan, **Pancasila merupakan sumber segala sumber hukum negara**, sehingga setiap kebijakan publik dan Perda harus selaras dengan nilai-nilainya.',
            ],

            // === BAHASA NEGARA (6 soal: TWK8-025..030) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-025', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Gagasan Pokok Paragraf',
                'q'     => 'Bacalah paragraf berikut dengan saksama!
*Integrasi data kependudukan dengan basis data kesejahteraan sosial menjadi kunci utama ketepatan sasaran bantuan pemerintah. Tanpa pemutakhiran data secara berkala di tingkat desa hingga kabupaten, keluarga yang sudah sejahtera berpotensi tetap tercatat sebagai penerima, sedangkan warga yang baru mengalami kerentanan ekonomi justru terlewat. Oleh sebab itu, sinergi verifikasi lapangan dan pemadanan NIK mutlak diperkuat agar anggaran perlindungan sosial benar-benar dirasakan oleh pihak yang berhak.*

**Gagasan pokok** paragraf tersebut adalah...',
                'a'     => 'Anggaran perlindungan sosial pemerintah selalu mengalami penurunan setiap tahun',
                'b'     => 'Integrasi dan pemutakhiran data kependudukan merupakan kunci ketepatan sasaran bantuan sosial pemerintah',
                'c'     => 'Pemerintah desa tidak memiliki kewenangan dalam mendata warganya sendiri',
                'd'     => 'Keluarga sejahtera berhak menerima bantuan sosial apabila memiliki NIK yang aktif',
                'e'     => 'Pemadanan NIK hanya diperlukan pada saat terjadi bencana alam di kabupaten',
                'exp'   => 'Paragraf tersebut berpola deduktif-variatif dengan inti pembahasan pada kalimat pertama yang ditegaskan kembali di akhir: **integrasi dan pemutakhiran data kependudukan sebagai kunci ketepatan sasaran bantuan sosial**.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-026', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Simpulan Teks Kebijakan Publik',
                'q'     => 'Bacalah teks berikut!
*Selama tiga tahun terakhir, tiga kabupaten yang mengalokasikan dana desa untuk penguatan posyandu, deteksi dini hipertensi, dan sanitasi air bersih mencatat penurunan angka rawat inap rujukan rumah sakit hingga 28 persen. Sebaliknya, daerah yang masih memusatkan anggaran kesehatan hampir seluruhnya pada pengadaan alat medis kuratif di rumah sakit tetap mengalami lonjakan antrean pasien kronis.*

**Simpulan** yang paling tepat dan sesuai isi teks tersebut adalah...',
                'a'     => 'Rumah sakit rujukan tidak lagi membutuhkan peralatan medis modern untuk menangani pasien',
                'b'     => 'Dana desa seharusnya dihapuskan dari program pembangunan infrastruktur fisik',
                'c'     => 'Penyakit kronis hanya muncul di daerah yang tidak memiliki rumah sakit umum daerah',
                'd'     => 'Program posyandu dapat menyembuhkan seluruh penyakit berat tanpa peran dokter spesialis',
                'e'     => 'Investasi pada layanan kesehatan preventif dan sanitasi dasar efektif menekan beban layanan rujukan rumah sakit',
                'exp'   => 'Perbandingan dua kelompok daerah pada teks menunjukkan hubungan sebab-akibat yang jelas: **penguatan upaya preventif (posyandu, deteksi dini, sanitasi)** secara nyata menurunkan beban rawat inap rujukan rumah sakit.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-027', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Kalimat Efektif Naskah Dinas',
                'q'     => 'Perhatikan kalimat tidak efektif dalam draf surat edaran berikut:
*"Bagi seluruh para kepala bidang di lingkungan dinas diharap agar supaya segera menyerahkan laporan realisasi anggaran paling lambat pada hari Jumat."*

Perbaikan menjadi **kalimat efektif** yang paling tepat sesuai kaidah bahasa Indonesia baku adalah...',
                'a'     => 'Bagi seluruh kepala bidang di lingkungan dinas diharapkan agar segera menyerahkan laporan realisasi anggaran paling lambat hari Jumat.',
                'b'     => 'Kepada para kepala bidang di lingkungan dinas diharap supaya segera menyerahkan laporan realisasi anggaran paling lambat pada hari Jumat.',
                'c'     => 'Seluruh kepala bidang di lingkungan dinas diharapkan segera menyerahkan laporan realisasi anggaran paling lambat hari Jumat.',
                'd'     => 'Untuk seluruh para kepala bidang di lingkungan dinas diharap agar menyerahkan laporan realisasi anggaran paling lambat Jumat.',
                'e'     => 'Seluruh para kepala bidang di lingkungan dinas agar supaya segera menyerahkan laporan realisasi anggaran paling lambat hari Jumat.',
                'exp'   => 'Kalimat efektif menghilangkan **preposisi di awal subjek** (*Bagi/Kepada/Untuk*), menghindari **pleonasme** (*seluruh para* dan *agar supaya*), serta memakai predikat baku (*diharapkan*). Opsi C paling ringkas, jelas subjek-predikatnya, dan baku.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-028', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Kaidah EYD V (Huruf Miring, Angka, & Mata Uang)',
                'q'     => 'Manakah penulisan kalimat laporan kebijakan publik yang **sepenuhnya sesuai dengan kaidah EYD V**?',
                'a'     => 'Pemerintah mengalokasikan dana Rp. 25.000.000,00 untuk program "public hearing" di 5 kecamatan.',
                'b'     => 'Pemerintah mengalokasikan dana Rp25.000.000,- untuk program *public hearing* di 5 kecamatan.',
                'c'     => 'Pemerintah mengalokasikan dana Rp 25.000.000,00 untuk program *public hearing* di lima kecamatan.',
                'd'     => 'Pemerintah mengalokasikan dana Rp25.000.000,00 untuk program *public hearing* di lima kecamatan.',
                'e'     => 'Pemerintah mengalokasikan dana Rp.25.000.000,00 untuk program public hearing di lima kecamatan.',
                'exp'   => 'Sesuai **EYD V**: (1) simbol mata uang ditulis **tanpa titik dan tanpa spasi** sebelum angka (`Rp25.000.000,00`), (2) ungkapan bahasa asing ditulis miring (*public hearing*), dan (3) bilangan yang dapat dinyatakan dengan satu kata ditulis dengan huruf (*lima kecamatan*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-029', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Kata Baku KBBI',
                'q'     => 'Kelompok kata yang **seluruhnya merupakan kata baku** sesuai Kamus Besar Bahasa Indonesia (KBBI) untuk penyusunan dokumen kebijakan publik adalah...',
                'a'     => 'analisis, risiko, standardisasi, praktik, izin, objektif',
                'b'     => 'analisa, risiko, standarisasi, praktek, izin, objektif',
                'c'     => 'analisis, resiko, standardisasi, praktik, ijin, obyektif',
                'd'     => 'analisa, resiko, standarisasi, praktik, izin, obyektif',
                'e'     => 'analisis, risiko, standarisasi, praktek, izin, objektif',
                'exp'   => 'Bentuk baku KBBI adalah **analisis** (bukan *analisa*), **risiko** (bukan *resiko*), **standardisasi** (bukan *standarisasi*), **praktik** (bukan *praktek*), **izin** (bukan *ijin*), dan **objektif** (bukan *obyektif*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK8-030', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Tanda Koma EYD V',
                'q'     => 'Penggunaan **tanda koma (,)** yang paling tepat sesuai kaidah EYD V terdapat pada kalimat...',
                'a'     => 'Pelayanan akan berjalan lancar, apabila seluruh unit kerja disiplin memperbarui data.',
                'b'     => 'Apabila seluruh unit kerja disiplin memperbarui data, pelayanan akan berjalan lancar.',
                'c'     => 'Kepala Dinas menyatakan, bahwa pemutakhiran arsip selesai sebelum akhir triwulan.',
                'd'     => 'Laporan tersebut memuat anggaran pendidikan kesehatan, dan perlindungan sosial.',
                'e'     => 'Warga yang memenuhi syarat administratif, berhak memperoleh layanan gratis.',
                'exp'   => 'Sesuai **EYD V**: tanda koma dipakai untuk memisahkan **anak kalimat yang mendahului induk kalimat** (opsi B). Sebaliknya, tanda koma tidak dipakai jika induk kalimat mendahului anak kalimat (A salah), sebelum kata *bahwa* (C salah), tanpa koma antara unsur pertama-kedua perincian (D salah), atau memisahkan subjek dan predikat (E salah).',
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
