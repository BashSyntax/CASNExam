<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isWeighted = $question['scoring_type'] !== 'fixed';
$options = [
    'A' => ['text' => $question['option_a'], 'score' => (int) $question['score_a']],
    'B' => ['text' => $question['option_b'], 'score' => (int) $question['score_b']],
    'C' => ['text' => $question['option_c'], 'score' => (int) $question['score_c']],
    'D' => ['text' => $question['option_d'], 'score' => (int) $question['score_d']],
];
if (! empty($question['option_e'])) {
    $options['E'] = ['text' => $question['option_e'], 'score' => (int) $question['score_e']];
}
?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('bank-soal') ?>">Bank Soal</a></li>
            <li class="breadcrumb-item active"><?= esc($question['question_code']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-casn p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge badge-soft-<?= esc($question['badge_color']) ?> px-3 py-2 fw-semibold">
                            <?= esc($question['category_short']) ?> — <?= esc($question['category_name']) ?>
                        </span>
                        <span class="badge bg-light text-dark border"><?= esc($question['topic_name']) ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button"
                                id="detailBookmarkBtn"
                                class="btn btn-sm <?= ! empty($isBookmarked) ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>"
                                data-qid="<?= (int) $question['id'] ?>">
                            <i class="bi <?= ! empty($isBookmarked) ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                            <span class="bm-label"><?= ! empty($isBookmarked) ? 'Tersimpan di Bookmark' : 'Bookmark Soal Ini' ?></span>
                        </button>
                        <button type="button"
                                class="btn btn-outline-danger btn-sm report-question-btn"
                                data-qid="<?= (int) $question['id'] ?>"
                                data-qcode="<?= esc($question['question_code']) ?>"
                                title="Laporkan typo atau kunci keliru">
                            <i class="bi bi-flag me-1"></i>Lapor Soal
                        </button>
                        <span class="badge bg-dark"><?= esc($question['question_code']) ?></span>
                    </div>
                </div>

                <h1 class="h5 fw-bold lh-base mb-3"><?= format_question_text($question['question_text']) ?></h1>

                <?php if (! empty($question['question_image'])): ?>
                    <div class="mb-3 text-center">
                        <img src="<?= base_url($question['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:340px;">
                    </div>
                <?php endif; ?>

                <?php if (! empty($question['question_svg'])): ?>
                    <div class="mb-3 text-center">
                        <?= sanitize_svg($question['question_svg']) ?>
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-column gap-2 mb-4">
                    <?php foreach ($options as $letter => $opt): ?>
                        <?php $isBest = $letter === $question['correct_option']; ?>
                        <div class="option-btn <?= $isBest ? 'is-correct' : '' ?>" style="cursor:default;">
                            <span class="option-letter"><?= $letter ?></span>
                            <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                            <span class="badge <?= $isBest ? 'bg-success' : 'bg-light text-dark border' ?>">
                                <?= $opt['score'] ?> poin
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="bg-light rounded-3 p-4 border-start border-4 border-success">
                    <h2 class="h6 fw-bold text-success mb-2">
                        <i class="bi bi-check2-circle me-1"></i>Kunci Jawaban Terbaik: Opsi <?= esc($question['correct_option']) ?>
                    </h2>
                    <p class="mb-2 small lh-base"><?= format_question_text($question['explanation']) ?></p>
                    <div class="small text-muted pt-2 border-top">
                        <i class="bi bi-bookmark-star me-1 text-primary"></i>
                        Sumber Referensi: <strong><?= esc($question['source_reference'] ?? 'Kisi-Kisi BKN') ?></strong> (<?= esc($question['year_tag']) ?>)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-casn p-4 mb-3">
                <h3 class="h6 fw-bold mb-3">Informasi Soal</h3>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li class="d-flex justify-content-between"><span class="text-muted">Kode Soal</span><strong><?= esc($question['question_code']) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="text-muted">Kategori</span><strong><?= esc($question['category_short']) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="text-muted">Sub-Materi</span><strong><?= esc($question['topic_name']) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="text-muted">Kesulitan</span><strong class="text-capitalize"><?= esc($question['difficulty']) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="text-muted">Sistem Skor</span><strong><?= $isWeighted ? 'Berbobot (1–5 / 1–4)' : 'Benar +5 / Salah 0' ?></strong></li>
                </ul>
                <hr>
                <a href="<?= site_url('bank-soal?category=' . urlencode($question['category_code'])) ?>" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Bank Soal <?= esc($question['category_short']) ?>
                </a>
            </div>

            <?php if (! empty($related)): ?>
                <div class="card card-casn p-4">
                    <h3 class="h6 fw-bold mb-3">Soal Terkait Lainnya</h3>
                    <div class="list-group list-group-flush">
                        <?php foreach ($related as $rel): ?>
                            <a href="<?= site_url('bank-soal/' . $rel['id']) ?>" class="list-group-item list-group-item-action px-0 py-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-soft-<?= esc($rel['badge_color']) ?>"><?= esc($rel['question_code']) ?></span>
                                    <span class="text-muted text-capitalize" style="font-size:0.74rem;"><?= esc($rel['difficulty']) ?></span>
                                </div>
                                <div class="small text-dark"><?= format_question_excerpt($rel['question_text'], 88) ?></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const btn = document.getElementById('detailBookmarkBtn');
    if (!btn) return;
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
    btn.addEventListener('click', async () => {
        const qid = parseInt(btn.dataset.qid || '0', 10);
        const payload = { question_id: qid };
        payload[csrfName] = csrfHash;
        try {
            const res = await fetch('<?= site_url('bookmark/toggle') ?>', {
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
                if (lbl) lbl.textContent = d.bookmarked ? 'Tersimpan di Bookmark' : 'Bookmark Soal Ini';
            }
        } catch (_) {}
    });
})();
</script>
<?= $this->endSection() ?>

