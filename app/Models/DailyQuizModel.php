<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyQuizModel extends Model
{
    protected $table         = 'daily_quizzes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'quiz_date', 'question_ids', 'answers_json',
        'total_questions', 'correct_count', 'total_score', 'max_score',
        'status', 'started_at', 'completed_at',
    ];

    public function getTodayQuiz(int $userId): ?array
    {
        return $this->where('user_id', $userId)
            ->where('quiz_date', date('Y-m-d'))
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function getRecentHistory(int $userId, int $limit = 14): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('quiz_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * Build last 7 days calendar strip indicating which dates the user completed Daily Quiz.
     */
    public function getLast7DaysStatus(int $userId): array
    {
        $completedDates = [];
        try {
            $since = date('Y-m-d', strtotime('-6 days'));
            $rows  = $this->select('quiz_date')
                ->where('user_id', $userId)
                ->where('status', 'completed')
                ->where('quiz_date >=', $since)
                ->findAll();
            foreach ($rows as $r) {
                $completedDates[(string) $r['quiz_date']] = true;
            }
        } catch (\Throwable $e) {
            // ignore if table not migrated yet
        }

        $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $days      = [];
        for ($i = 6; $i >= 0; $i--) {
            $ts   = strtotime("-{$i} days");
            $date = date('Y-m-d', $ts);
            $days[] = [
                'date'      => $date,
                'label'     => $dayLabels[(int) date('w', $ts)],
                'day_num'   => date('d', $ts),
                'is_today'  => $i === 0,
                'completed' => ! empty($completedDates[$date]),
            ];
        }

        return $days;
    }

    /**
     * Compute active streak and update users table upon completing today's quiz.
     */
    public static function recordCompletionStreak(int $userId): array
    {
        $userModel = new UserModel();
        $user      = $userModel->find($userId);
        if (! $user) {
            return ['daily_streak' => 1, 'longest_streak' => 1];
        }

        $today     = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $lastDate  = (string) ($user['last_daily_quiz_date'] ?? '');
        $current   = (int) ($user['daily_streak'] ?? 0);
        $longest   = (int) ($user['longest_streak'] ?? 0);

        if ($lastDate === $today) {
            $newStreak = max(1, $current);
        } elseif ($lastDate === $yesterday) {
            $newStreak = $current + 1;
        } else {
            $newStreak = 1;
        }

        $newLongest = max($longest, $newStreak);

        $userModel->update($userId, [
            'daily_streak'         => $newStreak,
            'longest_streak'       => $newLongest,
            'last_daily_quiz_date' => $today,
        ]);

        session()->set('user_daily_streak', $newStreak);

        return [
            'daily_streak'   => $newStreak,
            'longest_streak' => $newLongest,
        ];
    }

    public static function getLiveStreakInfo(?array $user): array
    {
        if (! $user) {
            return ['daily_streak' => 0, 'longest_streak' => 0, 'done_today' => false];
        }

        $today     = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $lastDate  = (string) ($user['last_daily_quiz_date'] ?? '');
        $doneToday = ($lastDate === $today);

        $liveStreak = ($lastDate === $today || $lastDate === $yesterday)
            ? (int) ($user['daily_streak'] ?? 0)
            : 0;

        return [
            'daily_streak'   => $liveStreak,
            'longest_streak' => (int) ($user['longest_streak'] ?? 0),
            'done_today'     => $doneToday,
        ];
    }
}

