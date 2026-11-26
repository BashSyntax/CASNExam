<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\PaymentGatewayService;
use App\Libraries\SecureUploadHandler;
use App\Models\PaymentAccountModel;
use App\Models\SettingModel;
use App\Models\SubscriptionOrderModel;
use App\Models\SubscriptionPackageModel;
use App\Models\UserModel;
use App\Models\VoucherModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Billing extends BaseController
{
    public function index(): string
    {
        $userId       = (int) session()->get('user_id');
        $userModel    = new UserModel();
        $orderModel   = new SubscriptionOrderModel();
        $settingModel = new SettingModel();

        $user     = $userModel->find($userId);
        $packages = SettingModel::getRenewalPackages();
        $orders   = $orderModel->getUserOrders($userId, 30);

        return view('billing/index', [
            'title'              => 'Langganan & Invoice Perpanjangan — CASNEXAM',
            'activeNav'          => 'langganan',
            'user'               => $user,
            'packages'           => $packages,
            'orders'             => $orders,
            'adminWhatsapp'      => $settingModel->getAdminWhatsapp(),
            'waMeNumber'         => $settingModel->getWhatsappWaMeNumber(),
            'waIsUsername'       => $settingModel->isWhatsappUsername(),
            'waMeFallbackNumber' => $settingModel->getWhatsappFallbackWaMeNumber(),
            'paymentBankInfo'    => $settingModel->getPaymentBankInfo(),
            'paymentQrisImage'   => $settingModel->getPaymentQrisImage(),
            'paymentAccounts'    => (new PaymentAccountModel())->getActiveAccounts(),
            'gatewayEnabled'     => (new PaymentGatewayService())->isEnabled(),
            'gatewayProvider'    => (new PaymentGatewayService())->getConfig()['provider'],
        ]);
    }

    public function payOnline(int $orderId): RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new SubscriptionOrderModel();
        $userModel  = new UserModel();
        $order      = $orderModel->find($orderId);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/langganan')->with('error', 'Invoice tidak ditemukan.');
        }

        if (! in_array($order['status'], ['pending', 'waiting_verification'], true)) {
            return redirect()->to('/langganan')->with('error', 'Invoice ini tidak memerlukan pembayaran lagi.');
        }

        if (! empty($order['gateway_checkout_url'])) {
            return redirect()->to((string) $order['gateway_checkout_url']);
        }

        $user = $userModel->find($userId);
        if (! $user) {
            return redirect()->to('/login');
        }

        $gateway = new PaymentGatewayService();
        $res     = $gateway->createCheckout($order, $user);

        if (! $res['ok'] || empty($res['checkout_url'])) {
            return redirect()->to('/langganan')->with('error', $res['error'] ?? 'Gagal membuat tautan pembayaran otomatis.');
        }

        $orderModel->update($orderId, [
            'gateway_provider'     => $res['provider'] ?? null,
            'gateway_reference'    => $res['reference'] ?? null,
            'gateway_checkout_url' => $res['checkout_url'],
        ]);

        return redirect()->to((string) $res['checkout_url']);
    }

    public function checkVoucher(): ResponseInterface
    {
        $payload     = $this->getRequestPayload();
        $pkgKey      = trim((string) ($payload['package_key'] ?? ''));
        $voucherCode = strtoupper(trim((string) ($payload['voucher_code'] ?? '')));

        $pkg = $this->resolvePackage($pkgKey);
        if (! $pkg) {
            return $this->response->setJSON([
                'valid'     => false,
                'error'     => 'Paket perpanjangan tidak ditemukan.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $voucherModel = new VoucherModel();
        $eval         = $voucherModel->evaluate($voucherCode, (int) $pkg['price'], (int) $pkg['days']);

        return $this->response->setJSON([
            'valid'           => $eval['valid'],
            'error'           => $eval['error'],
            'voucher_code'    => $eval['voucher']['code'] ?? $voucherCode,
            'benefit_label'   => $eval['benefit_label'] ?? null,
            'base_price'      => (int) $pkg['price'],
            'base_formatted'  => SubscriptionPackageModel::formatRupiah((int) $pkg['price']),
            'discount_amount' => (int) $eval['discount_amount'],
            'bonus_days'      => (int) $eval['bonus_days'],
            'final_amount'    => (int) $eval['final_amount'],
            'final_formatted' => SubscriptionPackageModel::formatRupiah((int) $eval['final_amount']),
            'disc_formatted'  => SubscriptionPackageModel::formatRupiah((int) $eval['discount_amount']),
            'csrf_name'       => csrf_token(),
            'csrf_hash'       => csrf_hash(),
        ]);
    }

    public function createOrder(): RedirectResponse
    {
        $userId      = (int) session()->get('user_id');
        $userModel   = new UserModel();
        $user        = $userModel->find($userId);
        if (! $user) {
            return redirect()->to('/login');
        }

        $turnstile = $this->verifyTurnstile('renew_order');
        if (! $turnstile['success']) {
            return redirect()->to('/langganan')->withInput()->with('error', $turnstile['message']);
        }

        $pkgKey        = trim((string) $this->request->getPost('package_key'));
        $voucherCode   = strtoupper(trim((string) $this->request->getPost('voucher_code')));
        $paymentMethod = trim((string) $this->request->getPost('payment_method')) ?: 'transfer';
        $proofNote     = mb_substr(trim((string) $this->request->getPost('proof_note')), 0, 240);

        $result = $this->createOrderForUser($user, $pkgKey, $voucherCode, $paymentMethod, $proofNote, 'proof_file');
        if (! $result['ok']) {
            return redirect()->to('/langganan')->withInput()->with('error', $result['error']);
        }

        $order = $result['order'];
        if ($order['status'] === 'approved') {
            return redirect()->to('/langganan')->with(
                'success',
                'Voucher 100% berhasil diterapkan! Invoice ' . $order['invoice_code'] . ' otomatis LUNAS & masa aktif Anda diperpanjang (' . $result['extend_label'] . ').'
            );
        }

        $msg = 'Invoice ' . $order['invoice_code'] . ' berhasil dibuat (' . SubscriptionPackageModel::formatRupiah((int) $order['final_amount']) . '). ';
        $msg .= $order['status'] === 'waiting_verification'
            ? 'Bukti bayar telah diterima & menunggu verifikasi Admin.'
            : 'Silakan lakukan pembayaran lalu unggah bukti transfer atau konfirmasi ke WhatsApp Admin.';

        return redirect()->to('/langganan')->with('success', $msg)->with('highlight_invoice', $order['invoice_code']);
    }

    public function uploadProof(int $orderId): RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new SubscriptionOrderModel();
        $order      = $orderModel->find($orderId);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/langganan')->with('error', 'Invoice tidak ditemukan.');
        }

        if (! in_array($order['status'], ['pending', 'rejected', 'waiting_verification'], true)) {
            return redirect()->to('/langganan')->with('error', 'Invoice ini tidak dapat menerima unggahan bukti pembayaran.');
        }

        $upload = $this->handleProofUpload('proof_file', $order['invoice_code']);
        if (! $upload['ok']) {
            return redirect()->to('/langganan')->with('error', $upload['error']);
        }

        // Remove previous proof image file to prevent orphan files piling up on disk
        if (! empty($order['proof_path']) && $order['proof_path'] !== $upload['path']) {
            SecureUploadHandler::deleteProofFile((string) $order['proof_path']);
        }

        $proofNote = mb_substr(trim((string) $this->request->getPost('proof_note')), 0, 240);

        $orderModel->update($orderId, [
            'proof_path'  => $upload['path'],
            'proof_note'  => $proofNote !== '' ? $proofNote : $order['proof_note'],
            'status'      => 'waiting_verification',
            'review_note' => null,
        ]);

        ActivityLogger::record(
            'billing_proof_uploaded',
            'billing',
            'Mengunggah bukti pembayaran untuk invoice ' . $order['invoice_code'] . ' (' . SubscriptionPackageModel::formatRupiah((int) $order['final_amount']) . ')',
            ['invoice_code' => $order['invoice_code'], 'proof_note' => $proofNote],
            'subscription_order',
            $orderId
        );

        return redirect()->to('/langganan')->with(
            'success',
            'Bukti pembayaran untuk ' . $order['invoice_code'] . ' berhasil diunggah! Mohon tunggu verifikasi Admin (atau klik Konfirmasi WA agar lebih cepat).'
        );
    }

    public function cancelOrder(int $orderId): RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new SubscriptionOrderModel();
        $order      = $orderModel->find($orderId);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/langganan')->with('error', 'Invoice tidak ditemukan.');
        }

        if (! in_array($order['status'], ['pending', 'waiting_verification'], true)) {
            return redirect()->to('/langganan')->with('error', 'Hanya invoice yang belum diproses yang dapat dibatalkan.');
        }

        $orderModel->update($orderId, ['status' => 'cancelled']);

        ActivityLogger::record(
            'billing_order_cancelled',
            'billing',
            'Membatalkan invoice perpanjangan ' . $order['invoice_code'],
            ['invoice_code' => $order['invoice_code']],
            'subscription_order',
            $orderId
        );

        return redirect()->to('/langganan')->with('info', 'Invoice ' . $order['invoice_code'] . ' telah dibatalkan.');
    }

    public function viewProof(int $orderId): ResponseInterface
    {
        $userId   = (int) session()->get('user_id');
        $userRole = (string) session()->get('user_role');

        $orderModel = new SubscriptionOrderModel();
        $order      = $orderModel->find($orderId);

        if (! $order || empty($order['proof_path'])) {
            return $this->response->setStatusCode(404)->setBody('Bukti pembayaran tidak ditemukan.');
        }

        if ($userRole !== 'admin' && (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        $safeRel  = ltrim(str_replace(['..', '\\', "\0"], ['', '/', ''], (string) $order['proof_path']), '/');
        $baseDir  = realpath(WRITEPATH . 'uploads');
        $fullPath = $baseDir !== false ? realpath($baseDir . DIRECTORY_SEPARATOR . $safeRel) : false;
        if ($baseDir === false || $fullPath === false || ! str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
            return $this->response->setStatusCode(404)->setBody('Berkas bukti tidak tersedia.');
        }

        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Security-Policy', "default-src 'none'")
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($fullPath) . '"')
            ->setBody((string) file_get_contents($fullPath));
    }

    /**
     * Public route on /login for expired accounts so they can still create an invoice & upload proof before logging in.
     */
    public function submitPublicOrder(): RedirectResponse
    {
        $turnstile = $this->verifyTurnstile('public_order');
        if (! $turnstile['success']) {
            return redirect()->to('/login')->withInput()->with('error', $turnstile['message']);
        }

        $identity      = trim((string) $this->request->getPost('identity'));
        $pkgKey        = trim((string) $this->request->getPost('package_key'));
        $voucherCode   = strtoupper(trim((string) $this->request->getPost('voucher_code')));
        $paymentMethod = trim((string) $this->request->getPost('payment_method')) ?: 'transfer';
        $proofNote     = mb_substr(trim((string) $this->request->getPost('proof_note')), 0, 240);

        if ($identity === '') {
            return redirect()->to('/login')->with('error', 'Masukkan username atau email akun yang ingin diperpanjang.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByIdentity($identity);
        if (! $user) {
            return redirect()->to('/login')->with('error', 'Akun "' . $identity . '" tidak ditemukan. Pastikan username atau email benar.');
        }

        $result = $this->createOrderForUser($user, $pkgKey, $voucherCode, $paymentMethod, $proofNote, 'proof_file');
        if (! $result['ok']) {
            return redirect()->to('/login')->with('error', $result['error']);
        }

        $order = $result['order'];
        if ($order['status'] === 'approved') {
            return redirect()->to('/login')->with(
                'success',
                'Voucher 100% berhasil! Invoice ' . $order['invoice_code'] . ' otomatis LUNAS & masa aktif @' . $user['username'] . ' kini aktif (' . $result['extend_label'] . '). Silakan login sekarang.'
            );
        }

        return redirect()->to('/login')
            ->with('success', 'Invoice ' . $order['invoice_code'] . ' berhasil dibuat untuk @' . $user['username'] . ' (' . SubscriptionPackageModel::formatRupiah((int) $order['final_amount']) . '). Silakan konfirmasi via WhatsApp Admin.')
            ->with('public_invoice', [
                'invoice_code'  => $order['invoice_code'],
                'username'      => $user['username'],
                'package_label' => $order['package_label'],
                'final_amount'  => (int) $order['final_amount'],
                'voucher_code'  => $order['voucher_code'],
                'status'        => $order['status'],
            ]);
    }

    /**
     * Public AJAX endpoint on /login: "Langsung Chat WhatsApp Admin" also inserts an invoice in DB
     * so Admin only needs 1-click Verify/Approve in /admin/keuangan.
     */
    public function submitPublicOrderWa(): ResponseInterface
    {
        $payload   = $this->getRequestPayload();
        $turnstile = $this->verifyTurnstile('public_order', $payload);
        if (! $turnstile['success']) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'error'     => $turnstile['message'],
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $identity    = trim((string) ($payload['identity'] ?? ''));
        $pkgKey      = trim((string) ($payload['package_key'] ?? ''));
        $voucherCode = strtoupper(trim((string) ($payload['voucher_code'] ?? '')));
        $proofNote   = mb_substr(trim((string) ($payload['proof_note'] ?? '')), 0, 240);
        $hwCode      = trim((string) ($payload['hardware_code'] ?? ''));

        if ($identity === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'error'     => 'Masukkan Username atau Email akun Anda terlebih dahulu sebelum chat WhatsApp Admin.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $user = (new UserModel())->findByIdentity($identity);
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'        => false,
                'error'     => 'Akun "' . $identity . '" tidak ditemukan. Pastikan username atau email benar.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->createWhatsappOrderResponse($user, $pkgKey, $voucherCode, $proofNote, $hwCode);
    }

    /**
     * Authenticated AJAX endpoint on /akun: "Kirim Cepat ke WhatsApp Admin" also inserts an invoice in DB.
     */
    public function createOrderWa(): ResponseInterface
    {
        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->find($userId);
        if (! $user) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'        => false,
                'error'     => 'Sesi login berakhir. Silakan login ulang.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $payload   = $this->getRequestPayload();
        $turnstile = $this->verifyTurnstile('renew_order_wa', $payload);
        if (! $turnstile['success']) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'error'     => $turnstile['message'],
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $pkgKey      = trim((string) ($payload['package_key'] ?? ''));
        $voucherCode = strtoupper(trim((string) ($payload['voucher_code'] ?? '')));
        $proofNote   = mb_substr(trim((string) ($payload['proof_note'] ?? '')), 0, 240);

        return $this->createWhatsappOrderResponse($user, $pkgKey, $voucherCode, $proofNote, (string) ($user['hardware_code'] ?? '-'));
    }

    private function createWhatsappOrderResponse(
        array $user,
        string $pkgKey,
        string $voucherCode,
        string $proofNote,
        string $hwCode
    ): ResponseInterface {
        $orderModel = new SubscriptionOrderModel();

        // Reuse identical recent WA order within 10 minutes to prevent duplicate spam on double-click
        $recentCut = date('Y-m-d H:i:s', time() - 600);
        $existing  = $orderModel
            ->where('user_id', (int) $user['id'])
            ->where('package_key', $pkgKey)
            ->where('payment_method', 'wa_manual')
            ->whereIn('status', ['pending', 'waiting_verification'])
            ->where('created_at >=', $recentCut)
            ->orderBy('id', 'DESC')
            ->first();

        $extendLabel = '';
        if ($existing && $voucherCode === (string) ($existing['voucher_code'] ?? '')) {
            $order = $existing;
        } else {
            $note   = $proofNote !== '' ? $proofNote : 'Konfirmasi langsung via Chat WhatsApp Admin';
            $result = $this->createOrderForUser($user, $pkgKey, $voucherCode, 'wa_manual', $note, '_no_upload_field_');
            if (! $result['ok']) {
                return $this->response->setStatusCode(422)->setJSON([
                    'ok'        => false,
                    'error'     => $result['error'],
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            $order       = $result['order'];
            $extendLabel = (string) ($result['extend_label'] ?? '');
        }

        $settingModel = new SettingModel();
        $finalRp      = SubscriptionPackageModel::formatRupiah((int) $order['final_amount']);
        $displayHw    = $hwCode !== '' ? $hwCode : ($user['hardware_code'] ?: '-');

        $waMessage = "Halo Admin CASNEXAM, saya ingin konfirmasi perpanjangan masa aktif akun:\n"
            . "- Kode Invoice: " . $order['invoice_code'] . "\n"
            . "- Nama: " . $user['full_name'] . "\n"
            . "- Akun: @" . $user['username'] . "\n"
            . "- Kode Hardware: " . $displayHw . "\n"
            . "- Paket Dipilih: " . $order['package_label'] . "\n"
            . "- Total Bayar: " . $finalRp
            . (! empty($order['voucher_code']) ? ' [Voucher: ' . $order['voucher_code'] . ']' : '') . "\n"
            . "Invoice sudah tercatat di sistem. Mohon info pembayaran / verifikasinya. Terima kasih.";

        return $this->response->setJSON([
            'ok'              => true,
            'approved'        => $order['status'] === 'approved',
            'invoice_code'    => $order['invoice_code'],
            'package_label'   => $order['package_label'],
            'final_formatted' => $finalRp,
            'extend_label'    => $extendLabel,
            'wa_url'          => $settingModel->buildWhatsappUrl($waMessage, false),
            'wa_fallback_url' => $settingModel->buildWhatsappUrl($waMessage, true),
            'csrf_name'       => csrf_token(),
            'csrf_hash'       => csrf_hash(),
        ]);
    }

    private function createOrderForUser(
        array $user,
        string $pkgKey,
        string $voucherCode,
        string $paymentMethod,
        string $proofNote,
        string $fileField
    ): array {
        $pkg = $this->resolvePackage($pkgKey);
        if (! $pkg) {
            return ['ok' => false, 'error' => 'Paket perpanjangan tidak valid atau sedang tidak aktif.'];
        }

        if (! in_array($paymentMethod, ['transfer', 'qris', 'wa_manual'], true)) {
            $paymentMethod = 'transfer';
        }

        $basePrice      = (int) $pkg['price'];
        $discountAmount = 0;
        $bonusDays      = 0;
        $finalAmount    = $basePrice;
        $appliedCode    = null;

        if ($voucherCode !== '') {
            $voucherModel = new VoucherModel();
            $eval         = $voucherModel->evaluate($voucherCode, $basePrice, (int) $pkg['days']);
            if (! $eval['valid']) {
                return ['ok' => false, 'error' => $eval['error']];
            }
            $discountAmount = (int) $eval['discount_amount'];
            $bonusDays      = (int) $eval['bonus_days'];
            $finalAmount    = (int) $eval['final_amount'];
            $appliedCode    = $eval['voucher']['code'];
        }

        $orderModel  = new SubscriptionOrderModel();
        $invoiceCode = $orderModel->generateInvoiceCode();

        // Optional proof upload right during order creation
        $proofPath = null;
        $file      = $this->request->getFile($fileField);
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->handleProofUpload($fileField, $invoiceCode);
            if (! $upload['ok']) {
                return ['ok' => false, 'error' => $upload['error']];
            }
            $proofPath = $upload['path'];
        }

        $status      = 'pending';
        $paidAt      = null;
        $reviewedAt  = null;
        $reviewNote  = null;
        $newExpires  = null;
        $extendLabel = '';

        // If voucher makes it 100% free, auto-approve and extend immediately
        if ($finalAmount === 0 && $appliedCode !== null) {
            $userModel   = new UserModel();
            $ext         = SubscriptionOrderModel::applyExtensionToUser($userModel, $user, (int) $pkg['days'], $bonusDays);
            $newExpires  = $ext['new_expires_at'];
            $extendLabel = $ext['label'];
            $status      = 'approved';
            $paymentMethod = 'voucher_free';
            $paidAt      = date('Y-m-d H:i:s');
            $reviewedAt  = $paidAt;
            $reviewNote  = 'Disetujui otomatis (Voucher gratis 100%: ' . $appliedCode . ')';
            (new VoucherModel())->incrementUsage($appliedCode);
        } elseif ($proofPath !== null || $paymentMethod === 'wa_manual') {
            $status = 'waiting_verification';
        }

        $orderData = [
            'invoice_code'    => $invoiceCode,
            'user_id'         => (int) $user['id'],
            'package_id'      => $pkg['id'] ?? null,
            'package_key'     => $pkg['key'],
            'package_label'   => $pkg['label'],
            'days'            => (int) $pkg['days'],
            'bonus_days'      => $bonusDays,
            'base_price'      => $basePrice,
            'discount_amount' => $discountAmount,
            'final_amount'    => $finalAmount,
            'voucher_code'    => $appliedCode,
            'payment_method'  => $paymentMethod,
            'proof_path'      => $proofPath,
            'proof_note'      => $proofNote !== '' ? $proofNote : null,
            'status'          => $status,
            'reviewed_by'     => null,
            'review_note'     => $reviewNote,
            'paid_at'         => $paidAt,
            'reviewed_at'     => $reviewedAt,
            'new_expires_at'  => $newExpires,
        ];

        $orderId          = (int) $orderModel->insert($orderData, true);
        $orderData['id']  = $orderId;

        ActivityLogger::record(
            'billing_order_created',
            'billing',
            sprintf(
                'Membuat invoice %s untuk paket %s (%s)%s',
                $invoiceCode,
                $pkg['label'],
                SubscriptionPackageModel::formatRupiah($finalAmount),
                $appliedCode ? ' [Voucher: ' . $appliedCode . ']' : ''
            ),
            [
                'invoice_code' => $invoiceCode,
                'package_key'  => $pkg['key'],
                'final_amount' => $finalAmount,
                'voucher_code' => $appliedCode,
                'status'       => $status,
            ],
            'subscription_order',
            $orderId,
            (int) $user['id']
        );

        return ['ok' => true, 'order' => $orderData, 'extend_label' => $extendLabel];
    }

    private function handleProofUpload(string $fieldName, string $invoiceCode): array
    {
        $file = $this->request->getFile($fieldName);
        if (! $file || ! $file->isValid()) {
            return ['ok' => false, 'error' => 'Silakan pilih file bukti pembayaran yang valid (JPG, PNG, WEBP maks 12 MB, atau PDF maks 4 MB).'];
        }

        return SecureUploadHandler::processPaymentProof($file, $invoiceCode);
    }

    private function resolvePackage(string $pkgKey): ?array
    {
        foreach (SettingModel::getRenewalPackages() as $p) {
            if ($p['key'] === $pkgKey) {
                return $p;
            }
        }
        return null;
    }
}

