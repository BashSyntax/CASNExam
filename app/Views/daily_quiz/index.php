<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$dailyStreak   = (int) ($streak['daily_streak'] ?? 0);
$longestStreak = (int) ($streak['longest_streak'] ?? 0);
$doneToday     = ! empty($streak['done_today']);
$isInProgress  = $todayQuiz && $todayQuiz['status'] === 'in_progress';
$isCompleted   = $todayQuiz && $todayQuiz['status'] === 'completed';
?>
<div class="container py-4">
    <!-- Hero Streak Banner -->
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark fw-bold mb-2">
                    <i class="bi bi-fire me-1"></i>Tantangan Harian • Daily Quiz
                </span>
                <h1 class="h2 fw-bold mb-2">Latihan Cepat Harian &amp; Streak Belajar</h1>
                <p class="mb-0 text-white-50">
                    Jawab 5–10 soal acak setiap hari untuk menjaga ketajaman logika TWK, TIU, TKP dan membangun kebiasaan belajar konsisten.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="bg-white bg-opacity-10 rounded-4 p-3">
                    <div class="row g-2 text-center mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-3 bg-dark bg-opacity-25">
                                <div class="fs-2 fw-bold text-warning lh-1">
                                    <i class="bi bi-fire"></i> <?= $dailyStreak ?>
                                </div>
                                <div class="small text-white-50 mt-1">Streak Aktif (Hari)</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3 bg-dark bg-opacity-25">
                                <div class="fs-2 fw-bold text-info lh-1">
                                    <i class="bi bi-award-fill"></i> <?= $longestStreak ?>
                                </div>
                                <div class="small text-white-50 mt-1">Rekor Terpanjang</div>
                            </div>
                        </div>
                    </div>
                    <!-- 7-Day Activity Strip -->
                    <div class="d-flex justify-content-between gap-1 text-center">
                        <?php foreach ($weekStrip as $day): ?>
                            <div class="flex-fill p-1 rounded-3 <?= $day['completed'] ? 'bg-success text-white' : ($day['is_today'] ? 'bg-warning text-dark' : 'bg-white bg-opacity-10 text-white-50') ?>">
                                <div style="font-size:0.68rem;" class="fw-semibold"><?= esc($day['label']) ?></div>
                                <div class="fw-bold small">
                                    <?php if ($day['completed']): ?>
                                        <i class="bi bi-check-lg"></i>
                                    <?php else: ?>
                                        <?= esc($day['day_num']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mode 1: Not started yet today -->
    <?php if (! $todayQuiz): ?>
        <div class="card card-casn p-4 p-md-5 text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning mx-auto mb-3" style="width:72px;height:72px;">
                <i class="bi bi-lightning-charge-fill fs-1"></i>
            </div>
            <h2 class="h4 fw-bold mb-2">Siap Menjaga Streak Hari Ini (<?= date('d M Y') ?>)?</h2>
            <p class="text-muted small mx-auto mb-4" style="max-width:540px;">
                Pilih jumlah soal untuk tantangan hari ini. Soal dipilih secara acak dari bank soal terverifikasi lengkap dengan pembahasan otomatis setelah selesai.
            </p>
            <form method="post" action="<?= site_url('daily-quiz/mulai') ?>" class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                <?= csrf_field() ?>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="question_count" id="dq5" value="5">
                    <label class="btn btn-outline-primary fw-semibold" for="dq5">5 Soal Cepat (~5 mnt)</label>
                    <input type="radio" class="btn-check" name="question_count" id="dq10" value="10" checked>
                    <label class="btn btn-outline-primary fw-semibold" for="dq10">10 Soal Standar (~10 mnt)</label>
                </div>
                <button type="submit" class="btn btn-warning text-dark fw-bold px-4 py-2 shadow-sm">
                    <i class="bi bi-play-fill me-1"></i>Mulai Daily Quiz Hari Ini
                </button>
            </form>
        </div>

    <!-- Mode 2: Quiz in progress -->
    <?php elseif ($isInProgress): ?>
        <form method="post" action="<?= site_url('daily-quiz/selesai') ?>" id="dailyQuizForm">
            <?= csrf_field() ?>
            <input type="hidden" name="quiz_id" value="<?= (int) $todayQuiz['id'] ?>">

            <div class="card card-casn p-3 mb-4 sticky-top shadow-sm" style="top:64px; z-index:1005;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small fw-bold">
                        <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                        Daily Quiz <?= date('d M Y') ?> &bull;
                        Terjawab: <span id="dqAnsweredCount" class="text-primary">0</span> / <?= count($questions) ?>
                    </div>
                    <div class="progress flex-grow-1 mx-md-3" style="height:8px; max-width:300px;">
                        <div id="dqProgressBar" class="progress-bar bg-warning" style="width:0%"></div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm fw-bold px-3">
                        <i class="bi bi-send-check me-1"></i>Kumpulkan &amp; Klaim Streak
                    </button>
                </div>
            </div>

            <div class="d-flex flex-column gap-4 mb-4">
                <?php foreach ($questions as $idx => $q): ?>
                    <?php
                    $qid  = (int) $q['id'];
                    $opts = [
                        'A' => $q['option_a'],
                        'B' => $q['option_b'],
                        'C' => $q['option_c'],
                        'D' => $q['option_d'],
                    ];
                    if (! empty($q['option_e'])) {
                        $opts['E'] = $q['option_e'];
                    }
                    ?>
                    <div class="card card-casn p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="d-flex gap-2 align-items-center">
                                <span class="badge bg-dark">Soal <?= $idx + 1 ?> / <?= count($questions) ?></span>
                                <span class="badge badge-soft-<?= esc($q['badge_color']) ?>"><?= esc($q['category_short']) ?></span>
                                <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                            </div>
                            <span class="small text-muted"><?= esc($q['question_code']) ?></span>
                        </div>

                        <div class="fs-6 fw-medium mb-3 lh-base"><?= format_question_text($q['question_text']) ?></div>

                        <?php if (! empty($q['question_image'])): ?>
                            <div class="mb-3 text-center"><img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:300px;"></div>
                        <?php endif; ?>
                        <?php if (! empty($q['question_svg'])): ?>
                            <div class="mb-3 text-center"><?= sanitize_svg($q['question_svg']) ?></div>
                        <?php endif; ?>

                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($opts as $letter => $optText): ?>
                                <label class="option-btn dq-option-label mb-0" data-qid="<?= $qid ?>">
                                    <input type="radio" name="answers[<?= $qid ?>]" value="<?= $letter ?>" class="d-none dq-radio" data-qid="<?= $qid ?>">
                                    <span class="option-letter"><?= $letter ?></span>
                                    <span class="flex-grow-1 small"><?= format_question_text($optText) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mb-5">
                <button type="submit" class="btn btn-success btn-lg fw-bold px-5 shadow-sm">
                    <i class="bi bi-check2-circle me-2"></i>Selesaikan Daily Quiz &amp; Lihat Pembahasan
                </button>
            </div>
        </form>

    <!-- Mode 3: Completed today -->
    <?php elseif ($isCompleted): ?>
        <?php
        $pct = (int) $todayQuiz['max_score'] > 0
            ? round(((int) $todayQuiz['total_score'] / (int) $todayQuiz['max_score']) * 100, 1)
            : 0;
        ?>
        <div class="card border-0 rounded-4 bg-success bg-gradient text-white p-4 mb-4 shadow-sm">
            <div class="row align-items-center gy-3">
                <div class="col-md-8">
                    <span class="badge bg-white text-success fw-bold mb-2">
                        <i class="bi bi-patch-check-fill me-1"></i>Daily Quiz Hari Ini Tuntas!
                    </span>
                    <h2 class="h4 fw-bold mb-1">Skor Anda: <?= (int) $todayQuiz['total_score'] ?> / <?= (int) $todayQuiz['max_score'] ?> (<?= $pct ?>%)</h2>
                    <p class="small mb-0 opacity-75">
                        Jawaban optimal: <strong><?= (int) $todayQuiz['correct_count'] ?> / <?= (int) $todayQuiz['total_questions'] ?></strong> soal &bull;
                        Streak belajar aktif: <strong><?= $dailyStreak ?> hari</strong>!
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <form method="post" action="<?= site_url('daily-quiz/mulai') ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="question_count" value="10">
                        <button type="submit" class="btn btn-light btn-sm fw-bold text-success">
                            <i class="bi bi-arrow-repeat me-1"></i>Latihan Bonus 10 Soal Lagi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Review Answers -->
        <h3 class="h5 fw-bold mb-3"><i class="bi bi-journal-check text-primary me-2"></i>Pembahasan Daily Quiz Hari Ini</h3>
        <div class="d-flex flex-column gap-3 mb-5">
            <?php foreach ($questions as $idx => $q): ?>
                <?php
                $qid      = (int) $q['id'];
                $chosen   = $answers[$qid] ?? ($answers[(string) $qid] ?? null);
                $optimal  = $chosen === $q['correct_option'];
                $isMarked = ! empty($bookmarkedMap[$qid]);
                $opts     = [
                    'A' => ['text' => $q['option_a'], 'score' => (int) $q['score_a']],
                    'B' => ['text' => $q['option_b'], 'score' => (int) $q['score_b']],
                    'C' => ['text' => $q['option_c'], 'score' => (int) $q['score_c']],
                    'D' => ['text' => $q['option_d'], 'score' => (int) $q['score_d']],
                ];
                if (! empty($q['option_e'])) {
                    $opts['E'] = ['text' => $q['option_e'], 'score' => (int) $q['score_e']];
                }
                ?>
                <div class="card card-casn p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="d-flex gap-2 align-items-center">
                            <span class="badge bg-dark">No. <?= $idx + 1 ?></span>
                            <span class="badge badge-soft-<?= esc($q['badge_color']) ?>"><?= esc($q['category_short']) ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <button type="button" class="btn btn-sm bookmark-toggle-btn <?= $isMarked ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>" data-qid="<?= $qid ?>">
                                <i class="bi <?= $isMarked ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                                <span class="bm-label"><?= $isMarked ? 'Tersimpan' : 'Bookmark' ?></span>
                            </button>
                            <span class="badge <?= $optimal ? 'bg-success' : 'bg-danger' ?> py-2">
                                Jawaban Anda: <?= $chosen ? esc($chosen) : 'Kosong' ?>
                            </span>
                        </div>
                    </div>

                    <div class="fw-medium mb-3"><?= format_question_text($q['question_text']) ?></div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($opts as $letter => $opt): ?>
                            <?php
                            $cls = '';
                            if ($letter === $q['correct_option']) $cls = 'is-correct';
                            elseif ($letter === $chosen) $cls = 'is-wrong';
                            ?>
                            <div class="option-btn py-2 px-3 <?= $cls ?>" style="cursor:default;">
                                <span class="option-letter"><?= $letter ?></span>
                                <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                                <span class="badge bg-light text-dark border"><?= $opt['score'] ?> poin</span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="bg-light rounded-3 p-3 border-start border-4 border-primary small">
                        <div class="fw-bold text-primary mb-1">Kunci Optimal: Opsi <?= esc($q['correct_option']) ?></div>
                        <div><?= format_question_text($q['explanation']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Recent Daily Quiz History -->
    <?php if (! empty($history)): ?>
        <div class="card card-casn p-4">
            <h3 class="h6 fw-bold mb-3"><i class="bi bi-calendar-check text-primary me-2"></i>Riwayat Daily Quiz Terakhir</h3>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center">Jumlah Soal</th>
                            <th class="text-center">Optimal</th>
                            <th class="text-center">Skor</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc(date('d M Y', strtotime((string) $h['quiz_date']))) ?></td>
                                <td class="text-center"><?= (int) $h['total_questions'] ?> soal</td>
                                <td class="text-center"><?= (int) $h['correct_count'] ?> / <?= (int) $h['total_questions'] ?></td>
                                <td class="text-center fw-bold text-primary"><?= (int) $h['total_score'] ?> / <?= (int) $h['max_score'] ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $h['status'] === 'completed' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                        <?= $h['status'] === 'completed' ? 'Selesai' : 'Berlangsung' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const total = <?= count($questions) ?>;
    const answeredMap = {};

    document.querySelectorAll('.dq-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            const qid = radio.dataset.qid;
            document.querySelectorAll(`.dq-option-label[data-qid="${qid}"]`).forEach(l => l.classList.remove('selected'));
            radio.closest('.dq-option-label')?.classList.add('selected');
            answeredMap[qid] = radio.value;

            const done = Object.keys(answeredMap).length;
            const cntEl = document.getElementById('dqAnsweredCount');
            const barEl = document.getElementById('dqProgressBar');
            if (cntEl) cntEl.textContent = done;
            if (barEl && total > 0) barEl.style.width = Math.round((done / total) * 100) + '%';
        });
    });

    // Bookmark buttons on completed review
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
    document.querySelectorAll('.bookmark-toggle-btn').forEach(btn => {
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
                    if (lbl) lbl.textContent = d.bookmarked ? 'Tersimpan' : 'Bookmark';
                }
            } catch (_) {}
        });
    });
})();
</script>
<?= $this->endSection() ?>

