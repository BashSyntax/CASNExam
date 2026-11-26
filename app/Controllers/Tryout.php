<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\PerformanceAnalyzer;
use App\Models\AttemptAnswerModel;
use App\Models\ExamAttemptModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionBookmarkModel;
use App\Models\QuestionModel;
use App\Models\StudyMaterialModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Tryout extends BaseController
{
    public function index(): string
    {
        $packageModel = new ExamPackageModel();
        $attemptModel = new ExamAttemptModel();
        $group        = (string) $this->request->getGet('group');
        $allowedGroup = in_array($group, ['PAKET_LENGKAP', 'SKD', 'PPPK', 'SKB'], true) ? $group : null;
        $userId       = (int) session()->get('user_id');

        $packages    = $packageModel->getAllWithCounts($allowedGroup);
        $groupCounts = $packageModel->getGroupCounts();

        // Single GROUP BY query instead of N+1 COUNT queries inside the package loop
        $attemptCountsMap = [];
        if ($userId > 0 && $packages !== []) {
            $cntRows = $attemptModel->select('package_id, COUNT(*) AS cnt')
                ->where('user_id', $userId)
                ->groupBy('package_id')
                ->findAll();
            foreach ($cntRows as $cr) {
                $attemptCountsMap[(int) $cr['package_id']] = (int) $cr['cnt'];
            }
        }

        foreach ($packages as &$pkg) {
            $pkg['schedule_state'] = ExamPackageModel::evaluateSchedule($pkg);
            $pkg['user_attempts']  = $attemptCountsMap[(int) $pkg['id']] ?? 0;
        }
        unset($pkg);

        return view('tryout/index', [
            'title'       => 'Simulasi CAT BKN & Paket Tryout CASN/CPNS — CASNEXAM',
            'activeNav'   => 'tryout',
            'packages'    => $packages,
            'groupCounts' => $groupCounts,
            'activeGroup' => $allowedGroup ?? '',
        ]);
    }

    public function start(string $slug): RedirectResponse
    {
        $packageModel  = new ExamPackageModel();
        $questionModel = new QuestionModel();
        $attemptModel  = new ExamAttemptModel();

        $package = $packageModel->findBySlugWithCount($slug);
        if (! $package || (int) $package['question_count'] === 0) {
            return redirect()->to('/tryout')->with('error', 'Paket tryout tidak ditemukan atau belum memiliki soal.');
        }

        // Check Tryout Akbar schedule window
        $sched = ExamPackageModel::evaluateSchedule($package);
        if (! $sched['can_start']) {
            return redirect()->to('/tryout')->with('error', $sched['message'] ?? 'Paket tryout ini sedang tidak dalam jadwal aktif.');
        }

        $userId = session()->get('is_logged_in') ? (int) session()->get('user_id') : null;

        // Check max_attempts for scheduled Tryout Akbar
        $maxAttempts = (int) ($package['max_attempts'] ?? 0);
        if ($userId && $maxAttempts > 0) {
            $used = $attemptModel->where('package_id', (int) $package['id'])
                ->where('user_id', $userId)
                ->countAllResults();
            if ($used >= $maxAttempts) {
                return redirect()->to('/tryout')->with('error', 'Anda sudah mencapai batas maksimal pengerjaan (' . $maxAttempts . 'x) untuk paket ' . $package['title'] . '.');
            }
        }
        $name   = trim((string) $this->request->getPost('participant_name'));
        if ($name === '' || ($userId && $name === 'Peserta CASN')) {
            $name = (string) (session()->get('user_name') ?: 'Peserta CASN');
        }
        $name = mb_substr($name, 0, 100);

        $questions = $questionModel->getByPackageId((int) $package['id']);

        // Acak urutan soal di dalam setiap subtes (TWK tetap di awal, TIU tengah, TKP akhir, namun acak per peserta!)
        $grouped = [];
        $maxScore = 0;
        foreach ($questions as $q) {
            $maxScore += $questionModel->getMaxScore($q);
            $grouped[$q['category_code']][] = (int) $q['id'];
        }
        $shuffledOrder = [];
        foreach ($grouped as $ids) {
            shuffle($ids);
            foreach ($ids as $qid) {
                $shuffledOrder[] = $qid;
            }
        }

        $now      = time();
        $duration = max(5, (int) $package['duration_minutes']);
        $token    = bin2hex(random_bytes(16));

        $attemptId = (int) $attemptModel->insert([
            'attempt_token'      => $token,
            'package_id'         => (int) $package['id'],
            'user_id'            => $userId,
            'participant_name'   => $name,
            'question_order'     => json_encode($shuffledOrder),
            'status'             => 'in_progress',
            'started_at'         => date('Y-m-d H:i:s', $now),
            'expires_at'         => date('Y-m-d H:i:s', $now + ($duration * 60)),
            'total_questions'    => count($questions),
            'max_possible_score' => $maxScore,
            'tab_switch_count'   => 0,
        ], true);

        ActivityLogger::record(
            'tryout_start',
            'tryout',
            'Memulai simulasi CAT (soal diacak): ' . $package['title'] . ' (' . count($questions) . ' soal, ' . $duration . ' menit)',
            [
                'package_slug'    => $package['slug'],
                'attempt_token'   => $token,
                'total_questions' => count($questions),
                'shuffled'        => true,
            ],
            'exam_attempt',
            $attemptId,
            $userId
        );

        return redirect()->to('/tryout/ujian/' . $token);
    }

    private function canAccessAttempt(array $attempt): bool
    {
        if (session()->get('user_role') === 'admin') {
            return true;
        }
        $ownerId   = (int) ($attempt['user_id'] ?? 0);
        $currentId = (int) session()->get('user_id');
        return $ownerId > 0 && $currentId > 0 && $ownerId === $currentId;
    }

    public function exam(string $token): string|RedirectResponse
    {
        $attemptModel = new ExamAttemptModel();
        $answerModel  = new AttemptAnswerModel();

        $attempt = $attemptModel->findByTokenWithPackage($token);
        if (! $attempt || ! $this->canAccessAttempt($attempt)) {
            throw PageNotFoundException::forPageNotFound('Sesi ujian tidak ditemukan.');
        }

        if ($attempt['status'] === 'completed') {
            return redirect()->to('/tryout/hasil/' . $token);
        }

        $remainingSeconds = strtotime($attempt['expires_at']) - time();
        if ($remainingSeconds <= 0) {
            $this->finalizeAttempt($attempt);
            return redirect()->to('/tryout/hasil/' . $token)->with('info', 'Waktu ujian telah berakhir. Jawaban Anda telah dinilai otomatis.');
        }

        $questions = $this->getOrderedQuestionsForAttempt($attempt);
        $answers   = $answerModel->getMapByAttempt((int) $attempt['id']);

        return view('tryout/exam', [
            'title'            => 'Ujian CAT: ' . $attempt['package_title'] . ' — CASNEXAM',
            'activeNav'        => 'tryout',
            'hideFooter'       => true,
            'attempt'          => $attempt,
            'questions'        => $questions,
            'answers'          => $answers,
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    public function saveAnswer(string $token): ResponseInterface
    {
        $attemptModel  = new ExamAttemptModel();
        $questionModel = new QuestionModel();
        $answerModel   = new AttemptAnswerModel();

        $attempt = $attemptModel->findByTokenWithPackage($token);
        if (! $attempt || ! $this->canAccessAttempt($attempt) || $attempt['status'] !== 'in_progress') {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Sesi ujian sudah berakhir atau akses tidak diizinkan.',
            ]);
        }

        // Enforce server-side exam deadline (5s network grace) so answers cannot be submitted after time expires
        $expiresTs = strtotime((string) ($attempt['expires_at'] ?? ''));
        if ($expiresTs !== false && time() > ($expiresTs + 5)) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'message' => 'Waktu ujian telah habis. Jawaban tidak dapat disimpan lagi.',
            ]);
        }

        $payload        = $this->getRequestPayload();
        $questionId     = (int) ($payload['question_id'] ?? 0);
        $selected       = strtoupper(trim((string) ($payload['selected_option'] ?? '')));
        $isFlagged      = isset($payload['is_flagged']) ? (int) ((bool) $payload['is_flagged']) : null;
        $timeDelta      = isset($payload['time_spent_delta']) ? max(0, min(600, (int) $payload['time_spent_delta'])) : 0;

        if (! in_array($selected, ['A', 'B', 'C', 'D', 'E'], true)) {
            $selected = null;
        }

        // Ensure submitted question_id actually belongs to this attempt's package/order
        $allowedOrder = json_decode((string) ($attempt['question_order'] ?? '[]'), true);
        if (is_array($allowedOrder) && $allowedOrder !== []) {
            $allowedIds = array_map('intval', $allowedOrder);
            if (! in_array($questionId, $allowedIds, true)) {
                return $this->response->setStatusCode(403)->setJSON([
                    'ok'      => false,
                    'message' => 'Soal tidak termasuk dalam paket ujian ini.',
                ]);
            }
        }

        $question = $questionModel->find($questionId);
        if (! $question) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'message' => 'Soal tidak ditemukan.',
            ]);
        }

        $existing = $answerModel
            ->where('attempt_id', (int) $attempt['id'])
            ->where('question_id', $questionId)
            ->first();

        $finalOption = array_key_exists('selected_option', $payload)
            ? $selected
            : ($existing['selected_option'] ?? null);

        $finalFlag = $isFlagged !== null
            ? $isFlagged
            : (int) ($existing['is_flagged'] ?? 0);

        $finalTime = ((int) ($existing['time_spent_seconds'] ?? 0)) + $timeDelta;
        $score     = $questionModel->getOptionScore($question, $finalOption);

        $rowData = [
            'attempt_id'         => (int) $attempt['id'],
            'question_id'        => $questionId,
            'selected_option'    => $finalOption,
            'score_earned'       => $score,
            'is_flagged'         => $finalFlag,
            'time_spent_seconds' => $finalTime,
            'answered_at'        => $finalOption !== null ? date('Y-m-d H:i:s') : ($existing['answered_at'] ?? null),
        ];

        if ($existing) {
            $answerModel->update((int) $existing['id'], $rowData);
        } else {
            $answerModel->insert($rowData);
        }

        if (array_key_exists('selected_option', $payload) || $isFlagged !== null) {
            ActivityLogger::record(
                'tryout_answer',
                'tryout',
                sprintf(
                    'Menjawab soal %s pada %s (Opsi: %s%s)',
                    $question['question_code'],
                    $attempt['package_title'],
                    $finalOption ?? '-',
                    $finalFlag ? ', Ragu-ragu' : ''
                ),
                [
                    'question_code'   => $question['question_code'],
                    'selected_option' => $finalOption,
                    'is_flagged'      => $finalFlag,
                    'attempt_token'   => $token,
                ],
                'exam_attempt',
                (int) $attempt['id'],
                $attempt['user_id'] ? (int) $attempt['user_id'] : null
            );
        }

        $answeredCount = $answerModel
            ->where('attempt_id', (int) $attempt['id'])
            ->where('selected_option IS NOT NULL', null, false)
            ->countAllResults();

        return $this->response->setJSON([
            'ok'             => true,
            'answered_count' => $answeredCount,
            'csrf_name'      => csrf_token(),
            'csrf_hash'      => csrf_hash(),
        ]);
    }

    public function logViolation(string $token): ResponseInterface
    {
        $attemptModel = new ExamAttemptModel();
        $attempt      = $attemptModel->findByTokenWithPackage($token);

        if (! $attempt || ! $this->canAccessAttempt($attempt) || $attempt['status'] !== 'in_progress') {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false]);
        }

        $payload   = $this->getRequestPayload();
        $eventType = trim((string) ($payload['event_type'] ?? 'tab_switch'));
        $newCount  = ((int) ($attempt['tab_switch_count'] ?? 0)) + 1;

        $attemptModel->update((int) $attempt['id'], [
            'tab_switch_count' => $newCount,
        ]);

        ActivityLogger::record(
            'tryout_tab_switch',
            'tryout',
            sprintf(
                'Terdeteksi pindah tab/jendela (ke-%d) saat simulasi CAT: %s',
                $newCount,
                $attempt['package_title']
            ),
            [
                'event_type'       => $eventType,
                'tab_switch_count' => $newCount,
                'attempt_token'    => $token,
            ],
            'exam_attempt',
            (int) $attempt['id'],
            $attempt['user_id'] ? (int) $attempt['user_id'] : null
        );

        return $this->response->setJSON([
            'ok'               => true,
            'tab_switch_count' => $newCount,
            'csrf_name'        => csrf_token(),
            'csrf_hash'        => csrf_hash(),
        ]);
    }

    public function finish(string $token): RedirectResponse
    {
        $attemptModel = new ExamAttemptModel();
        $attempt      = $attemptModel->findByTokenWithPackage($token);

        if (! $attempt || ! $this->canAccessAttempt($attempt)) {
            throw PageNotFoundException::forPageNotFound('Sesi ujian tidak ditemukan.');
        }

        if ($attempt['status'] !== 'completed') {
            $this->finalizeAttempt($attempt);
        }

        return redirect()->to('/tryout/hasil/' . $token);
    }

    public function result(string $token): string
    {
        $attemptModel  = new ExamAttemptModel();
        $questionModel = new QuestionModel();
        $answerModel   = new AttemptAnswerModel();

        $attempt = $attemptModel->findByTokenWithPackage($token);
        if (! $attempt || ! $this->canAccessAttempt($attempt)) {
            throw PageNotFoundException::forPageNotFound('Hasil ujian tidak ditemukan.');
        }

        if ($attempt['status'] !== 'completed') {
            $this->finalizeAttempt($attempt);
            $attempt = $attemptModel->findByTokenWithPackage($token);
        }

        if (session()->get('is_logged_in')) {
            ActivityLogger::record(
                'view_result',
                'tryout',
                'Membuka hasil & pembahasan ' . $attempt['package_title'] . ' (Skor: ' . $attempt['total_score'] . '/' . $attempt['max_possible_score'] . ')',
                ['attempt_token' => $token, 'total_score' => (int) $attempt['total_score']],
                'exam_attempt',
                (int) $attempt['id']
            );
        }

        $questions = $this->getOrderedQuestionsForAttempt($attempt);
        $answers   = $answerModel->getMapByAttempt((int) $attempt['id']);

        $categoryStats = [];
        $topicStats    = [];

        foreach ($questions as $q) {
            $qId    = (int) $q['id'];
            $ans    = $answers[$qId] ?? null;
            $earned = $ans ? (int) $ans['score_earned'] : 0;
            $maxQ   = $questionModel->getMaxScore($q);
            $catKey = $q['category_code'];

            if (! isset($categoryStats[$catKey])) {
                $categoryStats[$catKey] = [
                    'code'        => $catKey,
                    'short_name'  => $q['category_short'],
                    'badge_color' => $q['badge_color'],
                    'scoring'     => $q['scoring_type'],
                    'count'       => 0,
                    'answered'    => 0,
                    'optimal'     => 0,
                    'score'       => 0,
                    'max_score'   => 0,
                    'target'      => 0,
                ];
            }

            $categoryStats[$catKey]['count']++;
            $categoryStats[$catKey]['score'] += $earned;
            $categoryStats[$catKey]['max_score'] += $maxQ;
            if ($ans && ! empty($ans['selected_option'])) {
                $categoryStats[$catKey]['answered']++;
                if ($ans['selected_option'] === $q['correct_option']) {
                    $categoryStats[$catKey]['optimal']++;
                }
            }

            $topicKey = $q['topic_name'];
            if (! isset($topicStats[$topicKey])) {
                $topicStats[$topicKey] = [
                    'topic_id'       => (int) $q['topic_id'],
                    'topic'          => $topicKey,
                    'topic_slug'     => $q['topic_slug'] ?? '',
                    'category_id'    => (int) $q['category_id'],
                    'category_code'  => $q['category_code'],
                    'category_short' => $q['category_short'],
                    'badge_color'    => $q['badge_color'],
                    'count'          => 0,
                    'score'          => 0,
                    'max_score'      => 0,
                ];
            }
            $topicStats[$topicKey]['count']++;
            $topicStats[$topicKey]['score'] += $earned;
            $topicStats[$topicKey]['max_score'] += $maxQ;
        }

        foreach ($categoryStats as $code => &$stat) {
            $ratio = match ($code) {
                'TWK'            => 65 / 150,
                'TIU'            => 80 / 175,
                'TKP'            => 166 / 225,
                'PPPK_WAWANCARA' => 24 / 40,
                default          => 0.65,
            };
            $stat['target'] = (int) ceil($stat['max_score'] * $ratio);
            $stat['passed'] = $stat['score'] >= $stat['target'];
        }
        unset($stat);

        // Attach lightweight study material metadata to topic stats (skip heavy content_html blobs)
        $allMats    = (new StudyMaterialModel())
            ->select('id, category_id, topic_id, slug, title, summary, reading_minutes, sort_order')
            ->where('is_published', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
        $matByTopic = [];
        $matByCat   = [];
        foreach ($allMats as $m) {
            if (! empty($m['topic_id']) && ! isset($matByTopic[(int) $m['topic_id']])) {
                $matByTopic[(int) $m['topic_id']] = $m;
            }
            if (! isset($matByCat[(int) $m['category_id']])) {
                $matByCat[(int) $m['category_id']] = $m;
            }
        }

        $weakRecommendations = [];
        foreach ($topicStats as &$ts) {
            $pct = $ts['max_score'] > 0 ? round(($ts['score'] / $ts['max_score']) * 100, 1) : 0.0;
            $ts['accuracy'] = $pct;
            $ts['material'] = $matByTopic[$ts['topic_id']] ?? ($matByCat[$ts['category_id']] ?? null);
            if ($pct < 75) {
                $weakRecommendations[] = $ts;
            }
        }
        unset($ts);
        usort($weakRecommendations, static fn ($a, $b) => $a['accuracy'] <=> $b['accuracy']);
        $weakRecommendations = array_slice($weakRecommendations, 0, 3);

        $userId        = (int) session()->get('user_id');
        $bookmarkedMap = (new QuestionBookmarkModel())->getBookmarkedIdsMap($userId);

        // Time-per-question analytics
        $timedItems = [];
        $sumTime    = 0;
        foreach ($questions as $idx => $q) {
            $qId = (int) $q['id'];
            $sec = (int) ($answers[$qId]['time_spent_seconds'] ?? 0);
            if ($sec > 0) {
                $sumTime += $sec;
                $timedItems[] = [
                    'number'         => $idx + 1,
                    'question_code'  => $q['question_code'],
                    'category_short' => $q['category_short'],
                    'badge_color'    => $q['badge_color'],
                    'topic_name'     => $q['topic_name'],
                    'seconds'        => $sec,
                    'is_optimal'     => (($answers[$qId]['selected_option'] ?? null) === $q['correct_option']),
                ];
            }
        }
        usort($timedItems, static fn ($a, $b) => $b['seconds'] <=> $a['seconds']);
        $totalQCount = max(1, count($questions));
        $timeStats   = [
            'tracked_count' => count($timedItems),
            'avg_seconds'   => count($timedItems) > 0
                ? (int) round($sumTime / count($timedItems))
                : (int) round(((int) $attempt['duration_seconds']) / $totalQCount),
            'ideal_seconds' => (int) round((((int) $attempt['duration_minutes']) * 60) / $totalQCount),
            'slowest'       => array_slice($timedItems, 0, 5),
        ];

        return view('tryout/result', [
            'title'               => 'Hasil Tryout: ' . $attempt['package_title'] . ' — CASNEXAM',
            'activeNav'           => 'tryout',
            'attempt'             => $attempt,
            'questions'           => $questions,
            'answers'             => $answers,
            'categoryStats'       => $categoryStats,
            'topicStats'          => $topicStats,
            'weakRecommendations' => $weakRecommendations,
            'bookmarkedMap'       => $bookmarkedMap,
            'timeStats'           => $timeStats,
        ]);
    }

    public function reportCard(string $token): string
    {
        $attemptModel  = new ExamAttemptModel();
        $questionModel = new QuestionModel();
        $answerModel   = new AttemptAnswerModel();
        $userModel     = new UserModel();

        $attempt = $attemptModel->findByTokenWithPackage($token);
        if (! $attempt || ! $this->canAccessAttempt($attempt)) {
            throw PageNotFoundException::forPageNotFound('Rapor evaluasi tidak ditemukan.');
        }

        if ($attempt['status'] !== 'completed') {
            $this->finalizeAttempt($attempt);
            $attempt = $attemptModel->findByTokenWithPackage($token);
        }

        $questions = $this->getOrderedQuestionsForAttempt($attempt);
        $answers   = $answerModel->getMapByAttempt((int) $attempt['id']);

        $categoryStats = [];
        $topicStats    = [];

        foreach ($questions as $q) {
            $qId    = (int) $q['id'];
            $ans    = $answers[$qId] ?? null;
            $earned = $ans ? (int) $ans['score_earned'] : 0;
            $maxQ   = $questionModel->getMaxScore($q);
            $catKey = $q['category_code'];

            if (! isset($categoryStats[$catKey])) {
                $categoryStats[$catKey] = [
                    'code'        => $catKey,
                    'short_name'  => $q['category_short'],
                    'badge_color' => $q['badge_color'],
                    'scoring'     => $q['scoring_type'],
                    'count'       => 0,
                    'answered'    => 0,
                    'optimal'     => 0,
                    'score'       => 0,
                    'max_score'   => 0,
                    'target'      => 0,
                ];
            }

            $categoryStats[$catKey]['count']++;
            $categoryStats[$catKey]['score']     += $earned;
            $categoryStats[$catKey]['max_score'] += $maxQ;
            if ($ans && ! empty($ans['selected_option'])) {
                $categoryStats[$catKey]['answered']++;
                if ($ans['selected_option'] === $q['correct_option']) {
                    $categoryStats[$catKey]['optimal']++;
                }
            }

            $topicKey = $q['topic_name'];
            if (! isset($topicStats[$topicKey])) {
                $topicStats[$topicKey] = [
                    'topic'          => $topicKey,
                    'category_short' => $q['category_short'],
                    'count'          => 0,
                    'score'          => 0,
                    'max_score'      => 0,
                ];
            }
            $topicStats[$topicKey]['count']++;
            $topicStats[$topicKey]['score']     += $earned;
            $topicStats[$topicKey]['max_score'] += $maxQ;
        }

        foreach ($categoryStats as $code => &$stat) {
            $ratio = match ($code) {
                'TWK'            => 65 / 150,
                'TIU'            => 80 / 175,
                'TKP'            => 166 / 225,
                'PPPK_WAWANCARA' => 24 / 40,
                default          => 0.65,
            };
            $stat['target'] = (int) ceil($stat['max_score'] * $ratio);
            $stat['passed'] = $stat['score'] >= $stat['target'];
        }
        unset($stat);

        $participantUser = ! empty($attempt['user_id']) ? $userModel->find((int) $attempt['user_id']) : null;

        return view('tryout/report_card', [
            'title'           => 'Rapor Evaluasi CAT — ' . $attempt['package_title'],
            'attempt'         => $attempt,
            'participantUser' => $participantUser,
            'categoryStats'   => $categoryStats,
            'topicStats'      => $topicStats,
        ]);
    }

    public function history(): string
    {
        $attemptModel = new ExamAttemptModel();
        $analyzer     = new PerformanceAnalyzer();
        $userId       = (int) session()->get('user_id');
        $userRole     = (string) session()->get('user_role');
        $scope        = (string) $this->request->getGet('scope');
        $showAll      = ($userRole === 'admin' && $scope === 'all');

        $attempts = $attemptModel->getRecentWithPackage($showAll ? null : $userId, 50);
        $trend    = $analyzer->getScoreTrend($userId, 12);
        $weakness = $analyzer->getTopicWeaknessAnalysis($userId);

        return view('tryout/history', [
            'title'      => 'Riwayat Simulasi & Nilai CAT — CASNEXAM',
            'activeNav'  => 'riwayat',
            'attempts'   => $attempts,
            'showAll'    => $showAll,
            'trend'      => $trend,
            'wrongCount' => (int) ($weakness['wrong_count'] ?? 0),
        ]);
    }

    private function getOrderedQuestionsForAttempt(array $attempt): array
    {
        $questionModel = new QuestionModel();
        $questions     = $questionModel->getByPackageId((int) $attempt['package_id']);

        if (empty($attempt['question_order'])) {
            return $questions;
        }

        $order = json_decode((string) $attempt['question_order'], true);
        if (! is_array($order) || $order === []) {
            return $questions;
        }

        $byId = [];
        foreach ($questions as $q) {
            $byId[(int) $q['id']] = $q;
        }

        $ordered = [];
        foreach ($order as $qId) {
            $qId = (int) $qId;
            if (isset($byId[$qId])) {
                $ordered[] = $byId[$qId];
                unset($byId[$qId]);
            }
        }

        foreach ($byId as $remaining) {
            $ordered[] = $remaining;
        }

        return $ordered;
    }

    private function finalizeAttempt(array $attempt): void
    {
        $questionModel = new QuestionModel();
        $answerModel   = new AttemptAnswerModel();
        $attemptModel  = new ExamAttemptModel();

        $questions = $this->getOrderedQuestionsForAttempt($attempt);
        $answers   = $answerModel->getMapByAttempt((int) $attempt['id']);

        $answeredCount = 0;
        $correctCount  = 0;
        $totalScore    = 0;
        $maxScore      = 0;
        $scoresByCat   = [];
        $maxByCat      = [];

        foreach ($questions as $q) {
            $qId     = (int) $q['id'];
            $catCode = $q['category_code'];
            $maxQ    = $questionModel->getMaxScore($q);
            $maxScore += $maxQ;
            $maxByCat[$catCode] = ($maxByCat[$catCode] ?? 0) + $maxQ;

            $ans = $answers[$qId] ?? null;
            if ($ans && ! empty($ans['selected_option'])) {
                $answeredCount++;
                $earned = $questionModel->getOptionScore($q, $ans['selected_option']);
                $totalScore += $earned;
                $scoresByCat[$catCode] = ($scoresByCat[$catCode] ?? 0) + $earned;
                if ($ans['selected_option'] === $q['correct_option']) {
                    $correctCount++;
                }
            }
        }

        $allPassed = true;
        foreach ($maxByCat as $catCode => $catMax) {
            $catEarned = $scoresByCat[$catCode] ?? 0;
            $ratio     = match ($catCode) {
                'TWK'            => 65 / 150,
                'TIU'            => 80 / 175,
                'TKP'            => 166 / 225,
                'PPPK_WAWANCARA' => 24 / 40,
                default          => 0.65,
            };
            if ($catEarned < (int) ceil($catMax * $ratio)) {
                $allPassed = false;
            }
        }

        $now            = time();
        $startedTs      = strtotime($attempt['started_at']);
        $maxDurationSec = max(60, ((int) $attempt['duration_minutes']) * 60);
        $elapsedSeconds = min($maxDurationSec, max(1, $now - $startedTs));

        $twkScore   = $scoresByCat['TWK'] ?? 0;
        $tiuScore   = $scoresByCat['TIU'] ?? 0;
        $tkpScore   = $scoresByCat['TKP'] ?? 0;
        $otherScore = $totalScore - ($twkScore + $tiuScore + $tkpScore);

        $attemptModel->update((int) $attempt['id'], [
            'status'             => 'completed',
            'finished_at'        => date('Y-m-d H:i:s', $now),
            'duration_seconds'   => $elapsedSeconds,
            'total_questions'    => count($questions),
            'answered_count'     => $answeredCount,
            'correct_count'      => $correctCount,
            'total_score'        => $totalScore,
            'max_possible_score' => $maxScore,
            'twk_score'          => $twkScore,
            'tiu_score'          => $tiuScore,
            'tkp_score'          => $tkpScore,
            'other_score'        => $otherScore,
            'is_passed'          => $allPassed ? 1 : 0,
        ]);

        ActivityLogger::record(
            'tryout_finish',
            'tryout',
            sprintf(
                'Menyelesaikan %s — Skor %d/%d (%s | Pindah tab: %dx)',
                $attempt['package_title'],
                $totalScore,
                $maxScore,
                $allPassed ? 'LULUS PG' : 'BELUM LULUS PG',
                (int) ($attempt['tab_switch_count'] ?? 0)
            ),
            [
                'attempt_token'    => $attempt['attempt_token'],
                'total_score'      => $totalScore,
                'max_score'        => $maxScore,
                'twk_score'        => $twkScore,
                'tiu_score'        => $tiuScore,
                'tkp_score'        => $tkpScore,
                'is_passed'        => $allPassed,
                'tab_switch_count' => (int) ($attempt['tab_switch_count'] ?? 0),
                'duration_seconds' => $elapsedSeconds,
            ],
            'exam_attempt',
            (int) $attempt['id'],
            $attempt['user_id'] ? (int) $attempt['user_id'] : null
        );
    }
}
