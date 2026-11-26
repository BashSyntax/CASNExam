<?php

namespace App\Models;

use CodeIgniter\Model;

class AttemptAnswerModel extends Model
{
    protected $table         = 'attempt_answers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'attempt_id', 'question_id', 'selected_option', 'score_earned',
        'is_flagged', 'time_spent_seconds', 'answered_at',
    ];

    public function getMapByAttempt(int $attemptId): array
    {
        $rows = $this->where('attempt_id', $attemptId)->findAll();
        $map  = [];
        foreach ($rows as $row) {
            $map[(int) $row['question_id']] = $row;
        }
        return $map;
    }
}

