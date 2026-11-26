# CASNEXAM — Portal Latihan Soal & Simulasi CAT CPNS/PPPK

Website latihan soal CASN/CPNS & PPPK berbasis **CodeIgniter 4** dan **Bootstrap 5.3**, dilengkapi database lengkap berisi **80 soal terverifikasi** dari seluruh kisi-kisi resmi terbaru:
- **SKD CPNS** (*KepmenPANRB No. 321 Tahun 2024*): TWK HOTS (20 soal), TIU Verbal/Numerik/Figural SVG (23 soal), TKP berbobot 1–5 (18 soal)
- **Seleksi PPPK** (*KepmenPANRB No. 347 Tahun 2024*): Kompetensi Manajerial (5 soal), Sosial Kultural (4 soal), Wawancara CAT bobot 1–4 (4 soal)
- **SKB Umum ASN** (*UU No. 20 Tahun 2023 & SE MenPANRB 20/2021*): UU ASN, Sistem Merit & Core Values BerAKHLAK (6 soal)

## Fitur Utama
1. **Beranda & Dashboard Passing Grade Resmi** — Statistik real-time bank soal, paket tryout, dan nilai ambang batas SKD CPNS.
2. **Bank Soal & Latihan Mandiri (`/bank-soal`)** — Filter berdasarkan kategori, sub-materi/kisi-kisi, tingkat kesulitan, dan pencarian kata kunci; bisa langsung klik jawaban untuk cek skor & buka pembahasan.
3. **Simulasi CAT BKN (`/tryout`)** — 7 paket tryout lengkap dengan timer hitung mundur, navigasi grid nomor soal (Hijau = Dijawab, Kuning = Ragu-ragu, Abu = Belum), auto-save AJAX ke database, dan auto-submit saat waktu habis.
4. **Laporan Hasil & Evaluasi Ambang Batas (`/tryout/hasil/{token}`)** — Evaluasi kelulusan otomatis per subtes, analisis akurasi per sub-materi, dan pembahasan lengkap seluruh soal.
5. **Kisi-Kisi & Katalog Referensi Resmi (`/referensi`)** — Tabel Passing Grade Formasi Umum & Khusus, daftar 23 sub-materi resmi, serta 9 katalog regulasi & referensi.
6. **Riwayat Simulasi (`/riwayat`)** — Rekap seluruh nilai tryout yang pernah dikerjakan.
7. **Kelola Bank Soal CRUD (`/admin/soal`)** — Tambah, edit, dan hapus soal langsung dari web serta hubungkan ke paket tryout.

## Cara Menjalankan (Langsung Jalan dengan SQLite3)
Secara default, `.env` sudah dikonfigurasi menggunakan database SQLite3 (`writable/casnexam.sqlite`) yang sudah termigrasi dan terisi penuh:

```bash
php spark serve
```
Lalu buka browser ke: **http://localhost:8080**

Jika ingin mereset dan mengisi ulang database dari awal:
```bash
php spark migrate
php spark db:seed CasnExamSeeder
```

## Menggunakan Database MySQL / MariaDB
Tersedia file SQL lengkap siap impor di `database/casnexam_mysql.sql`:
1. Impor `database/casnexam_mysql.sql` ke MySQL / phpMyAdmin (otomatis membuat database `casnexam`, 8 tabel relasional, dan seluruh data soal & referensi).
2. Buka file `.env`, beri tanda `#` pada blok `SQLite3`, dan aktifkan blok `MySQLi`:
   ```ini
   database.default.hostname = 127.0.0.1
   database.default.database = casnexam
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
3. Atau jalankan migrasi & seeder langsung ke MySQL:
   ```bash
   php spark migrate
   php spark db:seed CasnExamSeeder
   ```
4. Untuk mengekspor ulang dump MySQL terbaru setelah menambah soal baru:
   ```bash
   php spark casn:export-mysql
   ```
