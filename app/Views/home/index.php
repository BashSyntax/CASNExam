<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<section class="hero-casn py-5 mb-4">
    <div class="container py-lg-3">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-patch-check-fill me-1"></i>Sesuai Kisi-Kisi Resmi KepmenPANRB 321 &amp; 347 Tahun 2024
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Siap Lolos Seleksi <span class="text-info">CASN, CPNS &amp; PPPK</span> dengan Simulasi CAT
                </h1>
                <p class="lead text-white-50 mb-4">
                    Berlatih ratusan soal terkurasi TWK HOTS, TIU (Verbal, Numerik &amp; Figural SVG), TKP berbobot 1–5,
                    Kompetensi Manajerial/Sosial Kultural PPPK, hingga SKB UU ASN No. 20/2023 lengkap dengan pembahasan dan evaluasi ambang batas otomatis.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= site_url('tryout') ?>" class="btn btn-info btn-lg fw-bold text-dark px-4 shadow-sm">
                        <i class="bi bi-laptop me-2"></i>Mulai Simulasi CAT
                    </a>
                    <a href="<?= site_url('materi') ?>" class="btn btn-light btn-lg fw-semibold text-primary px-4">
                        <i class="bi bi-book-half me-2"></i>Pelajari Materi
                    </a>
                    <a href="<?= site_url('bank-soal') ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-journal-richtext me-2"></i>Bank Soal
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg bg-white text-dark p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="bi bi-shield-check me-2"></i>Passing Grade Resmi SKD CPNS
                        </h6>
                        <span class="badge bg-primary-subtle text-primary">Formasi Umum</span>
                    </div>
                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-danger-subtle">
                                <div class="small fw-semibold text-danger">TWK</div>
                                <div class="fs-3 fw-bold text-danger">65</div>
                                <div class="text-muted" style="font-size:0.74rem">30 Soal • Max 150</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-primary-subtle">
                                <div class="small fw-semibold text-primary">TIU</div>
                                <div class="fs-3 fw-bold text-primary">80</div>
                                <div class="text-muted" style="font-size:0.74rem">35 Soal • Max 175</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-success-subtle">
                                <div class="small fw-semibold text-success">TKP</div>
                                <div class="fs-3 fw-bold text-success">166</div>
                                <div class="text-muted" style="font-size:0.74rem">45 Soal • Max 225</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-3 small text-muted mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><i class="bi bi-clock me-1 text-primary"></i>Durasi Ujian Resmi:</span>
                            <strong class="text-dark">100 Menit (110 Soal)</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-trophy me-1 text-warning"></i>Nilai Kumulatif Maksimal:</span>
                            <strong class="text-dark">550 Poin</strong>
                        </div>
                    </div>
                    <a href="<?= site_url('referensi') ?>" class="btn btn-sm btn-outline-primary w-100 fw-semibold">
                        Lihat Kisi-Kisi Lengkap &amp; Formasi Khusus <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengumuman Tryout Akbar Berjadwal -->
