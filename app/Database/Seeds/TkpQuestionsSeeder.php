<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TkpQuestionsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $catId = (int) $this->db->table('categories')->where('code', 'TKP')->get()->getRow('id');

        $topicMap = [];
        foreach ($this->db->table('topics')->where('category_id', $catId)->get()->getResultArray() as $t) {
            $topicMap[$t['slug']] = (int) $t['id'];
        }

        $items = [
            // === PELAYANAN PUBLIK (3 soal) ===
            [
                'topic'       => 'tkp-pelayanan-publik',
                'code'        => 'TKP-001',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP Pelayanan Publik',
                'question'    => 'Anda bertugas di loket pelayanan terpadu. Seorang warga datang dengan marah-marah karena berkas izin usahanya ditolak sistem akibat ada syarat administratif yang kurang lengkap. Warga tersebut menuduh instansi Anda sengaja mempersulit. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Mempersilakan warga tersebut tenang, lalu menjelaskan secara sopan kekurangan berkasnya serta membimbing cara melengkapinya',
                    'B' => 'Membela instansi dengan nada tinggi bahwa sistem komputer tidak mungkin salah',
                    'C' => 'Meminta rekan kerja lain menggantikan menghadapi warga tersebut agar tidak ikut emosi',
                    'D' => 'Menjelaskan aturan yang berlaku dengan nada tegas dan kaku agar warga tidak sembarangan menuduh',
                    'E' => 'Diam saja menerima kemarahannya lalu meloloskan berkas tersebut meski belum lengkap agar cepat selesai',
                ],
                'scores'      => ['A' => 5, 'B' => 1, 'C' => 4, 'D' => 3, 'E' => 2],
                'explanation' => 'Pelayanan publik prima menuntut sikap ramah, sabar, empatik, tetap sesuai aturan, dan solutif. Opsi A (5 poin) menenangkan warga, menjelaskan secara transparan, dan memberikan panduan solusi tanpa melanggar SOP.',
            ],
            [
                'topic'       => 'tkp-pelayanan-publik',
                'code'        => 'TKP-002',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Pelayanan Ramah Kelompok Rentan',
                'question'    => 'Antrean pelayanan kependudukan sedang sangat padat. Tiba-tiba datang seorang nenek lansia pengguna kursi roda yang tampak kebingungan mengambil nomor antrean digital di mesin anjungan. Tindakan Anda yang paling tepat adalah...',
                'options'     => [
                    'A' => 'Menghampiri dengan ramah, membantu mengambilkan nomor antrean prioritas, dan mengarahkannya ke loket khusus lansia',
                    'B' => 'Menunjuk ke arah mesin antrean dari meja kerja sambil menjelaskan langkah-langkahnya',
                    'C' => 'Meminta petugas keamanan untuk membantu nenek tersebut karena saya sedang fokus mengetik',
                    'D' => 'Membiarkannya mencoba sendiri agar masyarakat terbiasa dengan layanan digital',
                    'E' => 'Menyuruhnya menunggu antrean reguler seperti warga lainnya agar dianggap adil',
                ],
                'scores'      => ['A' => 5, 'B' => 3, 'C' => 4, 'D' => 1, 'E' => 2],
                'explanation' => 'Pelayanan publik yang inklusif memberikan perlakuan prioritas dan pendampingan penuh kepada kelompok rentan (lansia, disabilitas, ibu hamil). Opsi A (5 poin) menunjukkan kepedulian dan inisiatif layanan terbaik.',
            ],
            [
                'topic'       => 'tkp-pelayanan-publik',
                'code'        => 'TKP-003',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Penanganan Pengaduan Masyarakat',
                'question'    => 'Seorang masyarakat mengunggah keluhan di media sosial mengenai lamanya waktu pengurusan surat di unit kerja Anda. Setelah diperiksa, memang terjadi gangguan jaringan selama dua jam kemarin. Langkah terbaik yang Anda usulkan kepada pimpinan adalah...',
                'options'     => [
                    'A' => 'Menanggapi secara terbuka dengan permohonan maaf, menjelaskan kendala teknis yang telah diperbaiki, serta memastikan penyelesaian berkas warga tersebut',
                    'B' => 'Menghapus komentar tersebut agar tidak merusak citra instansi di mata publik',
                    'C' => 'Mengabaikan unggahan tersebut karena gangguan jaringan terjadi di luar kendali manusia',
                    'D' => 'Membalas secara singkat bahwa sistem sudah normal kembali tanpa menghubungi pelapor',
                    'E' => 'Menghubungi pelapor secara pribadi dan memintanya menurunkan unggahan terlebih dahulu baru berkasnya diproses',
                ],
                'scores'      => ['A' => 5, 'B' => 1, 'C' => 2, 'D' => 4, 'E' => 3],
                'explanation' => 'Transparansi, responsivitas, dan orientasi solusi adalah kunci penanganan komplain publik. Opsi A (5 poin) mencerminkan akuntabilitas dan komitmen perbaikan pelayanan.',
            ],

            // === JEJARING KERJA (3 soal) ===
            [
                'topic'       => 'tkp-jejaring-kerja',
                'code'        => 'TKP-004',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP Jejaring Kerja',
                'question'    => 'Kantor Anda menggarap program lintas instansi yang membutuhkan koordinasi intensif. Rekan dari instansi mitra sering terlambat mengirimkan data sehingga progres tim terhambat. Tindakan Anda adalah...',
                'options'     => [
                    'A' => 'Langsung melaporkan keterlambatan tersebut kepada pimpinan instansi mitra agar diberi sanksi',
                    'B' => 'Menghubungi rekan mitra secara baik-baik, menanyakan kendalanya, dan menawarkan bantuan koordinasi agar data lebih cepat selesai',
                    'C' => 'Mengerjakan bagian saya saja dan membiarkan proyek tertunda karena kesalahan ada di pihak mitra',
                    'D' => 'Mengambil alih seluruh pekerjaan data mitra tanpa berkoordinasi agar target cepat selesai',
                    'E' => 'Menyindir keterlambatan mereka dalam forum rapat besar agar mereka merasa malu',
                ],
                'scores'      => ['A' => 3, 'B' => 5, 'C' => 1, 'D' => 4, 'E' => 2],
                'explanation' => 'Jejaring kerja menilai kemampuan membangun hubungan positif dan kolaboratif. Opsi B (5 poin) mengedepankan komunikasi empatik dan solusi win-win yang menjaga keharmonisan lintas instansi.',
            ],
            [
                'topic'       => 'tkp-jejaring-kerja',
                'code'        => 'TKP-005',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Kolaborasi Antar Divisi',
                'question'    => 'Anda baru saja mengikuti bimbingan teknis mengenai metode analisis data terbaru yang sangat berguna tidak hanya bagi divisi Anda, tetapi juga bagi divisi perencanaan. Sikap Anda setelah kembali ke kantor adalah...',
                'options'     => [
                    'A' => 'Menyimpan materi tersebut untuk diri sendiri agar menjadi keunggulan kompetitif pribadi',
                    'B' => 'Membagikan rangkuman materi dan menawarkan sesi berbagi pengetahuan (knowledge sharing) bersama divisi terkait',
                    'C' => 'Hanya menerapkan ilmu tersebut di divisi sendiri karena itu tanggung jawab utama saya',
                    'D' => 'Membagikan file materi mentah jika ada rekan dari divisi lain yang datang meminta',
                    'E' => 'Melaporkan kepada atasan bahwa saya sudah selesai mengikuti bimtek tanpa menindaklanjuti implementasinya',
                ],
                'scores'      => ['A' => 1, 'B' => 5, 'C' => 3, 'D' => 4, 'E' => 2],
                'explanation' => 'Indikator jejaring kerja dan nilai Kolaboratif mencakup kesediaan berbagi informasi dan pengetahuan demi kemajuan bersama organisasi (Opsi B = 5 poin).',
            ],
            [
                'topic'       => 'tkp-jejaring-kerja',
                'code'        => 'TKP-006',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Membangun Kemitraan',
                'question'    => 'Dalam sebuah seminar nasional yang dihadiri berbagai instansi daerah dan akademisi, Anda ditugaskan mewakili kantor Anda. Pada waktu istirahat, hal yang paling baik Anda lakukan adalah...',
                'options'     => [
                    'A' => 'Duduk menyendiri sambil memainkan ponsel hingga sesi berikutnya dimulai',
                    'B' => 'Hanya mengobrol dengan rekan satu kantor yang sudah akrab sejak lama',
                    'C' => 'Memperkenalkan diri secara ramah kepada peserta dari instansi lain untuk bertukar gagasan dan memperluas jejaring kerja',
                    'D' => 'Menunggu peserta lain menyapa terlebih dahulu baru mengajak berbincang',
                    'E' => 'Segera meninggalkan lokasi seminar lebih awal karena materi utama sudah dicatat',
                ],
                'scores'      => ['A' => 2, 'B' => 3, 'C' => 5, 'D' => 4, 'E' => 1],
                'explanation' => 'Sikap proaktif membuka relasi profesional dengan lintas instansi dan pemangku kepentingan merupakan ciri kuat kompetensi Jejaring Kerja (Opsi C = 5 poin).',
            ],

            // === SOSIAL BUDAYA (3 soal) ===
            [
                'topic'       => 'tkp-sosial-budaya',
                'code'        => 'TKP-007',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP Sosial Budaya',
                'question'    => 'Anda dimutasi ke daerah yang memiliki adat istiadat dan bahasa lokal sangat berbeda dengan daerah asal Anda. Di awal penugasan, beberapa kebiasaan musyawarah masyarakat setempat terasa lebih lambat dibanding pola kerja Anda sebelumnya. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Mengabaikan kebiasaan lokal dan memaksakan cara kerja lama yang menurut saya paling efisien',
                    'B' => 'Berusaha mempelajari budaya dan kearifan lokal setempat serta beradaptasi secara bijak tanpa mengurangi profesionalisme',
                    'C' => 'Mengkritik secara terbuka bahwa kebiasaan daerah tersebut sudah tertinggal zaman',
                    'D' => 'Mengikuti seluruh kebiasaan masyarakat secara berlebihan hingga mengabaikan aturan kedinasan',
                    'E' => 'Membatasi pergaulan dengan warga sekitar agar terhindar dari perbedaan budaya',
                ],
                'scores'      => ['A' => 3, 'B' => 5, 'C' => 1, 'D' => 4, 'E' => 2],
                'explanation' => 'Kompetensi Sosial Budaya menuntut adaptabilitas tinggi, penghormatan terhadap kearifan lokal, sekaligus menjaga integritas dan profesionalisme kerja (Opsi B = 5 poin).',
            ],
            [
                'topic'       => 'tkp-sosial-budaya',
                'code'        => 'TKP-008',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Toleransi di Lingkungan Kerja',
                'question'    => 'Anda menjadi ketua panitia rapat koordinasi yang bertepatan dengan hari besar keagamaan salah satu anggota tim Anda. Langkah paling bijak yang Anda ambil adalah...',
                'options'     => [
                    'A' => 'Tetap mewajibkan anggota tersebut hadir penuh karena rapat sudah terjadwal jauh hari',
                    'B' => 'Menyesuaikan jadwal atau memberikan kelonggaran/pembagian tugas yang adil agar ia tetap dapat menjalankan ibadahnya dengan tenang',
                    'C' => 'Mengeluarkan anggota tersebut dari kepanitiaan secara sepihak tanpa berdiskusi',
                    'D' => 'Membiarkannya memilih sendiri antara rapat atau ibadah tanpa memberikan solusi',
                    'E' => 'Meminta anggota tersebut menyelesaikan seluruh tugasnya dua kali lipat lebih awal sebagai syarat izin',
                ],
                'scores'      => ['A' => 2, 'B' => 5, 'C' => 1, 'D' => 3, 'E' => 4],
                'explanation' => 'Menghargai kebebasan beribadah rekan kerja dengan solusi penjadwalan dan pembagian tugas yang adil mencerminkan toleransi dan kepekaan sosial budaya tertinggi (Opsi B = 5 poin).',
            ],
            [
                'topic'       => 'tkp-sosial-budaya',
                'code'        => 'TKP-009',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Komunikasi Lintas Generasi & Budaya',
                'question'    => 'Di kantor Anda sering terdengar candaan bernada stereotip terhadap logat bicara seorang pegawai baru dari daerah tertentu sehingga pegawai tersebut tampak kurang nyaman. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Ikut tertawa agar suasana kantor tetap santai dan tidak kaku',
                    'B' => 'Diam saja karena merasa mereka hanya bercanda dan tidak bermaksud buruk',
                    'C' => 'Mengingatkan rekan-rekan secara santun bahwa keberagaman logat adalah kekayaan bangsa dan merangkul pegawai baru tersebut',
                    'D' => 'Menegur rekan-rekan dengan nada marah di depan umum',
                    'E' => 'Menyarankan pegawai baru tersebut untuk segera mengubah logat bicaranya agar tidak diejek',
                ],
                'scores'      => ['A' => 1, 'B' => 3, 'C' => 5, 'D' => 4, 'E' => 2],
                'explanation' => 'ASN berperan sebagai perekat bangsa. Opsi C (5 poin) mencegah perundungan berbasis latar belakang daerah secara santun, edukatif, dan inklusif.',
            ],

            // === TEKNOLOGI INFORMASI & KOMUNIKASI / TIK (3 soal) ===
            [
                'topic'       => 'tkp-tik',
                'code'        => 'TKP-010',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP TIK',
                'question'    => 'Instansi Anda meluncurkan aplikasi digital baru berbasis kecerdasan buatan untuk pelaporan kinerja. Sebagian rekan kerja senior merasa kesulitan dan ingin kembali menggunakan cara manual. Sikap Anda menghadapi kondisi ini adalah...',
                'options'     => [
                    'A' => 'Membiarkan mereka memakai cara manual karena itu pilihan masing-masing pegawai',
                    'B' => 'Melaporkan kepada atasan bahwa pegawai senior menghambat program digitalisasi',
                    'C' => 'Mempelajari aplikasi dengan baik lalu berinisiatif mengadakan sesi pendampingan/tutorial singkat bagi rekan senior yang kesulitan',
                    'D' => 'Mengambil alih seluruh pekerjaan input data milik rekan senior agar laporan kantor cepat selesai',
                    'E' => 'Mengajari mereka hanya jika diminta dan ketika pekerjaan saya benar-benar kosong',
                ],
                'scores'      => ['A' => 1, 'B' => 2, 'C' => 5, 'D' => 3, 'E' => 4],
                'explanation' => 'Aspek TIK tidak hanya menilai kemampuan memakai teknologi secara individu, tetapi juga inisiatif mendorong transformasi digital tim secara kolaboratif (Opsi C = 5 poin).',
            ],
            [
                'topic'       => 'tkp-tik',
                'code'        => 'TKP-011',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP TIK - Keamanan Informasi & Data',
                'question'    => 'Anda menerima tautan mencurigakan melalui pesan instan yang mengatasnamakan admin kepegawaian dan meminta Anda segera memasukkan NIP serta kata sandi akun portal ASN agar tunjangan tidak terblokir. Tindakan Anda adalah...',
                'options'     => [
                    'A' => 'Segera mengisi data tersebut agar tunjangan tidak bermasalah',
                    'B' => 'Tidak mengeklik tautan, memverifikasi ke unit TI/kepegawaian resmi, serta mengingatkan rekan kantor agar mewaspadai phishing',
                    'C' => 'Menghapus pesan tersebut tanpa memberitahu siapa pun',
                    'D' => 'Meneruskan tautan ke grup kantor untuk menanyakan apakah ada yang sudah mencobanya',
                    'E' => 'Mencoba membuka tautan dulu untuk melihat tampilannya sebelum memutuskan',
                ],
                'scores'      => ['A' => 1, 'B' => 5, 'C' => 4, 'D' => 2, 'E' => 3],
                'explanation' => 'Literasi keamanan siber sangat penting bagi ASN modern. Opsi B (5 poin) melindungi kredensial instansi, melakukan verifikasi resmi, dan mencegah rekan lain menjadi korban phishing.',
            ],
            [
                'topic'       => 'tkp-tik',
                'code'        => 'TKP-012',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP TIK - Inovasi Digital Layanan',
                'question'    => 'Anda melihat proses rekapitulasi absensi dan laporan harian di unit kerja masih dilakukan dengan menyalin data berulang kali di kertas sehingga rawan salah hitung. Sebagai pegawai yang melek teknologi, sikap Anda adalah...',
                'options'     => [
                    'A' => 'Mengusulkan dan merancang contoh formulir digital/spreadsheet otomatis yang mudah digunakan lalu mengajukannya kepada atasan',
                    'B' => 'Tetap mengikuti cara lama agar tidak dianggap sok pintar oleh rekan lainnya',
                    'C' => 'Menggunakan sistem otomatis hanya untuk data milik saya pribadi',
                    'D' => 'Mengeluhkan sistem lama di media sosial agar pimpinan segera memperbaikinya',
                    'E' => 'Menunggu adanya anggaran pengadaan aplikasi mahal dari pemerintah pusat',
                ],
                'scores'      => ['A' => 5, 'B' => 2, 'C' => 4, 'D' => 1, 'E' => 3],
                'explanation' => 'Memanfaatkan TIK secara inovatif dan efisien untuk meningkatkan kinerja unit kerja melalui mekanisme usulan yang baik mendapat skor tertinggi (Opsi A = 5 poin).',
            ],

            // === PROFESIONALISME (3 soal) ===
            [
                'topic'       => 'tkp-profesionalisme',
                'code'        => 'TKP-013',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP Profesionalisme',
                'question'    => 'Menjelang jam pulang kantor saat Anda harus menjemput anak sekolah, atasan mendadak memberikan tugas rekapitulasi data yang harus siap esok hari pukul 08.00 WIB. Sikap Anda yang paling profesional adalah...',
                'options'     => [
                    'A' => 'Menolak tugas tersebut karena sudah di luar jam kerja dan ada urusan keluarga',
                    'B' => 'Menerima tugas dengan terpaksa dan mengerjakannya asal-asalan agar cepat selesai',
                    'C' => 'Mengomunikasikan kondisi keluarga secara sopan kepada atasan, lalu memastikan tugas diselesaikan tepat waktu dengan kualitas terbaik setelah menjemput anak atau pagi sebelum pukul 08.00',
                    'D' => 'Tetap lembur di kantor tanpa memberi kabar kepada keluarga maupun atasan',
                    'E' => 'Melimpahkan seluruh tugas tersebut kepada rekan kerja lain agar saya bisa langsung pulang',
                ],
                'scores'      => ['A' => 1, 'B' => 2, 'C' => 5, 'D' => 4, 'E' => 3],
                'explanation' => 'Profesionalisme mencerminkan tanggung jawab tuntas terhadap target kerja dibarengi komunikasi efektif dan manajemen waktu yang matang (Opsi C = 5 poin).',
            ],
            [
                'topic'       => 'tkp-profesionalisme',
                'code'        => 'TKP-014',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Akuntabilitas Kesalahan Kerja',
                'question'    => 'Setelah rapat pimpinan selesai, Anda baru menyadari bahwa terdapat kekeliruan angka pada tabel lampiran laporan yang Anda susun. Sikap profesional yang harus Anda lakukan adalah...',
                'options'     => [
                    'A' => 'Membiarkannya berharap tidak ada pimpinan yang memperhatikan angka lampiran tersebut',
                    'B' => 'Segera mengakui kekeliruan secara jujur kepada atasan, menyerahkan versi revisi yang akurat, dan memperketat pengecekan ke depan',
                    'C' => 'Menyalahkan rekan yang membantu mengumpulkan bahan data mentahnya',
                    'D' => 'Mengganti file di folder bersama secara diam-diam tanpa melapor kepada siapa pun',
                    'E' => 'Menunggu hingga atasan menanyakan baru melakukan perbaikan',
                ],
                'scores'      => ['A' => 2, 'B' => 5, 'C' => 1, 'D' => 4, 'E' => 3],
                'explanation' => 'Mengakui kesalahan secara jujur, segera memperbaiki, dan mengambil pelajaran untuk peningkatan kualitas adalah wujud profesionalisme dan akuntabilitas tinggi (Opsi B = 5 poin).',
            ],
            [
                'topic'       => 'tkp-profesionalisme',
                'code'        => 'TKP-015',
                'difficulty'  => 'mudah',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Fokus & Disiplin Kerja',
                'question'    => 'Di tengah jam kerja, beberapa rekan mengajak Anda mengobrol santai cukup lama di kantin padahal target penyelesaian berkas harian Anda belum tuntas. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Menolak ajakan secara halus dan menjelaskan bahwa saya perlu menuntaskan target berkas terlebih dahulu',
                    'B' => 'Ikut mengobrol sebentar selama setengah jam lalu melanjutkan pekerjaan di rumah',
                    'C' => 'Ikut duduk di kantin sampai jam istirahat tiba agar tidak dianggap sombong',
                    'D' => 'Menegur mereka dengan keras karena tidak disiplin saat jam kerja',
                    'E' => 'Meninggalkan berkas tersebut agar dikerjakan keesokan harinya saja',
                ],
                'scores'      => ['A' => 5, 'B' => 3, 'C' => 2, 'D' => 4, 'E' => 1],
                'explanation' => 'Menjaga disiplin dan prioritas penyelesaian tugas secara sopan tanpa merusak hubungan kerja merupakan standar profesionalisme ASN (Opsi A = 5 poin).',
            ],

            // === ANTI RADIKALISME (3 soal) ===
            [
                'topic'       => 'tkp-anti-radikalisme',
                'code'        => 'TKP-016',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'KepmenPANRB 321/2024 - TKP Anti Radikalisme',
                'question'    => 'Anda mendapati grup percakapan pesan instan yang beranggotakan beberapa rekan kerja mulai digunakan untuk menyebarkan artikel yang mendiskreditkan ideologi Pancasila serta ujaran kebencian terhadap kelompok minoritas. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Keluar dari grup secara diam-diam agar tidak ikut terseret masalah',
                    'B' => 'Membaca saja tanpa berkomentar demi menjaga perasaan rekan kerja',
                    'C' => 'Mengingatkan secara tegas namun santun di grup bahwa konten tersebut bertentangan dengan nilai ASN & Pancasila, serta melapor ke pejabat berwenang jika terus berlanjut',
                    'D' => 'Membalas dengan makian emosional agar pelaku merasa malu',
                    'E' => 'Membiarkan dan mendukung dalam hati karena menganggapnya kebebasan berpendapat',
                ],
                'scores'      => ['A' => 3, 'B' => 2, 'C' => 5, 'D' => 4, 'E' => 1],
                'explanation' => 'Indikator Anti Radikalisme menuntut ketegasan ideologis pada Pancasila dan NKRI, respons proaktif yang konstruktif, serta keberanian melaporkan potensi pelanggaran jika tidak diindahkan (Opsi C = 5 poin).',
            ],
            [
                'topic'       => 'tkp-anti-radikalisme',
                'code'        => 'TKP-017',
                'difficulty'  => 'sulit',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Deteksi Dini Intoleransi di Lingkungan Sekitar',
                'question'    => 'Seorang kenalan baru mengajak Anda mengikuti forum diskusi tertutup yang mengklaim sistem pemerintahan demokratis Indonesia harus diganti dengan ideologi tertentu karena dianggap tidak sah. Sikap Anda adalah...',
                'options'     => [
                    'A' => 'Menolak secara tegas dengan menyatakan kesetiaan pada Pancasila dan UUD 1945, serta mewaspadai/melaporkan jika terdapat indikasi ajakan melanggar hukum',
                    'B' => 'Hadir sekali saja karena penasaran ingin mengetahui isi materinya',
                    'C' => 'Menolak secara halus dengan alasan sibuk tanpa menyatakan sikap terhadap ideologi negara',
                    'D' => 'Mengajak rekan kantor lain ikut hadir untuk membuktikan kebenarannya',
                    'E' => 'Menerima ajakan tersebut selama dilakukan di luar jam kerja kantor',
                ],
                'scores'      => ['A' => 5, 'B' => 2, 'C' => 4, 'D' => 1, 'E' => 1],
                'explanation' => 'ASN wajib setia dan taat pada Pancasila, UUD 1945, NKRI, dan pemerintahan yang sah. Penolakan tegas berbasis ideologi kebangsaan disertai kewaspadaan adalah sikap terbaik (Opsi A = 5 poin).',
            ],
            [
                'topic'       => 'tkp-anti-radikalisme',
                'code'        => 'TKP-018',
                'difficulty'  => 'sedang',
                'year'        => '2025',
                'ref'         => 'Bank Soal TKP - Moderasi & Persatuan Bangsa',
                'question'    => 'Ketika terjadi perbedaan pendapat keagamaan di lingkungan perumahan yang mulai memanas akibat provokasi akun anonim di grup warga, peran terbaik yang dapat Anda ambil sebagai ASN adalah...',
                'options'     => [
                    'A' => 'Memilih berpihak pada kelompok yang paling banyak pengikutnya di perumahan',
                    'B' => 'Mengajak warga melakukan tabayyun/verifikasi informasi, meredam emosi, dan mengedepankan dialog kerukunan antarwarga',
                    'C' => 'Menonaktifkan notifikasi grup warga agar hidup lebih tenang',
                    'D' => 'Meneruskan tangkapan layar perdebatan tersebut ke grup lain agar semakin ramai dibahas',
                    'E' => 'Menyarankan pengurus RT untuk mengusir warga yang berbeda pandangan',
                ],
                'scores'      => ['A' => 2, 'B' => 5, 'C' => 4, 'D' => 1, 'E' => 1],
                'explanation' => 'Peran ASN sebagai perekat dan pemersatu bangsa menuntut kontribusi aktif menenangkan situasi, mendorong verifikasi fakta, dan menjaga moderasi serta kerukunan (Opsi B = 5 poin).',
            ],
        ];

        $rows = [];
        foreach ($items as $item) {
            $bestOpt = array_keys($item['scores'], max($item['scores']))[0];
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
                'score_a'          => $item['scores']['A'],
                'score_b'          => $item['scores']['B'],
                'score_c'          => $item['scores']['C'],
                'score_d'          => $item['scores']['D'],
                'score_e'          => $item['scores']['E'],
                'correct_option'   => $bestOpt,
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

