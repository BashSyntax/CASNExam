<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherPayoutModel extends Model
{
    protected $table         = 'voucher_payouts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'voucher_id',
        'owner_user_id',
        'amount',
        'payment_channel',
        'note',
        'paid_at',
        'created_by',
        'created_at',
    ];

    public function getByVoucherId(int $voucherId): array
    {
        try {
            return $this->select('voucher_payouts.*, a.username AS admin_username')
                ->join('users AS a', 'a.id = voucher_payouts.created_by', 'left')
                ->where('voucher_payouts.voucher_id', $voucherId)
                ->orderBy('voucher_payouts.paid_at', 'DESC')
                ->orderBy('voucher_payouts.id', 'DESC')
                ->findAll(100);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getByOwnerUserId(int $ownerUserId, ?int $voucherId = null): array
    {
        try {
            $builder = $this->select('voucher_payouts.*, v.code AS voucher_code, a.username AS admin_username')
                ->join('vouchers AS v', 'v.id = voucher_payouts.voucher_id', 'left')
                ->join('users AS a', 'a.id = voucher_payouts.created_by', 'left')
                ->where('voucher_payouts.owner_user_id', $ownerUserId);

            if ($voucherId !== null && $voucherId > 0) {
                $builder->where('voucher_payouts.voucher_id', $voucherId);
            }

            return $builder->orderBy('voucher_payouts.paid_at', 'DESC')
                ->orderBy('voucher_payouts.id', 'DESC')
                ->findAll(100);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getTotalPaidForVoucher(int $voucherId): int
    {
        try {
            $row = $this->selectSum('amount', 'total_paid')
                ->where('voucher_id', $voucherId)
                ->first();
            return (int) ($row['total_paid'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getTotalPaidForOwner(int $ownerUserId, ?int $voucherId = null): int
    {
        try {
            $builder = $this->selectSum('amount', 'total_paid')
                ->where('owner_user_id', $ownerUserId);
            if ($voucherId !== null && $voucherId > 0) {
                $builder->where('voucher_id', $voucherId);
            }
            $row = $builder->first();
            return (int) ($row['total_paid'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

