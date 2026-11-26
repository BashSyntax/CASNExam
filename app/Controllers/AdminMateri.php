<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\CategoryModel;
use App\Models\StudyMaterialModel;
use App\Models\TopicModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class AdminMateri extends BaseController
{
    public function index(): string
    {
        $materialModel = new StudyMaterialModel();
        $categoryModel = new CategoryModel();

        $filters = [
            'category' => (string) $this->request->getGet('category'),
            'q'        => (string) $this->request->getGet('q'),
        ];

        return view('admin_materi/index', [
            'title'      => 'Kelola Materi Belajar — CASNEXAM',
            'activeNav'  => 'admin_materi',
            'materials'  => $materialModel->getFiltered($filters, false),
            'categories' => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'filters'    => $filters,
        ]);
    }

    public function create(): string
    {
        return view('admin_materi/form', [
            'title'      => 'Tambah Materi Belajar — CASNEXAM',
            'activeNav'  => 'admin_materi',
            'mode'       => 'create',
            'material'   => null,
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
            'topics'     => (new TopicModel())->getWithCategory(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'category_id'  => 'required|is_natural_no_zero',
            'title'        => 'required|min_length[5]|max_length[200]',
            'summary'      => 'required|min_length[10]',
            'content_html' => 'required|min_length[20]',
            'source_name'  => 'required|max_length[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->buildPayload();
        $payload['created_by'] = (int) session()->get('user_id');

        $model = new StudyMaterialModel();
        $newId = (int) $model->insert($payload, true);

        ActivityLogger::record(
            'admin_create_material',
            'materi',
            'Admin menambahkan materi belajar baru: ' . $payload['title'],
            ['slug' => $payload['slug']],
            'study_material',
            $newId
        );

        return redirect()->to('/admin/materi')->with('success', 'Materi "' . $payload['title'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $material = (new StudyMaterialModel())->find($id);
        if (! $material) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }

        return view('admin_materi/form', [
            'title'      => 'Edit Materi — CASNEXAM',
            'activeNav'  => 'admin_materi',
            'mode'       => 'edit',
            'material'   => $material,
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
            'topics'     => (new TopicModel())->getWithCategory(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model    = new StudyMaterialModel();
        $existing = $model->find($id);
        if (! $existing) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }

        $rules = [
            'category_id'  => 'required|is_natural_no_zero',
            'title'        => 'required|min_length[5]|max_length[200]',
            'summary'      => 'required|min_length[10]',
            'content_html' => 'required|min_length[20]',
            'source_name'  => 'required|max_length[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->buildPayload($id);
        $model->update($id, $payload);

        ActivityLogger::record(
            'admin_update_material',
            'materi',
            'Admin memperbarui materi belajar: ' . $payload['title'],
            ['slug' => $payload['slug']],
            'study_material',
            $id
        );

        return redirect()->to('/admin/materi')->with('success', 'Materi "' . $payload['title'] . '" berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model    = new StudyMaterialModel();
        $existing = $model->find($id);
        if ($existing) {
            $model->delete($id);
            ActivityLogger::record(
                'admin_delete_material',
                'materi',
                'Admin menghapus materi belajar: ' . $existing['title'],
                ['slug' => $existing['slug']],
                'study_material',
                $id
            );
            return redirect()->to('/admin/materi')->with('success', 'Materi "' . $existing['title'] . '" telah dihapus.');
        }

        return redirect()->to('/admin/materi')->with('error', 'Materi tidak ditemukan.');
    }

    private function buildPayload(?int $ignoreId = null): array
    {
        $title = trim((string) $this->request->getPost('title'));
        $slug  = trim((string) $this->request->getPost('slug'));
        if ($slug === '') {
            $slug = url_title($title, '-', true);
        } else {
            $slug = url_title($slug, '-', true);
        }

        // Ensure unique slug
        $model   = new StudyMaterialModel();
        $base    = $slug ?: 'materi-' . time();
        $suffix  = 1;
        while (true) {
            $q = $model->where('slug', $slug);
            if ($ignoreId) {
                $q->where('id !=', $ignoreId);
            }
            if (! $q->first()) {
                break;
            }
            $slug = $base . '-' . (++$suffix);
        }

        $takeawayRaw   = trim((string) $this->request->getPost('key_takeaways_text'));
        $takeawayLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $takeawayRaw) ?: [])));

        $topicId = (int) $this->request->getPost('topic_id');

        return [
            'category_id'     => (int) $this->request->getPost('category_id'),
            'topic_id'        => $topicId > 0 ? $topicId : null,
            'slug'            => $slug,
            'title'           => $title,
            'summary'         => trim((string) $this->request->getPost('summary')),
            'content_html'    => trim((string) $this->request->getPost('content_html')),
            'key_takeaways'   => $takeawayLines !== [] ? json_encode($takeawayLines, JSON_UNESCAPED_UNICODE) : null,
            'source_name'     => trim((string) $this->request->getPost('source_name')),
            'source_url'      => trim((string) $this->request->getPost('source_url')) ?: null,
            'reading_minutes' => max(1, (int) ($this->request->getPost('reading_minutes') ?: 5)),
            'difficulty'      => (string) ($this->request->getPost('difficulty') ?: 'dasar'),
            'sort_order'      => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_published'    => $this->request->getPost('is_published') === '0' ? 0 : 1,
        ];
    }
}

