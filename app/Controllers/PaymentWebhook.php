<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\NotificationService;
use App\Libraries\PaymentGatewayService;
use App\Models\ReferralRewardModel;
use App\Models\SubscriptionOrderModel;
use App\Models\UserModel;
use App\Models\VoucherModel;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentWebhook extends BaseController
{
    public function handle(string $provider): ResponseInterface
    {
        $rawBody = (string) $this->request->getBody();
        $headers = [];
        foreach ($this->request->headers() as $k => $headerObj) {
            $headers[strtolower($k)] = $headerObj->getValueLine();
        }

        $gateway = new PaymentGatewayService();
        $check   = $gateway->verifyWebhook($provider, $rawBody, $headers);

        if (! $check['valid']) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => $check['error'] ?? 'Signature verification failed',
            ]);
        }

        if (! $check['paid']) {
            return $this->response->setJSON(['ok' => true, 'message' => 'Event received (not paid status)']);
        }

        $orderModel = new SubscriptionOrderModel();
        $order      = $orderModel->where('invoice_code', $check['invoice_code'])->first();
        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Invoice not found']);
        }

        if ($order['status'] === 'approved') {
            return $this->response->setJSON(['ok' => true, 'message' => 'Already processed']);
        }

        if (! in_array($order['status'], ['pending', 'waiting_verification'], true)) {
            return $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => 'Invoice is cancelled or rejected']);
        }

        // Verify paid amount matches or exceeds invoice final_amount to prevent partial-payment tampering
        $expectedAmount = (int) ($order['final_amount'] ?? 0);
        $paidAmount     = (int) ($check['paid_amount'] ?? 0);
        if ($expectedAmount > 0 && $paidAmount > 0 && $paidAmount < $expectedAmount) {
            log_message('warning', sprintf(
                'PaymentWebhook amount mismatch for %s: expected=%d, paid=%d (%s)',
                $order['invoice_code'],
                $expectedAmount,
                $paidAmount,
                $provider
            ));
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Paid amount mismatch']);
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) $order['user_id']);
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'User not found']);
        }

        $now = date('Y-m-d H:i:s');
        $ext = SubscriptionOrderModel::applyExtensionToUser(
            $userModel,
            $user,
            (int) $order['days'],
            (int) ($order['bonus_days'] ?? 0)
        );

        $orderModel->update((int) $order['id'], [
            'status'            => 'approved',
            'gateway_provider'  => strtolower($provider),
            'gateway_reference' => $check['reference'] ?: $order['gateway_reference'],
            'review_note'       => 'Verifikasi otomatis via Payment Gateway (' . strtoupper($provider) . ')',
            'paid_at'           => $now,
            'reviewed_at'       => $now,
            'new_expires_at'    => $ext['new_expires_at'],
        ]);

        if (! empty($order['voucher_code'])) {
            (new VoucherModel())->incrementUsage((string) $order['voucher_code']);
        }

        // Grant referral bonus days if buyer was referred
        ReferralRewardModel::grantRewardForApprovedOrder($user, (int) $order['id']);

        ActivityLogger::record(
            'gateway_paid',
            'billing',
            sprintf('Pembayaran otomatis LUNAS (%s) untuk invoice %s akun @%s → %s', strtoupper($provider), $order['invoice_code'], $user['username'], $ext['label']),
            ['provider' => $provider, 'invoice_code' => $order['invoice_code'], 'reference' => $check['reference']],
            'subscription_order',
            (int) $order['id'],
            (int) $user['id']
        );

        (new NotificationService())->notifyInvoiceApproved($user, $order, $ext['label']);

        return $this->response->setJSON(['ok' => true, 'message' => 'Payment approved and subscription extended']);
    }
}

