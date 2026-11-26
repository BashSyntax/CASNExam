<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fw-bold mb-2">
                    <i class="bi bi-trophy-fill me-1"></i>Peringkat Nasional Paket Tryout
                </span>
                <h1 class="h2 fw-bold mb-2">Leaderboard Tryout CASNEXAM</h1>
                <p class="mb-0 text-white-50">
                    Bandingkan skor terbaik Anda dengan peserta lain berdasarkan kelulusan Passing Grade, total skor, dan kecepatan pengerjaan.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <form method="post" action="<?= site_url('leaderboard/privasi') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn <?= $myAnonymous ? 'btn-warning text-dark' : 'btn-outline-light' ?> btn-sm fw-semibold">
                        <i class="bi <?= $myAnonymous ? 'bi-incognito' : 'bi-eye-slash' ?> me-1"></i>
                        <?= $myAnonymous ? 'Nama Saya Disamarkan (Aktif)' : 'Samarkan Nama Saya' ?>
                    </button>
                </form>
                <div class="small text-white-50 mt-2">
                    <a href="<?= site_url('leaderboard/' . esc($selectedPkg['slug'] ?? '') . ($maskAll ? '' : '?samarkan=1')) ?>" class="text-info text-decoration-none">
                        <i class="bi bi-shield-lock me-1"></i><?= $maskAll ? 'Tampilkan Nama Normal' : 'Samarkan Semua Nama (Mode Privasi)' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Package Selector -->
    <div class="card card-casn p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-8">
                <label class="form-label small fw-semibold mb-1">Pilih Paket Tryout:</label>
                <select class="form-select form-select-sm" onchange="if(this.value) window.location.href=this.value;">
                    <?php foreach ($packages as $pkg): ?>
                        <?php $url = site_url('leaderboard/' . $pkg['slug']) . ($maskAll ? '?samarkan=1' : ''); ?>
                        <option value="<?= esc($url) ?>" <?= ($selectedPkg && $selectedPkg['slug'] === $pkg['slug']) ? 'selected' : '' ?>>
                            [<?= esc($pkg['exam_group']) ?>] <?= esc($pkg['title']) ?> (<?= (int) $pkg['attempt_count'] ?> pengerjaan)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 text-md-end pt-md-3">
                <?php if ($selectedPkg): ?>
                    <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm fw-semibold">
                        <i class="bi bi-play-circle me-1"></i>Ikuti Paket Ini
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- My Rank Highlight -->
    <?php if ($myRankRow): ?>
        <div class="alert alert-primary border-0 rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center fs-4" style="width:52px;height:52px;">
                    #<?= (int) $myRankRow['rank'] ?>
                </div>
                <div>
                    <div class="fw-bold">Peringkat Terbaik Anda pada Paket Ini</div>
                    <div class="small text-muted">
                        Peringkat <strong>#<?= (int) $myRankRow['rank'] ?></strong> dari <strong><?= (int) $totalRanked ?></strong> peserta &bull;
                        Skor: <strong><?= (int) $myRankRow['total_score'] ?></strong> / <?= (int) $myRankRow['max_possible_score'] ?>
                        (<?= $myRankRow['is_passed'] ? 'LULUS PG' : 'Belum Lulus PG' ?>)
                    </div>
                </div>
            </div>
            <span class="badge <?= $myAnonymous ? 'bg-dark' : 'bg-info text-dark' ?> px-3 py-2">
                Tampil sebagai: <?= esc($myAnonymous ? $myRankRow['masked_name'] : $myRankRow['display_name']) ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- Leaderboard Table -->
    <div class="card card-casn overflow-hidden">
        <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0"><?= esc($selectedPkg['title'] ?? 'Leaderboard') ?></h2>
                <div class="small text-muted"><?= (int) $totalRanked ?> peserta unik tercatat (skor terbaik per peserta).</div>
            </div>
            <?php if ($selectedPkg): ?>
                <span class="badge badge-soft-<?= esc($selectedPkg['badge_color']) ?> px-3 py-2"><?= esc(\App\Models\ExamPackageModel::groupLabel((string) $selectedPkg['exam_group'])) ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($entries)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-trophy fs-1 d-block mb-2 opacity-50"></i>
                <h3 class="h5 fw-bold">Belum Ada Peringkat untuk Paket Ini</h3>
                <p class="small mb-3">Jadilah peserta pertama yang menyelesaikan paket ini dan menempati Peringkat #1!</p>
                <a href="<?= site_url('tryout') ?>" class="btn btn-primary btn-sm px-4">Mulai Simulasi CAT</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:70px;">Rank</th>
                            <th>Peserta</th>
                            <?php if (\App\Models\ExamPackageModel::isSkdGroup($selectedPkg['exam_group'] ?? 'SKD')): ?>
                                <th class="text-center">TWK</th>
                                <th class="text-center">TIU</th>
                                <th class="text-center">TKP</th>
                            <?php endif; ?>
                            <th class="text-center">Total Skor</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-center">Status PG</th>
                            <th class="text-end">Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entries as $e): ?>
                            <?php
                            $isMe      = (int) ($e['user_id'] ?? 0) === $currentUserId;
                            $shouldMask = $maskAll || (! empty($e['leaderboard_anonymous']) && ! $isMe);
                            $shownName = $shouldMask ? $e['masked_name'] : $e['display_name'];
                            $rank      = (int) $e['rank'];
                            $durMin    = floor(((int) $e['duration_seconds']) / 60);
                            $durSec    = ((int) $e['duration_seconds']) % 60;
                            ?>
                            <tr class="<?= $isMe ? 'table-primary' : '' ?>">
                                <td class="text-center fw-bold">
                                    <?php if ($rank === 1): ?>
                                        <span class="badge bg-warning text-dark fs-6 px-2"><i class="bi bi-trophy-fill"></i> 1</span>
                                    <?php elseif ($rank === 2): ?>
                                        <span class="badge bg-secondary fs-6 px-2">2</span>
                                    <?php elseif ($rank === 3): ?>
                                        <span class="badge bg-danger bg-opacity-75 fs-6 px-2">3</span>
                                    <?php else: ?>
                                        #<?= $rank ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        <?= esc($shownName) ?>
                                        <?php if ($isMe): ?>
                                            <span class="badge bg-primary ms-1" style="font-size:0.68rem;">Anda</span>
                                        <?php endif; ?>
                                        <?php if (! empty($e['leaderboard_anonymous'])): ?>
                                            <span class="badge bg-light text-muted border ms-1" style="font-size:0.65rem;" title="Privasi aktif">
                                                <i class="bi bi-incognito"></i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (! empty($e['target_formasi']) && ! $shouldMask): ?>
                                        <div class="text-muted" style="font-size:0.74rem;"><?= esc($e['target_formasi']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <?php if (\App\Models\ExamPackageModel::isSkdGroup($selectedPkg['exam_group'] ?? 'SKD')): ?>
                                    <td class="text-center fw-semibold"><?= (int) $e['twk_score'] ?></td>
                                    <td class="text-center fw-semibold"><?= (int) $e['tiu_score'] ?></td>
                                    <td class="text-center fw-semibold"><?= (int) $e['tkp_score'] ?></td>
                                <?php endif; ?>
                                <td class="text-center fw-bold text-primary fs-6">
                                    <?= (int) $e['total_score'] ?>
                                    <span class="text-muted fw-normal small">/ <?= (int) $e['max_possible_score'] ?></span>
                                </td>
                                <td class="text-center text-muted text-nowrap"><?= $durMin ?>m <?= str_pad((string) $durSec, 2, '0', STR_PAD_LEFT) ?>d</td>
                                <td class="text-center">
                                    <span class="badge <?= $e['is_passed'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $e['is_passed'] ? 'LULUS PG' : 'BELUM LULUS' ?>
                                    </span>
                                </td>
                                <td class="text-end text-muted text-nowrap" style="font-size:0.76rem;">
                                    <?= esc(! empty($e['finished_at']) ? date('d/m/Y H:i', strtotime((string) $e['finished_at'])) : '-') ?>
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

