<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'app_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['setting_key', 'setting_value', 'description', 'updated_by', 'updated_at'];

    /**
     * Request-scoped in-memory cache of all app_settings rows so multiple getValue() calls
     * across filters, controllers, and layouts only execute 1 SQL query total per request.
     *
     * @var array<string, string>|null
     */
    private static ?array $allCache = null;

    public static function clearCache(): void
    {
        self::$allCache = null;
    }

    private function ensureCacheLoaded(): void
    {
        if (self::$allCache !== null) {
            return;
        }
        self::$allCache = [];
        try {
            $rows = $this->db->table($this->table)
                ->select('setting_key, setting_value')
                ->get()
                ->getResultArray();
            foreach ($rows as $row) {
                self::$allCache[(string) $row['setting_key']] = (string) ($row['setting_value'] ?? '');
            }
        } catch (\Throwable $e) {
            self::$allCache = [];
        }
    }

    public function getValue(string $key, string $default = ''): string
    {
        $this->ensureCacheLoaded();
        return array_key_exists($key, self::$allCache) ? self::$allCache[$key] : $default;
    }

    public function isSelfRegistrationEnabled(): bool
    {
        return $this->getValue('allow_self_registration', '1') === '1';
    }

    public function getUiTheme(): string
    {
        $theme = strtolower(trim($this->getValue('ui_theme', 'bootstrap')));
        return in_array($theme, ['bootstrap', 'tailadmin'], true) ? $theme : 'bootstrap';
    }

    public function getHardwareBindMode(): string
    {
        $mode = $this->getValue('hardware_bind_mode', 'strict');
        return in_array($mode, ['strict', 'auto_first_login'], true) ? $mode : 'strict';
    }

    public function getAdminWhatsapp(): string
    {
        return $this->getValue('admin_whatsapp', '085155226633');
    }

    public function getAdminWhatsappFallback(): string
    {
        return $this->getValue('admin_whatsapp_fallback', '');
    }

    public function getWhatsappFallbackWaMeNumber(): string
    {
        $raw = $this->getAdminWhatsappFallback();
        if ($raw === '') {
            return '';
        }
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

    public static function normalizeWhatsappContact(string $raw): string
    {
        $val = trim($raw);
        if ($val === '') {
            return '';
        }

        // Support full wa.me URL paste (e.g. https://wa.me/Bashdev.id)
        if (preg_match('#^https?://(?:www\.)?wa\.me/([^/?\#]+)#i', $val, $m)) {
            $val = trim($m[1]);
        }

        // Phone number format (only digits, +, spaces, dashes)
        if (preg_match('/^[0-9+\s\-().]+$/', $val)) {
            return preg_replace('/[^0-9+]/', '', $val) ?? '';
        }

        // Username format (e.g. @Bashdev.id or Bashdev.id)
        $cleanUser = preg_replace('/[^a-zA-Z0-9._-]/', '', ltrim($val, '@')) ?? '';
        return $cleanUser !== '' ? '@' . $cleanUser : '';
    }

    public static function isValidWhatsappContact(string $raw): bool
    {
        $norm = self::normalizeWhatsappContact($raw);
        if ($norm === '') {
            return false;
        }

        if (str_starts_with($norm, '@')) {
            $uname = substr($norm, 1);
            return (bool) preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{2,63}$/', $uname);
        }

        $digits = preg_replace('/[^0-9]/', '', $norm) ?? '';
        return strlen($digits) >= 8 && strlen($digits) <= 16;
    }

    public function isWhatsappUsername(): bool
    {
        $norm = self::normalizeWhatsappContact($this->getAdminWhatsapp());
        return str_starts_with($norm, '@');
    }

    public function getWhatsappWaMeNumber(): string
    {
        $norm = self::normalizeWhatsappContact($this->getAdminWhatsapp());
        if ($norm === '') {
            return '6285155226633';
        }

        // Username WhatsApp -> strictly lowercase (used with api.whatsapp.com/send/?username=...&type=username)
        if (str_starts_with($norm, '@')) {
            return strtolower(substr($norm, 1));
        }

        // Phone number -> https://wa.me/6285155226633
        $digits = preg_replace('/[^0-9]/', '', $norm) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (! str_starts_with($digits, '62')) {
            return '62' . $digits;
        }
        return $digits;
    }

    public function getWhatsappPreviewUrl(): string
    {
        $target = $this->getWhatsappWaMeNumber();
        if ($this->isWhatsappUsername()) {
            return 'https://api.whatsapp.com/send/?username=' . rawurlencode($target) . '&type=username&app_absent=0';
        }
        return 'https://wa.me/' . $target;
    }

    public function getPaymentBankInfo(): string
    {
        return $this->getValue(
            'payment_bank_info',
            "Transfer Bank / E-Wallet:\n- BCA: 1234567890 a.n. Admin CASNEXAM\n- DANA / GoPay / OVO: 085155226633\nMohon sertakan kode invoice di berita transfer."
        );
    }

    public function getPaymentQrisImage(): string
    {
        return $this->getValue('payment_qris_image', '');
    }

    public function buildWhatsappUrl(string $message, bool $preferMobileFallback = false): string
    {
        $encoded = rawurlencode($message);
        if ($preferMobileFallback) {
            $fb = $this->getWhatsappFallbackWaMeNumber();
            if ($fb !== '') {
                return 'https://wa.me/' . $fb . '?text=' . $encoded;
            }
        }
        $target = $this->getWhatsappWaMeNumber();
        if ($this->isWhatsappUsername()) {
            return 'https://api.whatsapp.com/send/?text=' . $encoded . '&username=' . rawurlencode($target) . '&type=username&app_absent=0';
        }
        return 'https://wa.me/' . $target . '?text=' . $encoded;
    }

    public function getSelfRegisterTrialDays(): int
    {
        $days = (int) $this->getValue('self_register_trial_days', '1');
        return max(1, $days);
    }

    public function getRegisterIpMaxAccounts(): int
    {
        $val = (int) $this->getValue('register_ip_max_accounts', '1');
        return max(0, $val);
    }

    public function getRegisterIpLimitHours(): int
    {
        $val = (int) $this->getValue('register_ip_limit_hours', '24');
        return max(0, $val);
    }

    public static function getRenewalPackages(): array
    {
        try {
            $pkgModel = new SubscriptionPackageModel();
            $rows     = $pkgModel->getActivePackages();
            if ($rows !== []) {
                return $rows;
            }
        } catch (\Throwable $e) {
            // Fallback to default static packages before migration runs
        }

        return [
            [
                'id'          => null,
                'key'         => '1d',
                'package_key' => '1d',
                'days'        => 1,
                'label'       => '1 Hari',
                'price'       => 2000,
                'price_label' => 'Rp 2.000',
                'badge'       => 'Harian',
                'color'       => 'secondary',
                'description' => 'Akses penuh selama 24 jam.',
                'sort_order'  => 1,
                'is_active'   => 1,
            ],
            [
                'id'          => null,
                'key'         => '5d',
                'package_key' => '5d',
                'days'        => 5,
                'label'       => '5 Hari',
                'price'       => 5000,
                'price_label' => 'Rp 5.000',
                'badge'       => 'Hemat',
                'color'       => 'info',
                'description' => 'Persiapan intensif mingguan.',
                'sort_order'  => 2,
                'is_active'   => 1,
            ],
            [
                'id'          => null,
                'key'         => '15d',
                'package_key' => '15d',
                'days'        => 15,
                'label'       => '15 Hari',
                'price'       => 10000,
                'price_label' => 'Rp 10.000',
                'badge'       => 'Populer',
                'color'       => 'primary',
                'description' => 'Latihan rutin setengah bulan.',
                'sort_order'  => 3,
                'is_active'   => 1,
            ],
            [
                'id'          => null,
                'key'         => '30d',
                'package_key' => '30d',
                'days'        => 30,
                'label'       => '30 Hari',
                'price'       => 15000,
                'price_label' => 'Rp 15.000',
                'badge'       => 'Favorit',
                'color'       => 'warning',
                'description' => 'Akses penuh 1 bulan penuh.',
                'sort_order'  => 4,
                'is_active'   => 1,
            ],
            [
                'id'          => null,
                'key'         => 'unlimited',
                'package_key' => 'unlimited',
                'days'        => 0,
                'label'       => 'Unlimited (Tanpa Batas)',
                'price'       => 50000,
                'price_label' => 'Rp 50.000',
                'badge'       => 'Terbaik',
                'color'       => 'success',
                'description' => 'Sekali bayar, akses selamanya.',
                'sort_order'  => 5,
                'is_active'   => 1,
            ],
        ];
    }

    public function setValue(string $key, string $value, ?int $updatedBy = null, ?string $description = null): void
    {
        $existing = $this->where('setting_key', $key)->first();
        $data     = [
            'setting_value' => $value,
            'updated_by'    => $updatedBy,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($description !== null) {
            $data['description'] = $description;
        }

        if ($existing) {
            $this->update((int) $existing['id'], $data);
        } else {
            $data['setting_key'] = $key;
            $this->insert($data);
        }

        if (self::$allCache !== null) {
            self::$allCache[$key] = $value;
        }
    }
}
