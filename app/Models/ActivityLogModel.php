<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'action', 'module', 'description',
        'reference_type', 'reference_id', 'metadata',
        'ip_address', 'user_agent', 'created_at',
    ];

    public function getFilteredBuilder(array $filters = [])
    {
        $builder = $this->select('activity_logs.*, u.full_name, u.username, u.role')
            ->join('users AS u', 'u.id = activity_logs.user_id', 'left');

        if (! empty($filters['user_id'])) {
            $builder->where('activity_logs.user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['module'])) {
            $builder->where('activity_logs.module', $filters['module']);
        }

        if (! empty($filters['action'])) {
            $builder->where('activity_logs.action', $filters['action']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('activity_logs.description', $q)
                ->orLike('activity_logs.action', $q)
                ->orLike('u.full_name', $q)
                ->orLike('u.username', $q)
                ->groupEnd();
        }

        return $builder->orderBy('activity_logs.id', 'DESC');
    }

    public function getRecentByUser(int $userId, int $limit = 15): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }
}

