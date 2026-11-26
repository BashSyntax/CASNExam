<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors                = session()->getFlashdata('errors') ?? [];
$allowSelfRegistration = (bool) ($allowSelfRegistration ?? true);
$hardwareBindMode      = (string) ($hardwareBindMode ?? 'strict');
$adminWhatsapp         = (string) ($adminWhatsapp ?? '085155226633');
$waMeNumber            = (string) ($waMeNumber ?? '6285155226633');
$waIsUsername          = (bool) ($waIsUsername ?? false);
$renewalPackages       = $renewalPackages ?? \App\Models\SettingModel::getRenewalPackages();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card card-casn p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-primary bg-gradient text-white mb-3" style="width:58px;height:58px;">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Masuk ke Portal CASNEXAM</h1>
                    <p class="small text-muted mb-0">
                        Setiap akun peserta terikat ke <strong>1 Perangkat (Hardware)</strong> terdaftar.
                    </p>
                </div>

                <!-- Kode Hardware Perangkat Ini (Copyable) -->
                <div class="bg-primary-subtle bg-opacity-50 border border-primary-subtle rounded-3 p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold text-primary">
                            <i class="bi bi-cpu-fill me-1"></i>Kode Perangkat &amp; Browser Ini
                        </span>
                        <span class="badge bg-primary" style="font-size:0.68rem;">1 Akun = 1 Perangkat</span>
                    </div>
                    <div class="input-group input-group-sm my-2">
                        <input type="text" id="hwCodeDisplay" class="form-control fw-bold font-monospace bg-white text-dark"
                               value="Mendeteksi perangkat..." readonly>
                        <button type="button" id="copyHwBtn" class="btn btn-primary fw-semibold px-3" disabled>
                            <i class="bi bi-clipboard me-1"></i>Salin Kode
                        </button>
                    </div>
                    <div id="hwLabelDisplay" class="text-muted" style="font-size:0.74rem;">
                        <i class="bi bi-laptop me-1"></i>Membaca spesifikasi perangkat...
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-primary-subtle gap-2">
                        <span class="text-muted" style="font-size:0.72rem;">Perangkat belum terdaftar / ganti laptop?</span>
                        <button type="button" id="openHwReqBtn"
                                class="btn <?= session()->getFlashdata('show_hw_request_hint') ? 'btn-warning text-dark' : 'btn-outline-primary' ?> btn-sm py-0 px-2 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#hwRequestModal" style="font-size:0.75rem;">
                            <i class="bi bi-send me-1"></i>Ajukan Perangkat
                        </button>
                    </div>
                </div>

                <?php $pubInv = session()->getFlashdata('public_invoice'); ?>
                <?php if (is_array($pubInv)): ?>
                    <?php
                    $pubMsg = "Halo Admin CASNEXAM, saya konfirmasi pembayaran perpanjangan:\n"
                        . "- Kode Invoice: " . ($pubInv['invoice_code'] ?? '') . "\n"
                        . "- Akun: @" . ($pubInv['username'] ?? '') . "\n"
                        . "- Paket: " . ($pubInv['package_label'] ?? '') . "\n"
                        . "- Total Bayar: " . \App\Models\SubscriptionPackageModel::formatRupiah((int) ($pubInv['final_amount'] ?? 0))
                        . (! empty($pubInv['voucher_code']) ? ' [Voucher: ' . $pubInv['voucher_code'] . ']' : '') . "\n"
                        . "Mohon bantuannya untuk verifikasi. Terima kasih.";
                    $pubWaUrl = (new \App\Models\SettingModel())->buildWhatsappUrl($pubMsg);
                    ?>
                    <div class="alert alert-success small rounded-3 border-success">
                        <div class="fw-bold mb-1"><i class="bi bi-receipt-cutoff me-1"></i>Invoice <?= esc($pubInv['invoice_code']) ?> Siap Dibayar</div>
                        <div class="mb-2">
                            Akun <code>@<?= esc($pubInv['username']) ?></code> &bull; <?= esc($pubInv['package_label']) ?> &bull;
                            <strong><?= esc(\App\Models\SubscriptionPackageModel::formatRupiah((int) $pubInv['final_amount'])) ?></strong>
                        </div>
                        <a href="<?= esc($pubWaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i>Konfirmasi Invoice ke WhatsApp Admin
                        </a>
                    </div>
                <?php endif; ?>

                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="loginForm" method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="hardware_code" id="hardwareCodeInput" value="">
                    <input type="hidden" name="hardware_label" id="hardwareLabelInput" value="">

                    <div class="mb-3">
                        <label for="identity" class="form-label small fw-semibold">Username atau Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="identity" name="identity"
                                   value="<?= esc(old('identity')) ?>" placeholder="Masukkan username atau email" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small fw-semibold mb-0">Kata Sandi</label>
                            <a href="<?= site_url('lupa-sandi') ?>" class="small text-decoration-none fw-medium">Lupa Kata Sandi?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        </div>
                    </div>

                    <?= turnstile_widget('login', ['id' => 'turnstileLogin', 'class' => 'mb-3']) ?>

                    <button type="submit" id="loginSubmitBtn" class="btn btn-primary w-100 fw-semibold py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                    </button>
                </form>

                <?php if ($allowSelfRegistration): ?>
                    <div class="text-center small mb-4">
                        Belum punya akun?
                        <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Gratis</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary border-0 rounded-3 small text-center py-2 mb-4">
                        <i class="bi bi-lock-fill me-1"></i>
                        Pendaftaran akun baru hanya dilakukan oleh <strong>Administrator</strong>.
                    </div>
                <?php endif; ?>

                <!-- Tombol Perpanjang Masa Aktif via WhatsApp -->
                <div class="d-grid mb-4">
                    <button type="button" id="openRenewModalBtn"
                            class="btn <?= session()->getFlashdata('show_renew_hint') ? 'btn-success' : 'btn-outline-success' ?> btn-sm fw-semibold py-2"
                            data-bs-toggle="modal" data-bs-target="#renewWaModal">
                        <i class="bi bi-whatsapp me-1"></i>Perpanjang Masa Aktif Akun via WhatsApp
                    </button>
                </div>

                <?php if (ENVIRONMENT !== 'production'): ?>
                <!-- Demo Accounts Quick Info (Otomatis disembunyikan saat mode production) -->
                <div class="bg-light rounded-3 p-3 border small">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i>Akun Demo Siap Pakai:</span>
                        <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.65rem;">DEV / NON-PROD</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="badge bg-dark">Admin</span>
                            <code>admin</code> / <code>admin123</code>
                            <span class="text-muted" style="font-size:0.72rem;">(Bebas lock)</span>
                        </div>
                        <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2 demo-fill" data-user="admin" data-pass="admin123">Isi</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-success-subtle text-success">Peserta</span>
                            <code>peserta</code> / <code>peserta123</code>
                            <span class="text-muted" style="font-size:0.72rem;">(<?= $hardwareBindMode === 'strict' ? 'Wajib daftar HW' : 'Auto-bind' ?>)</span>
                        </div>
                        <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 demo-fill" data-user="peserta" data-pass="peserta123">Isi</button>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (ENVIRONMENT === 'development' && ! empty($devLanUrls)): ?>
                    <div class="bg-info-subtle bg-opacity-50 rounded-3 p-3 border border-info-subtle small mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-info-emphasis">
                                <i class="bi bi-wifi me-1"></i>Akses dari HP (Mode Development)
                            </span>
                            <span class="badge bg-info text-dark" style="font-size:0.65rem;">DEV ONLY</span>
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <?php foreach ($devLanUrls as $lan): ?>
                                <div class="d-flex justify-content-between align-items-center gap-2 bg-white rounded-2 px-2 py-1 border">
                                    <div class="text-truncate">
                                        <span class="badge bg-light text-muted border me-1" style="font-size:0.66rem;"><?= esc($lan['iface']) ?></span>
                                        <a href="<?= esc($lan['url']) ?>" class="font-monospace fw-bold text-decoration-none text-dark" style="font-size:0.78rem;">
                                            <?= esc($lan['url']) ?>
                                        </a>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 copy-pay-btn flex-shrink-0"
                                            data-copy="<?= esc($lan['url']) ?>" title="Salin alamat akses HP">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="text-muted mt-2" style="font-size:0.7rem;">
                            Pastikan HP terhubung ke WiFi yang sama &amp; jalankan <code>php spark serve --host 0.0.0.0 --port 8080</code>.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajukan Daftar / Ganti Perangkat -->
