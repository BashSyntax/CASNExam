<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SkdPaket5TwkSeeder extends Seeder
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

        // 30 Original HOTS TWK Paket 5 Questions (6 per sub-topic)
        $items = [
            // === NASIONALISME (6 soal) — Fokus Maritim & Deklarasi Djuanda ===
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-001', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Nasionalisme Maritim',
                'q'     => 'Makna historis dan geopolitik **Deklarasi Djuanda 13 Desember 1957** bagi kedaulatan Negara Kesatuan Republik Indonesia adalah...',
                'a'     => 'Mempersempit batas laut teritorial menjadi 3 mil laut mengikuti *Territoriale Zee en Maritieme Kringen Ordonantie* 1939',
                'b'     => 'Menutup seluruh selat strategis Nusantara dari jalur pelayaran niaga internasional',
                'c'     => 'Menegaskan bahwa laut di antara pulau-pulau bukan pemisah, melainkan penghubung yang menyatukan wilayah darat dan perairan dalam satu kesatuan negara kepulauan',
                'd'     => 'Menyerahkan pengelolaan zona ekonomi eksklusif kepada negara tetangga di kawasan ASEAN',
                'e'     => 'Menghapus kewenangan pemerintah daerah dalam membina nelayan tradisional di pesisir',
                'exp'   => '**Deklarasi Djuanda** melahirkan konsepsi Negara Kepulauan (*archipelagic state*) yang mengubah paradigma laut dari pemisah menjadi **pemersatu wilayah NKRI**, lalu diakui dunia melalui UNCLOS 1982.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-002', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Nasionalisme — UNCLOS 1982 & Kedaulatan Laut',
                'q'     => 'Diakomodasinya asas **Negara Kepulauan** dalam Konvensi Hukum Laut PBB (**UNCLOS 1982**) menjadi bukti keberhasilan diplomasi nasionalisme Indonesia karena...',
                'a'     => 'Memperluas wilayah yurisdiksi perairan nasional secara sah menurut hukum internasional sekaligus menjamin hak lintas damai yang teratur',
                'b'     => 'Membebaskan kapal penangkap ikan asing mengambil sumber daya perikanan di perairan pedalaman Indonesia',
                'c'     => 'Mengubah bentuk negara kesatuan menjadi negara serikat berbasis kepulauan',
                'd'     => 'Menghapus batas landas kontinen dan Zona Ekonomi Eksklusif (ZEE) Indonesia',
                'e'     => 'Menetapkan seluruh Samudra Hindia dan Pasifik sebagai laut teritorial Indonesia',
                'exp'   => 'Pengakuan **UNCLOS 1982** mengukuhkan kedaulatan Indonesia atas perairan kepulauan dan yurisdiksi ZEE 200 mil laut secara sah di mata internasional sambil tetap menghormati hak lintas damai dan ALKI.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-003', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Nasionalisme — Konektivitas Maritim',
                'q'     => 'Pengembangan program **Tol Laut** yang menghubungkan pelabuhan utama di kawasan barat dengan pulau-pulau terluar di kawasan timur Indonesia mencerminkan semangat nasionalisme karena bertujuan...',
                'a'     => 'Memusatkan seluruh aktivitas perdagangan ekspor hanya di Pulau Jawa',
                'b'     => 'Menggantikan seluruh transportasi darat di pulau besar dengan kapal penumpang',
                'c'     => 'Membatasi mobilitas barang antarpulau demi melindungi pasar lokal tertentu',
                'd'     => 'Memperkuat integrasi logistik nasional dan menekan disparitas harga kebutuhan pokok antarwilayah',
                'e'     => 'Menjadikan pelabuhan perintis sebagai kawasan eksklusif kapal pesiar mancanegara',
                'exp'   => 'Tol Laut memastikan konektivitas antarpulau berjalan terjadwal sehingga **disparitas harga** di wilayah timur dan 3T berkurang serta kesatuan ekonomi nasional semakin kokoh.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-004', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Nasionalisme — Perlindungan Sumber Daya Kelautan',
                'q'     => 'Ketika terjadi praktik penangkapan ikan secara ilegal (*illegal fishing*) oleh kapal berbendera asing di perairan Natuna Utara, sikap yang paling mencerminkan nasionalisme konstitusional adalah...',
                'a'     => 'Membiarkan pelanggaran tersebut agar hubungan dagang dengan negara asal kapal tetap lancar',
                'b'     => 'Menegakkan hukum laut secara tegas sesuai UNCLOS 1982 dan hukum nasional sambil memberdayakan nelayan Indonesia di wilayah perbatasan',
                'c'     => 'Mengajak masyarakat melakukan tindakan main hakim sendiri terhadap warga negara asing di darat',
                'd'     => 'Menutup seluruh kerja sama riset kelautan dengan lembaga internasional',
                'e'     => 'Mengalihkan wilayah tangkap nelayan Indonesia menjauh dari perairan perbatasan',
                'exp'   => 'Nasionalisme konstitusional menegakkan **kedaulatan maritim melalui instrumen hukum** yang sah dan bermartabat sekaligus memperkuat kehadiran ekonomi nelayan nasional di perairan terluar.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-005', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Nasionalisme — Identitas Budaya Bahari',
                'q'     => 'Pelestarian tradisi pembuatan **kapal Pinisi** yang telah diakui UNESCO serta pengajaran sejarah kejayaan maritim Nusantara kepada generasi muda berkontribusi pada penguatan nasionalisme karena...',
                'a'     => 'Mewajibkan seluruh siswa di Indonesia memilih profesi sebagai pelaut niaga',
                'b'     => 'Menunjukkan bahwa budaya daratan tidak lagi relevan bagi pembangunan bangsa',
                'c'     => 'Menutup peluang pemanfaatan teknologi perkapalan modern dari luar negeri',
                'd'     => 'Menjadikan salah satu suku bahari lebih unggul dibanding suku lainnya',
                'e'     => 'Menumbuhkan kebanggaan kolektif atas jati diri bangsa bahari yang tangguh, inklusif, dan berdaya saing global',
                'exp'   => 'Merawat warisan bahari seperti Pinisi membangun **kesadaran sejarah dan jati diri maritim** sebagai milik bersama seluruh bangsa Indonesia tanpa merendahkan budaya lain.',
            ],
            [
                'topic' => 'twk-nasionalisme', 'code' => 'TWK5-006', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Nasionalisme — Semangat Persatuan Lintas Pulau',
                'q'     => 'Sebuah proyek pembangunan infrastruktur pelabuhan perikanan sempat memicu sentimen kedaerahan karena pekerja teknis berasal dari beberapa provinsi berbeda. Tindakan ASN setempat untuk merawat nasionalisme adalah...',
                'a'     => 'Meminta kontraktor memulangkan seluruh tenaga teknis dari luar provinsi',
                'b'     => 'Membiarkan ketegangan mereda dengan sendirinya tanpa komunikasi publik',
                'c'     => 'Memfasilitasi dialog terbuka, mendorong transfer keahlian kepada tenaga kerja lokal, dan menegaskan bahwa proyek tersebut memberi manfaat bersama bagi kemajuan daerah dan bangsa',
                'd'     => 'Memindahkan lokasi proyek ke wilayah lain yang tidak memiliki aspirasi masyarakat',
                'e'     => 'Melarang pekerja luar daerah berinteraksi dengan masyarakat sekitar pelabuhan',
                'exp'   => 'Nasionalisme inklusif menolak primordialisme sempit dengan menghadirkan **kolaborasi, keadilan kesempatan/transfer keahlian bagi warga lokal**, dan dialog yang menyatukan.',
            ],

            // === INTEGRITAS (6 soal) — Fokus Pengadaan Barang/Jasa & LHKPN ===
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-007', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Integritas Pengadaan',
                'q'     => 'Sebagai Pejabat Pembuat Komitmen (PPK), Anda mengetahui bahwa salah satu perusahaan peserta tender pengadaan alat kesehatan dimiliki oleh adik kandung Anda. Tindakan berintegritas yang paling tepat adalah...',
                'a'     => 'Tetap memproses tender seperti biasa selama perusahaan adik Anda memberi harga terendah',
                'b'     => 'Mendeklarasikan adanya benturan kepentingan (*conflict of interest*) secara tertulis kepada atasan dan mengundurkan diri dari proses penilaian pengadaan tersebut',
                'c'     => 'Meminta adik Anda mengganti nama direktur perusahaan agar tidak terdeteksi panitia',
                'd'     => 'Menggugurkan perusahaan adik Anda secara diam-diam tanpa dasar evaluasi objektif',
                'e'     => 'Membiarkan panitia lain memutuskan sambil tetap memberi informasi internal tentang Harga Perkiraan Sendiri (HPS)',
                'exp'   => 'Penanganan **benturan kepentingan** dalam pengadaan barang/jasa menuntut transparansi melalui deklarasi tertulis dan penarikan diri dari pengambilan keputusan agar proses tetap akuntabel.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-008', 'diff' => 'sedang', 'ans' => 'E',
                'ref'   => 'TWK Integritas — Kewajiban Pelaporan LHKPN',
                'q'     => 'Tujuan utama kewajiban penyampaian **Laporan Harta Kekayaan Penyelenggara Negara (LHKPN)** secara periodik kepada KPK adalah...',
                'a'     => 'Menentukan besaran tunjangan kinerja pegawai berdasarkan total aset pribadi',
                'b'     => 'Mempublikasikan seluruh data rekening bank pribadi pejabat agar dapat diakses bebas oleh publik',
                'c'     => 'Menggantikan kewajiban pelaporan Surat Pemberitahuan (SPT) Tahunan pajak penghasilan',
                'd'     => 'Membatasi penyelenggara negara agar tidak diperbolehkan memiliki usaha keluarga yang sah',
                'e'     => 'Mewujudkan transparansi dan akuntabilitas penyelenggara negara sebagai instrumen pencegahan korupsi serta deteksi dini kewajaran harta kekayaan',
                'exp'   => '**LHKPN** merupakan instrumen pencegahan korupsi untuk menguji kewajaran pertumbuhan harta penyelenggara negara dibandingkan dengan penghasilan resminya.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-009', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Pengendalian Gratifikasi',
                'q'     => 'Setelah serah terima pekerjaan pengadaan perangkat TI selesai, pihak penyedia mengirimkan bingkisan jam tangan mewah ke rumah Anda sebagai "ucapan terima kasih". Sesuai UU Pemberantasan Tipikor, batas waktu maksimal pelaporan penerimaan gratifikasi kepada KPK agar terbebas dari ancaman pidana suap adalah...',
                'a'     => '30 hari kerja sejak tanggal gratifikasi diterima',
                'b'     => '90 hari kalender sejak tahun anggaran berakhir',
                'c'     => '60 hari kerja setelah proyek diaudit inspektorat',
                'd'     => '7 hari kalender sejak surat peringatan diterima',
                'e'     => 'Tidak perlu dilaporkan apabila nilainya di bawah Rp10 juta',
                'exp'   => 'Berdasarkan **Pasal 12C UU No. 20 Tahun 2001**, penerima gratifikasi wajib melaporkan kepada KPK paling lambat **30 hari kerja** terhitung sejak tanggal gratifikasi diterima (lebih ideal lagi menolak sejak awal).',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-010', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Integritas — Penyusunan HPS & E-Katalog',
                'q'     => 'Dalam penyusunan Harga Perkiraan Sendiri (HPS) pengadaan barang, seorang rekan menyarankan menaikkan estimasi harga $25\%$ di atas harga pasar wajar agar "ada ruang sisa anggaran". Respons ASN berintegritas adalah...',
                'a'     => 'Menyetujui usulan tersebut selama sisa anggaran digunakan untuk kegiatan hiburan kantor',
                'b'     => 'Menaikkan estimasi sebesar $10\%$ saja agar terlihat tidak terlalu mencolok saat diaudit',
                'c'     => 'Menyerahkan penyusunan HPS kepada calon penyedia agar sesuai harga jual mereka',
                'd'     => 'Menolak penggelembungan harga dan menyusun HPS secara objektif berbasis survei harga pasar yang sah, data e-katalog, dan dokumen pertanggungjawaban yang dapat diaudit',
                'e'     => 'Mengikuti saran rekan karena pencairan anggaran akan lebih cepat terealisasi',
                'exp'   => 'Penggelembungan (*mark-up*) HPS merupakan cikal bakal kerugian keuangan negara. Integritas menuntut penyusunan HPS secara **wajar, berbasis bukti survei objektif, dan akuntabel**.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-011', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Integritas — Whistleblowing System (WBS)',
                'q'     => 'Anda menemukan bukti kuat adanya pemecahan paket pengadaan secara sengaja di unit kerja agar menghindari proses tender terbuka. Jalur penanganan yang paling tepat dan bertanggung jawab adalah...',
                'a'     => 'Menyebarkan dokumen internal yang belum terverifikasi ke media sosial anonim',
                'b'     => 'Mendiamkan temuan tersebut karena bukan merupakan tanggung jawab langsung Anda',
                'c'     => 'Melaporkan dugaan penyimpangan disertai bukti awal yang sah melalui kanal *Whistleblowing System* (WBS) resmi instansi atau APIP/Inspektorat',
                'd'     => 'Mengancam pelaku secara pribadi agar Anda diberi bagian dari proyek tersebut',
                'e'     => 'Menunggu hingga pergantian pimpinan tahun depan baru menyampaikan informasi',
                'exp'   => 'Kanal **WBS / Inspektorat (APIP)** menjamin penanganan laporan secara objektif, melindungi kerahasiaan pelapor, serta menjaga integritas sistem pengadaan.',
            ],
            [
                'topic' => 'twk-integritas', 'code' => 'TWK5-012', 'diff' => 'sulit', 'ans' => 'A',
                'ref'   => 'TWK Integritas — Kepatuhan & Kejujuran LHKPN',
                'q'     => 'Seorang pejabat wajib lapor LHKPN sengaja tidak mencantumkan aset tanah yang dibeli atas nama pasangannya karena beranggapan harta atas nama pasangan tidak perlu dilaporkan. Kekeliruan prinsip integritas dalam tindakan tersebut adalah...',
                'a'     => 'Melanggar asas keterbukaan dan kejujuran karena LHKPN wajib memuat seluruh harta penyelenggara negara beserta pasangan dan anak yang masih menjadi tanggungan',
                'b'     => 'Sudah tepat secara hukum karena hanya aset atas nama pribadi pejabat yang wajib dilaporkan',
                'c'     => 'Hanya melanggar etika ringan yang tidak berkaitan dengan akuntabilitas harta',
                'd'     => 'Diperbolehkan selama pajak bumi dan bangunan atas tanah tersebut dibayar rutin',
                'e'     => 'Dapat dibenarkan apabila nilai tanah tersebut lebih kecil dari saldo tabungan',
                'exp'   => 'Sesuai ketentuan pelaporan **LHKPN**, harta kekayaan yang wajib dilaporkan mencakup harta atas nama penyelenggara negara, **pasangan (suami/istri), serta anak yang masih menjadi tanggungan** secara jujur dan lengkap.',
            ],

            // === BELA NEGARA (6 soal) — Fokus Ekonomi Kreatif & Ketahanan Pangan ===
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-013', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Bela Negara Nonfisik',
                'q'     => 'Mengapa penguatan **diversifikasi pangan lokal** (seperti sagu, sorgum, ubi kayu, dan jagung) dinilai sebagai wujud strategis **bela negara nonfisik** di tengah ketidakpastian geopolitik global?',
                'a'     => 'Karena mewajibkan masyarakat berhenti mengonsumsi beras secara serentak di seluruh Indonesia',
                'b'     => 'Karena seluruh komoditas pangan lokal hanya ditujukan untuk pasar ekspor barang mewah',
                'c'     => 'Karena menggantikan sepenuhnya peran pertahanan militer dalam menjaga perbatasan negara',
                'd'     => 'Karena mengurangi ketergantungan impor pangan dan menjaga kemandirian serta ketahanan hidup bangsa saat terjadi krisis pasokan global',
                'e'     => 'Karena menghapus peran petani kecil dalam sistem distribusi pangan nasional',
                'exp'   => 'Ketahanan pangan adalah pilar keamanan nasional. **Diversifikasi pangan lokal** membangun kemandirian bangsa dan meminimalkan kerentanan terhadap embargo atau gangguan rantai pasok global.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-014', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bela Negara — Ekonomi Kreatif & Pelindungan HKI',
                'q'     => 'Para pelaku ekonomi kreatif di daerah berhasil merancang motif kriya dan aplikasi edukasi berbasis budaya Nusantara, lalu mendaftarkannya melalui **Hak Kekayaan Intelektual (HKI)**. Langkah tersebut mencerminkan nilai dasar bela negara terutama...',
                'a'     => 'Kemampuan awal bela negara dalam bentuk latihan fisik kemiliteran',
                'b'     => 'Cinta tanah air dan kesadaran berbangsa melalui pelindungan karya anak bangsa agar memberi nilai tambah ekonomi serta tidak diklaim pihak lain',
                'c'     => 'Sikap eksklusif yang menolak seluruh produk kreatif dari luar negeri',
                'd'     => 'Kewajiban wajib militer bagi seluruh pengusaha ekonomi kreatif',
                'e'     => 'Upaya memonopoli kebudayaan daerah untuk kepentingan individu semata',
                'exp'   => 'Mendaftarkan **HKI** dan mengembangkan ekonomi kreatif berbasis kearifan lokal melindungi kedaulatan budaya sekaligus memperkuat daya saing ekonomi nasional sebagai wujud **cinta tanah air**.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-015', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bela Negara — Nilai Dasar Bela Negara (UU 23/2019)',
                'q'     => 'Seorang penyuluh pertanian ASN secara sukarela menginisiasi kelas literasi digital dan pemanfaatan sensor kelembapan tanah sederhana bagi kelompok tani muda di desa binaannya agar produktivitas panen meningkat. Tindakan tersebut paling tepat merepresentasikan nilai bela negara berupa...',
                'a'     => 'Menuntut imbalan tambahan di luar ketentuan anggaran negara',
                'b'     => 'Mengutamakan pencitraan instansi dibandingkan hasil panen petani',
                'c'     => 'Menunggu instruksi tertulis pemerintah pusat sebelum membantu petani',
                'd'     => 'Memindahkan seluruh lahan pertanian menjadi kawasan industri manufaktur',
                'e'     => 'Rela berkorban dan kemampuan awal bela negara melalui pengabdian sesuai profesi untuk memperkuat ketahanan pangan nasional',
                'exp'   => 'Sesuai **UU No. 23 Tahun 2019 (PSDN)**, bela negara dapat diwujudkan melalui **pengabdian sesuai profesi** dengan semangat rela berkorban dan inovasi demi kemandirian bangsa.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-016', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Bela Negara — Menghargai Karya & Antikonten Bajakan',
                'q'     => 'Dalam mendukung ekosistem **ekonomi kreatif nasional** sebagai bagian dari bela negara, sikap nyata yang dapat dilakukan warga negara dan ASN sehari-hari adalah...',
                'a'     => 'Menggunakan perangkat lunak berlisensi resmi, menonton film/musik melalui platform legal, serta mempromosikan karya kreatif lokal',
                'b'     => 'Mengunduh aplikasi dan buku elektronik bajakan demi menghemat pengeluaran rutin',
                'c'     => 'Membeli produk tiruan merek kreatif lokal karena harganya jauh lebih murah',
                'd'     => 'Hanya mengonsumsi produk hiburan asing karena dianggap selalu lebih modern',
                'e'     => 'Menyebarluaskan karya desainer lokal tanpa mencantumkan kredit maupun izin',
                'exp'   => 'Menghargai hak cipta dan menolak pembajakan adalah dukungan konkret agar industri **ekonomi kreatif Indonesia** tumbuh sehat dan berdaya saing.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-017', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Bela Negara — Alih Fungsi Lahan & Lumbung Pangan',
                'q'     => 'Maraknya alih fungsi lahan sawah produktif menjadi kawasan komersial tanpa kendali tata ruang dapat mengancam ketahanan nasional. Sikap pemangku kebijakan yang selaras dengan semangat bela negara adalah...',
                'a'     => 'Melepaskan seluruh lahan pertanian subur kepada pengembang demi kenaikan pajak jangka pendek',
                'b'     => 'Mengimpor seluruh kebutuhan pangan pokok tanpa memperbaiki produktivitas pertanian dalam negeri',
                'c'     => 'Menegakkan perlindungan Lahan Pertanian Pangan Berkelanjutan (LP2B) dalam tata ruang sekaligus meningkatkan kesejahteraan dan insentif bagi petani',
                'd'     => 'Melarang seluruh pembangunan infrastruktur publik meskipun di lahan nonproduktif',
                'e'     => 'Membiarkan mekanisme pasar bebas menentukan peruntukan seluruh sawah beririgasi teknis',
                'exp'   => 'Menjaga **LP2B** sembari menyejahterakan petani merupakan bentuk keberpihakan konstitusional demi menjamin kedaulatan pangan jangka panjang.',
            ],
            [
                'topic' => 'twk-bela-negara', 'code' => 'TWK5-018', 'diff' => 'sedang', 'ans' => 'D',
                'ref'   => 'TWK Bela Negara — Ketahanan Ekonomi & Konsumsi Bijak',
                'q'     => 'Gerakan mengurangi pemborosan makanan (*food waste*) dan mengolah hasil panen berlebih menjadi produk UMKM bernilai jual tinggi termasuk bagian dari bela negara karena...',
                'a'     => 'Menghapus kebutuhan distribusi pangan antarprovinsi',
                'b'     => 'Mewajibkan setiap rumah tangga menanam seluruh bahan makanannya sendiri',
                'c'     => 'Mengurangi peran industri pangan berskala besar secara drastis',
                'd'     => 'Menjaga efisiensi sumber daya pangan nasional, menekan kerugian ekonomi, dan mendukung keberlanjutan lingkungan',
                'e'     => 'Membatasi hak masyarakat dalam memilih menu makanan sehari-hari',
                'exp'   => 'Mengurangi *food waste* dan mengolah surplus panen memperkuat **ketahanan pangan, nilai tambah ekonomi rakyat, serta kelestarian sumber daya alam**.',
            ],

            // === PILAR NEGARA (6 soal) — Fokus Amendemen UUD 1945 (I–IV) & Lembaga Negara ===
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-019', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Pilar Negara (Amendemen UUD 1945)',
                'q'     => 'Salah satu perubahan fundamental pada **Amendemen Pertama UUD 1945 (tahun 1999)** yang memperkuat sistem *checks and balances* dalam ketatanegaraan Indonesia adalah...',
                'a'     => 'Pembentukan Mahkamah Konstitusi dan Komisi Yudisial sebagai pelaku kekuasaan kehakiman',
                'b'     => 'Penetapan pemilihan Presiden dan Wakil Presiden secara langsung oleh rakyat',
                'c'     => 'Penghapusan Dewan Pertimbangan Agung (DPA) dari struktur lembaga negara',
                'd'     => 'Pembentukan Dewan Perwakilan Daerah (DPD) sebagai unsur keanggotaan MPR',
                'e'     => 'Pergeseran kekuasaan membentuk undang-undang dari tangan Presiden kepada Dewan Perwakilan Rakyat (Pasal 20 ayat 1) serta pembatasan masa jabatan Presiden maksimal dua periode',
                'exp'   => '**Amendemen I (1999)** menggeser dominasi eksekutif (*executive heavy*) dengan menegaskan **DPR memegang kekuasaan membentuk UU (Pasal 20 ayat 1)** dan membatasi masa jabatan Presiden maksimal dua kali masa jabatan (Pasal 7). Adapun MK/KY/DPD/Pilpres langsung lahir pada Amendemen III (2001), dan penghapusan DPA pada Amendemen IV (2002).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-020', 'diff' => 'sulit', 'ans' => 'C',
                'ref'   => 'TWK Pilar Negara — Mekanisme Pemakzulan (Pasal 7B UUD 1945)',
                'q'     => 'Berdasarkan **Pasal 7B UUD 1945 hasil Amendemen III**, alur konstitusional pemberhentian Presiden dan/atau Wakil Presiden dalam masa jabatannya yang benar adalah...',
                'a'     => 'MPR langsung memberhentikan Presiden atas usul masyarakat tanpa melalui proses peradilan',
                'b'     => 'Mahkamah Agung memeriksa Presiden lalu menyerahkan putusan kepada DPR untuk diberhentikan',
                'c'     => 'DPR mengajukan usul pemberhentian kepada MPR hanya dengan terlebih dahulu mengajukan permintaan kepada Mahkamah Konstitusi untuk memeriksa, mengadili, dan memutus pendapat DPR, lalu MPR memutus dalam sidang paripurna',
                'd'     => 'DPD mengusulkan pemberhentian kepada Komisi Yudisial lalu disahkan oleh BPK',
                'e'     => 'Mahkamah Konstitusi langsung memberhentikan Presiden tanpa memerlukan sidang paripurna MPR',
                'exp'   => 'Sesuai **Pasal 7B UUD 1945**, mekanisme *impeachment* melibatkan tiga lembaga secara berjenjang: **DPR** (mengajukan pendapat pelanggaran hukum/tidak memenuhi syarat) → **MK** (memeriksa, mengadili, dan memutus secara hukum dalam 90 hari) → **MPR** (mengambil keputusan politik pemberhentian dengan kuorum minimal 3/4 dan persetujuan minimal 2/3 yang hadir).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-021', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'TWK Pilar Negara — Kewenangan BPK (Pasal 23E UUD 1945)',
                'q'     => 'Sesuai **Pasal 23E UUD 1945**, kedudukan **Badan Pemeriksa Keuangan (BPK)** bersifat bebas dan mandiri. Kepada lembaga manakah hasil pemeriksaan pengelolaan dan tanggung jawab keuangan negara oleh BPK diserahkan?',
                'a'     => 'DPR, DPD, dan DPRD sesuai dengan kewenangannya',
                'b'     => 'Hanya kepada Presiden sebagai kepala pemerintahan',
                'c'     => 'Mahkamah Agung dan Komisi Yudisial secara eksklusif',
                'd'     => 'Kementerian Keuangan untuk disunting sebelum diumumkan',
                'e'     => 'Dewan Pertimbangan Presiden sebagai bahan rekomendasi',
                'exp'   => '**Pasal 23E ayat (2) UUD 1945** menyatakan secara tegas bahwa hasil pemeriksaan keuangan negara oleh BPK diserahkan kepada **DPR, DPD, dan DPRD** sesuai kewenangannya untuk ditindaklanjuti.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-022', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Pilar Negara — Kewenangan Komisi Yudisial (Pasal 24B UUD 1945)',
                'q'     => 'Menurut **Pasal 24B ayat (1) UUD 1945**, wewenang konstitusional **Komisi Yudisial (KY)** adalah...',
                'a'     => 'Memutus sengketa hasil pemilihan umum dan pembubaran partai politik',
                'b'     => 'Mengusulkan pengangkatan hakim agung serta menjaga dan menegakkan kehormatan, keluhuran martabat, serta perilaku hakim',
                'c'     => 'Mengadili perkara kasasi dan menguji peraturan perundang-undangan di bawah undang-undang',
                'd'     => 'Menetapkan APBN bersama Presiden setelah mendapat pertimbangan DPD',
                'e'     => 'Melantik Presiden dan Wakil Presiden hasil pemilihan umum',
                'exp'   => '**Komisi Yudisial** bersifat mandiri dan berwenang mengusulkan pengangkatan hakim agung serta menjaga kehormatan, keluhuran martabat, dan perilaku hakim (Pasal 24B ayat 1).',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-023', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Pilar Negara — Kewenangan DPD (Pasal 22D UUD 1945)',
                'q'     => 'Manakah pernyataan yang **tepat** mengenai kewenangan konstitusional **Dewan Perwakilan Daerah (DPD)** berdasarkan Pasal 22D UUD 1945?',
                'a'     => 'DPD berwenang mengesahkan seluruh rancangan undang-undang menjadi undang-undang tanpa persetujuan DPR',
                'b'     => 'DPD memegang hak interpelasi dan hak angket terhadap kebijakan luar negeri Presiden',
                'c'     => 'DPD berwenang menetapkan besarnya anggaran pertahanan negara secara sepihak',
                'd'     => 'DPD dapat mengajukan kepada DPR dan ikut membahas RUU yang berkaitan dengan otonomi daerah, hubungan pusat dan daerah, perimbangan keuangan pusat-daerah, serta memberi pertimbangan atas RUU APBN, pajak, pendidikan, dan agama',
                'e'     => 'DPD berwenang memilih anggota Mahkamah Konstitusi secara mandiri',
                'exp'   => 'Berdasarkan **Pasal 22D UUD 1945**, DPD memiliki kewenangan legislasi terbatas pada bidang **kedaerahan/otonomi daerah**, serta memberikan pertimbangan atas RUU APBN, pajak, pendidikan, dan agama.',
            ],
            [
                'topic' => 'twk-pilar-negara', 'code' => 'TWK5-024', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Pilar Negara — Batasan Perubahan UUD (Pasal 37 ayat 5)',
                'q'     => 'Salah satu kesepakatan dasar dalam **Amendemen IV UUD 1945 (Pasal 37 ayat 5)** yang menjadi benteng persatuan nasional adalah ketentuan bahwa...',
                'a'     => 'Masa jabatan anggota DPR tidak dapat dibatasi oleh undang-undang',
                'b'     => 'Sistem pemerintahan presidensial dapat diubah melalui peraturan pemerintah',
                'c'     => 'MPR tetap berkedudukan sebagai lembaga tertinggi negara di atas seluruh lembaga lain',
                'd'     => 'Perubahan pasal UUD 1945 dapat diusulkan oleh Presiden tanpa sidang MPR',
                'e'     => 'Khusus mengenai bentuk Negara Kesatuan Republik Indonesia (NKRI) tidak dapat dilakukan perubahan',
                'exp'   => '**Pasal 37 ayat (5) UUD 1945** menetapkan klausul kekal (*eternity clause*): *"Khusus mengenai bentuk Negara Kesatuan Republik Indonesia tidak dapat dilakukan perubahan."*',
            ],

            // === BAHASA NEGARA (6 soal) — Fokus Kalimat Efektif, Konjungsi, Tanda Baca EYD V ===
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-025', 'diff' => 'sedang', 'ans' => 'A',
                'ref'   => 'KepmenPANRB 321/2024 — TWK Bahasa Negara (Kalimat Efektif)',
                'q'     => 'Manakah di antara kalimat berikut yang merupakan **kalimat efektif** (bebas pleonasme dan memiliki struktur subjek-predikat jelas)?',
                'a'     => 'Pemerintah daerah membangun tiga puskesmas baru untuk memperluas akses layanan kesehatan masyarakat pesisir.',
                'b'     => 'Bagi seluruh peserta rapat harap segera memasuki ruang aula utama sekarang juga.',
                'c'     => 'Para hadirin sekalian dimohon berdiri sejenak untuk menyanyikan lagu kebangsaan.',
                'd'     => 'Demi untuk mempercepat proses verifikasi, maka berkas harus segera diajukan ke loket.',
                'e'     => 'Dalam laporan tahunan tersebut menjelaskan peningkatan mutu pelayanan publik secara drastis.',
                'exp'   => 'Opsi **A** berstruktur S–P–O–K jelas dan hemat kata. Opsi B & E kehilangan subjek karena diawali preposisi (*Bagi*, *Dalam*), opsi C pleonastis (*para hadirin sekalian*), dan opsi D boros konjungsi (*demi untuk*, *maka*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-026', 'diff' => 'sulit', 'ans' => 'D',
                'ref'   => 'TWK Bahasa Negara — Penggunaan Konjungsi & Tanda Koma (EYD V)',
                'q'     => 'Penggunaan **konjungsi dan tanda koma** yang paling tepat sesuai kaidah **EYD V** terdapat pada kalimat...',
                'a'     => 'Anggaran operasional tahun ini meningkat, akan tetapi kualitas layanan belum optimal.',
                'b'     => 'Cuaca di perairan sangat buruk oleh karena itu pelayaran kapal perintis ditunda sementara.',
                'c'     => 'Tim audit tidak hanya memeriksa laporan keuangan melainkan mewawancarai penerima manfaat.',
                'd'     => 'Realisasi belanja modal belum mencapai target; oleh karena itu, setiap unit kerja wajib menyusun langkah percepatan.',
                'e'     => 'Ia bukan berasal dari bagian perencanaan, melainkan, dari bagian kepegawaian.',
                'exp'   => 'Sesuai **EYD V**, konjungsi antarkalimat (*oleh karena itu*) didahului titik atau titik koma dan diikuti tanda koma (**opsi D benar**). Opsi A keliru memakai *akan tetapi* sebagai konjungsi intrakalimat; B tanpa tanda baca; C salah memasangkan *tidak hanya* dengan *melainkan* (seharusnya *tidak hanya ..., tetapi juga ...*); dan E salah meletakkan koma setelah *melainkan*.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-027', 'diff' => 'sedang', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Penulisan Tanda Baca & Gelar (EYD V)',
                'q'     => 'Penulisan nama beserta **gelar akademik** dan tanda baca yang tepat sesuai kaidah **EYD V** adalah...',
                'a'     => 'Dr. Ir. Ratna Kumala M.Si.',
                'b'     => 'Prof. Dr. Hendra Wijaya, S.H., M.H.',
                'c'     => 'Siti Rahmawati S.E., M.M.',
                'd'     => 'drg, Agus Santoso, M.Kes',
                'e'     => 'Prof. Dr. Budi Santoso, S.Kom, M.T.',
                'exp'   => 'Sesuai **EYD V**, singkatan gelar di depan nama diakhiri titik tanpa koma sebelum nama (`Prof. Dr.`), sedangkan antara nama dan gelar di belakangnya dipisahkan tanda **koma**, dan setiap gelar diakhiri titik serta dipisahkan koma (`Hendra Wijaya, S.H., M.H.`).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-028', 'diff' => 'sulit', 'ans' => 'E',
                'ref'   => 'TWK Bahasa Negara — Keparalelan dalam Kalimat Efektif',
                'q'     => 'Kalimat berikut yang memenuhi syarat **keparalelan (kesejajaran bentuk kata)** secara tepat adalah...',
                'a'     => 'Tahapan pengadaan meliputi perencanaan kebutuhan, menyusun HPS, dan pemilihan penyedia.',
                'b'     => 'Tugas utama petugas loket adalah menyambut warga, memverifikasi berkas, dan penerbitan resi.',
                'c'     => 'Program ketahanan pangan berfokus pada peningkatan produksi, mengolah hasil panen, dan distribusi lokal.',
                'd'     => 'Evaluasi dilakukan dengan cara mencatat keluhan, pengukuran waktu tunggu, dan memperbaiki alur layanan.',
                'e'     => 'Pembaruan sistem layanan publik mencakup penyederhanaan prosedur, percepatan waktu verifikasi, dan peningkatan transparansi informasi.',
                'exp'   => 'Opsi **E** sejajar menggunakan nomina berimbuhan *pe-an* secara konsisten (**penyederhanaan**, **percepatan**, **peningkatan**). Opsi A–D mencampur bentuk verba *me-* dan nomina *pe-an*.',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-029', 'diff' => 'sedang', 'ans' => 'C',
                'ref'   => 'TWK Bahasa Negara — Penulisan Kata Baku (KBBI & EYD V)',
                'q'     => 'Kelompok kata yang seluruhnya ditulis secara **baku** sesuai KBBI dan EYD V adalah...',
                'a'     => 'analisa, apotek, izin, hakikat',
                'b'     => 'analisis, apotik, ijin, hakekat',
                'c'     => 'analisis, apotek, izin, hakikat',
                'd'     => 'analisis, apotek, ijin, hakikat',
                'e'     => 'analisa, apotik, izin, hakekat',
                'exp'   => 'Bentuk baku dalam KBBI adalah **analisis** (bukan *analisa*), **apotek** (bukan *apotik*), **izin** (bukan *ijin*), dan **hakikat** (bukan *hakekat*).',
            ],
            [
                'topic' => 'twk-bahasa-negara', 'code' => 'TWK5-030', 'diff' => 'sulit', 'ans' => 'B',
                'ref'   => 'TWK Bahasa Negara — Kepaduan Paragraf (Kalimat Sumbang)',
                'q'     => "Bacalah paragraf berikut dengan saksama:\n*(1) Penerapan tanda tangan elektronik tersertifikasi di lingkungan pemerintah daerah mempercepat pengesahan dokumen dinas secara signifikan. (2) Pejabat berwenang dapat memverifikasi dan menandatangani surat resmi kapan saja tanpa terhambat jarak geografis. (3) Selain itu, kode respons cepat pada dokumen memudahkan masyarakat memeriksa keaslian surat secara langsung. (4) Gedung arsip lama di sebelah timur kantor kecamatan rencananya akan dicat ulang bulan depan. (5) Dengan demikian, efisiensi birokrasi dan keamanan dokumen publik dapat tercapai secara bersamaan.*\n\nKalimat yang **tidak padu (sumbang)** dalam paragraf tersebut adalah kalimat nomor...",
                'a'     => '(2)',
                'b'     => '(4)',
                'c'     => '(1)',
                'd'     => '(3)',
                'e'     => '(5)',
                'exp'   => 'Gagasan utama paragraf membahas manfaat **tanda tangan elektronik tersertifikasi** bagi kecepatan dan keamanan pengesahan dokumen. Kalimat **(4)** membahas pengecatan ulang gedung arsip lama sehingga menyimpang dari kesatuan topik paragraf.',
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
