<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket2TwkSeeder extends Seeder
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

        $items = [
            // === NASIONALISME (6 soal) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme',
                'q'     => "Sebuah proyek strategis pembangunan jalan lintas kabupaten tertunda karena adanya perselisihan antarwarga dua kecamatan mengenai lokasi gerbang kawasan. Sebagai ASN perencana daerah, pendekatan yang paling mencerminkan **nasionalisme inklusif** adalah...",
                'a'     => 'Memutuskan lokasi secara sepihak berdasarkan wilayah asal pimpinan daerah agar cepat selesai',
                'b'     => 'Menunda proyek tanpa batas waktu sampai kedua kecamatan berdamai sendiri',
                'c'     => 'Memfasilitasi musyawarah lintas tokoh masyarakat dengan data kajian manfaat ekonomi bersama bagi seluruh warga',
                'd'     => 'Memindahkan seluruh anggaran ke proyek lain yang tidak memerlukan koordinasi masyarakat',
                'e'     => 'Menyerahkan penentuan lokasi sepenuhnya kepada kontraktor pelaksana proyek',
                'exp'   => 'Nasionalisme inklusif menempatkan kepentingan bangsa dan persatuan di atas sentimen kedaerahan melalui dialog partisipatif yang objektif dan berkeadilan.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-002', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'Sejarah Pergerakan Nasional & Sumpah Pemuda 1928',
                'q'     => "Makna strategis pergeseran perjuangan bangsa Indonesia setelah berdirinya Budi Utomo (1908) hingga ikrar Sumpah Pemuda (1928) adalah...",
                'a'     => 'Perjuangan fisik bersenjata di tiap kerajaan digantikan sepenuhnya oleh diplomasi luar negeri',
                'b'     => 'Kesadaran perjuangan berkembang dari sifat kedaerahan menuju persatuan nasional lintas suku dan organisasi modern',
                'c'     => 'Organisasi pemuda menghapus seluruh budaya lokal demi menyeragamkan identitas daerah',
                'd'     => 'Pemerintah kolonial secara sukarela menyerahkan kewenangan legislatif kepada kaum terpelajar',
                'e'     => 'Perjuangan kemerdekaan hanya dipimpin oleh tokoh dari satu wilayah kepulauan tertentu',
                'exp'   => 'Tonggak 1908–1928 mengubah corak perlawanan yang sebelumnya sporadis dan kedaerahan menjadi gerakan kebangsaan yang terorganisir dan bersatu.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-003', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'KepmenPANRB 321/2024 — Pengamalan Sila ke-3 Pancasila',
                'q'     => "Dalam pengadaan seragam dan perlengkapan kantor pemerintahan, panitia menemukan produk UMKM dalam negeri yang memenuhi standar kualitas dengan harga sedikit lebih tinggi 4% dibandingkan produk impor. Keputusan yang paling selaras dengan semangat **nasionalisme ekonomi** dan aturan pengadaan pemerintah adalah...",
                'a'     => 'Tetap memilih produk impor semata-mata karena selisih harga lebih murah',
                'b'     => 'Membatalkan pengadaan seragam sepanjang tahun anggaran',
                'c'     => 'Memilih produk impor lalu mengganti labelnya dengan merek lokal',
                'd'     => 'Memprioritaskan produk dalam negeri sesuai kebijakan P3DN (Peningkatan Penggunaan Produk Dalam Negeri) dan preferensi TKDN',
                'e'     => 'Membagi anggaran tanpa dokumen spesifikasi agar semua vendor puas',
                'exp'   => 'Kebijakan P3DN dan preferensi harga TKDN mendorong belanja pemerintah menggerakkan industri nasional dan UMKM sebagai wujud nyata cinta tanah air.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-004', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'Wawasan Nusantara & Bhinneka Tunggal Ika',
                'q'     => "Konsep **Wawasan Nusantara** memandang wilayah darat, laut, dan udara Indonesia sebagai satu kesatuan yang utuh. Implikasi utama Deklarasi Djuanda 13 Desember 1957 bagi kedaulatan RI adalah...",
                'a'     => 'Laut di antara pulau-pulau bukan lagi pemisah melainkan penghubung yang termasuk perairan kedaulatan NKRI',
                'b'     => 'Setiap provinsi berhak menutup jalur pelayaran internasional secara sepihak',
                'c'     => 'Batas laut teritorial Indonesia dipersempit menjadi 3 mil laut dari garis pantai',
                'd'     => 'Seluruh kapal asing dilarang melintas meski dengan hak lintas damai',
                'e'     => 'Pulau-pulau terluar diserahkan pengelolaannya kepada negara tetangga terdekat',
                'exp'   => 'Deklarasi Djuanda melahirkan prinsip negara kepulauan (*archipelagic state*) yang diakui UNCLOS 1982: laut antar-pulau adalah pemersatu wilayah NKRI.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-005', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'KepmenPANRB 321/2024 — Nasionalisme Digital',
                'q'     => "Sebuah akun media sosial menyebarkan narasi provokatif yang mempertentangkan dua kelompok etnis di daerah rawan konflik menjelang pemilu daerah. Sikap paling tepat ASN dalam menjaga persatuan di ruang digital adalah...",
                'a'     => 'Ikut membagikan unggahan tersebut di grup keluarga agar semua orang waspada',
                'b'     => 'Membalas kolom komentar dengan kata-kata keras terhadap kelompok tertentu',
                'c'     => 'Membiarkan saja karena media sosial dianggap ranah pribadi di luar urusan negara',
                'd'     => 'Membuat akun anonim untuk menyerang balik pembuat konten tersebut',
                'e'     => 'Tidak menyebarkan ulang, melaporkan konten ke kanal aduan resmi (Komdigi/platform), dan membagikan informasi terverifikasi yang menyejukkan',
                'exp'   => 'ASN berperan sebagai perekat dan pemersatu bangsa (UU ASN) termasuk di ruang siber dengan menghentikan rantai hoaks SARA dan mengedepankan klarifikasi resmi.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK2-006', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'Sejarah Proklamasi & Pembentukan NKRI',
                'q'     => "Alasan mendasar para pendiri bangsa menyepakati perubahan tujuh kata pada sila pertama Piagam Jakarta pada 18 Agustus 1945 menjadi *Ketuhanan Yang Maha Esa* adalah...",
                'a'     => 'Desakan langsung dari tentara Sekutu sebelum mendarat di Jakarta',
                'b'     => 'Keinginan untuk meniru konstitusi negara-negara Eropa Barat',
                'c'     => 'Komitmen kebangsaan yang luhur untuk menjaga keutuhan dan persatuan seluruh wilayah Indonesia yang majemuk',
                'd'     => 'Keterbatasan waktu sidang PPKI sehingga naskah dipersingkat',
                'e'     => 'Penghapusan peran nilai-nilai agama dalam kehidupan bernegara',
                'exp'   => 'Tokoh Islam dan nasionalis mengutamakan persatuan NKRI di atas kepentingan golongan sehingga seluruh rakyat Indonesia dari Sabang sampai Merauke merasa memiliki negara bersama.',
            ],

            // === INTEGRITAS (6 soal) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'UU No. 20/2001 tentang Tipikor — Gratifikasi',
                'q'     => "Setelah menyelesaikan audit kepatuhan sebuah perusahaan rekanan pemerintah, seorang auditor ASN menerima kiriman parsel mewah senilai Rp3.500.000 di rumahnya yang diantar kurir tanpa pemberitahuan sebelumnya. Tindakan paling berintegritas sesuai peraturan perundang-undangan adalah...",
                'a'     => 'Menyimpannya di rumah karena diberikan di luar jam kerja kantor',
                'b'     => 'Membagikannya langsung kepada tetangga sekitar agar tidak mubazir',
                'c'     => 'Menganggapnya wajar sebagai ucapan terima kasih biasa selama laporan audit sudah final',
                'd'     => 'Menolak jika memungkinkan atau segera melaporkannya kepada Unit Pengendalian Gratifikasi (UPG) / KPK paling lambat 30 hari kerja sejak diterima',
                'e'     => 'Menjual parsel tersebut dan menyumbangkan uangnya tanpa catatan pelaporan',
                'exp'   => 'Sesuai Pasal 12B & 12C UU Tipikor, gratifikasi yang berhubungan dengan jabatan wajib ditolak atau dilaporkan ke KPK/UPG maksimal 30 hari kerja agar bebas dari pidana suap.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-008', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'Nilai Dasar ASN BerAKHLAK & Kode Etik',
                'q'     => "Seorang pejabat pengadaan mengetahui bahwa salah satu peserta tender adalah perusahaan milik adik iparnya. Agar integritas dan prinsip *good governance* tetap terjaga, tindakan yang wajib dilakukannya adalah...",
                'a'     => 'Menyatakan adanya benturan kepentingan (*conflict of interest*) secara tertulis dan mengundurkan diri dari tim evaluasi tender tersebut',
                'b'     => 'Tetap menjadi ketua panitia sambil berjanji dalam hati akan bersikap objektif',
                'c'     => 'Membocorkan harga perkiraan sendiri (HPS) kepada semua peserta agar terlihat adil',
                'd'     => 'Meluluskan perusahaan adik ipar jika penawarannya tidak terlalu mahal',
                'e'     => 'Menggugurkan perusahaan adik ipar secara diam-diam tanpa alasan administratif',
                'exp'   => 'Deklarasi benturan kepentingan dan *recusal* (mengundurkan diri dari proses penilaian) adalah standar integritas tertinggi untuk mencegah penyalahgunaan wewenang.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-009', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'Sembilan Nilai Antikorupsi KPK',
                'q'     => "Perhatikan perilaku berikut:\n1. Menyelesaikan laporan pertanggungjawaban perjalanan dinas sesuai bukti pengeluaran riil.\n2. Mengembalikan sisa uang muka kegiatan ke kas negara tepat waktu.\n3. Menolak menandatangani kuitansi fiktif meski diminta rekan satu tim.\n\nKetiga perilaku tersebut paling tepat mencerminkan nilai inti integritas berupa...",
                'a'     => 'Kerja keras dan kesederhanaan',
                'b'     => 'Kejujuran, akuntabilitas, dan keberanian moral',
                'c'     => 'Kepedulian sosial dan solidaritas korps',
                'd'     => 'Kemandirian dan kreativitas anggaran',
                'e'     => 'Kepatuhan mutlak terhadap permintaan rekan kerja',
                'exp'   => 'Integritas memadukan keselarasan antara pikiran, perkataan, dan tindakan: jujur terhadap bukti riil, akuntabel pada keuangan negara, dan berani menolak penyimpangan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-010', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'PP No. 94/2021 tentang Disiplin PNS',
                'q'     => "Seorang pegawai menemukan kesalahan perhitungan tunjangan di slip gajinya yang membuatnya menerima kelebihan transfer sebesar Rp1.200.000 dari bendahara. Sikap yang paling menunjukkan integritas ASN adalah...",
                'a'     => 'Mendiamkannya karena kesalahan berasal dari pihak bendahara',
                'b'     => 'Menggunakan uang tersebut terlebih dahulu dan mengembalikannya jika ditagih',
                'c'     => 'Menanyakan kepada rekan lain apakah mereka juga mendapat kelebihan agar tidak mencolok',
                'd'     => 'Menyimpan uang tersebut sampai akhir tahun anggaran',
                'e'     => 'Segera melapor kepada bendahara pengeluaran untuk melakukan koreksi dan mengembalikan kelebihan bayar ke kas negara',
                'exp'   => 'Kejujuran sejati teruji ketika tidak ada orang lain yang mengetahui; kelebihan bayar dari kas negara bukan hak pegawai dan wajib segera dilaporkan serta dikembalikan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-011', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'Sistem Pelaporan Pelanggaran (Whistleblowing System)',
                'q'     => "Ketika Anda menemukan indikasi manipulasi data penerima bantuan sosial yang melibatkan atasan langsung di instansi Anda, langkah paling tepat yang menggabungkan integritas dan prosedur hukum adalah...",
                'a'     => 'Mengunggah seluruh dokumen internal instansi secara terbuka ke media sosial pribadi',
                'b'     => 'Menutup mata demi menjaga keharmonisan hubungan kerja dengan atasan',
                'c'     => 'Mengumpulkan bukti yang valid lalu melaporkannya melalui kanal *Whistleblowing System* (WBS) resmi Inspektorat / APIP',
                'd'     => 'Menegur atasan di depan masyarakat penerima bantuan agar mendapat dukungan publik',
                'e'     => 'Meminta sebagian dana bantuan agar bersedia tidak melapor',
                'exp'   => 'Kanal WBS resmi melindungi kerahasiaan pelapor sekaligus memastikan proses pemeriksaan berjalan objektif, berbasis bukti, dan sesuai koridor hukum.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK2-012', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'UU No. 20/2023 tentang ASN — Netralitas',
                'q'     => "Menjelang pilkada serentak, seorang ASN diajak berfoto bersama salah satu pasangan calon sambil menunjukkan gestur angka tertentu yang merupakan nomor urut pasangan calon. Tindakan yang sesuai dengan integritas dan asas netralitas ASN adalah...",
                'a'     => 'Menolak secara sopan untuk berfoto dengan simbol dukungan politik dan menjelaskan kewajiban netralitas ASN',
                'b'     => 'Tetap ikut berfoto selama tidak memakai seragam dinas',
                'c'     => 'Mengikuti foto tersebut asal tidak diunggah ke akun pribadinya',
                'd'     => 'Meminta izin cuti satu hari agar bebas berkampanye untuk pasangan calon',
                'e'     => 'Berfoto dengan syarat semua pasangan calon lain juga berfoto dengannya',
                'exp'   => 'Asas netralitas ASN berlaku melekat baik di dalam maupun di luar jam kerja; ASN dilarang menunjukkan keberpihakan simbolik maupun terbuka kepada peserta pemilu/pilkada.',
            ],

            // === BELA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-013', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'UUD NRI 1945 Pasal 27 Ayat (3) & UU No. 23/2019 PSDN',
                'q'     => "Berdasarkan Pasal 27 ayat (3) UUD NRI Tahun 1945 dan UU No. 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional, keikutsertaan warga negara dalam upaya bela negara dilaksanakan melalui hal-hal berikut, **kecuali**...",
                'a'     => 'Pendidikan kewarganegaraan',
                'b'     => 'Pembentukan milisi bersenjata independen di luar kendali negara',
                'c'     => 'Pelatihan dasar kemiliteran secara wajib',
                'd'     => 'Pengabdian sebagai prajurit TNI secara sukarela atau wajib',
                'e'     => 'Pengabdian sesuai dengan profesi',
                'exp'   => 'Sesuai UU PSDN, jalur bela negara mencakup pendidikan kewarganegaraan, pelatihan dasar kemiliteran, pengabdian TNI, dan pengabdian sesuai profesi. Milisi liar di luar negara melanggar hukum.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-014', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'KepmenPANRB 321/2024 — Ancaman Non-Militer',
                'q'     => "Serangan *ransomware* yang melumpuhkan pusat data layanan publik dan kebocoran data kependudukan merupakan contoh ancaman terhadap kedaulatan negara di era modern. Wujud nyata **bela negara sesuai profesi** bagi ASN pengelola sistem informasi adalah...",
                'a'     => 'Menunggu instruksi kementerian pusat tanpa melakukan pencadangan data lokal',
                'b'     => 'Menyimpan kata sandi server bersama di grup chat agar mudah diakses siapa saja',
                'c'     => 'Mematikan seluruh layanan digital dan kembali ke sistem kertas secara permanen',
                'd'     => 'Menerapkan standar keamanan siber, enkripsi, *backup* berkala, dan menjaga kerahasiaan data warga sesuai UU PDP',
                'e'     => 'Menggunakan perangkat lunak bajakan untuk menghemat anggaran pemeliharaan',
                'exp'   => 'Pengabdian sesuai profesi di bidang teknologi informasi mencakup perlindungan infrastruktur digital dan data pribadi warga dari ancaman siber non-militer.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-015', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'Lima Nilai Dasar Bela Negara',
                'q'     => "Seorang dokter ASN yang bersedia ditempatkan di pulau terluar dengan fasilitas terbatas demi menjamin akses kesehatan warga perbatasan paling kuat mencerminkan nilai dasar bela negara...",
                'a'     => 'Kemampuan awal bela negara secara fisik semata',
                'b'     => 'Keinginan mengejar tunjangan khusus daerah terpencil',
                'c'     => 'Rela berkorban untuk bangsa dan negara',
                'd'     => 'Kewajiban hukum administratif tanpa nilai pengabdian',
                'e'     => 'Persaingan karier antar-tenaga medis',
                'exp'   => 'Kesediaan mengorbankan kenyamanan pribadi demi melayani masyarakat di wilayah 3T/perbatasan adalah teladan nyata nilai *rela berkorban untuk bangsa dan negara*.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'UUD NRI 1945 Pasal 30 Ayat (2) — Sishankamrata',
                'q'     => "Dalam Sistem Pertahanan dan Keamanan Rakyat Semesta (Sishankamrata) menurut Pasal 30 ayat (2) UUD NRI Tahun 1945, kedudukan rakyat adalah sebagai...",
                'a'     => 'Kekuatan pendukung, sedangkan TNI dan Polri sebagai kekuatan utama',
                'b'     => 'Kekuatan utama bersama pemerintah daerah, sedangkan TNI sebagai cadangan',
                'c'     => 'Pengamat netral yang tidak memiliki kewajiban pertahanan',
                'd'     => 'Satu-satunya kekuatan pertahanan pada masa damai',
                'e'     => 'Pengganti fungsi Kepolisian dalam penegakan hukum pidana',
                'exp'   => 'Pasal 30 ayat (2) UUD 1945 menyatakan usaha pertahanan dan keamanan negara dilaksanakan melalui Sishankamrata oleh TNI dan Polri sebagai kekuatan utama, dan rakyat sebagai kekuatan pendukung.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-017', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'Ketahanan Nasional & Ancaman Ideologi',
                'q'     => "Upaya penyusupan paham ekstremisme yang menolak konstitusi negara dan mengajak membubarkan NKRI tergolong ancaman terhadap ketahanan nasional pada gatra...",
                'a'     => 'Demografi dan sumber daya alam',
                'b'     => 'Geografi dan batas maritim',
                'c'     => 'Ekonomi makro dan moneter',
                'd'     => 'Teknologi industri strategis',
                'e'     => 'Ideologi dan politik dalam negeri',
                'exp'   => 'Paham yang menentang Pancasila dan UUD 1945 secara langsung mengancam gatra ideologi dan stabilitas politik dalam konsep Astagatra Ketahanan Nasional.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK2-018', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'Bela Negara dalam Kehidupan Sehari-hari',
                'q'     => "Tindakan warga negara membayar pajak secara patuh dan tepat waktu merupakan bentuk konkret bela negara karena...",
                'a'     => 'Menghapus kewajiban warga negara untuk menaati peraturan lalu lintas',
                'b'     => 'Menopang pembiayaan pembangunan nasional, pendidikan, kesehatan, dan pertahanan negara',
                'c'     => 'Hanya berlaku bagi warga negara yang berstatus sebagai pegawai negeri',
                'd'     => 'Memberikan hak istimewa untuk melanggar antrean layanan publik',
                'e'     => 'Menggantikan seluruh peran sumber daya alam dalam APBN',
                'exp'   => 'Kepatuhan pajak mencerminkan sadar berbangsa dan bernegara serta berkontribusi langsung pada kemandirian fiskal untuk membiayai pelayanan publik dan pertahanan NKRI.',
            ],

            // === PILAR NEGARA (7 soal) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-019', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'UUD NRI 1945 Pasal 7A & 24C — Kewenangan MK',
                'q'     => "Berdasarkan Pasal 24C ayat (1) UUD NRI Tahun 1945, lembaga negara yang berwenang menguji undang-undang terhadap Undang-Undang Dasar serta memutus perselisihan tentang hasil pemilihan umum pada tingkat pertama dan terakhir yang putusannya bersifat final adalah...",
                'a'     => 'Mahkamah Agung (MA)',
                'b'     => 'Komisi Yudisial (KY)',
                'c'     => 'Mahkamah Konstitusi (MK)',
                'd'     => 'Majelis Permusyawaratan Rakyat (MPR)',
                'e'     => 'Dewan Perwakilan Rakyat (DPR)',
                'exp'   => 'MK berwenang menguji UU terhadap UUD, memutus sengketa kewenangan lembaga negara, memutus pembubaran parpol, memutus sengketa hasil pemilu, serta wajib memutus pendapat DPR terkait dugaan pelanggaran Presiden/Wapres.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-020', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'UUD NRI 1945 Pasal 14 — Hak Prerogatif Presiden',
                'q'     => "Dalam menjalankan kewenangan konstitusionalnya menurut Pasal 14 UUD NRI Tahun 1945, Presiden memberi **grasi dan rehabilitasi** dengan memperhatikan pertimbangan..., sedangkan memberi **amnesti dan abolisi** dengan memperhatikan pertimbangan...",
                'a'     => 'Mahkamah Agung; Dewan Perwakilan Rakyat',
                'b'     => 'Dewan Perwakilan Rakyat; Mahkamah Agung',
                'c'     => 'Mahkamah Konstitusi; Majelis Permusyawaratan Rakyat',
                'd'     => 'Komisi Yudisial; Dewan Perwakilan Daerah',
                'e'     => 'Jaksa Agung; Mahkamah Konstitusi',
                'exp'   => 'Pasal 14 ayat (1): Grasi & rehabilitasi dengan pertimbangan MA (ranah yudisial). Pasal 14 ayat (2): Amnesti & abolisi dengan pertimbangan DPR (ranah politis).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-021', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'UU No. 12/2011 jo. UU No. 13/2022 — Hierarki Perundang-undangan',
                'q'     => "Urutan hierarki peraturan perundang-undangan di Indonesia yang benar menurut Pasal 7 ayat (1) UU No. 12 Tahun 2011 adalah...",
                'a'     => 'UUD 1945 – UU/Perppu – Tap MPR – PP – Perpres – Perda',
                'b'     => 'UUD 1945 – Tap MPR – PP – UU/Perppu – Perpres – Perda',
                'c'     => 'UUD 1945 – Tap MPR – UU/Perppu – Perpres – PP – Perda',
                'd'     => 'UUD 1945 – Tap MPR – UU/Perppu – PP – Perpres – Perda Provinsi – Perda Kabupaten/Kota',
                'e'     => 'Tap MPR – UUD 1945 – UU/Perppu – PP – Perpres – Perda',
                'exp'   => 'Hierarki Pasal 7 ayat (1) UU 12/2011: (1) UUD NRI 1945, (2) Ketetapan MPR, (3) UU/Perppu, (4) Peraturan Pemerintah, (5) Peraturan Presiden, (6) Perda Provinsi, (7) Perda Kabupaten/Kota.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-022', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'UUD NRI 1945 Pasal 37 — Perubahan UUD',
                'q'     => "Menurut Pasal 37 ayat (5) UUD NRI Tahun 1945, satu-satunya ketentuan dalam UUD 1945 yang secara tegas dinyatakan **tidak dapat dilakukan perubahan** adalah...",
                'a'     => 'Masa jabatan Presiden dan Wakil Presiden',
                'b'     => 'Bentuk Negara Kesatuan Republik Indonesia',
                'c'     => 'Jumlah anggota Dewan Perwakilan Rakyat',
                'd'     => 'Sistem pemilihan kepala daerah',
                'e'     => 'Struktur kementerian negara',
                'exp'   => 'Pasal 37 ayat (5) UUD NRI 1945 menegaskan: "Khusus mengenai bentuk Negara Kesatuan Republik Indonesia tidak dapat dilakukan perubahan."',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-023', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'Pancasila — Nilai Instrumental & Praksis',
                'q'     => "Program jaminan kesehatan nasional (BPJS Kesehatan) bagi masyarakat kurang mampu melalui Penerima Bantuan Iuran (PBI) merupakan penjabaran nyata dari nilai Pancasila sila ke-5 dan amanat UUD NRI 1945 khususnya...",
                'a'     => 'Pasal 28E ayat (1) tentang kebebasan memeluk agama',
                'b'     => 'Pasal 30 ayat (1) tentang pertahanan negara',
                'c'     => 'Pasal 31 ayat (1) tentang hak atas pendidikan',
                'd'     => 'Pasal 32 ayat (1) tentang kebudayaan nasional',
                'e'     => 'Pasal 34 ayat (2) tentang sistem jaminan sosial bagi seluruh rakyat',
                'exp'   => 'Pasal 34 ayat (2) UUD 1945 mengamanatkan negara mengembangkan sistem jaminan sosial bagi seluruh rakyat dan memberdayakan masyarakat lemah dan tidak mampu.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-024', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'UUD NRI 1945 Pasal 22 — Perppu',
                'q'     => "Dalam hal ihwal kegentingan yang memaksa, Presiden berhak menetapkan Peraturan Pemerintah Pengganti Undang-Undang (Perppu). Agar tetap berlaku sebagai undang-undang, Perppu tersebut harus...",
                'a'     => 'Disahkan oleh Mahkamah Agung dalam waktu 14 hari',
                'b'     => 'Mendapat persetujuan DPD dan MPR sekaligus',
                'c'     => 'Mendapat persetujuan DPR dalam persidangan yang berikut; jika tidak disetujui maka harus dicabut',
                'd'     => 'Berlaku permanen otomatis selama Presiden masih menjabat',
                'e'     => 'Diuji terlebih dahulu oleh Komisi Yudisial sebelum diundangkan',
                'exp'   => 'Pasal 22 ayat (2) dan (3) UUD 1945 menyatakan Perppu harus mendapat persetujuan DPR dalam persidangan berikutnya; bila ditolak DPR maka Perppu wajib dicabut.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK2-025', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'UUD NRI 1945 Pasal 20A — Fungsi DPR',
                'q'     => "Hak DPR untuk melakukan penyelidikan terhadap pelaksanaan suatu undang-undang dan/atau kebijakan pemerintah yang berkaitan dengan hal penting, strategis, dan berdampak luas pada kehidupan bermasyarakat, berbangsa, dan bernegara yang diduga bertentangan dengan peraturan perundang-undangan disebut...",
                'a'     => 'Hak Angket',
                'b'     => 'Hak Interpelasi',
                'c'     => 'Hak Menyatakan Pendapat',
                'd'     => 'Hak Imunitas',
                'e'     => 'Hak Inisiatif',
                'exp'   => 'Hak Interpelasi = meminta keterangan; **Hak Angket** = melakukan penyelidikan; Hak Menyatakan Pendapat = menyatakan sikap atas kebijakan/kejadian luar biasa.',
            ],

            // === BAHASA NEGARA (5 soal) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK2-026', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'EYD Edisi V (Kemendikbudristek) — Kata Baku',
                'q'     => "Manakah kalimat berikut yang seluruh penulisan katanya **baku** sesuai KBBI dan EYD Edisi V?",
                'a'     => 'Analisa resiko proyek tersebut telah diserahkan kepada sekertaris dinas.',
                'b'     => 'Para peserta diharuskan membawa ijasah asli dan fotokopi yang telah dilegalisir.',
                'c'     => 'Instansi itu mempraktekkan sistim pelayanan terpadu secara efektip.',
                'd'     => 'Analisis risiko proyek tersebut telah diserahkan kepada sekretaris dinas sesuai jadwal.',
                'e'     => 'Jadual sosialisasi tehnik pengisian formulir akan diumumkan besok pagi.',
                'exp'   => 'Bentuk baku KBBI: *analisis* (bukan analisa), *risiko* (bukan resiko), *sekretaris* (bukan sekertaris), *jadwal* (bukan jadual), *ijazah*, *dilegalisasi*, *mempraktikkan*, *sistem*, *efektif*, *teknik*.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK2-027', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'EYD Edisi V — Kalimat Efektif',
                'q'     => "Perhatikan kalimat tidak efektif berikut:\n*\"Bagi seluruh para calon peserta seleksi yang mana belum melengkapi berkas administrasi diharapkan agar supaya segera mengunggahnya sebelum pukul 23.59 WIB.\"*\n\nPerbaikan kalimat tersebut agar menjadi **kalimat efektif** yang paling tepat adalah...",
                'a'     => 'Bagi seluruh calon peserta seleksi yang belum melengkapi berkas administrasi diharapkan segera mengunggahnya sebelum pukul 23.59 WIB.',
                'b'     => 'Seluruh calon peserta seleksi yang belum melengkapi berkas administrasi diharapkan segera mengunggahnya sebelum pukul 23.59 WIB.',
                'c'     => 'Para seluruh calon peserta seleksi yang belum melengkapi berkas administrasi agar supaya segera mengunggahnya sebelum pukul 23.59 WIB.',
                'd'     => 'Untuk calon peserta seleksi yang mana belum melengkapi berkas administrasi diharapkan segera mengunggahnya sebelum pukul 23.59 WIB.',
                'e'     => 'Calon peserta seleksi yang belum melengkapi berkas administrasi, diharapkan agar supaya segera mengunggahnya sebelum pukul 23.59 WIB.',
                'exp'   => 'Kalimat efektif menghindari preposisi di depan subjek (*bagi*), menghindari pleonasme (*seluruh para*, *agar supaya*), dan tidak memakai *yang mana* sebagai kata hubung tidak baku.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK2-028', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'EYD Edisi V — Penulisan Huruf Kapital & Gelar',
                'q'     => "Penulisan nama, gelar, dan jabatan yang **benar** sesuai kaidah EYD Edisi V adalah...",
                'a'     => 'dr. Ratna Sari, M.kes. dilantik menjadi kepala dinas kesehatan provinsi.',
                'b'     => 'Prof. Dr. Hendra Wijaya S.H., M.H. menghadiri rapat di kementerian.',
                'c'     => 'Prof. Dr. Hendra Wijaya, S.H., M.H. menghadiri rapat di Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi.',
                'd'     => 'Bapak Gubernur sedang meninjau pelayanan di Rumah Sakit Umum Daerah setempat.',
                'e'     => 'Rapat dipimpin oleh Dr. Budi Santoso, M.Si di aula gedung utama.',
                'exp'   => 'Gelar di belakang nama dipisahkan tanda koma (`, S.H., M.H.`), setiap singkatan gelar diakhiri titik (`M.Si.`), dan nama lembaga resmi pemerintah ditulis dengan huruf kapital.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK2-029', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'Penalaran Bacaan & Gagasan Utama',
                'q'     => "Bacalah paragraf berikut:\n*\"Digitalisasi arsip kepegawaian tidak hanya memangkas waktu pencarian dokumen dari hitungan jam menjadi hitungan detik, tetapi juga mengurangi risiko kerusakan berkas akibat bencana maupun usia kertas. Meski demikian, keberhasilan transformasi ini sangat bergantung pada literasi digital pegawai dan konsistensi pemutakhiran data oleh setiap unit kerja. Tanpa kedisiplinan input data, sistem secanggih apa pun hanya akan menghasilkan informasi yang usang.\"*\n\n**Gagasan utama** paragraf tersebut adalah...",
                'a'     => 'Digitalisasi arsip sepenuhnya menghilangkan kebutuhan sumber daya manusia di unit kerja',
                'b'     => 'Kerusakan berkas kertas hanya dapat dicegah dengan menyewa gudang arsip baru',
                'c'     => 'Sistem teknologi informasi modern tidak memerlukan pemutakhiran data berkala',
                'd'     => 'Pencarian dokumen kepegawaian secara manual selalu memakan waktu berhari-hari',
                'e'     => 'Manfaat besar digitalisasi arsip kepegawaian sangat ditentukan oleh literasi digital dan kedisiplinan pemutakhiran data pegawai',
                'exp'   => 'Paragraf tersebut bersifat campuran/induktif yang menekankan bahwa keunggulan digitalisasi arsip hanya terwujud jika ditopang literasi digital dan kedisiplinan pembaruan data pegawai.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK2-030', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'EYD Edisi V — Preposisi di- vs Awalan di-',
                'q'     => "Penggunaan kata depan *di* dan imbuhan *di-* yang **seluruhnya tepat** terdapat pada kalimat...",
                'a'     => 'Berkas lamaran disimpan di dalam map biru, lalu diserahkan di loket verifikasi.',
                'b'     => 'Berkas lamaran di simpan didalam map biru, lalu di serahkan diloket verifikasi.',
                'c'     => 'Berkas lamaran disimpan didalam map biru, lalu diserahkan di loket verifikasi.',
                'd'     => 'Berkas lamaran di simpan di dalam map biru, lalu diserahkan di loket verifikasi.',
                'e'     => 'Berkas lamaran disimpan di dalam map biru, lalu di serahkan diloket verifikasi.',
                'exp'   => 'Sebagai awalan kata kerja pasif, *di-* ditulis serangkai (*disimpan*, *diserahkan*). Sebagai kata depan penunjuk tempat, *di* ditulis terpisah (*di dalam*, *di loket*).',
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
                'question_svg'     => null,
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

