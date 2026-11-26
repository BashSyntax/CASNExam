<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$pctTotal = $attempt['max_possible_score'] > 0
    ? round(($attempt['total_score'] / $attempt['max_possible_score']) * 100, 1)
    : 0;
$durMin = floor(((int) $attempt['duration_seconds']) / 60);
$durSec = ((int) $attempt['duration_seconds']) % 60;
?>
<div class="container py-4">
    <!-- Result Banner -->
    <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4">
        <div class="p-4 p-lg-5 text-white <?= $attempt['is_passed'] ? 'bg-success bg-gradient' : 'bg-dark bg-gradient' ?>">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="badge <?= $attempt['is_passed'] ? 'bg-white text-success' : 'bg-warning text-dark' ?> px-3 py-2 fw-bold mb-2">
                        <i class="bi <?= $attempt['is_passed'] ? 'bi-trophy-fill' : 'bi-exclamation-circle-fill' ?> me-1"></i>
                        <?= $attempt['is_passed'] ? 'MEMENUHI AMBANG BATAS (LULUS)' : 'BELUM MEMENUHI AMBANG BATAS' ?>
                    </span>
                    <h1 class="h3 fw-bold mb-1"><?= esc($attempt['package_title']) ?></h1>
                    <p class="mb-0 opacity-75 small">
                        Peserta: <strong><?= esc($attempt['participant_name']) ?></strong> &bull;
                        Selesai: <?= esc($attempt['finished_at']) ?> &bull;
                        Durasi: <?= $durMin ?> menit <?= $durSec ?> detik &bull;
                        Pindah Tab: <strong><?= (int) ($attempt['tab_switch_count'] ?? 0) ?>x</strong>
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="small text-uppercase opacity-75">Total Skor Diperoleh</div>
                    <div class="display-4 fw-extrabold lh-1">
                        <?= (int) $attempt['total_score'] ?>
                        <span class="fs-5 fw-normal opacity-75">/ <?= (int) $attempt['max_possible_score'] ?></span>
                    </div>
                    <div class="small opacity-75 mt-1">
                        Capaian <?= $pctTotal ?>% &bull; Terjawab <?= (int) $attempt['answered_count'] ?>/<?= (int) $attempt['total_questions'] ?> soal
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Breakdown -->
    <div class="row g-3 mb-4">
        <?php foreach ($categoryStats as $stat): ?>
            <?php
            $pct = $stat['max_score'] > 0 ? min(100, round(($stat['score'] / $stat['max_score']) * 100)) : 0;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-casn p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-soft-<?= esc($stat['badge_color']) ?> px-3 py-2 fw-bold">
                            <?= esc($stat['short_name']) ?>
                        </span>
                        <span class="badge <?= $stat['passed'] ? 'bg-success' : 'bg-danger' ?>">
                            <?= $stat['passed'] ? 'LULUS PG' : 'DI BAWAH PG' ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <span class="fs-2 fw-bold"><?= (int) $stat['score'] ?></span>
                        <span class="text-muted small">/ <?= (int) $stat['max_score'] ?> poin</span>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-<?= $stat['passed'] ? 'success' : 'danger' ?>" style="width: <?= $pct ?>%"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Target PG Paket: <strong><?= (int) $stat['target'] ?></strong></span>
                        <span>Optimal: <?= (int) $stat['optimal'] ?>/<?= (int) $stat['count'] ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Topic Evaluation Table -->
    <?php if (! empty($weakRecommendations)): ?>
        <div class="card card-casn p-4 mb-4 border-start border-4 border-danger">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-bullseye text-danger me-2"></i>Rekomendasi Materi &amp; Latihan Ulang Otomatis</h2>
                    <div class="small text-muted">Sub-materi dengan akurasi terendah pada simulasi ini — langsung pelajari materinya atau latih ulang soal yang salah.</div>
                </div>
                <a href="<?= site_url('analisis') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="bi bi-graph-up me-1"></i>Analisis Lengkap
                </a>
            </div>
            <div class="row g-3">
                <?php foreach ($weakRecommendations as $wr): ?>
                    <?php
                    $mUrl = ! empty($wr['material'])
                        ? site_url('materi/' . $wr['material']['slug'])
                        : site_url('materi?category=' . urlencode($wr['category_code']));
                    $dUrl = ! empty($wr['topic_slug'])
                        ? site_url('latihan-salah?topic=' . urlencode($wr['topic_slug']))
                        : site_url('latihan-salah');
                    ?>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-soft-<?= esc($wr['badge_color']) ?>"><?= esc($wr['category_short']) ?></span>
                                <span class="badge bg-danger">Akurasi <?= esc((string) $wr['accuracy']) ?>%</span>
                            </div>
                            <div class="fw-bold small mb-2 flex-grow-1"><?= esc($wr['topic']) ?></div>
                            <div class="d-flex gap-2">
                                <a href="<?= $mUrl ?>" class="btn btn-primary btn-sm flex-grow-1">
                                    <i class="bi bi-book me-1"></i>Pelajari Materinya
                                </a>
                                <a href="<?= $dUrl ?>" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-arrow-repeat me-1"></i>Latih Ulang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card card-casn p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Analisis Penguasaan per Sub-Materi</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('tryout/rapor/' . $attempt['attempt_token']) ?>" target="_blank" class="btn btn-success btn-sm fw-semibold">
                    <i class="bi bi-printer-fill me-1"></i>Cetak / Unduh Rapor PDF
                </a>
                <a href="<?= site_url('leaderboard/' . $attempt['package_slug']) ?>" class="btn btn-warning btn-sm text-dark fw-semibold">
                    <i class="bi bi-trophy-fill me-1"></i>Leaderboard Paket
                </a>
                <a href="<?= site_url('latihan-salah') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                    <i class="bi bi-arrow-repeat me-1"></i>Latih Soal Salah
                </a>
                <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm fw-semibold">
                    <i class="bi bi-play-circle me-1"></i>Coba Paket Lain
                </a>
                <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-secondary btn-sm">Riwayat</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sub-Materi / Kisi-Kisi</th>
                        <th>Kategori</th>
                        <th class="text-center">Jumlah Soal</th>
                        <th class="text-center">Skor</th>
                        <th style="width: 24%;">Penguasaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topicStats as $t): ?>
                        <?php
                        $tpct = $t['max_score'] > 0 ? round(($t['score'] / $t['max_score']) * 100) : 0;
                        $barColor = $tpct >= 75 ? 'success' : ($tpct >= 50 ? 'warning' : 'danger');
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($t['topic']) ?></td>
                            <td><span class="badge badge-soft-<?= esc($t['badge_color']) ?>"><?= esc($t['category_short']) ?></span></td>
                            <td class="text-center"><?= (int) $t['count'] ?></td>
                            <td class="text-center fw-bold"><?= (int) $t['score'] ?> / <?= (int) $t['max_score'] ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:7px;">
                                        <div class="progress-bar bg-<?= $barColor ?>" style="width:<?= $tpct ?>%"></div>
                                    </div>
                                    <span class="fw-semibold" style="width:38px;"><?= $tpct ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Time-per-Question Analytics -->
    <?php if (! empty($timeStats)): ?>
        <div class="card card-casn p-4 mb-4 border-start border-4 border-info">
            <div class="row g-3 align-items-center">
                <div class="col-lg-4">
                    <h2 class="h6 fw-bold mb-1"><i class="bi bi-stopwatch-fill text-info me-2"></i>Analisis Kecepatan (Time-per-Question)</h2>
                    <div class="d-flex align-items-baseline gap-2 my-2">
                        <span class="fs-2 fw-bold text-primary"><?= (int) $timeStats['avg_seconds'] ?> dtk</span>
                        <span class="small text-muted">/ soal (Target ideal: <?= (int) $timeStats['ideal_seconds'] ?> dtk/soal)</span>
                    </div>
                    <div class="small">
                        <?php if ((int) $timeStats['avg_seconds'] <= (int) $timeStats['ideal_seconds']): ?>
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Kecepatan Optimal — Aman terhadap batas waktu CAT</span>
                        <?php else: ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>Perlu percepatan pada soal-soal panjang</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-8">
                    <?php if (! empty($timeStats['slowest'])): ?>
                        <div class="small fw-bold text-muted mb-2">5 Soal Paling Menyita Waktu:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($timeStats['slowest'] as $sl): ?>
                                <div class="p-2 px-3 rounded-3 bg-light border small">
                                    <span class="badge bg-dark me-1">No. <?= (int) $sl['number'] ?></span>
                                    <span class="badge badge-soft-<?= esc($sl['badge_color']) ?> me-1"><?= esc($sl['category_short']) ?></span>
                                    <strong><?= (int) $sl['seconds'] ?> dtk</strong>
                                    <span class="text-muted ms-1">(<?= esc(mb_strimwidth($sl['topic_name'], 0, 22, '...')) ?>)</span>
                                    <i class="bi <?= $sl['is_optimal'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' ?> ms-1"></i>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="small text-muted">Data durasi per butir soal akan terekam otomatis saat Anda berpindah antar soal selama ujian CAT berlangsung.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Full Discussion Review -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 fw-bold mb-0"><i class="bi bi-journal-check text-success me-2"></i>Review Jawaban &amp; Pembahasan Lengkap</h2>
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-dark review-filter-btn active" data-filter="all">Semua (<?= count($questions) ?>)</button>
            <button type="button" class="btn btn-outline-danger review-filter-btn" data-filter="not-optimal">Perlu Evaluasi</button>
            <button type="button" class="btn btn-outline-success review-filter-btn" data-filter="optimal">Sudah Optimal</button>
        </div>
    </div>

    <div class="d-flex flex-column gap-3">
        <?php foreach ($questions as $idx => $q): ?>
            <?php
            $qId     = (int) $q['id'];
            $ans     = $answers[$qId] ?? null;
            $chosen  = $ans['selected_option'] ?? null;
            $earned  = $ans ? (int) $ans['score_earned'] : 0;
            $optimal = $chosen === $q['correct_option'];
            $opts    = [
                'A' => ['text' => $q['option_a'], 'score' => (int) $q['score_a']],
                'B' => ['text' => $q['option_b'], 'score' => (int) $q['score_b']],
                'C' => ['text' => $q['option_c'], 'score' => (int) $q['score_c']],
                'D' => ['text' => $q['option_d'], 'score' => (int) $q['score_d']],
            ];
            if (! empty($q['option_e'])) {
                $opts['E'] = ['text' => $q['option_e'], 'score' => (int) $q['score_e']];
            }
            ?>
            <div class="card card-casn p-4 review-item" data-status="<?= $optimal ? 'optimal' : 'not-optimal' ?>">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="badge bg-dark">No. <?= $idx + 1 ?></span>
                        <span class="badge badge-soft-<?= esc($q['badge_color']) ?>"><?= esc($q['category_short']) ?></span>
                        <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                    </div>
                    <?php
                    $isMarked = ! empty($bookmarkedMap[$qId]);
                    $qTimeSec = (int) ($ans['time_spent_seconds'] ?? 0);
                    ?>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <?php if ($qTimeSec > 0): ?>
                            <span class="badge bg-light text-dark border" title="Waktu yang dihabiskan di soal ini">
                                <i class="bi bi-stopwatch me-1 text-info"></i><?= $qTimeSec ?> dtk
                            </span>
                        <?php endif; ?>
                        <button type="button"
                                class="btn btn-sm bookmark-toggle-btn <?= $isMarked ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>"
                                data-qid="<?= $qId ?>" title="Tandai soal ini ke Bookmark">
                            <i class="bi <?= $isMarked ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i>
                            <span class="bm-label"><?= $isMarked ? 'Tersimpan' : 'Bookmark' ?></span>
                        </button>
                        <button type="button"
                                class="btn btn-outline-danger btn-sm report-question-btn"
                                data-qid="<?= $qId ?>"
                                data-qcode="<?= esc($q['question_code']) ?>"
                                title="Laporkan typo atau kunci diragukan">
                            <i class="bi bi-flag"></i>
                        </button>
                        <span class="badge <?= $optimal ? 'bg-success' : ($earned > 0 ? 'bg-warning text-dark' : 'bg-danger') ?> px-3 py-2">
                            Jawaban Anda: <?= $chosen ? esc($chosen) : 'Kosong' ?> (+<?= $earned ?> poin)
                        </span>
                    </div>
                </div>

                <div class="fw-medium mb-3"><?= format_question_text($q['question_text']) ?></div>

                <?php if (! empty($q['question_image'])): ?>
                    <div class="mb-3 text-center">
                        <img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:320px;">
                    </div>
                <?php endif; ?>

                <?php if (! empty($q['question_svg'])): ?>
                    <div class="mb-3 text-center"><?= sanitize_svg($q['question_svg']) ?></div>
                <?php endif; ?>

                <div class="d-flex flex-column gap-2 mb-3">
                    <?php foreach ($opts as $letter => $opt): ?>
                        <?php
                        $cls = '';
                        if ($letter === $q['correct_option']) {
                            $cls = 'is-correct';
                        } elseif ($letter === $chosen) {
                            $cls = 'is-wrong';
                        }
                        ?>
                        <div class="option-btn py-2 px-3 <?= $cls ?>" style="cursor:default;">
                            <span class="option-letter"><?= $letter ?></span>
                            <span class="flex-grow-1 small"><?= format_question_text($opt['text']) ?></span>
                            <span class="badge bg-light text-dark border"><?= $opt['score'] ?> poin</span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="bg-light rounded-3 p-3 border-start border-4 border-primary small">
                    <div class="fw-bold text-primary mb-1">
                        Kunci Optimal: Opsi <?= esc($q['correct_option']) ?> &bull; Pembahasan:
                    </div>
                    <div><?= format_question_text($q['explanation']) ?></div>
                    <div class="text-muted mt-2" style="font-size:0.78rem;">
                        <i class="bi bi-bookmark me-1"></i>Referensi: <?= esc($q['source_reference'] ?? 'Kisi-Kisi BKN') ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.review-filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        document.querySelectorAll('.review-filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.review-item').forEach(item => {
            if (filter === 'all' || item.dataset.status === filter) {
                item.classList.remove('d-none');
            } else {
                item.classList.add('d-none');
            }
        });
    });
});

(() => {
    const bookmarkUrl = '<?= site_url('bookmark/toggle') ?>';
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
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