<?php if (! empty($scheduledEvents)): ?>
<section class="container mb-4">
    <?php foreach ($scheduledEvents as $ev): ?>
        <?php
        $st     = $ev['schedule_state'] ?? ['status' => 'upcoming', 'label' => 'Terjadwal', 'badge_color' => 'warning', 'can_start' => false];
        $border = $st['status'] === 'live' ? 'border-danger' : ($st['status'] === 'upcoming' ? 'border-warning' : 'border-secondary');
        ?>
        <div class="card card-casn p-4 mb-3 border-start border-4 <?= $border ?>">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-<?= esc($st['badge_color']) ?> <?= $st['badge_color'] === 'warning' ? 'text-dark' : '' ?> px-3 py-2">
                            <i class="bi bi-megaphone-fill me-1"></i>TRYOUT AKBAR &bull; <?= esc(strtoupper($st['label'])) ?>
                        </span>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-calendar-event me-1 text-primary"></i>
                            <?= esc(! empty($ev['scheduled_start']) ? date('d M Y H:i', strtotime((string) $ev['scheduled_start'])) : '-') ?>
                            s.d.
                            <?= esc(! empty($ev['scheduled_end']) ? date('d M Y H:i', strtotime((string) $ev['scheduled_end'])) : '-') ?> WIB
                        </span>
                    </div>
                    <h2 class="h5 fw-bold mb-1"><?= esc($ev['title']) ?></h2>
                    <p class="small text-muted mb-0">
                        <?= esc($ev['announcement_text'] ?: $ev['description']) ?>
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                    <?php if (! empty($st['can_start'])): ?>
                        <form action="<?= site_url('tryout/mulai/' . $ev['slug']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="participant_name" value="<?= esc(session()->get('user_name') ?: 'Peserta CASN') ?>">
                            <button type="submit" class="btn btn-danger fw-bold">
                                <i class="bi bi-play-circle-fill me-1"></i>Ikuti Sekarang
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('tryout') ?>" class="btn btn-outline-primary btn-sm fw-semibold">Detail Jadwal</a>
                    <?php endif; ?>
                    <a href="<?= site_url('leaderboard/' . $ev['slug']) ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                        <i class="bi bi-trophy-fill me-1"></i>Leaderboard
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<!-- Daily Quiz Streak + Analisis Retensi Quick Bar -->
<section class="container mb-4">
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge bg-warning-subtle text-warning-emphasis fw-bold mb-1">
                            <i class="bi bi-fire me-1"></i>Daily Quiz 10 Soal
                        </span>
                        <h2 class="h5 fw-bold mb-1">
                            Streak Belajar: <span class="text-warning-emphasis"><?= (int) ($streak['daily_streak'] ?? 0) ?> Hari</span>
                        </h2>
                        <p class="small text-muted mb-0">
                            <?= ! empty($streak['done_today'])
                                ? 'Mantap! Tantangan harian hari ini sudah tuntas. Rekor terbaik: ' . (int) ($streak['longest_streak'] ?? 0) . ' hari.'
                                : 'Selesaikan 5–10 soal acak hari ini untuk menyalakan atau memperpanjang streak belajar Anda!' ?>
                        </p>
                    </div>
                    <a href="<?= site_url('daily-quiz') ?>" class="btn btn-warning text-dark btn-sm fw-bold flex-shrink-0">
                        <i class="bi bi-lightning-charge-fill me-1"></i><?= ! empty($streak['done_today']) ? 'Lihat Hasil' : 'Mulai Quiz' ?>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary fw-bold mb-1">
                            <i class="bi bi-graph-up-arrow me-1"></i>Analisis &amp; Retensi
                        </span>
                        <h2 class="h5 fw-bold mb-1">Evaluasi Kelemahan &amp; Bookmark</h2>
                        <p class="small text-muted mb-0">
                            <?php if (! empty($weakTop)): ?>
                                Topik prioritas: <strong><?= esc($weakTop[0]['topic_name']) ?> (<?= esc((string) $weakTop[0]['accuracy']) ?>%)</strong> &bull;
                            <?php endif; ?>
                            <strong><?= (int) ($wrongCount ?? 0) ?></strong> soal pernah salah &bull; <strong><?= (int) ($bookmarkCount ?? 0) ?></strong> bookmark.
                        </p>
                    </div>
                    <div class="d-flex flex-column gap-1 flex-shrink-0">
                        <a href="<?= site_url('analisis') ?>" class="btn btn-primary btn-sm fw-semibold">
                            <i class="bi bi-graph-up me-1"></i>Grafik Skor
                        </a>
                        <a href="<?= site_url('latihan-salah') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                            Latih Salah (<?= (int) ($wrongCount ?? 0) ?>)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live Stats -->
<section class="container mb-5">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-4">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= number_format($stats['questions']) ?></div>
                        <div class="small text-muted mt-1">Bank Soal Terverifikasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success p-3 fs-4">
                        <i class="bi bi-layers-fill"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= number_format($stats['topics']) ?></div>
                        <div class="small text-muted mt-1">Sub-Materi Kisi-Kisi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning-subtle text-warning p-3 fs-4">
                        <i class="bi bi-stopwatch-fill"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= number_format($stats['packages']) ?></div>
                        <div class="small text-muted mt-1">Paket Simulasi CAT</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info-subtle text-info p-3 fs-4">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= number_format($stats['materials'] ?? 0) ?></div>
                        <div class="small text-muted mt-1">Modul Materi Belajar</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Materi Belajar Pilihan -->
