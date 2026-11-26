<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table         = 'password_reset_tokens';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'token', 'reset_code', 'status',
        'expires_at', 'used_at', 'ip_address', 'created_at',
    ];

    public function createTokenForUser(int $userId, string $ipAddress): array
    {
        // Invalidate previous pending tokens for this user
        $this->where('user_id', $userId)
            ->where('status', 'pending')
            ->set(['status' => 'expired'])
            ->update();

        $token     = bin2hex(random_bytes(24));
        $code      = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $now       = time();
        $expiresAt = date('Y-m-d H:i:s', $now + 3600); // 60 minutes

        $id = (int) $this->insert([
            'user_id'    => $userId,
            'token'      => $token,
            'reset_code' => $code,
            'status'     => 'pending',
            'expires_at' => $expiresAt,
            'ip_address' => $ipAddress,
            'created_at' => date('Y-m-d H:i:s', $now),
        ], true);

        return [
            'id'         => $id,
            'token'      => $token,
            'reset_code' => $code,
            'expires_at' => $expiresAt,
        ];
    }

    public function findValidByToken(string $token): ?array
    {
        $row = $this->where('token', trim($token))
            ->where('status', 'pending')
            ->first();

        if (! $row) {
            return null;
        }
        if (strtotime((string) $row['expires_at']) < time()) {
            $this->update((int) $row['id'], ['status' => 'expired']);
            return null;
        }
        return $row;
    }

    public function findValidByCodeAndIdentity(string $identity, string $code): ?array
    {
        $user = (new UserModel())->findByIdentity($identity);
        if (! $user) {
            return null;
        }

        $row = $this->where('user_id', (int) $user['id'])
            ->where('reset_code', trim($code))
            ->where('status', 'pending')
            ->orderBy('id', 'DESC')
            ->first();

        if (! $row || strtotime((string) $row['expires_at']) < time()) {
            return null;
        }
        return $row;
    }

    public function getPendingWithUser(): array
    {
        try {
            return $this->select('password_reset_tokens.*, u.full_name, u.username, u.email, u.phone_number')
                ->join('users AS u', 'u.id = password_reset_tokens.user_id')
                ->where('password_reset_tokens.status', 'pending')
                ->where('password_reset_tokens.expires_at >=', date('Y-m-d H:i:s'))
                ->orderBy('password_reset_tokens.id', 'DESC')
                ->findAll(20);
        } catch (\Throwable $e) {
            return [];
        }
    }
}

