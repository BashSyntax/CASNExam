<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-warning-subtle text-warning-emphasis fw-semibold mb-1">Koleksi Pribadi</span>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-bookmark-star-fill text-warning me-2"></i>Bookmark Soal Sulit Saya</h1>
            <p class="text-muted small mb-0">
                Tersimpan <strong><?= count($questions) ?></strong> soal untuk diulang dan dihafalkan polanya sebelum hari ujian.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('analisis') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="bi bi-graph-up me-1"></i>Analisis Skor
            </a>
            <a href="<?= site_url('bank-soal') ?>" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-journal-text me-1"></i>Jelajah Bank Soal
            </a>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= site_url('bookmark') ?>" class="btn btn-sm rounded-pill <?= $activeCategory === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('bookmark?category=' . urlencode($cat['code'])) ?>"
               class="btn btn-sm rounded-pill <?= $activeCategory === $cat['code'] ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <?= esc($cat['short_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($questions)): ?>
        <div class="card card-casn p-5 text-center">
            <i class="bi bi-bookmark-plus fs-1 text-muted mb-2"></i>
            <h2 class="h5 fw-bold">Belum Ada Soal yang Di-Bookmark</h2>
            <p class="text-muted small mb-3">Klik tombol <strong>Bookmark</strong> pada soal di Bank Soal, Hasil Tryout, atau Latihan Soal Salah untuk menyimpannya di sini.</p>
            <div>
                <a href="<?= site_url('bank-soal') ?>" class="btn btn-primary btn-sm px-4">Buka Bank Soal</a>
            </div>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($questions as $q): ?>
                <?php
                $qid        = (int) $q['id'];
                $isWeighted = $q['scoring_type'] !== 'fixed';
                $options    = [
                    'A' => ['text' => $q['option_a'], 'score' => (int) $q['score_a']],
                    'B' => ['text' => $q['option_b'], 'score' => (int) $q['score_b']],
                    'C' => ['text' => $q['option_c'], 'score' => (int) $q['score_c']],
                    'D' => ['text' => $q['option_d'], 'score' => (int) $q['score_d']],
                ];
                if (! empty($q['option_e'])) {
                    $options['E'] = ['text' => $q['option_e'], 'score' => (int) $q['score_e']];
                }
                ?>
                <div class="card card-casn p-4 question-practice-card"
                     id="bm-card-<?= $qid ?>"
                     data-qid="<?= $qid ?>"
                     data-correct="<?= esc($q['correct_option']) ?>"
                     data-weighted="<?= $isWeighted ? '1' : '0' ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge badge-soft-<?= esc($q['badge_color']) ?> px-3 py-2 fw-semibold"><?= esc($q['category_short']) ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                            <span class="small text-muted">Disimpan: <?= esc(substr((string) ($q['bookmarked_at'] ?? ''), 0, 16)) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small fw-semibold text-muted"><?= esc($q['question_code']) ?></span>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-bm-btn" data-qid="<?= $qid ?>" title="Hapus dari bookmark">
                                <i class="bi bi-bookmark-x me-1"></i>Hapus
                            </button>
                        </div>
                    </div>

                    <div class="fs-6 fw-medium mb-3 lh-base"><?= format_question_text($q['question_text']) ?></div>

                    <?php if (! empty($q['question_image'])): ?>
                        <div class="mb-3 text-center"><img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:300px;"></div>
                    <?php endif; ?>
                    <?php if (! empty($q['question_svg'])): ?>
                        <div class="mb-3 text-center"><?= sanitize_svg($q['question_svg']) ?></div>
                    <?php endif; ?>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($options as $letter => $opt): ?>
                            <button type="button" class="option-btn practice-opt-btn" data-option="<?= $letter ?>" data-score="<?= $opt['score'] ?>">
                                <span class="option-letter"><?= $letter ?></span>
                                <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                                <span class="opt-score-pill badge bg-secondary-subtle text-dark d-none"><?= $opt['score'] ?> poin</span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="practice-feedback alert py-2 px-3 small d-none mb-3"></div>

                    <!-- Personal Note -->
                    <form method="post" action="<?= site_url('bookmark/catatan') ?>" class="input-group input-group-sm mb-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="question_id" value="<?= $qid ?>">
                        <span class="input-group-text bg-light"><i class="bi bi-sticky me-1 text-warning"></i>Catatan</span>
                        <input type="text" name="note" class="form-control" value="<?= esc($q['bookmark_note'] ?? '') ?>" placeholder="Tambahkan catatan/rumus pribadi untuk soal ini...">
                        <button type="submit" class="btn btn-outline-primary">Simpan</button>
                    </form>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <a href="<?= site_url('bank-soal/' . $qid) ?>" class="small text-decoration-none">Buka Halaman Detail &rarr;</a>
                        <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="collapse" data-bs-target="#exp-bm-<?= $qid ?>">
                            <i class="bi bi-lightbulb me-1"></i>Kunci &amp; Pembahasan
                        </button>
                    </div>

                    <div class="collapse mt-3" id="exp-bm-<?= $qid ?>">
                        <div class="bg-light rounded-3 p-3 border-start border-4 border-primary small">
                            <div class="fw-bold text-success mb-1">Kunci Optimal: Opsi <?= esc($q['correct_option']) ?></div>
                            <div><?= format_question_text($q['explanation']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const bookmarkUrl = '<?= site_url('bookmark/toggle') ?>';
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    document.querySelectorAll('.question-practice-card').forEach(card => {
        const correctOpt = card.dataset.correct;
        const isWeighted = card.dataset.weighted === '1';
        const buttons    = card.querySelectorAll('.practice-opt-btn');
        const feedback   = card.querySelector('.practice-feedback');
        const collapseEl = card.querySelector('.collapse');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const chosen = btn.dataset.option;
                const score  = parseInt(btn.dataset.score || '0', 10);
                buttons.forEach(b => {
                    b.classList.remove('selected', 'is-correct', 'is-wrong');
                    b.querySelector('.opt-score-pill')?.classList.remove('d-none');
                    if (b.dataset.option === correctOpt) b.classList.add('is-correct');
                    else if (b.dataset.option === chosen) b.classList.add('is-wrong');
                });
                feedback.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');
                if (chosen === correctOpt) {
                    feedback.classList.add('alert-success');
                    feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>Tepat!</strong> Opsi <strong>${chosen}</strong> (+${score} poin).`;
                } else if (isWeighted && score > 0) {
                    feedback.classList.add('alert-warning');
                    feedback.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Opsi <strong>${chosen}</strong> (+${score} poin). Opsi optimal: <strong>${correctOpt}</strong>.`;
                } else {
                    feedback.classList.add('alert-danger');
                    feedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Belum tepat. Kunci jawaban: <strong>${correctOpt}</strong>.`;
                }
                if (collapseEl && !collapseEl.classList.contains('show')) {
                    new bootstrap.Collapse(collapseEl, { toggle: true });
                }
            });
        });
    });

    document.querySelectorAll('.remove-bm-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const qid = parseInt(btn.dataset.qid || '0', 10);
            const payload = { question_id: qid };
            payload[csrfName] = csrfHash;
            try {
                const res = await fetch(bookmarkUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfHash },
                    body: JSON.stringify(payload)
                });
                const d = await res.json();
                if (d.csrf_hash) csrfHash = d.csrf_hash;
                if (d.ok && !d.bookmarked) {
                    document.getElementById('bm-card-' + qid)?.remove();
                }
            } catch (_) {}
        });
    });
})();
</script>
<?= $this->endSection() ?>

