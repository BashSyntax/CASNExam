<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\CategoryModel;
use App\Models\QuestionBookmarkModel;
use App\Models\QuestionModel;
use App\Models\TopicModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class BankSoal extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $topicModel    = new TopicModel();
        $questionModel = new QuestionModel();

        $filters = [
            'category'   => (string) $this->request->getGet('category'),
            'topic'      => (string) $this->request->getGet('topic'),
            'difficulty' => (string) $this->request->getGet('difficulty'),
            'q'          => (string) $this->request->getGet('q'),
        ];

        $categories = $categoryModel->getWithStats();

        $selectedCatId = null;
        if ($filters['category'] !== '') {
            foreach ($categories as $cat) {
                if ($cat['code'] === $filters['category']) {
                    $selectedCatId = (int) $cat['id'];
                    break;
                }
            }
        }

        $topics = $topicModel->getWithCategory($selectedCatId);

        $builder   = $questionModel->getFilteredBuilder($filters);
        $questions = $builder->paginate(8, 'bank');
        $pager     = $questionModel->pager;
        $total     = $pager->getTotal('bank');

        if (session()->get('is_logged_in')) {
            $activeFilterSummary = array_filter($filters, static fn ($v) => $v !== '');
            $desc = $activeFilterSummary !== []
                ? 'Menjelajah Bank Soal dengan filter (' . http_build_query($activeFilterSummary, '', ', ') . ')'
                : 'Membuka halaman Bank Soal';

            ActivityLogger::record('view_bank_soal', 'bank_soal', $desc, $activeFilterSummary);
        }

        $userId = (int) session()->get('user_id');

        return view('bank_soal/index', [
            'title'         => 'Bank Soal Latihan CASN/CPNS & Pembahasan — CASNEXAM',
            'activeNav'     => 'bank_soal',
            'categories'    => $categories,
            'topics'        => $topics,
            'questions'     => $questions,
            'pager'         => $pager,
            'totalFound'    => $total,
            'filters'       => $filters,
            'bookmarkedMap' => (new QuestionBookmarkModel())->getBookmarkedIdsMap($userId),
        ]);
    }

    public function detail(int $id): string
    {
        $questionModel = new QuestionModel();
        $question      = $questionModel->getDetailedById($id);

        if (! $question) {
            throw PageNotFoundException::forPageNotFound('Soal tidak ditemukan.');
        }

        if (session()->get('is_logged_in')) {
            ActivityLogger::record(
                'view_question',
                'bank_soal',
                'Membuka detail pembahasan soal ' . $question['question_code'] . ' (' . $question['category_short'] . ' - ' . $question['topic_name'] . ')',
                ['question_code' => $question['question_code'], 'category' => $question['category_short']],
                'question',
                $id
            );
        }

        $related = $questionModel->select('questions.id, questions.question_code, questions.question_text, questions.difficulty, c.short_name, c.badge_color')
            ->join('categories AS c', 'c.id = questions.category_id')
            ->where('questions.topic_id', $question['topic_id'])
            ->where('questions.id !=', $id)
            ->orderBy('questions.id', 'ASC')
            ->findAll(5);

        $userId     = (int) session()->get('user_id');
        $bmMap      = (new QuestionBookmarkModel())->getBookmarkedIdsMap($userId);

        return view('bank_soal/detail', [
            'title'        => $question['question_code'] . ' — Pembahasan Soal CASNEXAM',
            'activeNav'    => 'bank_soal',
            'question'     => $question,
            'related'      => $related,
            'isBookmarked' => ! empty($bmMap[$id]),
        ]);
    }

    public function logPractice(): ResponseInterface
    {
        if (! session()->get('is_logged_in')) {
            return $this->response->setJSON(['ok' => true, 'logged' => false]);
        }

        $payload    = $this->getRequestPayload();
        $questionId = (int) ($payload['question_id'] ?? 0);
        $selected   = strtoupper(trim((string) ($payload['selected_option'] ?? '')));

        $questionModel = new QuestionModel();
        $question      = $questionModel->getDetailedById($questionId);

        if (! $question || ! in_array($selected, ['A', 'B', 'C', 'D', 'E'], true)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false]);
        }

        $score     = $questionModel->getOptionScore($question, $selected);
        $isOptimal = $selected === $question['correct_option'];

        ActivityLogger::record(
            'practice_answer',
            'bank_soal',
            sprintf(
                'Latihan mandiri soal %s (%s): memilih opsi %s (+%d poin%s)',
                $question['question_code'],
                $question['category_short'],
                $selected,
                $score,
                $isOptimal ? ', optimal' : ''
            ),
            [
                'question_code'   => $question['question_code'],
                'category'        => $question['category_short'],
                'selected_option' => $selected,
                'correct_option'  => $question['correct_option'],
                'score'           => $score,
                'is_optimal'      => $isOptimal,
            ],
            'question',
            $questionId
        );

        return $this->response->setJSON([
            'ok'        => true,
            'logged'    => true,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
