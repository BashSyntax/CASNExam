<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$resetSent = session()->getFlashdata('reset_requested');
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card card-casn p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-warning bg-gradient text-dark mb-3" style="width:58px;height:58px;">
                        <i class="bi bi-key-fill fs-2"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Lupa Kata Sandi Akun?</h1>
                    <p class="small text-muted mb-0">
                        Masukkan username atau email Anda. Sistem akan mengirim kode/tautan reset via Email/WhatsApp otomatis atau Anda dapat meminta kode 6 digit dari Admin.
                    </p>
                </div>

                <?php if (is_array($resetSent)): ?>
                    <div class="alert alert-success rounded-3 small mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i>Permintaan Reset Kata Sandi Tercatat!</div>
                        <p class="mb-2">
                            Jika akun <strong><?= esc($resetSent['identity']) ?></strong> terdaftar, kode reset 6 digit &amp; tautan telah dibuat (berlaku 60 menit).
                            <?= ! empty($resetSent['email_sent']) ? 'Tautan juga telah dikirim ke email Anda.' : 'Silakan cek WhatsApp/Email Anda atau konfirmasi ke Admin via tombol di bawah untuk mendapatkan kode 6 digit.' ?>
                        </p>
                        <?php if (! empty($resetSent['dev_reset_url'])): ?>
                            <div class="p-2 rounded bg-white border mb-2 text-break">
                                <span class="badge bg-info text-dark mb-1">DEV PREVIEW</span><br>
                                Kode 6 Digit: <strong class="font-monospace"><?= esc($resetSent['dev_code']) ?></strong><br>
                                <a href="<?= esc($resetSent['dev_reset_url']) ?>" class="fw-semibold">Klik langsung link reset ini &rarr;</a>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($resetSent['wa_url'])): ?>
                            <a href="<?= esc($resetSent['wa_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm w-100 fw-semibold mb-2">
                                <i class="bi bi-whatsapp me-1"></i>Minta Kode Reset 6 Digit ke WhatsApp Admin
                            </a>
                        <?php endif; ?>
                        <a href="<?= site_url('reset-sandi') ?>" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                            Sudah Punya Kode 6 Digit? Reset Sekarang &rarr;
                        </a>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('lupa-sandi') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username atau Email Terdaftar *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="text" name="identity" class="form-control" value="<?= esc(old('identity')) ?>" placeholder="Masukkan username atau email" required autofocus>
                        </div>
                    </div>

                    <?= turnstile_widget('forgot_password', ['id' => 'turnstileForgotPassword', 'class' => 'mb-3']) ?>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mb-3">
                        <i class="bi bi-send-check me-1"></i>Buat Permintaan Reset Sandi
                    </button>
                </form>

                <div class="d-flex justify-content-between small pt-3 border-top">
                    <a href="<?= site_url('login') ?>" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
                    <a href="<?= site_url('reset-sandi') ?>" class="text-decoration-none fw-semibold">Masukkan Kode 6 Digit &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

