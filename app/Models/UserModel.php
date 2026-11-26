<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const MAX_FAILED_LOGINS = 5;
    public const LOCKOUT_MINUTES   = 10;

    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'full_name', 'username', 'email', 'phone_number', 'password_hash', 'role',
        'target_formasi', 'leaderboard_anonymous', 'referral_code', 'referred_by', 'referral_bonus_days_earned',
        'hardware_code', 'hardware_label', 'hardware_bound_at',
        'enforce_hardware_lock', 'active_session_token', 'failed_login_attempts',
        'locked_until', 'last_login_at', 'last_login_ip', 'registered_ip', 'login_count',
        'is_active', 'expires_at', 'daily_streak', 'longest_streak', 'last_daily_quiz_date',
    ];

    public function findByIdentity(string $identity): ?array
    {
        $clean = strtolower(trim($identity));
        return $this->groupStart()
            ->where('LOWER(username)', $clean)
            ->orWhere('LOWER(email)', $clean)
            ->groupEnd()
            ->first();
    }

    public function findByHardwareCode(string $hardwareCode, ?int $excludeUserId = null): ?array
    {
        $clean = strtoupper(trim($hardwareCode));
        if ($clean === '') {
            return null;
        }

        $builder = $this->where('UPPER(hardware_code)', $clean);
        if ($excludeUserId !== null && $excludeUserId > 0) {
            $builder->where('id !=', $excludeUserId);
        }

        return $builder->first();
    }

    /**
     * Normalize Indonesian/international WhatsApp phone number to canonical digits (e.g. 628123456789).
     * Returns null if empty or invalid (< 9 or > 15 digits).
     */
    public static function normalizePhone(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        $digits = preg_replace('/[^0-9]/', '', trim($raw)) ?? '';
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0062')) {
            $digits = '62' . substr($digits, 4);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        if (strlen($digits) < 10 || strlen($digits) > 15) {
            return null;
        }

        return $digits;
    }

    public function findByPhone(string $rawPhone, ?int $excludeUserId = null): ?array
    {
        $norm = self::normalizePhone($rawPhone);
        if ($norm === null) {
            return null;
        }

        $variants = [$norm, '+' . $norm];
        if (str_starts_with($norm, '62')) {
            $variants[] = '0' . substr($norm, 2);
        }

        $builder = $this->whereIn('phone_number', $variants);
        if ($excludeUserId !== null && $excludeUserId > 0) {
            $builder->where('id !=', $excludeUserId);
        }

        return $builder->first();
    }

    /**
     * Check whether an IP address has reached the self-registration quota within the configured window.
     *
     * @return array{blocked:bool, count:int, max:int, hours:int, retry_after_seconds:int}
     */
    public function checkIpRegistrationLimit(string $ipAddress, int $maxAccounts, int $windowHours): array
    {
        $ip = trim($ipAddress);
        if ($ip === '' || $maxAccounts <= 0 || $windowHours <= 0) {
            return [
                'blocked'             => false,
                'count'               => 0,
                'max'                 => $maxAccounts,
                'hours'               => $windowHours,
                'retry_after_seconds' => 0,
            ];
        }

        $cutoffTs = time() - ($windowHours * 3600);
        $cutoff   = date('Y-m-d H:i:s', $cutoffTs);

        $rows = $this->select('id, created_at')
            ->where('registered_ip', $ip)
            ->where('created_at >=', $cutoff)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $count   = count($rows);
        $blocked = $count >= $maxAccounts;
        $retry   = 0;

        if ($blocked && isset($rows[0]['created_at'])) {
            $oldestTs = strtotime((string) $rows[0]['created_at']);
            if ($oldestTs !== false) {
                $retry = max(60, ($oldestTs + ($windowHours * 3600)) - time());
            }
        }

        return [
            'blocked'             => $blocked,
            'count'               => $count,
            'max'                 => $maxAccounts,
            'hours'               => $windowHours,
            'retry_after_seconds' => $retry,
        ];
    }

    public function isExpired(array $user): bool
    {
        if (empty($user['expires_at'])) {
            return false;
        }
        $ts = strtotime((string) $user['expires_at']);
        return $ts !== false && $ts < time();
    }

    public function isLockedOut(array $user): bool
    {
        if (empty($user['locked_until'])) {
            return false;
        }
        $ts = strtotime((string) $user['locked_until']);
        return $ts !== false && $ts > time();
    }

    public function remainingLockMinutes(array $user): int
    {
        if (empty($user['locked_until'])) {
            return 0;
        }
        $diff = strtotime((string) $user['locked_until']) - time();
        return $diff > 0 ? (int) ceil($diff / 60) : 0;
    }

    public function recordFailedLogin(int $userId): array
    {
        $user = $this->find($userId);
        if (! $user) {
            return ['attempts' => 0, 'locked' => false];
        }

        // If a previous lock already expired, restart counter from 1
        $prevAttempts = (int) ($user['failed_login_attempts'] ?? 0);
        if (! empty($user['locked_until']) && strtotime((string) $user['locked_until']) <= time()) {
            $prevAttempts = 0;
        }

        $attempts   = $prevAttempts + 1;
        $locked     = $attempts >= self::MAX_FAILED_LOGINS;
        $lockedUntil = $locked ? date('Y-m-d H:i:s', time() + (self::LOCKOUT_MINUTES * 60)) : null;

        $this->update($userId, [
            'failed_login_attempts' => $attempts,
            'locked_until'          => $lockedUntil,
        ]);

        return [
            'attempts'     => $attempts,
            'remaining'    => max(0, self::MAX_FAILED_LOGINS - $attempts),
            'locked'       => $locked,
            'locked_until' => $lockedUntil,
        ];
    }

    public function clearLoginLock(int $userId): void
    {
        $this->update($userId, [
            'failed_login_attempts' => 0,
            'locked_until'          => null,
        ]);
    }

    public function recordLogin(int $userId, string $ipAddress, ?string $sessionToken = null): void
    {
        $user = $this->find($userId);
        if (! $user) {
            return;
        }

        $data = [
            'last_login_at'         => date('Y-m-d H:i:s'),
            'last_login_ip'         => $ipAddress,
            'login_count'           => ((int) ($user['login_count'] ?? 0)) + 1,
            'failed_login_attempts' => 0,
            'locked_until'          => null,
        ];

        if ($sessionToken !== null) {
            $data['active_session_token'] = $sessionToken;
        }

        $this->update($userId, $data);
    }

    public function bindHardware(int $userId, string $hardwareCode, ?string $hardwareLabel = null): void
    {
        $this->update($userId, [
            'hardware_code'     => strtoupper(trim($hardwareCode)),
            'hardware_label'    => $hardwareLabel ? mb_substr(trim($hardwareLabel), 0, 175) : null,
            'hardware_bound_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
