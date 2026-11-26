<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-casn p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-success bg-gradient text-white mb-3" style="width:56px;height:56px;">
                        <i class="bi bi-person-plus-fill fs-2"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Buat Akun Peserta CASNEXAM</h1>
                    <p class="small text-muted mb-0">
                        Akun baru otomatis terikat ke <strong>1 Kode Hardware perangkat ini</strong> untuk keamanan ujian.
                    </p>
                </div>

                <div class="bg-light border rounded-3 p-3 mb-3 small">
                    <div class="fw-semibold text-primary mb-1"><i class="bi bi-cpu me-1"></i>Kode Perangkat &amp; Browser yang Akan Didaftarkan:</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <code id="regHwDisplay" class="fs-6 fw-bold text-dark">Mendeteksi...</code>
                        <span id="regHwStatusBadge" class="badge bg-success-subtle text-success">1 ID = 1 Device &amp; 1 WA</span>
                    </div>
                    <div id="regHwLabel" class="text-muted mt-1" style="font-size:0.75rem;">Membaca perangkat...</div>
                    <div class="text-muted mt-1 pt-1 border-top" style="font-size:0.72rem;">
                        <i class="bi bi-shield-lock text-success me-1"></i>Keamanan berlapis: <strong>1 Perangkat/Browser</strong> + <strong>1 Nomor WhatsApp Unik</strong><?php if (($ipMaxAccounts ?? 1) > 0 && ($ipLimitHours ?? 24) > 0): ?> + <strong>Maks <?= (int) $ipMaxAccounts ?> akun / <?= (int) $ipLimitHours ?> jam per jaringan IP</strong><?php endif; ?>.
                    </div>
                </div>

                <?php
                $ipBlocked = ! empty($ipLimitState['blocked']);
                $ipWaitStr = '';
                if ($ipBlocked) {
                    $waitSec   = (int) ($ipLimitState['retry_after_seconds'] ?? 3600);
                    $wH        = intdiv($waitSec, 3600);
                    $wM        = max(1, (int) ceil(($waitSec % 3600) / 60));
                    $ipWaitStr = ($wH > 0 ? $wH . ' jam ' : '') . $wM . ' menit';
                }
                ?>
                <?php if ($ipBlocked): ?>
                    <div id="ipLimitAlert" class="alert alert-danger rounded-3 small mb-3">
                        <div class="fw-bold mb-1">
                            <i class="bi bi-shield-exclamation me-1"></i>Batas Pendaftaran dari Jaringan/IP Ini Tercapai!
                        </div>
                        <p class="mb-2">
                            Jaringan/IP Anda sudah digunakan untuk mendaftarkan <strong><?= (int) ($ipLimitState['count'] ?? 1) ?> akun</strong> dalam <?= (int) ($ipLimitHours ?? 24) ?> jam terakhir (maksimal <?= (int) ($ipMaxAccounts ?? 1) ?> akun per <?= (int) ($ipLimitHours ?? 24) ?> jam, berlaku lintas browser).
                            Silakan coba lagi dalam <strong><?= esc($ipWaitStr) ?></strong> atau masuk ke akun yang sudah terdaftar.
                        </p>
                        <a href="<?= site_url('login') ?>" class="btn btn-danger btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Akun Anda
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Live Notification if Device Already Registered -->
                <div id="hwDuplicateAlert" class="alert alert-danger rounded-3 small d-none mb-3">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-exclamation-octagon-fill me-1"></i>Maksimal 1 ID untuk 1 Device!
                    </div>
                    <p class="mb-2" id="hwDuplicateMsg">
                        Perangkat ini sudah terdaftar untuk sebuah akun. Satu perangkat hanya diperbolehkan mendaftar 1 kali.
                    </p>
                    <a href="<?= site_url('login') ?>" class="btn btn-danger btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Akun yang Sudah Terdaftar
                    </a>
                </div>

                <?php
                $refRuleCfg       = $referralRule ?? \App\Models\ReferralRewardModel::getRuleConfig();
                $refEnabled       = ! empty($refRuleCfg['enabled']);
                $refereeBonusDays = $refEnabled ? (int) ($refRuleCfg['referee_bonus_days'] ?? 2) : 0;
                $baseTrialDays    = (int) ($trialDays ?? 1);
                ?>
                <div class="alert alert-warning border-0 rounded-3 p-3 mb-4 small" id="trialSummaryBox">
                    <div class="fw-bold mb-1" id="trialSummaryTitle">
                        <i class="bi bi-hourglass-split me-1"></i>Masa Aktif Pendaftaran Mandiri: <?= $baseTrialDays ?> Hari<?= $baseTrialDays === 1 ? ' (24 Jam)' : '' ?>
                    </div>
                    <div class="text-muted mb-2" style="font-size:0.78rem;" id="trialSummaryDesc">
                        Akun baru otomatis aktif selama <strong><?= $baseTrialDays ?> hari</strong>.
                        <?php if ($refereeBonusDays > 0): ?>
                            Punya <strong>kode referral teman</strong>? Masukkan di bawah untuk langsung dapat tambahan <strong class="text-success">+<?= $refereeBonusDays ?> hari</strong> (Total <strong><?= $baseTrialDays + $refereeBonusDays ?> hari</strong>)!
                        <?php else: ?>
                            Perpanjang kapan saja via WhatsApp Admin:
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach (($renewalPackages ?? \App\Models\SettingModel::getRenewalPackages()) as $rp): ?>
                            <span class="badge bg-white text-dark border fw-medium">
                                <?= esc($rp['label']) ?>: <strong><?= esc($rp['price_label']) ?></strong>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger small rounded-3">
                        <div class="fw-bold mb-1">Periksa kembali data pendaftaran:</div>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('register') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="hardware_code" id="regHwCodeInput" value="">
                    <input type="hidden" name="hardware_label" id="regHwLabelInput" value="">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Lengkap *</label>
                            <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name')) ?>" placeholder="Contoh: Siti Rahmawati" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Username *</label>
                            <input type="text" name="username" class="form-control" value="<?= esc(old('username')) ?>" placeholder="contoh: siti_asn" required>
                            <div class="form-text">Huruf, angka, garis bawah, atau strip.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="siti@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Formasi CASN (Opsional)</label>
                            <input type="text" name="target_formasi" class="form-control" value="<?= esc(old('target_formasi')) ?>" placeholder="CPNS Formasi Umum / PPPK">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. WhatsApp Aktif * <span class="badge bg-success-subtle text-success fw-normal">1 WA = 1 Akun</span></label>
                            <input type="tel" id="regPhoneInput" name="phone_number" class="form-control font-monospace" value="<?= esc(old('phone_number')) ?>" placeholder="Contoh: 081234567890" required>
                            <div id="phoneCheckFeedback" class="form-text">Wajib diisi &amp; unik (1 nomor hanya untuk 1 akun).</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold d-flex justify-content-between align-items-center">
                                <span>Kode Referral Teman (Opsional)</span>
                                <?php if ($refereeBonusDays > 0): ?>
                                    <span class="badge bg-success-subtle text-success fw-semibold">
                                        <i class="bi bi-gift-fill me-1"></i>Bonus +<?= $refereeBonusDays ?> Hari Masa Aktif
                                    </span>
                                <?php endif; ?>
                            </label>
                            <div class="input-group">
                                <input type="text"
                                       id="regReferralInput"
                                       name="referral_code"
                                       class="form-control text-uppercase font-monospace"
                                       value="<?= esc(old('referral_code', $prefillReferral ?? '')) ?>"
                                       placeholder="Contoh: CASN-BUDI8X (jika diajak teman)">
                                <button type="button" id="validateReferralBtn" class="btn btn-outline-primary fw-semibold">
                                    <i class="bi bi-patch-check me-1"></i>Validasi
                                </button>
                            </div>
                            <div id="referralCheckFeedback" class="mt-2 small d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kata Sandi *</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ulangi Kata Sandi *</label>
                            <input type="password" name="password_confirm" class="form-control" placeholder="Ketik ulang kata sandi" required>
                        </div>
                        <div class="col-12">
                            <?= turnstile_widget('register', ['id' => 'turnstileRegister', 'class' => 'my-1']) ?>
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" id="registerSubmitBtn" class="btn <?= $ipBlocked ? 'btn-secondary' : 'btn-success' ?> w-100 fw-semibold py-2" <?= $ipBlocked ? 'disabled' : '' ?>>
                                <?php if ($ipBlocked): ?>
                                    <i class="bi bi-lock-fill me-1"></i>Batas Pendaftaran Jaringan/IP Tercapai
                                <?php else: ?>
                                    <i class="bi bi-check-circle me-1"></i>Daftar &amp; Ikat Perangkat Ini
                                <?php endif; ?>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="text-center small mt-4">
                    Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/hardware-id.js') ?>"></script>
