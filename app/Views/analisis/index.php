<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$hasSkdData = ! empty($trend['skd_labels']);
$hasAnyData = ! empty($trend['all_labels']);
$weakest    = $weakness['weakest'] ?? [];
$allTopics  = $weakness['topics'] ?? [];
$wrongCount = (int) ($weakness['wrong_count'] ?? 0);
?>
<div class="container py-4">
    <!-- Header Banner -->
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-info text-dark fw-semibold mb-2">
                    <i class="bi bi-graph-up-arrow me-1"></i>Analisis Performa &amp; Retensi Belajar
                </span>
                <h1 class="h2 fw-bold mb-2">Grafik Perkembangan Skor &amp; Analisis Kelemahan</h1>
                <p class="mb-0 text-white-50">
                    Pantau tren skor TWK, TIU, TKP dari tryout ke tryout dibanding Passing Grade BKN, deteksi sub-materi terlemah otomatis, dan latih ulang soal yang pernah salah.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="<?= site_url('latihan-salah') ?>" class="btn btn-warning fw-bold text-dark">
                    <i class="bi bi-arrow-repeat me-1"></i>Latih Soal Salah (<?= $wrongCount ?>)
                </a>
                <a href="<?= site_url('bookmark') ?>" class="btn btn-light fw-semibold">
                    <i class="bi bi-bookmark-star-fill text-warning me-1"></i>Bookmark (<?= (int) $bookmarkCount ?>)
                </a>
                <a href="<?= site_url('leaderboard') ?>" class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-trophy-fill me-1"></i>Leaderboard
                </a>
            </div>
        </div>
    </div>

    <!-- Quick KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Tryout Selesai</div>
                <div class="fs-3 fw-bold text-primary"><?= (int) $stats['completed'] ?></div>
                <div class="small text-muted">Lulus PG: <strong class="text-success"><?= (int) $stats['passed'] ?></strong></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Rata-rata Capaian</div>
                <div class="fs-3 fw-bold text-info"><?= esc((string) $stats['avg_pct']) ?>%</div>
                <div class="small text-muted">Skor tertinggi: <strong><?= (int) $stats['best_score'] ?></strong></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Soal Pernah Salah</div>
                <div class="fs-3 fw-bold text-danger"><?= $wrongCount ?></div>
                <a href="<?= site_url('latihan-salah') ?>" class="small text-decoration-none fw-semibold">Latih ulang sekarang &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Bookmark Soal Sulit</div>
                <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $bookmarkCount ?></div>
                <a href="<?= site_url('bookmark') ?>" class="small text-decoration-none fw-semibold">Buka daftar simpan &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Charts Section (Chart.js) -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-casn p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-graph-up text-primary me-2"></i>Grafik Perkembangan Skor SKD vs Passing Grade BKN</h2>
                        <div class="small text-muted">Garis putus-putus menandakan ambang batas resmi SKD BKN: TWK 65 &bull; TIU 80 &bull; TKP 166.</div>
                    </div>
                </div>
                <?php if (! $hasSkdData): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bar-chart-line fs-1 d-block mb-2 opacity-50"></i>
                        <p class="small mb-3">Belum ada riwayat Tryout SKD yang selesai. Kerjakan minimal 1 paket Tryout SKD untuk menampilkan grafik perkembangan nilai.</p>
                        <a href="<?= site_url('tryout?group=SKD') ?>" class="btn btn-primary btn-sm fw-semibold">Mulai Tryout SKD</a>
                    </div>
                <?php else: ?>
                    <div style="position: relative; height: 320px;">
                        <canvas id="skdTrendChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-speedometer2 text-success me-2"></i>Tren Capaian Total (%)</h2>
                <div class="small text-muted mb-3">Semua paket tryout (SKD, PPPK, SKB).</div>
                <?php if (! $hasAnyData): ?>
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-clipboard-data fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada data tryout selesai.
                    </div>
                <?php else: ?>
                    <div style="position: relative; height: 320px;">
                        <canvas id="overallPctChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Automatic Study Recommendations (Weakest Topics) -->
    <div class="card card-casn p-4 mb-4 border-start border-4 border-danger">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-bullseye text-danger me-2"></i>Rekomendasi Materi Otomatis (Topik Akurasi Terendah)
                </h2>
                <p class="small text-muted mb-0">Sistem mendeteksi sub-materi yang paling sering salah/belum optimal dan menyiapkan jalur belajar cepatnya.</p>
            </div>
            <?php if ($wrongCount > 0): ?>
                <a href="<?= site_url('latihan-salah') ?>" class="btn btn-danger btn-sm fw-semibold">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Latih Semua <?= $wrongCount ?> Soal Salah
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($weakest)): ?>
            <div class="text-center py-4 text-muted small">
                <i class="bi bi-stars fs-2 d-block mb-2 text-success"></i>
                Belum ada kelemahan yang terdeteksi (atau Anda belum menyelesaikan tryout). Kerjakan simulasi CAT untuk melihat rekomendasi belajar otomatis!
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($weakest as $wt): ?>
                    <?php
                    $acc     = (float) $wt['accuracy'];
                    $barClr  = $acc < 50 ? 'danger' : ($acc < 75 ? 'warning' : 'info');
                    $mat     = $wt['recommended_material'] ?? null;
                    $matUrl  = $mat
                        ? site_url('materi/' . $mat['slug'])
                        : site_url('materi?category=' . urlencode($wt['category_code']));
                    $drillUrl = site_url('latihan-salah?topic=' . urlencode($wt['topic_slug']));
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 border bg-light h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge badge-soft-<?= esc($wt['badge_color']) ?>"><?= esc($wt['category_short']) ?></span>
                                <span class="badge bg-<?= $barClr ?> <?= $barClr === 'warning' ? 'text-dark' : '' ?> fw-bold">
                                    Akurasi <?= esc((string) $acc) ?>%
                                </span>
                            </div>
                            <h3 class="h6 fw-bold mb-1"><?= esc($wt['topic_name']) ?></h3>
                            <div class="progress mb-2" style="height:7px;">
                                <div class="progress-bar bg-<?= $barClr ?>" style="width:<?= min(100, max(5, $acc)) ?>%"></div>
                            </div>
                            <div class="small text-muted mb-3 flex-grow-1">
                                Skor <?= (int) $wt['score_earned'] ?>/<?= (int) $wt['score_max'] ?> &bull;
                                <strong><?= (int) $wt['unique_wrong_count'] ?></strong> soal belum optimal dari <?= (int) $wt['total_answered'] ?> pengerjaan.
                                <?php if ($mat): ?>
                                    <div class="mt-1 text-primary fw-medium" style="font-size:0.78rem;">
                                        <i class="bi bi-book-half me-1"></i>Modul: <?= esc($mat['title']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= $matUrl ?>" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">
                                    <i class="bi bi-book me-1"></i>Pelajari Materinya
                                </a>
                                <?php if ((int) $wt['unique_wrong_count'] > 0): ?>
                                    <a href="<?= $drillUrl ?>" class="btn btn-outline-danger btn-sm fw-semibold" title="Latih ulang soal salah di topik ini">
                                        <i class="bi bi-arrow-repeat me-1"></i>Latih Ulang
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Full Topic Mastery Matrix -->
    <?php if (! empty($allTopics)): ?>
        <div class="card card-casn p-4">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-table text-primary me-2"></i>Peta Penguasaan Seluruh Sub-Materi</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sub-Materi</th>
                            <th>Kategori</th>
                            <th class="text-center">Dikerjakan</th>
                            <th class="text-center">Belum Optimal</th>
                            <th style="width:24%;">Akurasi</th>
                            <th class="text-end">Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allTopics as $tp): ?>
                            <?php
                            $acc  = (float) $tp['accuracy'];
                            $clr  = $acc >= 75 ? 'success' : ($acc >= 50 ? 'warning' : 'danger');
                            $mat  = $tp['recommended_material'] ?? null;
                            $mUrl = $mat ? site_url('materi/' . $mat['slug']) : site_url('materi?category=' . urlencode($tp['category_code']));
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($tp['topic_name']) ?></td>
                                <td><span class="badge badge-soft-<?= esc($tp['badge_color']) ?>"><?= esc($tp['category_short']) ?></span></td>
                                <td class="text-center"><?= (int) $tp['total_answered'] ?></td>
                                <td class="text-center">
                                    <?php if ((int) $tp['unique_wrong_count'] > 0): ?>
                                        <span class="badge bg-danger-subtle text-danger"><?= (int) $tp['unique_wrong_count'] ?> soal</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:7px;">
                                            <div class="progress-bar bg-<?= $clr ?>" style="width:<?= min(100, $acc) ?>%"></div>
                                        </div>
                                        <span class="fw-bold" style="width:44px;"><?= esc((string) $acc) ?>%</span>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= $mUrl ?>" class="btn btn-outline-primary btn-sm py-0 px-2">Materi</a>
                                    <?php if ((int) $tp['unique_wrong_count'] > 0): ?>
                                        <a href="<?= site_url('latihan-salah?topic=' . urlencode($tp['topic_slug'])) ?>" class="btn btn-outline-danger btn-sm py-0 px-2">Latih Salah</a>
                                    <?php endif; ?>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const skdLabels = <?= json_encode($trend['skd_labels'] ?? []) ?>;
    const twkData   = <?= json_encode($trend['twk_scores'] ?? []) ?>;
    const tiuData   = <?= json_encode($trend['tiu_scores'] ?? []) ?>;
    const tkpData   = <?= json_encode($trend['tkp_scores'] ?? []) ?>;
    const allLabels = <?= json_encode($trend['all_labels'] ?? []) ?>;
    const allPct    = <?= json_encode($trend['all_pct'] ?? []) ?>;
    const pg        = <?= json_encode($trend['pg'] ?? ['twk' => 65, 'tiu' => 80, 'tkp' => 166]) ?>;

    let skdChart = null;
    let pctChart = null;

    function getThemeColors() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            text: isDark ? '#cbd5e1' : '#334155',
            grid: isDark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(15, 41, 74, 0.08)',
        };
    }

    function renderCharts() {
        const colors = getThemeColors();

        const skdCanvas = document.getElementById('skdTrendChart');
        if (skdCanvas && skdLabels.length > 0) {
            if (skdChart) skdChart.destroy();
            skdChart = new Chart(skdCanvas, {
                type: 'line',
                data: {
                    labels: skdLabels,
                    datasets: [
                        {
                            label: 'TWK',
                            data: twkData,
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.12)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            pointRadius: 4,
                        },
                        {
                            label: 'TIU',
                            data: tiuData,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.12)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            pointRadius: 4,
                        },
                        {
                            label: 'TKP',
                            data: tkpData,
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22, 163, 74, 0.12)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            pointRadius: 4,
                        },
                        {
                            label: 'PG TWK (65)',
                            data: skdLabels.map(() => pg.twk),
                            borderColor: 'rgba(220, 38, 38, 0.55)',
                            borderDash: [6, 5],
                            borderWidth: 1.5,
                            pointRadius: 0,
                            fill: false,
                        },
                        {
                            label: 'PG TIU (80)',
                            data: skdLabels.map(() => pg.tiu),
                            borderColor: 'rgba(37, 99, 235, 0.55)',
                            borderDash: [6, 5],
                            borderWidth: 1.5,
                            pointRadius: 0,
                            fill: false,
                        },
                        {
                            label: 'PG TKP (166)',
                            data: skdLabels.map(() => pg.tkp),
                            borderColor: 'rgba(22, 163, 74, 0.55)',
                            borderDash: [6, 5],
                            borderWidth: 1.5,
                            pointRadius: 0,
                            fill: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { labels: { color: colors.text, usePointStyle: true, boxWidth: 10 } }
                    },
                    scales: {
                        x: { ticks: { color: colors.text }, grid: { color: colors.grid } },
                        y: { beginAtZero: true, suggestedMax: 225, ticks: { color: colors.text }, grid: { color: colors.grid } }
                    }
                }
            });
        }

        const pctCanvas = document.getElementById('overallPctChart');
        if (pctCanvas && allLabels.length > 0) {
            if (pctChart) pctChart.destroy();
            pctChart = new Chart(pctCanvas, {
                type: 'bar',
                data: {
                    labels: allLabels,
                    datasets: [{
                        label: 'Capaian (%)',
                        data: allPct,
                        backgroundColor: allPct.map(v => v >= 70 ? 'rgba(22, 163, 74, 0.78)' : (v >= 50 ? 'rgba(245, 158, 11, 0.78)' : 'rgba(220, 38, 38, 0.78)')),
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { ticks: { color: colors.text }, grid: { display: false } },
                        y: { beginAtZero: true, max: 100, ticks: { color: colors.text, callback: v => v + '%' }, grid: { color: colors.grid } }
                    }
                }
            });
        }
    }

    renderCharts();
    window.addEventListener('casnexam:themechange', renderCharts);
})();
</script>
<?= $this->endSection() ?>

