<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$pctProgress = $totalPublished > 0 ? round(($completedTotal / $totalPublished) * 100) : 0;
?>
<div class="container py-4">
    <!-- Hero & Personal Progress -->
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-patch-check-fill me-1"></i>Disusun dari Sumber Resmi BKN, KemenPANRB, KPK, MPR RI &amp; Badan Bahasa
                </span>
                <h1 class="h2 fw-bold mb-2">Materi Belajar Terstruktur CASN / CPNS &amp; PPPK</h1>
                <p class="mb-0 text-white-50">
                    Pelajari ringkasan konsep inti, pasal-pasal krusial UUD 1945, rumus cepat TIU, kata kunci poin 5 TKP,
                    UU No. 20/2023 ASN, hingga GovTech &amp; RPJPN Indonesia Emas 2045 sebelum mengerjakan simulasi CAT.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white bg-opacity-10 rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-center small mb-2">
                        <span class="text-white-50">Progres Belajar Anda</span>
                        <strong class="text-info"><?= $completedTotal ?> / <?= $totalPublished ?> Modul (<?= $pctProgress ?>%)</strong>
                    </div>
                    <div class="progress mb-2" style="height:10px;">
                        <div class="progress-bar bg-info" style="width:<?= $pctProgress ?>%"></div>
                    </div>
                    <div class="small text-white-50" style="font-size:0.76rem;">
                        Tandai tiap modul yang sudah dipelajari untuk memantau kesiapan ujian Anda.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-casn p-3 mb-3">
        <form method="get" action="<?= site_url('materi') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <?php if ((int) ($cat['material_count'] ?? 0) > 0): ?>
                            <option value="<?= esc($cat['code']) ?>" <?= $filters['category'] === $cat['code'] ? 'selected' : '' ?>>
                                <?= esc($cat['short_name']) ?> — <?= esc($cat['name']) ?> (<?= (int) $cat['material_count'] ?>)
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Level</label>
                <select name="difficulty" class="form-select form-select-sm">
                    <option value="">Semua Level</option>
                    <option value="dasar" <?= $filters['difficulty'] === 'dasar' ? 'selected' : '' ?>>Dasar</option>
                    <option value="menengah" <?= $filters['difficulty'] === 'menengah' ? 'selected' : '' ?>>Menengah</option>
                    <option value="lanjutan" <?= $filters['difficulty'] === 'lanjutan' ? 'selected' : '' ?>>Lanjutan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Status Belajar</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Belum Selesai</option>
                    <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Sudah Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Cari Materi</label>
                <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Pancasila, EYD, Silogisme, UU ASN...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">Filter</button>
                <a href="<?= site_url('materi') ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    <!-- Category Quick Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= site_url('materi') ?>" class="btn btn-sm rounded-pill <?= $filters['category'] === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">
            Semua (<?= $totalPublished ?>)
        </a>
        <?php foreach ($categories as $cat): ?>
            <?php if ((int) ($cat['material_count'] ?? 0) > 0): ?>
                <a href="<?= site_url('materi?category=' . urlencode($cat['code'])) ?>"
                   class="btn btn-sm rounded-pill <?= $filters['category'] === $cat['code'] ? 'btn-' . esc($cat['badge_color']) : 'btn-outline-secondary' ?>">
                    <i class="bi <?= esc($cat['icon']) ?> me-1"></i><?= esc($cat['short_name']) ?>
                    <span class="badge bg-white text-dark ms-1"><?= (int) $cat['material_count'] ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <?php if (empty($materials)): ?>
        <div class="card card-casn p-5 text-center text-muted">
            <i class="bi bi-book fs-1 d-block mb-2 opacity-50"></i>
            <h2 class="h5 fw-bold text-dark">Tidak ada materi yang cocok</h2>
            <p class="small mb-3">Coba ubah filter kategori atau kata kunci pencarian Anda.</p>
            <div><a href="<?= site_url('materi') ?>" class="btn btn-primary btn-sm">Tampilkan Semua Materi</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($materials as $m): ?>
                <?php
                $prog      = $progressMap[(int) $m['id']] ?? null;
                $completed = ! empty($prog['is_completed']);
                $diffColor = match ($m['difficulty']) {
                    'dasar'    => 'success',
                    'lanjutan' => 'danger',
                    default    => 'warning',
                };
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-casn stat-card h-100 p-4 d-flex flex-column <?= $completed ? 'border-success border-opacity-50' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge badge-soft-<?= esc($m['badge_color']) ?> px-3 py-2 fw-semibold">
                                <i class="bi <?= esc($m['category_icon']) ?> me-1"></i><?= esc($m['category_short']) ?>
                            </span>
                            <?php if ($completed): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Selesai</span>
                            <?php elseif ($prog): ?>
                                <span class="badge bg-info-subtle text-info">Dibaca <?= (int) $prog['read_count'] ?>x</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Belum dibaca</span>
                            <?php endif; ?>
                        </div>

                        <h2 class="h5 fw-bold mt-1 mb-2">
                            <a href="<?= site_url('materi/' . $m['slug']) ?>" class="text-decoration-none text-dark stretched-link">
                                <?= esc($m['title']) ?>
                            </a>
                        </h2>
                        <p class="small text-muted flex-grow-1 mb-3"><?= esc($m['summary']) ?></p>

                        <div class="pt-3 border-top small">
                            <div class="d-flex justify-content-between align-items-center text-muted mb-1">
                                <span><i class="bi bi-clock me-1 text-primary"></i><?= (int) $m['reading_minutes'] ?> menit baca</span>
                                <span class="badge bg-<?= $diffColor ?>-subtle text-<?= $diffColor ?> text-capitalize"><?= esc($m['difficulty']) ?></span>
                            </div>
                            <div class="text-truncate text-muted" style="font-size:0.75rem;" title="<?= esc($m['source_name']) ?>">
                                <i class="bi bi-shield-check text-success me-1"></i><?= esc($m['source_name']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