<script>
CasnHardware.collect().then(({ code, label }) => {
    document.getElementById('regHwDisplay').textContent = code;
    document.getElementById('regHwLabel').textContent = label;
    document.getElementById('regHwCodeInput').value = code;
    document.getElementById('regHwLabelInput').value = label;

    // Cek ketersediaan hardware secara langsung (1 ID = 1 Device)
    fetch('<?= site_url('register/cek-hardware') ?>?code=' + encodeURIComponent(code), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(r => r.json())
        .then(data => {
            if (data && data.registered) {
                const alertEl = document.getElementById('hwDuplicateAlert');
                const msgEl   = document.getElementById('hwDuplicateMsg');
                const badgeEl = document.getElementById('regHwStatusBadge');
                const subBtn  = document.getElementById('registerSubmitBtn');
                if (msgEl && data.message) msgEl.textContent = data.message;
                if (alertEl) alertEl.classList.remove('d-none');
                if (badgeEl) {
                    badgeEl.className = 'badge bg-danger text-white';
                    badgeEl.textContent = 'Sudah Terdaftar';
                }
                if (subBtn) {
                    subBtn.disabled = true;
                    subBtn.classList.remove('btn-success');
                    subBtn.classList.add('btn-secondary');
                    subBtn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Maksimal 1 ID untuk 1 Device';
                }
            }
        })
        .catch(() => {});
});

(() => {
    const refInput   = document.getElementById('regReferralInput');
    const valBtn     = document.getElementById('validateReferralBtn');
    const feedbackEl = document.getElementById('referralCheckFeedback');
    const sumBox     = document.getElementById('trialSummaryBox');
    const sumTitle   = document.getElementById('trialSummaryTitle');
    const sumDesc    = document.getElementById('trialSummaryDesc');

    if (!refInput || !valBtn || !feedbackEl) return;

    const baseTrialDays = <?= (int) $baseTrialDays ?>;
    const defaultTitleHtml = sumTitle ? sumTitle.innerHTML : '';
    const defaultDescHtml  = sumDesc ? sumDesc.innerHTML : '';

    function resetTrialSummary() {
        if (sumBox) {
            sumBox.classList.remove('alert-success');
            sumBox.classList.add('alert-warning');
        }
        if (sumTitle) sumTitle.innerHTML = defaultTitleHtml;
        if (sumDesc) sumDesc.innerHTML = defaultDescHtml;
    }

    function showFeedback(type, icon, text) {
        feedbackEl.className = 'mt-2 small alert py-2 px-3 mb-0 rounded-3 alert-' + type;
        feedbackEl.innerHTML = `<i class="bi ${icon} me-1"></i>` + text;
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    async function validateReferralCode() {
        const code = (refInput.value || '').trim().toUpperCase();
        refInput.value = code;

        if (!code) {
            resetTrialSummary();
            refInput.classList.remove('is-valid', 'is-invalid');
            showFeedback('warning', 'bi-info-circle-fill', 'Masukkan kode referral terlebih dahulu untuk divalidasi, atau kosongkan jika tidak punya.');
            return;
        }

        const origBtnHtml = valBtn.innerHTML;
        valBtn.disabled = true;
        valBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Cek...';

        try {
            const resp = await fetch('<?= site_url('register/cek-referral') ?>?code=' + encodeURIComponent(code), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();

            if (data && data.valid) {
                refInput.classList.remove('is-invalid');
                refInput.classList.add('is-valid');

                const bonus = parseInt(data.bonus_days || 0, 10);
                const total = parseInt(data.total_days || baseTrialDays, 10);
                const safeName = escapeHtml(data.referrer_name);
                const safeUser = escapeHtml(data.referrer_username);

                if (bonus > 0) {
                    showFeedback(
                        'success',
                        'bi-check-circle-fill',
                        `<strong>Kode Referral Valid!</strong> Milik <strong>${safeName}</strong> (@${safeUser}). Anda langsung mendapat bonus <strong>+${bonus} hari</strong> masa aktif (Total: <strong>${total} hari</strong>).`
                    );
                    if (sumBox) {
                        sumBox.classList.remove('alert-warning');
                        sumBox.classList.add('alert-success');
                    }
                    if (sumTitle) {
                        sumTitle.innerHTML = `<i class="bi bi-gift-fill me-1"></i>Total Masa Aktif Awal: ${total} Hari (${baseTrialDays} Hari + ${bonus} Hari Bonus Referral!)`;
                    }
                    if (sumDesc) {
                        sumDesc.innerHTML = `Kode referral <strong>${escapeHtml(data.code)}</strong> (@${safeUser}) terverifikasi. Masa aktif <strong>${total} hari</strong> langsung aktif otomatis setelah pendaftaran selesai!`;
                    }
                } else {
                    showFeedback(
                        'success',
                        'bi-check-circle-fill',
                        `<strong>Kode Referral Valid!</strong> Milik <strong>${safeName}</strong> (@${safeUser}).`
                    );
                    resetTrialSummary();
                }
            } else {
                refInput.classList.remove('is-valid');
                refInput.classList.add('is-invalid');
                resetTrialSummary();
                showFeedback(
                    'danger',
                    'bi-x-circle-fill',
                    escapeHtml((data && data.message) ? data.message : 'Kode referral tidak valid atau tidak ditemukan.')
                );
            }
        } catch (err) {
            resetTrialSummary();
            showFeedback('danger', 'bi-exclamation-triangle-fill', 'Gagal memeriksa kode referral. Coba klik Validasi lagi.');
        } finally {
            valBtn.disabled = false;
            valBtn.innerHTML = origBtnHtml;
        }
    }

    valBtn.addEventListener('click', validateReferralCode);
    refInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            validateReferralCode();
        }
    });
    refInput.addEventListener('input', () => {
        refInput.classList.remove('is-valid', 'is-invalid');
        feedbackEl.classList.add('d-none');
        resetTrialSummary();
    });

    // Auto-validate immediately if coming from ?ref=... link or old input
    if ((refInput.value || '').trim() !== '') {
        validateReferralCode();
    }
})();

