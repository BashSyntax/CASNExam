<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card card-casn p-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <span class="badge bg-primary-subtle text-primary fw-semibold">Dokumen Resmi CASNEXAM</span>
                    <span class="small text-muted">Diperbarui: <?= esc($updatedDate) ?></span>
                </div>
                <h1 class="h3 fw-bold mb-3"><?= esc($pageTitle) ?></h1>

                <!-- Quick Navigation Tabs -->
                <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom">
                    <a href="<?= site_url('syarat-ketentuan') ?>" class="btn btn-sm <?= $pageKey === 'terms' ? 'btn-primary' : 'btn-outline-secondary' ?>">Syarat &amp; Ketentuan</a>
                    <a href="<?= site_url('kebijakan-privasi') ?>" class="btn btn-sm <?= $pageKey === 'privacy' ? 'btn-primary' : 'btn-outline-secondary' ?>">Kebijakan Privasi</a>
                    <a href="<?= site_url('kebijakan-refund') ?>" class="btn btn-sm <?= $pageKey === 'refund' ? 'btn-primary' : 'btn-outline-secondary' ?>">Pembayaran &amp; Refund</a>
                    <a href="<?= site_url('faq') ?>" class="btn btn-sm btn-outline-info">Bantuan / FAQ</a>
                </div>

                <?php if ($pageKey === 'terms'): ?>
                    <div class="lh-lg small text-body-secondary">
                        <h2 class="h6 fw-bold text-body mt-2">1. Ruang Lingkup Layanan</h2>
                        <p>
                            <strong>CASNEXAM</strong> adalah platform pembelajaran mandiri, bank soal, dan simulasi ujian berbasis komputer (CAT) untuk persiapan seleksi CPNS, PPPK, dan Sekolah Kedinasan. CASNEXAM bukan lembaga pemerintah dan tidak berafiliasi langsung dengan BKN maupun KemenPANRB; seluruh soal latihan disusun untuk tujuan edukasi mengikuti kisi-kisi resmi yang dipublikasikan.
                        </p>

                        <h2 class="h6 fw-bold text-body mt-4">2. Pendaftaran &amp; Keamanan Akun (1 Akun = 1 Perangkat)</h2>
                        <ul>
                            <li>Setiap pengguna wajib mendaftar menggunakan data identitas, alamat email, dan nomor WhatsApp aktif yang benar dan unik (1 nomor WhatsApp hanya untuk 1 akun).</li>
                            <li>Demi keamanan dan keadilan layanan, 1 akun terikat pada 1 perangkat/browser terdaftar serta hanya dapat aktif di 1 sesi login dalam satu waktu.</li>
                            <li>Dilarang keras memperjualbelikan akun, berbagi kredensial kepada pihak lain, melakukan penyalinan massal (<em>scraping</em>) bank soal, atau memanipulasi program referral/voucher.</li>
                        </ul>

                        <h2 class="h6 fw-bold text-body mt-4">3. Masa Aktif, Perpanjangan &amp; Voucher</h2>
                        <ul>
                            <li>Pendaftar mandiri memperoleh masa aktif percobaan sesuai ketentuan yang berlaku pada halaman pendaftaran.</li>
                            <li>Akses lanjutan tersedia melalui paket perpanjangan masa aktif berdurasi (harian, mingguan, bulanan, maupun tanpa batas/unlimited).</li>
                            <li>Kode voucher promo dan bonus referral berlaku sesuai kuota, masa berlaku, dan ketentuan yang ditetapkan Administrator.</li>
                        </ul>

                        <h2 class="h6 fw-bold text-body mt-4">4. Hak Kekayaan Intelektual &amp; Sanksi</h2>
                        <p>
                            Seluruh materi belajar, butir soal orisinal, pembahasan, grafis figural, dan antarmuka CASNEXAM dilindungi hak cipta. Administrator berhak menonaktifkan akun yang terbukti melakukan pelanggaran ketentuan layanan atau penyalahgunaan sistem.
                        </p>
                    </div>
                <?php elseif ($pageKey === 'privacy'): ?>
                    <div class="lh-lg small text-body-secondary">
                        <h2 class="h6 fw-bold text-body mt-2">1. Data yang Kami Kumpulkan</h2>
                        <ul>
                            <li><strong>Data Identitas Akun:</strong> Nama lengkap, username, email, nomor WhatsApp, dan target formasi CASN.</li>
                            <li><strong>Data Keamanan Perangkat:</strong> Kode identitas perangkat/browser (<em>hash non-reversibel</em>), alamat IP, dan riwayat login untuk pengamanan 1 akun = 1 perangkat serta pencegahan penyalahgunaan.</li>
                            <li><strong>Data Aktivitas Belajar &amp; Transaksi:</strong> Skor tryout, riwayat jawaban, bookmark soal, catatan belajar, serta catatan invoice dan bukti transfer pembayaran.</li>
                        </ul>

                        <h2 class="h6 fw-bold text-body mt-4">2. Penggunaan &amp; Perlindungan Data</h2>
                        <ul>
                            <li>Data digunakan secara eksklusif untuk operasional pembelajaran, analisis kelemahan subtes, verifikasi pembayaran, pengingat masa aktif, dan dukungan layanan pelanggan.</li>
                            <li>Kata sandi disimpan menggunakan enkripsi satu arah (<em>password hashing</em>) yang tidak dapat dibaca oleh siapa pun termasuk Administrator.</li>
                            <li>Kami <strong>tidak pernah menjual atau membagikan</strong> data pribadi pengguna kepada pihak ketiga di luar kebutuhan pemrosesan pembayaran resmi (payment gateway) atau kewajiban hukum.</li>
                        </ul>

                        <h2 class="h6 fw-bold text-body mt-4">3. Hak Pengguna atas Data Pribadi</h2>
                        <p>
                            Anda dapat memperbarui profil, menyamarkan nama di Leaderboard Tryout (mode anonim), serta mengajukan permintaan penghapusan atau koreksi data akun melalui kontak resmi Administrator di bawah ini.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="lh-lg small text-body-secondary">
                        <h2 class="h6 fw-bold text-body mt-2">1. Metode Pembayaran &amp; Aktivasi</h2>
                        <p>
                            Perpanjangan masa aktif dapat dilakukan melalui transfer bank/e-wallet/QRIS resmi yang tertera di halaman Langganan maupun melalui payment gateway otomatis yang terintegrasi. Setelah pembayaran terverifikasi, masa aktif akun akan langsung bertambah secara otomatis.
                        </p>

                        <h2 class="h6 fw-bold text-body mt-4">2. Ketentuan Pengembalian Dana (Refund Policy)</h2>
                        <ul>
                            <li>Karena layanan CASNEXAM bersifat produk digital yang langsung aktif seketika setelah verifikasi, transaksi yang sudah <strong>berhasil diaktifkan dan digunakan</strong> pada dasarnya tidak dapat dibatalkan/dikembalikan.</li>
                            <li><strong>Pengembalian dana 100% atau penyesuaian masa aktif tetap diberikan</strong> apabila terjadi kondisi: (a) transfer ganda (<em>double payment</em>) untuk invoice yang sama, (b) nominal transfer berlebih dari tagihan invoice, atau (c) kegagalan sistem yang menyebabkan paket tidak dapat diaktifkan lebih dari 2×24 jam setelah bukti transfer sah diverifikasi.</li>
                            <li>Pengajuan klaim refund dapat disampaikan maksimal <strong>3×24 jam</strong> sejak waktu transaksi dengan melampirkan kode invoice dan bukti transfer resmi ke WhatsApp Admin.</li>
                        </ul>

                        <h2 class="h6 fw-bold text-body mt-4">3. Proses Penyelesaian</h2>
                        <p>
                            Klaim pengembalian dana yang memenuhi syarat akan diproses maksimal <strong>3–5 hari kerja</strong> ke rekening/e-wallet asal pengirim setelah verifikasi mutasi selesai.
                        </p>
                    </div>
                <?php endif; ?>

                <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small text-muted">
                        Ada pertanyaan terkait kebijakan ini? Hubungi Admin resmi kami (<strong><?= esc($adminWa) ?></strong>).
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= esc($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i>Hubungi Admin
                        </a>
                        <a href="<?= site_url('/') ?>" class="btn btn-outline-primary btn-sm fw-semibold">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

