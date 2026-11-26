<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    $siteSettingModel = new \App\Models\SettingModel();
    $uiTheme          = $siteSettingModel->getUiTheme();
    $pageTitleText    = (string) ($title ?? 'CASNEXAM — Simulasi CAT & Latihan Soal CPNS/PPPK');
    $pageMetaDesc     = (string) ($metaDesc ?? 'Platform latihan soal & simulasi CAT CPNS/PPPK standar BKN lengkap dengan pembahasan HOTS, analisis skor, Daily Quiz, dan Rapor PDF.');
    $canonicalUrl     = current_url();
    ?>
    <meta name="theme-color" content="<?= $uiTheme === 'tailadmin' ? '#465fff' : '#0f294a' ?>">
    <meta name="description" content="<?= esc($pageMetaDesc) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CASNEXAM">
    <meta property="og:title" content="<?= esc($pageTitleText) ?>">
    <meta property="og:description" content="<?= esc($pageMetaDesc) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= base_url('assets/icons/casnexam-icon.svg') ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= esc($pageTitleText) ?>">
    <meta name="twitter:description" content="<?= esc($pageMetaDesc) ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/icons/casnexam-icon.svg') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/icons/casnexam-icon.svg') ?>">
    <title><?= esc($pageTitleText) ?></title>
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('casnexam_theme');
                if (!saved) {
                    saved = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-bs-theme', saved === 'dark' ? 'dark' : 'light');
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <?php if ($uiTheme === 'tailadmin'): ?>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php
    $navKeyForMath = (string) ($activeNav ?? '');
    $needsKatex    = ! empty($loadMath) || in_array($navKeyForMath, ['bank_soal', 'tryout', 'daily_quiz', 'analisis', 'materi', 'demo'], true);
    ?>
    <?php if ($needsKatex): ?>
        <link href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="<?= base_url('assets/css/casnexam.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/casnexam.css') ?: '1' ?>" rel="stylesheet">
    <?php if ($uiTheme === 'tailadmin'): ?>
        <script>
            window.tailwind = {
                config: {
                    corePlugins: { preflight: false },
                    darkMode: ['selector', '[data-bs-theme="dark"]'],
                    theme: {
                        extend: {
                            fontFamily: { sans: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'] },
                            colors: { brand: { 500: '#465fff', 600: '#3641f5' } }
                        }
                    }
                }
            };
        </script>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="<?= base_url('assets/css/tailadmin.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/tailadmin.css') ?: '1' ?>" rel="stylesheet">
    <?php endif; ?>
    <?= $this->renderSection('styles') ?>
    <?php if (function_exists('turnstile_needs_script') && turnstile_needs_script()): ?>
        <?= turnstile_script() ?>
    <?php endif; ?>
</head>
<body<?= $uiTheme === 'tailadmin' ? ' class="theme-tailadmin"' : '' ?>>
<?php
$active                = $activeNav ?? '';
$isLoggedIn            = (bool) session()->get('is_logged_in');
$userName              = (string) session()->get('user_name');
$userRole              = (string) session()->get('user_role');
$lastLogin             = (string) session()->get('user_last_login');
$userExpiresAt         = (string) (session()->get('user_expires_at') ?? '');
$userDailyStreak       = (int) (session()->get('user_daily_streak') ?? 0);
$allowSelfRegistration = isset($allowSelfRegistration)
    ? (bool) $allowSelfRegistration
    : $siteSettingModel->isSelfRegistrationEnabled();

$isMaintActive = $siteSettingModel->getValue('maintenance_mode', '0') === '1';
$annEnabled    = $siteSettingModel->getValue('announcement_enabled', '0') === '1';
$annText       = trim($siteSettingModel->getValue('announcement_text', ''));
$annType       = $siteSettingModel->getValue('announcement_type', 'info');
$annLink       = trim($siteSettingModel->getValue('announcement_link', ''));
if (! in_array($annType, ['info', 'success', 'warning', 'danger', 'primary'], true)) {
    $annType = 'info';
}

$expiryRemainingSec = 0;
$showExpiryWarning  = false;
if ($isLoggedIn && $userExpiresAt !== '') {
    $expTs = strtotime($userExpiresAt);
    if ($expTs !== false) {
        $diff = $expTs - time();
        if ($diff > 0 && $diff <= 86400) {
            $expiryRemainingSec = $diff;
            $showExpiryWarning  = true;
        }
    }
}
?>
<?php if ($uiTheme === 'tailadmin'): ?>
    <?php require APPPATH . 'Views/layouts/tailadmin_shell.php'; ?>
<?php else: ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-casn sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-gradient text-white" style="width:36px;height:36px;">
                <i class="bi bi-mortarboard-fill fs-5"></i>
            </span>
            <span>CASN<span class="text-info">EXAM</span></span>
        </a>

        <?php if ($isLoggedIn): ?>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 ms-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'materi' ? 'active' : '' ?>" href="<?= site_url('materi') ?>">
                            <i class="bi bi-book-half me-1"></i>Materi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'bank_soal' ? 'active' : '' ?>" href="<?= site_url('bank-soal') ?>">
                            <i class="bi bi-journal-text me-1"></i>Bank Soal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'tryout' ? 'active' : '' ?>" href="<?= site_url('tryout') ?>">
                            <i class="bi bi-laptop me-1"></i>CAT
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'daily_quiz' ? 'active' : '' ?>" href="<?= site_url('daily-quiz') ?>">
                            <i class="bi bi-fire text-warning me-1"></i>Daily Quiz
                            <?php if ($userDailyStreak > 0): ?>
                                <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size:0.68rem;"><?= $userDailyStreak ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($active, ['analisis', 'leaderboard', 'riwayat'], true) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-graph-up-arrow me-1"></i>Evaluasi
                        </a>
                        <ul class="dropdown-menu shadow border-0 rounded-3 mt-1">
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('analisis') ?>">
                                    <i class="bi bi-graph-up text-primary me-2"></i>Analisis Skor &amp; Kelemahan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('latihan-salah') ?>">
                                    <i class="bi bi-arrow-repeat text-danger me-2"></i>Latih Soal yang Pernah Salah
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('bookmark') ?>">
                                    <i class="bi bi-bookmark-star-fill text-warning me-2"></i>Bookmark Soal Sulit
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('leaderboard') ?>">
                                    <i class="bi bi-trophy-fill text-success me-2"></i>Leaderboard Tryout
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('riwayat') ?>">
                                    <i class="bi bi-clock-history text-secondary me-2"></i>Riwayat Tryout &amp; Rapor PDF
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active === 'referensi' ? 'active' : '' ?>" href="<?= site_url('referensi') ?>">
                            <i class="bi bi-bookmark-star me-1"></i>Kisi-Kisi
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <!-- PWA Install Button (auto-shown when installable) -->
                    <button type="button" id="pwaInstallBtn" class="btn btn-outline-info btn-sm px-2 d-none" title="Pasang CASNEXAM ke Layar Utama HP/Desktop">
                        <i class="bi bi-phone-fill me-1"></i><span class="d-none d-xl-inline">Install</span>
                    </button>

                    <!-- Dark Mode Toggle -->
                    <button type="button" id="themeToggleBtn" class="btn btn-outline-light btn-sm px-2" title="Ganti Mode Terang / Gelap" aria-label="Toggle Dark Mode">
                        <i class="bi bi-moon-stars-fill" id="themeToggleIcon"></i>
                    </button>

                    <?php if ($userRole === 'admin'): ?>
                        <?php
                        // Single batched query for all 3 admin alert badges (instead of 3 round-trips on every page)
                        $pendingHwCount = $pendingOrderCount = $pendingReportCount = 0;
                        try {
                            $alertRow = \Config\Database::connect()->query(
                                "SELECT "
                                . "(SELECT COUNT(*) FROM hardware_change_requests WHERE status = 'pending') AS hw, "
                                . "(SELECT COUNT(*) FROM subscription_orders WHERE status IN ('pending','waiting_verification')) AS ord, "
                                . "(SELECT COUNT(*) FROM question_reports WHERE status = 'pending') AS rep"
                            )->getRowArray();
                            $pendingHwCount     = (int) ($alertRow['hw'] ?? 0);
                            $pendingOrderCount  = (int) ($alertRow['ord'] ?? 0);
                            $pendingReportCount = (int) ($alertRow['rep'] ?? 0);
                        } catch (\Throwable $e) {
                            // Ignore before migrations run
                        }
                        $totalAdminAlerts = $pendingHwCount + $pendingOrderCount + $pendingReportCount;
                        ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle px-3 position-relative <?= in_array($active, ['admin', 'admin_user', 'admin_materi', 'admin_billing', 'admin_tryout', 'admin_sistem', 'admin_report'], true) ? 'active text-dark bg-white' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-shield-lock me-1"></i>Admin
                                <?php if ($totalAdminAlerts > 0): ?>
                                    <span class="badge rounded-pill bg-danger ms-1"><?= $totalAdminAlerts ?></span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li>
                                    <a class="dropdown-item small py-2 d-flex justify-content-between align-items-center" href="<?= site_url('admin/keuangan') ?>">
                                        <span><i class="bi bi-cash-coin text-warning me-2"></i>Keuangan, Invoice &amp; Voucher</span>
                                        <?php if ($pendingOrderCount > 0): ?>
                                            <span class="badge bg-danger ms-2"><?= $pendingOrderCount ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/keuangan?tab=packages') ?>">
                                        <i class="bi bi-calendar-range text-success me-2"></i>Atur Paket &amp; Durasi Hari
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/tryout') ?>">
                                        <i class="bi bi-megaphone-fill text-danger me-2"></i>Kelola Paket &amp; Tryout Akbar
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/soal') ?>">
                                        <i class="bi bi-database-gear text-primary me-2"></i>Kelola Bank Soal
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/soal/import') ?>">
                                        <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>Import Soal Massal (CSV/Excel)
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2 d-flex justify-content-between align-items-center" href="<?= site_url('admin/laporan-soal') ?>">
                                        <span><i class="bi bi-flag-fill text-danger me-2"></i>Moderasi Laporan Soal</span>
                                        <?php if ($pendingReportCount > 0): ?>
                                            <span class="badge bg-danger ms-2"><?= $pendingReportCount ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/materi') ?>">
                                        <i class="bi bi-book-half text-info me-2"></i>Kelola Materi Belajar
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2 d-flex justify-content-between align-items-center" href="<?= site_url('admin/pengguna') ?>">
                                        <span><i class="bi bi-people-fill text-success me-2"></i>Kelola Pengguna &amp; Hardware</span>
                                        <?php if ($pendingHwCount > 0): ?>
                                            <span class="badge bg-danger ms-2"><?= $pendingHwCount ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item small py-2 fw-semibold" href="<?= site_url('admin/sistem') ?>">
                                        <i class="bi bi-database-down text-primary me-2"></i>Backup SQL, Export CSV &amp; Sistem
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small py-2 fw-semibold" href="<?= site_url('admin/sistem#theme-switcher') ?>">
                                        <i class="bi bi-palette2 text-info me-2"></i>Tema: Bootstrap / TailAdmin
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn btn-info btn-sm fw-semibold text-dark dropdown-toggle px-3 d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span><?= esc(mb_strimwidth($userName, 0, 16, '...')) ?></span>
                            <?php if ($showExpiryWarning): ?>
                                <span class="badge bg-danger text-white ms-1" style="font-size:0.65rem;" title="Masa aktif kurang dari 24 jam">&lt;24j</span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="min-width: 245px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small"><?= esc($userName) ?></span>
                                    <span class="badge <?= $userRole === 'admin' ? 'bg-warning text-dark' : 'bg-primary-subtle text-primary' ?>" style="font-size:0.68rem;">
                                        <?= esc(strtoupper($userRole)) ?>
                                    </span>
                                </div>
                                <div class="text-muted mt-1" style="font-size:0.74rem;">
                                    <i class="bi bi-clock me-1"></i>Login: <?= esc($lastLogin ?: '-') ?>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('akun') ?>">
                                    <i class="bi bi-activity text-primary me-2"></i>Dashboard &amp; Log Aktivitas
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('analisis') ?>">
                                    <i class="bi bi-graph-up-arrow text-info me-2"></i>Analisis Skor &amp; Kelemahan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('langganan') ?>">
                                    <i class="bi bi-receipt-cutoff text-success me-2"></i>Langganan &amp; Invoice Saya
                                </a>
                            </li>
                            <?php if ((new \App\Models\VoucherModel())->hasAssignedVouchers((int) session()->get('user_id'))): ?>
                                <li>
                                    <a class="dropdown-item small py-2 fw-semibold text-primary" href="<?= site_url('voucher-saya') ?>">
                                        <i class="bi bi-ticket-perforated-fill text-warning me-2"></i>Voucher Mitra &amp; Komisi
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('referral') ?>">
                                    <i class="bi bi-gift-fill text-danger me-2"></i>Ajak Teman (Bonus Hari)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= site_url('riwayat') ?>">
                                    <i class="bi bi-trophy text-warning me-2"></i>Riwayat Tryout Saya
                                </a>
                            </li>
                            <?php if ($userRole === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item small py-2" href="<?= site_url('admin/sistem') ?>">
                                        <i class="bi bi-database-down text-primary me-2"></i>Backup DB &amp; Export CSV
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item small py-2 text-danger fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="<?= site_url('demo-tryout') ?>" class="btn btn-warning btn-sm fw-semibold text-dark px-3 d-none d-sm-inline-flex align-items-center">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Demo Gratis
                </a>
                <button type="button" id="pwaInstallBtn" class="btn btn-outline-info btn-sm px-2 d-none" title="Pasang Aplikasi">
                    <i class="bi bi-phone-fill"></i>
                </button>
                <button type="button" id="themeToggleBtn" class="btn btn-outline-light btn-sm px-2" title="Ganti Mode Terang / Gelap" aria-label="Toggle Dark Mode">
                    <i class="bi bi-moon-stars-fill" id="themeToggleIcon"></i>
                </button>
                <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-sm px-3 <?= $active === 'login' ? 'active text-dark bg-white' : '' ?>">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </a>
                <?php if ($allowSelfRegistration): ?>
                    <a href="<?= site_url('register') ?>" class="btn btn-info btn-sm fw-semibold text-dark px-3">
                        <i class="bi bi-person-plus me-1"></i>Daftar
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</nav>

<?php if ($isMaintActive && $userRole === 'admin'): ?>
<div class="bg-danger text-white py-1 px-3 small text-center">
    <i class="bi bi-cone-striped me-1"></i>
    <strong>MODE PEMELIHARAAN SEDANG AKTIF</strong> — Pengunjung non-Admin melihat halaman Maintenance 503.
    <a href="<?= site_url('admin/sistem') ?>" class="text-warning fw-bold ms-2">Matikan di Admin Sistem &rarr;</a>
</div>
<?php endif; ?>

<?php if ($annEnabled && $annText !== ''): ?>
<div class="bg-<?= esc($annType) ?> <?= in_array($annType, ['warning', 'info'], true) ? 'text-dark' : 'text-white' ?> py-2 px-3 small shadow-sm">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-2 text-center">
        <span><i class="bi bi-megaphone-fill me-1"></i><?= esc($annText) ?></span>
        <?php if ($annLink !== ''): ?>
            <a href="<?= esc(str_starts_with($annLink, '/') ? site_url(ltrim($annLink, '/')) : $annLink) ?>"
               class="btn btn-sm py-0 px-2 fw-bold <?= in_array($annType, ['warning', 'info'], true) ? 'btn-dark' : 'btn-light text-dark' ?>">
                Lihat &rarr;
            </a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php if ($showExpiryWarning): ?>
<div class="expiry-banner-casn py-2 px-3 shadow-sm">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-alarm-fill fs-5"></i>
            <span>
                <strong>Pengingat Masa Aktif!</strong> Akun Anda akan kedaluwarsa dalam
                <span id="navExpiryCountdown" class="badge bg-dark text-warning font-monospace fs-6 mx-1" data-seconds="<?= (int) $expiryRemainingSec ?>">--:--:--</span>
                (berakhir <?= esc(date('d M Y H:i', strtotime($userExpiresAt))) ?> WIB).
            </span>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('langganan') ?>" class="btn btn-warning btn-sm text-dark fw-bold py-1 px-3">
                <i class="bi bi-lightning-charge-fill me-1"></i>Perpanjang Sekarang
            </a>
            <a href="<?= site_url('akun') ?>" class="btn btn-outline-light btn-sm py-1 px-2">Detail</a>
        </div>
    </div>
</div>
<?php endif; ?>

<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('info')): ?>
        <div class="container mt-3">
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i><?= esc(session()->getFlashdata('info')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<?php if (empty($hideFooter) && $isLoggedIn): ?>
<footer class="footer-casn py-4 mt-5">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <div class="fw-bold text-white fs-5 mb-1">
                    <i class="bi bi-mortarboard-fill text-info me-2"></i>CASNEXAM
                </div>
                <p class="small mb-0">
                    Portal Latihan Soal &amp; Simulasi CAT CPNS/PPPK berbasis CodeIgniter 4 &amp; Bootstrap 5.
                    Selaras dengan kisi-kisi resmi KepmenPANRB No. 321/2024, KepmenPANRB No. 347/2024, dan UU No. 20/2023 tentang ASN.
                </p>
            </div>
            <div class="col-md-6 text-md-end small">
                <div class="d-flex flex-wrap gap-3 justify-content-md-end mb-1">
                    <a href="<?= site_url('bank-soal') ?>" class="text-decoration-none text-white-50">Bank Soal</a>
                    <a href="<?= site_url('tryout') ?>" class="text-decoration-none text-white-50">Simulasi CAT</a>
                    <a href="<?= site_url('daily-quiz') ?>" class="text-decoration-none text-white-50">Daily Quiz</a>
                    <a href="<?= site_url('analisis') ?>" class="text-decoration-none text-white-50">Analisis</a>
                    <a href="<?= site_url('leaderboard') ?>" class="text-decoration-none text-white-50">Leaderboard</a>
                </div>
                <div class="d-flex flex-wrap gap-3 justify-content-md-end mb-1" style="font-size:0.78rem;">
                    <a href="<?= site_url('faq') ?>" class="text-decoration-none text-white-50">FAQ</a>
                    <a href="<?= site_url('syarat-ketentuan') ?>" class="text-decoration-none text-white-50">Syarat &amp; Ketentuan</a>
                    <a href="<?= site_url('kebijakan-privasi') ?>" class="text-decoration-none text-white-50">Kebijakan Privasi</a>
                    <a href="<?= site_url('kebijakan-refund') ?>" class="text-decoration-none text-white-50">Kebijakan Refund</a>
                </div>
                <span class="text-white-50">&copy; <?= date('Y') ?> CASNEXAM • Latihan Mandiri Calon ASN Indonesia</span>
            </div>
        </div>
    </div>
</footer>
<?php elseif (empty($hideFooter)): ?>
<footer class="footer-casn py-3 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <span class="text-white-50">&copy; <?= date('Y') ?> <strong>CASNEXAM</strong> • Simulasi CAT CPNS &amp; PPPK</span>
        <div class="d-flex flex-wrap gap-3">
            <a href="<?= site_url('faq') ?>" class="text-decoration-none text-white-50">FAQ</a>
            <a href="<?= site_url('syarat-ketentuan') ?>" class="text-decoration-none text-white-50">Syarat &amp; Ketentuan</a>
            <a href="<?= site_url('kebijakan-privasi') ?>" class="text-decoration-none text-white-50">Kebijakan Privasi</a>
            <a href="<?= site_url('kebijakan-refund') ?>" class="text-decoration-none text-white-50">Kebijakan Refund</a>
        </div>
    </div>
</footer>
<?php endif; ?>
<?php endif; ?>

<?php if ($isLoggedIn): ?>
<!-- Global Modal Laporkan Soal (Typo / Kunci Diragukan) -->
<div class="modal fade" id="reportQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-flag-fill me-2"></i>Laporkan Kendala Soal <code id="rqCodeLabel">-</code>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="reportQuestionForm">
                <input type="hidden" id="rqQuestionId" value="">
                <div class="modal-body small">
                    <div id="rqAlertBox" class="alert d-none py-2 px-3 small"></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Kendala *</label>
                        <select id="rqType" class="form-select form-select-sm" required>
                            <option value="typo">Typo / Kesalahan Penulisan</option>
                            <option value="wrong_key">Kunci Jawaban / Bobot Diragukan</option>
                            <option value="unclear">Soal Tidak Jelas / Gambar Rusak</option>
                            <option value="outdated">Regulasi / Materi Sudah Berubah</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Penjelasan Singkat *</label>
                        <textarea id="rqDesc" rows="3" class="form-control form-control-sm" required placeholder="Jelaskan bagian mana yang keliru atau perlu diperbaiki (min. 8 karakter)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="rqSubmitBtn" class="btn btn-danger btn-sm fw-semibold px-3">
                        <i class="bi bi-send me-1"></i>Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (! empty($needsKatex)): ?>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js"
        onload="if(window.renderMathInElement){renderMathInElement(document.body,{delimiters:[{left:'$$',right:'$$',display:true},{left:'$',right:'$',display:false},{left:'\\(',right:'\\)',display:false}],throwOnError:false});}"></script>
<?php endif; ?>
<script>
(() => {
    // Register PWA Service Worker & Install Prompt
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('<?= base_url('sw.js') ?>').catch(() => {});
    }
    let deferredPrompt = null;
    const installBtn = document.getElementById('pwaInstallBtn');
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (installBtn) installBtn.classList.remove('d-none');
    });
    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            installBtn.classList.add('d-none');
        });
    }

    // Global Report Question Modal Handler
    const rqModalEl = document.getElementById('reportQuestionModal');
    if (rqModalEl) {
        let rqCsrfName = '<?= csrf_token() ?>';
        let rqCsrfHash = '<?= csrf_hash() ?>';
        const rqModal  = new bootstrap.Modal(rqModalEl);
        const rqAlert  = document.getElementById('rqAlertBox');
        const rqForm   = document.getElementById('reportQuestionForm');

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.report-question-btn');
            if (!btn) return;
            document.getElementById('rqQuestionId').value = btn.dataset.qid || '';
            document.getElementById('rqCodeLabel').textContent = btn.dataset.qcode || ('#' + (btn.dataset.qid || ''));
            document.getElementById('rqDesc').value = '';
            rqAlert.classList.add('d-none');
            rqModal.show();
        });

        rqForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('rqSubmitBtn');
            submitBtn.disabled = true;
            const body = {
                question_id: parseInt(document.getElementById('rqQuestionId').value || '0', 10),
                report_type: document.getElementById('rqType').value,
                description: document.getElementById('rqDesc').value
            };
            body[rqCsrfName] = rqCsrfHash;
            try {
                const res = await fetch('<?= site_url('lapor-soal') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': rqCsrfHash },
                    body: JSON.stringify(body)
                });
                const d = await res.json();
                if (d.csrf_hash) rqCsrfHash = d.csrf_hash;
                rqAlert.classList.remove('d-none', 'alert-success', 'alert-danger');
                rqAlert.classList.add(d.ok ? 'alert-success' : 'alert-danger');
                rqAlert.textContent = d.message || (d.ok ? 'Laporan terkirim!' : 'Gagal mengirim laporan.');
                if (d.ok) {
                    setTimeout(() => rqModal.hide(), 1400);
                }
            } catch (_) {
                rqAlert.classList.remove('d-none', 'alert-success');
                rqAlert.classList.add('alert-danger');
                rqAlert.textContent = 'Terjadi kesalahan jaringan. Coba lagi.';
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    // Dark Mode Toggle
    const btn  = document.getElementById('themeToggleBtn');
    const icon = document.getElementById('themeToggleIcon');
    function syncThemeIcon() {
        const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        if (icon) {
            icon.className = current === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
        }
    }
    syncThemeIcon();
    if (btn) {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('casnexam_theme', next); } catch (_) {}
            syncThemeIcon();
            window.dispatchEvent(new CustomEvent('casnexam:themechange', { detail: { theme: next } }));
        });
    }

    // Live <24h Expiry Countdown
    const expEl = document.getElementById('navExpiryCountdown');
    if (expEl) {
        let sec = parseInt(expEl.dataset.seconds || '0', 10);
        function renderExp() {
            if (sec <= 0) {
                expEl.textContent = '00:00:00';
                return;
            }
            const h = Math.floor(sec / 3600);
            const m = Math.floor((sec % 3600) / 60);
            const s = sec % 60;
            expEl.textContent = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            sec--;
        }
        renderExp();
        setInterval(renderExp, 1000);
    }
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
