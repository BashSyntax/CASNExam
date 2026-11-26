<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card card-casn p-4 p-md-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mx-auto mb-3" style="width:68px;height:68px;">
                    <i class="bi bi-slash-circle-fill fs-1"></i>
                </div>
                <span class="badge bg-danger-subtle text-danger mx-auto mb-2 px-3 py-2">403 — Akses Ditutup</span>
                <h1 class="h4 fw-bold mb-2">Halaman Pendaftaran Tidak Dapat Diakses</h1>
                <p class="small text-muted mb-4">
                    Pendaftaran mandiri sedang dinonaktifkan oleh Administrator.
                    Saat ini pembuatan akun baru hanya dapat dilakukan melalui panel <strong>Administrator</strong>.
                </p>
                <a href="<?= site_url('login') ?>" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Kembali ke Halaman Login
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

