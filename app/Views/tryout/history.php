<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Simulasi CAT &amp; Evaluasi Nilai</h1>
            <p class="text-muted small mb-0">
                <?= ! empty($showAll) ? 'Menampilkan riwayat seluruh peserta.' : 'Rekap sesi simulasi CAT milik akun ' . esc(session()->get('user_name')) . '.' ?>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if (session()->get('user_role') === 'admin'): ?>
                <div class="btn-group btn-group-sm">
                    <a href="<?= site_url('riwayat') ?>" class="btn <?= empty($showAll) ? 'btn-dark' : 'btn-outline-dark' ?>">Riwayat Saya</a>
                    <a href="<?= site_url('riwayat?scope=all') ?>" class="btn <?= ! empty($showAll) ? 'btn-dark' : 'btn-outline-dark' ?>">Semua Peserta</a>
                </div>
            <?php endif; ?>
            <a href="<?= site_url('analisis') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="bi bi-graph-up-arrow me-1"></i>Analisis Kelemahan
            </a>
            <?php if (! empty($wrongCount)): ?>
                <a href="<?= site_url('latihan-salah') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                    <i class="bi bi-arrow-repeat me-1"></i>Latih Soal Salah (<?= (int) $wrongCount ?>)
                </a>
            <?php endif; ?>
            <a href="<?= site_url('leaderboard') ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                <i class="bi bi-trophy-fill me-1"></i>Leaderboard
            </a>
            <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-play-circle me-1"></i>Mulai Simulasi Baru
            </a>
        </div>
    </div>

    <?php if (empty($showAll) && ! empty($trend['skd_labels'])): ?>
        <div class="card card-casn p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up text-primary me-2"></i>Tren Perkembangan Skor SKD vs Passing Grade BKN</h2>
                    <div class="small text-muted">Garis putus-putus: PG TWK (65), PG TIU (80), PG TKP (166).</div>
                </div>
                <a href="<?= site_url('analisis') ?>" class="small fw-semibold text-decoration-none">Lihat Analisis Kelemahan &rarr;</a>
            </div>
            <div style="position:relative; height:240px;">
                <canvas id="historySkdChart"></canvas>
            </div>
        </div>
    <?php endif; ?>

    <div class="card card-casn overflow-hidden">
        <?php if (empty($attempts)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-clipboard2-pulse fs-1 d-block mb-2 opacity-50"></i>
                <h2 class="h5 fw-bold text-dark">Belum Ada Riwayat Simulasi</h2>
                <p class="small mb-3">Mulai simulasi CAT pertama Anda untuk memantau perkembangan skor TWK, TIU, TKP, dan PPPK.</p>
                <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm px-4">Pilih Paket Tryout</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Peserta</th>
                            <th>Paket Simulasi</th>
                            <th class="text-center">Terjawab</th>
                            <th class="text-center">Total Skor</th>
                            <th class="text-center">Rincian SKD</th>
                            <th class="text-center">Status</th>
                            <th>Waktu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attempts as $i => $att): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($att['participant_name']) ?></td>
                                <td>
                                    <span class="badge badge-soft-<?= esc($att['badge_color']) ?> me-1"><?= esc(\App\Models\ExamPackageModel::groupLabel((string) $att['exam_group'])) ?></span>
                                    <span class="fw-medium"><?= esc($att['package_title']) ?></span>
                                </td>
                                <td class="text-center"><?= (int) $att['answered_count'] ?> / <?= (int) $att['total_questions'] ?></td>
                                <td class="text-center fw-bold text-primary">
                                    <?= (int) $att['total_score'] ?> <span class="text-muted fw-normal">/ <?= (int) $att['max_possible_score'] ?></span>
                                </td>
                                <td class="text-center text-muted">
                                    <?php if (\App\Models\ExamPackageModel::isSkdGroup($att['exam_group'] ?? '')): ?>
                                        TWK <?= (int) $att['twk_score'] ?> &bull; TIU <?= (int) $att['tiu_score'] ?> &bull; TKP <?= (int) $att['tkp_score'] ?>
                                    <?php else: ?>
                                        Skor: <?= (int) $att['other_score'] ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($att['status'] === 'completed'): ?>
                                        <span class="badge <?= $att['is_passed'] ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $att['is_passed'] ? 'LULUS PG' : 'BELUM LULUS' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">BERLANGSUNG</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted"><?= esc($att['started_at']) ?></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($att['status'] === 'completed'): ?>
                                        <a href="<?= site_url('tryout/hasil/' . $att['attempt_token']) ?>" class="btn btn-outline-primary btn-sm">
                                            Hasil &amp; Bahas
                                        </a>
                                        <a href="<?= site_url('tryout/rapor/' . $att['attempt_token']) ?>" target="_blank" class="btn btn-outline-success btn-sm" title="Cetak / Unduh Rapor PDF">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= site_url('tryout/ujian/' . $att['attempt_token']) ?>" class="btn btn-warning btn-sm text-dark fw-semibold">
                                            Lanjutkan
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?php if (empty($showAll) && ! empty($trend['skd_labels'])): ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const labels = <?= json_encode($trend['skd_labels'] ?? []) ?>;
    const twk    = <?= json_encode($trend['twk_scores'] ?? []) ?>;
    const tiu    = <?= json_encode($trend['tiu_scores'] ?? []) ?>;
    const tkp    = <?= json_encode($trend['tkp_scores'] ?? []) ?>;
    let chart = null;

    function render() {
        const el = document.getElementById('historySkdChart');
        if (!el || !labels.length) return;
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const txt = isDark ? '#cbd5e1' : '#334155';
        const grid = isDark ? 'rgba(148,163,184,0.16)' : 'rgba(15,41,74,0.08)';
        if (chart) chart.destroy();
        chart = new Chart(el, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    { label: 'TWK', data: twk, borderColor: '#dc2626', tension: 0.3, borderWidth: 2.2 },
                    { label: 'TIU', data: tiu, borderColor: '#2563eb', tension: 0.3, borderWidth: 2.2 },
                    { label: 'TKP', data: tkp, borderColor: '#16a34a', tension: 0.3, borderWidth: 2.2 },
                    { label: 'PG TWK (65)', data: labels.map(() => 65), borderColor: 'rgba(220,38,38,0.45)', borderDash: [5,5], pointRadius: 0, borderWidth: 1.3 },
                    { label: 'PG TIU (80)', data: labels.map(() => 80), borderColor: 'rgba(37,99,235,0.45)', borderDash: [5,5], pointRadius: 0, borderWidth: 1.3 },
                    { label: 'PG TKP (166)', data: labels.map(() => 166), borderColor: 'rgba(22,163,74,0.45)', borderDash: [5,5], pointRadius: 0, borderWidth: 1.3 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: txt, boxWidth: 10, usePointStyle: true } } },
                scales: {
                    x: { ticks: { color: txt }, grid: { color: grid } },
                    y: { beginAtZero: true, suggestedMax: 225, ticks: { color: txt }, grid: { color: grid } }
                }
            }
        });
    }
    render();
    window.addEventListener('casnexam:themechange', render);
})();
</script>
<?= $this->endSection() ?>
<?php endif; ?>

