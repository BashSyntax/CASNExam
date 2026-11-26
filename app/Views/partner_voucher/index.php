<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;
use App\Models\VoucherModel;
?>
<div class="container py-4">
    <!-- Hero Summary -->
    <div class="card border-0 rounded-4 hero-casn p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fw-bold mb-2">
                    <i class="bi bi-ticket-perforated-fill me-1"></i>Voucher Mitra Resmi CASNEXAM
                </span>
                <h1 class="h2 fw-bold mb-2">Kode Voucher &amp; Laporan Komisi Anda</h1>
                <p class="mb-0 text-white-50">
                    Bagikan kode voucher khusus yang ditetapkan Admin untuk Anda. Setiap kali peserta memperpanjang masa aktif menggunakan kode Anda dan transaksi dinyatakan <strong>Valid (Disetujui)</strong>, komisi Anda langsung tercatat otomatis di sini.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white bg-opacity-10 rounded-4 p-3 text-center">
                    <div class="small text-white-50">Saldo Komisi Belum Dicairkan</div>
                    <div class="h2 fw-bold text-warning my-1">
                        <?= esc(SubscriptionPackageModel::formatRupiah((int) ($unpaidBalance ?? $summary['commission_amount']))) ?>
                    </div>
                    <div class="small text-white-50">
                        Total Komisi: <?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['commission_amount'])) ?>
                        &bull; Sudah Cair: <?= esc(SubscriptionPackageModel::formatRupiah((int) ($totalPaid ?? 0))) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Kode Voucher Milik Mitra -->
    <div class="row g-3 mb-4">
        <?php foreach ($myVouchers as $v): ?>
            <?php
            $commPct  = (float) ($v['commission_percent'] ?? 0);
            $commStr  = rtrim(rtrim(number_format($commPct, 2, ',', '.'), '0'), ',');
            $promoMsg = "Yuk latihan CAT CPNS/PPPK di CASNEXAM! Pakai kode voucher *{$v['code']}* (" . VoucherModel::formatBenefit($v) . ") saat perpanjangan masa aktif di " . site_url('langganan');
            $waPromo  = 'https://wa.me/?text=' . rawurlencode($promoMsg);
            $isSel    = $selectedCode !== '' && strtoupper((string) $v['code']) === $selectedCode;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-casn p-4 h-100 <?= $isSel ? 'border-primary border-2' : 'border-start border-4 border-primary' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="small text-muted">Kode Voucher Promo</div>
                            <div class="h4 fw-bold font-monospace text-primary mb-0"><?= esc($v['code']) ?></div>
                        </div>
                        <span class="badge <?= (int) $v['is_active'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                            <?= (int) $v['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>

                    <?php if (! empty($v['description'])): ?>
                        <p class="small text-muted mb-2"><?= esc($v['description']) ?></p>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <span class="badge bg-info-subtle text-info-emphasis"><?= esc(VoucherModel::formatBenefit($v)) ?></span>
                        <span class="badge bg-warning-subtle text-warning-emphasis">Komisi Anda: <?= esc($commStr) ?>%</span>
                        <span class="badge bg-light text-dark border">
                            Kuota: <?= (int) $v['used_count'] ?> / <?= $v['max_uses'] !== null ? (int) $v['max_uses'] : '∞' ?>
                        </span>
                    </div>

                    <div class="p-2 px-3 rounded-3 bg-light border small mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Transaksi Valid:</span>
                            <strong class="text-success"><?= (int) $v['stat_valid_orders'] ?> transaksi</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Omzet Valid:</span>
                            <strong><?= esc(SubscriptionPackageModel::formatRupiah((int) $v['stat_valid_revenue'])) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Komisi Anda:</span>
                            <strong class="text-primary"><?= esc(SubscriptionPackageModel::formatRupiah((int) $v['stat_commission_rp'])) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1 pt-1 border-top">
                            <span class="text-muted">Berlaku s.d.:</span>
                            <span><?= ! empty($v['expires_at']) ? esc(substr((string) $v['expires_at'], 0, 10)) : 'Tanpa batas' ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-auto">
                        <button type="button" class="btn btn-primary btn-sm flex-grow-1 fw-semibold"
                                onclick="navigator.clipboard?.writeText('<?= esc($v['code']) ?>'); this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin';">
                            <i class="bi bi-clipboard me-1"></i>Salin Kode
                        </button>
                        <a href="<?= esc($waPromo) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm fw-semibold" title="Promosikan ke WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <?php if (count($myVouchers) > 1): ?>
                            <a href="<?= site_url('voucher-saya' . ($isSel ? '' : '?code=' . urlencode($v['code']))) ?>"
                               class="btn btn-outline-secondary btn-sm" title="Filter riwayat kode ini">
                                <i class="bi bi-funnel"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- KPI Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Total Pengguna Pakai Kode</div>
                <div class="fs-3 fw-bold"><?= (int) $summary['total_orders'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Transaksi Valid (Disetujui)</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $summary['valid_orders'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Menunggu Verifikasi</div>
                <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $summary['pending_orders'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Total Komisi Valid</div>
                <div class="fs-4 fw-bold text-primary"><?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['commission_amount'])) ?></div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pemakai Kode Voucher -->
    <div class="card card-casn p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-people-fill text-primary me-2"></i>
                Riwayat Pengguna yang Memakai Kode Voucher Anda
                <?php if ($selectedCode !== ''): ?>
                    <span class="badge bg-primary ms-1"><?= esc($selectedCode) ?></span>
                <?php endif; ?>
            </h2>
            <?php if ($selectedCode !== ''): ?>
                <a href="<?= site_url('voucher-saya') ?>" class="btn btn-outline-secondary btn-sm">Tampilkan Semua Kode</a>
            <?php endif; ?>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-ticket-detailed fs-1 d-block mb-2 opacity-50"></i>
                Belum ada peserta yang memperpanjang masa aktif menggunakan kode voucher Anda. Mulai bagikan kode Anda sekarang!
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Voucher</th>
                            <th>Peserta Pemakai</th>
                            <th>Paket</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center">Status Transaksi</th>
                            <th class="text-end">Komisi Anda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <?php $stBadge = SubscriptionOrderModel::statusMeta((string) $ord['status']); ?>
                            <tr>
                                <td class="text-muted text-nowrap"><?= esc($ord['created_at']) ?></td>
                                <td><code class="fw-bold text-primary"><?= esc($ord['voucher_code']) ?></code></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($ord['buyer_name'] ?? '-') ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;">@<?= esc($ord['buyer_username'] ?? '-') ?></div>
                                </td>
                                <td><?= esc($ord['package_label']) ?></td>
                                <td class="text-end fw-semibold"><?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['final_amount'])) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= esc($stBadge['color']) ?>">
                                        <i class="bi <?= esc($stBadge['icon']) ?> me-1"></i><?= esc($stBadge['label']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($ord['status'] === 'approved' && (int) $ord['commission_amount'] > 0): ?>
                                        <span class="fw-bold text-success">
                                            +<?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['commission_amount'])) ?>
                                        </span>
                                        <div class="text-muted" style="font-size:0.7rem;">
                                            (<?= rtrim(rtrim(number_format((float) $ord['commission_percent'], 2, ',', '.'), '0'), ',') ?>%)
                                        </div>
                                    <?php elseif ($ord['status'] === 'approved'): ?>
                                        <span class="text-muted">Rp 0</span>
                                    <?php else: ?>
                                        <span class="text-muted">Menunggu valid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Riwayat Pencairan Komisi dari Admin -->
    <div class="card card-casn p-4 mt-4 border-start border-4 border-success">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-wallet2 text-success me-2"></i>Riwayat Pencairan Komisi dari Admin (<?= count($payouts ?? []) ?>)
            </h2>
            <div class="d-flex gap-2 small">
                <span class="badge bg-success-subtle text-success px-2 py-1">
                    Sudah Ditransfer: <?= esc(SubscriptionPackageModel::formatRupiah((int) ($totalPaid ?? 0))) ?>
                </span>
                <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1">
                    Belum Dicairkan: <?= esc(SubscriptionPackageModel::formatRupiah((int) ($unpaidBalance ?? 0))) ?>
                </span>
            </div>
        </div>
        <?php if (empty($payouts)): ?>
            <div class="text-center py-3 text-muted small">
                Belum ada riwayat pencairan komisi yang ditransfer. Komisi valid Anda akan diakumulasikan sampai dicairkan oleh Admin.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Transfer</th>
                            <th>Kode Voucher</th>
                            <th>Channel &amp; Catatan</th>
                            <th class="text-end">Nominal Diterima</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payouts as $po): ?>
                            <tr>
                                <td class="text-muted text-nowrap"><?= esc(substr((string) $po['paid_at'], 0, 10)) ?></td>
                                <td><code class="fw-bold text-primary"><?= esc($po['voucher_code'] ?? '-') ?></code></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($po['payment_channel'] ?: 'Transfer') ?></div>
                                    <?php if (! empty($po['note'])): ?>
                                        <div class="text-muted" style="font-size:0.72rem;"><?= esc($po['note']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-bold text-success"><?= esc(SubscriptionPackageModel::formatRupiah((int) $po['amount'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

