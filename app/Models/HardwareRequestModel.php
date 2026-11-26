<?php

namespace App\Models;

use CodeIgniter\Model;

class HardwareRequestModel extends Model
{
    protected $table         = 'hardware_change_requests';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'old_hardware_code', 'requested_hardware_code', 'requested_hardware_label',
        'reason', 'status', 'reviewed_by', 'review_note', 'reviewed_at', 'ip_address', 'created_at',
    ];

    public function getPendingWithUser(): array
    {
        return $this->select('hardware_change_requests.*, u.full_name, u.username, u.email, u.role')
            ->join('users AS u', 'u.id = hardware_change_requests.user_id')
            ->where('hardware_change_requests.status', 'pending')
            ->orderBy('hardware_change_requests.id', 'DESC')
            ->findAll();
    }

    public function getRecentWithUser(int $limit = 20): array
    {
        return $this->select('hardware_change_requests.*, u.full_name, u.username, r.username AS reviewer_username')
            ->join('users AS u', 'u.id = hardware_change_requests.user_id')
            ->join('users AS r', 'r.id = hardware_change_requests.reviewed_by', 'left')
            ->orderBy('hardware_change_requests.id', 'DESC')
            ->findAll($limit);
    }

    public function countPending(): int
    {
        try {
            return $this->where('status', 'pending')->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

