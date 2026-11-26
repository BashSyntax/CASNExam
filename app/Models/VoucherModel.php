<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table         = 'vouchers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
        'owner_user_id',
        'commission_percent',
        'created_by',
    ];

    public function findByCode(string $code): ?array
    {
        $norm = strtoupper(trim($code));
        if ($norm === '') {
            return null;
        }
        return $this->where('code', $norm)->first();
    }

    public function evaluate(string $code, int $basePrice, int $packageDays = 0): array
    {
        $norm = strtoupper(trim($code));
        if ($norm === '') {
            return [
                'valid'           => false,
                'error'           => 'Kode voucher kosong.',
                'voucher'         => null,
                'discount_amount' => 0,
                'bonus_days'      => 0,
                'final_amount'    => $basePrice,
            ];
        }

        $voucher = $this->findByCode($norm);
        if (! $voucher) {
            return [
                'valid'           => false,
                'error'           => 'Kode voucher "' . $norm . '" tidak ditemukan.',
                'voucher'         => null,
                'discount_amount' => 0,
                'bonus_days'      => 0,
                'final_amount'    => $basePrice,
            ];
        }

        if ((int) $voucher['is_active'] !== 1) {
            return [
                'valid'           => false,
                'error'           => 'Kode voucher "' . $norm . '" sedang nonaktif.',
                'voucher'         => $voucher,
                'discount_amount' => 0,
                'bonus_days'      => 0,
                'final_amount'    => $basePrice,
            ];
        }

        if (! empty($voucher['expires_at']) && strtotime((string) $voucher['expires_at']) < time()) {
            return [
                'valid'           => false,
                'error'           => 'Kode voucher "' . $norm . '" sudah kedaluwarsa.',
                'voucher'         => $voucher,
                'discount_amount' => 0,
                'bonus_days'      => 0,
                'final_amount'    => $basePrice,
            ];
        }

        if ($voucher['max_uses'] !== null && (int) $voucher['used_count'] >= (int) $voucher['max_uses']) {
            return [
                'valid'           => false,
                'error'           => 'Kuota penggunaan voucher "' . $norm . '" sudah habis.',
                'voucher'         => $voucher,
                'discount_amount' => 0,
                'bonus_days'      => 0,
                'final_amount'    => $basePrice,
            ];
        }

        $discountAmount = 0;
        $bonusDays      = 0;
        $val            = (int) $voucher['discount_value'];

        switch ($voucher['discount_type']) {
            case 'percent':
                $pct            = min(100, max(0, $val));
                $discountAmount = (int) round($basePrice * ($pct / 100));
                break;
            case 'fixed':
                $discountAmount = min($basePrice, max(0, $val));
                break;
            case 'bonus_days':
                if ($packageDays === 0) {
                    return [
                        'valid'           => false,
                        'error'           => 'Voucher bonus hari hanya berlaku untuk paket berdurasi (bukan Unlimited).',
                        'voucher'         => $voucher,
                        'discount_amount' => 0,
                        'bonus_days'      => 0,
                        'final_amount'    => $basePrice,
                    ];
                }
                $bonusDays = max(1, $val);
                break;
        }

        $finalAmount = max(0, $basePrice - $discountAmount);

        return [
            'valid'           => true,
            'error'           => null,
            'voucher'         => $voucher,
            'discount_amount' => $discountAmount,
            'bonus_days'      => $bonusDays,
            'final_amount'    => $finalAmount,
            'benefit_label'   => self::formatBenefit($voucher),
        ];
    }

    public function incrementUsage(string $code): void
    {
        $voucher = $this->findByCode($code);
        if ($voucher) {
            $this->update((int) $voucher['id'], [
                'used_count' => (int) $voucher['used_count'] + 1,
            ]);
        }
    }

    public static function formatBenefit(array $voucher): string
    {
        $val = (int) ($voucher['discount_value'] ?? 0);
        return match ($voucher['discount_type'] ?? '') {
            'percent'    => 'Diskon ' . min(100, $val) . '%',
            'fixed'      => 'Potongan ' . SubscriptionPackageModel::formatRupiah($val),
            'bonus_days' => 'Bonus +' . $val . ' Hari',
            default      => '-',
        };
    }

    /** @var array<int, bool> */
    private static array $assignedCache = [];

    /**
     * Quick check whether a user has at least 1 voucher assigned by Admin.
     * Cached per request to avoid duplicate queries across navbar layout and dashboard.
     */
    public function hasAssignedVouchers(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        if (array_key_exists($userId, self::$assignedCache)) {
            return self::$assignedCache[$userId];
        }
        try {
            $exists = $this->db->table($this->table)
                ->select('id')
                ->where('owner_user_id', $userId)
                ->limit(1)
                ->get()
                ->getRowArray() !== null;
            self::$assignedCache[$userId] = $exists;
            return $exists;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Fetch all vouchers with assigned partner user info & real-time order statistics.
     */
    public function getAllWithOwnerAndStats(): array
    {
        $vouchers = $this->select('vouchers.*, u.username AS owner_username, u.full_name AS owner_full_name')
            ->join('users AS u', 'u.id = vouchers.owner_user_id', 'left')
            ->orderBy('vouchers.id', 'DESC')
            ->findAll();

        return $this->attachOrderStats($vouchers);
    }

    /**
     * Fetch vouchers assigned to a specific affiliate/partner user with order statistics.
     */
    public function getPartnerVouchersWithStats(int $ownerUserId): array
    {
        $vouchers = $this->select('vouchers.*, u.username AS owner_username, u.full_name AS owner_full_name')
            ->join('users AS u', 'u.id = vouchers.owner_user_id', 'left')
            ->where('vouchers.owner_user_id', $ownerUserId)
            ->orderBy('vouchers.id', 'DESC')
            ->findAll();

        return $this->attachOrderStats($vouchers);
    }

    /**
     * Build detailed usage & commission report for a single voucher (Admin) or list of vouchers (Partner).
     *
     * @param list<array<string,mixed>> $vouchers
     * @return array{orders:array, summary:array}
     */
    public function buildUsageReportForVouchers(array $vouchers): array
    {
        if ($vouchers === []) {
            return [
                'orders'  => [],
                'summary' => [
                    'total_orders'       => 0,
                    'valid_orders'       => 0,
                    'pending_orders'     => 0,
                    'rejected_orders'    => 0,
                    'valid_revenue'      => 0,
                    'total_discount'     => 0,
                    'commission_amount'  => 0,
                ],
            ];
        }

        $codeMap = [];
        $codes   = [];
        foreach ($vouchers as $v) {
            $c = strtoupper((string) $v['code']);
            $codeMap[$c] = $v;
            $codes[]     = $c;
        }

        $rows = $this->db->table('subscription_orders AS so')
            ->select('so.*, u.full_name AS buyer_name, u.username AS buyer_username, u.email AS buyer_email')
            ->join('users AS u', 'u.id = so.user_id', 'left')
            ->whereIn('so.voucher_code', $codes)
            ->orderBy('so.id', 'DESC')
            ->get()
            ->getResultArray();

        $summary = [
            'total_orders'      => 0,
            'valid_orders'      => 0,
            'pending_orders'    => 0,
            'rejected_orders'   => 0,
            'valid_revenue'     => 0,
            'total_discount'    => 0,
            'commission_amount' => 0,
        ];

        foreach ($rows as &$r) {
            $code    = strtoupper((string) ($r['voucher_code'] ?? ''));
            $vInfo   = $codeMap[$code] ?? null;
            $commPct = (float) ($vInfo['commission_percent'] ?? 0);
            $finalRp = (int) ($r['final_amount'] ?? 0);
            $isValid = ($r['status'] ?? '') === 'approved';
            $commRp  = $isValid && $commPct > 0 ? (int) round($finalRp * ($commPct / 100)) : 0;

            $r['commission_percent'] = $commPct;
            $r['commission_amount']  = $commRp;

            $summary['total_orders']++;
            if ($isValid) {
                $summary['valid_orders']++;
                $summary['valid_revenue']     += $finalRp;
                $summary['total_discount']    += (int) ($r['discount_amount'] ?? 0);
                $summary['commission_amount'] += $commRp;
            } elseif (in_array((string) ($r['status'] ?? ''), ['pending', 'waiting_verification'], true)) {
                $summary['pending_orders']++;
            } else {
                $summary['rejected_orders']++;
            }
        }
        unset($r);

        return [
            'orders'  => $rows,
            'summary' => $summary,
        ];
    }

    /**
     * Attach aggregated valid/total orders, valid revenue, and estimated partner commission per voucher.
     */
    private function attachOrderStats(array $vouchers): array
    {
        if ($vouchers === []) {
            return [];
        }

        $codes = array_values(array_unique(array_map(
            static fn ($v) => strtoupper((string) $v['code']),
            $vouchers
        )));

        $aggRows = $this->db->table('subscription_orders')
            ->select("UPPER(voucher_code) AS vcode,
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS valid_orders,
                SUM(CASE WHEN status IN ('pending','waiting_verification') THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN status = 'approved' THEN final_amount ELSE 0 END) AS valid_revenue")
            ->whereIn('voucher_code', $codes)
            ->groupBy('UPPER(voucher_code)', false)
            ->get()
            ->getResultArray();

        $statsMap = [];
        foreach ($aggRows as $ar) {
            $statsMap[(string) $ar['vcode']] = $ar;
        }

        foreach ($vouchers as &$v) {
            $c       = strtoupper((string) $v['code']);
            $st      = $statsMap[$c] ?? null;
            $rev     = (int) ($st['valid_revenue'] ?? 0);
            $commPct = (float) ($v['commission_percent'] ?? 0);

            $v['stat_total_orders']   = (int) ($st['total_orders'] ?? 0);
            $v['stat_valid_orders']   = (int) ($st['valid_orders'] ?? 0);
            $v['stat_pending_orders'] = (int) ($st['pending_orders'] ?? 0);
            $v['stat_valid_revenue']  = $rev;
            $v['stat_commission_rp']  = (! empty($v['owner_user_id']) && $commPct > 0)
                ? (int) round($rev * ($commPct / 100))
                : 0;
        }
        unset($v);

        return $vouchers;
    }
}

