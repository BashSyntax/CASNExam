<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\NotificationService;
use App\Libraries\SecureUploadHandler;
use App\Models\PaymentAccountModel;
use App\Models\ReferralRewardModel;
use App\Models\SettingModel;
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;
use App\Models\UserModel;
use App\Models\VoucherModel;
use App\Models\VoucherPayoutModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AdminBilling extends BaseController
{
    public function index(): string
    {
        $orderModel   = new SubscriptionOrderModel();
        $pkgModel     = new SubscriptionPackageModel();
        $voucherModel = new VoucherModel();
        $settingModel = new SettingModel();

        $statusFilter = (string) $this->request->getGet('status');
        $q            = trim((string) $this->request->getGet('q'));
        $activeTab    = (string) ($this->request->getGet('tab') ?: 'orders');

        $orders          = $orderModel->getFilteredWithUser(['status' => $statusFilter, 'q' => $q], 150);
        $stats           = $orderModel->getRevenueStats();
        $packages        = $pkgModel->getAllOrdered();
        $vouchers        = $voucherModel->getAllWithOwnerAndStats();
        $paymentAccounts = (new PaymentAccountModel())->getAllOrdered();
        $storageStats    = [
            'proofs' => SecureUploadHandler::getDirectoryStats(WRITEPATH . 'uploads/payment_proofs'),
            'qris'   => SecureUploadHandler::getDirectoryStats(FCPATH . 'uploads/qris'),
        ];

        return view('admin_billing/index', [
            'title'            => 'Keuangan, Invoice, Paket & Voucher — Admin CASNEXAM',
            'activeNav'        => 'admin_billing',
            'activeTab'        => $activeTab,
            'orders'           => $orders,
            'stats'            => $stats,
            'packages'         => $packages,
            'vouchers'         => $vouchers,
            'paymentAccounts'  => $paymentAccounts,
            'storageStats'     => $storageStats,
            'filters'          => ['status' => $statusFilter, 'q' => $q],
            'paymentBankInfo'  => $settingModel->getPaymentBankInfo(),
            'paymentQrisImage' => $settingModel->getPaymentQrisImage(),
            'adminWhatsapp'    => $settingModel->getAdminWhatsapp(),
            'referralRule'     => ReferralRewardModel::getRuleConfig(),
            'referralSummary'  => ReferralRewardModel::getGlobalSummary(),
        ]);
    }

    public function approveOrder(int $id): RedirectResponse
    {
        $orderModel = new SubscriptionOrderModel();
        $userModel  = new UserModel();
        $order      = $orderModel->find($id);

        if (! $order) {
            return redirect()->to('/admin/keuangan')->with('error', 'Invoice tidak ditemukan.');
        }

        if ($order['status'] === 'approved') {
            return redirect()->to('/admin/keuangan')->with('info', 'Invoice ' . $order['invoice_code'] . ' sudah disetujui sebelumnya.');
        }

        $user = $userModel->find((int) $order['user_id']);
        if (! $user) {
            return redirect()->to('/admin/keuangan')->with('error', 'Akun pemilik invoice tidak ditemukan.');
        }

        $adminId = (int) session()->get('user_id');
        $note    = mb_substr(trim((string) $this->request->getPost('review_note')), 0, 240);
        $now     = date('Y-m-d H:i:s');

        $ext = SubscriptionOrderModel::applyExtensionToUser(
            $userModel,
            $user,
            (int) $order['days'],
            (int) ($order['bonus_days'] ?? 0)
        );

        $orderModel->update($id, [
            'status'         => 'approved',
            'reviewed_by'    => $adminId,
            'review_note'    => $note !== '' ? $note : 'Pembayaran diverifikasi & disetujui Admin',
            'paid_at'        => $now,
            'reviewed_at'    => $now,
            'new_expires_at' => $ext['new_expires_at'],
        ]);

        if (! empty($order['voucher_code'])) {
            (new VoucherModel())->incrementUsage((string) $order['voucher_code']);
        }

        // Grant referral bonus to referrer every N qualified referrals (default: 3 orang = +1 hari)
        $refBonusMsg = '';
        $refReward   = ReferralRewardModel::grantRewardForApprovedOrder($user, $id);
        if ($refReward) {
            if (! empty($refReward['credited'])) {
                $refBonusMsg = ' (+bonus referral ' . $refReward['bonus_days'] . ' hari cair ke @' . $refReward['referrer']['username'] . ' — ' . $refReward['total_qualified'] . ' referral valid)';
            } else {
                $prog = $refReward['total_qualified'] % max(1, (int) $refReward['required_count']);
                $refBonusMsg = ' (progres referral @' . $refReward['referrer']['username'] . ': ' . $prog . '/' . $refReward['required_count'] . ' orang)';
            }
        }

        // Trigger automated WhatsApp / Email notification if configured
        (new NotificationService())->notifyInvoiceApproved($user, $order, $ext['label']);

        ActivityLogger::record(
            'admin_approve_order',
            'admin_billing',
            sprintf(
                'Menyetujui pembayaran invoice %s akun @%s (%s, %s) → Masa aktif: %s%s',
                $order['invoice_code'],
                $user['username'],
                $order['package_label'],
                SubscriptionPackageModel::formatRupiah((int) $order['final_amount']),
                $ext['label'],
                $refBonusMsg
            ),
            [
                'invoice_code'   => $order['invoice_code'],
                'final_amount'   => (int) $order['final_amount'],
                'new_expires_at' => $ext['new_expires_at'],
            ],
            'subscription_order',
            $id
        );

        return redirect()->to('/admin/keuangan')->with(
            'success',
            'Invoice ' . $order['invoice_code'] . ' disetujui! Masa aktif @' . $user['username'] . ' kini ' . $ext['label'] . $refBonusMsg . '.'
        );
    }

    public function rejectOrder(int $id): RedirectResponse
    {
        $orderModel = new SubscriptionOrderModel();
        $userModel  = new UserModel();
        $order      = $orderModel->find($id);

        if (! $order) {
            return redirect()->to('/admin/keuangan')->with('error', 'Invoice tidak ditemukan.');
        }

        if ($order['status'] === 'approved') {
            return redirect()->to('/admin/keuangan')->with('error', 'Invoice yang sudah disetujui tidak dapat ditolak.');
        }

        $user    = $userModel->find((int) $order['user_id']);
        $adminId = (int) session()->get('user_id');
        $note    = mb_substr(trim((string) $this->request->getPost('review_note')) ?: 'Bukti pembayaran tidak sesuai / belum masuk.', 0, 240);

        $orderModel->update($id, [
            'status'      => 'rejected',
            'reviewed_by' => $adminId,
            'review_note' => $note,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'admin_reject_order',
            'admin_billing',
            sprintf(
                'Menolak invoice %s akun @%s (Alasan: %s)',
                $order['invoice_code'],
                $user['username'] ?? ('#' . $order['user_id']),
                $note
            ),
            ['invoice_code' => $order['invoice_code'], 'note' => $note],
            'subscription_order',
            $id
        );

        return redirect()->to('/admin/keuangan')->with('info', 'Invoice ' . $order['invoice_code'] . ' telah ditolak.');
    }

    public function exportCsv(): ResponseInterface
    {
        $orderModel = new SubscriptionOrderModel();
        $status     = (string) $this->request->getGet('status');
        $rows       = $orderModel->getFilteredWithUser(['status' => $status], 2000);

        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, [
            'Invoice',
            'Tanggal Buat',
            'Username',
            'Nama Lengkap',
            'Paket',
            'Durasi (Hari, 0=Unlimited)',
            'Bonus Hari',
            'Harga Dasar',
            'Diskon',
            'Total Bayar',
            'Voucher',
            'Metode',
            'Status',
            'Tanggal Lunas',
            'Catatan Admin',
        ]);

        foreach ($rows as $r) {
            fputcsv($fh, [
                $r['invoice_code'],
                $r['created_at'],
                $r['username'] ?? '',
                $r['full_name'] ?? '',
                $r['package_label'],
                $r['days'],
                $r['bonus_days'],
                $r['base_price'],
                $r['discount_amount'],
                $r['final_amount'],
                $r['voucher_code'] ?? '',
                $r['payment_method'],
                $r['status'],
                $r['paid_at'] ?? '',
                $r['review_note'] ?? '',
            ]);
        }

        rewind($fh);
        $csv = (string) stream_get_contents($fh);
        fclose($fh);

        $filename = 'rekap_transaksi_casnexam_' . date('Ymd_His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody("\xEF\xBB\xBF" . $csv);
    }

    public function storePackage(): RedirectResponse
    {
        $pkgModel = new SubscriptionPackageModel();
        $label    = trim((string) $this->request->getPost('label'));
        $rawKey   = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $this->request->getPost('package_key')) ?? '');
        $days     = max(0, (int) $this->request->getPost('days'));
        $price    = max(0, (int) $this->request->getPost('price'));
        $badge    = mb_substr(trim((string) $this->request->getPost('badge')) ?: 'Paket', 0, 40);
        $color    = (string) $this->request->getPost('color');
        $desc     = mb_substr(trim((string) $this->request->getPost('description')), 0, 250);
        $sort     = max(0, (int) $this->request->getPost('sort_order'));

        if ($label === '' || $rawKey === '') {
            return redirect()->to('/admin/keuangan?tab=packages')->with('error', 'Kode paket dan nama paket wajib diisi.');
        }

        if (! in_array($color, ['primary', 'secondary', 'success', 'info', 'warning', 'danger', 'dark'], true)) {
            $color = 'primary';
        }

        if ($pkgModel->findByKey($rawKey)) {
            return redirect()->to('/admin/keuangan?tab=packages')->with('error', 'Kode paket "' . $rawKey . '" sudah digunakan.');
        }

        $pkgModel->insert([
            'package_key' => $rawKey,
            'label'       => mb_substr($label, 0, 80),
            'days'        => $days,
            'price'       => $price,
            'badge'       => $badge,
            'color'       => $color,
            'description' => $desc !== '' ? $desc : null,
            'sort_order'  => $sort,
            'is_active'   => 1,
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            'Menambah paket perpanjangan baru: ' . $label . ' (' . SubscriptionPackageModel::formatRupiah($price) . ')',
            ['package_key' => $rawKey, 'days' => $days, 'price' => $price]
        );

        return redirect()->to('/admin/keuangan?tab=packages')->with('success', 'Paket "' . $label . '" berhasil ditambahkan.');
    }

    public function updatePackage(int $id): RedirectResponse
    {
        $pkgModel = new SubscriptionPackageModel();
        $existing = $pkgModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/keuangan?tab=packages')->with('error', 'Paket tidak ditemukan.');
        }

        $label    = trim((string) $this->request->getPost('label')) ?: $existing['label'];
        $days     = max(0, (int) $this->request->getPost('days'));
        $price    = max(0, (int) $this->request->getPost('price'));
        $badge    = mb_substr(trim((string) $this->request->getPost('badge')) ?: $existing['badge'], 0, 40);
        $color    = (string) $this->request->getPost('color');
        $desc     = mb_substr(trim((string) $this->request->getPost('description')), 0, 250);
        $sort     = max(0, (int) $this->request->getPost('sort_order'));
        $isActive = $this->request->getPost('is_active') === '1' ? 1 : 0;

        if (! in_array($color, ['primary', 'secondary', 'success', 'info', 'warning', 'danger', 'dark'], true)) {
            $color = $existing['color'];
        }

        $pkgModel->update($id, [
            'label'       => mb_substr($label, 0, 80),
            'days'        => $days,
            'price'       => $price,
            'badge'       => $badge,
            'color'       => $color,
            'description' => $desc !== '' ? $desc : null,
            'sort_order'  => $sort,
            'is_active'   => $isActive,
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            'Memperbarui paket "' . $label . '" (' . SubscriptionPackageModel::formatRupiah($price) . ', ' . ($days === 0 ? 'Unlimited' : $days . ' Hari') . ')',
            ['package_id' => $id, 'price' => $price, 'days' => $days, 'is_active' => $isActive]
        );

        return redirect()->to('/admin/keuangan?tab=packages')->with('success', 'Paket "' . $label . '" berhasil diperbarui.');
    }

    public function deletePackage(int $id): RedirectResponse
    {
        $pkgModel = new SubscriptionPackageModel();
        $existing = $pkgModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/keuangan?tab=packages')->with('error', 'Paket tidak ditemukan.');
        }

        if ($pkgModel->countAllResults() <= 1) {
            return redirect()->to('/admin/keuangan?tab=packages')->with('error', 'Minimal harus tersisa 1 paket perpanjangan.');
        }

        $pkgModel->delete($id);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            'Menghapus paket perpanjangan: ' . $existing['label'] . ' (' . $existing['package_key'] . ')'
        );

        return redirect()->to('/admin/keuangan?tab=packages')->with('success', 'Paket "' . $existing['label'] . '" dihapus.');
    }

    public function storeVoucher(): RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $code         = strtoupper(preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) $this->request->getPost('code'))) ?? '');
        $desc         = mb_substr(trim((string) $this->request->getPost('description')), 0, 250);
        $type         = (string) $this->request->getPost('discount_type');
        $value        = max(1, (int) $this->request->getPost('discount_value'));
        $maxUsesRaw   = trim((string) $this->request->getPost('max_uses'));
        $expiresRaw   = trim((string) $this->request->getPost('expires_at'));

        if (strlen($code) < 3) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Kode voucher minimal 3 karakter (huruf/angka).');
        }

        if (! in_array($type, ['percent', 'fixed', 'bonus_days'], true)) {
            $type = 'percent';
        }
        if ($type === 'percent') {
            $value = min(100, $value);
        }

        if ($voucherModel->findByCode($code)) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Kode voucher "' . $code . '" sudah ada.');
        }

        $maxUses   = $maxUsesRaw !== '' ? max(1, (int) $maxUsesRaw) : null;
        $expiresAt = null;
        if ($expiresRaw !== '') {
            $expiresAt = preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiresRaw)
                ? $expiresRaw . ' 23:59:59'
                : (strtotime($expiresRaw) ? date('Y-m-d H:i:s', strtotime($expiresRaw)) : null);
        }

        $ownerUserIdRaw    = trim((string) $this->request->getPost('owner_user_id'));
        $ownerUserId       = null;
        $ownerUsername     = null;
        $commissionPercent = 0.00;
        if ($ownerUserIdRaw !== '' && ctype_digit($ownerUserIdRaw)) {
            $ownerUser = (new UserModel())->select('id, username')->find((int) $ownerUserIdRaw);
            if ($ownerUser) {
                $ownerUserId       = (int) $ownerUser['id'];
                $ownerUsername     = (string) $ownerUser['username'];
                $commRaw           = str_replace(',', '.', trim((string) $this->request->getPost('commission_percent')));
                $commissionPercent = round(min(100, max(0, (float) $commRaw)), 2);
            }
        }

        $voucherModel->insert([
            'code'               => $code,
            'description'        => $desc !== '' ? $desc : null,
            'discount_type'      => $type,
            'discount_value'     => $value,
            'max_uses'           => $maxUses,
            'used_count'         => 0,
            'expires_at'         => $expiresAt,
            'is_active'          => 1,
            'owner_user_id'      => $ownerUserId,
            'commission_percent' => $commissionPercent,
            'created_by'         => (int) session()->get('user_id'),
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf(
                'Membuat kode voucher baru: %s (%s)%s',
                $code,
                VoucherModel::formatBenefit(['discount_type' => $type, 'discount_value' => $value]),
                $ownerUsername ? ' — Mitra @' . $ownerUsername . ' (Komisi ' . $commissionPercent . '%)' : ''
            ),
            [
                'code'               => $code,
                'type'               => $type,
                'value'              => $value,
                'owner_user_id'      => $ownerUserId,
                'commission_percent' => $commissionPercent,
            ]
        );

        return redirect()->to('/admin/keuangan?tab=vouchers')->with('success', 'Kode voucher "' . $code . '" berhasil dibuat.');
    }

    public function updateVoucher(int $id): RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $existing     = $voucherModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Voucher tidak ditemukan.');
        }

        $desc       = mb_substr(trim((string) $this->request->getPost('description')), 0, 250);
        $type       = (string) $this->request->getPost('discount_type');
        $value      = max(1, (int) $this->request->getPost('discount_value'));
        $maxUsesRaw = trim((string) $this->request->getPost('max_uses'));
        $expiresRaw = trim((string) $this->request->getPost('expires_at'));

        if (! in_array($type, ['percent', 'fixed', 'bonus_days'], true)) {
            $type = (string) ($existing['discount_type'] ?? 'percent');
        }
        if ($type === 'percent') {
            $value = min(100, $value);
        }

        $maxUses   = $maxUsesRaw !== '' ? max(1, (int) $maxUsesRaw) : null;
        $expiresAt = null;
        if ($expiresRaw !== '') {
            $expiresAt = preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiresRaw)
                ? $expiresRaw . ' 23:59:59'
                : (strtotime($expiresRaw) ? date('Y-m-d H:i:s', strtotime($expiresRaw)) : null);
        }

        $ownerUserIdRaw    = trim((string) $this->request->getPost('owner_user_id'));
        $ownerUserId       = null;
        $ownerUsername     = null;
        $commissionPercent = 0.00;
        if ($ownerUserIdRaw !== '' && ctype_digit($ownerUserIdRaw)) {
            $ownerUser = (new UserModel())->select('id, username')->find((int) $ownerUserIdRaw);
            if ($ownerUser) {
                $ownerUserId       = (int) $ownerUser['id'];
                $ownerUsername     = (string) $ownerUser['username'];
                $commRaw           = str_replace(',', '.', trim((string) $this->request->getPost('commission_percent')));
                $commissionPercent = round(min(100, max(0, (float) $commRaw)), 2);
            }
        }

        $voucherModel->update($id, [
            'description'        => $desc !== '' ? $desc : null,
            'discount_type'      => $type,
            'discount_value'     => $value,
            'max_uses'           => $maxUses,
            'expires_at'         => $expiresAt,
            'owner_user_id'      => $ownerUserId,
            'commission_percent' => $commissionPercent,
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf(
                'Mengubah voucher %s (%s | Kuota: %s | Berlaku: %s%s)',
                $existing['code'],
                VoucherModel::formatBenefit(['discount_type' => $type, 'discount_value' => $value]),
                $maxUses !== null ? (string) $maxUses : 'Tak terbatas',
                $expiresAt ? substr($expiresAt, 0, 10) : 'Tanpa batas',
                $ownerUsername ? ' | Mitra @' . $ownerUsername . ' ' . $commissionPercent . '%' : ' | Umum'
            ),
            [
                'voucher_id'         => $id,
                'code'               => $existing['code'],
                'discount_type'      => $type,
                'discount_value'     => $value,
                'max_uses'           => $maxUses,
                'expires_at'         => $expiresAt,
                'owner_user_id'      => $ownerUserId,
                'commission_percent' => $commissionPercent,
            ]
        );

        return redirect()->to('/admin/keuangan?tab=vouchers')->with('success', 'Voucher "' . $existing['code'] . '" berhasil diperbarui.');
    }

    public function voucherReport(int $id): string|RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $voucher      = $voucherModel
            ->select('vouchers.*, u.username AS owner_username, u.full_name AS owner_full_name, u.phone_number AS owner_phone')
            ->join('users AS u', 'u.id = vouchers.owner_user_id', 'left')
            ->where('vouchers.id', $id)
            ->first();

        if (! $voucher) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Voucher tidak ditemukan.');
        }

        $report      = $voucherModel->buildUsageReportForVouchers([$voucher]);
        $payoutModel = new VoucherPayoutModel();
        $payouts     = $payoutModel->getByVoucherId($id);
        $totalPaid   = $payoutModel->getTotalPaidForVoucher($id);
        $unpaid      = max(0, ((int) $report['summary']['commission_amount']) - $totalPaid);

        return view('admin_billing/voucher_report', [
            'title'         => 'Laporan Pemakaian Voucher ' . $voucher['code'] . ' — Admin CASNEXAM',
            'activeNav'     => 'admin_billing',
            'voucher'       => $voucher,
            'orders'        => $report['orders'],
            'summary'       => $report['summary'],
            'payouts'       => $payouts,
            'totalPaid'     => $totalPaid,
            'unpaidBalance' => $unpaid,
        ]);
    }

    public function storeVoucherPayout(int $voucherId): RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $voucher      = $voucherModel->find($voucherId);
        if (! $voucher || empty($voucher['owner_user_id'])) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Voucher tidak ditemukan atau tidak dikaitkan ke akun mitra.');
        }

        $amount  = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->request->getPost('amount')));
        $channel = mb_substr(trim((string) $this->request->getPost('payment_channel')), 0, 80);
        $note    = mb_substr(trim((string) $this->request->getPost('note')), 0, 250);
        $paidRaw = trim((string) $this->request->getPost('paid_at'));
        $paidAt  = $paidRaw !== '' && strtotime($paidRaw) ? date('Y-m-d H:i:s', strtotime($paidRaw)) : date('Y-m-d H:i:s');

        if ($amount <= 0) {
            return redirect()->to('/admin/keuangan/voucher/report/' . $voucherId)->with('error', 'Nominal pencairan komisi harus lebih dari Rp 0.');
        }

        (new VoucherPayoutModel())->insert([
            'voucher_id'      => $voucherId,
            'owner_user_id'   => (int) $voucher['owner_user_id'],
            'amount'          => $amount,
            'payment_channel' => $channel !== '' ? $channel : 'Transfer Bank/E-Wallet',
            'note'            => $note !== '' ? $note : null,
            'paid_at'         => $paidAt,
            'created_by'      => (int) session()->get('user_id'),
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf(
                'Mencatat pencairan komisi voucher %s sebesar %s (%s)',
                $voucher['code'],
                SubscriptionPackageModel::formatRupiah($amount),
                $channel !== '' ? $channel : 'Transfer'
            ),
            ['voucher_id' => $voucherId, 'owner_user_id' => (int) $voucher['owner_user_id'], 'amount' => $amount]
        );

        return redirect()->to('/admin/keuangan/voucher/report/' . $voucherId)->with(
            'success',
            'Pencairan komisi sebesar ' . SubscriptionPackageModel::formatRupiah($amount) . ' berhasil dicatat!'
        );
    }

    public function deleteVoucherPayout(int $payoutId): RedirectResponse
    {
        $payoutModel = new VoucherPayoutModel();
        $payout      = $payoutModel->find($payoutId);
        if (! $payout) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Data pencairan tidak ditemukan.');
        }

        $voucherId = (int) $payout['voucher_id'];
        $payoutModel->delete($payoutId);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            'Menghapus catatan pencairan komisi #' . $payoutId . ' (' . SubscriptionPackageModel::formatRupiah((int) $payout['amount']) . ')'
        );

        return redirect()->to('/admin/keuangan/voucher/report/' . $voucherId)->with('success', 'Catatan pencairan komisi dihapus.');
    }

    /**
     * AJAX live user search (minimum 3 characters) for Select2-style Partner Voucher picker.
     */
    public function searchUsers(): ResponseInterface
    {
        $q = trim((string) $this->request->getGet('q'));
        if (mb_strlen($q) < 3) {
            return $this->response->setJSON(['results' => []]);
        }

        $rows = (new UserModel())
            ->select('id, username, full_name, email, role')
            ->groupStart()
                ->like('username', $q)
                ->orLike('full_name', $q)
                ->orLike('email', $q)
            ->groupEnd()
            ->orderBy('username', 'ASC')
            ->findAll(15);

        $results = array_map(static fn (array $u): array => [
            'id'        => (int) $u['id'],
            'username'  => (string) $u['username'],
            'full_name' => (string) $u['full_name'],
            'email'     => (string) ($u['email'] ?? ''),
            'role'      => (string) ($u['role'] ?? 'peserta'),
            'label'     => '@' . $u['username'] . ' — ' . $u['full_name'],
        ], $rows);

        return $this->response->setJSON(['results' => $results]);
    }

    public function toggleVoucher(int $id): RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $v            = $voucherModel->find($id);
        if (! $v) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Voucher tidak ditemukan.');
        }

        $newState = (int) $v['is_active'] === 1 ? 0 : 1;
        $voucherModel->update($id, ['is_active' => $newState]);

        return redirect()->to('/admin/keuangan?tab=vouchers')->with(
            'success',
            'Voucher "' . $v['code'] . '" sekarang ' . ($newState === 1 ? 'AKTIF' : 'NONAKTIF') . '.'
        );
    }

    public function deleteVoucher(int $id): RedirectResponse
    {
        $voucherModel = new VoucherModel();
        $v            = $voucherModel->find($id);
        if (! $v) {
            return redirect()->to('/admin/keuangan?tab=vouchers')->with('error', 'Voucher tidak ditemukan.');
        }

        $voucherModel->delete($id);
        ActivityLogger::record('admin_manage_billing', 'admin_billing', 'Menghapus voucher ' . $v['code']);

        return redirect()->to('/admin/keuangan?tab=vouchers')->with('success', 'Voucher "' . $v['code'] . '" dihapus.');
    }

    public function updatePaymentInfo(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $bankInfo = trim((string) $this->request->getPost('payment_bank_info'));
        $settingModel->setValue('payment_bank_info', $bankInfo, $adminId);

        // Option to clear existing QRIS
        if ($this->request->getPost('remove_qris') === '1') {
            $oldQris = $settingModel->getPaymentQrisImage();
            if ($oldQris !== '' && is_file(FCPATH . ltrim($oldQris, '/'))) {
                @unlink(FCPATH . ltrim($oldQris, '/'));
            }
            $settingModel->setValue('payment_qris_image', '', $adminId);
        }

        // Optional QRIS image upload (validated, resized <= 1000px & re-encoded securely)
        $qrisFile = $this->request->getFile('qris_image');
        if ($qrisFile && $qrisFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $upload = SecureUploadHandler::processQrisImage($qrisFile);
            if (! $upload['ok']) {
                return redirect()->to('/admin/keuangan?tab=payment')->with('error', $upload['error']);
            }

            $oldQris = $settingModel->getPaymentQrisImage();
            if ($oldQris !== '' && is_file(FCPATH . ltrim($oldQris, '/'))) {
                @unlink(FCPATH . ltrim($oldQris, '/'));
            }
            $settingModel->setValue('payment_qris_image', (string) $upload['path'], $adminId);
        }

        ActivityLogger::record('admin_manage_billing', 'admin_billing', 'Memperbarui info rekening bank & QRIS pembayaran');

        return redirect()->to('/admin/keuangan?tab=payment')->with('success', 'Informasi catatan pembayaran & QRIS berhasil disimpan.');
    }

    public function storePaymentAccount(): RedirectResponse
    {
        $accModel = new PaymentAccountModel();
        $type     = mb_substr(trim((string) $this->request->getPost('account_type')), 0, 60);
        $number   = mb_substr(trim((string) $this->request->getPost('account_number')), 0, 60);
        $holder   = mb_substr(trim((string) $this->request->getPost('account_holder')), 0, 120);
        $note     = mb_substr(trim((string) $this->request->getPost('note')), 0, 250);
        $sort     = max(0, (int) $this->request->getPost('sort_order'));

        if ($type === '' || $number === '' || $holder === '') {
            return redirect()->to('/admin/keuangan?tab=payment')->with('error', 'Jenis akun, nomor akun, dan atas nama wajib diisi.');
        }

        $accModel->insert([
            'account_type'   => $type,
            'account_number' => $number,
            'account_holder' => $holder,
            'note'           => $note !== '' ? $note : null,
            'sort_order'     => $sort,
            'is_active'      => 1,
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf('Menambah tujuan pembayaran baru: %s (%s a.n. %s)', $type, $number, $holder),
            ['account_type' => $type, 'account_number' => $number, 'account_holder' => $holder]
        );

        return redirect()->to('/admin/keuangan?tab=payment')->with('success', 'Nomor pembayaran "' . $type . '" berhasil ditambahkan.');
    }

    public function updatePaymentAccount(int $id): RedirectResponse
    {
        $accModel = new PaymentAccountModel();
        $existing = $accModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/keuangan?tab=payment')->with('error', 'Data nomor pembayaran tidak ditemukan.');
        }

        $type     = mb_substr(trim((string) $this->request->getPost('account_type')), 0, 60);
        $number   = mb_substr(trim((string) $this->request->getPost('account_number')), 0, 60);
        $holder   = mb_substr(trim((string) $this->request->getPost('account_holder')), 0, 120);
        $note     = mb_substr(trim((string) $this->request->getPost('note')), 0, 250);
        $sort     = max(0, (int) $this->request->getPost('sort_order'));
        $isActive = $this->request->getPost('is_active') === '1' ? 1 : 0;

        if ($type === '' || $number === '' || $holder === '') {
            return redirect()->to('/admin/keuangan?tab=payment')->with('error', 'Jenis akun, nomor akun, dan atas nama wajib diisi.');
        }

        $accModel->update($id, [
            'account_type'   => $type,
            'account_number' => $number,
            'account_holder' => $holder,
            'note'           => $note !== '' ? $note : null,
            'sort_order'     => $sort,
            'is_active'      => $isActive,
        ]);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf('Memperbarui tujuan pembayaran: %s (%s a.n. %s)', $type, $number, $holder),
            ['id' => $id, 'account_type' => $type, 'account_number' => $number, 'is_active' => $isActive]
        );

        return redirect()->to('/admin/keuangan?tab=payment')->with('success', 'Nomor pembayaran "' . $type . '" berhasil diperbarui.');
    }

    public function deletePaymentAccount(int $id): RedirectResponse
    {
        $accModel = new PaymentAccountModel();
        $existing = $accModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/keuangan?tab=payment')->with('error', 'Data nomor pembayaran tidak ditemukan.');
        }

        $accModel->delete($id);

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf('Menghapus tujuan pembayaran: %s (%s)', $existing['account_type'], $existing['account_number'])
        );

        return redirect()->to('/admin/keuangan?tab=payment')->with('success', 'Nomor pembayaran "' . $existing['account_type'] . '" telah dihapus.');
    }

    public function deleteOrder(int $id): RedirectResponse
    {
        $orderModel = new SubscriptionOrderModel();
        $order      = $orderModel->find($id);
        if (! $order) {
            return redirect()->to('/admin/keuangan')->with('error', 'Invoice tidak ditemukan.');
        }

        $deletedFile = SecureUploadHandler::deleteProofFile($order['proof_path'] ?? null);
        $orderModel->delete($id);

        ActivityLogger::record(
            'admin_reset_billing',
            'admin_billing',
            sprintf(
                'Menghapus invoice %s%s',
                $order['invoice_code'],
                $deletedFile ? ' beserta gambar bukti pembayarannya' : ''
            ),
            ['invoice_code' => $order['invoice_code'], 'deleted_proof' => $deletedFile],
            'subscription_order',
            $id
        );

        return redirect()->to('/admin/keuangan')->with(
            'success',
            'Invoice ' . $order['invoice_code'] . ($deletedFile ? ' beserta file bukti pembayarannya' : '') . ' berhasil dihapus.'
        );
    }

    public function resetTransactions(): RedirectResponse
    {
        $confirm = strtoupper(trim((string) $this->request->getPost('confirm_text')));
        if ($confirm !== 'RESET') {
            return redirect()->to('/admin/keuangan')->with('error', 'Konfirmasi gagal. Ketik kata "RESET" untuk menjalankan reset transaksi.');
        }

        $resetOrders   = $this->request->getPost('reset_orders') === '1';
        $resetVouchers = $this->request->getPost('reset_vouchers') === '1';
        $purgeImages   = $this->request->getPost('purge_proof_images') === '1';
        $resetQris     = $this->request->getPost('reset_qris') === '1';

        if (! $resetOrders && ! $resetVouchers && ! $purgeImages && ! $resetQris) {
            return redirect()->to('/admin/keuangan')->with('error', 'Pilih minimal satu item yang ingin direset.');
        }

        $db           = \Config\Database::connect();
        $summaryParts = [];
        $deletedCount = 0;
        $freedBytes   = 0;

        if ($resetOrders) {
            $orderCount = (int) $db->table('subscription_orders')->countAllResults();
            $db->table('subscription_orders')->where('id >=', 0)->delete();
            $summaryParts[] = $orderCount . ' data transaksi pembayaran dihapus';
            // Also purge all proof images when all orders are reset
            $purgeImages = true;
        }

        if ($purgeImages) {
            if ($resetOrders) {
                $purged        = SecureUploadHandler::purgeDirectory(WRITEPATH . 'uploads/payment_proofs');
                $deletedCount += $purged['deleted_files'];
                $freedBytes   += $purged['freed_bytes'];
            } else {
                // Only delete orphan proof images not referenced by any remaining order
                $usedFiles = [];
                foreach ($db->table('subscription_orders')->select('proof_path')->where('proof_path IS NOT NULL')->get()->getResultArray() as $row) {
                    if (! empty($row['proof_path'])) {
                        $usedFiles[basename((string) $row['proof_path'])] = true;
                    }
                }
                $dir   = WRITEPATH . 'uploads/payment_proofs';
                $items = is_dir($dir) ? (@scandir($dir) ?: []) : [];
                foreach ($items as $item) {
                    if ($item === '.' || $item === '..' || $item === '.htaccess' || $item === 'index.html' || $item === '.gitkeep') {
                        continue;
                    }
                    if (! isset($usedFiles[$item])) {
                        $full = $dir . '/' . $item;
                        if (is_file($full)) {
                            $sz = (int) @filesize($full);
                            if (@unlink($full)) {
                                $deletedCount++;
                                $freedBytes += $sz;
                            }
                        }
                    }
                }
            }
            $summaryParts[] = $deletedCount . ' file bukti bayar dihapus (' . SecureUploadHandler::formatBytes($freedBytes) . ')';
        }

        if ($resetVouchers) {
            $db->table('vouchers')->where('id >=', 0)->update([
                'used_count' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $summaryParts[] = 'kuota terpakai seluruh voucher direset ke 0';
        }

        if ($resetQris) {
            $qrisPurge = SecureUploadHandler::purgeDirectory(FCPATH . 'uploads/qris');
            (new SettingModel())->setValue('payment_qris_image', '', (int) session()->get('user_id'));
            $summaryParts[] = 'gambar QRIS dihapus (' . $qrisPurge['deleted_files'] . ' file)';
        }

        $summaryText = implode('; ', $summaryParts);
        ActivityLogger::record(
            'admin_reset_billing',
            'admin_billing',
            'Menjalankan reset transaksi keuangan: ' . $summaryText,
            [
                'reset_orders'   => $resetOrders,
                'reset_vouchers' => $resetVouchers,
                'purge_images'   => $purgeImages,
                'reset_qris'     => $resetQris,
                'deleted_files'  => $deletedCount,
                'freed_bytes'    => $freedBytes,
            ]
        );

        return redirect()->to('/admin/keuangan')->with('success', 'Reset transaksi berhasil: ' . $summaryText . '.');
    }

    public function updateReferralSettings(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $enabled      = $this->request->getPost('referral_enabled') === '1' ? '1' : '0';
        $reqCount     = max(1, min(100, (int) ($this->request->getPost('referral_required_count') ?: 3)));
        $days         = max(1, min(365, (int) ($this->request->getPost('referral_bonus_days') ?: 1)));
        $refereeRaw   = $this->request->getPost('referral_referee_bonus_days');
        $refereeDays  = max(0, min(365, (int) ($refereeRaw !== null && $refereeRaw !== '' ? $refereeRaw : 2)));
        $trigger      = (string) $this->request->getPost('referral_trigger');
        if (! in_array($trigger, ['on_approved_order', 'on_register'], true)) {
            $trigger = 'on_approved_order';
        }

        $settingModel->setValue('referral_enabled', $enabled, $adminId, 'Status aktif/nonaktif program referral');
        $settingModel->setValue('referral_required_count', (string) $reqCount, $adminId, 'Jumlah teman referral valid untuk cair bonus');
        $settingModel->setValue('referral_bonus_days', (string) $days, $adminId, 'Jumlah hari masa aktif yang ditambahkan tiap kelipatan target referral');
        $settingModel->setValue('referral_referee_bonus_days', (string) $refereeDays, $adminId, 'Bonus hari masa aktif langsung untuk pendaftar baru yang menggunakan kode referral');
        $settingModel->setValue('referral_trigger', $trigger, $adminId, 'Syarat pencairan referral: on_approved_order atau on_register');

        ActivityLogger::record(
            'admin_manage_billing',
            'admin_billing',
            sprintf(
                'Mengubah pengaturan referral: %s | Pengajak: setiap %d orang → +%d hari | Pendaftar baru: +%d hari (%s)',
                $enabled === '1' ? 'AKTIF' : 'NONAKTIF',
                $reqCount,
                $days,
                $refereeDays,
                $trigger === 'on_register' ? 'Saat Teman Mendaftar' : 'Saat Transaksi Disetujui'
            ),
            [
                'referral_enabled'            => $enabled,
                'referral_required_count'     => $reqCount,
                'referral_bonus_days'         => $days,
                'referral_referee_bonus_days' => $refereeDays,
                'referral_trigger'            => $trigger,
            ]
        );

        return redirect()->to('/admin/keuangan?tab=packages')->with(
            'success',
            sprintf(
                'Pengaturan referral disimpan! Pengajak: setiap %d orang → +%d hari | Pendaftar pakai kode referral: +%d hari masa aktif.',
                $reqCount,
                $days,
                $refereeDays
            )
        );
    }
}