<div class="modal fade" id="hwRequestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="post" action="<?= site_url('hardware-request') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="hardware_code" id="reqHwCodeInput" value="">
                <input type="hidden" name="hardware_label" id="reqHwLabelInput" value="">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cpu-fill text-primary me-2"></i>Ajukan Daftar / Ganti Perangkat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-primary border-0 small rounded-3 mb-3">
                        <div class="fw-bold mb-1">Perangkat yang Diajukan:</div>
                        <code id="modalHwCodePreview" class="fs-6 fw-bold">Mendeteksi...</code>
                        <div id="modalHwLabelPreview" class="text-muted mt-1" style="font-size:0.74rem;">-</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username atau Email Akun *</label>
                        <input type="text" name="identity" id="reqIdentityInput" class="form-control form-control-sm"
                               value="<?= esc(old('identity')) ?>" placeholder="Masukkan username/email akun Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Akun (Verifikasi Pemilik) *</label>
                        <input type="password" name="password" class="form-control form-control-sm" placeholder="Masukkan kata sandi akun Anda" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Alasan Pengajuan *</label>
                        <textarea name="reason" rows="3" class="form-control form-control-sm" required
                                  placeholder="Contoh: Pendaftaran perangkat pertama / Ganti laptop baru karena laptop lama rusak"></textarea>
                    </div>
                    <?= turnstile_widget('hardware_request', ['id' => 'turnstileHwReq', 'class' => 'mt-3 mb-0']) ?>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-4">
                        <i class="bi bi-send-check me-1"></i>Kirim Pengajuan ke Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Perpanjang Masa Aktif via Invoice & WhatsApp -->
