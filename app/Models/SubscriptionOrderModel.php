<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionOrderModel extends Model
{
    protected $table         = 'subscription_orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'invoice_code',
        'user_id',
        'package_id',
        'package_key',
        'package_label',
        'days',
        'bonus_days',
        'base_price',
        'discount_amount',
        'final_amount',
        'voucher_code',
        'payment_method',
        'proof_path',
        'proof_note',
        'status',
        'reviewed_by',
        'review_note',
        'paid_at',
        'reviewed_at',
        'new_expires_at',
        'gateway_provider',
        'gateway_reference',
        'gateway_checkout_url',
    ];

    public function generateInvoiceCode(): string
    {
        $prefix = 'INV-' . date('ymd') . '-';
        for ($i = 0; $i < 10; $i++) {
            $suffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $code   = $prefix . $suffix;
            if (! $this->where('invoice_code', $code)->first()) {
                return $code;
            }
        }
        return $prefix . strtoupper(substr(md5((string) microtime(true)), 0, 6));
    }

    public function getUserOrders(int $userId, int $limit = 30): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    public function countPendingVerification(): int
    {
        try {
            return (int) $this->whereIn('status', ['pending', 'waiting_verification'])->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getFilteredWithUser(array $filters = [], int $limit = 100): array
    {
        $builder = $this->db->table('subscription_orders AS o')
            ->select('o.*, u.username, u.full_name, u.email, u.hardware_code, u.expires_at AS user_expires_at, r.username AS reviewer_username')
            ->join('users AS u', 'u.id = o.user_id', 'left')
            ->join('users AS r', 'r.id = o.reviewed_by', 'left');

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $builder->where('o.status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('o.invoice_code', $q)
                ->orLike('u.username', $q)
                ->orLike('u.full_name', $q)
                ->orLike('o.voucher_code', $q)
                ->orLike('o.package_label', $q)
                ->groupEnd();
        }

        return $builder->orderBy('o.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getRevenueStats(): array
    {
        $approvedRows = $this->db->table('subscription_orders AS o')
            ->select('o.final_amount, o.package_key, o.package_label, o.paid_at, o.reviewed_at, o.created_at')
            ->where('o.status', 'approved')
            ->get()
            ->getResultArray();

        $todayStr = date('Y-m-d');
        $monthStr = date('Y-m');

        $totalRevenue  = 0;
        $todayRevenue  = 0;
        $monthRevenue  = 0;
        $todayOrders   = 0;
        $monthOrders   = 0;
        $byPackage     = [];
        $dailyMap      = [];

        // Initialize last 14 days map
        for ($i = 13; $i >= 0; $i--) {
            $dayKey            = date('Y-m-d', strtotime("-{$i} days"));
            $dailyMap[$dayKey] = ['date' => $dayKey, 'label' => date('d M', strtotime($dayKey)), 'revenue' => 0, 'orders' => 0];
        }

        foreach ($approvedRows as $row) {
            $amt    = (int) ($row['final_amount'] ?? 0);
            $tsDate = substr((string) ($row['paid_at'] ?: $row['reviewed_at'] ?: $row['created_at']), 0, 10);

            $totalRevenue += $amt;

            if ($tsDate === $todayStr) {
                $todayRevenue += $amt;
                $todayOrders++;
            }
            if (substr($tsDate, 0, 7) === $monthStr) {
                $monthRevenue += $amt;
                $monthOrders++;
            }

            if (isset($dailyMap[$tsDate])) {
                $dailyMap[$tsDate]['revenue'] += $amt;
                $dailyMap[$tsDate]['orders']++;
            }

            $pKey = (string) ($row['package_key'] ?: 'other');
            if (! isset($byPackage[$pKey])) {
                $byPackage[$pKey] = [
                    'package_key'   => $pKey,
                    'package_label' => (string) ($row['package_label'] ?: $pKey),
                    'count'         => 0,
                    'revenue'       => 0,
                ];
            }
            $byPackage[$pKey]['count']++;
            $byPackage[$pKey]['revenue'] += $amt;
        }

        usort($byPackage, static fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        $waitingCount = (int) $this->where('status', 'waiting_verification')->countAllResults();
        $pendingCount = (int) $this->where('status', 'pending')->countAllResults();

        return [
            'total_revenue'  => $totalRevenue,
            'today_revenue'  => $todayRevenue,
            'month_revenue'  => $monthRevenue,
            'total_approved' => count($approvedRows),
            'today_orders'   => $todayOrders,
            'month_orders'   => $monthOrders,
            'waiting_count'  => $waitingCount,
            'pending_count'  => $pendingCount,
            'by_package'     => $byPackage,
            'daily_series'   => array_values($dailyMap),
        ];
    }

    public static function applyExtensionToUser(UserModel $userModel, array $user, int $days, int $bonusDays = 0): array
    {
        $nowTs = time();
        if ($days === 0) {
            $newExpires = null;
            $labelHasil = 'Unlimited (Tanpa Batas)';
        } else {
            $totalDays    = $days + max(0, $bonusDays);
            $currentExpTs = ! empty($user['expires_at']) ? strtotime((string) $user['expires_at']) : false;
            $baseTs       = ($currentExpTs !== false && $currentExpTs > $nowTs) ? $currentExpTs : $nowTs;
            $newExpires   = date('Y-m-d H:i:s', $baseTs + ($totalDays * 86400));
            $labelHasil   = 's.d. ' . $newExpires;
        }

        $userModel->update((int) $user['id'], [
            'expires_at' => $newExpires,
            'is_active'  => 1,
        ]);

        return [
            'new_expires_at' => $newExpires,
            'label'          => $labelHasil,
        ];
    }

    public static function statusMeta(string $status): array
    {
        return match ($status) {
            'pending'              => ['label' => 'Belum Upload Bukti', 'color' => 'secondary', 'icon' => 'bi-hourglass-split'],
            'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'color' => 'warning', 'icon' => 'bi-clock-history'],
            'approved'             => ['label' => 'Lunas & Aktif', 'color' => 'success', 'icon' => 'bi-check-circle-fill'],
            'rejected'             => ['label' => 'Ditolak', 'color' => 'danger', 'icon' => 'bi-x-circle-fill'],
            'cancelled'            => ['label' => 'Dibatalkan', 'color' => 'dark', 'icon' => 'bi-slash-circle'],
            default                => ['label' => ucfirst($status), 'color' => 'secondary', 'icon' => 'bi-receipt'],
        };
    }

    public static function statusBadge(string $status): array
    {
        return self::statusMeta($status);
    }
}

