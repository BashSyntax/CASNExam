<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\DailyQuizModel;
use App\Models\QuestionBookmarkModel;
use App\Models\QuestionModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class DailyQuiz extends BaseController
{
    public function index(): string
    {
        $userId        = (int) session()->get('user_id');
        $quizModel     = new DailyQuizModel();
        $userModel     = new UserModel();
        $questionModel = new QuestionModel();
        $bookmarkModel = new QuestionBookmarkModel();

        $user      = $userModel->find($userId);
        $streak    = DailyQuizModel::getLiveStreakInfo($user);
        $todayQuiz = $quizModel->getTodayQuiz($userId);
        $weekStrip = $quizModel->getLast7DaysStatus($userId);
        $history   = $quizModel->getRecentHistory($userId, 10);

        $questions = [];
        $answers   = [];
        if ($todayQuiz) {
            $qIds = json_decode((string) $todayQuiz['question_ids'], true) ?: [];
            if ($qIds !== []) {
                $rows = $questionModel->select(
                    'questions.*, c.code AS category_code, c.short_name AS category_short, '
                    . 'c.badge_color, c.scoring_type, t.name AS topic_name'
                )
                    ->join('categories AS c', 'c.id = questions.category_id')
                    ->join('topics AS t', 't.id = questions.topic_id')
                    ->whereIn('questions.id', $qIds)
                    ->findAll();

                $byId = [];
                foreach ($rows as $r) {
                    $byId[(int) $r['id']] = $r;
                }
                foreach ($qIds as $id) {
                    if (isset($byId[(int) $id])) {
                        $questions[] = $byId[(int) $id];
                    }
                }
            }
            $answers = json_decode((string) ($todayQuiz['answers_json'] ?? '{}'), true) ?: [];
        }

        return view('daily_quiz/index', [
            'title'         => 'Daily Quiz 10 Soal & Streak Belajar — CASNEXAM',
            'activeNav'     => 'daily_quiz',
            'streak'        => $streak,
            'todayQuiz'     => $todayQuiz,
            'questions'     => $questions,
            'answers'       => $answers,
            'weekStrip'     => $weekStrip,
            'history'       => $history,
            'bookmarkedMap' => $bookmarkModel->getBookmarkedIdsMap($userId),
        ]);
    }

    public function start(): RedirectResponse
    {
        $userId        = (int) session()->get('user_id');
        $quizModel     = new DailyQuizModel();
        $questionModel = new QuestionModel();

        $existing = $quizModel->getTodayQuiz($userId);
        if ($existing && $existing['status'] === 'in_progress') {
            return redirect()->to('/daily-quiz');
        }

        $requestedCount = (int) ($this->request->getPost('question_count') ?: 10);
        $count          = in_array($requestedCount, [5, 10], true) ? $requestedCount : 10;

        // Pick randomized mix of questions (prioritize SKD TWK/TIU/TKP, fallback to any)
        $allIds = $questionModel->select('id, score_a, score_b, score_c, score_d, score_e')->findAll();
        if ($allIds === []) {
            return redirect()->to('/daily-quiz')->with('error', 'Bank soal masih kosong.');
        }

        shuffle($allIds);
        $picked = array_slice($allIds, 0, min($count, count($allIds)));

        $qIds     = [];
        $maxScore = 0;
        foreach ($picked as $row) {
            $qIds[]    = (int) $row['id'];
            $maxScore += max(
                (int) $row['score_a'],
                (int) $row['score_b'],
                (int) $row['score_c'],
                (int) $row['score_d'],
                (int) $row['score_e']
            );
        }

        $quizModel->insert([
            'user_id'         => $userId,
            'quiz_date'       => date('Y-m-d'),
            'question_ids'    => json_encode($qIds),
            'answers_json'    => json_encode([]),
            'total_questions' => count($qIds),
            'correct_count'   => 0,
            'total_score'     => 0,
            'max_score'       => $maxScore,
            'status'          => 'in_progress',
            'started_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/daily-quiz')->with('info', 'Daily Quiz hari ini dimulai (' . count($qIds) . ' soal acak). Selamat mengerjakan!');
    }

    public function submit(): RedirectResponse
    {
        $userId        = (int) session()->get('user_id');
        $quizModel     = new DailyQuizModel();
        $questionModel = new QuestionModel();

        $quizId = (int) $this->request->getPost('quiz_id');
        $quiz   = $quizModel->where('id', $quizId)
            ->where('user_id', $userId)
            ->first();

        if (! $quiz) {
            return redirect()->to('/daily-quiz')->with('error', 'Sesi Daily Quiz tidak ditemukan.');
        }

        if ($quiz['status'] === 'completed') {
            return redirect()->to('/daily-quiz');
        }

        $submitted = (array) $this->request->getPost('answers');
        $qIds      = json_decode((string) $quiz['question_ids'], true) ?: [];

        $rows = $qIds !== [] ? $questionModel->whereIn('id', $qIds)->findAll() : [];
        $byId = [];
        foreach ($rows as $r) {
            $byId[(int) $r['id']] = $r;
        }

        $cleanAnswers = [];
        $totalScore   = 0;
        $maxScore     = 0;
        $correctCount = 0;

        foreach ($qIds as $id) {
            $id = (int) $id;
            if (! isset($byId[$id])) {
                continue;
            }
            $q      = $byId[$id];
            $maxQ   = $questionModel->getMaxScore($q);
            $maxScore += $maxQ;

            $opt = strtoupper(trim((string) ($submitted[$id] ?? '')));
            if (! in_array($opt, ['A', 'B', 'C', 'D', 'E'], true)) {
                $opt = null;
            }
            $cleanAnswers[$id] = $opt;

            if ($opt !== null) {
                $earned = $questionModel->getOptionScore($q, $opt);
                $totalScore += $earned;
                if ($opt === $q['correct_option'] || ($maxQ > 0 && $earned >= $maxQ)) {
                    $correctCount++;
                }
            }
        }

        $quizModel->update($quizId, [
            'answers_json'  => json_encode($cleanAnswers),
            'correct_count' => $correctCount,
            'total_score'   => $totalScore,
            'max_score'     => $maxScore,
            'status'        => 'completed',
            'completed_at'  => date('Y-m-d H:i:s'),
        ]);

        $streakRes = DailyQuizModel::recordCompletionStreak($userId);

        ActivityLogger::record(
            'daily_quiz_complete',
            'daily_quiz',
            sprintf(
                'Menyelesaikan Daily Quiz (%d/%d optimal, skor %d/%d) — Streak belajar: %d hari berturut-turut!',
                $correctCount,
                count($qIds),
                $totalScore,
                $maxScore,
                $streakRes['daily_streak']
            ),
            [
                'quiz_id'      => $quizId,
                'total_score'  => $totalScore,
                'max_score'    => $maxScore,
                'daily_streak' => $streakRes['daily_streak'],
            ],
            'daily_quiz',
            $quizId
        );

        return redirect()->to('/daily-quiz')->with(
            'success',
            'Daily Quiz selesai! Skor ' . $totalScore . '/' . $maxScore . ' — Streak belajar Anda kini ' . $streakRes['daily_streak'] . ' hari berturut-turut!'
        );
    }
}

