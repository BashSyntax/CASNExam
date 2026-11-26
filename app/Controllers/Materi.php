<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\CategoryModel;
use App\Models\QuestionModel;
use App\Models\StudyMaterialModel;
use App\Models\UserMaterialProgressModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Materi extends BaseController
{
    public function index(): string
    {
        $materialModel = new StudyMaterialModel();
        $categoryModel = new CategoryModel();
        $progressModel = new UserMaterialProgressModel();

        $userId = (int) session()->get('user_id');
        $filters = [
            'category'   => (string) $this->request->getGet('category'),
            'difficulty' => (string) $this->request->getGet('difficulty'),
            'status'     => (string) $this->request->getGet('status'),
            'q'          => (string) $this->request->getGet('q'),
        ];

        $allPublished   = $materialModel->where('is_published', 1)->countAllResults();
        $progressMap    = $progressModel->getMapByUser($userId);
        $completedTotal = $progressModel->countCompletedByUser($userId);

        $materials = $materialModel->getFiltered($filters, true);

        if ($filters['status'] === 'completed') {
            $materials = array_values(array_filter($materials, static fn ($m) => ! empty($progressMap[(int) $m['id']]['is_completed'])));
        } elseif ($filters['status'] === 'pending') {
            $materials = array_values(array_filter($materials, static fn ($m) => empty($progressMap[(int) $m['id']]['is_completed'])));
        }

        // Count published materials per category
        $allCats = $categoryModel->getWithStats();
        $catCounts = [];
        foreach ($materialModel->where('is_published', 1)->findAll() as $row) {
            $cid = (int) $row['category_id'];
            $catCounts[$cid] = ($catCounts[$cid] ?? 0) + 1;
        }
        foreach ($allCats as &$cat) {
            $cat['material_count'] = $catCounts[(int) $cat['id']] ?? 0;
        }
        unset($cat);

        return view('materi/index', [
            'title'          => 'Materi Belajar CASN/CPNS & PPPK — CASNEXAM',
            'activeNav'      => 'materi',
            'materials'      => $materials,
            'categories'     => $allCats,
            'progressMap'    => $progressMap,
            'totalPublished' => $allPublished,
            'completedTotal' => $completedTotal,
            'filters'        => $filters,
        ]);
    }

    public function show(string $slug): string
    {
        $materialModel = new StudyMaterialModel();
        $progressModel = new UserMaterialProgressModel();
        $questionModel = new QuestionModel();

        $material = $materialModel->findBySlugDetailed($slug);
        if (! $material || (! (int) $material['is_published'] && session()->get('user_role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound('Materi belajar tidak ditemukan.');
        }

        $userId   = (int) session()->get('user_id');
        $progress = $progressModel->recordRead($userId, (int) $material['id']);

        ActivityLogger::record(
            'view_material',
            'materi',
            'Membaca materi: ' . $material['title'] . ' (' . $material['category_short'] . ')',
            ['slug' => $material['slug'], 'category' => $material['category_short']],
            'study_material',
            (int) $material['id']
        );

        $takeaways = json_decode((string) $material['key_takeaways'], true);
        $takeaways = is_array($takeaways) ? $takeaways : [];

        // Prev / Next modules
        $all = $materialModel->getFiltered([], true);
        $prevMod = null;
        $nextMod = null;
        foreach ($all as $i => $item) {
            if ((int) $item['id'] === (int) $material['id']) {
                $prevMod = $all[$i - 1] ?? null;
                $nextMod = $all[$i + 1] ?? null;
                break;
            }
        }

        // Sample practice questions from matching topic or category
        $qBuilder = $questionModel->select('questions.id, questions.question_code, questions.question_text, questions.difficulty')
            ->where('questions.category_id', (int) $material['category_id']);
        if (! empty($material['topic_id'])) {
            $qBuilder->where('questions.topic_id', (int) $material['topic_id']);
        }
        $relatedQuestions = $qBuilder->orderBy('questions.id', 'ASC')->findAll(4);

        return view('materi/show', [
            'title'            => $material['title'] . ' — Materi CASNEXAM',
            'activeNav'        => 'materi',
            'material'         => $material,
            'takeaways'        => $takeaways,
            'progress'         => $progress,
            'prevMod'          => $prevMod,
            'nextMod'          => $nextMod,
            'relatedQuestions' => $relatedQuestions,
        ]);
    }

    public function toggleComplete(int $id): RedirectResponse
    {
        $materialModel = new StudyMaterialModel();
        $progressModel = new UserMaterialProgressModel();

        $material = $materialModel->find($id);
        if (! $material) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }

        $userId      = (int) session()->get('user_id');
        $isCompleted = $progressModel->toggleComplete($userId, $id);

        ActivityLogger::record(
            'material_completed',
            'materi',
            ($isCompleted ? 'Menyelesaikan pembelajaran materi: ' : 'Membatalkan status selesai materi: ') . $material['title'],
            ['slug' => $material['slug'], 'is_completed' => $isCompleted],
            'study_material',
            $id
        );

        return redirect()->to('/materi/' . $material['slug'])->with(
            'success',
            $isCompleted ? 'Materi ditandai selesai dipelajari!' : 'Status selesai materi dibatalkan.'
        );
    }
}

