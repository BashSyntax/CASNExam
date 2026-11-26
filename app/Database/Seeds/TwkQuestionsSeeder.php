<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TwkQuestionsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $catId = (int) $this->db->table('categories')->where('code', 'TWK')->get()->getRow('id');

        $topicMap = [];
        foreach ($this->db->table('topics')->where('category_id', $catId)->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        $items = [
            // === NASIONALISME (4 soal) ===
            [
                'topic'       => 'twk-nasionalisme',
                'code'        => 'TWK-001',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - Kisi-kisi TWK Nasionalisme',
                'question'    => 'Ketika negara mengalami dinamika sosial akibat perbedaan suku, agama, dan ras yang kerap memicu gesekan di media sosial, prinsip nasionalisme yang paling tepat diterapkan untuk memperkuat rekonsiliasi nasional adalah...',
                'options'     => [
                    'A' => 'Menyeragamkan seluruh adat istiadat daerah agar melebur menjadi satu kebudayaan tunggal',
                    'B' => 'Memperkuat identitas nasional melalui narasi kebangsaan yang inklusif dan menghargai keragaman',
                    'C' => 'Membatasi ruang gerak kelompok minoritas demi menjaga stabilitas keamanan nasional',
                    'D' => 'Menyerahkan seluruh penyelesaian konflik kepada hukum adat masing-masing tanpa peran negara',
                    'E' => 'Mengadopsi budaya asing yang dianggap lebih netral untuk menggantikan identitas lokal',
                ],
                'correct'     => 'B',
                'explanation' => 'Nasionalisme Indonesia berlandaskan Bhinneka Tunggal Ika yang bersifat inklusif—merangkul seluruh elemen bangsa tanpa menghapus identitas kultural daerah. Penyeragaman paksa maupun diskriminasi justru bertentangan dengan nilai persatuan.',
            ],
            [
                'topic'       => 'twk-nasionalisme',
                'code'        => 'TWK-002',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal HOTS SKD CPNS - Nasionalisme',
                'question'    => 'Arus globalisasi digital membuat generasi muda lebih mengenal budaya populer luar negeri dibandingkan kekayaan budaya Nusantara. Sebagai seorang ASN yang memiliki jiwa nasionalisme adaptif, sikap yang paling tepat adalah...',
                'options'     => [
                    'A' => 'Menolak seluruh akses budaya dan teknologi asing demi menjaga kemurnian budaya lokal',
                    'B' => 'Menyaring pengaruh budaya asing yang masuk serta aktif mempromosikan budaya lokal melalui platform digital',
                    'C' => 'Mengikuti seluruh tren global tanpa seleksi agar tidak dianggap tertinggal zaman',
                    'D' => 'Bersikap acuh tak acuh karena selera budaya merupakan hak pribadi setiap warga',
                    'E' => 'Mengganti kurikulum seni daerah dengan budaya populer internasional agar lebih diminati',
                ],
                'correct'     => 'B',
                'explanation' => 'Nasionalisme di era globalisasi bukanlah sikap anti-asing (chauvinisme/xenofobia), melainkan kemampuan menyaring nilai positif dari luar sekaligus bangga melestarikan dan mempromosikan budaya nasional secara kreatif.',
            ],
            [
                'topic'       => 'twk-nasionalisme',
                'code'        => 'TWK-003',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'Sejarah Pergerakan Nasional - Sumpah Pemuda 1928',
                'question'    => 'Peristiwa Sumpah Pemuda pada 28 Oktober 1928 menjadi tonggak penting bangkitnya nasionalisme Indonesia modern karena berhasil mengubah sifat perjuangan bangsa dari...',
                'options'     => [
                    'A' => 'Perjuangan diplomasi menjadi perjuangan bersenjata penuh di seluruh Nusantara',
                    'B' => 'Perjuangan yang bersifat kedaerahan dan terpisah-pisah menjadi perjuangan persatuan nasional',
                    'C' => 'Perjuangan ekonomi kerakyatan menjadi perjuangan politik parlementer',
                    'D' => 'Perjuangan golongan tua menjadi dominasi penuh organisasi militer pemuda',
                    'E' => 'Perjuangan non-kooperatif menjadi kerja sama administratif dengan pemerintah kolonial',
                ],
                'correct'     => 'B',
                'explanation' => 'Sebelum era pergerakan nasional dan Sumpah Pemuda 1928, perlawanan terhadap penjajah umumnya bersifat kedaerahan dan mudah dipecah belah (devide et impera). Sumpah Pemuda menyatukan tekad bertanah air satu, berbangsa satu, dan menjunjung bahasa persatuan Indonesia.',
            ],
            [
                'topic'       => 'twk-nasionalisme',
                'code'        => 'TWK-004',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'HOTS TWK CPNS - Nasionalisme vs Chauvinisme',
                'question'    => 'Sebuah organisasi masyarakat menyerukan boikot terhadap produk lokal milik warga keturunan tertentu sambil mengagungkan sukunya sendiri sebagai yang paling unggul di Indonesia. Sikap tersebut menyimpang dari nasionalisme Pancasila karena termasuk paham...',
                'options'     => [
                    'A' => 'Patriotisme konstitusional',
                    'B' => 'Pluralisme kultural',
                    'C' => 'Etnosentrisme dan primordialisme sempit',
                    'D' => 'Kosmpolitanisme terbuka',
                    'E' => 'Multikulturalisme inklusif',
                ],
                'correct'     => 'C',
                'explanation' => 'Menganggap suku sendiri paling unggul (etnosentrisme) dan memihak kelompok asal secara berlebihan hingga mendiskriminasi warga negara lain (primordialisme sempit) merupakan ancaman terhadap persatuan nasional.',
            ],

            // === INTEGRITAS (4 soal) ===
            [
                'topic'       => 'twk-integritas',
                'code'        => 'TWK-005',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KPK & Kisi-kisi TWK Integritas BKN',
                'question'    => 'Pak Andi adalah kepala seksi perizinan di sebuah dinas. Seorang pengusaha menawarkan sejumlah uang agar izin usahanya diterbitkan dalam sehari, padahal SOP normal membutuhkan lima hari kerja sesuai antrean. Sikap yang paling mencerminkan nilai integritas adalah...',
                'options'     => [
                    'A' => 'Menerima uang tersebut selama pengusaha berjanji merahasiakannya',
                    'B' => 'Menolak tegas tawaran suap, melaporkan percobaan gratifikasi/suap, dan memproses berkas sesuai SOP',
                    'C' => 'Menolak uangnya tetapi tetap mendahulukan antrean pengusaha tersebut atas dasar rasa iba',
                    'D' => 'Menyuruh staf memproses secara diam-diam agar namanya tidak tercatat dalam berkas',
                    'E' => 'Menerima uang tersebut lalu menyumbangkannya ke kas sosial kantor tanpa pencatatan resmi',
                ],
                'correct'     => 'B',
                'explanation' => 'Integritas berarti konsistensi antara ucapan, nilai moral, dan tindakan sesuai hukum/SOP. Menolak suap, melaporkan potensi gratifikasi, serta tetap adil menjalankan prosedur adalah standar mutlak ASN berintegritas.',
            ],
            [
                'topic'       => 'twk-integritas',
                'code'        => 'TWK-006',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => '9 Nilai Integritas KPK - Modul ACLC',
                'question'    => 'Komisi Pemberantasan Korupsi (KPK) merumuskan sembilan nilai antikorupsi (integritas) yang dikelompokkan dalam nilai inti, sikap, dan etos kerja. Tiga nilai yang termasuk dalam kelompok **nilai inti** integritas adalah...',
                'options'     => [
                    'A' => 'Adil, berani, dan peduli',
                    'B' => 'Kerja keras, mandiri, dan sederhana',
                    'C' => 'Jujur, disiplin, dan tanggung jawab',
                    'D' => 'Transparan, akuntabel, dan profesional',
                    'E' => 'Cepat, tepat, dan tanggap',
                ],
                'correct'     => 'C',
                'explanation' => 'Menurut KPK, 9 nilai integritas terbagi menjadi: (1) Nilai Inti: Jujur, Disiplin, Tanggung Jawab; (2) Nilai Sikap: Adil, Berani, Peduli; (3) Etos Kerja: Kerja Keras, Mandiri, Sederhana.',
            ],
            [
                'topic'       => 'twk-integritas',
                'code'        => 'TWK-007',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'UU No. 20 Tahun 2001 tentang Tipikor - Gratifikasi',
                'question'    => 'Setelah menyelesaikan proyek pengadaan barang pemerintah secara sah dan transparan, seorang panitia pengadaan menerima parsel mewah dari vendor pemenang tender di rumahnya. Berdasarkan ketentuan perundang-undangan tentang gratifikasi, tindakan paling tepat yang wajib dilakukan adalah...',
                'options'     => [
                    'A' => 'Menyimpan parsel tersebut karena proyek sudah selesai sehingga tidak memengaruhi keputusan tender',
                    'B' => 'Membagikan isi parsel kepada seluruh staf kantor agar tidak dinikmati sendiri',
                    'C' => 'Menolak atau melaporkan penerimaan gratifikasi tersebut kepada UPG instansi atau KPK paling lambat 30 hari kerja',
                    'D' => 'Mengembalikan separuh nilainya agar tetap menjaga hubungan baik dengan penyedia barang',
                    'E' => 'Menunggu apakah ada pemeriksaan inspektorat sebelum melaporkannya',
                ],
                'correct'     => 'C',
                'explanation' => 'Sesuai Pasal 12B dan 12C UU No. 20 Tahun 2001 (perubahan UU Tipikor), setiap gratifikasi yang berhubungan dengan jabatan wajib ditolak atau dilaporkan kepada KPK (atau melalui Unit Pengendalian Gratifikasi/UPG) paling lambat 30 hari kerja sejak diterima.',
            ],
            [
                'topic'       => 'twk-integritas',
                'code'        => 'TWK-008',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Kode Etik ASN - Integritas & Netralitas',
                'question'    => 'Menjelang pemilihan kepala daerah, seorang ASN diminta oleh kerabatnya yang menjadi calon kepala daerah untuk memposting dukungan kampanye di akun media sosial pribadinya. Sikap berintegritas yang harus ditunjukkan ASN tersebut adalah...',
                'options'     => [
                    'A' => 'Mengunggah dukungan di luar jam kerja karena akun tersebut milik pribadi',
                    'B' => 'Memberikan tombol suka (like) saja tanpa menulis komentar agar terlihat netral',
                    'C' => 'Menolak permintaan tersebut secara santun dengan menjelaskan kewajiban asas netralitas ASN',
                    'D' => 'Membuat akun anonim untuk membantu kampanye keluarga agar tidak terdeteksi Bawaslu',
                    'E' => 'Mengajukan cuti satu hari khusus untuk menghadiri deklarasi kampanye tersebut',
                ],
                'correct'     => 'C',
                'explanation' => 'Berdasarkan UU ASN dan SKB Netralitas ASN, pegawai ASN wajib bebas dari pengaruh dan intervensi semua golongan dan partai politik, termasuk dilarang memposting, membagikan, atau menyukai konten kampanye calon tertentu di media sosial.',
            ],

            // === BELA NEGARA (4 soal) ===
            [
                'topic'       => 'twk-bela-negara',
                'code'        => 'TWK-009',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'UU No. 3 Tahun 2002 tentang Pertahanan Negara',
                'question'    => 'Berdasarkan UU Nomor 3 Tahun 2002 tentang Pertahanan Negara, upaya bela negara tidak hanya dilakukan melalui militer, melainkan juga melalui pengabdian sesuai profesi. Bagi seorang tenaga kesehatan ASN yang bertugas di daerah terpencil, wujud nyata bela negara adalah...',
                'options'     => [
                    'A' => 'Mengajak warga desa berlatih mengangkat senjata di wilayah perbatasan',
                    'B' => 'Memberikan pelayanan kesehatan yang adil, tulus, dan profesional tanpa membedakan status sosial',
                    'C' => 'Menunda pelayanan pasien hingga tunjangan daerah terpencil dinaikkan pemerintah',
                    'D' => 'Meminta mutasi ke kota besar demi keselamatan dan kenyamanan pribadi',
                    'E' => 'Membuka layanan berbayar tinggi di luar fasilitas negara untuk keuntungan pribadi',
                ],
                'correct'     => 'B',
                'explanation' => 'Pasal 9 ayat (2) UU No. 3 Tahun 2002 menyebutkan empat wujud keikutsertaan bela negara, salah satunya pengabdian sesuai profesi. Melayani kesehatan masyarakat terpencil secara tulus dan profesional menjaga ketahanan sosial dan kesejahteraan rakyat.',
            ],
            [
                'topic'       => 'twk-bela-negara',
                'code'        => 'TWK-010',
                'difficulty'  => 'sedang',
                'year'        => '2024',
                'ref'         => 'UUD 1945 Pasal 27 ayat (3) & Pasal 30',
                'question'    => 'Sistem pertahanan dan keamanan negara Indonesia sebagaimana diamanatkan dalam Pasal 30 ayat (2) UUD 1945 dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta (Sishankamrata) dengan komposisi...',
                'options'     => [
                    'A' => 'TNI sebagai komponen cadangan dan rakyat sebagai kekuatan utama',
                    'B' => 'TNI dan Kepolisian Negara RI sebagai kekuatan utama, serta rakyat sebagai kekuatan pendukung',
                    'C' => 'Kepolisian sebagai kekuatan pertahanan eksternal dan TNI khusus keamanan dalam negeri',
                    'D' => 'ASN sebagai kekuatan utama pertahanan dan TNI sebagai komponen pendukung',
                    'E' => 'Seluruh warga negara wajib masuk dinas militer aktif sejak usia 18 tahun',
                ],
                'correct'     => 'B',
                'explanation' => 'Pasal 30 ayat (2) UUD 1945 menyatakan usaha pertahanan dan keamanan negara dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta oleh TNI dan Polri sebagai kekuatan utama, dan rakyat sebagai kekuatan pendukung.',
            ],
            [
                'topic'       => 'twk-bela-negara',
                'code'        => 'TWK-011',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Ancaman Non-Militer & Ketahanan Siber Nasional',
                'question'    => 'Di era modern, serangan siber berupa pencurian data kependudukan dan penyebaran disinformasi (hoaks) yang memecah belah masyarakat termasuk kategori ancaman non-militer. Bentuk kontribusi bela negara paling konkret yang dapat dilakukan ASN sehari-hari menghadapi ancaman tersebut adalah...',
                'options'     => [
                    'A' => 'Menghapus seluruh layanan pemerintahan berbasis daring dan kembali ke arsip kertas',
                    'B' => 'Menerapkan keamanan data digital, memverifikasi kebenaran informasi sebelum membagikan, dan mengedukasi masyarakat',
                    'C' => 'Menyerahkan seluruh tanggung jawab literasi digital sepenuhnya kepada TNI dan Polri',
                    'D' => 'Memblokir akses internet bagi seluruh masyarakat agar tidak terpapar hoaks',
                    'E' => 'Membiarkan hoaks beredar selama tidak menyinggung instansi tempat bekerja',
                ],
                'correct'     => 'B',
                'explanation' => 'Menjaga keamanan informasi/data negara serta memerangi disinformasi melalui verifikasi fakta (saring sebelum sharing) adalah implementasi nilai sadar berbangsa & bernegara serta kemampuan awal bela negara di ruang digital.',
            ],
            [
                'topic'       => 'twk-bela-negara',
                'code'        => 'TWK-012',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'Modul Bela Negara LAN RI',
                'question'    => 'Membeli dan bangga menggunakan produk usaha mikro, kecil, dan menengah (UMKM) dalam negeri serta taat membayar pajak tepat waktu merupakan cerminan nilai dasar bela negara, khususnya indikator...',
                'options'     => [
                    'A' => 'Cinta Tanah Air dan Kesadaran Berbangsa dan Bernegara',
                    'B' => 'Kemampuan Awal Bela Negara secara fisik',
                    'C' => 'Kewajiban Militer Cadangan',
                    'D' => 'Penguasaan Alutsista Nasional',
                    'E' => 'Diplomasi Luar Negeri Bebas Aktif',
                ],
                'correct'     => 'A',
                'explanation' => 'Bangga menggunakan produk dalam negeri untuk memajukan ekonomi bangsa merupakan indikator Cinta Tanah Air, sementara kepatuhan terhadap kewajiban hukum dan pajak mencerminkan Kesadaran Berbangsa dan Bernegara.',
            ],

            // === PILAR NEGARA (5 soal) ===
            [
                'topic'       => 'twk-pilar-negara',
                'code'        => 'TWK-013',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Pancasila & UUD 1945 - Pengamalan Sila',
                'question'    => 'Di sebuah wilayah multikultural terjadi ketegangan terkait rencana pendirian rumah ibadah kelompok minoritas. Berdasarkan nilai Pancasila, khususnya Sila ke-2 dan ke-4, tindakan bijak yang harus ditempuh pemerintah daerah adalah...',
                'options'     => [
                    'A' => 'Langsung menolak izin demi mengikuti tekanan kelompok dengan jumlah massa terbanyak',
                    'B' => 'Melarang seluruh aktivitas ibadah di wilayah tersebut agar adil bagi semua pihak',
                    'C' => 'Memfasilitasi dialog musyawarah antarwarga berlandaskan konstitusi, HAM, dan semangat toleransi',
                    'D' => 'Membiarkan warga menyelesaikan sendiri tanpa kehadiran aparat pemerintah',
                    'E' => 'Menunda keputusan tanpa batas waktu hingga masalah dilupakan masyarakat',
                ],
                'correct'     => 'C',
                'explanation' => 'Penyelesaian konflik sosial di Indonesia harus mengedepankan musyawarah untuk mufakat (Sila ke-4) yang menjunjung tinggi harkat kemanusiaan dan hak beribadah (Sila ke-1 & ke-2 serta Pasal 29 UUD 1945).',
            ],
            [
                'topic'       => 'twk-pilar-negara',
                'code'        => 'TWK-014',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'Sejarah Perumusan Pancasila - BPUPKI',
                'question'    => 'Sidang pertama Badan Penyelidik Usaha-Usaha Persiapan Kemerdekaan Indonesia (BPUPKI) pada 29 Mei – 1 Juni 1945 memiliki agenda utama untuk merumuskan...',
                'options'     => [
                    'A' => 'Rancangan batang tubuh Undang-Undang Dasar',
                    'B' => 'Susunan kabinet pemerintahan pertama RI',
                    'C' => 'Rumusan dasar negara Indonesia merdeka',
                    'D' => 'Naskah Proklamasi Kemerdekaan Indonesia',
                    'E' => 'Pembagian delapan provinsi wilayah RI',
                ],
                'correct'     => 'C',
                'explanation' => 'Sidang BPUPKI I (29 Mei–1 Juni 1945) membahas rumusan dasar negara yang diisi usulan Moh. Yamin, Soepomo, dan Ir. Soekarno (1 Juni 1945 diperingati sebagai Hari Lahir Pancasila). Rancangan UUD dibahas pada Sidang BPUPKI II (10–17 Juli 1945).',
            ],
            [
                'topic'       => 'twk-pilar-negara',
                'code'        => 'TWK-015',
                'difficulty'  => 'mudah',
                'year'        => '2024',
                'ref'         => 'UUD 1945 Hasil Amandemen - Lembaga Negara',
                'question'    => 'Berdasarkan Pasal 3 ayat (3) dan Pasal 7A–7B UUD 1945 hasil amandemen, lembaga negara yang memiliki kewenangan akhir untuk memberhentikan Presiden dan/atau Wakil Presiden dalam masa jabatannya atas usul DPR setelah putusan Mahkamah Konstitusi adalah...',
                'options'     => [
                    'A' => 'Mahkamah Agung (MA)',
                    'B' => 'Dewan Perwakilan Daerah (DPD)',
                    'C' => 'Majelis Permusyawaratan Rakyat (MPR)',
                    'D' => 'Komisi Yudisial (KY)',
                    'E' => 'Dewan Perwakilan Rakyat (DPR)',
                ],
                'correct'     => 'C',
                'explanation' => 'Mekanisme pemakzulan menurut UUD 1945: DPR mengajukan usul -> Mahkamah Konstitusi memeriksa, mengadili, dan memutus pendapat DPR -> MPR menyelenggarakan sidang untuk memutus usul pemberhentian Presiden/Wakil Presiden.',
            ],
            [
                'topic'       => 'twk-pilar-negara',
                'code'        => 'TWK-016',
                'difficulty'  => 'sedang',
                'year'        => '2024',
                'ref'         => 'UUD 1945 Pasal 27–31 tentang Hak Warga Negara',
                'question'    => 'Pasal di dalam UUD 1945 yang secara khusus menjamin hak setiap warga negara Indonesia atas pekerjaan dan penghidupan yang layak bagi kemanusiaan adalah...',
                'options'     => [
                    'A' => 'Pasal 27 ayat (1)',
                    'B' => 'Pasal 27 ayat (2)',
                    'C' => 'Pasal 28A',
                    'D' => 'Pasal 29 ayat (2)',
                    'E' => 'Pasal 31 ayat (1)',
                ],
                'correct'     => 'B',
                'explanation' => 'Pasal 27 ayat (2) UUD 1945 berbunyi: "Tiap-tiap warga negara berhak atas pekerjaan dan penghidupan yang layak bagi kemanusiaan." Sementara ayat (1) mengatur persamaan kedudukan dalam hukum dan pemerintahan.',
            ],
            [
                'topic'       => 'twk-pilar-negara',
                'code'        => 'TWK-017',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Butir-butir Pengamalan Pancasila Tap MPR No. I/MPR/2003',
                'question'    => 'Menghargai hasil karya orang lain yang bermanfaat bagi kemajuan bersama, tidak bergaya hidup mewah, serta tidak menggunakan hak milik untuk hal-hal yang bersifat pemborosan merupakan pengamalan Pancasila sila ke-...',
                'options'     => [
                    'A' => 'Sila Pertama',
                    'B' => 'Sila Kedua',
                    'C' => 'Sila Ketiga',
                    'D' => 'Sila Keempat',
                    'E' => 'Sila Kelima',
                ],
                'correct'     => 'E',
                'explanation' => 'Sila Kelima (Keadilan Sosial bagi Seluruh Rakyat Indonesia) mencakup butir-butir: menghargai hasil karya orang lain, tidak bergaya hidup mewah, tidak bersifat boros, suka bekerja keras, dan menjaga keseimbangan hak serta kewajiban.',
            ],

            // === BAHASA NEGARA (3 soal) ===
            [
                'topic'       => 'twk-bahasa-negara',
                'code'        => 'TWK-018',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'EYD Edisi V & KBBI Kemendikbudristek',
                'question'    => 'Manakah deretan kata di bawah ini yang seluruhnya merupakan **kata baku** sesuai Kamus Besar Bahasa Indonesia (KBBI)?',
                'options'     => [
                    'A' => 'Analisa, apotik, praktek, resiko',
                    'B' => 'Analisis, apotek, praktik, risiko',
                    'C' => 'Analisa, apotek, praktik, resiko',
                    'D' => 'Analisis, apotik, praktek, risiko',
                    'E' => 'Analisis, apotek, praktek, risiko',
                ],
                'correct'     => 'B',
                'explanation' => 'Bentuk baku dalam KBBI adalah: analisis (bukan analisa), apotek (bukan apotik), praktik (bukan praktek), dan risiko (bukan resiko).',
            ],
            [
                'topic'       => 'twk-bahasa-negara',
                'code'        => 'TWK-019',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'EYD V - Kalimat Efektif TWK',
                'question'    => 'Perhatikan kalimat berikut: *"Bagi seluruh para peserta ujian SKD CPNS diharap agar segera memasuki ruangan ujian tepat waktu."* Perbaikan kalimat tersebut agar menjadi **kalimat efektif** yang tepat adalah...',
                'options'     => [
                    'A' => 'Bagi para peserta ujian SKD CPNS diharap segera memasuki ruangan ujian tepat waktu.',
                    'B' => 'Seluruh peserta ujian SKD CPNS diharapkan segera memasuki ruang ujian tepat waktu.',
                    'C' => 'Kepada seluruh para peserta ujian SKD CPNS harap segera masuk ke dalam ruangan ujian.',
                    'D' => 'Untuk semua peserta ujian SKD CPNS diharapkan agar segera memasuki ruangan ujian.',
                    'E' => 'Para seluruh peserta ujian SKD CPNS diharap segera memasuki ruang ujian dengan tepat waktu.',
                ],
                'correct'     => 'B',
                'explanation' => 'Kalimat efektif menghindari pleonasme ("seluruh para") dan preposisi di awal subjek ("Bagi..." membuat kalimat kehilangan subjek). Bentuk "Seluruh peserta ujian SKD CPNS diharapkan segera memasuki ruang ujian tepat waktu" memiliki Subjek-Predikat-Objek-Keterangan yang jelas dan hemat kata.',
            ],
            [
                'topic'       => 'twk-bahasa-negara',
                'code'        => 'TWK-020',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Penalaran Bacaan - TWK Bahasa Negara',
                'question'    => 'Bacalah paragraf berikut: *"Digitalisasi layanan publik melalui Sistem Pemerintahan Berbasis Elektronik (SPBE) terbukti memangkas waktu tunggu masyarakat hingga 60 persen. Selain mempercepat proses administrasi, transparansi alur layanan juga menekan potensi pungutan liar. Oleh karena itu, percepatan transformasi digital menjadi prioritas utama reformasi birokrasi."* Ide pokok paragraf tersebut adalah...',
                'options'     => [
                    'A' => 'Waktu tunggu masyarakat berkurang hingga 60 persen di seluruh dinas',
                    'B' => 'Pungutan liar hanya bisa diatasi dengan pengawasan aparat hukum',
                    'C' => 'Percepatan transformasi digital layanan publik menjadi prioritas utama reformasi birokrasi',
                    'D' => 'SPBE merupakan satu-satunya syarat kelulusan reformasi birokrasi daerah',
                    'E' => 'Administrasi manual tetap diperlukan untuk mendampingi sistem SPBE',
                ],
                'correct'     => 'C',
                'explanation' => 'Paragraf tersebut berpola induktif dengan kalimat utama di akhir (ditandai konjungsi simpulan "Oleh karena itu"). Gagasan utamanya adalah percepatan transformasi digital menjadi prioritas utama reformasi birokrasi.',
            ],
        ];

        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'category_id'      => $catId,
                'topic_id'         => $topicMap[$item['topic']],
                'question_code'    => $item['code'],
                'question_text'    => $item['question'],
                'question_svg'     => null,
                'option_a'         => $item['options']['A'],
                'option_b'         => $item['options']['B'],
                'option_c'         => $item['options']['C'],
                'option_d'         => $item['options']['D'],
                'option_e'         => $item['options']['E'],
                'score_a'          => $item['correct'] === 'A' ? 5 : 0,
                'score_b'          => $item['correct'] === 'B' ? 5 : 0,
                'score_c'          => $item['correct'] === 'C' ? 5 : 0,
                'score_d'          => $item['correct'] === 'D' ? 5 : 0,
                'score_e'          => $item['correct'] === 'E' ? 5 : 0,
                'correct_option'   => $item['correct'],
                'explanation'      => $item['explanation'],
                'difficulty'       => $item['difficulty'],
                'source_reference' => $item['ref'],
                'year_tag'         => $item['year'],
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        $this->db->table('questions')->insertBatch($rows);
    }
}

