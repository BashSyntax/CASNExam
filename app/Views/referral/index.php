<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$refereeBonus = (int) ($refereeBonusDays ?? 2);
$waShareMsg   = $refereeBonus > 0
    ? "Yuk latihan soal & simulasi CAT CPNS/PPPK di CASNEXAM! Daftar pakai kode referralku *{$refCode}* biar langsung dapat tambahan +{$refereeBonus} hari masa aktif gratis di sini: {$refLink}"
    : "Yuk latihan soal & simulasi CAT CPNS/PPPK di CASNEXAM! Daftar pakai kode referralku *{$refCode}* di sini: {$refLink}";
$waShareUrl   = 'https://wa.me/?text=' . rawurlencode($waShareMsg);
$cyclePct     = $requiredCount > 0 ? round(($currentCycle / $requiredCount) * 100) : 0;
$totalCycles  = $requiredCount > 0 ? intdiv($totalQualified, $requiredCount) : 0;
?>
<div class="container py-4">
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fw-bold mb-2">
                    <i class="bi bi-gift-fill me-1"></i>Program Ajak Teman (Referral)
                </span>
                <h1 class="h2 fw-bold mb-2">Setiap <?= (int) $requiredCount ?> Orang Referral, Dapat +<?= (int) $bonusDays ?> Hari Masa Aktif!</h1>
                <p class="mb-0 text-white-50">
                    <?php if (empty($referralEnabled)): ?>
                        Program referral saat ini sedang <strong>nonaktif</strong> sementara oleh Administrator.
                    <?php elseif (($referralTrigger ?? 'on_approved_order') === 'on_register'): ?>
                        Bagikan kode atau tautan referral unik Anda ke teman pejuang CPNS/PPPK. Setiap kelipatan <strong><?= (int) $requiredCount ?> teman</strong> (1 perangkat = 1 akun) yang mendaftar lewat tautan Anda, masa aktif Anda otomatis bertambah <strong>+<?= (int) $bonusDays ?> hari</strong> (berlaku kelipatan!).
                    <?php else: ?>
                        Bagikan kode atau tautan referral unik Anda ke teman pejuang CPNS/PPPK. Setiap kelipatan <strong><?= (int) $requiredCount ?> teman</strong> yang mendaftar lewat tautan Anda dan menyelesaikan transaksi perpanjangan pertama, masa aktif Anda otomatis bertambah <strong>+<?= (int) $bonusDays ?> hari</strong> (berlaku kelipatan!).
                    <?php endif; ?>
                    <?php if (! empty($referralEnabled) && $refereeBonus > 0): ?>
                        <br><span class="text-warning fw-semibold"><i class="bi bi-stars me-1"></i>Bonus untuk Teman Anda:</span> Setiap teman yang mendaftar menggunakan kode referral Anda langsung mendapat tambahan <strong>+<?= $refereeBonus ?> hari masa aktif gratis</strong>!
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white bg-opacity-10 rounded-4 p-3 text-center">
                    <div class="small text-white-50">Total Bonus Diperoleh</div>
                    <div class="display-5 fw-bold text-warning">+<?= (int) ($user['referral_bonus_days_earned'] ?? 0) ?> <span class="fs-5">Hari</span></div>
                    <div class="small text-white-50">
                        <?= (int) $totalQualified ?> referral valid &bull; <?= $totalCycles ?>x bonus cair
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Menuju Bonus Berikutnya -->
    <div class="card card-casn p-4 mb-4 border-start border-4 border-warning">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div>
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-stars text-warning me-2"></i>Progres Menuju Bonus +<?= (int) $bonusDays ?> Hari Berikutnya</h2>
                <div class="small text-muted">
                    Butuh <strong><?= (int) $remainingNeed ?> teman lagi</strong> yang menyelesaikan transaksi pertama untuk mencairkan +<?= (int) $bonusDays ?> hari masa aktif otomatis.
                </div>
            </div>
            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                <?= (int) $currentCycle ?> / <?= (int) $requiredCount ?> Orang
            </span>
        </div>
        <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-warning" style="width: <?= $cyclePct ?>%"></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-share-fill text-primary me-2"></i>Kode &amp; Tautan Referral Anda</h2>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Referral Unik</label>
                    <div class="input-group">
                        <input type="text" id="refCodeInput" class="form-control font-monospace fw-bold fs-5 text-primary" value="<?= esc($refCode) ?>" readonly>
                        <button type="button" class="btn btn-primary fw-semibold" onclick="navigator.clipboard?.writeText(document.getElementById('refCodeInput').value); this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin';">
                            <i class="bi bi-clipboard me-1"></i>Salin Kode
                        </button>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Tautan Pendaftaran Langsung</label>
                    <div class="input-group input-group-sm">
                        <input type="text" id="refLinkInput" class="form-control font-monospace" value="<?= esc($refLink) ?>" readonly>
                        <button type="button" class="btn btn-outline-primary fw-semibold" onclick="navigator.clipboard?.writeText(document.getElementById('refLinkInput').value); this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin';">
                            <i class="bi bi-clipboard me-1"></i>Salin Link
                        </button>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <a href="<?= esc($waShareUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold py-2">
                        <i class="bi bi-whatsapp me-2"></i>Bagikan ke Grup / Teman WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-people-fill text-success me-2"></i>Teman yang Mendaftar via Referral Anda (<?= count($invitedUsers) ?>)</h2>
                <?php if (empty($invitedUsers)): ?>
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-person-hearts fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada teman yang mendaftar menggunakan kode Anda. Mulai bagikan tautan di samping!
                    </div>
                <?php else: ?>
                    <?php
                    $rewardMap = [];
                    foreach ($rewards as $rw) {
                        $rewardMap[(int) $rw['referred_user_id']] = $rw;
                    }
                    ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Teman</th>
                                    <th>Tgl Daftar</th>
                                    <th class="text-end">Status Referral</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invitedUsers as $iu): ?>
                                    <?php $rw = $rewardMap[(int) $iu['id']] ?? null; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= esc($iu['full_name']) ?></div>
                                            <div class="text-muted" style="font-size:0.74rem;">@<?= esc($iu['username']) ?></div>
                                        </td>
                                        <td class="text-muted"><?= esc(substr((string) ($iu['created_at'] ?? ''), 0, 10)) ?></td>
                                        <td class="text-end">
                                            <?php if ($rw && $rw['status'] === 'credited' && (int) $rw['bonus_days'] > 0): ?>
                                                <span class="badge bg-success">+<?= (int) $rw['bonus_days'] ?> Hari Cair!</span>
                                            <?php elseif ($rw): ?>
                                                <span class="badge bg-info-subtle text-info-emphasis">Valid (Tercatat Progres)</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">Menunggu Transaksi</span>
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
    </div>
</div>
<?= $this->endSection() ?>
