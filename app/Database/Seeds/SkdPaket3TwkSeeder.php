<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket3TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 3 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-001', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme',
                'q'     => 'Dalam rapat pengadaan seragam kerja dinas, tersedia dua penawaran dengan spesifikasi mutu setara: produk impor berharga sedikit lebih murah dan produk tenun UMKM lokal yang memenuhi Tingkat Komponen Dalam Negeri (TKDN). Pilihan yang paling mencerminkan **nasionalisme ekonomi** adalah...',
                'a'     => 'Memilih produk impor demi menghemat anggaran tanpa mempertimbangkan TKDN',
                'b'     => 'Memprioritaskan produk UMKM lokal sesuai ketentuan TKDN untuk menggerakkan ekonomi nasional',
                'c'     => 'Membatalkan pengadaan seragam agar tidak terjadi perdebatan di panitia',
                'd'     => 'Membeli produk impor lalu mengganti labelnya dengan merek dalam negeri',
                'e'     => 'Menyerahkan keputusan sepenuhnya kepada vendor yang menawarkan komisi terbesar',
                'exp'   => 'Implementasi nyata **nasionalisme** bagi ASN dalam pengelolaan anggaran adalah memprioritaskan produk dalam negeri/UMKM sesuai regulasi TKDN selama mutu dan ketentuan terpenuhi.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-002', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Sumpah Pemuda & Persatuan',
                'q'     => 'Makna strategis ikrar *"menjunjung bahasa persatuan, bahasa Indonesia"* dalam Kongres Pemuda II tahun 1928 bagi ketahanan bangsa di era modern adalah...',
                'a'     => 'Menghapus penggunaan seluruh bahasa daerah di lingkungan keluarga',
                'b'     => 'Melarang masyarakat mempelajari bahasa asing untuk perdagangan internasional',
                'c'     => 'Menjadikan bahasa Indonesia sebagai satu-satunya bahasa di kawasan Asia Tenggara',
                'd'     => 'Membangun jembatan komunikasi egaliter yang menyatukan keragaman suku tanpa meniadakan bahasa daerah',
                'e'     => 'Mewajibkan seluruh karya seni tradisional diterjemahkan ke bahasa Indonesia',
                'exp'   => 'Bahasa Indonesia dipilih bukan untuk menghapus bahasa daerah, melainkan sebagai **pemersatu egaliter** lintas etnis di Nusantara sambil tetap melestarikan kekayaan bahasa daerah.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-003', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Ancaman Chauvinisme',
                'q'     => 'Sikap mengagung-agungkan bangsa sendiri secara berlebihan disertai merendahkan martabat bangsa lain bertentangan dengan semangat nasionalisme Pancasila karena termasuk paham...',
                'a'     => 'Chauvinisme',
                'b'     => 'Patriotisme konstitusional',
                'c'     => 'Pluralisme budaya',
                'd'     => 'Kosmopolitanisme moderat',
                'e'     => 'Multikulturalisme',
                'exp'   => '**Chauvinisme** adalah nasionalisme sempit yang memandang rendah bangsa lain. Nasionalisme Pancasila berwatak terbuka, berperikemanusiaan (Sila ke-2), dan menghormati kesetaraan antarbangsa.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-004', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Wawasan Nusantara',
                'q'     => 'Kebijakan penetapan **BBM Satu Harga** hingga wilayah 3T (Tertinggal, Terdepan, dan Terluar) merupakan perwujudan nyata Wawasan Nusantara terutama pada aspek kesatuan...',
                'a'     => 'Pertahanan maritim semata',
                'b'     => 'Administrasi kependudukan',
                'c'     => 'Bahasa dan kesusastraan',
                'd'     => 'Sistem kepartaian nasional',
                'e'     => 'Ekonomi dan keadilan sosial bagi seluruh rakyat Indonesia',
                'exp'   => 'Wawasan Nusantara memandang seluruh kepulauan Indonesia sebagai **satu kesatuan ekonomi**, sehingga pemerataan harga energi dan keadilan sosial hingga wilayah 3T memperkuat integrasi nasional.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-005', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Politik Etis & Kebangkitan Nasional',
                'q'     => 'Berdirinya organisasi **Budi Utomo** pada 20 Mei 1908 menandai babak baru perjuangan bangsa Indonesia karena mengubah pola perlawanan dari...',
                'a'     => 'Perjuangan diplomatik menjadi perang gerilya kedaerahan',
                'b'     => 'Perjuangan berbasis organisasi modern menjadi perjuangan bersenjata tradisional',
                'c'     => 'Perlawanan fisik bersifat lokal/kedaerahan menuju pergerakan terorganisasi berwawasan kebangsaan',
                'd'     => 'Gerakan ekonomi koperasi menjadi gerakan militer terbuka',
                'e'     => 'Sistem pemerintahan republik menuju sistem kerajaan federasi',
                'exp'   => 'Sebelum 1908 perlawanan bersifat kedaerahan dan sporadis; setelah Budi Utomo lahir pergerakan **modern, terorganisasi, dan berorientasi pendidikan/kebangsaan**.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK3-006', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — ASN Perekat Bangsa',
                'q'     => 'Ketika ditempatkan di daerah perbatasan yang memiliki adat istiadat sangat berbeda dari daerah asal Anda, sikap ASN yang paling tepat sebagai perekat dan pemersatu bangsa adalah...',
                'a'     => 'Membentuk komunitas tertutup sesama perantau agar merasa lebih nyaman',
                'b'     => 'Mempelajari adat setempat, menghormati kearifan lokal, dan melayani seluruh warga tanpa diskriminasi',
                'c'     => 'Mengajukan mutasi secepatnya dengan alasan perbedaan budaya',
                'd'     => 'Meminta warga setempat menyesuaikan kebiasaan mereka dengan budaya daerah asal Anda',
                'e'     => 'Menghindari kegiatan sosial kemasyarakatan di luar jam kantor',
                'exp'   => 'UU ASN menempatkan ASN sebagai **perekat dan pemersatu bangsa**, yang diwujudkan melalui adaptasi budaya, penghormatan kearifan lokal, dan pelayanan inklusif.',
            ],

            // === INTEGRITAS (6 soal) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-007', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Gratifikasi & Pelaporan KPK',
                'q'     => 'Seorang pejabat pembuat komitmen menerima bingkisan parsel bernilai tinggi di rumahnya dari rekanan yang baru memenangkan tender proyek. Karena bingkisan diantar saat ia tidak di rumah sehingga tidak dapat ditolak langsung, tindakan berintegritas sesuai ketentuan UU Tipikor adalah...',
                'a'     => 'Membagikan isi parsel kepada tetangga agar tidak dipakai sendiri',
                'b'     => 'Menyimpan parsel tersebut karena diterima di rumah pribadi di luar jam kantor',
                'c'     => 'Mengembalikannya diam-diam setelah proyek selesai seluruhnya',
                'd'     => 'Melaporkan penerimaan gratifikasi tersebut kepada UPG/KPK paling lambat 30 hari kerja untuk ditetapkan status kepemilikannya',
                'e'     => 'Meminta rekanan mengirimkan kuitansi pembelian agar dianggap hadiah pribadi',
                'exp'   => 'Menurut Pasal 12C UU 20/2001 tentang Pemberantasan Tipikor, gratifikasi yang tidak dapat ditolak langsung **wajib dilaporkan ke KPK/UPG maksimal 30 hari kerja** sejak diterima agar tidak menjadi tindak pidana suap.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-008', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Benturan Kepentingan',
                'q'     => 'Anda ditunjuk menjadi anggota tim penilai proposal hibah penelitian, lalu menyadari bahwa salah satu proposal diajukan oleh lembaga yang dipimpin adik kandung Anda. Langkah paling berintegritas yang harus diambil adalah...',
                'a'     => 'Menyatakan secara tertulis adanya benturan kepentingan dan mengundurkan diri dari penilaian proposal tersebut',
                'b'     => 'Tetap menilai proposal adik Anda tetapi memberikan skor terendah agar terlihat objektif',
                'c'     => 'Menilai secara diam-diam tanpa memberi tahu ketua tim penilai',
                'd'     => 'Meminta anggota tim lain meloloskan proposal tersebut sebagai bentuk balas budi',
                'e'     => 'Membantu memperbaiki isi proposal adik sebelum rapat pleno penilaian',
                'exp'   => 'Prinsip tata kelola benturan kepentingan (*conflict of interest*) mewajibkan pejabat/penilai **mendeklarasikan hubungan afiliasi dan menarik diri (recusal)** dari proses pengambilan keputusan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-009', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Nilai Antikorupsi KPK',
                'q'     => 'Seorang bendahara rutin mempublikasikan realisasi anggaran kegiatan unit kerja secara terbuka pada papan informasi dan portal instansi sehingga mudah diaudit publik. Perilaku ini paling kuat mencerminkan nilai integritas...',
                'a'     => 'Kesederhanaan dan keberanian',
                'b'     => 'Kemandirian dan kepedulian',
                'c'     => 'Kejujuran, tanggung jawab, dan transparansi akuntabel',
                'd'     => 'Loyalitas mutlak kepada atasan',
                'e'     => 'Efisiensi tanpa pengawasan',
                'exp'   => 'Keterbukaan laporan keuangan merupakan manifestasi **kejujuran, tanggung jawab, dan akuntabilitas** yang menutup celah penyimpangan anggaran.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-010', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Netralitas ASN',
                'q'     => 'Menjelang Pilkada serentak, seorang ASN dimintai tolong oleh kerabat dekatnya yang menjadi calon kepala daerah untuk menyebarkan poster kampanye di grup WhatsApp warga. Sikap ASN yang paling tepat adalah...',
                'a'     => 'Membagikannya hanya di luar jam kerja menggunakan ponsel pribadi',
                'b'     => 'Membagikan poster tanpa menuliskan komentar dukungan',
                'c'     => 'Menyukai dan meneruskan unggahan kampanye secara diam-diam',
                'd'     => 'Membantu menyusun jadwal kampanye selama tidak memakai seragam dinas',
                'e'     => 'Menolak secara santun dan menjelaskan kewajiban hukum netralitas ASN dalam setiap kontestasi politik',
                'exp'   => 'Berdasarkan UU ASN dan regulasi netralitas, ASN dilarang terlibat kampanye dalam bentuk apa pun—termasuk di media sosial/grup pesan, baik di dalam maupun di luar jam kerja.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-011', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Pengelolaan BMN',
                'q'     => 'Seorang pegawai menggunakan kendaraan dinas operasional kantor untuk berlibur bersama keluarga ke luar kota pada akhir pekan dengan alasan bensin dibeli dari uang pribadi. Evaluasi integritas atas tindakan tersebut adalah...',
                'a'     => 'Dapat dibenarkan karena bahan bakar tidak membebani anggaran negara',
                'b'     => 'Melanggar prinsip akuntabilitas karena Barang Milik Negara (BMN) hanya boleh digunakan untuk kepentingan dinas',
                'c'     => 'Diperbolehkan selama kendaraan dicuci bersih sebelum hari Senin',
                'd'     => 'Sah apabila telah disetujui secara lisan oleh rekan sesama staf',
                'e'     => 'Tidak melanggar aturan selama pelat nomor kendaraan diganti sementara',
                'exp'   => 'Panduan perilaku **Akuntabel** melarang penyalahgunaan BMN untuk keperluan pribadi di luar tugas kedinasan, meskipun biaya operasionalnya ditanggung sendiri.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK3-012', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Whistleblowing System',
                'q'     => 'Saat memeriksa berkas perjalanan dinas, staf keuangan menemukan kuitansi hotel fiktif yang nilainya dinaikkan (*mark-up*) secara sistematis. Langkah berintegritas dan sesuai prosedur hukum adalah...',
                'a'     => 'Mengabaikannya karena takut dikucilkan oleh rekan sekantor',
                'b'     => 'Mengunggah foto kuitansi tersebut ke akun media sosial pribadi agar viral',
                'c'     => 'Menyetujui pencairan dengan syarat mendapat bagian dari selisih dana',
                'd'     => 'Menolak verifikasi berkas yang tidak sah dan melaporkannya melalui jalur resmi Inspektorat / *Whistleblowing System* (WBS)',
                'e'     => 'Mengubah angka di kuitansi sendiri tanpa mencatat berita acara',
                'exp'   => 'Staf berintegritas wajib **menolak pencairan fiktif** dan menempuh jalur pelaporan resmi (Inspektorat/WBS) agar penindakan berjalan objektif, terlindungi, dan berkekuatan hukum.',
            ],

            // === BELA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-013', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Landasan Konstitusional',
                'q'     => 'Ketentuan konstitusional dalam UUD NRI Tahun 1945 yang secara eksplisit menyatakan bahwa *"Setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara"* terdapat pada...',
                'a'     => 'Pasal 27 ayat (3)',
                'b'     => 'Pasal 28A',
                'c'     => 'Pasal 29 ayat (2)',
                'd'     => 'Pasal 31 ayat (1)',
                'e'     => 'Pasal 33 ayat (3)',
                'exp'   => '**Pasal 27 ayat (3) UUD 1945** mengatur hak dan kewajiban setiap warga negara dalam upaya pembelaan negara, sedangkan Pasal 30 ayat (1) mengatur usaha pertahanan dan keamanan negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-014', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Ancaman Nir-Militer Siber',
                'q'     => 'Serangan *ransomware* terhadap pusat data layanan publik nasional dan penyebaran disinformasi terstruktur untuk memecah belah masyarakat termasuk kategori ancaman terhadap kedaulatan negara yang bersifat...',
                'a'     => 'Agresi militer konvensional lintas batas',
                'b'     => 'Pelanggaran wilayah udara oleh pesawat tempur',
                'c'     => 'Ancaman nir-militer di bidang teknologi informasi dan ideologi/sosial',
                'd'     => 'Pemberontakan bersenjata separatis',
                'e'     => 'Blokade laut oleh armada asing',
                'exp'   => 'Keamanan siber dan perang informasi (*disinformation*) merupakan **ancaman nir-militer** modern yang menuntut kesiapsiagaan literasi digital dan proteksi data instansi sebagai wujud bela negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-015', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Lima Nilai Dasar Bela Negara',
                'q'     => 'Seorang tenaga kesehatan ASN secara sukarela mengajukan diri menjadi tim medis darurat di wilayah terdampak gempa bumi dengan mengesampingkan kenyamanan pribadi. Tindakan ini paling tepat mencerminkan nilai dasar bela negara berupa...',
                'a'     => 'Cinta produk lokal',
                'b'     => 'Kemampuan olah senjata',
                'c'     => 'Ketaatan membayar pajak daerah',
                'd'     => 'Penguasaan diplomasi luar negeri',
                'e'     => 'Rela berkorban untuk bangsa dan negara',
                'exp'   => 'Lima nilai dasar bela negara meliputi: cinta tanah air, sadar berbangsa & bernegara, setia pada Pancasila, **rela berkorban untuk bangsa & negara**, dan kemampuan awal bela negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-016', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Sishankamrata',
                'q'     => 'Dalam Sistem Pertahanan dan Keamanan Rakyat Semesta (**Sishankamrata**) menurut Pasal 30 ayat (2) UUD 1945, kedudukan **rakyat** adalah sebagai...',
                'a'     => 'Kekuatan utama pengganti fungsi TNI',
                'b'     => 'Kekuatan pendukung, sedangkan TNI dan Polri berperan sebagai kekuatan utama',
                'c'     => 'Komponen penentu kebijakan perang secara otonom',
                'd'     => 'Pihak netral yang tidak terlibat dalam pertahanan negara',
                'e'     => 'Pengawas operasional intelijen militer',
                'exp'   => 'Pasal 30 ayat (2) UUD 1945 menegaskan bahwa TNI dan Polri merupakan **kekuatan utama**, sedangkan rakyat merupakan **kekuatan pendukung** dalam Sishankamrata.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-017', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Kepatuhan Pajak & Kesadaran Bernegara',
                'q'     => 'Kepatuhan warga negara dan ASN dalam melaporkan SPT serta membayar pajak tepat waktu merupakan wujud bela negara dalam aspek kesadaran berbangsa dan bernegara karena...',
                'a'     => 'Pajak hanya digunakan untuk membiayai gaji aparatur pemerintah',
                'b'     => 'Pembayaran pajak menggugurkan kewajiban menaati hukum lainnya',
                'c'     => 'Warga yang membayar pajak bebas memilih aturan yang ingin dipatuhi',
                'd'     => 'Pajak menjadi tulang punggung pembiayaan pembangunan infrastruktur, pendidikan, kesehatan, dan pertahanan nasional',
                'e'     => 'Pajak hanya diwajibkan bagi pelaku usaha besar di ibu kota',
                'exp'   => 'Kesadaran membayar pajak memperkuat kemandirian fiskal negara untuk membiayai layanan publik dan ketahanan nasional tanpa ketergantungan utang berlebihan.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK3-018', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Kemampuan Awal Bela Negara',
                'q'     => 'Menjaga kebugaran jasmani, menguasai keterampilan pertolongan pertama saat bencana, serta memiliki etika literasi digital termasuk implementasi nilai dasar bela negara yakni...',
                'a'     => 'Kesetiaan pada organisasi profesi',
                'b'     => 'Sentralisasi kewenangan daerah',
                'c'     => 'Kemampuan awal bela negara secara fisik maupun nonfisik',
                'd'     => 'Mobilisasi wajib militer permanen',
                'e'     => 'Isolasi budaya dari perkembangan global',
                'exp'   => '**Kemampuan awal bela negara** mencakup kesiapsiagaan fisik (kesehatan, tanggap darurat) dan nonfisik (kecerdasan emosional, literasi digital, etika profesi).',
            ],

            // === PILAR NEGARA (6 soal) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-019', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Hierarki Peraturan Perundang-undangan',
                'q'     => 'Berdasarkan Pasal 7 ayat (1) UU Nomor 12 Tahun 2011 (beserta perubahannya), urutan hierarki peraturan perundang-undangan yang tepat dari tingkat lebih tinggi ke lebih rendah adalah...',
                'a'     => 'UUD 1945 → UU/Perppu → Tap MPR → PP → Perpres',
                'b'     => 'UUD 1945 → Tap MPR → UU/Perppu → PP → Perpres → Perda Provinsi → Perda Kab/Kota',
                'c'     => 'UUD 1945 → Tap MPR → PP → UU/Perppu → Perpres → Perda',
                'd'     => 'Tap MPR → UUD 1945 → UU/Perppu → Perpres → PP → Perda',
                'e'     => 'UUD 1945 → UU/Perppu → Perpres → PP → Perda Provinsi → Perda Kab/Kota',
                'exp'   => 'Hierarki resmi Pasal 7 ayat (1) UU 12/2011: **(1) UUD 1945, (2) Ketetapan MPR, (3) UU/Perppu, (4) Peraturan Pemerintah (PP), (5) Peraturan Presiden (Perpres), (6) Perda Provinsi, (7) Perda Kabupaten/Kota**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-020', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Kewenangan Mahkamah Konstitusi',
                'q'     => 'Jika sekelompok warga menilai suatu pasal dalam **Undang-Undang** bertentangan dengan UUD NRI Tahun 1945, lembaga negara yang berwenang melakukan uji materiil (*judicial review*) atas Undang-Undang tersebut adalah...',
                'a'     => 'Mahkamah Konstitusi (MK)',
                'b'     => 'Mahkamah Agung (MA)',
                'c'     => 'Komisi Yudisial (KY)',
                'd'     => 'Dewan Perwakilan Daerah (DPD)',
                'e'     => 'Badan Pemeriksa Keuangan (BPK)',
                'exp'   => 'Pasal 24C ayat (1) UUD 1945: **MK** menguji **Undang-Undang terhadap UUD 1945**, sedangkan **MA** (Pasal 24A) menguji peraturan perundang-undangan **di bawah UU terhadap UU**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-021', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Pancasila sebagai Ideologi Terbuka',
                'q'     => 'Pancasila disebut sebagai **ideologi terbuka** yang mampu mengikuti perkembangan zaman tanpa kehilangan jati dirinya. Unsur Pancasila yang bersifat tetap dan tidak dapat diubah adalah...',
                'a'     => 'Nilai praksis dalam kebijakan tahunan pemerintah',
                'b'     => 'Nilai instrumental berupa peraturan teknis kementerian',
                'c'     => 'Program kerja partai politik peserta pemilu',
                'd'     => 'Nilai dasar yang terkandung dalam lima sila Pancasila',
                'e'     => 'Keputusan kepala daerah yang berlaku sementara',
                'exp'   => 'Dalam Pancasila sebagai ideologi terbuka terdapat 3 dimensi nilai: **nilai dasar** (tetap/esensial pada kelima sila), **nilai instrumental** (penjabaran dalam UUD/UU/kebijakan), dan **nilai praksis** (pelaksanaan sehari-hari).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-022', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — Sistem Presidensial & Checks and Balances',
                'q'     => 'Salah satu wujud mekanisme *checks and balances* antara Presiden dan DPR setelah amendemen UUD NRI Tahun 1945 adalah...',
                'a'     => 'Presiden berwenang membekukan atau membubarkan DPR saat terjadi kebuntuan politik',
                'b'     => 'DPR dapat memberhentikan Presiden sewaktu-waktu melalui mosi tidak percaya tanpa proses hukum',
                'c'     => 'Presiden mengesahkan seluruh rancangan undang-undang tanpa persetujuan DPR',
                'd'     => 'Menteri-menteri bertanggung jawab langsung kepada ketua fraksi di DPR',
                'e'     => 'Setiap rancangan undang-undang dibahas oleh DPR dan Presiden untuk mendapat persetujuan bersama, serta Presiden tidak dapat membubarkan DPR',
                'exp'   => 'Pasal 7C melarang Presiden membubarkan DPR, dan Pasal 20 ayat (2) menetapkan RUU dibahas bersama DPR & Presiden untuk persetujuan bersama—ciri utama **presidensial dengan checks and balances**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-023', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — Bhinneka Tunggal Ika',
                'q'     => 'Semboyan **Bhinneka Tunggal Ika** yang tertera pada pita Garuda Pancasila berasal dari kitab *Sutasoma* karya Mpu Tantular pada masa Kerajaan Majapahit. Prinsip utamanya dalam kehidupan bernegara saat ini adalah...',
                'a'     => 'Menyeragamkan seluruh ekspresi seni dan tradisi daerah menjadi satu budaya tunggal',
                'b'     => 'Memisahkan wilayah permukiman berdasarkan latar belakang suku dan agama',
                'c'     => 'Mengakui dan menghormati keberagaman sebagai kekuatan pemersatu dalam bingkai NKRI',
                'd'     => 'Mengutamakan kelompok mayoritas dalam seluruh akses pelayanan publik',
                'e'     => 'Membatasi hak berpendapat kelompok budaya yang berbeda',
                'exp'   => 'Bhinneka Tunggal Ika menegaskan prinsip **persatuan dalam keberagaman** (*unity in diversity*) tanpa menyeragamkan identitas lokal.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK3-024', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Otonomi Daerah dalam NKRI',
                'q'     => 'Menurut UU Nomor 23 Tahun 2014 tentang Pemerintahan Daerah, manakah urusan pemerintahan absolut yang **sepenuhnya menjadi kewenangan Pemerintah Pusat** dan tidak diserahkan kepada daerah?',
                'a'     => 'Pendidikan dasar, kesehatan daerah, dan pengelolaan pasar tradisional',
                'b'     => 'Politik luar negeri, pertahanan, keamanan, yustisi, moneter/fiskal nasional, dan agama',
                'c'     => 'Pariwisata daerah, koperasi UMKM, dan ketertiban lalu lintas kota',
                'd'     => 'Pengelolaan sampah, tata ruang kabupaten, dan perpustakaan daerah',
                'e'     => 'Pertanian lokal, peternakan rakyat, dan izin mendirikan bangunan',
                'exp'   => 'Enam urusan pemerintahan absolut Pemerintah Pusat: **politik luar negeri, pertahanan, keamanan, yustisi, moneter & fiskal nasional, serta agama**.',
            ],

            // === BAHASA NEGARA / BAHASA INDONESIA (6 soal) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-025', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Kata Baku KBBI',
                'q'     => 'Manakah kelompok kata berikut yang **seluruhnya baku** sesuai Kamus Besar Bahasa Indonesia (KBBI)?',
                'a'     => 'analisis, apotek, hierarki, jadwal, risiko',
                'b'     => 'analisa, apotik, hirarki, jadual, resiko',
                'c'     => 'analisis, apotek, hirarki, jadwal, resiko',
                'd'     => 'analisa, apotek, hierarki, jadwal, risiko',
                'e'     => 'analisis, apotik, hierarki, jadual, risiko',
                'exp'   => 'Bentuk baku KBBI adalah **analisis** (bukan analisa), **apotek** (bukan apotik), **hierarki** (bukan hirarki), **jadwal** (bukan jadual), dan **risiko** (bukan resiko).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-026', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Kalimat Efektif',
                'q'     => "Cermati kalimat tidak efektif berikut:\n*\"Dalam rapat koordinasi tersebut membahas mengenai upaya percepatan layanan digitalisasi arsip.\"*\nPerbaikan yang paling efektif sesuai kaidah bahasa Indonesia adalah...",
                'a'     => 'Dalam rapat koordinasi tersebut membicarakan mengenai percepatan layanan digitalisasi arsip.',
                'b'     => 'Di dalam rapat koordinasi tersebut membahas upaya percepatan layanan digitalisasi arsip.',
                'c'     => 'Rapat koordinasi tersebut membahas mengenai tentang upaya percepatan layanan digitalisasi arsip.',
                'd'     => 'Rapat koordinasi tersebut membahas upaya percepatan digitalisasi arsip.',
                'e'     => 'Dalam rapat koordinasi tersebut dibahas mengenai tentang upaya percepatan digitalisasi arsip.',
                'exp'   => 'Kalimat asal kehilangan subjek karena didahului preposisi *"Dalam"* serta pleonasme *"membahas mengenai"*. Hilangkan *"Dalam"* dan *"mengenai"* agar subjek (**Rapat koordinasi tersebut**) dan predikat (**membahas**) jelas dan ringkas.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-027', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Penulisan Huruf Kapital & Gelar (EYD V)',
                'q'     => 'Penulisan nama diri, gelar akademik, dan sapaan yang **paling tepat** sesuai EYD Edisi V adalah...',
                'a'     => 'Prof. Dr. Hendra Wijaya, MSi. menghadiri seminar di Universitas negeri Yogyakarta.',
                'b'     => 'Prof Dr. Hendra Wijaya M.Si menghadiri seminar di Universitas Negeri Yogyakarta.',
                'c'     => 'Prof. Dr. Hendra Wijaya, M.Si. menghadiri seminar di Universitas Negeri Yogyakarta.',
                'd'     => 'Prof. Dr. Hendra wijaya, M.Si., menghadiri seminar di universitas Negeri Yogyakarta.',
                'e'     => 'Prof. Dr, Hendra Wijaya, M.Si. menghadiri Seminar di Universitas Negeri Yogyakarta.',
                'exp'   => 'Sesuai EYD V: singkatan gelar di depan diakhiri titik (`Prof. Dr.`), dipisahkan koma sebelum gelar belakang (`M.Si.`), nama orang dan nama resmi lembaga diawali huruf kapital.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-028', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Penulisan Kata Depan "di" vs Imbuhan "di-"',
                'q'     => 'Penggunaan kata depan **di** dan awalan **di-** yang seluruhnya benar terdapat pada kalimat...',
                'a'     => 'Berkas lamaran harus di serahkan di loket dua sebelum pukul empat.',
                'b'     => 'Surat keputusan itu disimpan didalam laci dan di tandatangani pimpinan.',
                'c'     => 'Pengumuman hasil seleksi dapat dilihat disitus resmi instansi.',
                'd'     => 'Para peserta duduk diruang tunggu sambil di panggil satu per satu.',
                'e'     => 'Dokumen resmi tersebut disimpan di dalam lemari arsip setelah ditandatangani pimpinan.',
                'exp'   => 'Kata depan penunjuk tempat ditulis **terpisah** (`di dalam`), sedangkan imbuhan pasif ditulis **serangkai** (`disimpan`, `ditandatangani`).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-029', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Ide Pokok Paragraf',
                'q'     => "Bacalah paragraf berikut dengan saksama:\n*\"Transformasi digital pada pelayanan administrasi kependudukan telah memangkas waktu pengurusan dokumen dari hitungan hari menjadi kurang dari satu jam. Masyarakat tidak lagi harus mengantre panjang di kantor kecamatan karena pengajuan dapat dilakukan melalui aplikasi resmi. Selain menghemat biaya transportasi warga, sistem daring juga meningkatkan transparansi karena setiap tahapan verifikasi dapat dipantau secara langsung.\"*\n\nGagasan utama paragraf tersebut adalah...",
                'a'     => 'Masyarakat masih kesulitan menggunakan aplikasi kependudukan resmi',
                'b'     => 'Transformasi digital mempercepat, mempermudah, dan meningkatkan transparansi layanan kependudukan',
                'c'     => 'Biaya transportasi masyarakat menuju kantor kecamatan terus meningkat',
                'd'     => 'Kantor kecamatan ditutup sepenuhnya setelah layanan daring diluncurkan',
                'e'     => 'Verifikasi dokumen kependudukan tetap membutuhkan waktu beberapa hari',
                'exp'   => 'Paragraf deduktif ini menegaskan manfaat utama **transformasi digital layanan kependudukan** (memangkas waktu, memudahkan akses, hemat biaya, dan lebih transparan).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK3-030', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Penulisan Kata Serapan & Gabungan Kata',
                'q'     => 'Penulisan gabungan kata dan kata serapan yang **tepat** sesuai kaidah EYD V adalah...',
                'a'     => 'bertanggung jawab, pascasarjana, antarkota, kerja sama',
                'b'     => 'bertanggungjawab, pasca sarjana, antar kota, kerjasama',
                'c'     => 'ber tanggung jawab, pascasarjana, antar-kota, kerja sama',
                'd'     => 'bertanggung jawab, pasca-sarjana, antarkota, kerjasama',
                'e'     => 'bertanggungjawab, pascasarjana, antarkota, kerja sama',
                'exp'   => 'Sesuai EYD V: gabungan kata tanpa awalan+akhiran sekaligus ditulis terpisah (**bertanggung jawab**, **kerja sama**), sedangkan bentuk terikat seperti *pasca-* dan *antar-* ditulis serangkai (**pascasarjana**, **antarkota**).',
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
