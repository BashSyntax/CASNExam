<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge bg-danger-subtle text-danger fw-semibold mb-1">Admin Tryout &amp; Event</span>
            <h1 class="h3 fw-bold mb-1">Kelola Paket Tryout &amp; Tryout Akbar Berjadwal</h1>
            <p class="text-muted small mb-0">Atur jadwal buka-tutup Tryout Akbar Serentak, batas percobaan, pengumuman resmi beranda, serta komposisi soal.</p>
        </div>
        <a href="<?= site_url('admin/tryout/tambah') ?>" class="btn btn-primary fw-semibold">
            <i class="bi bi-calendar-plus me-1"></i>Buat Paket / Tryout Akbar
        </a>
    </div>

    <div class="card card-casn overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Paket Tryout</th>
                        <th class="text-center">Grup</th>
                        <th class="text-center">Soal / Durasi</th>
                        <th>Jadwal Tryout Akbar</th>
                        <th class="text-center">Pengerjaan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $pkg): ?>
                        <?php $st = $pkg['schedule_state'] ?? ['is_event' => false, 'label' => 'Reguler', 'badge_color' => 'secondary']; ?>
                        <tr>
                            <td>
                                <div class="fw-bold">
                                    <?= esc($pkg['title']) ?>
                                    <?php if (! empty($pkg['is_scheduled_event'])): ?>
                                        <span class="badge bg-danger ms-1">TRYOUT AKBAR</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    <code><?= esc($pkg['slug']) ?></code>
                                    <?php if ((int) ($pkg['max_attempts'] ?? 0) > 0): ?>
                                        &bull; Maks <?= (int) $pkg['max_attempts'] ?>x/peserta
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-<?= esc($pkg['badge_color']) ?>"><?= esc(\App\Models\ExamPackageModel::groupLabel((string) $pkg['exam_group'])) ?></span>
                            </td>
                            <td class="text-center text-nowrap">
                                <strong><?= (int) $pkg['question_count'] ?></strong> soal &bull; <?= (int) $pkg['duration_minutes'] ?> mnt
                            </td>
                            <td>
                                <?php if (! empty($pkg['is_scheduled_event'])): ?>
                                    <span class="badge bg-<?= esc($st['badge_color']) ?> <?= $st['badge_color'] === 'warning' ? 'text-dark' : '' ?> mb-1">
                                        <?= esc($st['label']) ?>
                                    </span>
                                    <div class="text-muted" style="font-size:0.74rem;">
                                        Buka: <?= esc(! empty($pkg['scheduled_start']) ? date('d/m/Y H:i', strtotime((string) $pkg['scheduled_start'])) : '-') ?><br>
                                        Tutup: <?= esc(! empty($pkg['scheduled_end']) ? date('d/m/Y H:i', strtotime((string) $pkg['scheduled_end'])) : '-') ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Tersedia Kapan Saja</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= (int) $pkg['attempt_count'] ?>x</td>
                            <td class="text-end text-nowrap">
                                <a href="<?= site_url('leaderboard/' . $pkg['slug']) ?>" class="btn btn-outline-warning btn-sm" title="Lihat Leaderboard">
                                    <i class="bi bi-trophy"></i>
                                </a>
                                <a href="<?= site_url('admin/tryout/edit/' . $pkg['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit Paket">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?= site_url('admin/tryout/hapus/' . $pkg['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus paket <?= esc($pkg['title']) ?>?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

