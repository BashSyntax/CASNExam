<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Rapor Evaluasi CAT — CASNEXAM') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #eef2f7;
            color: #0f172a;
        }
        .report-sheet {
            max-width: 860px;
            margin: 1.5rem auto 3rem;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(15, 41, 74, 0.12);
            padding: 2.25rem 2.5rem;
        }
        .report-header {
            border-bottom: 3px double #0f294a;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
        }
        .status-stamp {
            display: inline-block;
            border: 3px solid;
            border-radius: 10px;
            padding: 0.45rem 1rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .status-stamp.passed {
            color: #15803d;
            border-color: #15803d;
            background: #f0fdf4;
        }
        .status-stamp.failed {
            color: #b91c1c;
            border-color: #b91c1c;
            background: #fef2f2;
        }
        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .report-sheet {
                margin: 0 !important;
                padding: 0.5cm !important;
                max-width: 100% !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
<?php
$pctTotal = $attempt['max_possible_score'] > 0
    ? round(($attempt['total_score'] / $attempt['max_possible_score']) * 100, 1)
    : 0;
$durMin = floor(((int) $attempt['duration_seconds']) / 60);
$durSec = ((int) $attempt['duration_seconds']) % 60;
$docId  = 'RPR-' . strtoupper(substr((string) $attempt['attempt_token'], 0, 10));

// Sort topics by percentage for evaluation summary
$weakTopics = [];
foreach ($topicStats as $t) {
    $pct = $t['max_score'] > 0 ? round(($t['score'] / $t['max_score']) * 100, 1) : 0;
    $t['pct'] = $pct;
    $weakTopics[] = $t;
}
usort($weakTopics, static fn ($a, $b) => $a['pct'] <=> $b['pct']);
$topWeak = array_slice(array_filter($weakTopics, static fn ($t) => $t['pct'] < 75), 0, 3);
?>

<!-- Floating Print Toolbar -->
<div class="no-print bg-dark text-white py-2 px-3 sticky-top shadow-sm">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width:860px;">
        <div class="small">
            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
            <strong>Pratinjau Rapor Evaluasi CAT</strong> — Gunakan tombol Cetak lalu pilih <em>Save as PDF</em> untuk menyimpan file PDF.
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('tryout/hasil/' . $attempt['attempt_token']) ?>" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <button type="button" onclick="window.print()" class="btn btn-success btn-sm fw-bold px-3">
                <i class="bi bi-printer-fill me-1"></i>Cetak / Unduh PDF
            </button>
        </div>
    </div>
</div>

<!-- Printable A4 Report Sheet -->
<div class="report-sheet">
    <!-- Official Letterhead -->
    <div class="report-header d-flex justify-content-between align-items-center gap-3">
        <div>
            <div class="fw-bold text-primary small text-uppercase" style="letter-spacing:0.08em;">
                Portal Simulasi CAT CASN / CPNS &amp; PPPK
            </div>
            <h1 class="h4 fw-bold mb-0">RAPOR EVALUASI HASIL SIMULASI CAT</h1>
            <div class="small text-muted">CASNEXAM &bull; Standar Kisi-Kisi KepmenPANRB 321 &amp; 347 Tahun 2024</div>
        </div>
        <div class="text-end small">
            <div class="fw-bold font-monospace"><?= esc($docId) ?></div>
            <div class="text-muted">Dicetak: <?= date('d/m/Y H:i') ?> WIB</div>
        </div>
    </div>

    <!-- Participant Identity + Status Stamp -->
    <div class="row g-3 align-items-center mb-4">
        <div class="col-md-7">
            <table class="table table-sm table-borderless small mb-0">
                <tr>
                    <td class="text-muted ps-0" style="width:38%;">Nama Peserta</td>
                    <td class="fw-bold">: <?= esc($attempt['participant_name']) ?></td>
                </tr>
                <?php if (! empty($participantUser)): ?>
                    <tr>
                        <td class="text-muted ps-0">Username / Formasi</td>
                        <td>: @<?= esc($participantUser['username']) ?> &bull; <?= esc($participantUser['target_formasi'] ?: 'CPNS/PPPK') ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="text-muted ps-0">Paket Simulasi</td>
                    <td class="fw-semibold">: [<?= esc($attempt['exam_group']) ?>] <?= esc($attempt['package_title']) ?></td>
                </tr>
                <tr>
                    <td class="text-muted ps-0">Waktu Pengerjaan</td>
                    <td>: <?= esc($attempt['finished_at'] ?: $attempt['started_at']) ?> (Durasi <?= $durMin ?>m <?= $durSec ?>d)</td>
                </tr>
                <tr>
                    <td class="text-muted ps-0">Integritas Sesi</td>
                    <td>: Soal Terjawab <?= (int) $attempt['answered_count'] ?>/<?= (int) $attempt['total_questions'] ?> &bull; Pindah Tab: <?= (int) ($attempt['tab_switch_count'] ?? 0) ?>x</td>
                </tr>
            </table>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="status-stamp <?= $attempt['is_passed'] ? 'passed' : 'failed' ?> mb-2">
                <?= $attempt['is_passed'] ? 'LULUS PASSING GRADE' : 'BELUM LULUS PG' ?>
            </div>
            <div class="mt-1">
                <span class="small text-muted d-block">Total Skor Kumulatif</span>
                <span class="fs-2 fw-bold text-primary"><?= (int) $attempt['total_score'] ?></span>
                <span class="text-muted">/ <?= (int) $attempt['max_possible_score'] ?> (<?= $pctTotal ?>%)</span>
            </div>
        </div>
    </div>

    <!-- Subtest Breakdown Table -->
    <h2 class="h6 fw-bold text-uppercase mb-2" style="color:#0f294a;">
        <i class="bi bi-card-checklist me-1"></i>A. Rincian Nilai per Subtes &amp; Ambang Batas (Passing Grade)
    </h2>
    <table class="table table-bordered table-sm align-middle small mb-4">
        <thead class="table-light">
            <tr>
                <th>Subtes</th>
                <th class="text-center">Jumlah Soal</th>
                <th class="text-center">Terjawab</th>
                <th class="text-center">Optimal</th>
                <th class="text-center">Target PG</th>
                <th class="text-center">Skor Diperoleh</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categoryStats as $stat): ?>
                <tr>
                    <td class="fw-bold"><?= esc($stat['short_name']) ?></td>
                    <td class="text-center"><?= (int) $stat['count'] ?></td>
                    <td class="text-center"><?= (int) $stat['answered'] ?></td>
                    <td class="text-center"><?= (int) $stat['optimal'] ?></td>
                    <td class="text-center fw-semibold"><?= (int) $stat['target'] ?></td>
                    <td class="text-center fw-bold"><?= (int) $stat['score'] ?> / <?= (int) $stat['max_score'] ?></td>
                    <td class="text-center">
                        <span class="badge <?= $stat['passed'] ? 'bg-success' : 'bg-danger' ?>">
                            <?= $stat['passed'] ? 'MEMENUHI' : 'DI BAWAH PG' ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr>
                <td colspan="5" class="text-end">TOTAL SKOR KESELURUHAN</td>
                <td class="text-center text-primary"><?= (int) $attempt['total_score'] ?> / <?= (int) $attempt['max_possible_score'] ?></td>
                <td class="text-center"><?= $attempt['is_passed'] ? 'LULUS PG' : 'BELUM LULUS' ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Topic Mastery Breakdown -->
    <h2 class="h6 fw-bold text-uppercase mb-2" style="color:#0f294a;">
        <i class="bi bi-bar-chart-fill me-1"></i>B. Peta Penguasaan Sub-Materi
    </h2>
    <table class="table table-bordered table-sm align-middle small mb-4">
        <thead class="table-light">
            <tr>
                <th>Sub-Materi</th>
                <th>Subtes</th>
                <th class="text-center">Soal</th>
                <th class="text-center">Skor</th>
                <th style="width:28%;">Persentase Penguasaan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($weakTopics as $t): ?>
                <?php $barClr = $t['pct'] >= 75 ? 'success' : ($t['pct'] >= 50 ? 'warning' : 'danger'); ?>
                <tr>
                    <td class="fw-semibold"><?= esc($t['topic']) ?></td>
                    <td><?= esc($t['category_short']) ?></td>
                    <td class="text-center"><?= (int) $t['count'] ?></td>
                    <td class="text-center"><?= (int) $t['score'] ?> / <?= (int) $t['max_score'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px;">
                                <div class="progress-bar bg-<?= $barClr ?>" style="width:<?= min(100, $t['pct']) ?>%"></div>
                            </div>
                            <span class="fw-semibold" style="width:42px;"><?= esc((string) $t['pct']) ?>%</span>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Evaluation Recommendation Box -->
    <div class="p-3 rounded-3 border bg-light small mb-4">
        <div class="fw-bold mb-1" style="color:#0f294a;">
            <i class="bi bi-lightbulb-fill text-warning me-1"></i>C. Catatan Evaluasi &amp; Rekomendasi Belajar
        </div>
        <?php if (! empty($topWeak)): ?>
            <p class="mb-1">Berdasarkan hasil simulasi ini, fokuskan latihan Anda terlebih dahulu pada sub-materi berikut:</p>
            <ul class="mb-0 ps-3">
                <?php foreach ($topWeak as $wt): ?>
                    <li><strong><?= esc($wt['topic']) ?></strong> (<?= esc($wt['category_short']) ?>) — Penguasaan <strong><?= esc((string) $wt['pct']) ?>%</strong>. Disarankan membaca modul terkait dan mengulang soal yang salah.</li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="mb-0">Performa sangat baik! Seluruh sub-materi telah melampaui 75%. Pertahankan konsistensi melalui Daily Quiz dan simulasi CAT berkala.</p>
        <?php endif; ?>
    </div>

    <!-- Footer Verification -->
    <div class="d-flex justify-content-between align-items-end pt-3 border-top small text-muted">
        <div>
            <div>Dokumen ini dihasilkan secara otomatis oleh sistem <strong>CASNEXAM</strong>.</div>
            <div>Kode Verifikasi: <code><?= esc($docId) ?></code></div>
        </div>
        <div class="text-end">
            <div>Sistem Evaluasi CAT CASNEXAM</div>
            <div class="fw-bold text-dark mt-2">Terverifikasi Digital</div>
        </div>
    </div>
</div>
</body>
</html>

