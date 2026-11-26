<?php

namespace App\Controllers;

use App\Libraries\PerformanceAnalyzer;
use App\Models\CategoryModel;
use App\Models\DailyQuizModel;
use App\Models\ExamAttemptModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionBookmarkModel;
use App\Models\QuestionModel;
use App\Models\ReferenceModel;
use App\Models\StudyMaterialModel;
use App\Models\TopicModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        if (! session()->get('is_logged_in')) {
            return (new Landing())->index();
        }

        $categoryModel  = new CategoryModel();
        $topicModel     = new TopicModel();
        $questionModel  = new QuestionModel();
        $packageModel   = new ExamPackageModel();
        $attemptModel   = new ExamAttemptModel();
        $referenceModel = new ReferenceModel();
        $materialModel  = new StudyMaterialModel();
        $userModel      = new UserModel();
        $bookmarkModel  = new QuestionBookmarkModel();

        $categories      = $categoryModel->getWithStats();
        $packages        = $packageModel->getAllWithCounts();
        $scheduledEvents = $packageModel->getScheduledEvents(3);

        $userId = session()->get('is_logged_in') ? (int) session()->get('user_id') : null;
        $user   = $userId ? $userModel->find($userId) : null;
        $streak = DailyQuizModel::getLiveStreakInfo($user);

        $weakness = $userId
            ? (new PerformanceAnalyzer())->getTopicWeaknessAnalysis($userId)
            : ['weakest' => [], 'wrong_count' => 0];

        $data = [
            'title'           => 'CASNEXAM — Portal Latihan Soal & Simulasi CAT CPNS/PPPK',
            'activeNav'       => 'home',
            'stats'           => [
                'questions'  => $questionModel->countAllResults(),
                'materials'  => $materialModel->where('is_published', 1)->countAllResults(),
                'categories' => count($categories),
                'topics'     => $topicModel->countAllResults(),
                'packages'   => count($packages),
                'attempts'   => $attemptModel->where('status', 'completed')->countAllResults(),
                'references' => $referenceModel->countAllResults(),
            ],
            'categories'      => $categories,
            'packages'        => array_slice($packages, 0, 6),
            'scheduledEvents' => $scheduledEvents,
            'streak'          => $streak,
            'weakTop'         => array_slice($weakness['weakest'] ?? [], 0, 2),
            'wrongCount'      => (int) ($weakness['wrong_count'] ?? 0),
            'bookmarkCount'   => $userId ? $bookmarkModel->countByUser($userId) : 0,
            'recentAttempts'  => $userId ? $attemptModel->getRecentWithPackage($userId, 5) : [],
            'references'      => $referenceModel->orderBy('id', 'ASC')->findAll(4),
            'featuredMods'    => $materialModel->getFiltered([], true, 4),
        ];

        return view('home/index', $data);
    }
}
