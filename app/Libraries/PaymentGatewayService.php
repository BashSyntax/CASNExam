<?php

namespace App\Libraries;

use App\Models\SettingModel;
use Config\Services;

/**
 * Payment Gateway Integration Service supporting Tripay, Midtrans Snap, and Xendit Invoices.
 */
class PaymentGatewayService
{
    private SettingModel $settings;

    public function __construct()
    {
        $this->settings = new SettingModel();
    }

    public function getConfig(): array
    {
        return [
            'provider'       => $this->settings->getValue('pg_provider', 'disabled'), // disabled | tripay | midtrans | xendit
            'mode'           => $this->settings->getValue('pg_mode', 'sandbox'),      // sandbox | production
            'merchant_code'  => $this->settings->getValue('pg_merchant_code', ''),
            'api_key'        => $this->settings->getValue('pg_api_key', ''),
            'private_key'    => $this->settings->getValue('pg_private_key', ''),
            'default_method' => $this->settings->getValue('pg_default_method', 'QRIS'),
        ];
    }

    public function isEnabled(): bool
    {
        $cfg = $this->getConfig();
        return $cfg['provider'] !== 'disabled' && trim($cfg['api_key']) !== '';
    }

    /**
     * Create an online checkout URL for an invoice order.
     *
     * @return array{ok:bool, provider?:string, reference?:string, checkout_url?:string, error?:string}
     */
    public function createCheckout(array $order, array $user): array
    {
        $cfg = $this->getConfig();
        if (! $this->isEnabled()) {
            return ['ok' => false, 'error' => 'Payment gateway otomatis belum diaktifkan oleh Admin.'];
        }

        $amount   = (int) $order['final_amount'];
        $invCode  = (string) $order['invoice_code'];
        $provider = $cfg['provider'];
        $isProd   = $cfg['mode'] === 'production';

        try {
            $client = Services::curlrequest(['timeout' => 15, 'http_errors' => false]);

            if ($provider === 'tripay') {
                $baseUrl   = $isProd ? 'https://tripay.co.id/api/transaction/create' : 'https://tripay.co.id/api-sandbox/transaction/create';
                $signature = hash_hmac('sha256', $cfg['merchant_code'] . $invCode . $amount, $cfg['private_key']);
                $res       = $client->post($baseUrl, [
                    'headers' => ['Authorization' => 'Bearer ' . $cfg['api_key']],
                    'json'    => [
                        'method'         => $cfg['default_method'] ?: 'QRIS',
                        'merchant_ref'   => $invCode,
                        'amount'         => $amount,
                        'customer_name'  => $user['full_name'],
                        'customer_email' => $user['email'],
                        'customer_phone' => $user['phone_number'] ?: '081234567890',
                        'order_items'    => [[
                            'sku'      => $order['package_key'],
                            'name'     => 'CASNEXAM ' . $order['package_label'],
                            'price'    => $amount,
                            'quantity' => 1,
                        ]],
                        'callback_url' => site_url('webhook/payment/tripay'),
                        'return_url'   => site_url('langganan'),
                        'expired_time' => time() + 86400,
                        'signature'    => $signature,
                    ],
                ]);
                $json = json_decode($res->getBody(), true) ?: [];
                if (! empty($json['success']) && ! empty($json['data']['checkout_url'])) {
                    return [
                        'ok'           => true,
                        'provider'     => 'tripay',
                        'reference'    => (string) ($json['data']['reference'] ?? $invCode),
                        'checkout_url' => (string) $json['data']['checkout_url'],
                    ];
                }
                return ['ok' => false, 'error' => (string) ($json['message'] ?? 'Tripay gagal membuat transaksi.')];
            }

            if ($provider === 'midtrans') {
                $baseUrl = $isProd
                    ? 'https://app.midtrans.com/snap/v1/transactions'
                    : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
                $res = $client->post($baseUrl, [
                    'headers' => [
                        'Authorization' => 'Basic ' . base64_encode($cfg['api_key'] . ':'),
                        'Content-Type'  => 'application/json',
                        'Accept'        => 'application/json',
                    ],
                    'json' => [
                        'transaction_details' => [
                            'order_id'     => $invCode,
                            'gross_amount' => $amount,
                        ],
                        'customer_details' => [
                            'first_name' => $user['full_name'],
                            'email'      => $user['email'],
                            'phone'      => $user['phone_number'] ?: '',
                        ],
                        'callbacks' => ['finish' => site_url('langganan')],
                    ],
                ]);
                $json = json_decode($res->getBody(), true) ?: [];
                if (! empty($json['redirect_url'])) {
                    return [
                        'ok'           => true,
                        'provider'     => 'midtrans',
                        'reference'    => (string) ($json['token'] ?? $invCode),
                        'checkout_url' => (string) $json['redirect_url'],
                    ];
                }
                return ['ok' => false, 'error' => (string) (($json['error_messages'][0] ?? null) ?: 'Midtrans gagal membuat tautan Snap.')];
            }

            if ($provider === 'xendit') {
                $res = $client->post('https://api.xendit.co/v2/invoices', [
                    'headers' => [
                        'Authorization' => 'Basic ' . base64_encode($cfg['api_key'] . ':'),
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => [
                        'external_id'          => $invCode,
                        'amount'               => $amount,
                        'payer_email'          => $user['email'],
                        'description'          => 'Perpanjangan CASNEXAM ' . $order['package_label'],
                        'success_redirect_url' => site_url('langganan'),
                    ],
                ]);
                $json = json_decode($res->getBody(), true) ?: [];
                if (! empty($json['invoice_url'])) {
                    return [
                        'ok'           => true,
                        'provider'     => 'xendit',
                        'reference'    => (string) ($json['id'] ?? $invCode),
                        'checkout_url' => (string) $json['invoice_url'],
                    ];
                }
                return ['ok' => false, 'error' => (string) ($json['message'] ?? 'Xendit gagal membuat invoice.')];
            }
        } catch (\Throwable $e) {
            log_message('error', 'PaymentGatewayService error: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Gagal menghubungi server Payment Gateway. Silakan coba beberapa saat lagi atau gunakan transfer manual.'];
        }

        return ['ok' => false, 'error' => 'Provider gateway tidak dikenali.'];
    }

    /**
     * Verify webhook signature, active provider match, and extract normalized invoice code, amount & paid status.
     *
     * @return array{valid:bool, paid:bool, invoice_code:string, reference:string, paid_amount:int, error?:string}
     */
    public function verifyWebhook(string $provider, string $rawBody, array $headers): array
    {
        $cfg      = $this->getConfig();
        $provider = strtolower(trim($provider));

        // Fail-closed if payment gateway is disabled or webhook provider does not match configured active provider
        if ($cfg['provider'] === 'disabled' || $provider !== strtolower((string) $cfg['provider'])) {
            return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Provider is disabled or mismatched'];
        }

        $payload = json_decode($rawBody, true);
        if (! is_array($payload)) {
            return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Invalid JSON payload'];
        }

        if ($provider === 'tripay') {
            $sigHeader = (string) ($headers['x-callback-signature'] ?? '');
            $expected  = hash_hmac('sha256', $rawBody, $cfg['private_key']);
            if ($cfg['private_key'] === '' || $sigHeader === '' || ! hash_equals($expected, $sigHeader)) {
                return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Invalid Tripay signature'];
            }
            $status = strtoupper((string) ($payload['status'] ?? ''));
            return [
                'valid'        => true,
                'paid'         => $status === 'PAID',
                'invoice_code' => (string) ($payload['merchant_ref'] ?? ''),
                'reference'    => (string) ($payload['reference'] ?? ''),
                'paid_amount'  => (int) round((float) ($payload['total_amount'] ?? $payload['amount_received'] ?? $payload['amount'] ?? 0)),
            ];
        }

        if ($provider === 'midtrans') {
            $orderId    = (string) ($payload['order_id'] ?? '');
            $statusCode = (string) ($payload['status_code'] ?? '');
            $grossAmt   = (string) ($payload['gross_amount'] ?? '');
            $sigKey     = (string) ($payload['signature_key'] ?? '');
            $expected   = hash('sha512', $orderId . $statusCode . $grossAmt . $cfg['api_key']);
            if ($cfg['api_key'] === '' || $sigKey === '' || ! hash_equals($expected, $sigKey)) {
                return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Invalid Midtrans signature'];
            }
            $txStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
            $isPaid   = in_array($txStatus, ['settlement', 'capture'], true);
            return [
                'valid'        => true,
                'paid'         => $isPaid,
                'invoice_code' => $orderId,
                'reference'    => (string) ($payload['transaction_id'] ?? $orderId),
                'paid_amount'  => (int) round((float) $grossAmt),
            ];
        }

        if ($provider === 'xendit') {
            $cbToken = (string) ($headers['x-callback-token'] ?? '');
            if ($cfg['private_key'] === '' || $cbToken === '' || ! hash_equals($cfg['private_key'], $cbToken)) {
                return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Invalid Xendit callback token'];
            }
            $status = strtoupper((string) ($payload['status'] ?? ''));
            return [
                'valid'        => true,
                'paid'         => in_array($status, ['PAID', 'SETTLED'], true),
                'invoice_code' => (string) ($payload['external_id'] ?? ''),
                'reference'    => (string) ($payload['id'] ?? ''),
                'paid_amount'  => (int) round((float) ($payload['paid_amount'] ?? $payload['amount'] ?? 0)),
            ];
        }

        return ['valid' => false, 'paid' => false, 'invoice_code' => '', 'reference' => '', 'paid_amount' => 0, 'error' => 'Unsupported provider'];
    }
}