<div class="modal fade" id="renewWaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-success">
                    <i class="bi bi-receipt-cutoff me-2"></i>Perpanjang Masa Aktif Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?= site_url('perpanjang-order') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <p class="small text-muted mb-2">
                                Buat invoice resmi (mendukung kode voucher &amp; upload bukti bayar) atau langsung hubungi WA Admin (<strong><?= esc($adminWhatsapp) ?></strong>).
                            </p>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Username / Email Akun Anda *</label>
                                <input type="text" name="identity" id="renewUsernameInput" class="form-control form-control-sm"
                                       value="<?= esc(session()->getFlashdata('expired_username') ?: old('identity')) ?>"
                                       placeholder="Contoh: budi_asn" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold d-block mb-1">Pilih Paket Tambah Masa Aktif:</label>
                                <div class="row g-2">
                                    <?php foreach ($renewalPackages as $idx => $pkg): ?>
                                        <div class="col-6">
                                            <label class="d-block p-2 px-3 rounded-3 border h-100 bg-light" style="cursor:pointer;">
                                                <div class="form-check m-0">
                                                    <input class="form-check-input login-renew-pkg" type="radio" name="package_key"
                                                           value="<?= esc($pkg['key']) ?>"
                                                           data-label="<?= esc($pkg['label']) ?> (<?= esc($pkg['price_label']) ?>)"
                                                           data-price="<?= (int) $pkg['price'] ?>"
                                                           data-price-label="<?= esc($pkg['price_label']) ?>"
                                                           <?= $idx === 1 ? 'checked' : '' ?>>
                                                    <span class="form-check-label d-block">
                                                        <span class="fw-bold small d-block"><?= esc($pkg['label']) ?></span>
                                                        <span class="text-success fw-bold small"><?= esc($pkg['price_label']) ?></span>
                                                    </span>
                                                </div>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <label class="form-label small fw-semibold mb-1">Kode Voucher (Opsional)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="voucher_code" id="loginVoucherInput" class="form-control text-uppercase font-monospace" placeholder="CASN2026">
                                        <button type="button" id="loginCheckVoucherBtn" class="btn btn-outline-primary fw-semibold">Terapkan</button>
                                    </div>
                                    <div id="loginVoucherFeedback" class="mt-1" style="font-size:0.73rem;"></div>
                                </div>
                                <div class="col-5">
                                    <label class="form-label small fw-semibold mb-1">Bukti Bayar (Opsional)</label>
                                    <input type="file" name="proof_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                                </div>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="proof_note" class="form-control form-control-sm" placeholder="Catatan transfer / nama pengirim (opsional)">
                            </div>
                            <!-- Live Price & Discount Summary -->
                            <div class="p-2 px-3 rounded-3 bg-light border small mb-3">
                                <div class="d-flex justify-content-between text-muted">
                                    <span>Harga Paket:</span>
                                    <span id="loginSumBase">Rp 5.000</span>
                                </div>
                                <div id="loginSumDiscRow" class="d-flex justify-content-between text-danger d-none">
                                    <span id="loginSumDiscLabel">Potongan Voucher:</span>
                                    <span id="loginSumDisc">- Rp 0</span>
                                </div>
                                <div id="loginSumBonusRow" class="d-flex justify-content-between text-info-emphasis d-none">
                                    <span>Bonus Masa Aktif:</span>
                                    <strong id="loginSumBonus">+0 Hari</strong>
                                </div>
                                <div class="d-flex justify-content-between fw-bold border-top mt-1 pt-1">
                                    <span>Total Bayar:</span>
                                    <span id="loginSumFinal" class="text-success fs-6">Rp 5.000</span>
                                </div>
                            </div>
                            <?= turnstile_widget('public_order', ['id' => 'turnstilePublicOrder', 'class' => 'mb-3']) ?>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-sm fw-semibold py-2">
                                    <i class="bi bi-receipt me-1"></i>Buat Invoice &amp; Kirim Bukti ke Admin
                                </button>
                                <button type="button" id="loginSendWaBtn" class="btn btn-outline-success btn-sm fw-semibold py-2">
                                    <i class="bi bi-whatsapp me-1"></i>Atau Langsung Chat WhatsApp Admin (Otomatis Catat Invoice)
                                </button>
                                <div id="loginWaOrderStatus" class="small d-none"></div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="p-3 rounded-3 bg-light border h-100 small">
                                <div class="fw-bold text-success mb-2"><i class="bi bi-bank2 me-1"></i>Tujuan Pembayaran Resmi</div>
                                <?php if (! empty($paymentAccounts)): ?>
                                    <div class="table-responsive mb-2">
                                        <table class="table table-sm table-bordered align-middle bg-white mb-0" style="font-size:0.74rem;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Jenis</th>
                                                    <th>No Akun &amp; Atas Nama</th>
                                                    <th class="text-center" style="width:52px;">Copy</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($paymentAccounts as $acc): ?>
                                                    <tr>
                                                        <td class="fw-bold"><?= esc($acc['account_type']) ?></td>
                                                        <td>
                                                            <div class="font-monospace fw-bold text-primary"><?= esc($acc['account_number']) ?></div>
                                                            <div class="text-muted">a.n. <?= esc($acc['account_holder']) ?></div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-1 copy-pay-btn"
                                                                    data-copy="<?= esc($acc['account_number']) ?>" title="Salin nomor akun">
                                                                <i class="bi bi-clipboard"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                                <?php if (! empty($paymentBankInfo)): ?>
                                    <div style="white-space: pre-line; font-size: 0.74rem;"><?= esc($paymentBankInfo) ?></div>
                                <?php endif; ?>
                                <?php if (! empty($paymentQrisImage)): ?>
                                    <div class="text-center mt-3">
                                        <img src="<?= base_url($paymentQrisImage) ?>" alt="QRIS" class="img-fluid rounded-2 border bg-white p-1" style="max-height:175px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/hardware-id.js') ?>"></script>
