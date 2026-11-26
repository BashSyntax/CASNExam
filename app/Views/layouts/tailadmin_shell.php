<?php
/**
 * TailAdmin v2 (Tailwind CSS) Shell Layout
 * Rendered cleanly from layouts/main.php when ui_theme === 'tailadmin'.
 * Receives all layout variables from layouts/main.php scope.
 */
$showSidebar = $isLoggedIn && ! ($active === 'tryout' && ! empty($hideFooter));
$hasPartnerVouchers = $isLoggedIn
    ? (new \App\Models\VoucherModel())->hasAssignedVouchers((int) session()->get('user_id'))
    : false;

$pendingHwCount = $pendingOrderCount = $pendingReportCount = $totalAdminAlerts = 0;
if ($isLoggedIn && $userRole === 'admin') {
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
        $totalAdminAlerts   = $pendingHwCount + $pendingOrderCount + $pendingReportCount;
    } catch (\Throwable $e) {
        // Ignore before migrations
    }
}

$curPath = trim((string) service('uri')->getPath(), '/');
$userInitials = strtoupper(mb_substr(trim($userName ?: 'U'), 0, 2));
?>
<div class="ta-shell">
    <?php if ($showSidebar): ?>
        <div id="taMobileBackdrop" class="ta-backdrop"></div>
        <aside id="taSidebar" class="ta-sidebar" aria-label="TailAdmin Navigation">
            <div class="ta-sidebar-brand">
                <a href="<?= site_url('/') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm flex-shrink-0"
                          style="width:36px;height:36px;background:linear-gradient(135deg,#465fff,#3641f5);">
                        <i class="bi bi-mortarboard-fill fs-5"></i>
                    </span>
                    <span class="ta-brand-text fw-bold fs-5 tracking-tight" style="color:inherit;">
                        CASN<span style="color:#465fff;">EXAM</span>
                    </span>
                </a>
                <button type="button" id="taMobileCloseBtn" class="ta-icon-btn d-lg-none" aria-label="Tutup Menu" style="width:34px;height:34px;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="ta-sidebar-scroll">
                <div class="ta-nav-group-label">Menu Utama</div>
                <a href="<?= site_url('/') ?>" class="ta-nav-link <?= $active === 'home' ? 'active' : '' ?>" title="Beranda">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="ta-nav-text">Beranda</span>
                </a>
                <a href="<?= site_url('materi') ?>" class="ta-nav-link <?= $active === 'materi' ? 'active' : '' ?>" title="Materi Belajar">
                    <i class="bi bi-book-half"></i>
                    <span class="ta-nav-text">Materi Belajar</span>
                </a>
                <a href="<?= site_url('bank-soal') ?>" class="ta-nav-link <?= $active === 'bank_soal' ? 'active' : '' ?>" title="Bank Soal">
                    <i class="bi bi-journal-text"></i>
                    <span class="ta-nav-text">Bank Soal</span>
                </a>
                <a href="<?= site_url('tryout') ?>" class="ta-nav-link <?= $active === 'tryout' ? 'active' : '' ?>" title="Simulasi CAT">
                    <i class="bi bi-laptop"></i>
                    <span class="ta-nav-text">Simulasi CAT</span>
                </a>
                <a href="<?= site_url('tryout?group=PAKET_LENGKAP') ?>" class="ta-nav-link <?= str_contains((string) current_url(true), 'PAKET_LENGKAP') ? 'active' : '' ?>" title="Paket Lengkap">
                    <i class="bi bi-stars"></i>
                    <span class="ta-nav-text">Paket Lengkap</span>
                    <span class="ta-nav-badge badge bg-success-subtle text-success rounded-pill" style="font-size:0.68rem;">10</span>
                </a>
                <a href="<?= site_url('daily-quiz') ?>" class="ta-nav-link <?= $active === 'daily_quiz' ? 'active' : '' ?>" title="Daily Quiz">
                    <i class="bi bi-fire text-warning"></i>
                    <span class="ta-nav-text">Daily Quiz</span>
                    <?php if ($userDailyStreak > 0): ?>
                        <span class="ta-nav-badge badge rounded-pill bg-warning text-dark" style="font-size:0.68rem;"><?= $userDailyStreak ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= site_url('referensi') ?>" class="ta-nav-link <?= $active === 'referensi' ? 'active' : '' ?>" title="Kisi-Kisi">
                    <i class="bi bi-bookmark-star"></i>
                    <span class="ta-nav-text">Kisi-Kisi Resmi</span>
                </a>

                <div class="ta-nav-group-label mt-2">Evaluasi &amp; Akun</div>
                <a href="<?= site_url('analisis') ?>" class="ta-nav-link <?= $curPath === 'analisis' ? 'active' : '' ?>" title="Analisis Skor">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span class="ta-nav-text">Analisis Skor</span>
                </a>
                <a href="<?= site_url('latihan-salah') ?>" class="ta-nav-link <?= $curPath === 'latihan-salah' ? 'active' : '' ?>" title="Latih Soal Salah">
                    <i class="bi bi-arrow-repeat"></i>
                    <span class="ta-nav-text">Latih Soal Salah</span>
                </a>
                <a href="<?= site_url('bookmark') ?>" class="ta-nav-link <?= $curPath === 'bookmark' ? 'active' : '' ?>" title="Bookmark Soal">
                    <i class="bi bi-bookmark-heart"></i>
                    <span class="ta-nav-text">Bookmark Soal</span>
                </a>
                <a href="<?= site_url('leaderboard') ?>" class="ta-nav-link <?= str_starts_with($curPath, 'leaderboard') ? 'active' : '' ?>" title="Leaderboard">
                    <i class="bi bi-trophy"></i>
                    <span class="ta-nav-text">Leaderboard</span>
                </a>
                <a href="<?= site_url('riwayat') ?>" class="ta-nav-link <?= $active === 'riwayat' ? 'active' : '' ?>" title="Riwayat & Rapor">
                    <i class="bi bi-clock-history"></i>
                    <span class="ta-nav-text">Riwayat &amp; Rapor</span>
                </a>
                <a href="<?= site_url('langganan') ?>" class="ta-nav-link <?= $active === 'langganan' ? 'active' : '' ?>" title="Langganan & Invoice">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span class="ta-nav-text">Langganan</span>
                </a>
                <a href="<?= site_url('referral') ?>" class="ta-nav-link <?= $active === 'referral' ? 'active' : '' ?>" title="Program Referral">
                    <i class="bi bi-gift"></i>
                    <span class="ta-nav-text">Referral</span>
                </a>
                <?php if ($hasPartnerVouchers): ?>
                    <a href="<?= site_url('voucher-saya') ?>" class="ta-nav-link <?= $active === 'partner_voucher' ? 'active' : '' ?>" title="Voucher Mitra & Komisi">
                        <i class="bi bi-ticket-perforated-fill text-warning"></i>
                        <span class="ta-nav-text">Voucher Mitra</span>
                    </a>
                <?php endif; ?>
                <a href="<?= site_url('akun') ?>" class="ta-nav-link <?= $active === 'akun' ? 'active' : '' ?>" title="Dashboard Akun">
                    <i class="bi bi-person-badge"></i>
                    <span class="ta-nav-text">Akun &amp; Log</span>
                </a>

                <?php if ($userRole === 'admin'): ?>
                    <div class="ta-nav-group-label mt-2">Administrator</div>
                    <a href="<?= site_url('admin/keuangan') ?>" class="ta-nav-link <?= $active === 'admin_billing' ? 'active' : '' ?>" title="Keuangan & Voucher">
                        <i class="bi bi-cash-coin"></i>
                        <span class="ta-nav-text">Keuangan &amp; Voucher</span>
                        <?php if ($pendingOrderCount > 0): ?>
                            <span class="ta-nav-badge badge rounded-pill bg-danger"><?= $pendingOrderCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('admin/tryout') ?>" class="ta-nav-link <?= $active === 'admin_tryout' ? 'active' : '' ?>" title="Kelola Tryout">
                        <i class="bi bi-megaphone"></i>
                        <span class="ta-nav-text">Kelola Tryout</span>
                    </a>
                    <a href="<?= site_url('admin/soal') ?>" class="ta-nav-link <?= $active === 'admin' && str_starts_with($curPath, 'admin/soal') ? 'active' : '' ?>" title="Kelola Bank Soal">
                        <i class="bi bi-database-gear"></i>
                        <span class="ta-nav-text">Kelola Soal</span>
                    </a>
                    <a href="<?= site_url('admin/laporan-soal') ?>" class="ta-nav-link <?= $active === 'admin_report' ? 'active' : '' ?>" title="Laporan Soal">
                        <i class="bi bi-flag"></i>
                        <span class="ta-nav-text">Laporan Soal</span>
                        <?php if ($pendingReportCount > 0): ?>
                            <span class="ta-nav-badge badge rounded-pill bg-danger"><?= $pendingReportCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('admin/materi') ?>" class="ta-nav-link <?= $active === 'admin_materi' ? 'active' : '' ?>" title="Kelola Materi">
                        <i class="bi bi-journal-bookmark"></i>
                        <span class="ta-nav-text">Kelola Materi</span>
                    </a>
                    <a href="<?= site_url('admin/pengguna') ?>" class="ta-nav-link <?= $active === 'admin_user' ? 'active' : '' ?>" title="Pengguna & Hardware">
                        <i class="bi bi-people"></i>
                        <span class="ta-nav-text">Pengguna &amp; HW</span>
                        <?php if ($pendingHwCount > 0): ?>
                            <span class="ta-nav-badge badge rounded-pill bg-danger"><?= $pendingHwCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('admin/sistem') ?>" class="ta-nav-link <?= $active === 'admin_sistem' ? 'active' : '' ?>" title="Sistem & Tampilan">
                        <i class="bi bi-sliders2"></i>
                        <span class="ta-nav-text">Sistem &amp; Tema</span>
                    </a>
                <?php endif; ?>

                <div class="ta-sidebar-card mt-4 p-3 rounded-4 border bg-light small">
                    <div class="fw-bold mb-1" style="font-size:0.78rem;">
                        <i class="bi bi-shield-check text-primary me-1"></i>Masa Aktif Akun
                    </div>
                    <div class="text-muted mb-2" style="font-size:0.72rem;">
                        <?= ! empty($userExpiresAt) ? 'Aktif s.d. ' . esc(date('d M Y', strtotime($userExpiresAt))) : 'Akses Unlimited' ?>
                    </div>
                    <a href="<?= site_url('langganan') ?>" class="btn btn-primary btn-sm w-100 fw-semibold" style="font-size:0.74rem;">
                        Perpanjang Akses
                    </a>
                </div>
            </div>
        </aside>
    <?php endif; ?>

    <div class="ta-main-wrap <?= $showSidebar ? '' : 'ta-no-sidebar' ?>">
        <!-- Sticky TailAdmin Topbar -->
        <header class="ta-topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <?php if ($showSidebar): ?>
                    <button type="button" id="taSidebarToggle" class="ta-icon-btn" title="Buka / Perkecil Sidebar" aria-label="Toggle Sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                <?php else: ?>
                    <a href="<?= site_url('/') ?>" class="d-flex align-items-center gap-2 text-decoration-none me-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                              style="width:34px;height:34px;background:linear-gradient(135deg,#465fff,#3641f5);">
                            <i class="bi bi-mortarboard-fill"></i>
                        </span>
                        <span class="fw-bold fs-5" style="color:inherit;">CASN<span style="color:#465fff;">EXAM</span></span>
                    </a>
                <?php endif; ?>

                <div class="d-none d-md-flex align-items-center gap-2 small text-muted text-truncate">
                    <span class="text-truncate fw-medium"><?= esc(mb_strimwidth($pageTitleText, 0, 56, '...')) ?></span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" id="pwaInstallBtn" class="ta-icon-btn d-none" title="Pasang Aplikasi CASNEXAM">
                    <i class="bi bi-phone-fill text-primary"></i>
                </button>

                <button type="button" id="themeToggleBtn" class="ta-icon-btn" title="Ganti Mode Terang / Gelap" aria-label="Toggle Dark Mode">
                    <i class="bi bi-moon-stars-fill" id="themeToggleIcon"></i>
                </button>

                <?php if ($isLoggedIn): ?>
                    <?php if ($userRole === 'admin' && $totalAdminAlerts > 0): ?>
                        <a href="<?= site_url($pendingOrderCount > 0 ? 'admin/keuangan' : ($pendingHwCount > 0 ? 'admin/pengguna' : 'admin/laporan-soal')) ?>"
                           class="ta-icon-btn position-relative text-decoration-none" title="Notifikasi Admin Menunggu">
                            <i class="bi bi-bell-fill text-warning"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.62rem;">
                                <?= $totalAdminAlerts ?>
                            </span>
                        </a>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill py-1 ps-1 pe-3 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold"
                                  style="width:30px;height:30px;font-size:0.75rem;background:linear-gradient(135deg,#465fff,#3641f5);">
                                <?= esc($userInitials) ?>
                            </span>
                            <span class="d-none d-sm-inline small fw-semibold"><?= esc(mb_strimwidth($userName, 0, 15, '...')) ?></span>
                            <?php if ($showExpiryWarning): ?>
                                <span class="badge bg-danger text-white" style="font-size:0.62rem;">&lt;24j</span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2" style="min-width: 245px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small"><?= esc($userName) ?></span>
                                    <span class="badge <?= $userRole === 'admin' ? 'bg-warning text-dark' : 'badge-soft-primary' ?>" style="font-size:0.68rem;">
                                        <?= esc(strtoupper($userRole)) ?>
                                    </span>
                                </div>
                                <div class="text-muted mt-1" style="font-size:0.74rem;">
                                    <i class="bi bi-clock me-1"></i>Login: <?= esc($lastLogin ?: '-') ?>
                                </div>
                            </li>
                            <li><a class="dropdown-item small py-2" href="<?= site_url('akun') ?>"><i class="bi bi-person-badge text-primary me-2"></i>Dashboard Akun &amp; Log</a></li>
                            <li><a class="dropdown-item small py-2" href="<?= site_url('langganan') ?>"><i class="bi bi-receipt-cutoff text-success me-2"></i>Langganan &amp; Invoice</a></li>
                            <li><a class="dropdown-item small py-2" href="<?= site_url('referral') ?>"><i class="bi bi-gift text-danger me-2"></i>Program Referral</a></li>
                            <?php if ($hasPartnerVouchers): ?>
                                <li><a class="dropdown-item small py-2 fw-semibold text-primary" href="<?= site_url('voucher-saya') ?>"><i class="bi bi-ticket-perforated-fill text-warning me-2"></i>Voucher Mitra &amp; Komisi</a></li>
                            <?php endif; ?>
                            <?php if ($userRole === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item small py-2 fw-semibold" href="<?= site_url('admin/sistem#theme-switcher') ?>"><i class="bi bi-palette2 text-primary me-2"></i>Ganti Tema (Bootstrap / TailAdmin)</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li class="px-2 pb-1">
                                <form method="post" action="<?= site_url('logout') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item small py-2 text-danger rounded-3 fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= site_url('demo-tryout') ?>" class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex align-items-center fw-semibold">
                        Demo Gratis
                    </a>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-primary btn-sm fw-semibold px-3">Masuk</a>
                    <?php if ($allowSelfRegistration): ?>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm fw-semibold px-3">Daftar</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </header>

        <?php if ($isMaintActive && $userRole === 'admin'): ?>
            <div class="bg-danger text-white py-1 px-3 small text-center">
                <i class="bi bi-cone-striped me-1"></i>
                <strong>MODE PEMELIHARAAN AKTIF</strong> — Pengunjung non-Admin melihat halaman Maintenance 503.
                <a href="<?= site_url('admin/sistem') ?>" class="text-warning fw-bold ms-2">Matikan di Admin Sistem &rarr;</a>
            </div>
        <?php endif; ?>

        <?php if ($annEnabled && $annText !== ''): ?>
            <div class="bg-<?= esc($annType) ?> <?= in_array($annType, ['warning', 'info'], true) ? 'text-dark' : 'text-white' ?> py-2 px-3 small">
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
            <div class="expiry-banner-casn py-2 px-3">
                <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-alarm-fill fs-5"></i>
                        <span>
                            <strong>Pengingat Masa Aktif!</strong> Akun berakhir dalam
                            <span id="navExpiryCountdown" class="badge bg-dark text-warning font-monospace fs-6 mx-1" data-seconds="<?= (int) $expiryRemainingSec ?>">--:--:--</span>
                            (<?= esc(date('d M Y H:i', strtotime($userExpiresAt))) ?> WIB).
                        </span>
                    </div>
                    <a href="<?= site_url('langganan') ?>" class="btn btn-warning btn-sm text-dark fw-bold py-1 px-3">
                        <i class="bi bi-lightning-charge-fill me-1"></i>Perpanjang Sekarang
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <main class="flex-grow-1">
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

        <?php if (empty($hideFooter)): ?>
            <footer class="footer-casn py-3 mt-4">
                <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <span>&copy; <?= date('Y') ?> <strong>CASNEXAM</strong> • Simulasi CAT CPNS &amp; PPPK</span>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= site_url('faq') ?>" class="text-decoration-none">FAQ</a>
                        <a href="<?= site_url('syarat-ketentuan') ?>" class="text-decoration-none">Syarat &amp; Ketentuan</a>
                        <a href="<?= site_url('kebijakan-privasi') ?>" class="text-decoration-none">Kebijakan Privasi</a>
                        <a href="<?= site_url('kebijakan-refund') ?>" class="text-decoration-none">Kebijakan Refund</a>
                    </div>
                </div>
            </footer>
        <?php endif; ?>
    </div>
</div>
<script>
(() => {
    const toggleBtn = document.getElementById('taSidebarToggle');
    const closeBtn  = document.getElementById('taMobileCloseBtn');
    const backdrop  = document.getElementById('taMobileBackdrop');

    try {
        if (window.innerWidth >= 992 && localStorage.getItem('casnexam_ta_collapsed') === '1') {
            document.body.classList.add('ta-sidebar-collapsed');
        }
    } catch (_) {}

    function closeMobile() {
        document.body.classList.remove('ta-mobile-open');
        backdrop?.classList.remove('show');
    }

    toggleBtn?.addEventListener('click', () => {
        if (window.innerWidth < 992) {
            const open = document.body.classList.toggle('ta-mobile-open');
            backdrop?.classList.toggle('show', open);
        } else {
            const collapsed = document.body.classList.toggle('ta-sidebar-collapsed');
            try { localStorage.setItem('casnexam_ta_collapsed', collapsed ? '1' : '0'); } catch (_) {}
        }
    });

    closeBtn?.addEventListener('click', closeMobile);
    backdrop?.addEventListener('click', closeMobile);
})();
</script>

