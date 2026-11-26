<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket6TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 6 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal: Pergerakan Nasional, Perhimpunan Indonesia, Kongres Perempuan 1928, Proklamasi) ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Manifesto Politik Perhimpunan Indonesia 1925',
                'q'     => 'Organisasi mahasiswa Indonesia di Belanda, **Perhimpunan Indonesia (PI)**, pada tahun 1925 merumuskan Manifesto Politik yang menegaskan prinsip *self-help* (berdiri di atas kaki sendiri), nonkooperasi, persatuan nasional, dan kemerdekaan penuh. Makna strategis manifesto tersebut bagi perkembangan nasionalisme Indonesia adalah...',
                'a'     => 'Menjadikan Belanda sebagai satu-satunya mitra politik untuk membentuk kerajaan otonom Hindia Belanda',
                'b'     => 'Membatasi keanggotaan organisasi pergerakan hanya bagi lulusan perguruan tinggi Eropa',
                'c'     => 'Menggeser orientasi perjuangan dari sekadar perbaikan nasib di bawah kolonial menjadi tuntutan tegas kemerdekaan Indonesia yang bersatu dan berdikari',
                'd'     => 'Menghapus peran organisasi kebudayaan daerah dalam seluruh kegiatan pergerakan rakyat',
                'e'     => 'Mengajak pemerintah kolonial membentuk parlemen bersama dengan hak veto bagi gubernur jenderal',
                'exp'   => 'Manifesto Politik Perhimpunan Indonesia (1925) yang digagas Mohammad Hatta dkk. memelopori penggunaan nama **Indonesia** secara politis dan menggeser perjuangan menuju **kemerdekaan penuh, persatuan nasional, serta kemandirian (*self-help*)**.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — Kongres Perempuan Indonesia I (1928)',
                'q'     => 'Diselenggarakannya **Kongres Perempuan Indonesia I** di Yogyakarta pada 22–25 Desember 1928, kurang dari dua bulan setelah Sumpah Pemuda, memiliki nilai historis yang kuat bagi nasionalisme karena...',
                'a'     => 'Menyatukan berbagai organisasi perempuan lintas daerah dan agama dalam perjuangan bersama demi emansipasi, pendidikan, dan persatuan bangsa',
                'b'     => 'Menetapkan larangan bagi perempuan untuk terlibat dalam kegiatan politik kebangsaan',
                'c'     => 'Memisahkan gerakan perempuan dari cita-cita kemerdekaan Indonesia agar fokus pada urusan rumah tangga',
                'd'     => 'Membubarkan seluruh organisasi pemuda yang hadir dalam Kongres Pemuda II',
                'e'     => 'Mengubah seluruh sekolah pribumi menjadi sekolah khusus militer bagi perempuan',
                'exp'   => 'Kongres Perempuan Indonesia I (22 Desember 1928, yang kini diperingati sebagai Hari Ibu) melahirkan federasi **Perikatan Perempuan Indonesia (PPI)** yang menyatukan perjuangan kaum perempuan lintas latar belakang dalam bingkai persatuan nasional.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-003', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Peristiwa Rengasdengklok & Proklamasi 1945',
                'q'     => 'Perbedaan pendapat antara golongan muda dan golongan tua menjelang Proklamasi Kemerdekaan 17 Agustus 1945 yang memuncak pada Peristiwa Rengasdengklok pada hakikatnya berakar pada perbedaan pandangan mengenai...',
                'a'     => 'Bentuk negara apakah berbentuk serikat atau monarki konstitusional',
                'b'     => 'Pemilihan bahasa nasional yang akan dipakai dalam teks proklamasi',
                'c'     => 'Penentuan ibu kota negara antara Jakarta dan Yogyakarta',
                'd'     => 'Pembagian kekuasaan menteri dalam kabinet pertama Republik Indonesia',
                'e'     => 'Waktu dan mekanisme proklamasi agar kemerdekaan dinyatakan murni atas kekuatan bangsa sendiri tanpa campur tangan Jepang',
                'exp'   => 'Golongan muda menghendaki proklamasi segera dilaksanakan di luar PPKI agar tidak dianggap hadiah Jepang, sementara golongan tua menginginkan persiapan matang guna menghindari pertumpahan darah. Keduanya bertemu pada tekad bulat memproklamasikan kemerdekaan **atas nama bangsa Indonesia**.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-004', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Naskah Proklamasi 17 Agustus 1945',
                'q'     => 'Perubahan redaksi pada konsep naskah Proklamasi dari frasa *"wakil-wakil bangsa Indonesia"* menjadi **"Atas nama bangsa Indonesia: Soekarno/Hatta"** atas usul Sukarni mencerminkan nilai kebangsaan yang sangat mendasar, yaitu...',
                'a'     => 'Pemusatan kekuasaan negara secara mutlak pada dua tokoh tanpa peran rakyat',
                'b'     => 'Penegasan kedaulatan rakyat secara utuh bahwa kemerdekaan adalah milik seluruh bangsa Indonesia, bukan segelintir elite bentukan kolonial',
                'c'     => 'Pengabaian jasa para anggota PPKI dalam merumuskan dasar negara',
                'd'     => 'Keinginan menjadikan proklamasi sebagai pernyataan pribadi tokoh nasionalis di Jakarta',
                'e'     => 'Upaya menghindari pengakuan diplomatik dari negara-negara Sekutu',
                'exp'   => 'Usul Sukarni agar naskah ditandatangani **Soekarno-Hatta atas nama bangsa Indonesia** menegaskan bahwa Proklamasi merupakan pernyataan kedaulatan seluruh rakyat Indonesia, sekaligus mencegah kesan sebagai keputusan badan bentukan Jepang.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-005', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Diaspora & Persatuan Kebangsaan',
                'q'     => 'Seorang ASN menerima beasiswa tugas belajar doktoral di luar negeri dengan pembiayaan APBN. Setelah lulus dan mendapat tawaran gaji jauh lebih tinggi dari perusahaan asing, sikap yang paling mencerminkan semangat nasionalisme dan pengabdian kepada bangsa adalah...',
                'a'     => 'Menetap secara permanen di luar negeri tanpa memberi kabar kepada instansi pengutus',
                'b'     => 'Mengajukan pengunduran diri dari ASN segera setelah menerima ijazah tanpa menjalankan ikatan dinas',
                'c'     => 'Meminta perpanjangan izin tinggal tanpa batas waktu sambil bekerja penuh waktu di luar negeri',
                'd'     => 'Kembali ke tanah air sesuai komitmen ikatan dinas untuk menerapkan ilmu, inovasi, dan jejaring riset global bagi kemajuan layanan publik nasional',
                'e'     => 'Menyimpan hasil risetnya untuk kepentingan pribadi agar tidak dimanfaatkan instansi pemerintah',
                'exp'   => 'Nasionalisme modern seorang ASN penerima beasiswa negara diwujudkan melalui **komitmen kembali mengabdi** serta mentransfer ilmu dan jejaring internasional demi kemajuan pembangunan nasional.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK6-006', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Integrasi Sosial & Anti-Primordialisme',
                'q'     => 'Dalam seleksi panitia pelaksana kegiatan pembangunan desa wisata, seorang pejabat daerah menolak mengusulkan nama warga kompeten hanya karena warga tersebut berasal dari suku pendatang. Sikap pejabat tersebut bertentangan dengan nilai nasionalisme karena menumbuhkan...',
                'a'     => 'Patriotisme inklusif',
                'b'     => 'Meritokrasi kebangsaan',
                'c'     => 'Primordialisme sempit yang mengancam kohesi nasional',
                'd'     => 'Solidaritas lintas kultural',
                'e'     => 'Gotong royong konstitusional',
                'exp'   => 'Mengutamakan ikatan asal daerah/suku secara eksklusif dan mendiskriminasi warga lain yang kompeten merupakan bentuk **primordialisme sempit** yang mencederai persatuan bangsa dan prinsip kesetaraan warga negara.',
            ],

            // === INTEGRITAS (6 soal: Tindak Pidana Korupsi UU Tipikor & Kode Etik ASN) ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-007', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — UU Tipikor (Pemerasan dalam Jabatan)',
                'q'     => 'Seorang pejabat perizinan secara aktif memaksa pemohon izin mendirikan bangunan untuk menyerahkan sejumlah uang dengan ancaman permohonannya akan dipersulit atau ditolak apabila tidak membayar. Dalam klasifikasi tindak pidana korupsi menurut **UU Nomor 31 Tahun 1999 jo. UU Nomor 20 Tahun 2001**, perbuatan tersebut paling tepat dikategorikan sebagai...',
                'a'     => 'Gratifikasi biasa',
                'b'     => 'Pemerasan dalam jabatan',
                'c'     => 'Penggelapan barang bukti',
                'd'     => 'Benturan kepentingan tidak langsung',
                'e'     => 'Kelalaian administratif ringan',
                'exp'   => 'Pasal 12 huruf e UU 20/2001 mengategorikan pegawai negeri/penyelenggara negara yang menyalahgunakan kekuasaan dengan **memaksa seseorang memberikan sesuatu atau membayar** sebagai tindak pidana **pemerasan dalam jabatan**.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-008', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — UU Tipikor (Penggelapan dalam Jabatan)',
                'q'     => 'Seorang bendahara pengeluaran yang diberi kewenangan menyimpan dana operasional kegiatan secara sengaja memalsukan kuitansi pembelian alat tulis dan mengambil selisih dana negara untuk kepentingan pribadi. Perbuatan tersebut dalam UU Pemberantasan Tipikor termasuk kategori...',
                'a'     => 'Suap menyuap lintas swasta',
                'b'     => 'Gratifikasi yang diizinkan',
                'c'     => 'Pelanggaran jam kerja pegawai',
                'd'     => 'Penggelapan dalam jabatan',
                'e'     => 'Kesalahan pencatatan teknis',
                'exp'   => 'Menurut Pasal 8 dan Pasal 9 UU 20/2001, pegawai negeri yang dengan sengaja **menggelapkan uang/surat berharga yang disimpan karena jabatannya** atau memalsukan buku/daftar pemeriksaan administrasi termasuk **penggelapan dalam jabatan**.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-009', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Perbedaan Suap dan Gratifikasi',
                'q'     => 'Perbedaan mendasar antara tindak pidana **suap menyuap** dengan **gratifikasi** sebagaimana diatur dalam UU Pemberantasan Tindak Pidana Korupsi terletak pada...',
                'a'     => 'Adanya kesepakatan timbal balik (*meeting of minds*) untuk berbuat atau tidak berbuat sesuatu dalam jabatan pada suap, sedangkan gratifikasi bersifat pemberian luas tanpa kesepakatan awal namun berpotensi memengaruhi objektivitas jabatan',
                'b'     => 'Nilai nominal uangnya, yakni suap selalu berupa uang tunai sedangkan gratifikasi selalu berupa makanan ringan',
                'c'     => 'Waktu pemberiannya, yakni suap hanya terjadi di hari kerja sedangkan gratifikasi di hari libur',
                'd'     => 'Status pelakunya, yakni suap hanya berlaku bagi swasta sedangkan gratifikasi hanya bagi mahasiswa',
                'e'     => 'Kewajiban pelaporannya, yakni suap boleh disimpan bila dilaporkan dalam 30 hari kerja sedangkan gratifikasi langsung dipenjara',
                'exp'   => 'Pada **suap**, terdapat kesepakatan/transaksi (*meeting of minds*) agar pejabat melakukan atau tidak melakukan sesuatu yang bertentangan dengan kewajibannya. Pada **gratifikasi**, pemberian tidak didahului kesepakatan transaksional, tetapi tetap dianggap suap bila berhubungan dengan jabatan dan tidak dilaporkan ke KPK dalam 30 hari kerja.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-010', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Kode Etik & Kode Perilaku ASN (UU 20/2023)',
                'q'     => 'Seorang analis data di instansi pemerintah memperoleh akses terhadap basis data pribadi pemohon bantuan sosial. Menjelang pemilihan kepala daerah, seorang tim sukses memintanya membocorkan daftar kontak warga dengan imbalan besar. Berdasarkan kode etik dan kode perilaku ASN, tindakan berintegritas yang wajib dilakukan adalah...',
                'a'     => 'Memberikan sebagian data lama yang dianggap tidak lagi sensitif',
                'b'     => 'Menyerahkan data secara anonim tanpa mencantumkan alamat rumah',
                'c'     => 'Meminta persetujuan lisan rekan seruangan sebelum menyerahkan data',
                'd'     => 'Menjual data tersebut lalu menyumbangkan hasilnya untuk kegiatan sosial kantor',
                'e'     => 'Menolak tegas permintaan tersebut, menjaga kerahasiaan data negara dan netralitas ASN, serta melaporkan upaya intervensi tersebut kepada atasan/pejabat berwenang',
                'exp'   => 'Nilai dasar **BerAKHLAK** (Akuntabel dan Loyal) serta kode etik ASN dalam UU 20/2023 mewajibkan ASN **menjaga rahasia jabatan dan rahasia negara**, melindungi data pribadi warga, serta mempertahankan netralitas dari kepentingan politik praktis.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-011', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Perbuatan Curang Pengadaan Barang/Jasa',
                'q'     => 'Dalam proyek pembangunan ruang kelas sekolah negeri, pengawas lapangan mengetahui kontraktor sengaja mengurangi ketebalan besi beton dari spesifikasi kontrak agar memperoleh keuntungan berlebih, namun pengawas membiarkannya demi menghindari konflik. Tindakan pengawas tersebut melanggar integritas karena turut memfasilitasi...',
                'a'     => 'Efisiensi biaya operasional sekolah',
                'b'     => 'Inovasi konstruksi ramah anggaran',
                'c'     => 'Perbuatan curang dalam proyek pemerintah yang membahayakan keselamatan publik dan merugikan keuangan negara',
                'd'     => 'Fleksibilitas pelaksanaan kontrak swakelola',
                'e'     => 'Kebebasan bernegosiasi antara pengawas dan kontraktor',
                'exp'   => 'Pasal 7 UU 31/1999 jo. UU 20/2001 menjerat pemborong dan **pengawas proyek yang sengaja membiarkan perbuatan curang** dalam pembangunan yang dapat membahayakan keselamatan orang/barang dan merugikan negara.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK6-012', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Integritas — Pengendalian Gratifikasi & Akuntabilitas ASN',
                'q'     => 'Anda ditugaskan mengaudit laporan pertanggungjawaban dana hibah sebuah organisasi. Saat pemeriksaan berlangsung, pengurus organisasi menawarkan fasilitas penginapan hotel berbintang dan tiket wisata keluarga untuk Anda. Prinsip integritas yang paling tepat Anda terapkan adalah...',
                'a'     => 'Menerima fasilitas penginapan saja asalkan hasil audit tetap ditulis objektif',
                'b'     => 'Menolak seluruh fasilitas di luar ketentuan perjalanan dinas resmi guna menjaga independensi dan objektivitas pemeriksaan',
                'c'     => 'Mengalihkan tiket wisata tersebut kepada staf administrasi lain di kantor',
                'd'     => 'Menerima fasilitas tersebut karena tidak berbentuk uang tunai secara langsung',
                'e'     => 'Menyetujuinya dengan syarat dicatat dalam nota pribadi tanpa sepengetahuan pimpinan',
                'exp'   => 'Fasilitas penginapan dan tiket wisata dari pihak yang sedang diaudit merupakan **gratifikasi yang berhubungan dengan jabatan** dan menimbulkan benturan kepentingan. Auditor berintegritas wajib menolaknya demi menjaga independensi.',
            ],

            // === BELA NEGARA (6 soal: Diplomasi Budaya & Ketahanan Lingkungan Hidup) ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-013', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Diplomasi Budaya & Soft Power',
                'q'     => 'Upaya pemerintah dan masyarakat Indonesia mendaftarkan serta melestarikan **Batik, Angklung, Wayang, Gamelan, dan Kebaya** dalam daftar Warisan Budaya Takbenda UNESCO sekaligus mempromosikannya di forum internasional merupakan bentuk bela negara nonfisik melalui...',
                'a'     => 'Diplomasi budaya (*soft power*) untuk menjaga jati diri, kedaulatan kultural, dan citra positif Indonesia di mata dunia',
                'b'     => 'Paksaan budaya agar negara lain menghapus seni tradisional mereka sendiri',
                'c'     => 'Komersialisasi simbol negara tanpa perlindungan hak kekayaan intelektual komunal',
                'd'     => 'Pengalihan fungsi pertahanan militer sepenuhnya kepada lembaga kebudayaan',
                'e'     => 'Pembatasan pertukaran pelajar dan seniman antarnegara sahabat',
                'exp'   => 'Diplomasi budaya merupakan bagian dari **bela negara nonmiliter** yang memperkuat jati diri bangsa, melindungi warisan kultural dari klaim asing, serta meningkatkan pengaruh positif (*soft power*) Indonesia di kancah internasional.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-014', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Ketahanan Lingkungan Hidup',
                'q'     => 'Rehabilitasi hutan mangrove secara terpadu di kawasan pesisir dan pulau-pulau terluar Indonesia memiliki keterkaitan langsung dengan strategi **bela negara** karena...',
                'a'     => 'Menggantikan seluruh peran kapal patroli penjaga batas maritim',
                'b'     => 'Menghapus kebutuhan pembangunan infrastruktur pelabuhan perikanan',
                'c'     => 'Menjadikan kawasan pesisir tertutup bagi aktivitas ekonomi nelayan lokal',
                'd'     => 'Hanya bermanfaat untuk proyek penelitian jangka pendek tanpa dampak wilayah',
                'e'     => 'Mencegah abrasi dan tenggelamnya pulau terluar yang menjadi titik pangkal batas kedaulatan maritim sekaligus menjaga ketahanan ekosistem pesisir',
                'exp'   => 'Pulau-pulau kecil terluar berperan penting sebagai **titik dasar penentuan batas wilayah laut Indonesia**. Pelestarian mangrove mencegah abrasi/hilangnya daratan sekaligus memperkuat ketahanan ekologi dan ekonomi masyarakat pesisir.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-015', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Ancaman Nonmiliter Ekologis (Karhutla)',
                'q'     => 'Pembukaan lahan gambut dengan cara membakar yang memicu bencana kabut asap lintas batas negara merupakan ancaman nonmiliter serius bagi negara. Wujud bela negara yang paling konkret dari seorang ASN dan warga di wilayah rawan karhutla adalah...',
                'a'     => 'Menunggu bantuan pemadaman dari negara tetangga ketika api sudah meluas',
                'b'     => 'Membiarkan praktik pembakaran lahan tradisional demi menekan biaya produksi sesaat',
                'c'     => 'Menyembunyikan data titik panas (*hotspot*) agar citra daerah tetap baik',
                'd'     => 'Berpartisipasi aktif dalam edukasi pembukaan lahan tanpa bakar, sistem peringatan dini titik api, dan penegakan aturan lingkungan secara konsisten',
                'e'     => 'Menutup akses media dan peneliti lingkungan ke kawasan lahan gambut',
                'exp'   => 'Kesadaran bela negara mencakup kepekaan terhadap **ancaman ekologis**. Pencegahan karhutla melalui pembukaan lahan tanpa bakar, deteksi dini, dan kepatuhan hukum melindungi kesehatan rakyat, ekosistem, dan wibawa diplomatik negara.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-016', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Transisi Energi & Kemandirian Bangsa',
                'q'     => 'Kebijakan percepatan pengembangan energi baru terbarukan (panas bumi, surya, dan bioenergi lokal) serta pengurangan ketergantungan impor bahan bakar fosil mencerminkan nilai bela negara terutama pada aspek...',
                'a'     => 'Ekspansi wilayah pertahanan ke luar negeri',
                'b'     => 'Penguatan ketahanan energi dan keberlanjutan lingkungan hidup demi kedaulatan nasional jangka panjang',
                'c'     => 'Penghapusan peran masyarakat dalam penghematan listrik sehari-hari',
                'd'     => 'Penolakan seluruh kerja sama teknologi bersih dengan negara lain',
                'e'     => 'Pengabaian dampak perubahan iklim demi eksploitasi sumber daya secara cepat',
                'exp'   => 'Kemandirian energi ramah lingkungan memperkuat **ketahanan nasional** dari gejolak pasokan global sekaligus melindungi lingkungan hidup Indonesia bagi generasi mendatang.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-017', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Peran ASN dalam Diplomasi Bahasa & Budaya',
                'q'     => 'Program pengiriman pengajar **Bahasa Indonesia bagi Penutur Asing (BIPA)** dan misi kesenian Nusantara ke berbagai universitas luar negeri berkontribusi langsung pada bela negara karena...',
                'a'     => 'Mewajibkan seluruh mahasiswa asing berpindah kewarganegaraan menjadi WNI',
                'b'     => 'Menghapus penggunaan bahasa resmi PBB di forum diplomasi dunia',
                'c'     => 'Memperluas pemahaman lintas bangsa tentang nilai Pancasila, budaya Indonesia, dan memperkuat posisi diplomatik Indonesia secara damai',
                'd'     => 'Menjadikan seluruh perguruan tinggi luar negeri berada di bawah kendali kementerian Indonesia',
                'e'     => 'Mengurangi anggaran pendidikan dasar di dalam negeri',
                'exp'   => 'Program BIPA dan misi budaya adalah instrumen **diplomasi publik** yang memperkenalkan bahasa, budaya, dan nilai damai Indonesia di dunia internasional sehingga memperkokoh wibawa bangsa.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK6-018', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Nilai Dasar Rela Berkorban & Peduli Lingkungan',
                'q'     => 'Di lingkungan perkantoran instansi pemerintah, gerakan pengurangan plastik sekali pakai, pemilahan sampah terpadu, dan penghematan energi listrik serta air sering dianggap hal sepele. Padahal dalam kerangka bela negara, kebiasaan tersebut merupakan wujud nyata dari...',
                'a'     => 'Kesadaran berbangsa dan cinta tanah air melalui tindakan preventif menjaga daya dukung lingkungan dan efisiensi sumber daya negara',
                'b'     => 'Kewajiban tambahan yang hanya relevan bagi pegawai Kementerian Lingkungan Hidup',
                'c'     => 'Kegiatan seremonial semata yang tidak berdampak pada ketahanan nasional',
                'd'     => 'Bentuk pembatasan hak pegawai untuk menggunakan fasilitas kantor',
                'e'     => 'Strategi menggantikan tugas TNI dalam menjaga perbatasan darat',
                'exp'   => 'UU Nomor 23 Tahun 2019 menegaskan bela negara dilakukan sesuai **profesi dan peran masing-masing**. Menghemat energi, air, dan mengurangi limbah di kantor adalah kontribusi konkret menjaga kelestarian alam dan efisiensi sumber daya negara.',
            ],

            // === PILAR NEGARA (6 soal: HAM dalam UUD NRI Tahun 1945 Pasal 28A–28J) ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-019', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — UUD 1945 Pasal 28I ayat (1) (Non-Derogable Rights)',
                'q'     => 'Dalam **Pasal 28I ayat (1) UUD NRI Tahun 1945**, terdapat hak asasi manusia yang bersifat mutlak dan **tidak dapat dikurangi dalam keadaan apa pun** (*non-derogable rights*). Manakah kelompok hak berikut yang seluruhnya termasuk dalam pasal tersebut?',
                'a'     => 'Hak memiliki kendaraan pribadi, hak berwisata, dan hak memperoleh cuti tahunan',
                'b'     => 'Hak berdemonstrasi tanpa batas waktu, hak mendirikan badan usaha, dan hak menolak pajak',
                'c'     => 'Hak memperoleh rumah dinas, hak memilih tempat tugas, dan hak menerima tunjangan jabatan',
                'd'     => 'Hak untuk hidup, hak tidak disiksa, hak kemerdekaan pikiran dan hati nurani, hak beragama, hak tidak diperbudak, hak diakui sebagai pribadi di hadapan hukum, dan hak tidak dituntut atas dasar hukum yang berlaku surut',
                'e'     => 'Hak kebebasan berkumpul tanpa izin, hak atas kebebasan pers mutlak, dan hak memiliki tanah tanpa batas luas',
                'exp'   => 'Pasal 28I ayat (1) UUD 1945 secara eksplisit menyebutkan tujuh **hak yang tidak dapat dikurangi dalam keadaan apa pun**: hak hidup, tidak disiksa, kemerdekaan pikiran & hati nurani, beragama, tidak diperbudak, diakui sebagai pribadi di hadapan hukum, serta tidak dituntut berdasarkan hukum yang berlaku surut (*non-retroaktif*).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-020', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — UUD 1945 Pasal 28J ayat (1) & (2)',
                'q'     => 'Seseorang menyebarkan ujaran kebencian bermuatan SARA di media sosial lalu berdalih tindakannya dilindungi kebebasan berekspresi. Berdasarkan **Pasal 28J ayat (1) dan ayat (2) UUD NRI Tahun 1945**, alasan konstitusional yang membenarkan pembatasan tindakan tersebut adalah...',
                'a'     => 'Kebebasan berpendapat sama sekali tidak dijamin dalam UUD 1945',
                'b'     => 'Setiap orang wajib menghormati HAM orang lain dan tunduk pada pembatasan yang ditetapkan undang-undang demi menjamin pengakuan hak orang lain, moral, nilai agama, keamanan, dan ketertiban umum',
                'c'     => 'Hanya pejabat pemerintah yang diperbolehkan menyampaikan pendapat di ruang digital',
                'd'     => 'Hak asasi manusia di Indonesia sepenuhnya bergantung pada kebijakan kepala daerah setempat',
                'e'     => 'Pasal 28J menghapus seluruh jaminan kebebasan berserikat dan mengeluarkan pendapat',
                'exp'   => 'Pasal 28J UUD 1945 menegaskan bahwa pelaksanaan HAM di Indonesia tidak bersifat absolut tanpa batas; setiap orang wajib menghormati hak orang lain dan tunduk pada **pembatasan yang ditetapkan dengan undang-undang** demi ketertiban umum, keamanan, moral, dan nilai agama dalam masyarakat demokratis.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-021', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — UUD 1945 Pasal 28D ayat (1)',
                'q'     => 'Jaminan konstitusional bahwa *"setiap orang berhak atas pengakuan, jaminan, perlindungan, dan kepastian hukum yang adil serta perlakuan yang sama di hadapan hukum"* diatur secara tegas dalam UUD NRI Tahun 1945 pada...',
                'a'     => 'Pasal 28A',
                'b'     => 'Pasal 28B ayat (1)',
                'c'     => 'Pasal 28C ayat (2)',
                'd'     => 'Pasal 28F',
                'e'     => 'Pasal 28D ayat (1)',
                'exp'   => 'Prinsip *equality before the law* dan kepastian hukum yang adil tercantum dalam **Pasal 28D ayat (1) UUD NRI Tahun 1945**. Sementara 28A tentang hak hidup, 28B tentang keluarga/anak, 28C tentang pendidikan/kemajuan, dan 28F tentang komunikasi/informasi.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-022', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — UUD 1945 Pasal 28H & Hak Sosial Ekonomi',
                'q'     => 'Program jaminan kesehatan nasional (BPJS Kesehatan) bagi masyarakat kurang mampu serta penyediaan hunian layak dan lingkungan hidup sehat merupakan wujud pelaksanaan tanggung jawab negara atas amanat HAM dalam UUD 1945, khususnya...',
                'a'     => 'Pasal 28H ayat (1) dan ayat (3) tentang hak hidup sejahtera, lingkungan sehat, pelayanan kesehatan, serta jaminan sosial',
                'b'     => 'Pasal 28E ayat (3) tentang kebebasan berserikat dan berkumpul',
                'c'     => 'Pasal 28G ayat (2) tentang hak memperoleh suaka politik dari negara lain',
                'd'     => 'Pasal 28D ayat (4) tentang hak atas status kewarganegaraan',
                'e'     => 'Pasal 28B ayat (1) tentang hak membentuk keluarga melalui perkawinan yang sah',
                'exp'   => '**Pasal 28H ayat (1)** menjamin hak hidup sejahtera lahir batin, bertempat tinggal, lingkungan hidup baik dan sehat, serta pelayanan kesehatan; sedangkan **Pasal 28H ayat (3)** menjamin hak atas jaminan sosial.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-023', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — UUD 1945 Pasal 28I ayat (4) & Tanggung Jawab Negara',
                'q'     => 'Berdasarkan **Pasal 28I ayat (4) UUD NRI Tahun 1945**, perlindungan, pemajuan, penegakan, dan pemenuhan hak asasi manusia merupakan tanggung jawab utama dari...',
                'a'     => 'Lembaga swadaya masyarakat internasional semata',
                'b'     => 'Perusahaan swasta penyedia lapangan kerja',
                'c'     => 'Negara, terutama pemerintah',
                'd'     => 'Pengadilan arbitrase perdagangan dunia',
                'e'     => 'Organisasi kemasyarakatan tingkat desa saja',
                'exp'   => 'Pasal 28I ayat (4) UUD NRI Tahun 1945 secara tegas menyatakan: *"Perlindungan, pemajuan, penegakan, dan pemenuhan hak asasi manusia adalah tanggung jawab **negara, terutama pemerintah**."*',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK6-024', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Pasal 28F UUD 1945 & Keterbukaan Informasi',
                'q'     => 'Seorang warga mengajukan permohonan data realisasi anggaran perbaikan jalan kabupaten kepada PPID instansi pemerintah sesuai prosedur UU Keterbukaan Informasi Publik. Penolakan permohonan data publik yang bukan informasi dikecualikan bertentangan dengan jaminan HAM dalam **Pasal 28F UUD 1945**, yaitu hak untuk...',
                'a'     => 'Memperoleh suaka politik dari pemerintah daerah',
                'b'     => 'Membentuk serikat pekerja di kantor dinas',
                'c'     => 'Memilih pekerjaan dan kewarganegaraan',
                'd'     => 'Berkomunikasi serta mencari, memperoleh, memiliki, menyimpan, mengolah, dan menyampaikan informasi',
                'e'     => 'Mendapat perlakuan khusus tanpa mengikuti prosedur administrasi',
                'exp'   => '**Pasal 28F UUD 1945** menjamin hak setiap orang untuk berkomunikasi dan memperoleh informasi guna mengembangkan pribadi dan lingkungan sosialnya, yang dioperasionalkan melalui UU Keterbukaan Informasi Publik.',
            ],

            // === BAHASA NEGARA (6 soal: Koherensi Paragraf, Makna Kata, Imbuhan) ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-025', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Koherensi Paragraf & Kalimat Sumbang',
                'q'     => 'Cermati paragraf berikut: (1) Pengelolaan arsip digital di instansi pemerintah mempercepat penelusuran dokumen penting dalam hitungan detik. (2) Selain itu, sistem penyimpanan terenkripsi menurunkan risiko kehilangan berkas akibat bencana seperti kebakaran atau banjir. (3) Penggunaan ruang penyimpanan fisik pun dapat dihemat secara signifikan untuk keperluan layanan masyarakat lainnya. (4) Oleh karena itu, digitalisasi arsip menjadi langkah strategis modernisasi birokrasi. (5) Harga kertas fotokopi di pasar tradisional tahun ini dipengaruhi oleh fluktuasi biaya angkut antarpulau. Kalimat yang **merusak koherensi (kepaduan)** paragraf tersebut adalah kalimat nomor...',
                'a'     => '(1)',
                'b'     => '(2)',
                'c'     => '(3)',
                'd'     => '(4)',
                'e'     => '(5)',
                'exp'   => 'Kalimat (1) hingga (4) secara padu membahas **manfaat pengelolaan arsip digital** bagi birokrasi. Kalimat **(5)** menyimpang jauh karena membahas harga kertas fotokopi dan biaya angkut antarpulau, sehingga menjadi kalimat sumbang.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-026', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Peluluhan Imbuhan meN- (K-T-S-P)',
                'q'     => 'Pembentukan kata berimbuhan **meN-** yang seluruhnya **benar** sesuai kaidah morfologi bahasa Indonesia baku adalah...',
                'a'     => 'mensosialisasikan, mengkonsumsi, menterjemahkan, mempengaruhi',
                'b'     => 'menyosialisasikan, mengonsumsi, menterjemahkan, memengaruhi',
                'c'     => 'menyosialisasikan, mengonsumsi, menerjemahkan, memengaruhi',
                'd'     => 'mensosialisasikan, mengonsumsi, menerjemahkan, mempengaruhi',
                'e'     => 'menyosialisasikan, mengkonsumsi, menerjemahkan, memengaruhi',
                'exp'   => 'Fonem awal **k, t, s, p** yang diikuti huruf vokal luluh ketika diberi awalan *meN-*: *sosialisasi* -> **menyosialisasikan**, *konsumsi* -> **mengonsumsi**, *terjemah* -> **menerjemahkan**, dan *pengaruh* -> **memengaruhi**.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-027', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Bahasa Negara — Ketepatan Konjungsi Antarkalimat (Koherensi)',
                'q'     => 'Cermati dua kalimat berikut: *"Pemerintah daerah telah menyediakan layanan perizinan daring selama 24 jam penuh. ..., masih banyak pelaku usaha kecil di kecamatan terpencil yang memilih datang langsung ke kantor karena keterbatasan literasi digital."* Konjungsi antarkalimat yang paling tepat untuk mengisi bagian rumpang agar kedua kalimat koheren adalah...',
                'a'     => 'Akan tetapi',
                'b'     => 'Oleh sebab itu',
                'c'     => 'Dengan demikian',
                'd'     => 'Selain itu',
                'e'     => 'Bahkan',
                'exp'   => 'Kalimat kedua menyatakan kenyataan yang **bertentangan** dengan kemudahan yang disebutkan pada kalimat pertama. Konjungsi antarkalimat pertentangan yang baku di awal kalimat adalah **Akan tetapi** (diikuti tanda koma).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-028', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Makna Kata Baku & Kontekstual',
                'q'     => 'Perhatikan kalimat berikut: *"Inspektorat melakukan audit menyeluruh guna memastikan tidak ada **anomali** dalam penyaluran dana bantuan pendidikan."* Makna kata **anomali** yang paling tepat sesuai KBBI dalam konteks kalimat tersebut adalah...',
                'a'     => 'Kesesuaian mutlak dengan prosedur operasional standar',
                'b'     => 'Penyimpangan atau ketidaknormalan dari keadaan yang seharusnya',
                'c'     => 'Percepatan penyerapan anggaran pada akhir tahun',
                'd'     => 'Penghargaan kinerja bagi pengelola anggaran terbaik',
                'e'     => 'Kesepakatan bersama antara auditor dan penerima dana',
                'exp'   => 'Menurut KBBI, **anomali** bermakna *ketidaknormalan; penyimpangan dari normal; kelainan*. Dalam konteks audit, anomali merujuk pada ketidaksesuaian atau penyimpangan dari ketentuan.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-029', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Ketepatan Imbuhan meN-...-kan vs meN-...-i',
                'q'     => 'Manakah kalimat berikut yang menggunakan kata berimbuhan **-kan** dan **-i** secara **tepat** sesuai kaidah sintaksis bahasa Indonesia?',
                'a'     => 'Kepala dinas menugasi proyek renovasi gedung kepada tim teknis baru.',
                'b'     => 'Petugas loket menyerahi formulir pendaftaran kepada setiap pemohon.',
                'c'     => 'Pemerintah provinsi menghadiahkan para atlet berprestasi sebuah piagam penghargaan.',
                'd'     => 'Kepala dinas menugaskan penyusunan laporan tahunan kepada bagian perencanaan, lalu menugasi staf senior untuk mengawasi kualitas datanya.',
                'e'     => 'Tim penyuluh menerangkan warga desa mengenai bahaya pinjaman ilegal.',
                'exp'   => 'Akhiran **-kan** menghendaki objek berupa *barang/hal yang dikenai tindakan* (**menugaskan penyusunan laporan**, *menyerahkan formulir*, *menghadiahkan piagam*), sedangkan akhiran **-i** menghendaki objek *penerima/sasaran* (**menugasi staf senior**, *menghadiahi atlet*). Jadi pilihan D tepat secara gramatikal.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK6-030', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Awalan di- vs Kata Depan di & Pembentukan Nomina',
                'q'     => 'Penulisan awalan **di-**, kata depan **di**, dan kata berimbuhan **peN-...-an** yang seluruhnya **baku** terdapat pada kalimat...',
                'a'     => 'Rapat koordinasi di selenggarakan diaula kantor dengan agenda pengrusakan arsip kedaluwarsa.',
                'b'     => 'Berkas yang sudah di verifikasi dapat diambil di loket pelayanan pengesahan.',
                'c'     => 'Pelatihan penulisan naskah dinas dilaksanakan di gedung diklat dan di ikuti seluruh peserta.',
                'd'     => 'Laporan pertanggung jawaban di serahkan ke bagian keuangan di lantai dua.',
                'e'     => 'Dokumen perjanjian kerja sama disimpan di ruang arsip setelah melalui proses pengubahan redaksi dan pengesahan pimpinan.',
                'exp'   => 'Awalan pasif ditulis serangkai (**disimpan**), kata depan penunjuk tempat ditulis terpisah (**di ruang arsip**), dan bentuk baku dari kata dasar *ubah* serta *sah* dengan konfiks *peN-...-an* adalah **pengubahan** (bukan *perubahan* bila bermakna proses mengubah) dan **pengesahan**.',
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
