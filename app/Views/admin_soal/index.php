<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Database Bank Soal</h1>
            <p class="text-muted small mb-0">Tambah, perbarui, atau hapus soal latihan CASN/CPNS &amp; PPPK secara langsung.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('admin/soal/import') ?>" class="btn btn-success fw-semibold">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Import Massal CSV/Excel
            </a>
            <a href="<?= site_url('admin/soal/tambah') ?>" class="btn btn-primary fw-semibold">
                <i class="bi bi-plus-circle me-1"></i>Tambah Soal Baru
            </a>
        </div>
    </div>

    <div class="card card-casn p-3 mb-4">
        <form method="get" action="<?= site_url('admin/soal') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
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
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kesulitan</label>
                <select name="difficulty" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="mudah" <?= $filters['difficulty'] === 'mudah' ? 'selected' : '' ?>>Mudah</option>
                    <option value="sedang" <?= $filters['difficulty'] === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="sulit" <?= $filters['difficulty'] === 'sulit' ? 'selected' : '' ?>>Sulit</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Pencarian</label>
                <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Cari kode soal, isi pertanyaan, atau referensi...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="<?= site_url('admin/soal') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card card-casn overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Kategori / Sub-Materi</th>
                        <th>Pertanyaan</th>
                        <th class="text-center">Kunci</th>
                        <th class="text-center">Level</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($questions)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada soal ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($questions as $q): ?>
                            <tr>
                                <td class="fw-bold text-nowrap"><?= esc($q['question_code']) ?></td>
                                <td>
                                    <span class="badge badge-soft-<?= esc($q['badge_color']) ?>"><?= esc($q['category_short']) ?></span>
                                    <div class="text-muted" style="font-size:0.75rem;"><?= esc($q['topic_name']) ?></div>
                                </td>
                                <td style="max-width:420px;">
                                    <div class="text-truncate"><?= format_question_excerpt($q['question_text'], 0) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($q['source_reference']) ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?= esc($q['correct_option']) ?></span>
                                </td>
                                <td class="text-center text-capitalize"><?= esc($q['difficulty']) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= site_url('bank-soal/' . $q['id']) ?>" class="btn btn-outline-secondary btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= site_url('admin/soal/edit/' . $q['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= site_url('admin/soal/hapus/' . $q['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus soal <?= esc($q['question_code']) ?>?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <?= $pager->links('admin', 'bootstrap_full') ?>
    </div>
</div>
<?= $this->endSection() ?>