<?php if (! empty($featuredMods)): ?>
<section class="container mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
        <div>
            <h2 class="h4 fw-bold mb-1">Materi Belajar Terpercaya</h2>
            <p class="text-muted small mb-0">Rangkuman pasal penting, rumus cepat TIU, kata kunci poin 5 TKP, dan UU ASN terbaru.</p>
        </div>
        <a href="<?= site_url('materi') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
            Semua <?= (int) ($stats['materials'] ?? 0) ?> Modul <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-3">
        <?php foreach ($featuredMods as $mod): ?>
            <div class="col-md-6 col-lg-3">
                <a href="<?= site_url('materi/' . $mod['slug']) ?>" class="text-decoration-none text-dark">
                    <div class="card card-casn stat-card p-3 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-soft-<?= esc($mod['badge_color']) ?>"><?= esc($mod['category_short']) ?></span>
                            <span class="text-muted" style="font-size:0.75rem;"><i class="bi bi-clock me-1"></i><?= (int) $mod['reading_minutes'] ?> mnt</span>
                        </div>
                        <h3 class="h6 fw-bold mb-2"><?= esc($mod['title']) ?></h3>
                        <p class="small text-muted flex-grow-1 mb-2" style="font-size:0.8rem;">
                            <?= esc(mb_strimwidth($mod['summary'], 0, 90, '...')) ?>
                        </p>
                        <div class="small text-primary fw-semibold">Baca Modul &rarr;</div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Paket Tryout Unggulan -->
