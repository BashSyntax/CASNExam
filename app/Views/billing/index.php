<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;

$highlightInv = (string) (session()->getFlashdata('highlight_invoice') ?? '');
$csrfName     = csrf_token();
$csrfHash     = csrf_hash();
?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-success-subtle text-success mb-1"><i class="bi bi-receipt-cutoff me-1"></i>Langganan &amp; Pembayaran</span>
            <h1 class="h3 fw-bold mb-1">Perpanjang Masa Aktif Akun</h1>
            <p class="small text-muted mb-0">
                Masa aktif Anda saat ini:
                <strong class="text-dark">
                    <?= ! empty($user['expires_at']) ? 's.d. ' . esc($user['expires_at']) : 'Unlimited (Tanpa Batas)' ?>
                </strong>
                &bull; Akun <code>@<?= esc($user['username'] ?? '') ?></code>
            </p>
        </div>
        <a href="<?= site_url('akun') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard Akun
        </a>
    </div>

    <div class="row g-4">
        <!-- Left: Buat Invoice Baru -->
        <div class="col-lg-7">
            <div class="card card-casn p-4 mb-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-bag-check-fill text-primary me-2"></i>1. Pilih Paket &amp; Buat Invoice</h2>

                <form method="post" action="<?= site_url('langganan/buat') ?>" enctype="multipart/form-data" id="createOrderForm">
                    <?= csrf_field() ?>

                    <div class="row g-2 mb-3">
                        <?php foreach ($packages as $idx => $pkg): ?>
                            <div class="col-sm-6">
                                <label class="d-block p-3 rounded-3 border h-100 bg-light pkg-card-opt" style="cursor:pointer;">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="form-check m-0">
                                            <input class="form-check-input billing-pkg-radio" type="radio" name="package_key"
                                                   value="<?= esc($pkg['key']) ?>"
                                                   data-price="<?= (int) $pkg['price'] ?>"
                                                   data-days="<?= (int) $pkg['days'] ?>"
                                                   data-label="<?= esc($pkg['label']) ?>"
                                                   <?= $idx === 1 ? 'checked' : '' ?>>
                                            <span class="form-check-label fw-bold d-block"><?= esc($pkg['label']) ?></span>
                                        </div>
                                        <span class="badge bg-<?= esc($pkg['color']) ?>"><?= esc($pkg['badge']) ?></span>
                                    </div>
                                    <div class="fs-5 fw-extrabold text-success mt-2"><?= esc($pkg['price_label']) ?></div>
                                    <?php if (! empty($pkg['description'])): ?>
                                        <div class="text-muted mt-1" style="font-size:0.76rem;"><?= esc($pkg['description']) ?></div>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Kode Voucher -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Voucher / Promo (Opsional)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-ticket-perforated-fill text-primary"></i></span>
                            <input type="text" name="voucher_code" id="voucherCodeInput" class="form-control text-uppercase font-monospace"
                                   value="<?= esc(old('voucher_code')) ?>" placeholder="Contoh: CASN2026">
                            <button type="button" id="applyVoucherBtn" class="btn btn-outline-primary fw-semibold">Cek Voucher</button>
                        </div>
                        <div id="voucherFeedback" class="small mt-1"></div>
                    </div>

                    <!-- Ringkasan Harga -->
                    <div class="p-3 rounded-3 bg-primary-subtle border border-primary-subtle mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Harga Paket (<span id="summaryPkgLabel">-</span>)</span>
                            <strong id="summaryBasePrice">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1 d-none" id="summaryDiscRow">
                            <span class="text-success"><i class="bi bi-tag-fill me-1"></i>Diskon Voucher</span>
                            <strong class="text-success" id="summaryDiscVal">- Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1 d-none" id="summaryBonusRow">
                            <span class="text-info-emphasis"><i class="bi bi-gift-fill me-1"></i>Bonus Masa Aktif</span>
                            <strong class="text-info-emphasis" id="summaryBonusVal">+0 Hari</strong>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fs-5 fw-bold text-primary" id="summaryFinalPrice">Rp 0</span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select form-select-sm">
                                <option value="transfer">Transfer Bank / E-Wallet</option>
                                <option value="qris">Scan QRIS</option>
                                <option value="wa_manual">Konfirmasi Manual via WA</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Upload Bukti Transfer (Opsional — bisa menyusul)</label>
                            <input type="file" name="proof_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                            <div class="form-text" style="font-size:0.72rem;">Foto HP hingga 12 MB otomatis diperiksa keamanannya &amp; di-resize (&le; 1280px) agar ringan.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Pengirim / Nama Rekening (Opsional)</label>
                        <input type="text" name="proof_note" class="form-control form-control-sm" placeholder="Contoh: Transfer dari BCA a.n. Budi Santoso">
                    </div>

                    <?= turnstile_widget('renew_order', ['id' => 'turnstileBillingOrder', 'class' => 'mb-3']) ?>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                        <i class="bi bi-receipt me-1"></i>Buat Invoice Perpanjangan
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Info Pembayaran Admin & QRIS -->
        <div class="col-lg-5">
            <div class="card card-casn p-4 mb-4 border-start border-4 border-success">
                <h2 class="h6 fw-bold text-success mb-3">
                    <i class="bi bi-bank2 me-2"></i>2. Tujuan Pembayaran Resmi
                </h2>

                <?php if (! empty($paymentAccounts)): ?>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered align-middle small mb-0 bg-white">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis Akun</th>
                                    <th>No Akun</th>
                                    <th>Atas Nama</th>
                                    <th class="text-center" style="width:74px;">Salin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paymentAccounts as $acc): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark"><?= esc($acc['account_type']) ?></span>
                                            <?php if (! empty($acc['note'])): ?>
                                                <div class="text-muted" style="font-size:0.7rem;"><?= esc($acc['note']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-monospace fw-bold text-primary"><?= esc($acc['account_number']) ?></td>
                                        <td><?= esc($acc['account_holder']) ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 copy-pay-btn"
                                                    data-copy="<?= esc($acc['account_number']) ?>" title="Salin nomor akun">
                                                <i class="bi bi-clipboard"></i> Copy
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if (! empty($paymentBankInfo)): ?>
                    <div class="p-3 rounded-3 bg-light border small mb-3" style="white-space: pre-line;"><?= esc($paymentBankInfo) ?></div>
                <?php endif; ?>

                <?php if (! empty($paymentQrisImage)): ?>
                    <div class="text-center p-3 rounded-3 bg-white border mb-3">
                        <div class="small fw-semibold text-muted mb-2">Scan QRIS Pembayaran</div>
                        <img src="<?= base_url($paymentQrisImage) ?>" alt="QRIS CASNEXAM" class="img-fluid rounded-3 shadow-sm" style="max-height: 260px;">
                    </div>
                <?php endif; ?>

                <div class="small text-muted">
                    <i class="bi bi-info-circle text-primary me-1"></i>
                    Setelah transfer, unggah bukti di tabel <strong>Riwayat Invoice</strong> di bawah ini, lalu klik tombol <strong>Konfirmasi WA</strong> ke Admin (<strong><?= esc($adminWhatsapp) ?></strong>) agar segera disetujui.
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Invoice Saya -->
    <div class="card card-casn p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Invoice Saya</h2>
            <span class="badge bg-light text-dark border"><?= count($orders) ?> transaksi</span>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-4 text-muted small">
                Anda belum memiliki invoice perpanjangan. Silakan pilih paket di atas untuk membuat invoice pertama.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice &amp; Tanggal</th>
                            <th>Paket</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th>Bukti &amp; Catatan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <?php
                            $meta    = SubscriptionOrderModel::statusMeta($ord['status']);
                            $isHi    = $highlightInv !== '' && $highlightInv === $ord['invoice_code'];
                            $waText  = "Halo Admin CASNEXAM, saya konfirmasi pembayaran perpanjangan:\n"
                                . "- Kode Invoice: " . $ord['invoice_code'] . "\n"
                                . "- Akun: @" . ($user['username'] ?? '') . " (" . ($user['full_name'] ?? '') . ")\n"
                                . "- Paket: " . $ord['package_label'] . ((int) $ord['bonus_days'] > 0 ? ' (Bonus +' . (int) $ord['bonus_days'] . ' Hari)' : '') . "\n"
                                . "- Total Bayar: " . SubscriptionPackageModel::formatRupiah((int) $ord['final_amount']) . ($ord['voucher_code'] ? ' [Voucher: ' . $ord['voucher_code'] . ']' : '') . "\n"
                                . "- Kode Hardware: " . ($user['hardware_code'] ?: '-') . "\n"
                                . "Mohon bantuannya untuk verifikasi. Terima kasih.";
                            ?>
                            <tr class="<?= $isHi ? 'table-success' : '' ?>">
                                <td>
                                    <div class="fw-bold font-monospace"><?= esc($ord['invoice_code']) ?></div>
                                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($ord['created_at']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($ord['package_label']) ?></div>
                                    <?php if ((int) $ord['bonus_days'] > 0): ?>
                                        <span class="badge bg-info-subtle text-info-emphasis">+<?= (int) $ord['bonus_days'] ?> Hari Bonus</span>
                                    <?php endif; ?>
                                    <?php if (! empty($ord['voucher_code'])): ?>
                                        <span class="badge bg-primary-subtle text-primary font-monospace"><?= esc($ord['voucher_code']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-success"><?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['final_amount'])) ?></div>
                                    <?php if ((int) $ord['discount_amount'] > 0): ?>
                                        <div class="text-muted text-decoration-line-through" style="font-size:0.73rem;">
                                            <?= esc(SubscriptionPackageModel::formatRupiah((int) $ord['base_price'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= esc($meta['color']) ?> <?= $meta['color'] === 'warning' ? 'text-dark' : '' ?>">
                                        <i class="bi <?= esc($meta['icon']) ?> me-1"></i><?= esc($meta['label']) ?>
                                    </span>
                                    <?php if (! empty($ord['review_note'])): ?>
                                        <div class="text-muted mt-1" style="font-size:0.73rem;">Catatan Admin: <?= esc($ord['review_note']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (! empty($ord['proof_path'])): ?>
                                        <a href="<?= site_url('langganan/bukti/' . $ord['id']) ?>" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2">
                                            <i class="bi bi-image me-1"></i>Lihat Bukti
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Belum diunggah</span>
                                    <?php endif; ?>
                                    <?php if (! empty($ord['proof_note'])): ?>
                                        <div class="text-muted mt-1" style="font-size:0.73rem;"><?= esc($ord['proof_note']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end flex-wrap gap-1">
                                        <?php if (in_array($ord['status'], ['pending', 'rejected', 'waiting_verification'], true)): ?>
                                            <?php if (! empty($gatewayEnabled)): ?>
                                                <form method="post" action="<?= site_url('langganan/bayar-online/' . $ord['id']) ?>" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-primary btn-sm py-0 px-2 fw-semibold">
                                                        <i class="bi bi-credit-card-2-front me-1"></i>Bayar Otomatis
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 open-upload-modal"
                                                    data-bs-toggle="modal" data-bs-target="#uploadProofModal"
                                                    data-order-id="<?= (int) $ord['id'] ?>"
                                                    data-invoice="<?= esc($ord['invoice_code']) ?>">
                                                <i class="bi bi-cloud-upload me-1"></i><?= empty($ord['proof_path']) ? 'Upload Bukti' : 'Ganti Bukti' ?>
                                            </button>
                                            <a href="#" class="btn btn-success btn-sm py-0 px-2 wa-confirm-btn"
                                               target="_blank" rel="noopener noreferrer"
                                               data-wa-text="<?= esc($waText) ?>">
                                                <i class="bi bi-whatsapp me-1"></i>Konfirmasi WA
                                            </a>
                                        <?php endif; ?>
                                        <?php if (in_array($ord['status'], ['pending', 'waiting_verification'], true)): ?>
                                            <form method="post" action="<?= site_url('langganan/batal/' . $ord['id']) ?>" class="d-inline"
                                                  onsubmit="return confirm('Batalkan invoice <?= esc($ord['invoice_code']) ?>?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Batal</button>
                                            </form>
                                        <?php endif; ?>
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

<!-- Modal Upload Bukti Pembayaran -->
<div class="modal fade" id="uploadProofModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="post" action="" id="uploadProofForm" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cloud-upload text-primary me-2"></i>Upload Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        Invoice: <strong class="font-monospace" id="modalUploadInv">-</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">File Bukti Transfer / Screenshot QRIS *</label>
                        <input type="file" name="proof_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                        <div class="form-text">Foto kamera HP (JPG/PNG/WEBP maks 12 MB) otomatis diperiksa keamanannya &amp; dikompresi ke &le; 1280px. PDF maks 4 MB.</div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan / Nama Pengirim (Opsional)</label>
                        <input type="text" name="proof_note" class="form-control form-control-sm" placeholder="Contoh: Transfer via DANA a.n. Siti">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-4">
                        <i class="bi bi-check2-circle me-1"></i>Kirim Bukti Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const waNumber = '<?= esc($waMeNumber) ?>';
    const waIsUsername = <?= ! empty($waIsUsername) ? 'true' : 'false' ?>;
    const waFallback = '<?= esc($waMeFallbackNumber ?? '') ?>';
    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
    const useMobileFallback = Boolean(isMobile && waFallback);

    function buildWaHref(rawText) {
        const enc = encodeURIComponent(rawText);
        if (useMobileFallback) {
            return `https://wa.me/${waFallback}?text=${enc}`;
        }
        if (waIsUsername) {
            return `https://api.whatsapp.com/send/?text=${enc}&username=${encodeURIComponent(waNumber)}&type=username&app_absent=0`;
        }
        return `https://wa.me/${waNumber}?text=${enc}`;
    }

    document.querySelectorAll('.wa-confirm-btn').forEach(btn => {
        btn.href = buildWaHref(btn.dataset.waText || '');
    });

    // Copy payment account number buttons
    document.querySelectorAll('.copy-pay-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const val = btn.dataset.copy || '';
            try {
                await navigator.clipboard.writeText(val);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = val;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            const orig = btn.innerHTML;
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-success');
            btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
            setTimeout(() => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-primary');
                btn.innerHTML = orig;
            }, 1600);
        });
    });

    // Modal upload proof wiring
    const uploadBase = '<?= site_url('langganan/upload-bukti') ?>/';
    document.querySelectorAll('.open-upload-modal').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('uploadProofForm').action = uploadBase + btn.dataset.orderId;
            document.getElementById('modalUploadInv').textContent = btn.dataset.invoice;
        });
    });

    // Live price summary + AJAX voucher check
    const fmtRp = (n) => 'Rp ' + Math.max(0, Number(n) || 0).toLocaleString('id-ID');
    const csrfName = '<?= esc($csrfName) ?>';
    let csrfHash = '<?= esc($csrfHash) ?>';
    const checkUrl = '<?= site_url('langganan/cek-voucher') ?>';

    let appliedDiscount = 0;
    let appliedBonusDays = 0;

    function getSelectedPkg() {
        const checked = document.querySelector('.billing-pkg-radio:checked');
        return {
            key: checked?.value || '',
            price: Number(checked?.dataset.price || 0),
            days: Number(checked?.dataset.days || 0),
            label: checked?.dataset.label || '-',
        };
    }

    function renderSummary() {
        const pkg = getSelectedPkg();
        document.getElementById('summaryPkgLabel').textContent = pkg.label;
        document.getElementById('summaryBasePrice').textContent = fmtRp(pkg.price);

        const discRow = document.getElementById('summaryDiscRow');
        const bonusRow = document.getElementById('summaryBonusRow');
        if (appliedDiscount > 0) {
            discRow.classList.remove('d-none');
            document.getElementById('summaryDiscVal').textContent = '- ' + fmtRp(appliedDiscount);
        } else {
            discRow.classList.add('d-none');
        }
        if (appliedBonusDays > 0) {
            bonusRow.classList.remove('d-none');
            document.getElementById('summaryBonusVal').textContent = `+${appliedBonusDays} Hari`;
        } else {
            bonusRow.classList.add('d-none');
        }
        document.getElementById('summaryFinalPrice').textContent = fmtRp(Math.max(0, pkg.price - appliedDiscount));
    }

    async function checkVoucherNow() {
        const code = (document.getElementById('voucherCodeInput')?.value || '').trim();
        const fb = document.getElementById('voucherFeedback');
        if (!code) {
            appliedDiscount = 0;
            appliedBonusDays = 0;
            fb.innerHTML = '';
            renderSummary();
            return;
        }
        const pkg = getSelectedPkg();
        fb.innerHTML = '<span class="text-muted">Memeriksa voucher...</span>';
        try {
            const body = new URLSearchParams();
            body.append(csrfName, csrfHash);
            body.append('package_key', pkg.key);
            body.append('voucher_code', code);

            const res = await fetch(checkUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfHash,
                },
                body: body.toString(),
            });
            const data = await res.json();
            if (data && data.csrf_hash) {
                csrfHash = data.csrf_hash;
                document.querySelectorAll(`input[name="${csrfName}"]`).forEach(el => { el.value = csrfHash; });
            }
            const escBillHtml = (s) => { const el = document.createElement('div'); el.textContent = String(s ?? ''); return el.innerHTML; };
            if (res.ok && data && data.valid) {
                appliedDiscount = Number(data.discount_amount || 0);
                appliedBonusDays = Number(data.bonus_days || 0);
                fb.innerHTML = `<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Voucher <code>${escBillHtml(data.voucher_code || code)}</code> valid: ${escBillHtml(data.benefit_label)}!</span>`;
            } else {
                appliedDiscount = 0;
                appliedBonusDays = 0;
                fb.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>${escBillHtml((data && (data.error || data.message)) || 'Voucher tidak valid.')}</span>`;
            }
        } catch (err) {
            appliedDiscount = 0;
            appliedBonusDays = 0;
            fb.innerHTML = '<span class="text-danger">Gagal memeriksa voucher.</span>';
        }
        renderSummary();
    }

    document.getElementById('applyVoucherBtn')?.addEventListener('click', checkVoucherNow);
    document.getElementById('voucherCodeInput')?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            checkVoucherNow();
        }
    });
    document.querySelectorAll('.billing-pkg-radio').forEach(r => r.addEventListener('change', () => {
        const code = (document.getElementById('voucherCodeInput')?.value || '').trim();
        if (code) {
            checkVoucherNow();
        } else {
            appliedDiscount = 0;
            appliedBonusDays = 0;
            renderSummary();
        }
    }));

    renderSummary();
})();
</script>
<?= $this->endSection() ?>

