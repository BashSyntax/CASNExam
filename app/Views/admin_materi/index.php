<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Materi Belajar CASN/CPNS &amp; PPPK</h1>
            <p class="text-muted small mb-0">Tambah, edit, atau hapus modul materi belajar beserta sumber rujukan resminya.</p>
        </div>
        <a href="<?= site_url('admin/materi/tambah') ?>" class="btn btn-primary fw-semibold">
            <i class="bi bi-journal-plus me-1"></i>Tambah Materi Baru
        </a>
    </div>

    <div class="card card-casn p-3 mb-4">
        <form method="get" action="<?= site_url('admin/materi') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= esc($c['code']) ?>" <?= $filters['category'] === $c['code'] ? 'selected' : '' ?>>
                            <?= esc($c['short_name']) ?> — <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold mb-1">Pencarian</label>
                <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Cari judul, ringkasan, atau sumber...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="<?= site_url('admin/materi') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card card-casn overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Judul Materi &amp; Sumber</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($materials)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada materi ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($materials as $m): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-soft-<?= esc($m['badge_color']) ?>"><?= esc($m['category_short']) ?></span>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($m['topic_name'] ?: '-') ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= esc($m['title']) ?></div>
                                    <div class="text-muted" style="font-size:0.75rem;"><?= esc($m['source_name']) ?></div>
                                </td>
                                <td class="text-center text-nowrap"><?= (int) $m['reading_minutes'] ?> mnt</td>
                                <td class="text-center">
                                    <span class="badge <?= (int) $m['is_published'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= (int) $m['is_published'] ? 'Terbit' : 'Draft' ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= site_url('materi/' . $m['slug']) ?>" class="btn btn-outline-secondary btn-sm" title="Baca"><i class="bi bi-eye"></i></a>
                                    <a href="<?= site_url('admin/materi/edit/' . $m['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="post" action="<?= site_url('admin/materi/hapus/' . $m['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus materi ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

