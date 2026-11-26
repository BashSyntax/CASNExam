<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket10TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 10 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-001', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme Inklusif',
                'q'     => 'Dalam ekosistem ruang publik digital, sebagian kelompok muda kerap membandingkan prestasi daerah asalnya secara berlebihan hingga merendahkan warga dari provinsi lain. Bentuk **nasionalisme inklusif** (*civic nationalism*) yang paling tepat untuk menanggapi fenomena tersebut adalah...',
                'a'     => 'Membangun ruang kolaborasi lintas daerah yang merayakan keragaman identitas sebagai kekuatan bersama dalam kerangka kewarganegaraan NKRI',
                'b'     => 'Melarang generasi muda mempublikasikan budaya daerahnya di media sosial agar tidak memicu persaingan',
                'c'     => 'Menyeragamkan seluruh ekspresi budaya lokal menjadi satu gaya nasional yang tunggal',
                'd'     => 'Membiarkan polarisasi antardaerah berkembang sebagai bagian dari persaingan sehat',
                'e'     => 'Membentuk komunitas daring eksklusif berdasarkan kesamaan suku agar tidak terjadi gesekan',
                'exp'   => '**Nasionalisme inklusif (kewarganegaraan)** menempatkan kesetaraan seluruh warga negara di atas sentimen etnosentrisme sambil merayakan keberagaman budaya sebagai perekat NKRI.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-002', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — KAA 1955 & Politik Bebas Aktif',
                'q'     => 'Penyelenggaraan **Konferensi Asia-Afrika (KAA) 1955** di Bandung yang melahirkan *Dasasila Bandung* mencerminkan konsistensi politik luar negeri bebas aktif Indonesia karena...',
                'a'     => 'Membentuk pakta pertahanan militer bersama negara Asia-Afrika untuk menandingi blok Barat',
                'b'     => 'Menutup hubungan diplomatik dengan seluruh negara maju demi kemandirian ekonomi penuh',
                'c'     => 'Menjadikan Indonesia sebagai pemimpin tunggal pemerintahan federasi Asia-Afrika',
                'd'     => 'Memelopori solidaritas kemerdekaan bangsa terjajah, menghormati kedaulatan negara, dan mendorong perdamaian dunia tanpa terikat blok militer mana pun',
                'e'     => 'Mengalihkan seluruh anggaran pembangunan domestik untuk membiayai konflik bersenjata di luar negeri',
                'exp'   => 'KAA 1955 dan **Dasasila Bandung** menegaskan prinsip anti-kolonialisme, penghormatan kedaulatan, non-intervensi, dan kerja sama damai yang menjadi fondasi politik luar negeri **bebas aktif**.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-003', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Gerakan Non-Blok (GNB)',
                'q'     => 'Pada masa Perang Dingin tahun 1961, Indonesia turut memprakarsai berdirinya **Gerakan Non-Blok (GNB)** di Beograd. Makna sikap *bebas* dan *aktif* dalam keikutsertaan Indonesia tersebut adalah...',
                'a'     => 'Bersikap netral pasif dan menolak terlibat dalam seluruh forum internasional',
                'b'     => 'Tidak memihak aliansi militer blok Barat maupun blok Timur sekaligus berperan proaktif mengupayakan perdamaian dan keadilan global',
                'c'     => 'Bebas berganti dukungan militer sesuai negara yang memberi bantuan finansial terbesar',
                'd'     => 'Menolak seluruh bentuk kerja sama ekonomi dengan negara anggota PBB',
                'e'     => 'Mewajibkan negara anggota GNB menggunakan mata uang tunggal dalam perdagangan',
                'exp'   => '**Bebas** berarti menentukan sikap sendiri tanpa terikat pakta militer blok kekuatan dunia; **aktif** berarti ikut serta secara dinamis menciptakan perdamaian dunia dan keadilan sosial internasional.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-004', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Misi Perdamaian PBB',
                'q'     => 'Pengiriman **Kontingen Garuda** Indonesia secara konsisten dalam berbagai misi pemeliharaan perdamaian PBB (*UN Peacekeeping Operations*) sejak 1957 merupakan pengejawantahan langsung dari amanat konstitusi, yaitu...',
                'a'     => 'Mencerdaskan kehidupan bangsa melalui pertukaran pelajar internasional',
                'b'     => 'Memperluas wilayah kedaulatan teritorial Indonesia di kawasan konflik',
                'c'     => 'Menggantikan peran Dewan Keamanan PBB dalam menjatuhkan sanksi ekonomi',
                'd'     => 'Menunjukkan supremasi persenjataan Indonesia atas negara-negara berkembang',
                'e'     => 'Ikut melaksanakan ketertiban dunia yang berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial sesuai Alinea IV Pembukaan UUD 1945',
                'exp'   => 'Alinea IV Pembukaan UUD 1945 secara tegas mengamanatkan tujuan negara untuk **ikut melaksanakan ketertiban dunia** berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-005', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Diplomasi Indonesia di ASEAN',
                'q'     => 'Sebagai salah satu negara pendiri **ASEAN** melalui Deklarasi Bangkok 1967, Indonesia terus memperjuangkan prinsip **Sentralitas ASEAN** di tengah rivalitas geopolitik kawasan Indo-Pasifik. Tujuan utama pendekatan diplomasi ini bagi kepentingan nasional adalah...',
                'a'     => 'Menghapus kedaulatan hukum nasional negara anggota demi membentuk negara serikat',
                'b'     => 'Menutup jalur perdagangan maritim Asia Tenggara dari seluruh negara di luar kawasan',
                'c'     => 'Menjaga stabilitas kawasan yang damai, mandiri, dan inklusif agar pembangunan ekonomi nasional dan regional berjalan aman',
                'd'     => 'Memihak salah satu negara adidaya untuk memperoleh jaminan keamanan sepihak',
                'e'     => 'Menjadikan ASEAN sebagai organisasi pakta pertahanan nuklir kawasan',
                'exp'   => '**Sentralitas ASEAN** memastikan kawasan Asia Tenggara tetap stabil, damai, dan tidak menjadi arena konflik proksi negara besar, yang secara langsung melindungi kepentingan nasional Indonesia.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK10-006', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Generasi Muda & Globalisasi',
                'q'     => 'Di tengah derasnya arus budaya populer global, sebuah komunitas kreator muda Indonesia mengadaptasi kisah pewayangan dan musik tradisional daerah ke dalam gim digital dan animasi berstandar internasional. Tindakan tersebut mencerminkan nasionalisme modern karena...',
                'a'     => 'Melakukan akulturasi kreatif yang memperkuat jati diri budaya bangsa sekaligus meningkatkan daya saing ekonomi kreatif Indonesia di kancah global',
                'b'     => 'Menolak seluruh perkembangan teknologi informasi yang berasal dari luar negeri',
                'c'     => 'Menghilangkan unsur nilai luhur lokal demi meniru sepenuhnya selera pasar asing',
                'd'     => 'Mengutamakan keuntungan komersial semata tanpa memperhatikan nilai budaya',
                'e'     => 'Membatasi akses produk kreatif Indonesia hanya untuk konsumen dalam negeri',
                'exp'   => 'Nasionalisme generasi muda di era globalisasi diwujudkan secara **adaptif dan produktif**: memanfaatkan teknologi global untuk mempromosikan kekayaan budaya Nusantara dan memperkuat kedaulatan kreatif bangsa.',
            ],

            // === INTEGRITAS (6 soal) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-007', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'UU No. 20 Tahun 2023 — Core Values BerAKHLAK (Akuntabel)',
                'q'     => 'Seorang ASN mendapat fasilitas kendaraan dinas operasional untuk mendukung peninjauan lapangan di wilayah kerjanya. Pada akhir pekan, kerabatnya meminta meminjam kendaraan tersebut untuk berwisata ke luar kota. Sikap yang paling tepat sesuai nilai **Akuntabel** dalam *Core Values* BerAKHLAK (UU No. 20 Tahun 2023) adalah...',
                'a'     => 'Meminjamkannya dengan syarat kerabat mengganti biaya bahan bakar dan tol sepenuhnya',
                'b'     => 'Meminjamkannya dengan mengganti pelat nomor merah menjadi pelat hitam agar tidak disorot publik',
                'c'     => 'Menolak dengan santun karena barang milik negara hanya boleh digunakan secara bertanggung jawab untuk kepentingan dinas',
                'd'     => 'Mengizinkan pemakaian selama tidak diketahui oleh atasan langsung maupun masyarakat',
                'e'     => 'Menyerahkan keputusan peminjaman kepada petugas keamanan garasi kantor',
                'exp'   => 'Panduan perilaku nilai **Akuntabel** dalam BerAKHLAK menegaskan kewajiban menggunakan kekayaan dan **barang milik negara secara bertanggung jawab, efektif, dan efisien**, serta tidak menyalahgunakan kewenangan jabatan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-008', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'UU No. 20 Tahun 2023 tentang ASN — Sistem Merit',
                'q'     => 'Dalam proses promosi jabatan administrator di suatu instansi, seorang pejabat pembina kepegawaian mendapat tekanan dari relasi lama agar meloloskan kandidat tertentu yang skor asesmen kompetensinya rendah. Penegakan prinsip **Sistem Merit** sesuai UU No. 20 Tahun 2023 menuntut keputusan promosi didasarkan pada...',
                'a'     => 'Kedekatan personal dan kesamaan daerah asal demi menjaga harmoni internal',
                'b'     => 'Senioritas masa kerja semata tanpa mempertimbangkan rekam jejak kinerja',
                'c'     => 'Pertimbangan politis agar instansi mendapat dukungan anggaran tambahan',
                'd'     => 'Urutan daftar tunggu pegawai yang paling sering mengikuti kegiatan seremonial',
                'e'     => 'Kualifikasi, kompetensi, potensi, dan kinerja secara adil, objektif, serta tanpa diskriminasi',
                'exp'   => 'UU No. 20 Tahun 2023 menegaskan **Sistem Merit** sebagai penyelenggaraan manajemen ASN berdasarkan kesesuaian **kualifikasi, kompetensi, dan kinerja** secara adil, wajar, dan transparan tanpa membedakan latar belakang.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-009', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Pengelolaan Benturan Kepentingan',
                'q'     => 'Anda ditunjuk menjadi anggota tim penilai proposal hibah riset daerah. Saat membuka daftar berkas, Anda mendapati salah satu proposal diajukan oleh adik kandung Anda sendiri. Tindakan paling berintegritas untuk mencegah **benturan kepentingan** (*conflict of interest*) adalah...',
                'a'     => 'Tetap menilai seluruh proposal termasuk milik adik Anda dengan berusaha bersikap seobjektif mungkin',
                'b'     => 'Melaporkan secara tertulis adanya hubungan keluarga kepada ketua panitia dan mengundurkan diri dari penilaian proposal terkait agar digantikan penilai independen',
                'c'     => 'Memberikan nilai sedikit lebih rendah kepada adik Anda agar tidak dicurigai melakukan nepotisme',
                'd'     => 'Menyetujui proposal adik Anda terlebih dahulu lalu melaporkannya setelah dana cair',
                'e'     => 'Meminta rekan sesama penilai untuk meloloskan proposal tersebut sebagai bentuk solidaritas',
                'exp'   => 'Prinsip pengelolaan **konflik kepentingan** mewajibkan pejabat/penilai mendeklarasikan afiliasi keluarga secara transparan dan menarik diri (*recusal*) dari proses pengambilan keputusan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-010', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'UU No. 20 Tahun 2023 — Nilai Loyal dalam BerAKHLAK',
                'q'     => 'Seorang kepala bidang meminta stafnya memanipulasi tanggal kwitansi perjalanan dinas agar serapan anggaran triwulan tampak tinggi dengan alasan demi menjaga nama baik unit kerja. Pemaknaan nilai **Loyal** dalam *Core Values* ASN BerAKHLAK yang benar dalam situasi ini adalah...',
                'a'     => 'Mengikuti perintah atasan tanpa bertanya sebagai bentuk ketaatan struktural mutlak',
                'b'     => 'Melaksanakan perintah tersebut sambil menyimpan salinan kwitansi untuk melindungi diri sendiri',
                'c'     => 'Menyebarkan perintah atasan ke media sosial sebelum melakukan klarifikasi internal',
                'd'     => 'Menolak secara santun dan berprinsip karena loyalitas sejati ASN adalah kepada ideologi Pancasila, UUD 1945, NKRI, dan peraturan perundang-undangan, bukan pada tindakan melanggar hukum',
                'e'     => 'Menyerahkan tugas manipulasi tersebut kepada pegawai magang agar tidak terlibat langsung',
                'exp'   => 'Nilai **Loyal** dalam BerAKHLAK menuntut kesetiaan pada Pancasila, UUD 1945, NKRI, dan pemerintahan yang sah sesuai hukum—bukan kepatuhan buta pada perintah yang menyimpang dari integritas.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-011', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Sistem Pelaporan Pelanggaran (WBS)',
                'q'     => 'Ketika seorang ASN menemukan bukti valid adanya penggelembungan harga (*mark-up*) dalam pengadaan barang di unitnya, langkah pelaporan yang paling tepat untuk menjaga integritas sekaligus efektivitas penindakan adalah...',
                'a'     => 'Melaporkan temuan beserta bukti pendukung melalui saluran *Whistleblowing System* (WBS) resmi Inspektorat/APIP atau aparat penegak hukum yang berwenang',
                'b'     => 'Mempublikasikan seluruh dokumen mentah pengadaan di akun media sosial pribadi sebelum diverifikasi',
                'c'     => 'Meminta bagian dari selisih dana kepada panitia pengadaan agar bersedia diam',
                'd'     => 'Menyimpan temuan tersebut hingga pensiun agar tidak menimbulkan ketegangan di kantor',
                'e'     => 'Menceritakannya sebagai rumor kepada rekan kerja lintas bidang tanpa laporan formal',
                'exp'   => 'Pelaporan melalui kanal **Whistleblowing System (WBS)** resmi berbasis bukti melindungi kerahasiaan pelapor sekaligus memastikan audit dan penindakan berjalan sah sesuai prosedur hukum.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK10-012', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'UU No. 20 Tahun 2023 — Integritas & Kerahasiaan Jabatan',
                'q'     => 'Sebagai operator sistem basis data penerima bantuan sosial, Anda dihubungi oleh seorang kenalan yang bekerja di lembaga survei swasta untuk meminta salinan nomor telepon dan alamat warga dengan imbalan honorarium. Sikap berintegritas yang wajib diambil adalah...',
                'a'     => 'Memberikan sebagian data tanpa mencantumkan nama lengkap agar dianggap aman',
                'b'     => 'Memberikan data tersebut dengan syarat tidak mencantumkan nama instansi sebagai sumber',
                'c'     => 'Menolak permintaan tersebut secara tegas karena membocorkan data pribadi warga dan rahasia jabatan melanggar kode etik ASN serta hukum perlindungan data',
                'd'     => 'Meminta izin secara lisan kepada sesama operator sebelum mengirimkan berkas data',
                'e'     => 'Menyarankan kenalan tersebut membeli data langsung dari petugas loket lainnya',
                'exp'   => 'Menjaga **rahasia jabatan dan data pribadi masyarakat** merupakan wujud integritas, nilai Loyal, dan kepatuhan hukum ASN yang tidak boleh ditukar dengan imbalan apa pun.',
            ],

            // === BELA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-013', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Nilai Kemampuan Awal Bela Negara',
                'q'     => 'Salah satu dari lima nilai dasar bela negara adalah memiliki **kemampuan awal bela negara**. Bagi ASN sipil yang bertugas di bidang pelayanan publik dan pengelolaan sistem pemerintahan elektronik, wujud aktualisasi nilai tersebut yang paling relevan adalah...',
                'a'     => 'Mewajibkan seluruh pegawai sipil membawa senjata api saat melayani masyarakat',
                'b'     => 'Mengabaikan kesehatan fisik demi mengejar lembur tanpa henti setiap hari',
                'c'     => 'Menyerahkan seluruh tanggung jawab ketahanan bangsa kepada TNI dan Polri semata',
                'd'     => 'Menjaga kebugaran jasmani-rohani, meningkatkan literasi keamanan siber, dan senantiasa mengasah kompetensi profesional untuk menghadapi dinamika tugas negara',
                'e'     => 'Hanya mengikuti upacara hari besar nasional tanpa meningkatkan kualitas kinerja harian',
                'exp'   => '**Kemampuan awal bela negara** bersifat fisik (kesiapsiagaan dan kesehatan jasmani) serta psikis/intelektual (kecerdasan emosional, literasi siber, dan penguasaan kompetensi profesi).',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-014', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'UUD 1945 Pasal 30 Ayat (2) — Sishankamrata',
                'q'     => 'Berdasarkan **Pasal 30 ayat (2) UUD NRI Tahun 1945**, usaha pertahanan dan keamanan negara dilaksanakan melalui Sistem Pertahanan dan Keamanan Rakyat Semesta (Sishankamrata), yang menempatkan...',
                'a'     => 'Komponen cadangan sebagai kekuatan utama dan TNI sebagai kekuatan pendukung',
                'b'     => 'TNI dan Kepolisian Negara Republik Indonesia sebagai kekuatan utama, serta rakyat sebagai kekuatan pendukung',
                'c'     => 'Seluruh organisasi masyarakat sipil sebagai pemegang komando operasi militer',
                'd'     => 'Kementerian Pertahanan sebagai satu-satunya unsur pelaksana keamanan ketertiban umum',
                'e'     => 'Pemerintah daerah sebagai pemegang kewenangan tunggal pertahanan negara di perbatasan',
                'exp'   => 'Pasal 30 ayat (2) UUD 1945 secara eksplisit menyatakan bahwa dalam **Sishankamrata**, **TNI dan Polri** berperan sebagai kekuatan utama, sedangkan **rakyat** sebagai kekuatan pendukung.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-015', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Ancaman Nirmiliter & Ketahanan Informasi',
                'q'     => 'Menjelang agenda nasional penting, beredar kampanye disinformasi terstruktur di media sosial yang memelintir kebijakan pemerintah untuk memicu keresahan dan bentrokan horizontal. Dalam perspektif bela negara terhadap **ancaman nirmiliter**, peran strategis ASN adalah...',
                'a'     => 'Ikut membagikan unggahan tersebut di grup keluarga agar masyarakat segera berhati-hati',
                'b'     => 'Membalas komentar provokatif dengan ujaran emosional menggunakan akun anonim',
                'c'     => 'Menutup seluruh akses informasi publik instansi selama agenda nasional berlangsung',
                'd'     => 'Bersikap apatis karena penanganan hoaks sepenuhnya tugas kementerian komunikasi',
                'e'     => 'Melakukan verifikasi fakta secara cermat, tidak menyebarkan kabar bohong, serta aktif mengedukasi masyarakat melalui rujukan informasi resmi yang menyejukkan',
                'exp'   => 'Disinformasi yang mengancam kohesi sosial termasuk **ancaman nirmiliter**. Bela negara ASN diwujudkan melalui literasi digital, saring sebelum *sharing*, dan komunikasi publik berbasis data resmi.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-016', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Ketahanan Pangan & Kemandirian Ekonomi',
                'q'     => 'Gerakan diversifikasi pangan berbasis sumber daya lokal (seperti sagu, sorgum, singkong, dan jagung) yang didorong pemerintah daerah bersama petani memiliki nilai strategis bagi **bela negara** karena...',
                'a'     => 'Mengurangi ketergantungan impor pangan strategis, memperkuat ketahanan nasional dari guncangan global, dan menyejahterakan petani lokal',
                'b'     => 'Menghapus sepenuhnya komoditas beras dari seluruh wilayah Indonesia',
                'c'     => 'Mewajibkan setiap rumah tangga memproduksi seluruh kebutuhan pangannya tanpa pasar',
                'd'     => 'Menghentikan seluruh kerja sama ekspor hasil pertanian Indonesia ke luar negeri',
                'e'     => 'Memusatkan seluruh produksi pangan hanya pada satu provinsi berpenduduk terpadat',
                'exp'   => '**Ketahanan pangan** adalah pilar vital ketahanan nasional dan bela negara nonfisik: kemandirian pangan berbasis keragaman lokal melindungi kedaulatan bangsa dari krisis pasokan global.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-017', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Rela Berkorban untuk Bangsa dan Negara',
                'q'     => 'Saat terjadi banjir bandang di akhir pekan yang merendam ratusan rumah warga, seorang tenaga kesehatan ASN secara sukarela menunda rencana liburan keluarganya untuk bergabung di posko kesehatan darurat bersama tim BPBD. Perilaku ini paling mencerminkan indikator nilai bela negara berupa...',
                'a'     => 'Cinta tanah air melalui pelestarian flora dan fauna langka',
                'b'     => 'Setia pada Pancasila melalui hafalan butir-butir sila',
                'c'     => 'Rela berkorban untuk bangsa dan negara dengan mendahulukan kepentingan keselamatan masyarakat di atas kepentingan pribadi',
                'd'     => 'Sadar berbangsa dan bernegara melalui kepatuhan membayar pajak kendaraan',
                'e'     => 'Kemampuan awal bela negara melalui latihan baris-berbaris rutin',
                'exp'   => 'Kesediaan mengorbankan waktu, tenaga, dan kepentingan pribadi demi membantu sesama warga negara saat bencana merupakan manifestasi nyata nilai **Rela Berkorban untuk Bangsa dan Negara**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK10-018', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Diplomasi Kemanusiaan & Soft Power',
                'q'     => 'Pengiriman tim medis darurat (EMT), logistik pangan, serta pembangunan fasilitas kesehatan oleh Indonesia bagi negara sahabat yang dilanda bencana alam maupun krisis kemanusiaan memperkuat posisi ketahanan nasional karena...',
                'a'     => 'Menjadikan negara penerima bantuan tunduk pada hukum domestik Indonesia',
                'b'     => 'Mengalihkan fungsi utama diplomasi menjadi aliansi militer tertutup',
                'c'     => 'Menghilangkan kebutuhan Indonesia untuk menjaga pertahanan wilayah perbatasan',
                'd'     => 'Membangun kepercayaan internasional (*soft power*), memperkokoh solidaritas kemanusiaan sesuai Sila ke-2, dan meningkatkan wibawa diplomasi bebas aktif Indonesia',
                'e'     => 'Mewajibkan negara penerima membeli seluruh produk manufaktur Indonesia',
                'exp'   => 'Diplomasi kemanusiaan merupakan instrumen **soft power** dan perwujudan Kemanusiaan yang Adil dan Beradab yang memperluas jejaring persahabatan serta memperkuat posisi strategis Indonesia di dunia.',
            ],

            // === PILAR NEGARA (6 soal) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-019', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'UU No. 12 Tahun 2011 jo. UU No. 13 Tahun 2022 — Hierarki Peraturan',
                'q'     => 'Berdasarkan **Pasal 7 ayat (1) UU No. 12 Tahun 2011** tentang Pembentukan Peraturan Perundang-undangan (sebagaimana telah diubah terakhir dengan UU No. 13 Tahun 2022), urutan hierarki peraturan perundang-undangan dari yang tertinggi hingga terendah yang **tepat** adalah...',
                'a'     => 'UUD 1945 → UU/Perppu → Tap MPR → PP → Perpres → Perda Provinsi → Perda Kab/Kota',
                'b'     => 'UUD 1945 → Tap MPR → UU/Perppu → PP → Perpres → Perda Provinsi → Perda Kab/Kota',
                'c'     => 'UUD 1945 → Tap MPR → UU/Perppu → Perpres → PP → Perda Provinsi → Perda Kab/Kota',
                'd'     => 'UUD 1945 → Tap MPR → UU → Perppu → PP → Perpres → Perda Provinsi → Perda Kab/Kota',
                'e'     => 'UUD 1945 → UU/Perppu → PP → Tap MPR → Perpres → Perda Provinsi → Perda Kab/Kota',
                'exp'   => 'Hierarki resmi Pasal 7 ayat (1) UU 12/2011: **(1) UUD 1945, (2) Ketetapan MPR, (3) UU/Perppu, (4) Peraturan Pemerintah (PP), (5) Peraturan Presiden (Perpres), (6) Perda Provinsi, (7) Perda Kabupaten/Kota**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-020', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'UUD 1945 Pasca-Amendemen — Kedudukan & Kewenangan MPR',
                'q'     => 'Perubahan mendasar terhadap kedudukan dan kewenangan **Majelis Permusyawaratan Rakyat (MPR)** pasca-amendemen UUD 1945 (1999–2002) adalah...',
                'a'     => 'MPR tetap menjadi lembaga tertinggi negara yang menetapkan Garis-Garis Besar Haluan Negara (GBHN) setiap lima tahun',
                'b'     => 'MPR berwenang memilih dan mengangkat Presiden serta Wakil Presiden secara langsung melalui sidang umum',
                'c'     => 'MPR memiliki kewenangan memutus sengketa hasil pemilihan umum tingkat nasional',
                'd'     => 'MPR berwenang memberhentikan Presiden secara sepihak tanpa perlu putusan Mahkamah Konstitusi',
                'e'     => 'MPR berkedudukan sejajar dengan lembaga negara lain, berwenang mengubah dan menetapkan UUD, melantik Presiden/Wapres, serta memberhentikan Presiden/Wapres dalam masa jabatannya menurut UUD',
                'exp'   => 'Pasca-amendemen UUD 1945, kedaulatan berada di tangan rakyat dan dilaksanakan menurut UUD. MPR bukan lagi lembaga tertinggi negara, tidak memilih Presiden/Wapres (dipilih langsung rakyat), dan kewenangannya diatur tegas pada **Pasal 3 UUD 1945**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-021', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'UUD 1945 Pasal 24A & 24C — Kewenangan MA dan MK',
                'q'     => 'Sebuah kelompok masyarakat menilai substansi suatu **Peraturan Pemerintah (PP)** bertentangan dengan **Undang-Undang** di atasnya, sementara kelompok lain menilai suatu pasal **Undang-Undang** bertentangan dengan **UUD 1945**. Lembaga peradilan yang tepat untuk mengajukan masing-masing uji materiil tersebut secara berurutan adalah...',
                'a'     => 'Mahkamah Agung (MA) untuk menguji PP terhadap UU, dan Mahkamah Konstitusi (MK) untuk menguji UU terhadap UUD 1945',
                'b'     => 'Mahkamah Konstitusi (MK) untuk menguji PP terhadap UU, dan Mahkamah Agung (MA) untuk menguji UU terhadap UUD 1945',
                'c'     => 'Keduanya diajukan sekaligus kepada Mahkamah Konstitusi (MK) sebagai pengawal konstitusi',
                'd'     => 'Komisi Yudisial (KY) untuk menguji PP terhadap UU, dan Mahkamah Agung (MA) untuk menguji UU terhadap UUD 1945',
                'e'     => 'Pengadilan Tata Usaha Negara (PTUN) untuk menguji PP, dan Dewan Perwakilan Rakyat (DPR) untuk menguji UU',
                'exp'   => 'Sesuai **Pasal 24A ayat (1)**, **MA** berwenang menguji peraturan perundang-undangan di bawah UU terhadap UU. Sesuai **Pasal 24C ayat (1)**, **MK** berwenang menguji UU terhadap UUD 1945.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-022', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'UUD 1945 Pasal 22D — Kewenangan DPD',
                'q'     => 'Dalam sistem ketatanegaraan pasca-amendemen UUD 1945, **Dewan Perwakilan Daerah (DPD)** memiliki peran konstitusional strategis berdasarkan Pasal 22D UUD 1945, yaitu...',
                'a'     => 'Mengesahkan Rancangan Undang-Undang APBN bersama Presiden tanpa melibatkan DPR',
                'b'     => 'Memutuskan pemberhentian kepala daerah secara langsung tanpa mekanisme peradilan',
                'c'     => 'Mengajukan, ikut membahas, serta melakukan pengawasan atas pelaksanaan UU yang berkaitan dengan otonomi daerah, hubungan pusat dan daerah, serta perimbangan keuangan',
                'd'     => 'Mengangkat dan memberhentikan hakim agung serta hakim konstitusi dari unsur daerah',
                'e'     => 'Menetapkan peraturan daerah provinsi di seluruh wilayah Indonesia',
                'exp'   => '**Pasal 22D UUD 1945** memberikan kewenangan kepada DPD untuk mengajukan RUU, ikut membahas RUU, memberi pertimbangan, dan mengawasi pelaksanaan UU terkait kepentingan daerah/otonomi daerah.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-023', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'UUD 1945 Pasal 23E — Badan Pemeriksa Keuangan (BPK)',
                'q'     => 'Berdasarkan **Pasal 23E UUD NRI Tahun 1945**, karakteristik utama **Badan Pemeriksa Keuangan (BPK)** yang membedakannya dari Inspektorat/Aparat Pengawasan Intern Pemerintah (APIP) adalah...',
                'a'     => 'BPK berada langsung di bawah koordinasi Menteri Keuangan dalam menyusun APBN',
                'b'     => 'BPK hanya memeriksa penggunaan anggaran pemerintah daerah tingkat kabupaten/kota',
                'c'     => 'Hasil pemeriksaan BPK bersifat rahasia internal Presiden dan tidak disampaikan kepada lembaga perwakilan',
                'd'     => 'BPK merupakan lembaga pemeriksa eksternal yang bebas dan mandiri, serta menyerahkan hasil pemeriksaannya kepada DPR, DPD, dan DPRD sesuai kewenangannya',
                'e'     => 'BPK berwenang langsung menjatuhkan vonis pidana penjara terhadap pelaku korupsi anggaran',
                'exp'   => 'Pasal 23E UUD 1945 menegaskan **BPK** bersifat **bebas dan mandiri** sebagai auditor eksternal pengelolaan keuangan negara, dan hasil pemeriksaannya diserahkan kepada **DPR, DPD, dan DPRD**.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK10-024', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Implementasi Sila ke-4 Pancasila',
                'q'     => 'Dalam forum musyawarah perencanaan pembangunan (Musrenbang) desa, terjadi perbedaan usulan tajam antara kelompok petani yang meminta perbaikan irigasi dan kelompok pemuda yang mengusulkan pembangunan pusat internet desa. Sikap yang paling mencerminkan **Sila ke-4 Pancasila** adalah...',
                'a'     => 'Menyerahkan keputusan sepenuhnya kepada tokoh paling kaya di desa tersebut',
                'b'     => 'Membuka dialog setara berbasis data kebutuhan prioritas warga, mencari titik temu bertahap secara mufakat, serta melaksanakan hasil keputusan bersama dengan penuh tanggung jawab',
                'c'     => 'Membatalkan kedua program agar tidak ada kelompok yang merasa kecewa',
                'd'     => 'Memaksakan pemungutan suara sepihak sebelum kelompok petani selesai menyampaikan argumentasinya',
                'e'     => 'Mengakomodasi hanya kelompok yang jumlah pendukungnya paling vokal di ruang rapat',
                'exp'   => 'Sila ke-4 (*Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan*) mengutamakan **musyawarah mufakat yang adil, rasional, menghargai pendapat minoritas, dan bertanggung jawab melaksanakan hasil bersama**.',
            ],

            // === BAHASA NEGARA (6 soal) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-025', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Telaah Wacana & Simpulan',
                'q'     => "Bacalah paragraf berikut dengan cermat:\n*\"Pemanfaatan kecerdasan buatan (AI) dalam sistem pelayanan publik terbukti mampu mempercepat klasifikasi aduan masyarakat dan mendeteksi anomali data secara akurat. Meski demikian, teknologi tersebut tidak dapat menggantikan empati serta pertimbangan etis aparatur dalam menangani kasus sosial yang kompleks. Oleh karena itu, tata kelola AI di sektor pemerintahan wajib menempatkan manusia sebagai pengendali utama agar keputusan publik tetap adil dan akuntabel.\"*\n\nSimpulan yang paling tepat sesuai isi paragraf tersebut adalah...",
                'a'     => 'Kecerdasan buatan sebaiknya dilarang sepenuhnya dalam pelayanan publik karena tidak memiliki empati',
                'b'     => 'Seluruh tugas aparatur pelayanan publik dapat digantikan sepenuhnya oleh kecerdasan buatan',
                'c'     => 'Pemanfaatan kecerdasan buatan meningkatkan efisiensi layanan publik, tetapi tetap memerlukan kendali etis dan empati manusia agar keputusan tetap adil',
                'd'     => 'Anomali data pada layanan pemerintahan hanya dapat dideteksi melalui pemeriksaan manual oleh aparatur',
                'e'     => 'Keputusan publik yang adil dan akuntabel tidak memerlukan dukungan sistem analisis data modern',
                'exp'   => 'Paragraf tersebut menyajikan keseimbangan antara **keunggulan efisiensi AI** dan **keterbatasan empati/etika**, lalu menyimpulkan perlunya prinsip *human-in-the-loop* (manusia sebagai pengendali utama).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-026', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Kaidah Huruf Kapital (EYD V)',
                'q'     => 'Kalimat yang menggunakan **huruf kapital secara tepat** sesuai kaidah **EYD Edisi V** adalah...',
                'a'     => 'Menteri Pendayagunaan Aparatur Negara dan Reformasi Birokrasi meresmikan Mal Pelayanan Publik di Kabupaten Banyuwangi.',
                'b'     => 'Para Peserta Seleksi CPNS dari provinsi Jawa Tengah sedang mengikuti ujian di gedung pusat.',
                'c'     => 'Setiap hari senin, seluruh pegawai dinas kesehatan melaksanakan apel pagi bersama Gubernur.',
                'd'     => 'Ia membeli Batik Pekalongan dan Kopi Gayo sebagai oleh-oleh dari pameran produk UMKM.',
                'e'     => 'Bapak kepala dinas akan meninjau pembangunan jembatan di sungai Mahakam bulan depan.',
                'exp'   => 'Sesuai EYD V: nama jabatan resmi lengkap, nama lembaga/fasilitas resmi, dan nama geografi yang diikuti nama diri (**Kabupaten Banyuwangi**) ditulis kapital. Pada B (*Peserta Seleksi*, *provinsi*), C (*senin*, *dinas kesehatan*), D (*Batik Pekalongan*, *Kopi Gayo* sebagai jenis bukan nama diri geografis khas? Catatan: *batik Pekalongan* huruf kecil untuk *batik*, *kopi Gayo* huruf kecil untuk *kopi*), dan E (*kepala dinas* tanpa nama orang, *sungai* diikuti *Mahakam* seharusnya *Sungai Mahakam*) terdapat kesalahan kapitalisasi.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-027', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Kalimat Efektif & Kesejajaran',
                'q'     => 'Manakah di antara kalimat berikut yang merupakan **kalimat efektif** (memenuhi kehematan, kelengkapan unsur, dan kesejajaran bentuk)?',
                'a'     => 'Bagi seluruh peserta ujian yang telah selesai mengerjakan soal harap segera meninggalkan ruangan.',
                'b'     => 'Demi untuk meningkatkan kualitas pelayanan, maka kantor kami menyediakan loket prioritas.',
                'c'     => 'Tugas panitia meliputi pendaftaran berkas, memverifikasi dokumen, dan hasil seleksi diumumkan.',
                'd'     => 'Dalam rapat koordinasi kemarin membahas tentang strategi percepatan digitalisasi arsip daerah.',
                'e'     => 'Pemerintah daerah berkomitmen mempercepat perizinan usaha, menyederhanakan birokrasi, dan meningkatkan transparansi anggaran.',
                'exp'   => 'Opsi E memiliki subjek-predikat jelas, hemat kata, serta **sejajar/paralel** (*mempercepat, menyederhanakan, meningkatkan*). Opsi A & D kehilangan subjek akibat preposisi di awal (*Bagi*, *Dalam*), opsi B pleonastis (*Demi untuk... maka*), dan opsi C tidak sejajar.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-028', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Tanda Baca (EYD V)',
                'q'     => 'Penggunaan **tanda baca koma** yang **benar** sesuai pedoman **EYD Edisi V** terdapat pada kalimat...',
                'a'     => 'Pelayanan publik yang prima bukan hanya tanggung jawab pimpinan melainkan juga seluruh staf.',
                'b'     => 'Meskipun hujan turun sangat deras peserta pelatihan tetap hadir tepat waktu di aula.',
                'c'     => 'Kepala biro menyatakan, bahwa seluruh berkas usulan kenaikan pangkat telah diverifikasi.',
                'd'     => 'Program ini tidak hanya menyasar wilayah perkotaan, melainkan juga menjangkau desa-desa di kawasan perbatasan.',
                'e'     => 'Rapat koordinasi dihadiri oleh kepala dinas, sekretaris, dan, para kepala bidang.',
                'exp'   => 'Sesuai EYD V, tanda koma dipakai **sebelum kata penghubung pertentangan** seperti *melainkan*, *tetapi*, dan *sedangkan* (opsi D benar). Opsi A kurang koma sebelum *melainkan*; B kurang koma setelah anak kalimat di awal; C salah menempatkan koma sebelum *bahwa*; E salah menempatkan koma setelah *dan*.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-029', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Kata Baku KBBI VI',
                'q'     => 'Deretan kata berikut yang **seluruhnya merupakan bentuk baku** sesuai KBBI adalah...',
                'a'     => 'analisa, sistim, resiko, konkrit, otentik',
                'b'     => 'analisis, sistem, risiko, konkret, autentik',
                'c'     => 'analisis, sistem, resiko, konkret, autentik',
                'd'     => 'analisa, sistem, risiko, konkrit, autentik',
                'e'     => 'analisis, sistim, risiko, konkret, otentik',
                'exp'   => 'Bentuk baku yang tepat menurut KBBI adalah **analisis** (bukan *analisa*), **sistem** (bukan *sistim*), **risiko** (bukan *resiko*), **konkret** (bukan *konkrit*), dan **autentik** (bukan *otentik*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK10-030', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Kepaduan Paragraf (Kalimat Sumbang)',
                'q'     => "Bacalah paragraf berikut:\n(1) Literasi keuangan menjadi bekal penting bagi generasi muda di era transaksi nontunai. (2) Kemudahan layanan pinjaman daring dan cicilan digital sering kali mendorong perilaku konsumtif apabila tidak diimbangi perencanaan anggaran yang matang. (3) Oleh karena itu, edukasi mengenai pengelolaan pos pengeluaran, dana darurat, dan investasi legal perlu ditanamkan sejak bangku pendidikan. (4) Kebiasaan mencatat arus kas bulanan juga terbukti membantu kaum muda menghindari jeratan utang konsumtif. (5) Selain itu, harga tiket pertandingan olahraga internasional cenderung meningkat menjelang babak final turnamen.\n\nKalimat yang **tidak padu (sumbang)** dalam paragraf tersebut adalah kalimat nomor...",
                'a'     => '(1)',
                'b'     => '(2)',
                'c'     => '(3)',
                'd'     => '(4)',
                'e'     => '(5)',
                'exp'   => 'Kalimat (1)–(4) secara konsisten membahas **pentingnya literasi dan pengelolaan keuangan bagi generasi muda**. Kalimat **(5)** menyimpang jauh dari gagasan pokok karena membahas kenaikan harga tiket turnamen olahraga.',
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
