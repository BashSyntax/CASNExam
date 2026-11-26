<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\PerformanceAnalyzer;
use App\Models\CategoryModel;
use App\Models\ExamAttemptModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionBookmarkModel;
use App\Models\QuestionModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Analytics extends BaseController
{
    public function index(): string
    {
        $userId        = (int) session()->get('user_id');
        $analyzer      = new PerformanceAnalyzer();
        $attemptModel  = new ExamAttemptModel();
        $bookmarkModel = new QuestionBookmarkModel();

        $trend    = $analyzer->getScoreTrend($userId, 15);
        $weakness = $analyzer->getTopicWeaknessAnalysis($userId);
        $stats    = $attemptModel->getUserStats($userId);

        return view('analisis/index', [
            'title'         => 'Analisis Kelemahan & Grafik Perkembangan Skor — CASNEXAM',
            'activeNav'     => 'analisis',
            'trend'         => $trend,
            'weakness'      => $weakness,
            'stats'         => $stats,
            'bookmarkCount' => $bookmarkModel->countByUser($userId),
        ]);
    }

    public function wrongDrill(): string
    {
        $userId        = (int) session()->get('user_id');
        $analyzer      = new PerformanceAnalyzer();
        $categoryModel = new CategoryModel();
        $bookmarkModel = new QuestionBookmarkModel();

        $category = (string) $this->request->getGet('category');
        $topic    = (string) $this->request->getGet('topic');

        $wrongQuestions = $analyzer->getWrongQuestionsForUser(
            $userId,
            $category !== '' ? $category : null,
            $topic !== '' ? $topic : null
        );
        $allWrong       = ($category === '' && $topic === '')
            ? $wrongQuestions
            : $analyzer->getWrongQuestionsForUser($userId);
        $weakness       = $analyzer->getTopicWeaknessAnalysis($userId);

        return view('analisis/wrong_drill', [
            'title'          => 'Latihan Khusus Soal yang Pernah Salah — CASNEXAM',
            'activeNav'      => 'analisis',
            'questions'      => $wrongQuestions,
            'totalAllWrong'  => count($allWrong),
            'categories'     => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'weakTopics'     => $weakness['topics'],
            'activeCategory' => $category,
            'activeTopic'    => $topic,
            'bookmarkedMap'  => $bookmarkModel->getBookmarkedIdsMap($userId),
        ]);
    }

    public function bookmarks(): string
    {
        $userId        = (int) session()->get('user_id');
        $bookmarkModel = new QuestionBookmarkModel();
        $categoryModel = new CategoryModel();

        $category  = (string) $this->request->getGet('category');
        $questions = $bookmarkModel->getDetailedByUser($userId, $category !== '' ? $category : null);

        return view('analisis/bookmarks', [
            'title'          => 'Bookmark Soal Sulit Saya — CASNEXAM',
            'activeNav'      => 'analisis',
            'questions'      => $questions,
            'categories'     => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'activeCategory' => $category,
        ]);
    }

    public function toggleBookmark(): ResponseInterface
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Silakan login terlebih dahulu.']);
        }

        $payload    = $this->getRequestPayload();
        $questionId = (int) ($payload['question_id'] ?? 0);
        $note       = isset($payload['note']) ? (string) $payload['note'] : null;

        $question = (new QuestionModel())->find($questionId);
        if (! $question) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Soal tidak ditemukan.']);
        }

        $bookmarkModel = new QuestionBookmarkModel();
        $result        = $bookmarkModel->toggleBookmark($userId, $questionId, $note);

        ActivityLogger::record(
            $result['bookmarked'] ? 'bookmark_add' : 'bookmark_remove',
            'bank_soal',
            ($result['bookmarked'] ? 'Menandai bookmark soal ' : 'Menghapus bookmark soal ') . $question['question_code'],
            ['question_code' => $question['question_code']],
            'question',
            $questionId
        );

        return $this->response->setJSON([
            'ok'         => true,
            'bookmarked' => $result['bookmarked'],
            'total'      => $bookmarkModel->countByUser($userId),
            'csrf_name'  => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ]);
    }

    public function saveBookmarkNote(): RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $questionId = (int) $this->request->getPost('question_id');
        $note       = (string) $this->request->getPost('note');

        (new QuestionBookmarkModel())->updateNote($userId, $questionId, $note);

        return redirect()->back()->with('success', 'Catatan soal tersimpan.');
    }

    public function leaderboard(?string $slug = null): string
    {
        $userId       = (int) session()->get('user_id');
        $packageModel = new ExamPackageModel();
        $userModel    = new UserModel();
        $analyzer     = new PerformanceAnalyzer();

        $packages = $packageModel->getAllWithCounts();
        $selected = null;

        if ($slug !== null && $slug !== '') {
            foreach ($packages as $pkg) {
                if ($pkg['slug'] === $slug) {
                    $selected = $pkg;
                    break;
                }
            }
        }
        if ($selected === null && $packages !== []) {
            $selected = $packages[0];
        }

        $leaderboardData = $selected
            ? $analyzer->getPackageLeaderboard((int) $selected['id'], 100)
            : ['entries' => [], 'all_ranked' => [], 'total_participants' => 0];

        $myRankRow = null;
        foreach ($leaderboardData['all_ranked'] as $entry) {
            if ((int) ($entry['user_id'] ?? 0) === $userId) {
                $myRankRow = $entry;
                break;
            }
        }

        $currentUser = $userModel->find($userId);
        $maskAll     = $this->request->getGet('samarkan') === '1';

        return view('analisis/leaderboard', [
            'title'         => 'Leaderboard Peringkat Tryout — CASNEXAM',
            'activeNav'     => 'leaderboard',
            'packages'      => $packages,
            'selectedPkg'   => $selected,
            'entries'       => $leaderboardData['entries'],
            'totalRanked'   => $leaderboardData['total_participants'],
            'myRankRow'     => $myRankRow,
            'myAnonymous'   => ! empty($currentUser['leaderboard_anonymous']),
            'maskAll'       => $maskAll,
            'currentUserId' => $userId,
        ]);
    }

    public function toggleLeaderboardPrivacy(): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if ($user) {
            $next = ! empty($user['leaderboard_anonymous']) ? 0 : 1;
            $userModel->update($userId, ['leaderboard_anonymous' => $next]);
            return redirect()->back()->with(
                'success',
                $next === 1
                    ? 'Mode privasi aktif: nama Anda kini disamarkan di Leaderboard.'
                    : 'Mode privasi dimatikan: nama lengkap Anda kini tampil di Leaderboard.'
            );
        }

        return redirect()->back();
    }
}

