<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;
use App\Models\VoucherModel;

$hasOwner = ! empty($voucher['owner_user_id']);
$commPct  = (float) ($voucher['commission_percent'] ?? 0);
?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-primary-subtle text-primary">Laporan Voucher</span>
                <span class="badge <?= (int) $voucher['is_active'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                    <?= (int) $voucher['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                </span>
            </div>
            <h1 class="h3 fw-bold mb-1">
                Report Kode Voucher <code class="text-primary"><?= esc($voucher['code']) ?></code>
            </h1>
            <p class="small text-muted mb-0">
                Manfaat: <strong><?= esc(VoucherModel::formatBenefit($voucher)) ?></strong>
                &bull; Kuota: <strong><?= (int) $voucher['used_count'] ?> / <?= $voucher['max_uses'] !== null ? (int) $voucher['max_uses'] : '∞' ?></strong>
                &bull; Berlaku s.d.: <strong><?= ! empty($voucher['expires_at']) ? esc($voucher['expires_at']) : 'Tanpa batas' ?></strong>
            </p>
        </div>
        <a href="<?= site_url('admin/keuangan?tab=vouchers') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Voucher
        </a>
    </div>

    <?php if ($hasOwner): ?>
        <div class="alert alert-info border-0 rounded-4 p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold">
                    <i class="bi bi-person-badge-fill me-1"></i>Mitra / Affiliate Pemilik Voucher:
                    <?= esc($voucher['owner_full_name'] ?? '-') ?>
                    (<span class="font-monospace">@<?= esc($voucher['owner_username'] ?? '-') ?></span>)
                </div>
                <div class="small text-muted">
                    Persentase komisi: <strong><?= rtrim(rtrim(number_format($commPct, 2, ',', '.'), '0'), ',') ?>%</strong> dari transaksi <strong>Valid (Disetujui)</strong>.
                    &bull; Sudah Ditransfer: <strong class="text-primary"><?= esc(SubscriptionPackageModel::formatRupiah((int) ($totalPaid ?? 0))) ?></strong>
                </div>
            </div>
            <div class="d-flex gap-4 text-end">
                <div>
                    <div class="small text-muted">Total Komisi Valid</div>
                    <div class="h5 fw-bold text-dark mb-0">
                        <?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['commission_amount'])) ?>
                    </div>
                </div>
                <div>
                    <div class="small text-muted">Saldo Belum Dicairkan</div>
                    <div class="h4 fw-bold text-success mb-0">
                        <?= esc(SubscriptionPackageModel::formatRupiah((int) ($unpaidBalance ?? 0))) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="small text-muted">Total Transaksi Pakai Kode</div>
                <div class="fs-3 fw-bold text-dark"><?= (int) $summary['total_orders'] ?></div>
                <div class="small text-muted">Pending: <?= (int) $summary['pending_orders'] ?> &bull; Batal/Tolak: <?= (int) $summary['rejected_orders'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100 border-start border-4 border-success">
                <div class="small text-muted">Transaksi Valid (Disetujui)</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $summary['valid_orders'] ?></div>
                <div class="small text-muted">Dihitung untuk komisi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100 border-start border-4 border-primary">
                <div class="small text-muted">Total Uang Masuk Valid</div>
                <div class="fs-4 fw-bold text-primary"><?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['valid_revenue'])) ?></div>
                <div class="small text-muted">Total diskon: <?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['total_discount'])) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100 border-start border-4 border-warning">
                <div class="small text-muted">Komisi Mitra (<?= rtrim(rtrim(number_format($commPct, 2, ',', '.'), '0'), ',') ?>%)</div>
                <div class="fs-4 fw-bold text-warning-emphasis"><?= esc(SubscriptionPackageModel::formatRupiah((int) $summary['commission_amount'])) ?></div>
                <div class="small text-muted"><?= $hasOwner ? '@' . esc($voucher['owner_username'] ?? '-') : 'Voucher Umum (0%)' ?></div>
            </div>
        </div>
    </div>

    <!-- Daftar Pemakai Voucher -->
    <div class="card card-casn p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-people-fill text-primary me-2"></i>Daftar Pengguna &amp; Transaksi Pemakai Voucher (<?= count($orders) ?>)
            </h2>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                Belum ada transaksi yang menggunakan kode voucher <code><?= esc($voucher['code']) ?></code>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice &amp; Waktu</th>
                            <th>Pengguna</th>
                            <th>Paket</th>
                            <th class="text-end">Harga Awal</th>
                            <th class="text-end">Diskon</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Komisi Mitra</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <?php $stBadge = SubscriptionOrderModel::statusMeta((string) $ord['status']); ?>
                            <tr>
                                <td>
                                    <div class="fw-bold font-monospace"><?= esc($ord['invoice_code']) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($ord['created_at']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($ord['buyer_name'] ?? '-') ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;">@<?= esc($ord['buyer_username'] ?? '-') ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($ord['package_label']) ?></div>
                                    <?php if ((int) ($ord['bonus_days'] ?? 0) > 0): ?>
                                        <span class="badge bg-info-subtle text-info-emphasis">+<?= (int) $ord['bonus_days'] ?> Hari</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-muted"><?= esc(SubscriptionPackageModel::formatRupiah((int) ($ord['base_price'] ?? 0))) ?></td>
                                <td class="text-end text-danger">
                                    <?= (int) $ord['discount_amount'] > 0 ? '- ' . esc(SubscriptionPackageModel::formatRupiah((int) $ord['discount_amount'])) : '-' ?>
                                </td>
                                <td class="text-end fw-bold"><?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['final_amount'])) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= esc($stBadge['color']) ?>">
                                        <i class="bi <?= esc($stBadge['icon']) ?> me-1"></i><?= esc($stBadge['label']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($ord['status'] === 'approved' && (int) $ord['commission_amount'] > 0): ?>
                                        <span class="fw-bold text-success">
                                            <?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['commission_amount'])) ?>
                                        </span>
                                    <?php elseif ($ord['status'] === 'approved'): ?>
                                        <span class="text-muted">Rp 0</span>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum valid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($hasOwner): ?>
        <!-- Pencairan Komisi Mitra (Payout Tracking) -->
        <div class="row g-4 mt-2">
            <div class="col-lg-5">
                <div class="card card-casn p-4 border-start border-4 border-success h-100">
                    <h2 class="h6 fw-bold mb-1 text-success">
                        <i class="bi bi-wallet2 me-2"></i>Catat Pencairan Komisi (Payout)
                    </h2>
                    <p class="small text-muted mb-3">
                        Catat transfer komisi ke <strong>@<?= esc($voucher['owner_username'] ?? '-') ?></strong> agar saldo komisi tertunda &amp; riwayat transfer langsung sinkron di halaman Mitra.
                    </p>
                    <form method="post" action="<?= site_url('admin/keuangan/voucher/report/' . $voucher['id'] . '/payout') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Nominal Ditransfer (Rp) *</label>
                            <input type="number" min="1" name="amount" class="form-control form-control-sm fw-bold"
                                   value="<?= (int) ($unpaidBalance ?? 0) > 0 ? (int) $unpaidBalance : '' ?>"
                                   placeholder="Mis. 50000" required>
                            <div class="form-text" style="font-size:0.72rem;">
                                Saldo belum dicairkan saat ini: <strong><?= esc(SubscriptionPackageModel::formatRupiah((int) ($unpaidBalance ?? 0))) ?></strong>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Channel Transfer</label>
                                <input type="text" name="payment_channel" class="form-control form-control-sm" placeholder="BCA / DANA / GoPay / BRI">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Tanggal Transfer</label>
                                <input type="date" name="paid_at" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Catatan / Ref Transfer (Opsional)</label>
                            <input type="text" name="note" class="form-control form-control-sm" placeholder="Mis. Pencairan komisi bulan November">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i>Tandai Komisi Sudah Ditransfer
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-casn p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">
                            <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pencairan Komisi (<?= count($payouts ?? []) ?>)
                        </h2>
                        <span class="badge bg-primary-subtle text-primary">
                            Total Cair: <?= esc(SubscriptionPackageModel::formatRupiah((int) ($totalPaid ?? 0))) ?>
                        </span>
                    </div>
                    <?php if (empty($payouts)): ?>
                        <div class="text-center py-4 text-muted small">
                            Belum ada pencairan komisi yang dicatat untuk voucher ini.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Channel &amp; Catatan</th>
                                        <th class="text-end">Nominal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payouts as $po): ?>
                                        <tr>
                                            <td class="text-muted text-nowrap"><?= esc(substr((string) $po['paid_at'], 0, 10)) ?></td>
                                            <td>
                                                <div class="fw-semibold"><?= esc($po['payment_channel'] ?: 'Transfer') ?></div>
                                                <?php if (! empty($po['note'])): ?>
                                                    <div class="text-muted" style="font-size:0.72rem;"><?= esc($po['note']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold text-success"><?= esc(SubscriptionPackageModel::formatRupiah((int) $po['amount'])) ?></td>
                                            <td class="text-end">
                                                <form method="post" action="<?= site_url('admin/keuangan/voucher/payout/hapus/' . $po['id']) ?>"
                                                      onsubmit="return confirm('Hapus catatan pencairan ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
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
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

