<?php

namespace App\Libraries;

use App\Models\SettingModel;
use Config\Services;

/**
 * Automated WhatsApp (Fonnte / Wablas / Custom Webhook) & Email (SMTP) Notification Service.
 */
class NotificationService
{
    private SettingModel $settings;

    public function __construct()
    {
        $this->settings = new SettingModel();
    }

    public function getConfig(): array
    {
        return [
            'wa_provider'    => $this->settings->getValue('notif_wa_provider', 'disabled'),
            'wa_token'       => $this->settings->getValue('notif_wa_token', ''),
            'wa_endpoint'    => $this->settings->getValue('notif_wa_endpoint', ''),
            'email_enabled'  => $this->settings->getValue('notif_email_enabled', '0') === '1',
            'email_from'     => $this->settings->getValue('notif_email_from', ''),
            'email_from_name'=> $this->settings->getValue('notif_email_from_name', 'CASNEXAM Portal'),
        ];
    }

    public function sendWhatsapp(string $phone, string $message): bool
    {
        $cfg      = $this->getConfig();
        $provider = $cfg['wa_provider'];
        $token    = trim($cfg['wa_token']);

        if ($provider === 'disabled' || $token === '') {
            return false;
        }

        $target = self::normalizePhone($phone);
        if ($target === '') {
            return false;
        }

        try {
            $client = Services::curlrequest(['timeout' => 8, 'http_errors' => false]);

            if ($provider === 'fonnte') {
                $url = $cfg['wa_endpoint'] ?: 'https://api.fonnte.com/send';
                $res = $client->post($url, [
                    'headers'     => ['Authorization' => $token],
                    'form_params' => ['target' => $target, 'message' => $message],
                ]);
                return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
            }

            if ($provider === 'wablas') {
                $url = $cfg['wa_endpoint'] ?: 'https://pati.wablas.com/api/send-message';
                $res = $client->post($url, [
                    'headers'     => ['Authorization' => $token],
                    'form_params' => ['phone' => $target, 'message' => $message],
                ]);
                return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
            }

            if ($provider === 'custom_webhook' && $cfg['wa_endpoint'] !== '') {
                $res = $client->post($cfg['wa_endpoint'], [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json'],
                    'json'    => ['target' => $target, 'message' => $message],
                ]);
                return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
            }
        } catch (\Throwable $e) {
            log_message('warning', 'NotificationService WA error: ' . $e->getMessage());
        }

        return false;
    }

    public function sendEmail(string $toEmail, string $subject, string $htmlBody): bool
    {
        $cfg = $this->getConfig();
        if (! $cfg['email_enabled'] || ! filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            $email = Services::email();
            if ($cfg['email_from'] !== '') {
                $email->setFrom($cfg['email_from'], $cfg['email_from_name']);
            }
            $email->setTo($toEmail);
            $email->setSubject($subject);
            $email->setMessage($htmlBody);
            $email->setMailType('html');
            return (bool) $email->send(false);
        } catch (\Throwable $e) {
            log_message('warning', 'NotificationService Email error: ' . $e->getMessage());
            return false;
        }
    }

    public function notifyInvoiceApproved(array $user, array $order, string $expiryLabel): void
    {
        $text = "Halo {$user['full_name']},\n\n"
            . "Pembayaran invoice *{$order['invoice_code']}* ({$order['package_label']}) telah *DISETUJUI*.\n"
            . "Masa aktif akun @{$user['username']} kini: *{$expiryLabel}*.\n\n"
            . "Selamat belajar dan semoga lolos seleksi CASN!\n— CASNEXAM";

        if (! empty($user['phone_number'])) {
            $this->sendWhatsapp((string) $user['phone_number'], $text);
        }
        if (! empty($user['email'])) {
            $this->sendEmail((string) $user['email'], 'Pembayaran Disetujui — ' . $order['invoice_code'], nl2br(esc($text)));
        }
    }

    public function notifyHardwareApproved(array $user, string $newHardwareCode): void
    {
        $text = "Halo {$user['full_name']},\n\n"
            . "Pengajuan pendaftaran/ganti perangkat untuk akun @{$user['username']} telah *DISETUJUI*.\n"
            . "Perangkat terdaftar baru: *{$newHardwareCode}*.\n"
            . "Anda kini dapat langsung login di CASNEXAM.";

        if (! empty($user['phone_number'])) {
            $this->sendWhatsapp((string) $user['phone_number'], $text);
        }
        if (! empty($user['email'])) {
            $this->sendEmail((string) $user['email'], 'Pengajuan Perangkat Disetujui — CASNEXAM', nl2br(esc($text)));
        }
    }

    public function notifyExpiryReminder(array $user): bool
    {
        $text = "Halo {$user['full_name']},\n\n"
            . "Pengingat: Masa aktif akun CASNEXAM (@{$user['username']}) akan berakhir pada *{$user['expires_at']}*.\n"
            . "Segera perpanjang akses agar riwayat latihan & streak belajar Anda tetap berlanjut:\n"
            . site_url('langganan');

        $okWa = ! empty($user['phone_number']) && $this->sendWhatsapp((string) $user['phone_number'], $text);
        $okEm = ! empty($user['email']) && $this->sendEmail((string) $user['email'], 'Pengingat Masa Aktif Akun CASNEXAM (H-1)', nl2br(esc($text)));

        return $okWa || $okEm;
    }

    public static function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';
        if (strlen($digits) < 8) {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (! str_starts_with($digits, '62')) {
            return '62' . $digits;
        }
        return $digits;
    }
}