// Live WhatsApp uniqueness validation on /register (1 WA = 1 Akun)
(() => {
    const phoneIn = document.getElementById('regPhoneInput');
    const fbEl    = document.getElementById('phoneCheckFeedback');
    if (!phoneIn || !fbEl) return;

    let phoneTimer = null;
    async function checkPhone() {
        const val = (phoneIn.value || '').trim();
        if (!val) {
            phoneIn.classList.remove('is-valid', 'is-invalid');
            fbEl.className = 'form-text';
            fbEl.textContent = 'Wajib diisi & unik (1 nomor hanya untuk 1 akun).';
            return;
        }
        try {
            const resp = await fetch('<?= site_url('register/cek-whatsapp') ?>?phone=' + encodeURIComponent(val), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();
            if (data && data.valid && !data.registered) {
                phoneIn.classList.remove('is-invalid');
                phoneIn.classList.add('is-valid');
                fbEl.className = 'form-text text-success fw-semibold';
                fbEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' + (data.message || 'Nomor WhatsApp tersedia.');
            } else {
                phoneIn.classList.remove('is-valid');
                phoneIn.classList.add('is-invalid');
                fbEl.className = 'form-text text-danger fw-semibold';
                fbEl.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>' + ((data && data.message) ? data.message : 'Nomor WhatsApp tidak valid atau sudah terdaftar.');
            }
        } catch (_) {}
    }

    phoneIn.addEventListener('blur', checkPhone);
    phoneIn.addEventListener('input', () => {
        clearTimeout(phoneTimer);
        const digits = (phoneIn.value || '').replace(/[^0-9]/g, '');
        if (digits.length >= 10) {
            phoneTimer = setTimeout(checkPhone, 450);
        } else {
            phoneIn.classList.remove('is-valid', 'is-invalid');
            fbEl.className = 'form-text';
            fbEl.textContent = 'Wajib diisi & unik (1 nomor hanya untuk 1 akun).';
        }
    });
})();
</script>
<?= $this->endSection() ?>
