<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-danger-subtle text-danger fw-semibold mb-1">Latihan Retensi Khusus</span>
            <h1 class="h3 fw-bold mb-1">Latih Ulang "Soal yang Pernah Salah"</h1>
            <p class="text-muted small mb-0">
                Ditemukan <strong><?= count($questions) ?></strong> soal yang sebelumnya dijawab salah atau belum meraih poin maksimal (total semua topik: <?= (int) $totalAllWrong ?> soal).
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('analisis') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="bi bi-graph-up me-1"></i>Kembali ke Analisis
            </a>
            <a href="<?= site_url('bookmark') ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                <i class="bi bi-bookmark-star me-1"></i>Bookmark Saya
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-casn p-3 mb-4">
        <form method="get" action="<?= site_url('latihan-salah') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Filter Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['code']) ?>" <?= $activeCategory === $cat['code'] ? 'selected' : '' ?>>
                            <?= esc($cat['short_name']) ?> — <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Filter Sub-Materi</label>
                <select name="topic" class="form-select form-select-sm">
                    <option value="">Semua Sub-Materi</option>
                    <?php foreach ($weakTopics as $wt): ?>
                        <?php if ((int) $wt['unique_wrong_count'] > 0): ?>
                            <option value="<?= esc($wt['topic_slug']) ?>" <?= $activeTopic === $wt['topic_slug'] ? 'selected' : '' ?>>
                                [<?= esc($wt['category_short']) ?>] <?= esc($wt['topic_name']) ?> (<?= (int) $wt['unique_wrong_count'] ?> soal &bull; <?= esc((string) $wt['accuracy']) ?>%)
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-danger btn-sm flex-grow-1 fw-semibold">Terapkan Filter</button>
                <a href="<?= site_url('latihan-salah') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <!-- Session Progress Counter -->
    <?php if (! empty($questions)): ?>
        <div class="alert alert-light border rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small mb-4">
            <div>
                <i class="bi bi-check2-all text-success me-1"></i>
                Progres Latihan Ulang Sesi Ini: <strong id="drillDoneCount">0</strong> / <strong><?= count($questions) ?></strong> soal dijawab
                (<span class="text-success fw-bold" id="drillOptimalCount">0</span> sudah tepat).
            </div>
            <button type="button" id="resetDrillBtn" class="btn btn-outline-secondary btn-sm py-0 px-2">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Acak / Ulangi Pilihan
            </button>
        </div>
    <?php endif; ?>

    <?php if (empty($questions)): ?>
        <div class="card card-casn p-5 text-center">
            <i class="bi bi-patch-check-fill fs-1 text-success mb-2"></i>
            <h2 class="h5 fw-bold">Tidak Ada Soal Salah pada Filter Ini!</h2>
            <p class="text-muted small mb-3">
                <?= $totalAllWrong === 0
                    ? 'Anda belum memiliki catatan soal yang salah dari riwayat tryout. Mulai simulasi CAT terlebih dahulu!'
                    : 'Semua soal salah berada di kategori/sub-materi lain. Reset filter untuk melihat semuanya.' ?>
            </p>
            <div class="d-flex justify-content-center gap-2">
                <?php if ($totalAllWrong > 0): ?>
                    <a href="<?= site_url('latihan-salah') ?>" class="btn btn-danger btn-sm">Lihat Semua Soal Salah</a>
                <?php endif; ?>
                <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm">Mulai Simulasi CAT</a>
            </div>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($questions as $idx => $q): ?>
                <?php
                $qid        = (int) $q['id'];
                $isWeighted = $q['scoring_type'] !== 'fixed';
                $isMarked   = ! empty($bookmarkedMap[$qid]);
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
                     data-qid="<?= $qid ?>"
                     data-correct="<?= esc($q['correct_option']) ?>"
                     data-weighted="<?= $isWeighted ? '1' : '0' ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-dark">#<?= $idx + 1 ?></span>
                            <span class="badge badge-soft-<?= esc($q['badge_color']) ?> px-3 py-2 fw-semibold"><?= esc($q['category_short']) ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                            <span class="badge bg-danger-subtle text-danger">
                                <i class="bi bi-exclamation-triangle me-1"></i>Salah <?= (int) $q['wrong_times'] ?>x (Sebelumnya: <?= esc($q['last_wrong_option']) ?>, +<?= (int) $q['last_wrong_score'] ?>)
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button"
                                    class="btn btn-sm bookmark-toggle-btn <?= $isMarked ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>"
                                    data-qid="<?= $qid ?>">
                                <i class="bi <?= $isMarked ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                                <span class="bm-label"><?= $isMarked ? 'Tersimpan' : 'Bookmark' ?></span>
                            </button>
                            <span class="small fw-semibold text-muted"><?= esc($q['question_code']) ?></span>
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

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="small text-muted"><i class="bi bi-bookmark-check me-1"></i><?= esc($q['source_reference'] ?? 'Kisi-Kisi BKN') ?></span>
                        <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="collapse" data-bs-target="#exp-wrong-<?= $qid ?>">
                            <i class="bi bi-lightbulb me-1"></i>Lihat Pembahasan
                        </button>
                    </div>

                    <div class="collapse mt-3" id="exp-wrong-<?= $qid ?>">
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
    const practiceLogUrl = '<?= site_url('bank-soal/catat-latihan') ?>';
    const bookmarkUrl    = '<?= site_url('bookmark/toggle') ?>';
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    const answeredState = {};
    function refreshDrillCounts() {
        const vals = Object.values(answeredState);
        const doneEl = document.getElementById('drillDoneCount');
        const optEl  = document.getElementById('drillOptimalCount');
        if (doneEl) doneEl.textContent = vals.length;
        if (optEl)  optEl.textContent  = vals.filter(Boolean).length;
    }

    document.querySelectorAll('.question-practice-card').forEach(card => {
        const qid        = parseInt(card.dataset.qid || '0', 10);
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

                answeredState[qid] = (chosen === correctOpt);
                refreshDrillCounts();

                feedback.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');
                if (chosen === correctOpt) {
                    feedback.classList.add('alert-success');
                    feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>Mantap! Sudah diperbaiki.</strong> Opsi <strong>${chosen}</strong> meraih skor maksimal (+${score} poin).`;
                } else if (isWeighted && score > 0) {
                    feedback.classList.add('alert-warning');
                    feedback.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Opsi <strong>${chosen}</strong> bernilai +${score} poin. Opsi optimal adalah <strong>${correctOpt}</strong>.`;
                } else {
                    feedback.classList.add('alert-danger');
                    feedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Masih keliru (0 poin). Kunci jawaban: <strong>${correctOpt}</strong>.`;
                }

                if (collapseEl && !collapseEl.classList.contains('show')) {
                    new bootstrap.Collapse(collapseEl, { toggle: true });
                }

                const payload = { question_id: qid, selected_option: chosen };
                payload[csrfName] = csrfHash;
                fetch(practiceLogUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfHash },
                    body: JSON.stringify(payload)
                }).then(r => r.json()).then(d => { if (d.csrf_hash) csrfHash = d.csrf_hash; }).catch(() => {});
            });
        });
    });

    document.getElementById('resetDrillBtn')?.addEventListener('click', () => {
        Object.keys(answeredState).forEach(k => delete answeredState[k]);
        refreshDrillCounts();
        document.querySelectorAll('.question-practice-card').forEach(card => {
            card.querySelectorAll('.practice-opt-btn').forEach(b => {
                b.classList.remove('selected', 'is-correct', 'is-wrong');
                b.querySelector('.opt-score-pill')?.classList.add('d-none');
            });
            card.querySelector('.practice-feedback')?.classList.add('d-none');
            const col = card.querySelector('.collapse.show');
            if (col) bootstrap.Collapse.getInstance(col)?.hide();
        });
    });

    document.querySelectorAll('.bookmark-toggle-btn').forEach(btn => {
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
                if (d.ok) {
                    btn.classList.toggle('btn-warning', d.bookmarked);
                    btn.classList.toggle('text-dark', d.bookmarked);
                    btn.classList.toggle('btn-outline-secondary', !d.bookmarked);
                    const icon = btn.querySelector('i');
                    if (icon) icon.className = d.bookmarked ? 'bi bi-bookmark-fill me-1' : 'bi bi-bookmark me-1';
                    const lbl = btn.querySelector('.bm-label');
                    if (lbl) lbl.textContent = d.bookmarked ? 'Tersimpan' : 'Bookmark';
                }
            } catch (_) {}
        });
    });
})();
</script>
<?= $this->endSection() ?>

