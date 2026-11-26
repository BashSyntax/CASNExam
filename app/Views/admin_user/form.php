<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $mode === 'edit';
$action = $isEdit ? site_url('admin/pengguna/update/' . $user['id']) : site_url('admin/pengguna/simpan');
$errors = session()->getFlashdata('errors') ?? [];
?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Pengguna @' . esc($user['username']) : 'Daftarkan Pengguna Baru' ?></h1>
                    <p class="text-muted small mb-0">Atur data akun, role (Admin / Peserta), dan Kode Hardware terdaftar (1 akun = 1 perangkat).</p>
                </div>
                <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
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

            <form method="post" action="<?= $action ?>" class="card card-casn p-4">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="full_name" class="form-control" required
                               value="<?= esc(old('full_name', $user['full_name'] ?? '')) ?>" placeholder="Contoh: Rina Wijaya">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username *</label>
                        <input type="text" name="username" class="form-control" required
                               value="<?= esc(old('username', $user['username'] ?? '')) ?>" placeholder="contoh: rina_asn">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" required
                               value="<?= esc(old('email', $user['email'] ?? '')) ?>" placeholder="rina@casnexam.id">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Role Akun *</label>
                        <?php $selRole = old('role', $user['role'] ?? 'peserta'); ?>
                        <select name="role" id="roleSelect" class="form-select" required>
                            <option value="peserta" <?= $selRole === 'peserta' ? 'selected' : '' ?>>Peserta (Akses Latihan, Simulasi CAT &amp; Riwayat)</option>
                            <option value="admin" <?= $selRole === 'admin' ? 'selected' : '' ?>>Admin (Akses Penuh + Kelola Soal, User &amp; Pengaturan)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Akun</label>
                        <?php $selActive = (string) old('is_active', isset($user) ? (string) $user['is_active'] : '1'); ?>
                        <select name="is_active" class="form-select">
                            <option value="1" <?= $selActive === '1' ? 'selected' : '' ?>>Aktif (Bisa Login)</option>
                            <option value="0" <?= $selActive === '0' ? 'selected' : '' ?>>Nonaktif (Diblokir Login)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Target Formasi</label>
                        <input type="text" name="target_formasi" class="form-control"
                               value="<?= esc(old('target_formasi', $user['target_formasi'] ?? '')) ?>" placeholder="CPNS Formasi Umum / PPPK">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">
                            Kata Sandi <?= $isEdit ? '(Kosongkan jika tidak diganti)' : '*' ?>
                        </label>
                        <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> placeholder="Minimal 6 karakter">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Masa Aktif Akun (Opsional — Kosongkan untuk Tanpa Batas)</label>
                        <?php
                        $expVal = old('expires_at', ! empty($user['expires_at']) ? substr((string) $user['expires_at'], 0, 10) : '');
                        ?>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <input type="date" name="expires_at" id="expiresAtInput" class="form-control" style="max-width:220px;" value="<?= esc($expVal) ?>">
                            <button type="button" class="btn btn-outline-secondary btn-sm exp-preset" data-days="30">+30 Hari</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm exp-preset" data-days="90">+90 Hari</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm exp-preset" data-days="365">+1 Tahun</button>
                            <button type="button" class="btn btn-outline-danger btn-sm exp-preset" data-days="0">Tanpa Batas</button>
                        </div>
                        <div class="form-text">Setelah melewati tanggal ini, akun otomatis terkunci hingga diperpanjang oleh Admin.</div>
                    </div>

                    <!-- Hardware Binding Section -->
                    <div class="col-12 mt-4">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="h6 fw-bold mb-0 text-primary">
                                        <i class="bi bi-cpu-fill me-1"></i>Penguncian Hardware (1 Akun = 1 Perangkat)
                                    </h2>
                                    <div class="small text-muted">Tempel (paste) Kode Hardware yang disalin peserta dari halaman <code>/login</code>.</div>
                                </div>
                                <button type="button" id="fillCurrentHwBtn" class="btn btn-outline-primary btn-sm fw-semibold">
                                    <i class="bi bi-laptop me-1"></i>Isi Kode Perangkat Ini
                                </button>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Kode Hardware Terdaftar</label>
                                    <input type="text" name="hardware_code" id="adminHwCode" class="form-control font-monospace"
                                           placeholder="Contoh: HW-A1B2-C3D4-E5F6"
                                           value="<?= esc(old('hardware_code', $user['hardware_code'] ?? '')) ?>">
                                    <div class="form-text">Kosongkan jika belum didaftarkan atau ingin di-reset.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Wajib Cocok 1 Hardware Saat Login?</label>
                                    <?php
                                    $defaultLock = isset($user) ? (string) ($user['enforce_hardware_lock'] ?? '1') : '1';
                                    $selLock     = (string) old('enforce_hardware_lock', $defaultLock);
                                    ?>
                                    <select name="enforce_hardware_lock" id="enforceLockSelect" class="form-select">
                                        <option value="1" <?= $selLock === '1' ? 'selected' : '' ?>>Ya — Kunci ke 1 Hardware Terdaftar</option>
                                        <option value="0" <?= $selLock === '0' ? 'selected' : '' ?>>Tidak — Bebas Login Multi-Perangkat</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Label / Catatan Perangkat (Opsional)</label>
                                    <input type="text" name="hardware_label" id="adminHwLabel" class="form-control form-control-sm"
                                           placeholder="Contoh: Laptop Dell Windows 11 - Ruang Lab A"
                                           value="<?= esc(old('hardware_label', $user['hardware_label'] ?? '')) ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 pt-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Daftarkan Pengguna' ?>
                        </button>
                        <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-light">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/hardware-id.js') ?>"></script>
<script>
document.getElementById('fillCurrentHwBtn').addEventListener('click', async () => {
    const { code, label } = await CasnHardware.collect();
    document.getElementById('adminHwCode').value = code;
    document.getElementById('adminHwLabel').value = label;
});
document.querySelectorAll('.exp-preset').forEach(btn => {
    btn.addEventListener('click', () => {
        const days = parseInt(btn.dataset.days || '0', 10);
        const input = document.getElementById('expiresAtInput');
        if (days <= 0) {
            input.value = '';
            return;
        }
        const d = new Date();
        d.setDate(d.getDate() + days);
        input.value = d.toISOString().slice(0, 10);
    });
});
<?php if (! $isEdit): ?>
document.getElementById('roleSelect').addEventListener('change', function () {
    document.getElementById('enforceLockSelect').value = this.value === 'admin' ? '0' : '1';
});
<?php endif; ?>
</script>
<?= $this->endSection() ?>
