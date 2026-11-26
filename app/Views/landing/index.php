<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Public Hero Section -->
<section class="hero-casn py-5 mb-5">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-patch-check-fill me-1"></i>Standar Resmi KepmenPANRB 321 &amp; 347 Tahun 2024
                </span>
                <h1 class="display-5 fw-extrabold mb-3">
                    Taklukkan Seleksi <span class="text-info">CPNS &amp; PPPK</span> dengan Simulasi CAT BKN Paling Lengkap
                </h1>
                <p class="lead text-white-50 mb-4">
                    Dilengkapi <?= number_format($stats['questions']) ?>+ soal HOTS TWK, TIU &amp; TKP, grafik skor Chart.js vs Passing Grade, analisis kelemahan otomatis, latihan soal salah, Daily Quiz, hingga rapor PDF siap cetak.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= site_url('demo-tryout') ?>" class="btn btn-warning btn-lg fw-bold text-dark px-4 shadow">
                        <i class="bi bi-lightning-charge-fill me-2"></i>Coba Demo 5 Soal Gratis
                    </a>
                    <?php if (! empty($allowSelfRegistration)): ?>
                        <a href="<?= site_url('register') ?>" class="btn btn-info btn-lg fw-bold text-dark px-4">
                            <i class="bi bi-person-plus-fill me-2"></i>Daftar Uji Coba <?= (int) $trialDays ?> Hari
                        </a>
                    <?php endif; ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Akun
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg bg-white text-dark p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-primary"><i class="bi bi-bar-chart-fill me-1"></i>Statistik Portal CASNEXAM</span>
                        <span class="badge bg-success-subtle text-success">Live 24/7</span>
                    </div>
                    <div class="row g-2 text-center mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-primary-subtle">
                                <div class="fs-2 fw-bold text-primary"><?= number_format($stats['questions']) ?>+</div>
                                <div class="small text-muted">Bank Soal Terkurasi</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-success-subtle">
                                <div class="fs-2 fw-bold text-success"><?= number_format($stats['materials']) ?>+</div>
                                <div class="small text-muted">Modul Materi Belajar</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-warning-subtle">
                                <div class="fs-2 fw-bold text-warning-emphasis"><?= number_format($stats['packages']) ?></div>
                                <div class="small text-muted">Paket Simulasi CAT</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-info-subtle">
                                <div class="fs-2 fw-bold text-info-emphasis">100%</div>
                                <div class="small text-muted">Pembahasan &amp; PG BKN</div>
                            </div>
                        </div>
                    </div>
                    <a href="<?= site_url('demo-tryout') ?>" class="btn btn-primary w-100 fw-semibold">
                        Tes Kemampuanmu Sekarang Tanpa Login <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tryout Akbar Preview -->
<?php if (! empty($scheduledEvents)): ?>
<section class="container mb-5">
    <?php foreach ($scheduledEvents as $ev): ?>
        <div class="card card-casn p-4 border-start border-4 border-danger mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-danger mb-1"><i class="bi bi-megaphone-fill me-1"></i>EVENT TRYOUT AKBAR SERENTAK</span>
                    <h2 class="h5 fw-bold mb-1"><?= esc($ev['title']) ?></h2>
                    <p class="small text-muted mb-0">
                        <?= esc($ev['announcement_text'] ?: $ev['description']) ?>
                        &bull; Jadwal: <strong><?= esc(! empty($ev['scheduled_start']) ? date('d M Y H:i', strtotime((string) $ev['scheduled_start'])) : '-') ?></strong>
                    </p>
                </div>
                <a href="<?= site_url(! empty($allowSelfRegistration) ? 'register' : 'login') ?>" class="btn btn-danger fw-bold">
                    Daftar &amp; Ikuti Event &rarr;
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<!-- Core Features Showcase -->
<section class="container mb-5">
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2">Fitur Unggulan</span>
        <h2 class="h3 fw-bold">Dirancang Khusus Agar Anda Lolos Passing Grade &amp; Peringkat Atas</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card card-casn p-4 h-100">
                <div class="fs-2 text-primary mb-2"><i class="bi bi-laptop"></i></div>
                <h3 class="h5 fw-bold">Simulasi CAT Mirip BKN</h3>
                <p class="small text-muted mb-0">Timer real-time, soal diacak, eliminasi opsi coret, pengatur ukuran font, analisis kecepatan per soal, hingga cetak Rapor Evaluasi PDF.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card card-casn p-4 h-100">
                <div class="fs-2 text-danger mb-2"><i class="bi bi-graph-up-arrow"></i></div>
                <h3 class="h5 fw-bold">Analisis Kelemahan &amp; Soal Salah</h3>
                <p class="small text-muted mb-0">Grafik tren skor TWK/TIU/TKP dibanding ambang batas BKN, deteksi topik terlemah otomatis, dan latihan khusus soal yang pernah salah.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card card-casn p-4 h-100">
                <div class="fs-2 text-warning mb-2"><i class="bi bi-fire"></i></div>
                <h3 class="h5 fw-bold">Daily Quiz, Streak &amp; Leaderboard</h3>
                <p class="small text-muted mb-0">Tantangan 5–10 soal acak tiap hari dengan streak belajar, bookmark soal sulit, mode gelap (Dark Mode), dan peringkat nasional.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Packages -->
<section class="container mb-5">
    <div class="text-center mb-4">
        <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2 mb-2">Harga Terjangkau</span>
        <h2 class="h3 fw-bold">Pilih Paket Akses Penuh CASNEXAM</h2>
        <p class="small text-muted">Bayar sekali sesuai kebutuhan persiapan Anda — tersedia juga kode voucher &amp; bonus referral!</p>
    </div>
    <div class="row g-3 justify-content-center">
        <?php foreach ($renewalPackages as $pkg): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-casn p-4 h-100 text-center d-flex flex-column">
                    <span class="badge bg-<?= esc($pkg['color'] ?? 'primary') ?>-subtle text-<?= esc($pkg['color'] ?? 'primary') ?> align-self-center mb-2">
                        <?= esc($pkg['badge'] ?? 'Akses Penuh') ?>
                    </span>
                    <h3 class="h5 fw-bold mb-1"><?= esc($pkg['label']) ?></h3>
                    <div class="fs-3 fw-extrabold text-primary my-2"><?= esc($pkg['price_label']) ?></div>
                    <p class="small text-muted flex-grow-1 mb-3"><?= esc($pkg['description'] ?? 'Akses seluruh Bank Soal, Materi, dan Simulasi CAT.') ?></p>
                    <a href="<?= site_url(! empty($allowSelfRegistration) ? 'register' : 'login') ?>" class="btn btn-outline-primary btn-sm fw-semibold w-100">
                        Pilih Paket Ini
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer class="footer-casn py-4 mt-5">
    <div class="container text-center small text-white-50">
        &copy; <?= date('Y') ?> <strong>CASNEXAM</strong> &bull; Portal Latihan Soal &amp; Simulasi CAT CPNS/PPPK Indonesia
    </div>
</footer>
<?= $this->endSection() ?>

