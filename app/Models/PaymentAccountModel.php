<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentAccountModel extends Model
{
    protected $table         = 'payment_accounts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'account_type',
        'account_number',
        'account_holder',
        'note',
        'sort_order',
        'is_active',
    ];

    public function getActiveAccounts(): array
    {
        try {
            return $this->where('is_active', 1)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getAllOrdered(): array
    {
        try {
            return $this->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

