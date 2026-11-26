<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$hasToken = ! empty($token);
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card card-casn p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-success bg-gradient text-white mb-3" style="width:58px;height:58px;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Atur Kata Sandi Baru</h1>
                    <p class="small text-muted mb-0">
                        <?= $hasToken ? 'Tautan reset terverifikasi. Silakan buat kata sandi baru Anda.' : 'Masukkan username/email dan kode reset 6 digit yang Anda terima.' ?>
                    </p>
                </div>

                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('reset-sandi') ?>">
                    <?= csrf_field() ?>
                    <?php if ($hasToken): ?>
                        <input type="hidden" name="token" value="<?= esc($token) ?>">
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username atau Email *</label>
                            <input type="text" name="identity" class="form-control" value="<?= esc(old('identity')) ?>" placeholder="Username / email akun" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kode Reset 6 Digit *</label>
                            <input type="text" name="reset_code" class="form-control font-monospace fw-bold text-center fs-5" maxlength="6" value="<?= esc(old('reset_code')) ?>" placeholder="123456" required>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Baru *</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru *</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Ketik ulang kata sandi baru" required>
                    </div>

                    <?= turnstile_widget('reset_password', ['id' => 'turnstileResetPassword', 'class' => 'mb-3']) ?>

                    <button type="submit" class="btn btn-success w-100 fw-semibold py-2 mb-3">
                        <i class="bi bi-check-circle me-1"></i>Simpan Kata Sandi Baru
                    </button>
                </form>

                <div class="text-center small">
                    <a href="<?= site_url('login') ?>" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

