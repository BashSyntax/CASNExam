<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\ActivityLogger;
$errors    = session()->getFlashdata('errors') ?? [];
$prevLogin = session()->get('previous_login_at');
$prevIp    = session()->get('previous_login_ip');
$isAdmin   = ($user['role'] ?? '') === 'admin';
?>
<div class="container py-4">
    <!-- User Profile & Last Login Banner -->
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-info text-dark fw-bold d-flex align-items-center justify-content-center fs-3" style="width:60px;height:60px;">
                        <?= esc(strtoupper(mb_substr($user['full_name'], 0, 1))) ?>
                    </div>
                    <div>
                        <span class="badge <?= $isAdmin ? 'bg-warning text-dark' : 'bg-info text-dark' ?> text-uppercase mb-1">
                            <?= esc($user['role']) ?>
                        </span>
                        <h1 class="h3 fw-bold mb-0"><?= esc($user['full_name']) ?></h1>
                        <div class="small text-white-50">
                            @<?= esc($user['username']) ?> &bull; <?= esc($user['email']) ?>
                            <?php if (! empty($user['target_formasi'])): ?>
                                &bull; Target: <strong class="text-white"><?= esc($user['target_formasi']) ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white bg-opacity-10 rounded-4 p-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-white-50"><i class="bi bi-clock-history me-1 text-info"></i>Login Saat Ini:</span>
                        <strong class="text-white"><?= esc($user['last_login_at'] ?? '-') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-white-50"><i class="bi bi-calendar-check me-1 text-info"></i>Last Login Sebelumnya:</span>
                        <strong class="text-white"><?= esc($prevLogin ?: 'Login Pertama') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-white-50"><i class="bi bi-globe me-1 text-info"></i>IP Terakhir:</span>
                        <strong class="text-white"><?= esc($user['last_login_ip'] ?? '-') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-white-50"><i class="bi bi-door-open me-1 text-info"></i>Total Login Tercatat:</span>
                        <strong class="text-info"><?= (int) $user['login_count'] ?> kali</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-1 mt-1 border-top border-white border-opacity-25">
                        <span class="text-white-50"><i class="bi bi-cpu-fill me-1 text-info"></i>Hardware Terdaftar:</span>
                        <strong class="text-white font-monospace">
                            <?= esc($user['hardware_code'] ?: (((int) ($user['enforce_hardware_lock'] ?? 1) === 0) ? 'Bebas (Admin)' : 'Belum Diikat')) ?>
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="text-white-50"><i class="bi bi-calendar-event me-1 text-info"></i>Masa Aktif Akun:</span>
                        <strong class="text-white">
                            <?= ! empty($user['expires_at']) ? 's.d. ' . esc(substr((string) $user['expires_at'], 0, 10)) : 'Tanpa Batas' ?>
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Tryout Selesai</div>
                <div class="fs-3 fw-bold text-primary"><?= (int) $stats['completed'] ?></div>
                <div class="small text-muted">dari <?= (int) $stats['total_attempts'] ?> sesi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Lulus Passing Grade</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $stats['passed'] ?></div>
                <div class="small text-muted">Skor tertinggi: <?= (int) $stats['best_score'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Rata-rata Capaian</div>
                <div class="fs-3 fw-bold text-info"><?= esc((string) $stats['avg_pct']) ?>%</div>
                <div class="small text-muted">Akurasi tryout</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Total Aktivitas DB</div>
                <div class="fs-3 fw-bold text-warning-emphasis"><?= number_format($totalLogs) ?></div>
                <div class="small text-muted">Tercatat di activity_logs</div>
            </div>
        </div>
    </div>

    <!-- Bagian Utama Atas: Riwayat Simulasi CAT, Profil Akun & Perpanjang Masa Aktif -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <!-- Riwayat Tryout Pribadi -->
            <div class="card card-casn p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Riwayat Simulasi CAT Saya</h2>
                    <div class="d-flex gap-2 align-items-center">
                        <a href="<?= site_url('analisis') ?>" class="small fw-semibold text-decoration-none">Grafik Skor</a>
                        <span class="text-muted">&bull;</span>
                        <a href="<?= site_url('riwayat') ?>" class="small fw-semibold text-decoration-none">Lihat semua &rarr;</a>
                    </div>
                </div>
                <?php if (empty($myAttempts)): ?>
                    <div class="text-center py-4 text-muted small">
                        Anda belum pernah mengerjakan simulasi CAT.
                        <div class="mt-2">
                            <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm">Mulai Simulasi CAT Pertama</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($myAttempts as $att): ?>
                            <a href="<?= site_url($att['status'] === 'completed' ? 'tryout/hasil/' . $att['attempt_token'] : 'tryout/ujian/' . $att['attempt_token']) ?>"
                               class="list-group-item list-group-item-action px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge badge-soft-<?= esc($att['badge_color']) ?> me-1"><?= esc(\App\Models\ExamPackageModel::groupLabel((string) $att['exam_group'])) ?></span>
                                        <strong class="small"><?= esc($att['package_title']) ?></strong>
                                        <div class="text-muted" style="font-size:0.76rem;"><?= esc($att['started_at']) ?></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-primary"><?= (int) $att['total_score'] ?> / <?= (int) $att['max_possible_score'] ?></div>
                                        <?php if ($att['status'] === 'completed'): ?>
                                            <span class="badge <?= $att['is_passed'] ? 'bg-success' : 'bg-danger' ?>" style="font-size:0.7rem;">
                                                <?= $att['is_passed'] ? 'LULUS PG' : 'BELUM LULUS' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark" style="font-size:0.7rem;">LANJUTKAN</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pengaturan Profil Akun -->
            <div class="card card-casn p-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-person-gear text-primary me-2"></i>Pengaturan Profil Akun</h2>

                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('akun/profil') ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control form-control-sm" value="<?= esc(old('full_name', $user['full_name'])) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. WhatsApp (Notifikasi Otomatis)</label>
                            <input type="text" name="phone_number" class="form-control form-control-sm" value="<?= esc(old('phone_number', $user['phone_number'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Formasi</label>
                            <input type="text" name="target_formasi" class="form-control form-control-sm" value="<?= esc(old('target_formasi', $user['target_formasi'] ?? '')) ?>" placeholder="CPNS Formasi Umum / PPPK">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" role="switch" id="lbAnonSwitch" name="leaderboard_anonymous" value="1"
                                       <?= ! empty($user['leaderboard_anonymous']) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="lbAnonSwitch">
                                    Samarkan nama di Leaderboard Tryout
                                </label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-2 small text-muted">Kosongkan jika tidak ingin mengganti kata sandi:</div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="new_password" class="form-control form-control-sm" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="new_password_confirm" class="form-control form-control-sm" placeholder="Ketik ulang kata sandi baru">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-4">
                        <i class="bi bi-save me-1"></i>Simpan Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Perpanjang Masa Aktif -->
        <div class="col-lg-4">
            <?php
            $adminWa   = (string) ($adminWhatsapp ?? '085155226633');
            $waMe      = (string) ($waMeNumber ?? '6285155226633');
            $renewPkgs = $renewalPackages ?? \App\Models\SettingModel::getRenewalPackages();
            ?>
            <div class="card card-casn p-4 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0 text-success">
                        <i class="bi bi-whatsapp me-1"></i>Perpanjang Masa Aktif
                    </h2>
                    <span class="badge bg-success-subtle text-success"><?= esc($adminWa) ?></span>
                </div>
                <div class="small text-muted mb-3">
                    Masa aktif saat ini:
                    <strong class="text-dark">
                        <?= ! empty($user['expires_at']) ? 's.d. ' . esc($user['expires_at']) : 'Unlimited (Tanpa Batas)' ?>
                    </strong>
                </div>

                <div class="d-flex flex-column gap-2 mb-3">
                    <?php foreach ($renewPkgs as $idx => $pkg): ?>
                        <label class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 border bg-light" style="cursor:pointer;">
                            <div class="form-check m-0">
                                <input class="form-check-input acc-renew-pkg" type="radio" name="acc_renew_pkg"
                                       value="<?= esc($pkg['key']) ?>"
                                       data-label="<?= esc($pkg['label']) ?> — <?= esc($pkg['price_label']) ?>"
                                       data-price="<?= (int) $pkg['price'] ?>"
                                       data-price-label="<?= esc($pkg['price_label']) ?>"
                                       <?= $idx === 1 ? 'checked' : '' ?>>
                                <span class="form-check-label small fw-bold"><?= esc($pkg['label']) ?></span>
                            </div>
                            <span class="badge bg-<?= esc($pkg['color']) ?> fw-semibold"><?= esc($pkg['price_label']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- Input & Validasi Kode Voucher -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Kode Voucher (Opsional)</label>
                    <div class="input-group input-group-sm">
                        <input type="text"
                               id="accVoucherInput"
                               class="form-control text-uppercase font-monospace"
                               placeholder="Mis. CASN2026"
                               autocomplete="off">
                        <button type="button" id="accVoucherBtn" class="btn btn-outline-primary fw-semibold">
                            <i class="bi bi-patch-check me-1"></i>Validasi
                        </button>
                    </div>
                    <div id="accVoucherFeedback" class="small mt-1"></div>
                </div>

                <!-- Ringkasan Harga Live -->
                <?php $defaultAccPkg = $renewPkgs[1] ?? ($renewPkgs[0] ?? ['price_label' => 'Rp 0']); ?>
                <div class="p-2 px-3 rounded-3 bg-light border mb-3 small">
                    <div class="d-flex justify-content-between text-muted">
                        <span>Harga Paket:</span>
                        <span id="accSumBase"><?= esc($defaultAccPkg['price_label']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-success d-none" id="accSumDiscRow">
                        <span id="accSumDiscLbl">Diskon Voucher:</span>
                        <strong id="accSumDisc">- Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between text-info-emphasis d-none" id="accSumBonusRow">
                        <span>Bonus Masa Aktif:</span>
                        <strong id="accSumBonus">+0 Hari</strong>
                    </div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total Bayar:</span>
                        <span id="accSumFinal" class="text-success"><?= esc($defaultAccPkg['price_label']) ?></span>
                    </div>
                </div>

                <?= turnstile_widget('renew_order_wa', ['id' => 'turnstileAccountOrderWa', 'class' => 'mb-3']) ?>

                <div class="d-grid gap-2">
                    <a href="<?= site_url('langganan') ?>" class="btn btn-primary btn-sm fw-semibold py-2">
                        <i class="bi bi-receipt-cutoff me-1"></i>Buat Invoice &amp; Upload Bukti Transfer
                    </a>
                    <button type="button" id="accountSendWaBtn" class="btn btn-outline-success btn-sm fw-semibold py-2">
                        <i class="bi bi-whatsapp me-1"></i>Kirim Cepat ke WhatsApp Admin (Auto Invoice)
                    </button>
                    <div id="accWaOrderStatus" class="small d-none"></div>
                    <a href="<?= site_url('referral') ?>" class="btn btn-outline-danger btn-sm fw-semibold py-2">
                        <i class="bi bi-gift-fill me-1"></i>Ajak Teman Dapat Bonus Hari
                    </a>
                    <?php if ((new \App\Models\VoucherModel())->hasAssignedVouchers((int) session()->get('user_id'))): ?>
                        <a href="<?= site_url('voucher-saya') ?>" class="btn btn-warning text-dark btn-sm fw-semibold py-2">
                            <i class="bi bi-ticket-perforated-fill me-1"></i>Voucher Mitra &amp; Laporan Komisi
                        </a>
                    <?php endif; ?>
                </div>
                <div class="text-muted text-center mt-2" style="font-size:0.72rem;">
                    Kode voucher yang divalidasi langsung memotong harga pada invoice &amp; pesan WhatsApp Admin.
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Paling Bawah: Riwayat Log Aktivitas & Riwayat Login Terakhir -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-casn p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-activity text-primary me-2"></i>Riwayat Semua Aktivitas (Database Log)</h2>
                        <p class="small text-muted mb-0">Mencatat login, logout, latihan bank soal, tryout CAT, perubahan profil, hingga aksi admin.</p>
                    </div>
                    <?php if ($isAdmin): ?>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= site_url('akun') ?>" class="btn <?= ! $showAllLogs ? 'btn-primary' : 'btn-outline-primary' ?>">Aktivitas Saya</a>
                            <a href="<?= site_url('akun?scope=all') ?>" class="btn <?= $showAllLogs ? 'btn-primary' : 'btn-outline-primary' ?>">Semua User</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Filter Logs -->
                <form method="get" action="<?= site_url('akun') ?>" class="row g-2 mb-3">
                    <?php if ($showAllLogs): ?>
                        <input type="hidden" name="scope" value="all">
                    <?php endif; ?>
                    <div class="col-md-4">
                        <select name="module" class="form-select form-select-sm">
                            <option value="">Semua Modul</option>
                            <option value="auth" <?= $logFilters['module'] === 'auth' ? 'selected' : '' ?>>Autentikasi (Login/Logout)</option>
                            <option value="tryout" <?= $logFilters['module'] === 'tryout' ? 'selected' : '' ?>>Simulasi CAT / Tryout</option>
                            <option value="daily_quiz" <?= $logFilters['module'] === 'daily_quiz' ? 'selected' : '' ?>>Daily Quiz</option>
                            <option value="bank_soal" <?= $logFilters['module'] === 'bank_soal' ? 'selected' : '' ?>>Bank Soal &amp; Latihan</option>
                            <option value="materi" <?= $logFilters['module'] === 'materi' ? 'selected' : '' ?>>Materi Belajar</option>
                            <option value="referensi" <?= $logFilters['module'] === 'referensi' ? 'selected' : '' ?>>Kisi-Kisi &amp; Referensi</option>
                            <option value="billing" <?= $logFilters['module'] === 'billing' ? 'selected' : '' ?>>Langganan &amp; Invoice</option>
                            <option value="referral" <?= $logFilters['module'] === 'referral' ? 'selected' : '' ?>>Referral</option>
                            <option value="profile" <?= $logFilters['module'] === 'profile' ? 'selected' : '' ?>>Profil Akun</option>
                            <option value="admin_soal" <?= $logFilters['module'] === 'admin_soal' ? 'selected' : '' ?>>Kelola Soal (Admin)</option>
                            <option value="admin_user" <?= $logFilters['module'] === 'admin_user' ? 'selected' : '' ?>>Kelola User &amp; Pengaturan (Admin)</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="q" value="<?= esc($logFilters['q']) ?>" class="form-control form-control-sm" placeholder="Cari deskripsi aktivitas...">
                    </div>
                    <div class="col-md-3 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                        <a href="<?= site_url('akun' . ($showAllLogs ? '?scope=all' : '')) ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <?php if ($showAllLogs): ?>
                                    <th>User</th>
                                <?php endif; ?>
                                <th>Aksi</th>
                                <th>Aktivitas</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="<?= $showAllLogs ? 5 : 4 ?>" class="text-center py-4 text-muted">Belum ada aktivitas sesuai filter.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <?php $badge = ActivityLogger::actionBadge($log['action']); ?>
                                    <tr>
                                        <td class="text-nowrap text-muted" style="font-size:0.78rem;"><?= esc($log['created_at']) ?></td>
                                        <?php if ($showAllLogs): ?>
                                            <td class="text-nowrap fw-semibold"><?= esc($log['username'] ?? 'Guest') ?></td>
                                        <?php endif; ?>
                                        <td class="text-nowrap">
                                            <span class="badge badge-soft-<?= esc($badge['color']) ?>">
                                                <i class="bi <?= esc($badge['icon']) ?> me-1"></i><?= esc($badge['label']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div><?= esc($log['description']) ?></div>
                                            <?php if (! empty($log['user_agent'])): ?>
                                                <div class="text-muted text-truncate" style="max-width:340px;font-size:0.72rem;" title="<?= esc($log['user_agent']) ?>">
                                                    <?= esc($log['user_agent']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-nowrap text-muted" style="font-size:0.78rem;"><?= esc($log['ip_address'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $logPager->links('logs', 'bootstrap_full') ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-casn p-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-shield-lock-fill text-success me-2"></i>Riwayat Login Terakhir</h2>
                <div class="d-flex flex-column gap-2 small">
                    <?php if (empty($loginHistory)): ?>
                        <div class="text-muted">Belum ada catatan login.</div>
                    <?php else: ?>
                        <?php foreach ($loginHistory as $lh): ?>
                            <?php $lb = ActivityLogger::actionBadge($lh['action']); ?>
                            <div class="p-2 px-3 rounded-3 bg-light border">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-soft-<?= esc($lb['color']) ?>"><?= esc($lb['label']) ?></span>
                                    <span class="text-muted" style="font-size:0.74rem;"><?= esc($lh['created_at']) ?></span>
                                </div>
                                <div class="text-muted" style="font-size:0.76rem;">IP: <?= esc($lh['ip_address'] ?? '-') ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const waFallback = '<?= esc($waMeFallbackNumber ?? '') ?>';
    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
    const useMobileFallback = Boolean(isMobile && waFallback);
    const btn = document.getElementById('accountSendWaBtn');
    const statusEl = document.getElementById('accWaOrderStatus');
    const voucherInput = document.getElementById('accVoucherInput');
    const voucherBtn   = document.getElementById('accVoucherBtn');
    const voucherFb    = document.getElementById('accVoucherFeedback');
    const sumBaseEl    = document.getElementById('accSumBase');
    const sumDiscRow   = document.getElementById('accSumDiscRow');
    const sumDiscLbl   = document.getElementById('accSumDiscLbl');
    const sumDiscEl    = document.getElementById('accSumDisc');
    const sumBonusRow  = document.getElementById('accSumBonusRow');
    const sumBonusEl   = document.getElementById('accSumBonus');
    const sumFinalEl   = document.getElementById('accSumFinal');

    let accCsrfName = '<?= csrf_token() ?>';
    let accCsrfHash = '<?= csrf_hash() ?>';

    function resetAccPriceSummary() {
        const pkg = document.querySelector('.acc-renew-pkg:checked');
        const lbl = pkg?.dataset.priceLabel || 'Rp 0';
        if (sumBaseEl)  sumBaseEl.textContent  = lbl;
        if (sumFinalEl) sumFinalEl.textContent = lbl;
        sumDiscRow?.classList.add('d-none');
        sumBonusRow?.classList.add('d-none');
    }

    async function evaluateAccVoucher(showEmptyMsg = false) {
        const pkg    = document.querySelector('.acc-renew-pkg:checked');
        const pkgKey = pkg?.value || '';
        const code   = (voucherInput?.value || '').trim().toUpperCase();
        if (voucherInput) voucherInput.value = code;

        resetAccPriceSummary();
        if (!code) {
            voucherInput?.classList.remove('is-valid', 'is-invalid');
            if (voucherFb) {
                voucherFb.className = showEmptyMsg ? 'small mt-1 text-muted' : 'small mt-1';
                voucherFb.textContent = showEmptyMsg ? 'Masukkan kode voucher terlebih dahulu.' : '';
            }
            return;
        }

        const origBtnHtml = voucherBtn ? voucherBtn.innerHTML : '';
        if (voucherBtn) {
            voucherBtn.disabled = true;
            voucherBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        }
        try {
            const body = { package_key: pkgKey, voucher_code: code };
            body[accCsrfName] = accCsrfHash;

            const res = await fetch('<?= site_url('langganan/cek-voucher') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': accCsrfHash
                },
                body: JSON.stringify(body)
            });
            const d = await res.json();
            if (d && d.csrf_hash) {
                accCsrfHash = d.csrf_hash;
                document.querySelectorAll(`input[name="${accCsrfName}"]`).forEach(el => { el.value = accCsrfHash; });
            }

            const escAccHtml = (s) => { const el = document.createElement('div'); el.textContent = String(s ?? ''); return el.innerHTML; };
            if (res.ok && d && d.valid) {
                voucherInput?.classList.remove('is-invalid');
                voucherInput?.classList.add('is-valid');
                if (voucherFb) {
                    voucherFb.className = 'small mt-1 text-success fw-semibold';
                    voucherFb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Voucher <code>${escAccHtml(d.voucher_code)}</code> valid (${escAccHtml(d.benefit_label || 'Aktif')})!`;
                }
                if (sumBaseEl && d.base_formatted) sumBaseEl.textContent = d.base_formatted;
                if (d.discount_amount > 0) {
                    sumDiscRow?.classList.remove('d-none');
                    if (sumDiscLbl) sumDiscLbl.textContent = `Diskon (${d.voucher_code}):`;
                    if (sumDiscEl)  sumDiscEl.textContent  = '- ' + d.disc_formatted;
                }
                if (d.bonus_days > 0) {
                    sumBonusRow?.classList.remove('d-none');
                    if (sumBonusEl) sumBonusEl.textContent = '+' + d.bonus_days + ' Hari';
                }
                if (sumFinalEl) {
                    sumFinalEl.textContent = d.final_amount === 0 ? 'GRATIS (Rp 0)' : d.final_formatted;
                }
            } else {
                voucherInput?.classList.remove('is-valid');
                voucherInput?.classList.add('is-invalid');
                if (voucherFb) {
                    voucherFb.className = 'small mt-1 text-danger fw-semibold';
                    voucherFb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>${escAccHtml((d && (d.error || d.message)) || 'Kode voucher tidak valid.')}`;
                }
            }
        } catch (_) {
            if (voucherFb) {
                voucherFb.className = 'small mt-1 text-danger';
                voucherFb.textContent = 'Gagal memeriksa kode voucher. Coba lagi.';
            }
        } finally {
            if (voucherBtn) {
                voucherBtn.disabled = false;
                voucherBtn.innerHTML = origBtnHtml;
            }
        }
    }

    voucherBtn?.addEventListener('click', () => evaluateAccVoucher(true));
    voucherInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            evaluateAccVoucher(true);
        }
    });
    voucherInput?.addEventListener('input', () => {
        voucherInput.classList.remove('is-valid', 'is-invalid');
        if (!voucherInput.value.trim()) {
            resetAccPriceSummary();
            if (voucherFb) voucherFb.textContent = '';
        }
    });
    document.querySelectorAll('.acc-renew-pkg').forEach(r => {
        r.addEventListener('change', () => {
            if ((voucherInput?.value || '').trim()) {
                evaluateAccVoucher(false);
            } else {
                resetAccPriceSummary();
            }
        });
    });

    btn?.addEventListener('click', async () => {
        const pkgKey      = document.querySelector('.acc-renew-pkg:checked')?.value || '5d';
        const voucherCode = (voucherInput?.value || '').trim().toUpperCase();
        const tsEnabled   = <?= turnstile_enabled() ? 'true' : 'false' ?>;
        const tsToken     = (document.querySelector('#turnstileAccountOrderWa input[name="cf-turnstile-response"]')?.value || '').trim();

        if (tsEnabled && !tsToken) {
            if (statusEl) {
                statusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                statusEl.textContent = 'Selesaikan verifikasi keamanan (CAPTCHA) terlebih dahulu sebelum melanjutkan.';
            }
            return;
        }

        const waTab       = window.open('about:blank', '_blank');
        const origHtml    = btn.innerHTML;
        btn.disabled      = true;
        btn.innerHTML     = '<span class="spinner-border spinner-border-sm me-1"></span>Mencatat invoice...';

        try {
            const payload = {
                package_key: pkgKey,
                voucher_code: voucherCode,
                'cf-turnstile-response': tsToken
            };
            payload[accCsrfName] = accCsrfHash;

            const res = await fetch('<?= site_url('langganan/order-wa') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': accCsrfHash
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.csrf_hash) {
                accCsrfHash = data.csrf_hash;
                document.querySelectorAll(`input[name="${accCsrfName}"]`).forEach(el => { el.value = accCsrfHash; });
            }

            if (!data.ok) {
                if (waTab) waTab.close();
                if (statusEl) {
                    statusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                    statusEl.textContent = data.error || 'Gagal mencatat invoice.';
                }
                return;
            }

            if (data.approved) {
                if (waTab) waTab.close();
                if (statusEl) {
                    statusEl.className = 'alert alert-success py-2 px-3 small mb-0';
                    statusEl.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Voucher 100% berhasil! Invoice <strong>${data.invoice_code}</strong> otomatis LUNAS &amp; masa aktif diperpanjang (${data.extend_label || data.package_label}). Memuat ulang...`;
                }
                setTimeout(() => window.location.reload(), 1400);
                return;
            }

            const targetUrl = useMobileFallback ? (data.wa_fallback_url || data.wa_url) : data.wa_url;
            if (statusEl) {
                statusEl.className = 'alert alert-success py-2 px-3 small mb-0';
                statusEl.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Invoice <strong>${data.invoice_code}</strong> (${data.final_formatted}) tercatat di sistem! <a href="${targetUrl}" target="_blank" rel="noopener noreferrer" class="fw-bold">Buka WA</a>`;
            }

            if (waTab) {
                waTab.location.href = targetUrl;
            } else {
                window.location.href = targetUrl;
            }
        } catch (_) {
            if (waTab) waTab.close();
            if (statusEl) {
                statusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                statusEl.textContent = 'Gagal terhubung ke server. Coba lagi.';
            }
        } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
            if (window.turnstile) {
                const accWidget = document.getElementById('turnstileAccountOrderWa');
                if (accWidget) {
                    try { window.turnstile.reset(accWidget); } catch (_) {}
                }
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>

