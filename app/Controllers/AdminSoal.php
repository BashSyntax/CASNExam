<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\SpreadsheetHelper;
use App\Models\CategoryModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionModel;
use App\Models\TopicModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AdminSoal extends BaseController
{
    public function index(): string
    {
        $questionModel = new QuestionModel();
        $categoryModel = new CategoryModel();

        $filters = [
            'category'   => (string) $this->request->getGet('category'),
            'difficulty' => (string) $this->request->getGet('difficulty'),
            'q'          => (string) $this->request->getGet('q'),
        ];

        $questions = $questionModel->getFilteredBuilder($filters)->paginate(15, 'admin');

        return view('admin_soal/index', [
            'title'      => 'Kelola Bank Soal CASN/CPNS — CASNEXAM',
            'activeNav'  => 'admin',
            'questions'  => $questions,
            'pager'      => $questionModel->pager,
            'categories' => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'filters'    => $filters,
        ]);
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();
        $topicModel    = new TopicModel();
        $packageModel  = new ExamPackageModel();

        return view('admin_soal/form', [
            'title'            => 'Tambah Soal Baru — CASNEXAM',
            'activeNav'        => 'admin',
            'mode'             => 'create',
            'question'         => null,
            'selectedPackages' => [],
            'categories'       => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'topics'           => $topicModel->getWithCategory(),
            'packages'         => $packageModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'category_id'    => 'required|is_natural_no_zero',
            'topic_id'       => 'required|is_natural_no_zero',
            'question_code'  => 'required|min_length[3]|max_length[40]|is_unique[questions.question_code]',
            'question_text'  => 'required|min_length[10]',
            'option_a'       => 'required',
            'option_b'       => 'required',
            'option_c'       => 'required',
            'option_d'       => 'required',
            'correct_option' => 'required|in_list[A,B,C,D,E]',
            'explanation'    => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $questionModel = new QuestionModel();
        $payload       = $this->buildQuestionPayload();
        $imgPath       = $this->handleQuestionImageUpload();
        if ($imgPath !== null) {
            $payload['question_image'] = $imgPath;
        }
        $newId         = $questionModel->insert($payload, true);

        $this->syncPackages((int) $newId, (array) $this->request->getPost('package_ids'));

        ActivityLogger::record(
            'admin_create_question',
            'admin_soal',
            'Menambahkan soal baru: ' . $payload['question_code'],
            ['question_code' => $payload['question_code'], 'difficulty' => $payload['difficulty']],
            'question',
            (int) $newId
        );

        return redirect()->to('/admin/soal')->with('success', 'Soal ' . $payload['question_code'] . ' berhasil ditambahkan ke database.');
    }

    public function edit(int $id): string
    {
        $questionModel = new QuestionModel();
        $categoryModel = new CategoryModel();
        $topicModel    = new TopicModel();
        $packageModel  = new ExamPackageModel();

        $question = $questionModel->find($id);
        if (! $question) {
            throw PageNotFoundException::forPageNotFound('Soal tidak ditemukan.');
        }

        $db          = \Config\Database::connect();
        $pkgRows     = $db->table('package_questions')->where('question_id', $id)->get()->getResultArray();
        $selectedPkg = array_map(static fn ($r) => (int) $r['package_id'], $pkgRows);

        return view('admin_soal/form', [
            'title'            => 'Edit Soal ' . $question['question_code'] . ' — CASNEXAM',
            'activeNav'        => 'admin',
            'mode'             => 'edit',
            'question'         => $question,
            'selectedPackages' => $selectedPkg,
            'categories'       => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'topics'           => $topicModel->getWithCategory(),
            'packages'         => $packageModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $questionModel = new QuestionModel();
        $existing      = $questionModel->find($id);
        if (! $existing) {
            throw PageNotFoundException::forPageNotFound('Soal tidak ditemukan.');
        }

        $rules = [
            'category_id'    => 'required|is_natural_no_zero',
            'topic_id'       => 'required|is_natural_no_zero',
            'question_code'  => "required|min_length[3]|max_length[40]|is_unique[questions.question_code,id,{$id}]",
            'question_text'  => 'required|min_length[10]',
            'option_a'       => 'required',
            'option_b'       => 'required',
            'option_c'       => 'required',
            'option_d'       => 'required',
            'correct_option' => 'required|in_list[A,B,C,D,E]',
            'explanation'    => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->buildQuestionPayload();
        $payload['question_image'] = $existing['question_image'] ?? null;
        if ($this->request->getPost('remove_question_image') === '1' && ! empty($existing['question_image'])) {
            $oldFull = FCPATH . ltrim((string) $existing['question_image'], '/');
            if (is_file($oldFull)) {
                @unlink($oldFull);
            }
            $payload['question_image'] = null;
        }
        $imgPath = $this->handleQuestionImageUpload();
        if ($imgPath !== null) {
            if (! empty($existing['question_image'])) {
                $oldFull = FCPATH . ltrim((string) $existing['question_image'], '/');
                if (is_file($oldFull)) {
                    @unlink($oldFull);
                }
            }
            $payload['question_image'] = $imgPath;
        }
        $questionModel->update($id, $payload);
        $this->syncPackages($id, (array) $this->request->getPost('package_ids'));

        ActivityLogger::record(
            'admin_update_question',
            'admin_soal',
            'Memperbarui soal: ' . $payload['question_code'],
            ['question_code' => $payload['question_code']],
            'question',
            $id
        );

        return redirect()->to('/admin/soal')->with('success', 'Soal ' . $payload['question_code'] . ' berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $questionModel = new QuestionModel();
        $existing      = $questionModel->find($id);
        if ($existing) {
            $questionModel->delete($id);
            ActivityLogger::record(
                'admin_delete_question',
                'admin_soal',
                'Menghapus soal: ' . $existing['question_code'],
                ['question_code' => $existing['question_code']],
                'question',
                $id
            );
            return redirect()->to('/admin/soal')->with('success', 'Soal ' . $existing['question_code'] . ' telah dihapus.');
        }

        return redirect()->to('/admin/soal')->with('error', 'Soal tidak ditemukan.');
    }

    public function importForm(): string
    {
        $categoryModel = new CategoryModel();
        $topicModel    = new TopicModel();
        $packageModel  = new ExamPackageModel();

        return view('admin_soal/import', [
            'title'      => 'Import Bank Soal Massal (CSV / Excel) — CASNEXAM',
            'activeNav'  => 'admin',
            'categories' => $categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'topics'     => $topicModel->getWithCategory(),
            'packages'   => $packageModel->orderBy('id', 'ASC')->findAll(),
            'report'     => session()->getFlashdata('import_report'),
        ]);
    }

    public function downloadTemplateCsv(): ResponseInterface
    {
        $csv = SpreadsheetHelper::buildCsvString(
            SpreadsheetHelper::QUESTION_HEADERS,
            SpreadsheetHelper::sampleQuestionRows()
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template_import_soal_casnexam.csv"')
            ->setBody($csv);
    }

    public function downloadTemplateXlsx(): ResponseInterface
    {
        $xlsx = SpreadsheetHelper::buildXlsxBinary(
            SpreadsheetHelper::QUESTION_HEADERS,
            SpreadsheetHelper::sampleQuestionRows(),
            'Template Bank Soal'
        );

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="template_import_soal_casnexam.xlsx"')
            ->setBody($xlsx);
    }

    public function importProcess(): RedirectResponse
    {
        $file = $this->request->getFile('import_file');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'Silakan pilih file CSV atau Excel (.xlsx) yang valid.');
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['csv', 'xlsx', 'txt'], true)) {
            return redirect()->back()->with('error', 'Format file tidak didukung. Gunakan file .csv atau .xlsx.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran file melebihi batas maksimal 10 MB.');
        }

        try {
            $rows = SpreadsheetHelper::parseFile($file->getTempName(), $ext);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        $duplicateMode = (string) ($this->request->getPost('duplicate_mode') ?: 'skip'); // skip | update
        $assignPkgIds  = array_values(array_filter(
            array_map('intval', (array) $this->request->getPost('package_ids')),
            static fn ($v) => $v > 0
        ));

        $categoryModel = new CategoryModel();
        $topicModel    = new TopicModel();
        $questionModel = new QuestionModel();
        $packageModel  = new ExamPackageModel();

        // Build fast lookup maps
        $catByCode = [];
        foreach ($categoryModel->findAll() as $c) {
            $catByCode[strtoupper($c['code'])]       = $c;
            $catByCode[strtoupper($c['short_name'])] = $c;
        }

        $topicBySlug    = [];
        $topicByCatName = [];
        foreach ($topicModel->findAll() as $t) {
            $topicBySlug[strtolower($t['slug'])] = $t;
            $topicByCatName[(int) $t['category_id'] . '|' . strtolower(trim($t['name']))] = $t;
        }

        $pkgBySlug = [];
        foreach ($packageModel->findAll() as $p) {
            $pkgBySlug[strtolower($p['slug'])] = (int) $p['id'];
        }

        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;
        $errors   = [];

        foreach ($rows as $row) {
            $rowNum  = (int) ($row['_row_number'] ?? 0);
            $catCode = strtoupper(trim((string) ($row['category_code'] ?? '')));
            $qText   = trim((string) ($row['question_text'] ?? ''));
            $optA    = trim((string) ($row['option_a'] ?? ''));
            $optB    = trim((string) ($row['option_b'] ?? ''));
            $optC    = trim((string) ($row['option_c'] ?? ''));
            $optD    = trim((string) ($row['option_d'] ?? ''));
            $optE    = trim((string) ($row['option_e'] ?? ''));
            $expl    = trim((string) ($row['explanation'] ?? ''));

            if ($catCode === '' || ! isset($catByCode[$catCode])) {
                $errors[] = "Baris {$rowNum}: Kode kategori '{$catCode}' tidak dikenali (gunakan TWK, TIU, TKP, PPPK_MANAJERIAL, PPPK_SOSKUL, PPPK_WAWANCARA, atau SKB_ASN).";
                continue;
            }
            if ($qText === '' || $optA === '' || $optB === '' || $optC === '' || $optD === '') {
                $errors[] = "Baris {$rowNum}: Teks soal dan opsi A–D wajib diisi.";
                continue;
            }

            $category   = $catByCode[$catCode];
            $categoryId = (int) $category['id'];

            // Resolve or auto-create topic
            $topicSlugRaw = strtolower(trim((string) ($row['topic_slug'] ?? '')));
            $topicNameRaw = trim((string) ($row['topic_name'] ?? ''));
            $topicRow     = null;

            if ($topicSlugRaw !== '' && isset($topicBySlug[$topicSlugRaw])) {
                $topicRow = $topicBySlug[$topicSlugRaw];
            } elseif ($topicNameRaw !== '' && isset($topicByCatName[$categoryId . '|' . strtolower($topicNameRaw)])) {
                $topicRow = $topicByCatName[$categoryId . '|' . strtolower($topicNameRaw)];
            } elseif ($topicSlugRaw !== '' || $topicNameRaw !== '') {
                $newTopicName = $topicNameRaw !== '' ? $topicNameRaw : ucwords(str_replace('-', ' ', $topicSlugRaw));
                $baseSlug     = $topicSlugRaw !== '' ? $topicSlugRaw : strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $newTopicName), '-'));
                $uniqueSlug   = $baseSlug;
                $suffix       = 2;
                while (isset($topicBySlug[$uniqueSlug])) {
                    $uniqueSlug = $baseSlug . '-' . $suffix++;
                }
                $newTopicId = (int) $topicModel->insert([
                    'category_id' => $categoryId,
                    'slug'        => $uniqueSlug,
                    'name'        => mb_substr($newTopicName, 0, 145),
                    'description' => 'Dibuat otomatis saat import bank soal',
                ], true);
                $topicRow = ['id' => $newTopicId, 'slug' => $uniqueSlug, 'name' => $newTopicName, 'category_id' => $categoryId];
                $topicBySlug[$uniqueSlug] = $topicRow;
                $topicByCatName[$categoryId . '|' . strtolower($newTopicName)] = $topicRow;
            } else {
                // Fallback to first topic in category
                $topicRow = $topicModel->where('category_id', $categoryId)->first();
            }

            if (! $topicRow) {
                $errors[] = "Baris {$rowNum}: Sub-materi (topic_slug / topic_name) tidak ditemukan untuk kategori {$catCode}.";
                continue;
            }

            $scoringType   = (string) ($category['scoring_type'] ?? 'fixed');
            $correctOption = strtoupper(trim((string) ($row['correct_option'] ?? '')));

            if ($scoringType === 'fixed') {
                if (! in_array($correctOption, ['A', 'B', 'C', 'D', 'E'], true)) {
                    $correctOption = 'A';
                }
                $scores = [
                    'A' => $correctOption === 'A' ? 5 : 0,
                    'B' => $correctOption === 'B' ? 5 : 0,
                    'C' => $correctOption === 'C' ? 5 : 0,
                    'D' => $correctOption === 'D' ? 5 : 0,
                    'E' => ($optE !== '' && $correctOption === 'E') ? 5 : 0,
                ];
            } else {
                $scores = [
                    'A' => (int) ($row['score_a'] ?? 0),
                    'B' => (int) ($row['score_b'] ?? 0),
                    'C' => (int) ($row['score_c'] ?? 0),
                    'D' => (int) ($row['score_d'] ?? 0),
                    'E' => $optE !== '' ? (int) ($row['score_e'] ?? 0) : 0,
                ];
                $maxScore = max($scores);
                if ($maxScore <= 0) {
                    $errors[] = "Baris {$rowNum}: Soal berbobot ({$catCode}) wajib mengisi score_a s.d. score_e (mis. 1–5).";
                    continue;
                }
                if (! in_array($correctOption, ['A', 'B', 'C', 'D', 'E'], true)) {
                    $correctOption = array_keys($scores, $maxScore)[0] ?? 'A';
                }
            }

            $qCode = strtoupper(trim((string) ($row['question_code'] ?? '')));
            if ($qCode === '') {
                $qCode = $category['short_name'] . '-IMP-' . date('ymd') . '-' . str_pad((string) $rowNum, 3, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 3));
            }
            $qCode = mb_substr($qCode, 0, 40);

            $difficulty = strtolower(trim((string) ($row['difficulty'] ?? 'sedang')));
            if (! in_array($difficulty, ['mudah', 'sedang', 'sulit'], true)) {
                $difficulty = 'sedang';
            }

            $payload = [
                'category_id'      => $categoryId,
                'topic_id'         => (int) $topicRow['id'],
                'question_code'    => $qCode,
                'question_text'    => $qText,
                'question_svg'     => null,
                'option_a'         => $optA,
                'option_b'         => $optB,
                'option_c'         => $optC,
                'option_d'         => $optD,
                'option_e'         => $optE !== '' ? $optE : null,
                'score_a'          => $scores['A'],
                'score_b'          => $scores['B'],
                'score_c'          => $scores['C'],
                'score_d'          => $scores['D'],
                'score_e'          => $scores['E'],
                'correct_option'   => $correctOption,
                'explanation'      => $expl !== '' ? $expl : 'Kunci jawaban optimal adalah opsi ' . $correctOption . '.',
                'difficulty'       => $difficulty,
                'source_reference' => mb_substr(trim((string) ($row['source_reference'] ?? '')) ?: 'Import Massal Admin CASNEXAM', 0, 250),
                'year_tag'         => mb_substr(trim((string) ($row['year_tag'] ?? '')) ?: date('Y'), 0, 10),
            ];

            $rowPkgIds = $assignPkgIds;
            $pkgSlugs  = trim((string) ($row['package_slugs'] ?? ''));
            if ($pkgSlugs !== '') {
                foreach (explode(',', $pkgSlugs) as $pSlug) {
                    $cleanSlug = strtolower(trim($pSlug));
                    if ($cleanSlug !== '' && isset($pkgBySlug[$cleanSlug])) {
                        $rowPkgIds[] = $pkgBySlug[$cleanSlug];
                    }
                }
            }
            $rowPkgIds = array_values(array_unique($rowPkgIds));

            $existing = $questionModel->where('question_code', $qCode)->first();
            if ($existing) {
                if ($duplicateMode === 'update') {
                    $questionModel->update((int) $existing['id'], $payload);
                    if ($rowPkgIds !== []) {
                        $this->attachPackages((int) $existing['id'], $rowPkgIds);
                    }
                    $updated++;
                } else {
                    $skipped++;
                }
            } else {
                $newId = (int) $questionModel->insert($payload, true);
                if ($rowPkgIds !== []) {
                    $this->attachPackages($newId, $rowPkgIds);
                }
                $inserted++;
            }
        }

        ActivityLogger::record(
            'admin_import_soal',
            'admin_soal',
            sprintf('Import massal soal (%s): %d baru, %d diperbarui, %d dilewati, %d gagal', $file->getClientName(), $inserted, $updated, $skipped, count($errors)),
            ['filename' => $file->getClientName(), 'inserted' => $inserted, 'updated' => $updated, 'skipped' => $skipped, 'errors_count' => count($errors)]
        );

        return redirect()->to('/admin/soal/import')->with('import_report', [
            'filename' => $file->getClientName(),
            'total'    => count($rows),
            'inserted' => $inserted,
            'updated'  => $updated,
            'skipped'  => $skipped,
            'errors'   => array_slice($errors, 0, 50),
        ])->with('success', "Import selesai! {$inserted} soal ditambahkan, {$updated} diperbarui, {$skipped} dilewati.");
    }

    private function attachPackages(int $questionId, array $packageIds): void
    {
        $db = \Config\Database::connect();
        foreach ($packageIds as $pkgId) {
            $exists = $db->table('package_questions')
                ->where('package_id', $pkgId)
                ->where('question_id', $questionId)
                ->countAllResults();
            if ($exists === 0) {
                $maxOrder = (int) ($db->table('package_questions')
                    ->selectMax('sort_order')
                    ->where('package_id', $pkgId)
                    ->get()
                    ->getRow('sort_order') ?? 0);
                $db->table('package_questions')->insert([
                    'package_id'  => $pkgId,
                    'question_id' => $questionId,
                    'sort_order'  => $maxOrder + 1,
                ]);
            }
        }
    }

    private function handleQuestionImageUpload(): ?string
    {
        $file = $this->request->getFile('question_image_file');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE || ! $file->isValid()) {
            return null;
        }

        if ($file->getSize() > 3 * 1024 * 1024) {
            return null;
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }

        $imgInfo = @getimagesize($file->getTempName());
        if ($imgInfo === false) {
            return null;
        }

        $targetDir = FCPATH . 'uploads/questions';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = 'q_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($targetDir, $newName);

        return 'uploads/questions/' . $newName;
    }

    private function buildQuestionPayload(): array
    {
        $categoryModel = new CategoryModel();
        $categoryId    = (int) $this->request->getPost('category_id');
        $category      = $categoryModel->find($categoryId);
        $scoringType   = $category['scoring_type'] ?? 'fixed';
        $correctOption = strtoupper((string) $this->request->getPost('correct_option'));
        $optionE       = trim((string) $this->request->getPost('option_e'));

        if ($scoringType === 'fixed') {
            $scores = [
                'A' => $correctOption === 'A' ? 5 : 0,
                'B' => $correctOption === 'B' ? 5 : 0,
                'C' => $correctOption === 'C' ? 5 : 0,
                'D' => $correctOption === 'D' ? 5 : 0,
                'E' => ($optionE !== '' && $correctOption === 'E') ? 5 : 0,
            ];
        } else {
            $scores = [
                'A' => (int) $this->request->getPost('score_a'),
                'B' => (int) $this->request->getPost('score_b'),
                'C' => (int) $this->request->getPost('score_c'),
                'D' => (int) $this->request->getPost('score_d'),
                'E' => $optionE !== '' ? (int) $this->request->getPost('score_e') : 0,
            ];
            $maxVal        = max($scores);
            $correctOption = array_keys($scores, $maxVal)[0] ?? $correctOption;
        }

        return [
            'category_id'      => $categoryId,
            'topic_id'         => (int) $this->request->getPost('topic_id'),
            'question_code'    => strtoupper(trim((string) $this->request->getPost('question_code'))),
            'question_text'    => trim((string) $this->request->getPost('question_text')),
            'question_svg'     => null,
            'option_a'         => trim((string) $this->request->getPost('option_a')),
            'option_b'         => trim((string) $this->request->getPost('option_b')),
            'option_c'         => trim((string) $this->request->getPost('option_c')),
            'option_d'         => trim((string) $this->request->getPost('option_d')),
            'option_e'         => $optionE !== '' ? $optionE : null,
            'score_a'          => $scores['A'],
            'score_b'          => $scores['B'],
            'score_c'          => $scores['C'],
            'score_d'          => $scores['D'],
            'score_e'          => $scores['E'],
            'correct_option'   => $correctOption,
            'explanation'      => trim((string) $this->request->getPost('explanation')),
            'difficulty'       => (string) ($this->request->getPost('difficulty') ?: 'sedang'),
            'source_reference' => trim((string) $this->request->getPost('source_reference')) ?: 'Input Manual Admin CASNEXAM',
            'year_tag'         => trim((string) $this->request->getPost('year_tag')) ?: date('Y'),
        ];
    }

    private function syncPackages(int $questionId, array $packageIds): void
    {
        $db = \Config\Database::connect();
        $db->table('package_questions')->where('question_id', $questionId)->delete();

        $rows = [];
        foreach ($packageIds as $pkgId) {
            $pkgId = (int) $pkgId;
            if ($pkgId > 0) {
                $maxOrder = (int) ($db->table('package_questions')
                    ->selectMax('sort_order')
                    ->where('package_id', $pkgId)
                    ->get()
                    ->getRow('sort_order') ?? 0);

                $rows[] = [
                    'package_id'  => $pkgId,
                    'question_id' => $questionId,
                    'sort_order'  => $maxOrder + 1,
                ];
            }
        }

        if ($rows !== []) {
            $db->table('package_questions')->insertBatch($rows);
        }
    }
}

