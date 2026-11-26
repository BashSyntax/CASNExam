<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $mode === 'edit';
$errors = session()->getFlashdata('errors') ?? [];
$action = $isEdit ? site_url('admin/tryout/update/' . $pkg['id']) : site_url('admin/tryout/simpan');
$isEvent = (string) old('is_scheduled_event', (string) ($pkg['is_scheduled_event'] ?? ($isEdit ? '0' : '1'))) === '1';

$fmtLocal = static function (?string $dt): string {
    if (empty($dt)) {
        return '';
    }
    $ts = strtotime($dt);
    return $ts !== false ? date('Y-m-d\TH:i', $ts) : '';
};
?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Paket Tryout / Tryout Akbar' : 'Buat Paket Tryout / Tryout Akbar Serentak' ?></h1>
            <p class="text-muted small mb-0">Konfigurasikan informasi paket, jadwal buka–tutup serentak, pengumuman beranda, dan komposisi soal otomatis.</p>
        </div>
        <a href="<?= site_url('admin/tryout') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger small rounded-3">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $action ?>">
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card card-casn p-4 mb-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-card-heading text-primary me-2"></i>Detail Paket Tryout</h2>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Paket *</label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= esc(old('title', $pkg['title'] ?? '')) ?>"
                               placeholder="Mis. Tryout Akbar Nasional SKD CPNS Batch 1">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Subjudul / Tagline</label>
                            <input type="text" name="subtitle" class="form-control form-control-sm"
                                   value="<?= esc(old('subtitle', $pkg['subtitle'] ?? '')) ?>"
                                   placeholder="Mis. Serentak Se-Indonesia • Peringkat Nasional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Slug URL (Opsional)</label>
                            <input type="text" name="slug" class="form-control form-control-sm font-monospace"
                                   value="<?= esc(old('slug', $pkg['slug'] ?? '')) ?>"
                                   placeholder="otomatis-dari-judul">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Grup Ujian *</label>
                            <?php $grp = old('exam_group', $pkg['exam_group'] ?? 'SKD'); ?>
                            <select name="exam_group" class="form-select form-select-sm">
                                <option value="PAKET_LENGKAP" <?= $grp === 'PAKET_LENGKAP' ? 'selected' : '' ?>>Paket Lengkap (SKD 110 Soal)</option>
                                <option value="SKD" <?= $grp === 'SKD' ? 'selected' : '' ?>>SKD CPNS (Latihan / FR)</option>
                                <option value="PPPK" <?= $grp === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
                                <option value="SKB" <?= $grp === 'SKB' ? 'selected' : '' ?>>SKB</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Durasi (Menit) *</label>
                            <input type="number" min="5" max="240" name="duration_minutes" class="form-control form-control-sm" required
                                   value="<?= esc((string) old('duration_minutes', (string) ($pkg['duration_minutes'] ?? '100'))) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Warna Badge</label>
                            <?php $clr = old('badge_color', $pkg['badge_color'] ?? 'danger'); ?>
                            <select name="badge_color" class="form-select form-select-sm">
                                <option value="danger" <?= $clr === 'danger' ? 'selected' : '' ?>>Merah (Event Akbar)</option>
                                <option value="primary" <?= $clr === 'primary' ? 'selected' : '' ?>>Biru (SKD)</option>
                                <option value="success" <?= $clr === 'success' ? 'selected' : '' ?>>Hijau</option>
                                <option value="warning" <?= $clr === 'warning' ? 'selected' : '' ?>>Kuning (PPPK)</option>
                                <option value="dark" <?= $clr === 'dark' ? 'selected' : '' ?>>Gelap (SKB)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Info Passing Grade</label>
                        <input type="text" name="passing_info" class="form-control form-control-sm"
                               value="<?= esc(old('passing_info', $pkg['passing_info'] ?? 'Passing Grade BKN: TWK 65, TIU 80, TKP 166')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Paket</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm"
                                  placeholder="Jelaskan cakupan soal dan tujuan paket tryout ini..."><?= esc(old('description', $pkg['description'] ?? '')) ?></textarea>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedChk"
                               <?= (string) old('is_featured', (string) ($pkg['is_featured'] ?? '1')) === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="isFeaturedChk">Tampilkan sebagai Paket Unggulan di Beranda</label>
                    </div>
                </div>

                <!-- Schedule Card (Tryout Akbar) -->
                <div class="card card-casn p-4 border-start border-4 border-danger">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0 text-danger">
                            <i class="bi bi-megaphone-fill me-2"></i>Jadwal Tryout Akbar / Serentak &amp; Pengumuman Beranda
                        </h2>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="isScheduledSwitch" name="is_scheduled_event" value="1" <?= $isEvent ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold" for="isScheduledSwitch">Aktifkan Jadwal</label>
                        </div>
                    </div>

                    <div id="scheduleFieldsBox" class="<?= $isEvent ? '' : 'opacity-50' ?>">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Waktu Mulai (Dibuka)</label>
                                <input type="datetime-local" name="scheduled_start" class="form-control form-control-sm"
                                       value="<?= esc(old('scheduled_start', $fmtLocal($pkg['scheduled_start'] ?? date('Y-m-d 08:00:00')))) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Waktu Berakhir (Ditutup)</label>
                                <input type="datetime-local" name="scheduled_end" class="form-control form-control-sm"
                                       value="<?= esc(old('scheduled_end', $fmtLocal($pkg['scheduled_end'] ?? date('Y-m-d 20:00:00')))) ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Batas Percobaan per Peserta</label>
                            <input type="number" min="0" max="50" name="max_attempts" class="form-control form-control-sm" style="max-width:180px;"
                                   value="<?= esc((string) old('max_attempts', (string) ($pkg['max_attempts'] ?? '1'))) ?>">
                            <div class="form-text">Isi <code>1</code> untuk Tryout Akbar Serentak (1x kesempatan resmi per peserta), atau <code>0</code> untuk bebas diulang.</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-semibold">Teks Pengumuman Resmi di Beranda Peserta</label>
                            <textarea name="announcement_text" rows="3" class="form-control form-control-sm"
                                      placeholder="Contoh: Ikuti Tryout Akbar Nasional serentak hari Minggu pukul 08.00–20.00 WIB! Hasil otomatis masuk peringkat Leaderboard Nasional."><?= esc(old('announcement_text', $pkg['announcement_text'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Composition Quota -->
            <div class="col-lg-5">
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-2"><i class="bi bi-list-check text-success me-2"></i>Komposisi Soal Otomatis per Kategori</h2>
                    <p class="small text-muted mb-3">
                        Sistem akan mengambil soal acak secara otomatis dari Bank Soal sesuai jumlah yang Anda isi di bawah.
                    </p>

                    <?php if ($isEdit): ?>
                        <div class="form-check alert alert-warning py-2 px-3 small mb-3">
                            <input class="form-check-input ms-0 me-2" type="checkbox" name="rebuild_questions" value="1" id="rebuildQChk">
                            <label class="form-check-label fw-semibold" for="rebuildQChk">
                                Centang untuk merombak ulang komposisi soal paket ini sesuai angka di bawah
                            </label>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-column gap-2 mb-4">
                        <?php foreach ($categories as $c): ?>
                            <?php
                            $cid      = (int) $c['id'];
                            $avail    = (int) $c['question_count'];
                            $defQuota = $isEdit
                                ? ($currentCounts[$cid] ?? 0)
                                : match ($c['code']) {
                                    'TWK' => min(15, $avail),
                                    'TIU' => min(15, $avail),
                                    'TKP' => min(15, $avail),
                                    default => 0,
                                };
                            ?>
                            <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 bg-light border">
                                <div>
                                    <span class="badge badge-soft-<?= esc($c['badge_color']) ?> me-1"><?= esc($c['short_name']) ?></span>
                                    <span class="small fw-semibold"><?= esc($c['name']) ?></span>
                                    <div class="text-muted" style="font-size:0.72rem;">Tersedia: <?= $avail ?> soal</div>
                                </div>
                                <input type="number" min="0" max="<?= $avail ?>" name="cat_quota[<?= $cid ?>]"
                                       class="form-control form-control-sm text-center fw-bold" style="width:76px;"
                                       value="<?= (int) $defQuota ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                        <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan Paket' : 'Publikasikan Paket Tryout' ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const sw = document.getElementById('isScheduledSwitch');
const box = document.getElementById('scheduleFieldsBox');
if (sw && box) {
    sw.addEventListener('change', () => {
        box.classList.toggle('opacity-50', !sw.checked);
    });
}
</script>
<?= $this->endSection() ?>

