<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;
use App\Models\VoucherModel;

$tab = $activeTab ?? 'orders';
$fmt = static fn (int $n): string => SubscriptionPackageModel::formatRupiah($n);
?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-success-subtle text-success mb-1"><i class="bi bi-cash-coin me-1"></i>Panel Keuangan &amp; Monetisasi</span>
            <h1 class="h3 fw-bold mb-1">Invoice, Verifikasi Bayar, Omzet &amp; Voucher</h1>
            <p class="small text-muted mb-0">Verifikasi bukti transfer peserta, pantau pemasukan, atur harga paket dinamis, voucher promo, dan rekening/QRIS.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('admin/keuangan/export-csv' . (! empty($filters['status']) ? '?status=' . urlencode($filters['status']) : '')) ?>" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
            </a>
            <button type="button" class="btn btn-outline-danger btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#resetTransactionsModal">
                <i class="bi bi-trash3 me-1"></i>Reset Transaksi &amp; Gambar
            </button>
            <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-people me-1"></i>Kelola Pengguna
            </a>
        </div>
    </div>

    <!-- KPI Revenue Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-casn p-3 h-100 border-start border-4 border-success">
                <div class="small text-muted fw-semibold">Omzet Hari Ini</div>
                <div class="fs-4 fw-bold text-success mt-1"><?= esc($fmt((int) $stats['today_revenue'])) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= (int) $stats['today_orders'] ?> transaksi lunas hari ini</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-casn p-3 h-100 border-start border-4 border-primary">
                <div class="small text-muted fw-semibold">Omzet Bulan Ini</div>
                <div class="fs-4 fw-bold text-primary mt-1"><?= esc($fmt((int) $stats['month_revenue'])) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= (int) $stats['month_orders'] ?> transaksi lunas bulan ini</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-casn p-3 h-100 border-start border-4 border-info">
                <div class="small text-muted fw-semibold">Total Omzet Keseluruhan</div>
                <div class="fs-4 fw-bold text-dark mt-1"><?= esc($fmt((int) $stats['total_revenue'])) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= (int) $stats['total_approved'] ?> total transaksi lunas</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-casn p-3 h-100 border-start border-4 border-warning">
                <div class="small text-muted fw-semibold">Antrean Verifikasi</div>
                <div class="fs-4 fw-bold text-warning-emphasis mt-1"><?= (int) $stats['waiting_count'] ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= (int) $stats['pending_count'] ?> invoice belum upload bukti</div>
            </div>
        </div>
    </div>

    <!-- Grafik Omzet 14 Hari + Breakdown Paket -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-casn p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up-arrow text-success me-2"></i>Tren Omzet 14 Hari Terakhir</h2>
                    <span class="badge bg-light text-muted border">Hanya transaksi Lunas</span>
                </div>
                <div style="height:220px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-casn p-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Omzet per Paket</h2>
                <?php if (empty($stats['by_package'])): ?>
                    <div class="text-muted small py-4 text-center">Belum ada transaksi lunas.</div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 small">
                        <?php foreach ($stats['by_package'] as $bp): ?>
                            <div class="p-2 px-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold"><?= esc($bp['package_label']) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= (int) $bp['count'] ?> transaksi</div>
                                </div>
                                <div class="fw-bold text-success"><?= esc($fmt((int) $bp['revenue'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills gap-2 mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $tab === 'orders' ? 'active' : 'bg-white border text-dark' ?>" href="<?= site_url('admin/keuangan?tab=orders') ?>">
                <i class="bi bi-receipt me-1"></i>Invoice &amp; Verifikasi
                <?php if ((int) $stats['waiting_count'] > 0): ?>
                    <span class="badge bg-danger ms-1"><?= (int) $stats['waiting_count'] ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab === 'packages' ? 'active' : 'bg-white border text-dark' ?>" href="<?= site_url('admin/keuangan?tab=packages') ?>">
                <i class="bi bi-box-seam me-1"></i>Paket &amp; Harga (<?= count($packages) ?>)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab === 'vouchers' ? 'active' : 'bg-white border text-dark' ?>" href="<?= site_url('admin/keuangan?tab=vouchers') ?>">
                <i class="bi bi-ticket-perforated me-1"></i>Kode Voucher (<?= count($vouchers) ?>)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab === 'payment' ? 'active' : 'bg-white border text-dark' ?>" href="<?= site_url('admin/keuangan?tab=payment') ?>">
                <i class="bi bi-qr-code me-1"></i>Rekening &amp; QRIS (<?= count($paymentAccounts ?? []) ?>)
            </a>
        </li>
    </ul>

    <?php if ($tab === 'orders'): ?>
        <!-- TAB 1: ORDERS & VERIFICATION -->
        <div class="card card-casn p-4">
            <form method="get" action="<?= site_url('admin/keuangan') ?>" class="row g-2 align-items-end mb-3">
                <input type="hidden" name="tab" value="orders">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Filter Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="waiting_verification" <?= ($filters['status'] ?? '') === 'waiting_verification' ? 'selected' : '' ?>>Menunggu Verifikasi (Sudah Upload)</option>
                        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Belum Upload Bukti</option>
                        <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Lunas &amp; Aktif</option>
                        <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold mb-1">Cari Invoice / Username / Voucher</label>
                    <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($filters['q'] ?? '') ?>" placeholder="INV-..., username, nama, voucher...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search me-1"></i>Filter</button>
                    <a href="<?= site_url('admin/keuangan?tab=orders') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>

            <?php if (empty($orders)): ?>
                <div class="text-center py-5 text-muted small">Belum ada invoice transaksi yang sesuai filter.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Peserta</th>
                                <th>Paket &amp; Voucher</th>
                                <th>Nominal</th>
                                <th>Bukti Bayar</th>
                                <th>Status</th>
                                <th class="text-end">Aksi Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $ord): ?>
                                <?php $meta = SubscriptionOrderModel::statusMeta($ord['status']); ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold font-monospace"><?= esc($ord['invoice_code']) ?></div>
                                        <div class="text-muted" style="font-size:0.73rem;"><?= esc($ord['created_at']) ?></div>
                                        <span class="badge bg-light text-muted border" style="font-size:0.68rem;"><?= esc($ord['payment_method']) ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($ord['full_name'] ?? '-') ?></div>
                                        <div class="text-muted" style="font-size:0.74rem;">@<?= esc($ord['username'] ?? '-') ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($ord['package_label']) ?></div>
                                        <?php if ((int) $ord['bonus_days'] > 0): ?>
                                            <span class="badge bg-info-subtle text-info-emphasis">+<?= (int) $ord['bonus_days'] ?> Hr Bonus</span>
                                        <?php endif; ?>
                                        <?php if (! empty($ord['voucher_code'])): ?>
                                            <span class="badge bg-primary-subtle text-primary font-monospace"><?= esc($ord['voucher_code']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success"><?= esc($fmt((int) $ord['final_amount'])) ?></div>
                                        <?php if ((int) $ord['discount_amount'] > 0): ?>
                                            <div class="text-muted text-decoration-line-through" style="font-size:0.72rem;"><?= esc($fmt((int) $ord['base_price'])) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (! empty($ord['proof_path'])): ?>
                                            <a href="<?= site_url('langganan/bukti/' . $ord['id']) ?>" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2">
                                                <i class="bi bi-eye me-1"></i>Lihat Bukti
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                        <?php if (! empty($ord['proof_note'])): ?>
                                            <div class="text-muted mt-1" style="font-size:0.72rem;"><?= esc($ord['proof_note']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= esc($meta['color']) ?> <?= $meta['color'] === 'warning' ? 'text-dark' : '' ?>">
                                            <i class="bi <?= esc($meta['icon']) ?> me-1"></i><?= esc($meta['label']) ?>
                                        </span>
                                        <?php if (! empty($ord['review_note'])): ?>
                                            <div class="text-muted mt-1" style="font-size:0.72rem;"><?= esc($ord['review_note']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end align-items-center gap-1">
                                            <?php if (in_array($ord['status'], ['pending', 'waiting_verification', 'rejected'], true)): ?>
                                                <form method="post" action="<?= site_url('admin/keuangan/order/' . $ord['id'] . '/approve') ?>"
                                                      onsubmit="return confirm('Setujui invoice <?= esc($ord['invoice_code']) ?> dan perpanjang masa aktif @<?= esc($ord['username'] ?? '') ?>?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-success btn-sm py-1 px-2 fw-semibold">
                                                        <i class="bi bi-check-lg me-1"></i>Setujui
                                                    </button>
                                                </form>
                                                <?php if ($ord['status'] !== 'rejected'): ?>
                                                    <button type="button" class="btn btn-outline-warning text-dark btn-sm py-1 px-2 open-reject-modal"
                                                            data-bs-toggle="modal" data-bs-target="#rejectOrderModal"
                                                            data-order-id="<?= (int) $ord['id'] ?>"
                                                            data-invoice="<?= esc($ord['invoice_code']) ?>">
                                                        Tolak
                                                    </button>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted small me-1"><?= esc($ord['paid_at'] ? date('d/m H:i', strtotime($ord['paid_at'])) : '-') ?></span>
                                            <?php endif; ?>
                                            <form method="post" action="<?= site_url('admin/keuangan/order/' . $ord['id'] . '/hapus') ?>"
                                                  onsubmit="return confirm('Hapus invoice <?= esc($ord['invoice_code']) ?> beserta file gambar bukti bayarnya?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Hapus invoice & gambar bukti">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($tab === 'packages'): ?>
        <!-- TAB 2: DYNAMIC PACKAGES TABLE -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card card-casn overflow-hidden">
                    <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Tabel Pengaturan Paket &amp; Durasi Hari Perpanjangan</h2>
                            <div class="small text-muted">Ubah jumlah hari (isi <code>0</code> untuk Unlimited), harga, label, urutan, atau status aktif kapan saja lalu klik Simpan.</div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary"><?= count($packages) ?> Paket</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:170px;">Paket &amp; Deskripsi</th>
                                    <th style="width:95px;">Durasi (Hari)</th>
                                    <th style="width:120px;">Harga (Rp)</th>
                                    <th style="width:130px;">Badge &amp; Warna</th>
                                    <th style="width:70px;">Urut</th>
                                    <th class="text-center" style="width:70px;">Aktif</th>
                                    <th class="text-end" style="width:110px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($packages as $pkg): ?>
                                    <?php $fId = 'pkgForm_' . (int) $pkg['id']; ?>
                                    <tr>
                                        <td>
                                            <form id="<?= $fId ?>" method="post" action="<?= site_url('admin/keuangan/paket/update/' . $pkg['id']) ?>">
                                                <?= csrf_field() ?>
                                            </form>
                                            <input form="<?= $fId ?>" type="text" name="label" class="form-control form-control-sm fw-semibold mb-1" value="<?= esc($pkg['label']) ?>" required>
                                            <input form="<?= $fId ?>" type="text" name="description" class="form-control form-control-sm text-muted" style="font-size:0.75rem;" value="<?= esc($pkg['description'] ?? '') ?>" placeholder="Deskripsi singkat...">
                                            <div class="text-muted mt-1" style="font-size:0.7rem;">Kode: <code><?= esc($pkg['package_key']) ?></code></div>
                                        </td>
                                        <td>
                                            <input form="<?= $fId ?>" type="number" min="0" name="days" class="form-control form-control-sm fw-bold text-center" value="<?= (int) $pkg['days'] ?>" required>
                                            <div class="text-muted text-center mt-1" style="font-size:0.68rem;"><?= (int) $pkg['days'] === 0 ? 'Unlimited' : (int) $pkg['days'] . ' hari' ?></div>
                                        </td>
                                        <td>
                                            <input form="<?= $fId ?>" type="number" min="0" step="500" name="price" class="form-control form-control-sm fw-bold text-success" value="<?= (int) $pkg['price'] ?>" required>
                                            <div class="text-muted mt-1" style="font-size:0.7rem;"><?= esc($pkg['price_label']) ?></div>
                                        </td>
                                        <td>
                                            <input form="<?= $fId ?>" type="text" name="badge" class="form-control form-control-sm mb-1" value="<?= esc($pkg['badge']) ?>">
                                            <select form="<?= $fId ?>" name="color" class="form-select form-select-sm">
                                                <?php foreach (['secondary', 'info', 'primary', 'success', 'warning', 'danger', 'dark'] as $c): ?>
                                                    <option value="<?= $c ?>" <?= $pkg['color'] === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input form="<?= $fId ?>" type="number" min="0" name="sort_order" class="form-control form-control-sm text-center" value="<?= (int) $pkg['sort_order'] ?>">
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-inline-block m-0">
                                                <input form="<?= $fId ?>" class="form-check-input" type="checkbox" name="is_active" value="1" id="pkgAct<?= (int) $pkg['id'] ?>" <?= (int) $pkg['is_active'] === 1 ? 'checked' : '' ?>>
                                            </div>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button form="<?= $fId ?>" type="submit" class="btn btn-primary btn-sm" title="Simpan perubahan paket">
                                                <i class="bi bi-save"></i>
                                            </button>
                                            <button form="<?= $fId ?>" type="submit" formaction="<?= site_url('admin/keuangan/paket/hapus/' . $pkg['id']) ?>"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Hapus paket <?= esc($pkg['label']) ?>?');" title="Hapus paket">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-plus-circle-fill text-success me-2"></i>Tambah Paket Baru</h2>
                    <form method="post" action="<?= site_url('admin/keuangan/paket/simpan') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Kode Unik *</label>
                            <input type="text" name="package_key" class="form-control form-control-sm font-monospace" placeholder="Mis. 30d" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Nama Paket *</label>
                            <input type="text" name="label" class="form-control form-control-sm" placeholder="Mis. 30 Hari" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Durasi Hari *</label>
                                <input type="number" min="0" name="days" class="form-control form-control-sm" value="30" required>
                                <div class="form-text" style="font-size:0.7rem;">Isi 0 untuk Unlimited</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Harga (Rp) *</label>
                                <input type="number" min="0" step="500" name="price" class="form-control form-control-sm" value="15000" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Badge</label>
                                <input type="text" name="badge" class="form-control form-control-sm" value="Favorit">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Warna</label>
                                <select name="color" class="form-select form-select-sm">
                                    <option value="primary">Primary</option>
                                    <option value="success">Success</option>
                                    <option value="info">Info</option>
                                    <option value="warning">Warning</option>
                                    <option value="secondary">Secondary</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Deskripsi Singkat</label>
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Akses penuh 1 bulan penuh">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Urutan Tampil</label>
                            <input type="number" min="0" name="sort_order" class="form-control form-control-sm" value="5">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Paket
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABEL PENGATURAN REFERRAL (Jumlah Referral & Penambahan Hari) -->
        <?php
        $refRule = $referralRule ?? \App\Models\ReferralRewardModel::getRuleConfig();
        $refSum  = $referralSummary ?? ['total_qualified' => 0, 'credited_count' => 0, 'total_days' => 0];
        ?>
        <div class="card card-casn overflow-hidden mt-4 border-start border-4 border-danger">
            <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-gift-fill text-danger me-2"></i>Pengaturan Bonus Referral (Jumlah Referral &amp; Tambahan Masa Aktif)</h2>
                    <div class="small text-muted">Atur berapa orang teman referral yang dibutuhkan dan berapa hari masa aktif yang ditambahkan secara otomatis.</div>
                </div>
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="badge bg-info-subtle text-info-emphasis px-2 py-1"><?= (int) $refSum['total_qualified'] ?> Referral Valid</span>
                    <span class="badge bg-success-subtle text-success px-2 py-1">+<?= (int) $refSum['total_days'] ?> Hari Total Cair</span>
                </div>
            </div>
            <form method="post" action="<?= site_url('admin/keuangan/referral-setting') ?>">
                <?= csrf_field() ?>
                <div class="table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:110px;">Status Program</th>
                                <th style="width:165px;">Target Pengajak (Orang)</th>
                                <th style="width:175px;">Bonus Pengajak (Hari)</th>
                                <th style="width:185px;">Bonus Pendaftar Baru (Hari)</th>
                                <th style="min-width:210px;">Syarat Hitung Pengajak</th>
                                <th class="text-end" style="width:115px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="refEnabledSw" name="referral_enabled" value="1" <?= ! empty($refRule['enabled']) ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-semibold" for="refEnabledSw">Aktif</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" min="1" max="100" id="refReqInput" name="referral_required_count" class="form-control fw-bold text-center" value="<?= (int) $refRule['required_count'] ?>" required>
                                        <span class="input-group-text">Orang</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">+</span>
                                        <input type="number" min="1" max="365" id="refDaysInput" name="referral_bonus_days" class="form-control fw-bold text-center text-success" value="<?= (int) $refRule['bonus_days'] ?>" required>
                                        <span class="input-group-text">Hari</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">+</span>
                                        <input type="number" min="0" max="365" id="refRefereeDaysInput" name="referral_referee_bonus_days" class="form-control fw-bold text-center text-primary" value="<?= (int) ($refRule['referee_bonus_days'] ?? 2) ?>" required>
                                        <span class="input-group-text">Hari</span>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size:0.7rem;">0 = tanpa bonus pendaftar</div>
                                </td>
                                <td>
                                    <?php $trig = $refRule['trigger'] ?? 'on_approved_order'; ?>
                                    <select name="referral_trigger" class="form-select form-select-sm">
                                        <option value="on_approved_order" <?= $trig === 'on_approved_order' ? 'selected' : '' ?>>Teman Membeli Paket Pertama (Aman anti-fake)</option>
                                        <option value="on_register" <?= $trig === 'on_register' ? 'selected' : '' ?>>Teman Mendaftar (Tetap dikunci 1 ID = 1 Device)</option>
                                    </select>
                                </td>
                                <td class="text-end">
                                    <button type="submit" class="btn btn-danger btn-sm fw-semibold px-3">
                                        <i class="bi bi-save me-1"></i>Simpan
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-2 bg-light border-top small text-muted">
                    <i class="bi bi-calculator me-1 text-primary"></i>
                    <?php $refRefereeDays = (int) ($refRule['referee_bonus_days'] ?? 2); ?>
                    <span id="refPreviewText">
                        Simulasi aktif: <strong>Pengajak</strong> setiap <strong><?= (int) $refRule['required_count'] ?> orang</strong> = <strong>+<?= (int) $refRule['bonus_days'] ?> hari</strong>
                        (<?= (int) $refRule['required_count'] ?> org &rarr; +<?= (int) $refRule['bonus_days'] ?> hr,
                        <?= (int) $refRule['required_count'] * 2 ?> org &rarr; +<?= (int) $refRule['bonus_days'] * 2 ?> hr)
                        &bull; <strong>Pendaftar pakai kode referral</strong> langsung mendapat <strong>+<?= $refRefereeDays ?> hari</strong> tambahan masa aktif.
                    </span>
                </div>
            </form>
        </div>
        <script>
        (() => {
            const reqIn  = document.getElementById('refReqInput');
            const dayIn  = document.getElementById('refDaysInput');
            const refeIn = document.getElementById('refRefereeDaysInput');
            const prev   = document.getElementById('refPreviewText');
            function updRefPreview() {
                const r = Math.max(1, parseInt(reqIn?.value || '3', 10));
                const d = Math.max(1, parseInt(dayIn?.value || '1', 10));
                const b = Math.max(0, parseInt(refeIn?.value || '0', 10));
                if (prev) {
                    const bText = b > 0
                        ? `<strong>Pendaftar pakai kode referral</strong> langsung mendapat <strong>+${b} hari</strong> tambahan masa aktif.`
                        : `<strong>Pendaftar pakai kode referral</strong> tidak mendapat tambahan masa aktif (0 hari).`;
                    prev.innerHTML = `Simulasi aktif: <strong>Pengajak</strong> setiap <strong>${r} orang</strong> = <strong>+${d} hari</strong> (${r} org &rarr; +${d} hr, ${r*2} org &rarr; +${d*2} hr) &bull; ${bText}`;
                }
            }
            reqIn?.addEventListener('input', updRefPreview);
            dayIn?.addEventListener('input', updRefPreview);
            refeIn?.addEventListener('input', updRefPreview);
        })();
        </script>

    <?php elseif ($tab === 'vouchers'): ?>
        <!-- TAB 3: VOUCHERS -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-ticket-perforated-fill text-primary me-2"></i>Daftar Kode Voucher / Promo &amp; Mitra</h2>
                    <?php if (empty($vouchers)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada kode voucher.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode &amp; Mitra</th>
                                        <th>Manfaat</th>
                                        <th>Kuota &amp; Valid</th>
                                        <th>Berlaku s.d.</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vouchers as $v): ?>
                                        <?php
                                        $hasOwner = ! empty($v['owner_user_id']);
                                        $commPct  = (float) ($v['commission_percent'] ?? 0);
                                        $commStr  = rtrim(rtrim(number_format($commPct, 2, ',', '.'), '0'), ',');
                                        $expDate  = ! empty($v['expires_at']) ? substr((string) $v['expires_at'], 0, 10) : '';
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold font-monospace text-primary"><?= esc($v['code']) ?></div>
                                                <?php if (! empty($v['description'])): ?>
                                                    <div class="text-muted" style="font-size:0.72rem;"><?= esc($v['description']) ?></div>
                                                <?php endif; ?>
                                                <?php if ($hasOwner): ?>
                                                    <div class="mt-1">
                                                        <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size:0.7rem;">
                                                            <i class="bi bi-person-badge me-1"></i>@<?= esc($v['owner_username'] ?? '-') ?> &bull; Komisi <?= esc($commStr) ?>%
                                                        </span>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-muted" style="font-size:0.69rem;">Voucher Umum</div>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-info-subtle text-info-emphasis"><?= esc(VoucherModel::formatBenefit($v)) ?></span></td>
                                            <td>
                                                <div><?= (int) $v['used_count'] ?> / <?= $v['max_uses'] !== null ? (int) $v['max_uses'] : '∞' ?></div>
                                                <div class="text-success fw-semibold" style="font-size:0.72rem;">
                                                    <?= (int) ($v['stat_valid_orders'] ?? 0) ?> valid
                                                    <?php if ($hasOwner && (int) ($v['stat_commission_rp'] ?? 0) > 0): ?>
                                                        &bull; <?= esc(SubscriptionPackageModel::formatRupiah((int) $v['stat_commission_rp'])) ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="text-nowrap"><?= $expDate !== '' ? esc($expDate) : '<span class="text-muted">Tanpa batas</span>' ?></td>
                                            <td>
                                                <span class="badge <?= (int) $v['is_active'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= (int) $v['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                                </span>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <div class="d-flex justify-content-end flex-wrap gap-1">
                                                    <a href="<?= site_url('admin/keuangan/voucher/report/' . $v['id']) ?>"
                                                       class="btn btn-outline-info btn-sm py-0 px-2" title="Lihat Laporan Pemakaian &amp; Komisi">
                                                        <i class="bi bi-bar-chart-line me-1"></i>Report
                                                    </a>
                                                    <button type="button"
                                                            class="btn btn-outline-warning text-dark btn-sm py-0 px-2 open-edit-voucher-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editVoucherModal"
                                                            data-id="<?= (int) $v['id'] ?>"
                                                            data-code="<?= esc($v['code']) ?>"
                                                            data-type="<?= esc($v['discount_type']) ?>"
                                                            data-value="<?= (int) $v['discount_value'] ?>"
                                                            data-max-uses="<?= $v['max_uses'] !== null ? (int) $v['max_uses'] : '' ?>"
                                                            data-expires="<?= esc($expDate) ?>"
                                                            data-desc="<?= esc((string) ($v['description'] ?? '')) ?>"
                                                            data-owner-id="<?= $hasOwner ? (int) $v['owner_user_id'] : '' ?>"
                                                            data-owner-label="<?= $hasOwner ? esc('@' . ($v['owner_username'] ?? '') . ' — ' . ($v['owner_full_name'] ?? '')) : '' ?>"
                                                            data-comm="<?= esc(rtrim(rtrim(number_format($commPct, 2, '.', ''), '0'), '.')) ?>"
                                                            title="Edit Voucher">
                                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                                    </button>
                                                    <form method="post" action="<?= site_url('admin/keuangan/voucher/toggle/' . $v['id']) ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-primary btn-sm py-0 px-2">
                                                            <?= (int) $v['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                        </button>
                                                    </form>
                                                    <form method="post" action="<?= site_url('admin/keuangan/voucher/hapus/' . $v['id']) ?>"
                                                          onsubmit="return confirm('Hapus voucher <?= esc($v['code']) ?>?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Hapus"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-plus-circle-fill text-success me-2"></i>Buat Voucher Baru</h2>
                    <form method="post" action="<?= site_url('admin/keuangan/voucher/simpan') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Kode Voucher *</label>
                            <input type="text" name="code" class="form-control form-control-sm text-uppercase font-monospace" placeholder="Mis. DISKON50 / AMOEBA20" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Jenis Promo *</label>
                            <select name="discount_type" class="form-select form-select-sm">
                                <option value="percent">Diskon Persen (%)</option>
                                <option value="fixed">Potongan Rupiah (Rp)</option>
                                <option value="bonus_days">Bonus Tambahan Hari (+Hari)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Nilai Diskon / Hari *</label>
                            <input type="number" min="1" name="discount_value" class="form-control form-control-sm" value="20" required>
                            <div class="form-text" style="font-size:0.72rem;">Isi 100 (persen) untuk voucher gratis 100% auto-aktif.</div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Batas Pemakaian (Opsional)</label>
                                <input type="number" min="1" name="max_uses" class="form-control form-control-sm" placeholder="Tak terbatas">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Berlaku Sampai (Opsional)</label>
                                <input type="date" name="expires_at" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Deskripsi</label>
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Promo khusus peserta baru / mitra">
                        </div>
                        <hr class="my-2">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Kaitkan ke Akun Mitra (Opsional)</label>
                            <div class="user-picker position-relative" data-picker-id="create">
                                <input type="hidden" name="owner_user_id" id="createVoucherOwnerId" value="">
                                <div id="createVoucherOwnerChip" class="d-none align-items-center justify-content-between gap-2 p-2 px-2 rounded-2 bg-warning-subtle border border-warning-subtle small mb-1">
                                    <span class="fw-semibold text-truncate"><i class="bi bi-person-check-fill text-warning-emphasis me-1"></i><span id="createVoucherOwnerChipText"></span></span>
                                    <button type="button" class="btn-close btn-close-sm flex-shrink-0" id="createVoucherOwnerClear" aria-label="Lepas akun mitra" style="font-size:0.65rem;"></button>
                                </div>
                                <div class="input-group input-group-sm" id="createVoucherOwnerSearchWrap">
                                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="createVoucherOwnerSearch" class="form-control" placeholder="Ketik min. 3 huruf username / nama..." autocomplete="off">
                                </div>
                                <div id="createVoucherOwnerResults" class="list-group user-picker-dropdown position-absolute w-100 d-none" style="z-index:1080; max-height:220px; overflow-y:auto; top:100%; margin-top:4px;"></div>
                            </div>
                            <div class="form-text" style="font-size:0.7rem;">Opsional. Kosongkan untuk voucher umum. Menu <strong>Voucher Mitra</strong> hanya muncul pada akun yang ditautkan di sini.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Komisi Mitra (% dari Transaksi Valid)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" min="0" max="100" step="0.5" name="commission_percent" id="createVoucherComm" class="form-control" value="0" placeholder="0">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text" style="font-size:0.7rem;">Contoh: isi <code>20</code> agar akun mitra mendapat 20% dari setiap transaksi valid pakai kode ini.</div>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-ticket-perforated me-1"></i>Simpan Voucher
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Voucher -->
        <div class="modal fade" id="editVoucherModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <form method="post" id="editVoucherForm" action="">
                        <?= csrf_field() ?>
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-pencil-square text-warning me-2"></i>Edit Voucher <code id="editVoucherCodeLbl" class="text-primary"></code>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body small">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-1">Jenis Promo *</label>
                                    <select name="discount_type" id="editVoucherType" class="form-select form-select-sm" required>
                                        <option value="percent">Diskon Persen (%)</option>
                                        <option value="fixed">Potongan Rupiah (Rp)</option>
                                        <option value="bonus_days">Bonus Tambahan Hari (+Hari)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-1">Nilai Diskon / Hari *</label>
                                    <input type="number" min="1" name="discount_value" id="editVoucherValue" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-1">Batas Pemakaian (Kosong = ∞)</label>
                                    <input type="number" min="1" name="max_uses" id="editVoucherMaxUses" class="form-control form-control-sm" placeholder="Tak terbatas">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-1">Berlaku Sampai (Kosong = Selamanya)</label>
                                    <input type="date" name="expires_at" id="editVoucherExpires" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold mb-1">Deskripsi</label>
                                <input type="text" name="description" id="editVoucherDesc" class="form-control form-control-sm" placeholder="Keterangan singkat voucher">
                            </div>
                            <hr class="my-2">
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold mb-1">Akun Mitra / Affiliate (Opsional)</label>
                                    <div class="user-picker position-relative" data-picker-id="edit">
                                        <input type="hidden" name="owner_user_id" id="editVoucherOwnerId" value="">
                                        <div id="editVoucherOwnerChip" class="d-none align-items-center justify-content-between gap-2 p-2 px-2 rounded-2 bg-warning-subtle border border-warning-subtle small mb-1">
                                            <span class="fw-semibold text-truncate"><i class="bi bi-person-check-fill text-warning-emphasis me-1"></i><span id="editVoucherOwnerChipText"></span></span>
                                            <button type="button" class="btn-close btn-close-sm flex-shrink-0" id="editVoucherOwnerClear" aria-label="Lepas akun mitra" style="font-size:0.65rem;"></button>
                                        </div>
                                        <div class="input-group input-group-sm" id="editVoucherOwnerSearchWrap">
                                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                            <input type="text" id="editVoucherOwnerSearch" class="form-control" placeholder="Ketik min. 3 huruf username / nama..." autocomplete="off">
                                        </div>
                                        <div id="editVoucherOwnerResults" class="list-group user-picker-dropdown position-absolute w-100 d-none" style="z-index:1080; max-height:220px; overflow-y:auto; top:100%; margin-top:4px;"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold mb-1">Komisi (%)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" min="0" max="100" step="0.5" name="commission_percent" id="editVoucherComm" class="form-control" value="0">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
        (() => {
            const searchUserUrl = '<?= site_url('admin/keuangan/cari-user') ?>';

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str || '';
                return div.innerHTML;
            }

            function initUserPicker(prefix) {
                const hiddenEl  = document.getElementById(prefix + 'VoucherOwnerId');
                const chipEl    = document.getElementById(prefix + 'VoucherOwnerChip');
                const chipTxtEl = document.getElementById(prefix + 'VoucherOwnerChipText');
                const clearBtn  = document.getElementById(prefix + 'VoucherOwnerClear');
                const wrapEl    = document.getElementById(prefix + 'VoucherOwnerSearchWrap');
                const searchEl  = document.getElementById(prefix + 'VoucherOwnerSearch');
                const resEl     = document.getElementById(prefix + 'VoucherOwnerResults');

                if (!hiddenEl || !searchEl || !resEl) return { setSelection: () => {} };

                let timer = null;
                let reqSeq = 0;

                function hideResults() {
                    resEl.classList.add('d-none');
                    resEl.innerHTML = '';
                }

                function setSelection(id, label) {
                    if (id && label) {
                        hiddenEl.value = String(id);
                        if (chipTxtEl) chipTxtEl.textContent = label;
                        chipEl?.classList.remove('d-none');
                        chipEl?.classList.add('d-flex');
                        wrapEl?.classList.add('d-none');
                        searchEl.value = '';
                        hideResults();
                    } else {
                        hiddenEl.value = '';
                        if (chipTxtEl) chipTxtEl.textContent = '';
                        chipEl?.classList.add('d-none');
                        chipEl?.classList.remove('d-flex');
                        wrapEl?.classList.remove('d-none');
                        searchEl.value = '';
                        hideResults();
                    }
                }

                clearBtn?.addEventListener('click', () => {
                    setSelection('', '');
                    searchEl.focus();
                });

                searchEl.addEventListener('input', () => {
                    clearTimeout(timer);
                    const q = (searchEl.value || '').trim();
                    if (q.length === 0) {
                        hideResults();
                        return;
                    }
                    if (q.length < 3) {
                        resEl.innerHTML = `<div class="list-group-item small text-muted py-2">Ketik minimal <strong>3 huruf</strong> (kurang ${3 - q.length} huruf lagi)...</div>`;
                        resEl.classList.remove('d-none');
                        return;
                    }

                    resEl.innerHTML = '<div class="list-group-item small text-muted py-2"><span class="spinner-border spinner-border-sm me-1"></span>Mencari akun...</div>';
                    resEl.classList.remove('d-none');

                    const mySeq = ++reqSeq;
                    timer = setTimeout(async () => {
                        try {
                            const r = await fetch(searchUserUrl + '?q=' + encodeURIComponent(q), {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            const data = await r.json();
                            if (mySeq !== reqSeq) return;

                            const list = (data && Array.isArray(data.results)) ? data.results : [];
                            if (list.length === 0) {
                                resEl.innerHTML = `<div class="list-group-item small text-muted py-2">Akun dengan kata kunci "<strong>${escapeHtml(q)}</strong>" tidak ditemukan.</div>`;
                                resEl.classList.remove('d-none');
                                return;
                            }

                            resEl.innerHTML = list.map(u => `
                                <button type="button" class="list-group-item list-group-item-action py-2 px-3 text-start user-pick-opt"
                                        data-uid="${u.id}" data-ulabel="${escapeHtml(u.label)}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold font-monospace text-primary small user-pick-username">@${escapeHtml(u.username)}</span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border" style="font-size:0.65rem;">${escapeHtml((u.role || 'peserta').toUpperCase())}</span>
                                    </div>
                                    <div class="small fw-medium user-pick-name">${escapeHtml(u.full_name)}</div>
                                    ${u.email ? `<div class="user-pick-email" style="font-size:0.72rem; opacity:0.85;">${escapeHtml(u.email)}</div>` : ''}
                                </button>
                            `).join('');
                            resEl.classList.remove('d-none');

                            resEl.querySelectorAll('.user-pick-opt').forEach(optBtn => {
                                optBtn.addEventListener('click', () => {
                                    setSelection(optBtn.dataset.uid, optBtn.dataset.ulabel);
                                });
                            });
                        } catch (_) {
                            if (mySeq !== reqSeq) return;
                            resEl.innerHTML = '<div class="list-group-item small text-danger py-2">Gagal mencari akun. Coba lagi.</div>';
                        }
                    }, 250);
                });

                document.addEventListener('click', (e) => {
                    if (!resEl.contains(e.target) && e.target !== searchEl) {
                        hideResults();
                    }
                });

                return { setSelection };
            }

            initUserPicker('create');
            const editPicker = initUserPicker('edit');

            const baseUpdateUrl = '<?= site_url('admin/keuangan/voucher/update') ?>/';
            const formEl  = document.getElementById('editVoucherForm');
            const codeLbl = document.getElementById('editVoucherCodeLbl');
            const typeEl  = document.getElementById('editVoucherType');
            const valEl   = document.getElementById('editVoucherValue');
            const maxEl   = document.getElementById('editVoucherMaxUses');
            const expEl   = document.getElementById('editVoucherExpires');
            const descEl  = document.getElementById('editVoucherDesc');
            const commEl  = document.getElementById('editVoucherComm');

            document.querySelectorAll('.open-edit-voucher-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (formEl)  formEl.action = baseUpdateUrl + (btn.dataset.id || '');
                    if (codeLbl) codeLbl.textContent = btn.dataset.code || '';
                    if (typeEl)  typeEl.value = btn.dataset.type || 'percent';
                    if (valEl)   valEl.value = btn.dataset.value || '10';
                    if (maxEl)   maxEl.value = btn.dataset.maxUses || '';
                    if (expEl)   expEl.value = btn.dataset.expires || '';
                    if (descEl)  descEl.value = btn.dataset.desc || '';
                    if (commEl)  commEl.value = btn.dataset.comm || '0';
                    editPicker.setSelection(btn.dataset.ownerId || '', btn.dataset.ownerLabel || '');
                });
            });
        })();
        </script>

    <?php elseif ($tab === 'payment'): ?>
        <!-- TAB 4: PAYMENT ACCOUNTS CRUD + BANK INFO & QRIS -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card card-casn p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-bank2 text-success me-2"></i>Daftar Nomor Tujuan Pembayaran Resmi</h2>
                        <span class="badge bg-light text-dark border"><?= count($paymentAccounts ?? []) ?> akun</span>
                    </div>

                    <?php if (empty($paymentAccounts)): ?>
                        <div class="text-center py-4 text-muted small">
                            Belum ada nomor pembayaran tersimpan. Tambahkan melalui formulir di sebelah kanan.
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($paymentAccounts as $acc): ?>
                                <form method="post" action="<?= site_url('admin/keuangan/rekening/update/' . $acc['id']) ?>" class="p-3 rounded-3 bg-light border">
                                    <?= csrf_field() ?>
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold mb-1">Jenis Akun *</label>
                                            <input type="text" name="account_type" class="form-control form-control-sm"
                                                   value="<?= esc($acc['account_type']) ?>" placeholder="BCA / BRI / DANA" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold mb-1">No Akun / Rekening *</label>
                                            <input type="text" name="account_number" class="form-control form-control-sm font-monospace"
                                                   value="<?= esc($acc['account_number']) ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold mb-1">Atas Nama *</label>
                                            <input type="text" name="account_holder" class="form-control form-control-sm"
                                                   value="<?= esc($acc['account_holder']) ?>" required>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label small fw-semibold mb-1">Urut</label>
                                            <input type="number" min="0" name="sort_order" class="form-control form-control-sm"
                                                   value="<?= (int) $acc['sort_order'] ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="note" class="form-control form-control-sm"
                                                   value="<?= esc($acc['note'] ?? '') ?>" placeholder="Catatan opsional (mis. BI-FAST / Bebas admin)">
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                       id="payAccAct<?= (int) $acc['id'] ?>" <?= (int) $acc['is_active'] === 1 ? 'checked' : '' ?>>
                                                <label class="form-check-label small fw-semibold" for="payAccAct<?= (int) $acc['id'] ?>">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end d-flex justify-content-end gap-1">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-save me-1"></i>Simpan
                                            </button>
                                            <button type="submit" formaction="<?= site_url('admin/keuangan/rekening/hapus/' . $acc['id']) ?>"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Hapus nomor pembayaran <?= esc($acc['account_type']) ?> (<?= esc($acc['account_number']) ?>)?');">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-casn p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-plus-circle-fill text-success me-2"></i>Tambah Nomor Pembayaran</h2>
                    <form method="post" action="<?= site_url('admin/keuangan/rekening/simpan') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Jenis Akun *</label>
                            <input type="text" name="account_type" class="form-control form-control-sm"
                                   placeholder="Mis. Bank BCA, Bank BRI, DANA, SeaBank" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">No Akun / Rekening *</label>
                            <input type="text" name="account_number" class="form-control form-control-sm font-monospace"
                                   placeholder="Mis. 085155226633 atau 1234567890" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Atas Nama *</label>
                            <input type="text" name="account_holder" class="form-control form-control-sm"
                                   placeholder="Mis. Admin CASNEXAM" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold mb-1">Catatan (Opsional)</label>
                            <input type="text" name="note" class="form-control form-control-sm"
                                   placeholder="Mis. Transfer BI-FAST / Bebas admin">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Urutan Tampil</label>
                            <input type="number" min="0" name="sort_order" class="form-control form-control-sm"
                                   value="<?= count($paymentAccounts ?? []) + 1 ?>">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Nomor Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card card-casn p-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-qr-code text-success me-2"></i>Catatan Tambahan Pembayaran &amp; Upload QRIS</h2>
            <form method="post" action="<?= site_url('admin/keuangan/pembayaran-info') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-lg-7">
                        <label class="form-label small fw-semibold">Catatan / Instruksi Tambahan Pembayaran (Opsional)</label>
                        <textarea name="payment_bank_info" rows="5" class="form-control form-control-sm font-monospace"><?= esc($paymentBankInfo) ?></textarea>
                        <div class="form-text">Ditampilkan di bawah tabel tujuan pembayaran resmi di <code>/langganan</code> dan modal login.</div>
                    </div>
                    <div class="col-lg-5">
                        <label class="form-label small fw-semibold">Upload Gambar QRIS (Opsional)</label>
                        <input type="file" name="qris_image" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text mb-3">Format JPG, PNG, atau WEBP (maks 12 MB). Otomatis diperiksa MIME &amp; di-resize ke &le; 1000px agar ringan &amp; aman.</div>

                        <?php if (! empty($paymentQrisImage)): ?>
                            <div class="p-3 rounded-3 bg-light border text-center">
                                <img src="<?= base_url($paymentQrisImage) ?>" alt="QRIS Saat Ini" class="img-fluid rounded-2 mb-2" style="max-height:180px;">
                                <div class="form-check d-flex justify-content-center gap-2">
                                    <input class="form-check-input" type="checkbox" name="remove_qris" value="1" id="removeQrisCheck">
                                    <label class="form-check-label small text-danger" for="removeQrisCheck">Hapus gambar QRIS saat ini</label>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-3 rounded-3 bg-light border text-muted small text-center">Belum ada gambar QRIS diunggah.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-4">
                        <i class="bi bi-save me-1"></i>Simpan Catatan &amp; QRIS
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Reset Transaksi, Voucher & Gambar -->
<div class="modal fade" id="resetTransactionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="post" action="<?= site_url('admin/keuangan/reset-transaksi') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Reset Transaksi &amp; Bersihkan Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="alert alert-warning border-0 rounded-3 mb-3">
                        <div class="fw-bold mb-1">Status Penyimpanan Gambar Saat Ini:</div>
                        <div>&bull; Bukti Pembayaran: <strong><?= (int) ($storageStats['proofs']['count'] ?? 0) ?> file</strong> (<?= esc($storageStats['proofs']['formatted'] ?? '0 B') ?>)</div>
                        <div>&bull; Gambar QRIS: <strong><?= (int) ($storageStats['qris']['count'] ?? 0) ?> file</strong> (<?= esc($storageStats['qris']['formatted'] ?? '0 B') ?>)</div>
                    </div>

                    <div class="fw-semibold mb-2">Pilih data yang ingin direset / dihapus:</div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reset_orders" value="1" id="chkResetOrders" checked>
                        <label class="form-check-label" for="chkResetOrders">
                            <strong>Hapus seluruh transaksi pembayaran (Invoice &amp; Omzet)</strong> + hapus semua gambar bukti bayar di server
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reset_vouchers" value="1" id="chkResetVouchers" checked>
                        <label class="form-check-label" for="chkResetVouchers">
                            <strong>Reset penggunaan seluruh voucher</strong> (<code>used_count</code> kembali ke <code>0</code>, kode voucher tetap ada)
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="purge_proof_images" value="1" id="chkPurgeProofs" checked>
                        <label class="form-check-label" for="chkPurgeProofs">
                            <strong>Bersihkan file gambar bukti bayar yatim/sisa</strong> di <code>writable/uploads/payment_proofs/</code>
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="reset_qris" value="1" id="chkResetQris">
                        <label class="form-check-label text-danger" for="chkResetQris">
                            Hapus gambar QRIS juga (opsional — biarkan tidak dicentang jika QRIS masih dipakai)
                        </label>
                    </div>

                    <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle">
                        <label class="form-label fw-bold text-danger mb-1">Konfirmasi Keamanan *</label>
                        <input type="text" name="confirm_text" class="form-control form-control-sm font-monospace"
                               placeholder="Ketik RESET untuk melanjutkan" required autocomplete="off">
                        <div class="form-text text-danger">Tindakan ini tidak dapat dibatalkan. Masa aktif akun peserta yang sudah diperpanjang tidak berubah.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-semibold px-4">
                        <i class="bi bi-trash3 me-1"></i>Jalankan Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tolak Invoice -->
<div class="modal fade" id="rejectOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="post" action="" id="rejectOrderForm">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger"><i class="bi bi-x-octagon me-2"></i>Tolak Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        Invoice: <strong class="font-monospace" id="rejectInvCode">-</strong>
                    </div>
                    <label class="form-label small fw-semibold">Alasan Penolakan (ditampilkan ke peserta)</label>
                    <textarea name="review_note" rows="3" class="form-control form-control-sm" required
                              placeholder="Contoh: Nominal transfer kurang / bukti transfer tidak terbaca, mohon unggah ulang."></textarea>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-semibold">Tolak Invoice</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const series = <?= json_encode($stats['daily_series'] ?? []) ?>;
    const ctx = document.getElementById('revenueChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: series.map(d => d.label),
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: series.map(d => d.revenue),
                    backgroundColor: 'rgba(25, 135, 84, 0.72)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (c) => 'Rp ' + Number(c.raw || 0).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }

    const rejectBase = '<?= site_url('admin/keuangan/order') ?>/';
    document.querySelectorAll('.open-reject-modal').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('rejectOrderForm').action = rejectBase + btn.dataset.orderId + '/reject';
            document.getElementById('rejectInvCode').textContent = btn.dataset.invoice;
        });
    });
})();
</script>
<?= $this->endSection() ?>

