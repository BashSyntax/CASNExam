<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\CategoryModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class AdminTryout extends BaseController
{
    public function index(): string
    {
        $packageModel = new ExamPackageModel();
        $packages     = $packageModel->getAllWithCounts();
        foreach ($packages as &$pkg) {
            $pkg['schedule_state'] = ExamPackageModel::evaluateSchedule($pkg);
        }
        unset($pkg);

        return view('admin_tryout/index', [
            'title'     => 'Kelola Paket Tryout & Tryout Akbar Berjadwal — Admin CASNEXAM',
            'activeNav' => 'admin_tryout',
            'packages'  => $packages,
        ]);
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin_tryout/form', [
            'title'         => 'Buat Paket Tryout / Tryout Akbar Baru — CASNEXAM',
            'activeNav'     => 'admin_tryout',
            'mode'          => 'create',
            'pkg'           => null,
            'categories'    => $categoryModel->getWithStats(),
            'currentCounts' => [],
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'title'            => 'required|min_length[4]|max_length[180]',
            'exam_group'       => 'required|in_list[PAKET_LENGKAP,SKD,PPPK,SKB]',
            'duration_minutes' => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $packageModel = new ExamPackageModel();
        $payload      = $this->buildPayload($packageModel);

        if ($payload['is_scheduled_event'] === 1) {
            if (empty($payload['scheduled_start']) || empty($payload['scheduled_end'])) {
                return redirect()->back()->withInput()->with('error', 'Jadwal Buka dan Jadwal Tutup wajib diisi untuk Tryout Akbar Berjadwal.');
            }
            if (strtotime($payload['scheduled_end']) <= strtotime($payload['scheduled_start'])) {
                return redirect()->back()->withInput()->with('error', 'Waktu Tutup harus lebih akhir dari Waktu Buka.');
            }
        }

        $newId = (int) $packageModel->insert($payload, true);

        // Auto-populate questions by category quota if specified
        $quotas = (array) $this->request->getPost('cat_quota');
        $added  = $this->populateQuestionsByQuota($newId, $quotas);

        ActivityLogger::record(
            'admin_manage_tryout',
            'admin_tryout',
            sprintf(
                'Membuat paket %s "%s" (%d soal%s)',
                $payload['is_scheduled_event'] ? 'Tryout Akbar' : 'Tryout Reguler',
                $payload['title'],
                $added,
                $payload['is_scheduled_event'] ? ', jadwal ' . $payload['scheduled_start'] . ' s.d. ' . $payload['scheduled_end'] : ''
            ),
            ['package_id' => $newId, 'slug' => $payload['slug'], 'is_scheduled_event' => $payload['is_scheduled_event']],
            'exam_package',
            $newId
        );

        return redirect()->to('/admin/tryout')->with('success', 'Paket "' . $payload['title'] . '" berhasil dibuat dengan ' . $added . ' soal.');
    }

    public function edit(int $id): string
    {
        $packageModel  = new ExamPackageModel();
        $categoryModel = new CategoryModel();
        $pkg           = $packageModel->find($id);

        if (! $pkg) {
            throw PageNotFoundException::forPageNotFound('Paket tryout tidak ditemukan.');
        }

        $db   = \Config\Database::connect();
        $rows = $db->table('package_questions AS pq')
            ->select('q.category_id, COUNT(*) AS cnt')
            ->join('questions AS q', 'q.id = pq.question_id')
            ->where('pq.package_id', $id)
            ->groupBy('q.category_id')
            ->get()
            ->getResultArray();

        $currentCounts = [];
        foreach ($rows as $r) {
            $currentCounts[(int) $r['category_id']] = (int) $r['cnt'];
        }

        return view('admin_tryout/form', [
            'title'         => 'Edit Paket: ' . $pkg['title'] . ' — CASNEXAM',
            'activeNav'     => 'admin_tryout',
            'mode'          => 'edit',
            'pkg'           => $pkg,
            'categories'    => $categoryModel->getWithStats(),
            'currentCounts' => $currentCounts,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $packageModel = new ExamPackageModel();
        $existing     = $packageModel->find($id);
        if (! $existing) {
            throw PageNotFoundException::forPageNotFound('Paket tryout tidak ditemukan.');
        }

        $rules = [
            'title'            => 'required|min_length[4]|max_length[180]',
            'exam_group'       => 'required|in_list[PAKET_LENGKAP,SKD,PPPK,SKB]',
            'duration_minutes' => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->buildPayload($packageModel, $existing);

        if ($payload['is_scheduled_event'] === 1) {
            if (empty($payload['scheduled_start']) || empty($payload['scheduled_end'])) {
                return redirect()->back()->withInput()->with('error', 'Jadwal Buka dan Jadwal Tutup wajib diisi untuk Tryout Akbar Berjadwal.');
            }
            if (strtotime($payload['scheduled_end']) <= strtotime($payload['scheduled_start'])) {
                return redirect()->back()->withInput()->with('error', 'Waktu Tutup harus lebih akhir dari Waktu Buka.');
            }
        }

        $packageModel->update($id, $payload);

        $regeneratedMsg = '';
        if ($this->request->getPost('rebuild_questions') === '1') {
            $quotas         = (array) $this->request->getPost('cat_quota');
            $added          = $this->populateQuestionsByQuota($id, $quotas, true);
            $regeneratedMsg = ' (komposisi soal diperbarui: ' . $added . ' soal)';
        }

        ActivityLogger::record(
            'admin_manage_tryout',
            'admin_tryout',
            'Memperbarui paket tryout "' . $payload['title'] . '"' . $regeneratedMsg,
            ['package_id' => $id, 'is_scheduled_event' => $payload['is_scheduled_event']],
            'exam_package',
            $id
        );

        return redirect()->to('/admin/tryout')->with('success', 'Paket "' . $payload['title'] . '" berhasil diperbarui' . $regeneratedMsg . '.');
    }

    public function delete(int $id): RedirectResponse
    {
        $packageModel = new ExamPackageModel();
        $existing     = $packageModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/tryout')->with('error', 'Paket tryout tidak ditemukan.');
        }

        $packageModel->delete($id);

        ActivityLogger::record(
            'admin_manage_tryout',
            'admin_tryout',
            'Menghapus paket tryout "' . $existing['title'] . '"',
            ['package_id' => $id, 'slug' => $existing['slug']],
            'exam_package',
            $id
        );

        return redirect()->to('/admin/tryout')->with('success', 'Paket "' . $existing['title'] . '" berhasil dihapus.');
    }

    private function buildPayload(ExamPackageModel $packageModel, ?array $existing = null): array
    {
        $title     = trim((string) $this->request->getPost('title'));
        $rawSlug   = trim((string) $this->request->getPost('slug'));
        $baseSlug  = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $rawSlug !== '' ? $rawSlug : $title), '-'));
        if ($baseSlug === '') {
            $baseSlug = 'paket-tryout-' . time();
        }

        $slug   = $baseSlug;
        $suffix = 2;
        while (true) {
            $dup = $packageModel->where('slug', $slug)->first();
            if (! $dup || ($existing && (int) $dup['id'] === (int) $existing['id'])) {
                break;
            }
            $slug = $baseSlug . '-' . $suffix++;
        }

        $isEvent = $this->request->getPost('is_scheduled_event') === '1' ? 1 : 0;

        return [
            'slug'               => mb_substr($slug, 0, 120),
            'title'              => $title,
            'subtitle'           => trim((string) $this->request->getPost('subtitle')) ?: null,
            'exam_group'         => (string) $this->request->getPost('exam_group'),
            'mode'               => $isEvent ? 'tryout_akbar' : 'tryout',
            'duration_minutes'   => max(5, (int) $this->request->getPost('duration_minutes')),
            'passing_info'       => trim((string) $this->request->getPost('passing_info')) ?: 'Mengikuti Passing Grade Resmi BKN',
            'badge_color'        => (string) ($this->request->getPost('badge_color') ?: ($isEvent ? 'danger' : 'primary')),
            'is_featured'        => $this->request->getPost('is_featured') === '1' ? 1 : 0,
            'is_scheduled_event' => $isEvent,
            'scheduled_start'    => $isEvent ? $this->parseDateTime((string) $this->request->getPost('scheduled_start')) : null,
            'scheduled_end'      => $isEvent ? $this->parseDateTime((string) $this->request->getPost('scheduled_end')) : null,
            'announcement_text'  => $isEvent ? (trim((string) $this->request->getPost('announcement_text')) ?: null) : null,
            'max_attempts'       => max(0, (int) $this->request->getPost('max_attempts')),
            'description'        => trim((string) $this->request->getPost('description')) ?: null,
        ];
    }

    private function parseDateTime(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        $ts = strtotime(str_replace('T', ' ', $raw));
        return $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
    }

    private function populateQuestionsByQuota(int $packageId, array $quotas, bool $replaceExisting = false): int
    {
        $db            = \Config\Database::connect();
        $questionModel = new QuestionModel();

        if ($replaceExisting) {
            $db->table('package_questions')->where('package_id', $packageId)->delete();
        }

        $rows  = [];
        $order = 1;
        foreach ($quotas as $catId => $qty) {
            $catId = (int) $catId;
            $qty   = (int) $qty;
            if ($catId <= 0 || $qty <= 0) {
                continue;
            }

            $qIds = $questionModel->select('id')
                ->where('category_id', $catId)
                ->findAll();

            if ($qIds === []) {
                continue;
            }

            shuffle($qIds);
            $picked = array_slice($qIds, 0, $qty);
            foreach ($picked as $row) {
                $rows[] = [
                    'package_id'  => $packageId,
                    'question_id' => (int) $row['id'],
                    'sort_order'  => $order++,
                ];
            }
        }

        if ($rows !== []) {
            $db->table('package_questions')->insertBatch($rows);
        }

        return count($rows);
    }
}

