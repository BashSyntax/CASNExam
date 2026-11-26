<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge bg-warning-subtle text-warning-emphasis fw-semibold mb-1">Kontrol Kualitas Bank Soal</span>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-flag-fill text-danger me-2"></i>Moderasi Laporan Soal Peserta</h1>
            <p class="text-muted small mb-0">Tinjau laporan typo, kunci jawaban diragukan, atau regulasi usang yang dikirim peserta.</p>
        </div>
        <div class="btn-group btn-group-sm">
            <a href="<?= site_url('admin/laporan-soal') ?>" class="btn <?= $activeStatus === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua</a>
            <a href="<?= site_url('admin/laporan-soal?status=pending') ?>" class="btn <?= $activeStatus === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning' ?>">
                Menunggu (<?= (int) $pendingCount ?>)
            </a>
            <a href="<?= site_url('admin/laporan-soal?status=resolved') ?>" class="btn <?= $activeStatus === 'resolved' ? 'btn-success' : 'btn-outline-success' ?>">Selesai</a>
            <a href="<?= site_url('admin/laporan-soal?status=rejected') ?>" class="btn <?= $activeStatus === 'rejected' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Ditolak</a>
        </div>
    </div>

    <div class="card card-casn overflow-hidden">
        <?php if (empty($reports)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-check2-all fs-1 text-success d-block mb-2"></i>
                <h2 class="h5 fw-bold">Tidak Ada Laporan Soal</h2>
                <p class="small mb-0">Semua laporan soal sudah bersih atau belum ada laporan masuk pada filter ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Soal &amp; Pelapor</th>
                            <th>Jenis &amp; Detail Kendala</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Tindakan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $rep): ?>
                            <tr>
                                <td style="max-width:260px;">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="badge badge-soft-<?= esc($rep['badge_color']) ?>"><?= esc($rep['category_short']) ?></span>
                                        <strong class="font-monospace"><?= esc($rep['question_code']) ?></strong>
                                    </div>
                                    <div class="text-truncate text-muted" style="font-size:0.76rem;"><?= format_question_excerpt($rep['question_text'], 0) ?></div>
                                    <div class="text-muted mt-1" style="font-size:0.72rem;">
                                        Oleh: <strong>@<?= esc($rep['username'] ?? 'peserta') ?></strong> &bull; <?= esc($rep['created_at']) ?>
                                    </div>
                                </td>
                                <td style="max-width:340px;">
                                    <span class="badge bg-danger-subtle text-danger mb-1">
                                        <?= esc($reportTypes[$rep['report_type']] ?? $rep['report_type']) ?>
                                    </span>
                                    <div><?= nl2br(esc($rep['description'])) ?></div>
                                    <?php if (! empty($rep['admin_note'])): ?>
                                        <div class="text-primary mt-1" style="font-size:0.74rem;">
                                            <i class="bi bi-reply-fill me-1"></i>Catatan Admin: <?= esc($rep['admin_note']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($rep['status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    <?php elseif ($rep['status'] === 'resolved'): ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= site_url('admin/soal/edit/' . $rep['question_id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit Soal">
                                        <i class="bi bi-pencil me-1"></i>Edit Soal
                                    </a>
                                    <?php if ($rep['status'] === 'pending'): ?>
                                        <form method="post" action="<?= site_url('admin/laporan-soal/' . $rep['id'] . '/selesai') ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-success btn-sm" title="Tandai Selesai">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= site_url('admin/laporan-soal/' . $rep['id'] . '/tolak') ?>" class="d-inline" onsubmit="return confirm('Tolak laporan ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Tolak Laporan">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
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

