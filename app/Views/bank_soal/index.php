<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Bank Soal Latihan CASN / CPNS &amp; PPPK</h1>
            <p class="text-muted small mb-0">
                Ditemukan <strong><?= number_format($totalFound) ?></strong> soal terverifikasi. Klik pilihan jawaban untuk menguji diri atau buka pembahasan langsung.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('bookmark') ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                <i class="bi bi-bookmark-star-fill me-1"></i>Bookmark Saya
            </a>
            <a href="<?= site_url('latihan-salah') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                <i class="bi bi-arrow-repeat me-1"></i>Soal Salah
            </a>
            <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-laptop me-1"></i>Mode Simulasi CAT
            </a>
            <?php if (session()->get('user_role') === 'admin'): ?>
                <a href="<?= site_url('admin/soal/tambah') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Soal
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-casn p-3 mb-4">
        <form method="get" action="<?= site_url('bank-soal') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Kategori Ujian</label>
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['code']) ?>" <?= $filters['category'] === $cat['code'] ? 'selected' : '' ?>>
                            <?= esc($cat['short_name']) ?> — <?= esc($cat['name']) ?> (<?= (int) $cat['question_count'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Sub-Materi / Kisi-Kisi</label>
                <select name="topic" class="form-select form-select-sm">
                    <option value="">Semua Sub-Materi</option>
                    <?php foreach ($topics as $t): ?>
                        <option value="<?= esc($t['slug']) ?>" <?= $filters['topic'] === $t['slug'] ? 'selected' : '' ?>>
                            [<?= esc($t['category_short']) ?>] <?= esc($t['name']) ?> (<?= (int) $t['question_count'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kesulitan</label>
                <select name="difficulty" class="form-select form-select-sm">
                    <option value="">Semua Level</option>
                    <option value="mudah" <?= $filters['difficulty'] === 'mudah' ? 'selected' : '' ?>>Mudah</option>
                    <option value="sedang" <?= $filters['difficulty'] === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="sulit" <?= $filters['difficulty'] === 'sulit' ? 'selected' : '' ?>>Sulit (HOTS)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kata Kunci</label>
                <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Cari soal/topik...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="<?= site_url('bank-soal') ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Category Quick Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= site_url('bank-soal') ?>" class="btn btn-sm rounded-pill <?= $filters['category'] === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">
            Semua
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('bank-soal?category=' . urlencode($cat['code'])) ?>"
               class="btn btn-sm rounded-pill <?= $filters['category'] === $cat['code'] ? 'btn-' . esc($cat['badge_color']) : 'btn-outline-secondary' ?>">
                <i class="bi <?= esc($cat['icon']) ?> me-1"></i><?= esc($cat['short_name']) ?>
                <span class="badge bg-white text-dark ms-1"><?= (int) $cat['question_count'] ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($questions)): ?>
        <div class="card card-casn p-5 text-center">
            <i class="bi bi-search fs-1 text-muted mb-2"></i>
            <h2 class="h5 fw-bold">Tidak ada soal yang cocok</h2>
            <p class="text-muted small mb-3">Coba ubah filter kategori, sub-materi, atau kata kunci pencarian Anda.</p>
            <div>
                <a href="<?= site_url('bank-soal') ?>" class="btn btn-primary btn-sm">Tampilkan Semua Soal</a>
            </div>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($questions as $idx => $q): ?>
                <?php
                $isWeighted = $q['scoring_type'] !== 'fixed';
                $diffBadge  = match ($q['difficulty']) {
                    'mudah' => 'success',
                    'sulit' => 'danger',
                    default => 'warning',
                };
                $options = [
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
                     data-qid="<?= (int) $q['id'] ?>"
                     data-correct="<?= esc($q['correct_option']) ?>"
                     data-weighted="<?= $isWeighted ? '1' : '0' ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge badge-soft-<?= esc($q['badge_color']) ?> px-3 py-2 fw-semibold">
                                <?= esc($q['category_short']) ?>
                            </span>
                            <span class="badge bg-light text-dark border fw-medium">
                                <?= esc($q['topic_name']) ?>
                            </span>
                            <span class="badge bg-<?= $diffBadge ?>-subtle text-<?= $diffBadge ?> text-capitalize">
                                <?= esc($q['difficulty']) ?>
                            </span>
                        </div>
                        <?php $isMarked = ! empty($bookmarkedMap[(int) $q['id']]); ?>
                        <div class="d-flex align-items-center gap-2 small text-muted">
                            <button type="button"
                                    class="btn btn-sm py-0 px-2 bookmark-toggle-btn <?= $isMarked ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>"
                                    data-qid="<?= (int) $q['id'] ?>" title="Bookmark soal ini">
                                <i class="bi <?= $isMarked ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                                <span class="bm-label"><?= $isMarked ? 'Tersimpan' : 'Bookmark' ?></span>
                            </button>
                            <button type="button"
                                    class="btn btn-outline-danger btn-sm py-0 px-2 report-question-btn"
                                    data-qid="<?= (int) $q['id'] ?>"
                                    data-qcode="<?= esc($q['question_code']) ?>"
                                    title="Laporkan typo atau kunci jawaban diragukan">
                                <i class="bi bi-flag"></i>
                            </button>
                            <span class="fw-semibold text-dark"><?= esc($q['question_code']) ?></span>
                            <span>&bull;</span>
                            <a href="<?= site_url('bank-soal/' . $q['id']) ?>" class="text-decoration-none">Detail &rarr;</a>
                        </div>
                    </div>

                    <div class="fs-6 fw-medium mb-3 lh-base">
                        <?= format_question_text($q['question_text']) ?>
                    </div>

                    <?php if (! empty($q['question_image'])): ?>
                        <div class="mb-3 text-center">
                            <img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:320px;">
                        </div>
                    <?php endif; ?>

                    <?php if (! empty($q['question_svg'])): ?>
                        <div class="mb-3 text-center">
                            <?= sanitize_svg($q['question_svg']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($options as $letter => $opt): ?>
                            <button type="button"
                                    class="option-btn practice-opt-btn"
                                    data-option="<?= $letter ?>"
                                    data-score="<?= $opt['score'] ?>">
                                <span class="option-letter"><?= $letter ?></span>
                                <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                                <span class="opt-score-pill badge bg-secondary-subtle text-dark d-none">
                                    <?= $opt['score'] ?> poin
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="practice-feedback alert py-2 px-3 small d-none mb-3"></div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                        <div class="small text-muted">
                            <i class="bi bi-bookmark-check me-1 text-primary"></i>
                            Ref: <?= esc($q['source_reference'] ?? 'Kisi-Kisi BKN') ?> (<?= esc($q['year_tag']) ?>)
                        </div>
                        <button type="button"
                                class="btn btn-outline-primary btn-sm fw-semibold toggle-explanation-btn"
                                data-bs-toggle="collapse"
                                data-bs-target="#exp-<?= (int) $q['id'] ?>">
                            <i class="bi bi-lightbulb me-1"></i>Kunci &amp; Pembahasan
                        </button>
                    </div>

                    <div class="collapse mt-3" id="exp-<?= (int) $q['id'] ?>">
                        <div class="bg-light rounded-3 p-3 border-start border-4 border-primary">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge bg-success px-3 py-2">
                                    Kunci Terbaik: Opsi <?= esc($q['correct_option']) ?>
                                </span>
                                <?php if ($isWeighted): ?>
                                    <div class="d-flex flex-wrap gap-1 small">
                                        <?php foreach ($options as $letter => $opt): ?>
                                            <span class="badge <?= $letter === $q['correct_option'] ? 'bg-success-subtle text-success border border-success' : 'bg-white text-dark border' ?>">
                                                <?= $letter ?>: <?= $opt['score'] ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="small text-muted">Benar = +5 poin, Salah/Kosong = 0 poin</span>
                                <?php endif; ?>
                            </div>
                            <div class="small lh-base text-dark">
                                <strong>Pembahasan:</strong> <?= format_question_text($q['explanation']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= $pager->links('bank', 'bootstrap_full') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const practiceLogUrl = '<?= site_url('bank-soal/catat-latihan') ?>';
const bookmarkToggleUrl = '<?= site_url('bookmark/toggle') ?>';
const isLoggedInUser = <?= session()->get('is_logged_in') ? 'true' : 'false' ?>;
let practiceCsrfName = '<?= csrf_token() ?>';
let practiceCsrfHash = '<?= csrf_hash() ?>';

document.querySelectorAll('.bookmark-toggle-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        const qid = parseInt(btn.dataset.qid || '0', 10);
        if (!qid) return;
        const payload = { question_id: qid };
        payload[practiceCsrfName] = practiceCsrfHash;
        try {
            const res = await fetch(bookmarkToggleUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': practiceCsrfHash
                },
                body: JSON.stringify(payload)
            });
            const d = await res.json();
            if (d.csrf_hash) practiceCsrfHash = d.csrf_hash;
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

document.querySelectorAll('.question-practice-card').forEach(card => {
    const qid = parseInt(card.dataset.qid || '0', 10);
    const correctOpt = card.dataset.correct;
    const isWeighted = card.dataset.weighted === '1';
    const buttons = card.querySelectorAll('.practice-opt-btn');
    const feedback = card.querySelector('.practice-feedback');
    const collapseEl = card.querySelector('.collapse');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const chosen = btn.dataset.option;
            const score = parseInt(btn.dataset.score || '0', 10);

            buttons.forEach(b => {
                b.classList.remove('selected', 'is-correct', 'is-wrong');
                const pill = b.querySelector('.opt-score-pill');
                if (pill) pill.classList.remove('d-none');

                if (b.dataset.option === correctOpt) {
                    b.classList.add('is-correct');
                } else if (b.dataset.option === chosen) {
                    b.classList.add('is-wrong');
                }
            });

            feedback.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');
            if (chosen === correctOpt) {
                feedback.classList.add('alert-success');
                feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>Tepat!</strong> Pilihan <strong>${chosen}</strong> meraih skor tertinggi (+${score} poin).`;
            } else if (isWeighted && score > 0) {
                feedback.classList.add('alert-warning');
                feedback.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Pilihan <strong>${chosen}</strong> bernilai <strong>+${score} poin</strong>. Opsi paling optimal bernilai maksimal adalah <strong>${correctOpt}</strong>.`;
            } else {
                feedback.classList.add('alert-danger');
                feedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Belum tepat (0 poin). Jawaban yang benar adalah <strong>${correctOpt}</strong> (+5 poin).`;
            }

            if (collapseEl && !collapseEl.classList.contains('show')) {
                new bootstrap.Collapse(collapseEl, { toggle: true });
            }

            if (isLoggedInUser && qid > 0) {
                const payload = { question_id: qid, selected_option: chosen };
                payload[practiceCsrfName] = practiceCsrfHash;
                fetch(practiceLogUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': practiceCsrfHash
                    },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(d => { if (d.csrf_hash) practiceCsrfHash = d.csrf_hash; })
                .catch(() => {});
            }
        });
    });
});
</script>
<?= $this->endSection() ?>

