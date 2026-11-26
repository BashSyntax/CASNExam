<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$currentUserId    = (int) session()->get('user_id');
$hardwareBindMode = (string) ($hardwareBindMode ?? 'strict');
?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Pengguna, Role, Hardware &amp; Pengaturan</h1>
            <p class="text-muted small mb-0">
                Atur kebijakan registrasi, daftarkan Kode Hardware per akun (1 akun = 1 hardware), serta kelola role Admin/Peserta.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('admin/sistem/export-peserta') ?>" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="bi bi-filetype-csv me-1"></i>Export Peserta CSV
            </a>
            <a href="<?= site_url('admin/sistem/export-logs') ?>" class="btn btn-outline-info btn-sm fw-semibold">
                <i class="bi bi-activity me-1"></i>Export Log CSV
            </a>
            <a href="<?= site_url('admin/sistem') ?>" class="btn btn-outline-dark btn-sm fw-semibold">
                <i class="bi bi-database-down me-1"></i>Backup SQL
            </a>
            <a href="<?= site_url('admin/pengguna/tambah') ?>" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-person-plus-fill me-1"></i>Daftarkan Pengguna Baru
            </a>
        </div>
    </div>

    <!-- Antrean Permintaan Reset Kata Sandi -->
    <?php if (! empty($pendingPasswordResets)): ?>
        <div class="card card-casn p-4 mb-4 border-start border-4 border-info">
            <h2 class="h5 fw-bold mb-1 text-info-emphasis">
                <i class="bi bi-key-fill me-2"></i>Antrean Permintaan Reset Kata Sandi
                <span class="badge bg-info text-dark ms-1"><?= count($pendingPasswordResets) ?> Aktif</span>
            </h2>
            <p class="small text-muted mb-3">Salin kode 6 digit atau tautan reset lalu kirimkan ke peserta yang meminta bantuan via WhatsApp.</p>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Akun</th>
                            <th>Kode 6 Digit</th>
                            <th>Berlaku Sampai</th>
                            <th class="text-end">Tautan Reset</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingPasswordResets as $pr): ?>
                            <?php $resetUrl = site_url('reset-sandi/' . $pr['token']); ?>
                            <tr>
                                <td>
                                    <strong><?= esc($pr['full_name']) ?></strong>
                                    <span class="text-muted">(@<?= esc($pr['username']) ?>)</span>
                                </td>
                                <td><code class="fs-6 fw-bold text-primary"><?= esc($pr['reset_code']) ?></code></td>
                                <td class="text-muted"><?= esc($pr['expires_at']) ?></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="navigator.clipboard?.writeText('<?= esc($resetUrl) ?>'); this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin';">
                                        <i class="bi bi-clipboard me-1"></i>Salin Link Reset
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Antrean Pengajuan Daftar / Ganti Hardware -->
    <?php if (! empty($pendingHwRequests)): ?>
        <div class="card card-casn p-4 mb-4 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0 text-warning-emphasis">
                        <i class="bi bi-bell-fill me-2"></i>Antrean Pengajuan Perangkat (Hardware)
                        <span class="badge bg-danger ms-1"><?= count($pendingHwRequests) ?> Menunggu</span>
                    </h2>
                    <p class="small text-muted mb-0">Setujui untuk langsung mengganti Kode Hardware akun &amp; mengeluarkan sesi perangkat lama.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pengguna</th>
                            <th>Hardware Lama &rarr; Baru</th>
                            <th>Alasan</th>
                            <th>Waktu &amp; IP</th>
                            <th class="text-end">Keputusan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingHwRequests as $req): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc($req['full_name']) ?></div>
                                    <div class="text-muted" style="font-size:0.75rem;">@<?= esc($req['username']) ?></div>
                                </td>
                                <td>
                                    <div class="text-muted" style="font-size:0.74rem;">Lama: <?= esc($req['old_hardware_code'] ?: 'Belum ada') ?></div>
                                    <div><code class="fw-bold text-primary"><?= esc($req['requested_hardware_code']) ?></code></div>
                                    <?php if (! empty($req['requested_hardware_label'])): ?>
                                        <div class="text-muted text-truncate" style="max-width:220px;font-size:0.72rem;"><?= esc($req['requested_hardware_label']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width:240px;"><?= esc($req['reason']) ?></td>
                                <td class="text-muted text-nowrap" style="font-size:0.75rem;">
                                    <?= esc($req['created_at']) ?><br>IP: <?= esc($req['ip_address'] ?: '-') ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <form method="post" action="<?= site_url('admin/pengguna/hardware-request/' . $req['id'] . '/approve') ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                            <i class="bi bi-check-lg me-1"></i>Setujui
                                        </button>
                                    </form>
                                    <form method="post" action="<?= site_url('admin/pengguna/hardware-request/' . $req['id'] . '/reject') ?>" class="d-inline" onsubmit="return confirm('Tolak pengajuan perangkat ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-lg me-1"></i>Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Pengaturan Mode Pendaftaran & Kunci Hardware -->
    <div class="card card-casn p-4 mb-4 border-start border-4 border-primary">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-sliders text-primary me-2"></i>Pengaturan Pendaftaran &amp; Pembatasan Hardware
                </h2>
                <p class="small text-muted mb-0">
                    Kontrol siapa yang dapat mendaftar dan bagaimana sistem memverifikasi Kode Hardware saat login.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge <?= $allowSelfRegistration ? 'bg-success' : 'bg-danger' ?> px-3 py-2">
                    <i class="bi <?= $allowSelfRegistration ? 'bi-unlock-fill' : 'bi-lock-fill' ?> me-1"></i>
                    <?= $allowSelfRegistration ? 'Daftar Sendiri AKTIF' : 'Hanya Didaftarkan ADMIN' ?>
                </span>
                <span class="badge <?= $hardwareBindMode === 'strict' ? 'bg-dark' : 'bg-info text-dark' ?> px-3 py-2">
                    <i class="bi bi-cpu-fill me-1"></i>
                    HW: <?= $hardwareBindMode === 'strict' ? 'Ketat (Wajib Admin)' : 'Auto-Bind Login Pertama' ?>
                </span>
            </div>
        </div>

        <form method="post" action="<?= site_url('admin/pengguna/pengaturan') ?>">
            <?= csrf_field() ?>

            <div class="small fw-bold text-uppercase text-muted mb-2">1. Mode Pendaftaran Akun</div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="d-block p-3 rounded-3 border h-100 <?= $allowSelfRegistration ? 'border-primary bg-primary-subtle bg-opacity-25' : 'bg-light' ?>" style="cursor:pointer;">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="allow_self_registration" value="1" <?= $allowSelfRegistration ? 'checked' : '' ?>>
                            <span class="form-check-label fw-bold d-block">
                                <i class="bi bi-person-plus text-success me-1"></i>Izinkan Peserta Daftar Sendiri
                            </span>
                        </div>
                        <div class="small text-muted mt-1 ps-4">
                            Tombol <strong>Daftar</strong> tampil di halaman login dan <code>/register</code> aktif (otomatis mengikat Kode Hardware pendaftar).
                        </div>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="d-block p-3 rounded-3 border h-100 <?= ! $allowSelfRegistration ? 'border-danger bg-danger-subtle bg-opacity-25' : 'bg-light' ?>" style="cursor:pointer;">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="allow_self_registration" value="0" <?= ! $allowSelfRegistration ? 'checked' : '' ?>>
                            <span class="form-check-label fw-bold d-block">
                                <i class="bi bi-shield-lock text-danger me-1"></i>Hanya Didaftarkan oleh Admin
                            </span>
                        </div>
                        <div class="small text-muted mt-1 ps-4">
                            Tombol <strong>Daftar</strong> hilang dan halaman <code>/register</code> diblokir (HTTP 403). Hanya Admin yang membuat akun &amp; mendaftarkan Kode Hardware.
                        </div>
                    </label>
                </div>
            </div>

            <div class="small fw-bold text-uppercase text-muted mb-2">2. Kebijakan Penguncian 1 Akun = 1 Hardware</div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="d-block p-3 rounded-3 border h-100 <?= $hardwareBindMode === 'strict' ? 'border-dark bg-light' : 'bg-white' ?>" style="cursor:pointer;">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="hardware_bind_mode" value="strict" <?= $hardwareBindMode === 'strict' ? 'checked' : '' ?>>
                            <span class="form-check-label fw-bold d-block">
                                <i class="bi bi-cpu-fill text-dark me-1"></i>Ketat — Kode Hardware Wajib Didaftarkan Admin
                            </span>
                        </div>
                        <div class="small text-muted mt-1 ps-4">
                            Peserta menyalin Kode Hardware di halaman login lalu mengirim ke Admin. Jika Kode Hardware belum diisi di DB atau berbeda, login ditolak.
                        </div>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="d-block p-3 rounded-3 border h-100 <?= $hardwareBindMode === 'auto_first_login' ? 'border-info bg-info-subtle bg-opacity-25' : 'bg-white' ?>" style="cursor:pointer;">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="hardware_bind_mode" value="auto_first_login" <?= $hardwareBindMode === 'auto_first_login' ? 'checked' : '' ?>>
                            <span class="form-check-label fw-bold d-block">
                                <i class="bi bi-magic text-info me-1"></i>Otomatis Kunci di Login Pertama (Auto-Bind)
                            </span>
                        </div>
                        <div class="small text-muted mt-1 ps-4">
                            Jika kolom Kode Hardware akun masih kosong, perangkat login pertama otomatis tersimpan &amp; terkunci; login dari perangkat lain ditolak.
                        </div>
                    </label>
                </div>
            </div>

            <div class="small fw-bold text-uppercase text-muted mb-2">3. Kontak WhatsApp Admin (Nomor / Username) &amp; Masa Aktif Daftar Mandiri</div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Nomor / Username WA Utama</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-success text-white"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" name="admin_whatsapp" class="form-control font-monospace"
                               value="<?= esc($adminWhatsapp ?? '085155226633') ?>" placeholder="085155226633 atau @Bashdev.id" required>
                    </div>
                    <div class="form-text text-break">Link aktif: <code><?= esc($waPreviewUrl ?? ('https://wa.me/' . ($waMeNumber ?? '6285155226633'))) ?></code></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Nomor HP Fallback Khusus HP (Opsional)</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                        <input type="text" name="admin_whatsapp_fallback" class="form-control font-monospace"
                               value="<?= esc($adminWhatsappFallback ?? '') ?>" placeholder="Mis. 085155226633">
                    </div>
                    <div class="form-text">Disarankan diisi jika pakai <code>@username</code> agar tombol WA di HP Android/iOS 100% tidak muncul <em>"isn't on WhatsApp"</em>.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Masa Aktif Daftar Mandiri (Hari)</label>
                    <div class="input-group input-group-sm">
                        <input type="number" min="1" max="365" name="self_register_trial_days" class="form-control"
                               value="<?= (int) ($trialDays ?? 1) ?>" required>
                        <span class="input-group-text">Hari</span>
                    </div>
                    <div class="form-text">Default: <strong>1 hari (24 jam)</strong> untuk pendaftar baru.</div>
                </div>
            </div>

            <div class="small fw-bold text-uppercase text-muted mb-2">4. Anti Multi-Akun Lintas Browser (Wajib WA Unik + Batas Pendaftaran per IP)</div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Maksimal Akun Baru per Alamat IP</label>
                    <div class="input-group input-group-sm">
                        <input type="number" min="0" max="50" name="register_ip_max_accounts" class="form-control fw-bold"
                               value="<?= (int) ($registerIpMaxAccounts ?? 1) ?>" required>
                        <span class="input-group-text">Akun / IP</span>
                    </div>
                    <div class="form-text">Default: <strong>1 akun</strong> (isi <code>0</code> untuk menonaktifkan batas IP, misal saat pendaftaran rombongan 1 WiFi).</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Rentang Waktu Pembatasan IP</label>
                    <div class="input-group input-group-sm">
                        <input type="number" min="0" max="168" name="register_ip_limit_hours" class="form-control fw-bold"
                               value="<?= (int) ($registerIpLimitHours ?? 24) ?>" required>
                        <span class="input-group-text">Jam</span>
                    </div>
                    <div class="form-text">Default: <strong>24 jam</strong> (maks 168 jam / 7 hari). Mencegah 1 laptop mendaftar berulang via Chrome/Safari/Firefox.</div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 px-3 rounded-3 bg-light border small h-100 d-flex align-items-center">
                        <div>
                            <div class="fw-bold text-success mb-1"><i class="bi bi-shield-check me-1"></i>Proteksi 3 Lapis Aktif</div>
                            <div class="text-muted" style="font-size:0.74rem;">
                                1) Kode Perangkat/Browser Unik &bull; 2) <strong>1 Nomor WhatsApp = 1 Akun</strong> (wajib &amp; unik) &bull; 3) Batas Pendaftaran per IP Jaringan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-sm fw-semibold px-4">
                <i class="bi bi-check2-circle me-1"></i>Simpan Semua Pengaturan
            </button>
        </form>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Total Akun</div>
                <div class="fs-3 fw-bold"><?= $totalAdmin + $totalPeserta ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Role Admin</div>
                <div class="fs-3 fw-bold text-warning-emphasis"><?= $totalAdmin ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Role Peserta</div>
                <div class="fs-3 fw-bold text-primary"><?= $totalPeserta ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Hardware Terdaftar</div>
                <div class="fs-3 fw-bold text-success"><?= (int) ($totalBound ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card card-casn p-3 mb-3">
        <form method="get" action="<?= site_url('admin/pengguna') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Filter Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="peserta" <?= $filters['role'] === 'peserta' ? 'selected' : '' ?>>Peserta</option>
                </select>
            </div>
            <div class="col-md-7">
                <label class="form-label small fw-semibold mb-1">Cari Pengguna / Kode Hardware</label>
                <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Nama, username, email, atau HW-XXXX-XXXX-XXXX...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="card card-casn overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pengguna</th>
                        <th>Hardware Terdaftar (1 Akun = 1 HW)</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Status</th>
                        <th>Last Login</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <?php
                            $isSelf      = (int) $u['id'] === $currentUserId;
                            $enforceLock = (int) ($u['enforce_hardware_lock'] ?? 1) === 1;
                            $hwCode      = $u['hardware_code'] ?? '';
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold">
                                        <?= esc($u['full_name']) ?>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-info text-dark ms-1" style="font-size:0.68rem;">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted" style="font-size:0.78rem;">
                                        @<?= esc($u['username']) ?> &bull; <?= esc($u['email']) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($hwCode !== ''): ?>
                                        <div class="d-flex align-items-center gap-1">
                                            <code class="fw-bold text-primary"><?= esc($hwCode) ?></code>
                                            <span class="badge <?= $enforceLock ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>" style="font-size:0.68rem;">
                                                <?= $enforceLock ? 'Terkunci' : 'Bebas' ?>
                                            </span>
                                        </div>
                                        <?php if (! empty($u['hardware_label'])): ?>
                                            <div class="text-muted text-truncate" style="max-width:240px;font-size:0.73rem;" title="<?= esc($u['hardware_label']) ?>">
                                                <?= esc($u['hardware_label']) ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if (! $enforceLock): ?>
                                            <span class="badge bg-secondary-subtle text-secondary">Bebas Multi-Perangkat</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Belum Didaftarkan</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center" style="min-width:135px;">
                                    <?php if ($isSelf): ?>
                                        <span class="badge bg-warning text-dark px-3 py-2">ADMIN</span>
                                    <?php else: ?>
                                        <form method="post" action="<?= site_url('admin/pengguna/role/' . $u['id']) ?>" class="d-inline-flex align-items-center">
                                            <?= csrf_field() ?>
                                            <select name="role" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                                                <option value="peserta" <?= $u['role'] === 'peserta' ? 'selected' : '' ?>>Peserta</option>
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                        </form>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $isExpired = ! empty($u['expires_at']) && strtotime((string) $u['expires_at']) < time();
                                    $isLocked  = ! empty($u['locked_until']) && strtotime((string) $u['locked_until']) > time();
                                    ?>
                                    <?php if (! (int) $u['is_active']): ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php elseif ($isExpired): ?>
                                        <span class="badge bg-danger">Kedaluwarsa</span>
                                    <?php elseif ($isLocked): ?>
                                        <span class="badge bg-warning text-dark">Terkunci Login</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php endif; ?>
                                    <?php if (! empty($u['expires_at'])): ?>
                                        <div class="text-muted mt-1" style="font-size:0.71rem;">
                                            s.d. <?= esc(substr((string) $u['expires_at'], 0, 10)) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= esc($u['last_login_at'] ?: 'Belum login') ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;">
                                        <?= (int) $u['login_count'] ?>x login <?= ! empty($u['last_login_ip']) ? '&bull; ' . esc($u['last_login_ip']) : '' ?>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="btn-group d-inline-block">
                                        <button type="button" class="btn btn-outline-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" title="Perpanjang Masa Aktif Cepat">
                                            <i class="bi bi-calendar-plus"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 small">
                                            <li class="dropdown-header fw-bold">Perpanjang @<?= esc($u['username']) ?></li>
                                            <?php foreach (($renewalPackages ?? \App\Models\SettingModel::getRenewalPackages()) as $rp): ?>
                                                <li>
                                                    <form method="post" action="<?= site_url('admin/pengguna/perpanjang/' . $u['id']) ?>" class="m-0">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="package_key" value="<?= esc($rp['key']) ?>">
                                                        <button type="submit" class="dropdown-item d-flex justify-content-between align-items-center gap-3">
                                                            <span>+ <?= esc($rp['label']) ?></span>
                                                            <span class="badge bg-success-subtle text-success"><?= esc($rp['price_label']) ?></span>
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php if ($isLocked): ?>
                                        <form method="post" action="<?= site_url('admin/pengguna/buka-kunci/' . $u['id']) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Buka Kunci Brute-Force">
                                                <i class="bi bi-unlock"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="<?= site_url('admin/pengguna/edit/' . $u['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit Akun, Role & Hardware">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($hwCode !== ''): ?>
                                        <form method="post" action="<?= site_url('admin/pengguna/reset-hardware/' . $u['id']) ?>" class="d-inline" onsubmit="return confirm('Reset Kode Hardware akun @<?= esc($u['username']) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Reset Hardware">
                                                <i class="bi bi-cpu"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (! $isSelf): ?>
                                        <form method="post" action="<?= site_url('admin/pengguna/hapus/' . $u['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus akun @<?= esc($u['username']) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <?= $pager->links('users', 'bootstrap_full') ?>
    </div>
</div>
<?= $this->endSection() ?>