<script>
(() => {
    const displayEl = document.getElementById('hwCodeDisplay');
    const labelEl = document.getElementById('hwLabelDisplay');
    const hiddenCode = document.getElementById('hardwareCodeInput');
    const hiddenLabel = document.getElementById('hardwareLabelInput');
    const reqHiddenCode = document.getElementById('reqHwCodeInput');
    const reqHiddenLabel = document.getElementById('reqHwLabelInput');
    const modalPreviewCode = document.getElementById('modalHwCodePreview');
    const modalPreviewLabel = document.getElementById('modalHwLabelPreview');
    const copyBtn = document.getElementById('copyHwBtn');

    CasnHardware.collect().then(({ code, label }) => {
        displayEl.value = code;
        hiddenCode.value = code;
        hiddenLabel.value = label;
        if (reqHiddenCode) reqHiddenCode.value = code;
        if (reqHiddenLabel) reqHiddenLabel.value = label;
        if (modalPreviewCode) modalPreviewCode.textContent = code;
        if (modalPreviewLabel) modalPreviewLabel.textContent = label;
        labelEl.innerHTML = `<i class="bi bi-laptop me-1"></i>${label}`;
        copyBtn.disabled = false;
    });

    const openBtn = document.getElementById('openHwReqBtn');
    if (openBtn) {
        openBtn.addEventListener('click', () => {
            const loginId = document.getElementById('identity').value;
            const reqId = document.getElementById('reqIdentityInput');
            if (loginId && reqId && !reqId.value) reqId.value = loginId;
        });
    }

    copyBtn.addEventListener('click', async () => {
        const val = displayEl.value;
        try {
            await navigator.clipboard.writeText(val);
        } catch (_) {
            displayEl.select();
            document.execCommand('copy');
        }
        const orig = copyBtn.innerHTML;
        copyBtn.classList.remove('btn-primary');
        copyBtn.classList.add('btn-success');
        copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        setTimeout(() => {
            copyBtn.classList.remove('btn-success');
            copyBtn.classList.add('btn-primary');
            copyBtn.innerHTML = orig;
        }, 1800);
    });

    document.querySelectorAll('.demo-fill').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('identity').value = btn.dataset.user;
            document.getElementById('password').value = btn.dataset.pass;
        });
    });

    // Create DB Invoice + Open WhatsApp Admin from Login Modal
    const waFallback = '<?= esc($waMeFallbackNumber ?? '') ?>';
    const isMobileDevice = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
    const useMobileFallback = Boolean(isMobileDevice && waFallback);
    const sendWaBtn = document.getElementById('loginSendWaBtn');
    const waStatusEl = document.getElementById('loginWaOrderStatus');
    let loginCsrfName = '<?= csrf_token() ?>';
    let loginCsrfHash = '<?= csrf_hash() ?>';

    // Live Voucher Checker & Price Summary in Login Renewal Modal
    const voucherInput   = document.getElementById('loginVoucherInput');
    const voucherBtn     = document.getElementById('loginCheckVoucherBtn');
    const voucherFb      = document.getElementById('loginVoucherFeedback');
    const sumBaseEl      = document.getElementById('loginSumBase');
    const sumDiscRow     = document.getElementById('loginSumDiscRow');
    const sumDiscLbl     = document.getElementById('loginSumDiscLabel');
    const sumDiscEl      = document.getElementById('loginSumDisc');
    const sumBonusRow    = document.getElementById('loginSumBonusRow');
    const sumBonusEl     = document.getElementById('loginSumBonus');
    const sumFinalEl     = document.getElementById('loginSumFinal');

    function resetLoginPriceSummary() {
        const pkg = document.querySelector('.login-renew-pkg:checked');
        const lbl = pkg?.dataset.priceLabel || 'Rp 0';
        if (sumBaseEl)  sumBaseEl.textContent  = lbl;
        if (sumFinalEl) sumFinalEl.textContent = lbl;
        sumDiscRow?.classList.add('d-none');
        sumBonusRow?.classList.add('d-none');
    }

    async function evaluateLoginVoucher(showEmptyMsg = false) {
        const pkg = document.querySelector('.login-renew-pkg:checked');
        const pkgKey = pkg?.value || '';
        const code = (voucherInput?.value || '').trim().toUpperCase();
        if (voucherInput) voucherInput.value = code;

        resetLoginPriceSummary();
        if (!code) {
            if (voucherFb) {
                voucherFb.className = showEmptyMsg ? 'mt-1 text-muted' : 'mt-1';
                voucherFb.textContent = showEmptyMsg ? 'Masukkan kode voucher terlebih dahulu.' : '';
            }
            return;
        }

        if (voucherBtn) {
            voucherBtn.disabled = true;
            voucherBtn.textContent = '...';
        }
        try {
            const body = { package_key: pkgKey, voucher_code: code };
            body[loginCsrfName] = loginCsrfHash;
            const res = await fetch('<?= site_url('perpanjang-cek-voucher') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': loginCsrfHash
                },
                body: JSON.stringify(body)
            });
            const d = await res.json();
            if (d.csrf_hash) {
                loginCsrfHash = d.csrf_hash;
                document.querySelectorAll(`input[name="${loginCsrfName}"]`).forEach(el => { el.value = loginCsrfHash; });
            }

            const escLoginHtml = (s) => { const el = document.createElement('div'); el.textContent = String(s ?? ''); return el.innerHTML; };
            if (d.valid) {
                if (voucherFb) {
                    voucherFb.className = 'mt-1 text-success fw-semibold';
                    voucherFb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Voucher <code>${escLoginHtml(d.voucher_code)}</code> diterapkan (${escLoginHtml(d.benefit_label || 'Aktif')})!`;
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
                if (voucherFb) {
                    voucherFb.className = 'mt-1 text-danger fw-semibold';
                    voucherFb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>${escLoginHtml(d.error || 'Kode voucher tidak valid.')}`;
                }
            }
        } catch (_) {
            if (voucherFb) {
                voucherFb.className = 'mt-1 text-danger';
                voucherFb.textContent = 'Gagal memeriksa kode voucher.';
            }
        } finally {
            if (voucherBtn) {
                voucherBtn.disabled = false;
                voucherBtn.textContent = 'Terapkan';
            }
        }
    }

    voucherBtn?.addEventListener('click', () => evaluateLoginVoucher(true));
    voucherInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            evaluateLoginVoucher(true);
        }
    });
    voucherInput?.addEventListener('input', () => {
        if (!voucherInput.value.trim()) {
            resetLoginPriceSummary();
            if (voucherFb) voucherFb.textContent = '';
        }
    });
    document.querySelectorAll('.login-renew-pkg').forEach(r => {
        r.addEventListener('change', () => {
            if ((voucherInput?.value || '').trim()) {
                evaluateLoginVoucher(false);
            } else {
                resetLoginPriceSummary();
            }
        });
    });
    resetLoginPriceSummary();

    document.getElementById('openRenewModalBtn')?.addEventListener('click', () => {
        const loginId = document.getElementById('identity').value;
        const renewIn = document.getElementById('renewUsernameInput');
        if (loginId && renewIn && !renewIn.value) renewIn.value = loginId;
    });

    sendWaBtn?.addEventListener('click', async () => {
        const unameEl = document.getElementById('renewUsernameInput');
        const uname = (unameEl?.value || '').trim();
        if (!uname) {
            if (waStatusEl) {
                waStatusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                waStatusEl.textContent = 'Isi Username atau Email akun Anda terlebih dahulu.';
            }
            unameEl?.focus();
            return;
        }

        const checkedPkg = document.querySelector('.login-renew-pkg:checked');
        const pkgKey = checkedPkg?.value || '5d';
        const voucherVal = (document.querySelector('#renewWaModal input[name="voucher_code"]')?.value || '').trim();
        const noteVal = (document.querySelector('#renewWaModal input[name="proof_note"]')?.value || '').trim();
        const hw = hiddenCode.value || '-';
        const tsEnabled = <?= turnstile_enabled() ? 'true' : 'false' ?>;
        const tsTokenInput = document.querySelector('#renewWaModal input[name="cf-turnstile-response"]');
        const tsToken = (tsTokenInput?.value || '').trim();

        if (tsEnabled && !tsToken) {
            if (waStatusEl) {
                waStatusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                waStatusEl.textContent = 'Selesaikan verifikasi keamanan (CAPTCHA) terlebih dahulu sebelum melanjutkan.';
            }
            return;
        }

        // Open blank tab synchronously so browser does not block WhatsApp popup
        const waTab = window.open('about:blank', '_blank');
        const origHtml = sendWaBtn.innerHTML;
        sendWaBtn.disabled = true;
        sendWaBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mencatat invoice ke database...';

        try {
            const payload = {
                identity: uname,
                package_key: pkgKey,
                voucher_code: voucherVal,
                proof_note: noteVal,
                hardware_code: hw,
                'cf-turnstile-response': tsToken
            };
            payload[loginCsrfName] = loginCsrfHash;

            const res = await fetch('<?= site_url('perpanjang-order-wa') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': loginCsrfHash
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.csrf_hash) {
                loginCsrfHash = data.csrf_hash;
                document.querySelectorAll(`input[name="${loginCsrfName}"]`).forEach(el => { el.value = loginCsrfHash; });
            }

            if (!data.ok) {
                if (waTab) waTab.close();
                if (waStatusEl) {
                    waStatusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                    waStatusEl.textContent = data.error || 'Gagal mencatat invoice. Periksa data Anda.';
                }
                return;
            }

            if (data.approved) {
                if (waTab) waTab.close();
                if (waStatusEl) {
                    waStatusEl.className = 'alert alert-success py-2 px-3 small mb-0';
                    waStatusEl.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Voucher 100% lunas! Invoice <strong>${data.invoice_code}</strong> langsung aktif (${data.extend_label}). Silakan login.`;
                }
                return;
            }

            const targetUrl = useMobileFallback ? (data.wa_fallback_url || data.wa_url) : data.wa_url;
            if (waStatusEl) {
                waStatusEl.className = 'alert alert-success py-2 px-3 small mb-0';
                waStatusEl.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Invoice <strong>${data.invoice_code}</strong> (${data.final_formatted}) tercatat di sistem! Membuka WhatsApp Admin... <a href="${targetUrl}" target="_blank" rel="noopener noreferrer" class="fw-bold">Buka manual</a>`;
            }

            if (waTab) {
                waTab.location.href = targetUrl;
            } else {
                window.location.href = targetUrl;
            }
        } catch (_) {
            if (waTab) waTab.close();
            if (waStatusEl) {
                waStatusEl.className = 'alert alert-danger py-2 px-3 small mb-0';
                waStatusEl.textContent = 'Gagal terhubung ke server. Coba lagi.';
            }
        } finally {
            sendWaBtn.disabled = false;
            sendWaBtn.innerHTML = origHtml;
            if (window.turnstile) {
                const orderWidget = document.getElementById('turnstilePublicOrder');
                if (orderWidget) {
                    try { window.turnstile.reset(orderWidget); } catch (_) {}
                }
            }
        }
    });

    document.querySelectorAll('.copy-pay-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const val = btn.dataset.copy || '';
            try {
                await navigator.clipboard.writeText(val);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = val;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            const orig = btn.innerHTML;
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-success');
            btn.innerHTML = '<i class="bi bi-check2"></i>';
            setTimeout(() => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-primary');
                btn.innerHTML = orig;
            }, 1500);
        });
    });
})();
</script>
<?= $this->endSection() ?>
