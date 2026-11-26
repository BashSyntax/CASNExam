<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="card border-0 rounded-4 bg-primary bg-gradient text-white p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-info text-dark fw-semibold mb-2">Computer Assisted Test (CAT)</span>
                <h1 class="h2 fw-bold mb-2">Simulasi Tryout CAT CASN / CPNS &amp; PPPK</h1>
                <p class="mb-0 text-white-50">
                    Rasakan pengalaman ujian CAT BKN lengkap dengan timer mundur otomatis, navigasi nomor soal, penanda ragu-ragu,
                    penyimpanan jawaban real-time, serta evaluasi ambang batas kelulusan dan pembahasan detail.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="<?= site_url('leaderboard') ?>" class="btn btn-warning text-dark fw-semibold">
                    <i class="bi bi-trophy-fill me-1"></i>Leaderboard
                </a>
                <a href="<?= site_url('riwayat') ?>" class="btn btn-light fw-semibold px-3">
                    <i class="bi bi-clock-history me-1"></i>Riwayat Nilai
                </a>
            </div>
        </div>
    </div>

    <!-- Filter tabs -->
    <?php $gc = $groupCounts ?? []; ?>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= site_url('tryout') ?>" class="btn btn-sm rounded-pill px-3 <?= $activeGroup === '' ? 'btn-dark fw-semibold' : 'btn-outline-secondary' ?>">
            Semua Paket<?php if (! empty($gc['_all'])): ?> <span class="badge bg-secondary-subtle text-dark ms-1"><?= (int) $gc['_all'] ?></span><?php endif; ?>
        </a>
        <a href="<?= site_url('tryout?group=PAKET_LENGKAP') ?>" class="btn btn-sm rounded-pill px-3 <?= $activeGroup === 'PAKET_LENGKAP' ? 'btn-success fw-semibold' : 'btn-outline-success fw-semibold' ?>">
            <i class="bi bi-stars me-1"></i>Paket Lengkap (TWK + TIU + TKP)
            <span class="badge <?= $activeGroup === 'PAKET_LENGKAP' ? 'bg-white text-success' : 'bg-success text-white' ?> ms-1"><?= (int) ($gc['PAKET_LENGKAP'] ?? 0) ?></span>
        </a>
        <a href="<?= site_url('tryout?group=SKD') ?>" class="btn btn-sm rounded-pill px-3 <?= $activeGroup === 'SKD' ? 'btn-primary fw-semibold' : 'btn-outline-secondary' ?>">
            Latihan SKD &amp; FR<?php if (! empty($gc['SKD'])): ?> <span class="badge bg-light text-dark ms-1"><?= (int) $gc['SKD'] ?></span><?php endif; ?>
        </a>
        <a href="<?= site_url('tryout?group=PPPK') ?>" class="btn btn-sm rounded-pill px-3 <?= $activeGroup === 'PPPK' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' ?>">
            Seleksi PPPK<?php if (! empty($gc['PPPK'])): ?> <span class="badge bg-light text-dark ms-1"><?= (int) $gc['PPPK'] ?></span><?php endif; ?>
        </a>
        <a href="<?= site_url('tryout?group=SKB') ?>" class="btn btn-sm rounded-pill px-3 <?= $activeGroup === 'SKB' ? 'btn-dark fw-semibold' : 'btn-outline-secondary' ?>">
            SKB Umum &amp; UU ASN<?php if (! empty($gc['SKB'])): ?> <span class="badge bg-light text-dark ms-1"><?= (int) $gc['SKB'] ?></span><?php endif; ?>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($packages as $pkg): ?>
            <?php
            $sched       = $pkg['schedule_state'] ?? ['is_event' => false, 'status' => 'open_regular', 'can_start' => true, 'label' => ''];
            $isEvent     = ! empty($sched['is_event']);
            $maxAtt      = (int) ($pkg['max_attempts'] ?? 0);
            $usedAtt     = (int) ($pkg['user_attempts'] ?? 0);
            $limitReached = $maxAtt > 0 && $usedAtt >= $maxAtt;
            $canStart    = ! empty($sched['can_start']) && ! $limitReached;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-casn h-100 p-4 d-flex flex-column <?= $isEvent ? 'border-danger border-2' : '' ?>">
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1 flex-wrap">
                        <div class="d-flex gap-1 align-items-center flex-wrap">
                            <span class="badge badge-soft-<?= esc($pkg['badge_color']) ?> px-3 py-2 rounded-pill fw-semibold">
                                <?= esc(\App\Models\ExamPackageModel::groupLabel((string) $pkg['exam_group'])) ?>
                            </span>
                            <?php if ($isEvent): ?>
                                <span class="badge bg-<?= esc($sched['badge_color']) ?> <?= $sched['badge_color'] === 'warning' ? 'text-dark' : '' ?> py-2">
                                    <i class="bi bi-megaphone-fill me-1"></i><?= esc($sched['label']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-stopwatch me-1 text-primary"></i><?= (int) $pkg['duration_minutes'] ?> Menit
                        </span>
                    </div>

                    <h2 class="h5 fw-bold mt-2 mb-1"><?= esc($pkg['title']) ?></h2>
                    <div class="small text-primary fw-medium mb-2"><?= esc($pkg['subtitle']) ?></div>
                    <p class="small text-muted flex-grow-1 mb-3"><?= esc($pkg['description']) ?></p>

                    <?php if ($isEvent): ?>
                        <div class="alert alert-<?= $sched['status'] === 'live' ? 'danger' : ($sched['status'] === 'upcoming' ? 'warning' : 'secondary') ?> py-2 px-3 small rounded-3 mb-3">
                            <div class="fw-bold mb-1"><i class="bi bi-calendar-event me-1"></i>Jadwal Tryout Akbar</div>
                            <div>Buka: <strong><?= esc(! empty($pkg['scheduled_start']) ? date('d M Y, H:i', strtotime((string) $pkg['scheduled_start'])) : '-') ?> WIB</strong></div>
                            <div>Tutup: <strong><?= esc(! empty($pkg['scheduled_end']) ? date('d M Y, H:i', strtotime((string) $pkg['scheduled_end'])) : '-') ?> WIB</strong></div>
                            <?php if ($maxAtt > 0): ?>
                                <div class="mt-1">Kesempatan: <strong><?= $usedAtt ?>/<?= $maxAtt ?>x</strong></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="bg-light rounded-3 p-3 small mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Jumlah Butir Soal</span>
                            <strong><?= (int) $pkg['question_count'] ?> Soal</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Pengerjaan</span>
                            <strong><?= (int) $pkg['attempt_count'] ?> kali</strong>
                        </div>
                        <div class="text-muted mt-2 pt-2 border-top" style="font-size:0.78rem;">
                            <i class="bi bi-shield-check text-success me-1"></i><?= esc($pkg['passing_info']) ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <?php if (session()->get('is_logged_in')): ?>
                            <?php if ($canStart): ?>
                                <button type="button"
                                        class="btn <?= $isEvent ? 'btn-danger' : 'btn-primary' ?> flex-grow-1 fw-semibold start-tryout-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#startModal"
                                        data-slug="<?= esc($pkg['slug']) ?>"
                                        data-title="<?= esc($pkg['title']) ?>"
                                        data-count="<?= (int) $pkg['question_count'] ?>"
                                        data-duration="<?= (int) $pkg['duration_minutes'] ?>">
                                    <i class="bi bi-play-circle-fill me-1"></i><?= $isEvent ? 'Ikuti Tryout Akbar' : 'Mulai Simulasi' ?>
                                </button>
                            <?php elseif ($limitReached): ?>
                                <button type="button" class="btn btn-secondary flex-grow-1 fw-semibold" disabled>
                                    <i class="bi bi-check2-circle me-1"></i>Sudah Dikerjakan (<?= $usedAtt ?>/<?= $maxAtt ?>)
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline-secondary flex-grow-1 fw-semibold" disabled>
                                    <i class="bi bi-lock me-1"></i><?= esc($sched['label']) ?>
                                </button>
                            <?php endif; ?>
                            <a href="<?= site_url('leaderboard/' . $pkg['slug']) ?>" class="btn btn-outline-warning fw-semibold" title="Lihat Peringkat Leaderboard Paket Ini">
                                <i class="bi bi-trophy-fill"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?= site_url('login') ?>" class="btn btn-outline-primary w-100 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk untuk Mulai CAT
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Start Modal -->
<div class="modal fade" id="startModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="startTryoutForm" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Konfirmasi Mulai Simulasi CAT</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-primary border-0 rounded-3 small mb-3">
                        <div class="fw-bold mb-1" id="modalPkgTitle">-</div>
                        <div>
                            <i class="bi bi-list-ol me-1"></i><span id="modalPkgCount">0</span> Soal &nbsp;|&nbsp;
                            <i class="bi bi-clock me-1"></i><span id="modalPkgDuration">0</span> Menit
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="participantNameInput" class="form-label fw-semibold small">Nama Peserta (Tercatat pada Akun Anda)</label>
                        <input type="text" class="form-control" id="participantNameInput" name="participant_name"
                               placeholder="Nama peserta" value="<?= esc(session()->get('user_name') ?: 'Peserta CASN') ?>" required>
                        <div class="form-text">Hasil ujian dan seluruh aktivitas pengerjaan otomatis tersimpan ke akun Anda.</div>
                    </div>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Timer langsung berjalan setelah Anda menekan tombol Mulai Ujian.</li>
                        <li>Setiap jawaban tersimpan otomatis ke database.</li>
                        <li>Anda dapat menandai soal ragu-ragu dan berpindah nomor kapan saja.</li>
                    </ul>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-play-fill me-1"></i>Mulai Ujian Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const baseStartUrl = '<?= rtrim(site_url('tryout/mulai'), '/') ?>/';
document.querySelectorAll('.start-tryout-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('startTryoutForm').action = baseStartUrl + btn.dataset.slug;
        document.getElementById('modalPkgTitle').textContent = btn.dataset.title;
        document.getElementById('modalPkgCount').textContent = btn.dataset.count;
        document.getElementById('modalPkgDuration').textContent = btn.dataset.duration;
    });
});
</script>
<?= $this->endSection() ?>

