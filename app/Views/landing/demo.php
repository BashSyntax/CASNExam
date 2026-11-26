<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4" style="max-width: 860px;">
    <div class="card border-0 rounded-4 hero-casn p-4 mb-4 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-lightning-charge-fill me-1"></i>MINI TRYOUT DEMO GRATIS</span>
                <h1 class="h3 fw-bold mb-1">Uji Kemampuan SKD CPNS (<?= count($questions) ?> Soal Contoh)</h1>
                <p class="small text-white-50 mb-0">Tanpa perlu login — pilih jawaban lalu lihat skor &amp; pembahasan instan!</p>
            </div>
            <div class="text-end">
                <div class="small text-white-50">Skor Demo Anda</div>
                <div class="fs-2 fw-bold text-info"><span id="demoScoreVal">0</span> / <span id="demoMaxVal">0</span></div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-column gap-4 mb-4">
        <?php
        $totalDemoMax = 0;
        foreach ($questions as $idx => $q):
            $maxQ = max((int) $q['score_a'], (int) $q['score_b'], (int) $q['score_c'], (int) $q['score_d'], (int) $q['score_e']);
            $totalDemoMax += $maxQ;
            $isWeighted = $q['scoring_type'] !== 'fixed';
            $opts = [
                'A' => ['text' => $q['option_a'], 'score' => (int) $q['score_a']],
                'B' => ['text' => $q['option_b'], 'score' => (int) $q['score_b']],
                'C' => ['text' => $q['option_c'], 'score' => (int) $q['score_c']],
                'D' => ['text' => $q['option_d'], 'score' => (int) $q['score_d']],
            ];
            if (! empty($q['option_e'])) {
                $opts['E'] = ['text' => $q['option_e'], 'score' => (int) $q['score_e']];
            }
        ?>
            <div class="card card-casn p-4 demo-q-card" data-idx="<?= $idx ?>" data-correct="<?= esc($q['correct_option']) ?>" data-weighted="<?= $isWeighted ? '1' : '0' ?>">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge bg-dark">Soal <?= $idx + 1 ?> / <?= count($questions) ?></span>
                    <span class="badge badge-soft-<?= esc($q['badge_color']) ?>"><?= esc($q['category_short']) ?></span>
                    <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                </div>

                <div class="fs-6 fw-medium mb-3 lh-base"><?= format_question_text($q['question_text']) ?></div>

                <?php if (! empty($q['question_image'])): ?>
                    <div class="mb-3 text-center"><img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:300px;"></div>
                <?php endif; ?>
                <?php if (! empty($q['question_svg'])): ?>
                    <div class="mb-3 text-center"><?= sanitize_svg($q['question_svg']) ?></div>
                <?php endif; ?>

                <div class="d-flex flex-column gap-2 mb-3">
                    <?php foreach ($opts as $letter => $opt): ?>
                        <button type="button" class="option-btn demo-opt-btn" data-option="<?= $letter ?>" data-score="<?= $opt['score'] ?>">
                            <span class="option-letter"><?= $letter ?></span>
                            <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                            <span class="opt-score-pill badge bg-secondary-subtle text-dark d-none"><?= $opt['score'] ?> poin</span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="demo-feedback alert py-2 px-3 small d-none mb-2"></div>
                <div class="demo-explanation bg-light rounded-3 p-3 border-start border-4 border-primary small d-none">
                    <div class="fw-bold text-primary mb-1">Kunci Optimal: Opsi <?= esc($q['correct_option']) ?> &bull; Pembahasan:</div>
                    <div><?= format_question_text($q['explanation']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Conversion CTA Card -->
    <div class="card card-casn p-4 p-md-5 text-center border-primary border-2 mb-5">
        <h2 class="h4 fw-bold mb-2">Ingin Akses Ratusan Soal, Simulasi CAT 100 Menit &amp; Rapor PDF?</h2>
        <p class="small text-muted mb-4">
            Buat akun CASNEXAM sekarang untuk membuka seluruh Bank Soal, Modul Materi, Grafik Skor Chart.js, Daily Quiz, dan Leaderboard!
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php if (! empty($allowSelfRegistration)): ?>
                <a href="<?= site_url('register') ?>" class="btn btn-success btn-lg fw-bold px-4">
                    <i class="bi bi-person-plus-fill me-1"></i>Daftar Gratis (Aktif <?= (int) $trialDays ?> Hari)
                </a>
            <?php endif; ?>
            <a href="<?= site_url('login') ?>" class="btn btn-primary btn-lg fw-semibold px-4">
                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Akun
            </a>
            <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary btn-lg px-4">Kembali</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const scores = {};
    document.getElementById('demoMaxVal').textContent = '<?= (int) $totalDemoMax ?>';

    function updateTotal() {
        const total = Object.values(scores).reduce((a, b) => a + b, 0);
        document.getElementById('demoScoreVal').textContent = total;
    }

    document.querySelectorAll('.demo-q-card').forEach(card => {
        const idx        = card.dataset.idx;
        const correctOpt = card.dataset.correct;
        const isWeighted = card.dataset.weighted === '1';
        const buttons    = card.querySelectorAll('.demo-opt-btn');
        const feedback   = card.querySelector('.demo-feedback');
        const expBox     = card.querySelector('.demo-explanation');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const chosen = btn.dataset.option;
                const sc     = parseInt(btn.dataset.score || '0', 10);
                scores[idx]  = sc;
                updateTotal();

                buttons.forEach(b => {
                    b.classList.remove('selected', 'is-correct', 'is-wrong');
                    b.querySelector('.opt-score-pill')?.classList.remove('d-none');
                    if (b.dataset.option === correctOpt) b.classList.add('is-correct');
                    else if (b.dataset.option === chosen) b.classList.add('is-wrong');
                });

                feedback.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');
                if (chosen === correctOpt) {
                    feedback.classList.add('alert-success');
                    feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>Tepat!</strong> (+${sc} poin)`;
                } else if (isWeighted && sc > 0) {
                    feedback.classList.add('alert-warning');
                    feedback.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Pilihan ${chosen} bernilai +${sc} poin. Opsi poin maksimal: <strong>${correctOpt}</strong>.`;
                } else {
                    feedback.classList.add('alert-danger');
                    feedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Belum tepat (0 poin). Kunci jawaban: <strong>${correctOpt}</strong>.`;
                }
                expBox?.classList.remove('d-none');
            });
        });
    });
})();
</script>
<?= $this->endSection() ?>

