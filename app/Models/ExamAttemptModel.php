<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamAttemptModel extends Model
{
    protected $table         = 'exam_attempts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'attempt_token', 'package_id', 'user_id', 'participant_name', 'question_order', 'status',
        'started_at', 'expires_at', 'finished_at', 'duration_seconds',
        'total_questions', 'answered_count', 'correct_count',
        'total_score', 'max_possible_score', 'twk_score', 'tiu_score',
        'tkp_score', 'other_score', 'is_passed', 'tab_switch_count',
    ];

    public function getRecentWithPackage(?int $userId = null, int $limit = 30): array
    {
        $builder = $this->select(
            'exam_attempts.*, ep.title AS package_title, ep.slug AS package_slug, '
            . 'ep.exam_group, ep.badge_color, u.username AS user_username'
        )
            ->join('exam_packages AS ep', 'ep.id = exam_attempts.package_id')
            ->join('users AS u', 'u.id = exam_attempts.user_id', 'left')
            ->orderBy('exam_attempts.id', 'DESC');

        if ($userId !== null) {
            $builder->where('exam_attempts.user_id', $userId);
        }

        return $builder->findAll($limit);
    }

    public function findByTokenWithPackage(string $token): ?array
    {
        return $this->select('exam_attempts.*, ep.title AS package_title, ep.slug AS package_slug, ep.exam_group, ep.duration_minutes, ep.passing_info, ep.badge_color')
            ->join('exam_packages AS ep', 'ep.id = exam_attempts.package_id')
            ->where('exam_attempts.attempt_token', $token)
            ->first();
    }

    public function getUserStats(int $userId): array
    {
        // Single SQL aggregate query instead of loading full rows + 2nd count query
        $row = $this->db->table($this->table)
            ->select(
                "COUNT(*) AS total_attempts, "
                . "SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed, "
                . "SUM(CASE WHEN status = 'completed' AND is_passed = 1 THEN 1 ELSE 0 END) AS passed, "
                . "MAX(CASE WHEN status = 'completed' THEN total_score ELSE 0 END) AS best_score, "
                . "AVG(CASE WHEN status = 'completed' AND max_possible_score > 0 THEN (total_score * 100.0) / max_possible_score ELSE NULL END) AS avg_pct",
                false
            )
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        return [
            'total_attempts' => (int) ($row['total_attempts'] ?? 0),
            'completed'      => (int) ($row['completed'] ?? 0),
            'passed'         => (int) ($row['passed'] ?? 0),
            'avg_pct'        => $row && $row['avg_pct'] !== null ? round((float) $row['avg_pct'], 1) : 0,
            'best_score'     => (int) ($row['best_score'] ?? 0),
        ];
    }
}
