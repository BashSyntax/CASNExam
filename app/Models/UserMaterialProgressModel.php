<?php

namespace App\Models;

use CodeIgniter\Model;

class UserMaterialProgressModel extends Model
{
    protected $table         = 'user_material_progress';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'material_id', 'is_completed', 'read_count', 'last_read_at', 'completed_at',
    ];

    public function getMapByUser(int $userId): array
    {
        $rows = $this->where('user_id', $userId)->findAll();
        $map  = [];
        foreach ($rows as $r) {
            $map[(int) $r['material_id']] = $r;
        }
        return $map;
    }

    public function recordRead(int $userId, int $materialId): array
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->where('user_id', $userId)->where('material_id', $materialId)->first();

        if ($existing) {
            $this->update((int) $existing['id'], [
                'read_count'   => ((int) $existing['read_count']) + 1,
                'last_read_at' => $now,
            ]);
            return $this->find((int) $existing['id']);
        }

        $id = (int) $this->insert([
            'user_id'      => $userId,
            'material_id'  => $materialId,
            'is_completed' => 0,
            'read_count'   => 1,
            'last_read_at' => $now,
            'completed_at' => null,
        ], true);

        return $this->find($id);
    }

    public function toggleComplete(int $userId, int $materialId): bool
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->where('user_id', $userId)->where('material_id', $materialId)->first();

        if ($existing) {
            $next = (int) $existing['is_completed'] === 1 ? 0 : 1;
            $this->update((int) $existing['id'], [
                'is_completed' => $next,
                'last_read_at' => $now,
                'completed_at' => $next === 1 ? $now : null,
            ]);
            return $next === 1;
        }

        $this->insert([
            'user_id'      => $userId,
            'material_id'  => $materialId,
            'is_completed' => 1,
            'read_count'   => 1,
            'last_read_at' => $now,
            'completed_at' => $now,
        ]);

        return true;
    }

    public function countCompletedByUser(int $userId): int
    {
        try {
            return $this->where('user_id', $userId)->where('is_completed', 1)->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