<section class="container mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
        <div>
            <h2 class="h4 fw-bold mb-1">Paket Simulasi CAT &amp; Latihan Unggulan</h2>
            <p class="text-muted small mb-0">Pilih paket ujian lengkap atau latihan fokus per subtes dengan timer otomatis.</p>
        </div>
        <a href="<?= site_url('tryout') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
            Semua Paket <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-4">
        <?php foreach ($packages as $pkg): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-casn h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-soft-<?= esc($pkg['badge_color']) ?> px-3 py-2 rounded-pill fw-semibold">
                            <?= esc(\App\Models\ExamPackageModel::groupLabel((string) $pkg['exam_group'])) ?>
                        </span>
                        <span class="small text-muted">
                            <i class="bi bi-clock me-1"></i><?= (int) $pkg['duration_minutes'] ?> menit
                        </span>
                    </div>
                    <h3 class="h5 fw-bold mt-1 mb-2"><?= esc($pkg['title']) ?></h3>
                    <p class="small text-muted flex-grow-1 mb-3"><?= esc($pkg['description']) ?></p>
                    <div class="d-flex justify-content-between align-items-center small text-secondary bg-light rounded-3 px-3 py-2 mb-3">
                        <span><i class="bi bi-list-check me-1 text-primary"></i><strong><?= (int) $pkg['question_count'] ?></strong> Soal</span>
                        <span><i class="bi bi-people me-1 text-success"></i><?= (int) $pkg['attempt_count'] ?>x dikerjakan</span>
                    </div>
                    <?php if (session()->get('is_logged_in')): ?>
                        <form action="<?= site_url('tryout/mulai/' . $pkg['slug']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="participant_name" value="<?= esc(session()->get('user_name') ?: 'Peserta CASN') ?>">
                            <button type="submit" class="btn btn-<?= esc($pkg['badge_color'] === 'warning' ? 'warning' : 'primary') ?> w-100 fw-semibold">
                                <i class="bi bi-play-circle me-1"></i>Kerjakan Sekarang
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-primary w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk untuk Kerjakan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Kategori Bank Soal -->
<section class="container mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
        <div>
            <h2 class="h4 fw-bold mb-1">Kategori Materi &amp; Bank Soal</h2>
            <p class="text-muted small mb-0">Langsung pelajari contoh soal, kunci jawaban, bobot skor, dan pembahasan mendalam.</p>
        </div>
        <a href="<?= site_url('bank-soal') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
            Buka Bank Soal <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?= site_url('bank-soal?category=' . urlencode($cat['code'])) ?>" class="text-decoration-none text-dark">
                    <div class="card card-casn stat-card p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 badge-soft-<?= esc($cat['badge_color']) ?> p-3 fs-4">
                                <i class="bi <?= esc($cat['icon']) ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold"><?= esc($cat['short_name']) ?></span>
                                    <span class="badge bg-light text-dark border"><?= (int) $cat['question_count'] ?> soal</span>
                                </div>
                                <div class="small fw-semibold text-secondary mb-1"><?= esc($cat['name']) ?></div>
                                <p class="small text-muted mb-2" style="font-size:0.8rem;">
                                    <?= esc(mb_strimwidth((string) $cat['description'], 0, 105, '...')) ?>
                                </p>
                                <div class="small text-primary fw-semibold">
                                    <?= (int) $cat['topic_count'] ?> sub-materi &bull;
                                    <?php if ($cat['scoring_type'] === 'fixed'): ?>
                                        Skor Benar +5
                                    <?php elseif ($cat['scoring_type'] === 'weighted_4'): ?>
                                        Bobot 1–4
                                    <?php else: ?>
                                        Bobot 1–5
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Referensi & Riwayat Singkat -->
<section class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-casn p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Sumber Referensi Resmi</h2>
                    <a href="<?= site_url('referensi') ?>" class="small fw-semibold text-decoration-none">Lihat semua &rarr;</a>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($references as $ref): ?>
                        <div class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary mb-1"><?= esc($ref['ref_type']) ?></span>
                                    <h3 class="h6 fw-bold mb-1"><?= esc($ref['title']) ?></h3>
                                    <p class="small text-muted mb-0"><?= esc(mb_strimwidth($ref['summary'], 0, 145, '...')) ?></p>
                                </div>
                                <span class="badge bg-light text-dark border"><?= esc($ref['year']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-casn p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-activity text-success me-2"></i>Riwayat &amp; Aktivitas Akun</h2>
                    <a href="<?= site_url(session()->get('is_logged_in') ? 'akun' : 'login') ?>" class="small fw-semibold text-decoration-none">
                        <?= session()->get('is_logged_in') ? 'Dashboard &rarr;' : 'Masuk &rarr;' ?>
                    </a>
                </div>
                <?php if (! session()->get('is_logged_in')): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-person-lock fs-1 d-block mb-2 text-primary opacity-75"></i>
                        <p class="small mb-3">Masuk dengan akun Anda untuk menyimpan riwayat tryout, melihat <em>last login</em>, dan mencatat seluruh aktivitas belajar di database.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm px-3 fw-semibold">Masuk</a>
                            <a href="<?= site_url('register') ?>" class="btn btn-outline-success btn-sm px-3 fw-semibold">Daftar Akun</a>
                        </div>
                    </div>
                <?php elseif (empty($recentAttempts)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-clipboard-data fs-1 d-block mb-2 opacity-50"></i>
                        <p class="small mb-2">Login terakhir: <strong><?= esc(session()->get('user_last_login') ?: '-') ?></strong></p>
                        <p class="small mb-3">Belum ada riwayat pengerjaan simulasi CAT pada akun Anda.</p>
                        <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm">Mulai Simulasi CAT</a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentAttempts as $att): ?>
                            <a href="<?= site_url('tryout/hasil/' . $att['attempt_token']) ?>" class="list-group-item list-group-item-action px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold small"><?= esc($att['participant_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem;"><?= esc($att['package_title']) ?></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-primary"><?= (int) $att['total_score'] ?> / <?= (int) $att['max_possible_score'] ?></div>
                                        <?php if ($att['status'] === 'completed'): ?>
                                            <span class="badge <?= $att['is_passed'] ? 'bg-success' : 'bg-secondary' ?>" style="font-size:0.7rem;">
                                                <?= $att['is_passed'] ? 'MEMENUHI' : 'BELUM LULUS' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark" style="font-size:0.7rem;">BERLANGSUNG</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

