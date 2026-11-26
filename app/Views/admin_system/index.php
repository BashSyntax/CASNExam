<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge bg-dark fw-semibold mb-1">Production Hardening &amp; Maintenance</span>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-database-down text-primary me-2"></i>Backup Database SQL, Export CSV &amp; Sistem</h1>
            <p class="text-muted small mb-0">Siapkan aplikasi sebelum online/hosting, unduh backup SQL penuh 1-klik, dan ekspor data peserta maupun log aktivitas.</p>
        </div>
        <span class="badge <?= $envMode === 'production' ? 'bg-success' : 'bg-warning text-dark' ?> fs-6 px-3 py-2">
            <i class="bi <?= $envMode === 'production' ? 'bi-shield-check' : 'bi-tools' ?> me-1"></i>
            MODE: <?= esc(strtoupper($envMode)) ?>
        </span>
    </div>

    <!-- Pemilih Tema Tampilan: Bootstrap 5 Classic vs TailAdmin (Tailwind CSS) -->
    <?php $activeUiTheme = $uiTheme ?? 'bootstrap'; ?>
    <div id="theme-switcher" class="card card-casn p-4 mb-4 border-start border-4 border-primary">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-palette2 text-primary me-2"></i>Pengaturan Tema Tampilan (Bootstrap 5 vs TailAdmin Tailwind)
                </h2>
                <p class="small text-muted mb-0">
                    Pilih gaya antarmuka aplikasi secara global untuk seluruh peserta dan admin. Seluruh fitur (Simulasi CAT, Bank Soal, Chart, KaTeX, dan Dark Mode) tetap berjalan normal di kedua tema.
                </p>
            </div>
            <span class="badge <?= $activeUiTheme === 'tailadmin' ? 'bg-primary' : 'bg-dark' ?> px-3 py-2">
                <i class="bi <?= $activeUiTheme === 'tailadmin' ? 'bi-layout-sidebar-inset' : 'bi-window-desktop' ?> me-1"></i>
                Aktif: <?= $activeUiTheme === 'tailadmin' ? 'TailAdmin (Tailwind CSS)' : 'Bootstrap 5 Classic' ?>
            </span>
        </div>

        <form method="post" action="<?= site_url('admin/sistem/tampilan') ?>">
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
                <!-- Option 1: Bootstrap 5 Classic -->
                <div class="col-md-6">
                    <label class="d-block h-100 cursor-pointer" style="cursor:pointer;">
                        <input type="radio" name="ui_theme" value="bootstrap" class="d-none theme-radio-input" <?= $activeUiTheme === 'bootstrap' ? 'checked' : '' ?>>
                        <div class="theme-option-card p-3 rounded-4 border h-100 <?= $activeUiTheme === 'bootstrap' ? 'border-primary border-2 bg-primary-subtle bg-opacity-10 shadow-sm' : 'bg-light' ?>" style="transition:all .18s ease;">
                            <!-- Mini Wireframe Preview: Bootstrap Top Navbar -->
                            <div class="rounded-3 overflow-hidden border mb-3 bg-white" style="height:108px;">
                                <div class="d-flex align-items-center justify-content-between px-2 py-1" style="background:linear-gradient(90deg,#0f294a,#1a3d6b);height:24px;">
                                    <span class="d-inline-block rounded-1" style="width:46px;height:8px;background:#38bdf8;"></span>
                                    <div class="d-flex gap-1">
                                        <span class="d-inline-block rounded-1 bg-white opacity-50" style="width:20px;height:6px;"></span>
                                        <span class="d-inline-block rounded-1 bg-white opacity-50" style="width:20px;height:6px;"></span>
                                        <span class="d-inline-block rounded-1 bg-info" style="width:18px;height:8px;"></span>
                                    </div>
                                </div>
                                <div class="p-2" style="background:#f5f7fb;height:84px;">
                                    <div class="rounded-2 mb-2 border" style="height:26px;background:#eef3ff;border-color:#dbe5ff !important;"></div>
                                    <div class="row g-1">
                                        <div class="col-4"><div class="rounded-2 bg-white border" style="height:32px;"></div></div>
                                        <div class="col-4"><div class="rounded-2 bg-white border" style="height:32px;"></div></div>
                                        <div class="col-4"><div class="rounded-2 bg-white border" style="height:32px;"></div></div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"><i class="bi bi-bootstrap-fill text-primary me-1"></i>Bootstrap 5 Classic</span>
                                <?php if ($activeUiTheme === 'bootstrap'): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Dipakai</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary">Top Navbar</span>
                                <?php endif; ?>
                            </div>
                            <p class="small text-muted mb-0">
                                Tampilan klasik CASNEXAM dengan bilah navigasi biru tua (navy) di bagian atas, area konten lebar penuh, dan nuansa portal resmi BKN/ASN.
                            </p>
                        </div>
                    </label>
                </div>

                <!-- Option 2: TailAdmin (Tailwind CSS) -->
                <div class="col-md-6">
                    <label class="d-block h-100 cursor-pointer" style="cursor:pointer;">
                        <input type="radio" name="ui_theme" value="tailadmin" class="d-none theme-radio-input" <?= $activeUiTheme === 'tailadmin' ? 'checked' : '' ?>>
                        <div class="theme-option-card p-3 rounded-4 border h-100 <?= $activeUiTheme === 'tailadmin' ? 'border-primary border-2 bg-primary-subtle bg-opacity-10 shadow-sm' : 'bg-light' ?>" style="transition:all .18s ease;">
                            <!-- Mini Wireframe Preview: TailAdmin Left Sidebar + Topbar -->
                            <div class="rounded-3 overflow-hidden border mb-3 bg-white d-flex" style="height:108px;">
                                <div class="p-2 border-end d-flex flex-column gap-1" style="width:28%;background:#ffffff;">
                                    <span class="d-inline-block rounded-1 mb-1" style="width:100%;height:10px;background:#465fff;"></span>
                                    <span class="d-inline-block rounded-1" style="width:100%;height:9px;background:#ecf3ff;"></span>
                                    <span class="d-inline-block rounded-1 bg-light" style="width:85%;height:8px;"></span>
                                    <span class="d-inline-block rounded-1 bg-light" style="width:90%;height:8px;"></span>
                                    <span class="d-inline-block rounded-1 bg-light" style="width:70%;height:8px;"></span>
                                </div>
                                <div class="flex-grow-1 d-flex flex-column" style="background:#f9fafb;">
                                    <div class="bg-white border-bottom px-2 d-flex align-items-center justify-content-between" style="height:22px;">
                                        <span class="d-inline-block rounded-1 bg-light border" style="width:38px;height:9px;"></span>
                                        <span class="d-inline-block rounded-circle" style="width:12px;height:12px;background:#465fff;"></span>
                                    </div>
                                    <div class="p-2 flex-grow-1">
                                        <div class="row g-1 mb-1">
                                            <div class="col-6"><div class="rounded-2 bg-white border" style="height:28px;"></div></div>
                                            <div class="col-6"><div class="rounded-2 bg-white border" style="height:28px;"></div></div>
                                        </div>
                                        <div class="rounded-2 bg-white border" style="height:34px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"><i class="bi bi-layout-sidebar-inset text-primary me-1"></i>TailAdmin (Tailwind CSS)</span>
                                <?php if ($activeUiTheme === 'tailadmin'): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Dipakai</span>
                                <?php else: ?>
                                    <span class="badge bg-primary-subtle text-primary">Sidebar Dashboard</span>
                                <?php endif; ?>
                            </div>
                            <p class="small text-muted mb-0">
                                Tampilan dashboard modern bergaya <strong>TailAdmin v2</strong> berbasis Tailwind CSS dengan sidebar kiri yang dapat diperkecil (collapsible), topbar minimalis, palet indigo <code>#465fff</code>, dan dukungan Dark Mode TailAdmin.
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i>Saat mode ujian CAT berlangsung, sidebar TailAdmin otomatis disembunyikan agar peserta fokus penuh pada lembar ujian.
                </span>
                <button type="submit" class="btn btn-primary btn-sm fw-bold px-4">
                    <i class="bi bi-check2-circle me-1"></i>Terapkan Tema Tampilan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.theme-radio-input').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.theme-option-card').forEach(function(card) {
                    card.classList.remove('border-primary', 'border-2', 'bg-primary-subtle', 'bg-opacity-10', 'shadow-sm');
                    card.classList.add('bg-light');
                });
                var activeCard = this.closest('label').querySelector('.theme-option-card');
                if (activeCard) {
                    activeCard.classList.remove('bg-light');
                    activeCard.classList.add('border-primary', 'border-2', 'bg-primary-subtle', 'bg-opacity-10', 'shadow-sm');
                }
            });
        });
    </script>

    <!-- 1-Click Backup & CSV Exports -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card card-casn p-4 h-100 border-start border-4 border-primary">
                <h2 class="h5 fw-bold mb-2"><i class="bi bi-database-fill-down text-primary me-2"></i>Backup Database SQL 1-Klik</h2>
                <p class="small text-muted mb-3">
                    Menghasilkan file <code>.sql</code> lengkap berisi struktur seluruh <strong><?= count($tableStats) ?> tabel</strong> dan seluruh <strong><?= number_format($totalRows) ?> baris data</strong> (kompatibel untuk restore langsung di phpMyAdmin / MySQL / SQLite).
                </p>
                <div class="bg-light rounded-3 p-3 small mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Engine Database:</span>
                        <strong><?= esc($dbDriver) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Nama Database:</span>
                        <code><?= esc($dbName) ?></code>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Versi PHP Server:</span>
                        <strong>PHP <?= esc($phpVersion) ?></strong>
                    </div>
                </div>
                <form method="post" action="<?= site_url('admin/sistem/backup-sql') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="bi bi-download me-1"></i>Unduh Full Backup SQL Sekarang (.sql)
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-casn p-4 h-100 border-start border-4 border-success">
                <h2 class="h5 fw-bold mb-2"><i class="bi bi-filetype-csv text-success me-2"></i>Export Data ke CSV (Siap Buka di Excel)</h2>
                <p class="small text-muted mb-3">
                    Semua file CSV menggunakan encoding <strong>UTF-8 BOM</strong> agar langsung rapi saat dibuka di Microsoft Excel maupun Google Sheets.
                </p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column">
                            <div class="fw-bold small mb-1"><i class="bi bi-people-fill text-primary me-1"></i>Data Peserta &amp; Akun</div>
                            <p class="text-muted small flex-grow-1 mb-2">Nama, username, email, kode hardware, status aktif, masa aktif, streak, dan riwayat login.</p>
                            <a href="<?= site_url('admin/sistem/export-peserta') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                                <i class="bi bi-download me-1"></i>Export Peserta (.csv)
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column">
                            <div class="fw-bold small mb-1"><i class="bi bi-trophy-fill text-warning me-1"></i>Rekap Hasil Tryout CAT</div>
                            <p class="text-muted small flex-grow-1 mb-2">Skor TWK, TIU, TKP, total skor, status kelulusan PG, durasi, dan catatan pindah tab.</p>
                            <a href="<?= site_url('admin/sistem/export-tryout') ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                                <i class="bi bi-download me-1"></i>Export Hasil Tryout (.csv)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Export Activity Logs with Module Filter -->
                <div class="p-3 rounded-3 bg-light border">
                    <div class="fw-bold small mb-2"><i class="bi bi-activity text-success me-1"></i>Export Log Aktivitas Sistem (<code>activity_logs</code>)</div>
                    <form method="get" action="<?= site_url('admin/sistem/export-logs') ?>" class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small mb-1">Filter Modul</label>
                            <select name="module" class="form-select form-select-sm">
                                <option value="">Semua Modul</option>
                                <option value="auth">Autentikasi (Login/Logout)</option>
                                <option value="tryout">Simulasi CAT / Tryout</option>
                                <option value="daily_quiz">Daily Quiz</option>
                                <option value="bank_soal">Bank Soal &amp; Bookmark</option>
                                <option value="billing">Keuangan / Langganan</option>
                                <option value="admin_user">Admin Pengguna</option>
                                <option value="admin_sistem">Admin Sistem</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Batas Baris</label>
                            <select name="limit" class="form-select form-select-sm">
                                <option value="500">500 terbaru</option>
                                <option value="1000" selected>1.000 terbaru</option>
                                <option value="5000">5.000 terbaru</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                <i class="bi bi-download me-1"></i>Export Log (.csv)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Kontrol Situs: Mode Pemeliharaan 1-Klik & Banner Pengumuman Global -->
    <div class="card card-casn p-4 mb-4 border-start border-4 <?= ! empty($maintenanceMode) ? 'border-danger' : 'border-info' ?>">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-broadcast-pin text-info me-2"></i>Kontrol Situs: Mode Pemeliharaan &amp; Pengumuman Global
                </h2>
                <p class="small text-muted mb-0">
                    Aktifkan Mode Pemeliharaan 1-klik saat update server (Admin tetap bebas login) atau pasang banner pengumuman promo/Tryout Akbar di seluruh halaman.
                </p>
            </div>
            <?php if (! empty($maintenanceMode)): ?>
                <span class="badge bg-danger px-3 py-2"><i class="bi bi-cone-striped me-1"></i>MAINTENANCE AKTIF</span>
            <?php else: ?>
                <span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>Situs Online Normal</span>
            <?php endif; ?>
        </div>

        <form method="post" action="<?= site_url('admin/sistem/status-situs') ?>">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="maintModeSw" name="maintenance_mode" value="1" <?= ! empty($maintenanceMode) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold small text-danger" for="maintModeSw">
                                Aktifkan Mode Pemeliharaan (HTTP 503 untuk Pengunjung Non-Admin)
                            </label>
                        </div>
                        <label class="form-label small mb-1">Pesan Halaman Pemeliharaan</label>
                        <textarea name="maintenance_message" rows="2" class="form-control form-control-sm" placeholder="Situs sedang diperbarui..."><?= esc($maintenanceMessage ?? '') ?></textarea>
                        <div class="form-text" style="font-size:0.72rem;">Admin, halaman <code>/login</code>, dan webhook payment gateway tetap dapat diakses selama maintenance.</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="annEnabledSw" name="announcement_enabled" value="1" <?= ! empty($announcementEnabled) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold small text-primary" for="annEnabledSw">
                                Tampilkan Banner Pengumuman Global di Bagian Atas Situs
                            </label>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-4">
                                <label class="form-label small mb-1">Warna Banner</label>
                                <?php $annT = $announcementType ?? 'info'; ?>
                                <select name="announcement_type" class="form-select form-select-sm">
                                    <option value="info" <?= $annT === 'info' ? 'selected' : '' ?>>Biru Muda (Info)</option>
                                    <option value="primary" <?= $annT === 'primary' ? 'selected' : '' ?>>Biru Utama</option>
                                    <option value="success" <?= $annT === 'success' ? 'selected' : '' ?>>Hijau (Promo)</option>
                                    <option value="warning" <?= $annT === 'warning' ? 'selected' : '' ?>>Kuning (Perhatian)</option>
                                    <option value="danger" <?= $annT === 'danger' ? 'selected' : '' ?>>Merah (Penting)</option>
                                </select>
                            </div>
                            <div class="col-8">
                                <label class="form-label small mb-1">Tautan Tombol (Opsional)</label>
                                <input type="text" name="announcement_link" class="form-control form-control-sm" value="<?= esc($announcementLink ?? '') ?>" placeholder="/tryout atau /langganan">
                            </div>
                        </div>
                        <label class="form-label small mb-1">Isi Teks Pengumuman</label>
                        <input type="text" name="announcement_text" class="form-control form-control-sm" value="<?= esc($announcementText ?? '') ?>" placeholder="Contoh: Promo Diskon 20% pakai kode CASN2026! Tryout Akbar SKD mulai Minggu 20.00 WIB.">
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-info text-dark btn-sm fw-bold px-4">
                    <i class="bi bi-save me-1"></i>Simpan Pengaturan Maintenance &amp; Pengumuman
                </button>
            </div>
        </form>
    </div>

    <!-- Integrations: Payment Gateway, Auto WA/Email Notifications & Referral Bonus -->
    <div class="card card-casn p-4 mb-4 border-start border-4 border-warning">
        <h2 class="h5 fw-bold mb-1"><i class="bi bi-plug-fill text-warning me-2"></i>Integrasi Payment Gateway Otomatis, Notifikasi WA/Email &amp; Referral</h2>
        <p class="small text-muted mb-3">
            Aktifkan pembayaran otomatis (Tripay/Midtrans/Xendit) dengan verifikasi webhook, notifikasi otomatis WhatsApp/Email, serta jumlah hari bonus referral.
        </p>
        <form method="post" action="<?= site_url('admin/sistem/integrasi') ?>">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="fw-bold small text-primary mb-2"><i class="bi bi-credit-card-2-front me-1"></i>1. Payment Gateway Otomatis</div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small mb-1">Provider</label>
                                <?php $pgProv = $pgConfig['provider'] ?? 'disabled'; ?>
                                <select name="pg_provider" class="form-select form-select-sm">
                                    <option value="disabled" <?= $pgProv === 'disabled' ? 'selected' : '' ?>>Nonaktif (Transfer Manual)</option>
                                    <option value="tripay" <?= $pgProv === 'tripay' ? 'selected' : '' ?>>Tripay (QRIS / VA)</option>
                                    <option value="midtrans" <?= $pgProv === 'midtrans' ? 'selected' : '' ?>>Midtrans Snap</option>
                                    <option value="xendit" <?= $pgProv === 'xendit' ? 'selected' : '' ?>>Xendit Invoice</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small mb-1">Mode</label>
                                <?php $pgMode = $pgConfig['mode'] ?? 'sandbox'; ?>
                                <select name="pg_mode" class="form-select form-select-sm">
                                    <option value="sandbox" <?= $pgMode === 'sandbox' ? 'selected' : '' ?>>Sandbox (Uji Coba)</option>
                                    <option value="production" <?= $pgMode === 'production' ? 'selected' : '' ?>>Production (Live)</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small mb-1">Merchant Code / Channel</label>
                                <input type="text" name="pg_merchant_code" class="form-control form-control-sm font-monospace" value="<?= esc($pgConfig['merchant_code'] ?? '') ?>" placeholder="T12345 (Tripay)">
                            </div>
                            <div class="col-6">
                                <label class="form-label small mb-1">Metode Default (Tripay)</label>
                                <input type="text" name="pg_default_method" class="form-control form-control-sm font-monospace" value="<?= esc($pgConfig['default_method'] ?? 'QRIS') ?>" placeholder="QRIS / BRIVA">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-1">API Key / Server Key</label>
                            <input type="password" name="pg_api_key" class="form-control form-control-sm font-monospace" value="<?= esc($pgConfig['api_key'] ?? '') ?>" placeholder="Masukkan API Key / Midtrans Server Key">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Private Key / Callback Token</label>
                            <input type="password" name="pg_private_key" class="form-control form-control-sm font-monospace" value="<?= esc($pgConfig['private_key'] ?? '') ?>" placeholder="Tripay Private Key / Xendit Callback Token">
                        </div>
                        <div class="small text-muted">
                            Webhook Callback URL: <code><?= esc(site_url('webhook/payment/' . ($pgProv !== 'disabled' ? $pgProv : 'tripay'))) ?></code>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="fw-bold small text-success mb-2"><i class="bi bi-whatsapp me-1"></i>2. Notifikasi Otomatis WA / Email &amp; Referral</div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-12">
                                <label class="form-label small mb-1">WhatsApp Gateway</label>
                                <?php $waProv = $notifConfig['wa_provider'] ?? 'disabled'; ?>
                                <select name="notif_wa_provider" class="form-select form-select-sm">
                                    <option value="disabled" <?= $waProv === 'disabled' ? 'selected' : '' ?>>Nonaktif</option>
                                    <option value="fonnte" <?= $waProv === 'fonnte' ? 'selected' : '' ?>>Fonnte</option>
                                    <option value="wablas" <?= $waProv === 'wablas' ? 'selected' : '' ?>>Wablas</option>
                                    <option value="custom_webhook" <?= $waProv === 'custom_webhook' ? 'selected' : '' ?>>Custom Webhook</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small mb-1">Tiap (Orang)</label>
                                <input type="number" min="1" max="50" name="referral_required_count" class="form-control form-control-sm" value="<?= (int) ($referralReq ?? 3) ?>">
                            </div>
                            <div class="col-4">
                                <label class="form-label small mb-1">Bonus Pengajak (Hr)</label>
                                <input type="number" min="1" max="60" name="referral_bonus_days" class="form-control form-control-sm" value="<?= (int) ($referralBonus ?? 1) ?>">
                            </div>
                            <div class="col-4">
                                <label class="form-label small mb-1">Bonus Pendaftar (Hr)</label>
                                <input type="number" min="0" max="365" name="referral_referee_bonus_days" class="form-control form-control-sm" value="<?= (int) ($referralRefereeBonus ?? 2) ?>">
                            </div>
                        </div>
                        <div class="small text-muted mb-2">
                            Aturan Referral aktif: pengajak tiap <strong><?= (int) ($referralReq ?? 3) ?> orang</strong> &rarr; <strong>+<?= (int) ($referralBonus ?? 1) ?> hari</strong> &bull; pendaftar pakai kode referral &rarr; <strong>+<?= (int) ($referralRefereeBonus ?? 2) ?> hari</strong>.
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Token API WhatsApp</label>
                            <input type="password" name="notif_wa_token" class="form-control form-control-sm font-monospace" value="<?= esc($notifConfig['wa_token'] ?? '') ?>" placeholder="Token Fonnte / Wablas">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Custom Endpoint URL (Opsional)</label>
                            <input type="text" name="notif_wa_endpoint" class="form-control form-control-sm font-monospace" value="<?= esc($notifConfig['wa_endpoint'] ?? '') ?>" placeholder="Kosongkan untuk URL default Fonnte/Wablas">
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="notif_email_enabled" value="1" id="emailNotifSw" <?= ! empty($notifConfig['email_enabled']) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="emailNotifSw">Aktifkan Notifikasi Email SMTP (Reset Sandi, Invoice, H-1)</label>
                        </div>
                        <div class="mb-2">
                            <input type="email" name="notif_email_from" class="form-control form-control-sm" value="<?= esc($notifConfig['email_from'] ?? '') ?>" placeholder="Email Pengirim (mis. noreply@domainkamu.com)">
                        </div>
                        <div class="small text-muted">
                            Cron pengingat H-1: <code>php spark casn:send-reminders</code>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-warning text-dark btn-sm fw-bold px-4">
                    <i class="bi bi-save me-1"></i>Simpan Pengaturan Integrasi
                </button>
            </div>
        </form>
    </div>

    <!-- Production Hardening Checklist + Table Overview -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-shield-fill-check text-success me-2"></i>Checklist Kesiapan Production (Hosting)</h2>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($checklist as $item): ?>
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                            <span class="badge <?= $item['ok'] ? 'bg-success' : 'bg-warning text-dark' ?> p-2">
                                <i class="bi <?= $item['ok'] ? 'bi-check-lg' : 'bi-exclamation-triangle-fill' ?>"></i>
                            </span>
                            <div>
                                <div class="fw-bold small"><?= esc($item['label']) ?></div>
                                <div class="small text-muted"><?= esc($item['hint']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-table text-primary me-2"></i>Ringkasan Tabel Database (<?= count($tableStats) ?> Tabel)</h2>
                <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                    <table class="table table-sm table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Tabel</th>
                                <th class="text-end">Jumlah Baris</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tableStats as $ts): ?>
                                <tr>
                                    <td><code><?= esc($ts['name']) ?></code></td>
                                    <td class="text-end fw-semibold"><?= number_format($ts['rows']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

