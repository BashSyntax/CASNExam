<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
.material-body h4 {
    font-size: 1.08rem;
    font-weight: 700;
    color: #0f294a;
    margin-top: 1.5rem;
    margin-bottom: 0.65rem;
    padding-bottom: 0.35rem;
    border-bottom: 1px solid #e2e8f0;
}
.material-body h4:first-child { margin-top: 0; }
.material-body p, .material-body li { line-height: 1.75; color: #334155; }
.material-body ul, .material-body ol { padding-left: 1.25rem; margin-bottom: 1rem; }
.material-body li { margin-bottom: 0.35rem; }
.material-body code { background: #eef4ff; color: #1d4ed8; padding: 0.12rem 0.38rem; border-radius: 0.3rem; font-size: 0.88em; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isCompleted = ! empty($progress['is_completed']);
$practiceUrl = ! empty($material['topic_slug'])
    ? site_url('bank-soal?topic=' . urlencode($material['topic_slug']))
    : site_url('bank-soal?category=' . urlencode($material['category_code']));
?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('materi') ?>">Materi Belajar</a></li>
            <li class="breadcrumb-item active"><?= esc($material['category_short']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Main Reader Column -->
        <div class="col-lg-8">
            <article class="card card-casn p-4 p-md-5 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge badge-soft-<?= esc($material['badge_color']) ?> px-3 py-2 fw-semibold">
                            <?= esc($material['category_short']) ?> — <?= esc($material['category_name']) ?>
                        </span>
                        <?php if (! empty($material['topic_name'])): ?>
                            <span class="badge bg-light text-dark border"><?= esc($material['topic_name']) ?></span>
                        <?php endif; ?>
                        <span class="badge bg-light text-muted border">
                            <i class="bi bi-clock me-1"></i><?= (int) $material['reading_minutes'] ?> menit
                        </span>
                    </div>
                    <?php if ($isCompleted): ?>
                        <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Selesai Dipelajari</span>
                    <?php endif; ?>
                </div>

                <h1 class="h3 fw-bold mb-2"><?= esc($material['title']) ?></h1>
                <p class="text-muted mb-4"><?= esc($material['summary']) ?></p>

                <!-- Key Takeaways / Intisari Hafalan -->
                <?php if (! empty($takeaways)): ?>
                    <div class="bg-primary-subtle bg-opacity-50 border border-primary-subtle rounded-4 p-4 mb-4">
                        <h2 class="h6 fw-bold text-primary mb-2">
                            <i class="bi bi-stars me-1"></i>Intisari &amp; Poin Kunci Wajib Ingat
                        </h2>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-2">
                            <?php foreach ($takeaways as $pt): ?>
                                <li class="text-dark fw-medium"><?= esc($pt) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Main Material Content -->
                <div class="material-body">
                    <?= $material['content_html'] ?>
                </div>

                <!-- Source & Completion Action -->
                <div class="mt-4 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="small text-muted">
                        <div class="fw-semibold text-dark">
                            <i class="bi bi-shield-check text-success me-1"></i>Sumber Terpercaya: <?= esc($material['source_name']) ?>
                        </div>
                        <?php if (! empty($material['source_url'])): ?>
                            <a href="<?= esc($material['source_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                Kunjungi Rujukan Resmi <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>

                    <form method="post" action="<?= site_url('materi/selesai/' . $material['id']) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn <?= $isCompleted ? 'btn-outline-success' : 'btn-success' ?> fw-semibold px-4">
                            <i class="bi <?= $isCompleted ? 'bi-check2-all' : 'bi-check-circle' ?> me-1"></i>
                            <?= $isCompleted ? 'Sudah Selesai (Klik untuk Batal)' : 'Tandai Selesai Dipelajari' ?>
                        </button>
                    </form>
                </div>
            </article>

            <!-- Prev / Next Navigation -->
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <?php if ($prevMod): ?>
                    <a href="<?= site_url('materi/' . $prevMod['slug']) ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i><?= esc(mb_strimwidth($prevMod['title'], 0, 36, '...')) ?>
                    </a>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>

                <?php if ($nextMod): ?>
                    <a href="<?= site_url('materi/' . $nextMod['slug']) ?>" class="btn btn-primary btn-sm fw-semibold">
                        Lanjut: <?= esc(mb_strimwidth($nextMod['title'], 0, 36, '...')) ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Sidebar: Practice Link & Related Questions -->
        <div class="col-lg-4">
            <div class="card card-casn p-4 mb-3 border-start border-4 border-primary">
                <h2 class="h6 fw-bold mb-2"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Langsung Uji Pemahaman!</h2>
                <p class="small text-muted mb-3">
                    Setelah memahami materi ini, langsung praktikkan pada bank soal dan simulasi CAT terkait agar konsep semakin melekat.
                </p>
                <div class="d-grid gap-2">
                    <a href="<?= $practiceUrl ?>" class="btn btn-primary btn-sm fw-semibold">
                        <i class="bi bi-journal-check me-1"></i>Latihan Soal Topik Ini
                    </a>
                    <a href="<?= site_url('tryout') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                        <i class="bi bi-laptop me-1"></i>Mulai Simulasi CAT
                    </a>
                </div>
            </div>

            <?php if (! empty($relatedQuestions)): ?>
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-patch-question-fill text-primary me-1"></i>Contoh Soal Terkait</h2>
                    <div class="list-group list-group-flush">
                        <?php foreach ($relatedQuestions as $rq): ?>
                            <a href="<?= site_url('bank-soal/' . $rq['id']) ?>" class="list-group-item list-group-item-action px-0 py-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-light text-dark border"><?= esc($rq['question_code']) ?></span>
                                    <span class="text-muted text-capitalize" style="font-size:0.74rem;"><?= esc($rq['difficulty']) ?></span>
                                </div>
                                <div class="small text-dark"><?= format_question_excerpt($rq['question_text'], 92) ?></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

