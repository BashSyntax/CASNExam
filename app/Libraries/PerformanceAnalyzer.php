<?php

namespace App\Libraries;

use App\Models\ExamAttemptModel;
use App\Models\QuestionModel;
use App\Models\StudyMaterialModel;
use Config\Database;

class PerformanceAnalyzer
{
    public const BKN_PG_TWK = 65;
    public const BKN_PG_TIU = 80;
    public const BKN_PG_TKP = 166;

    /**
     * Build chronological score trend data for Chart.js (TWK, TIU, TKP vs BKN Passing Grade).
     */
    public function getScoreTrend(int $userId, int $limit = 15): array
    {
        $attemptModel = new ExamAttemptModel();
        $rows = $attemptModel->select(
            'exam_attempts.*, ep.title AS package_title, ep.exam_group, ep.slug AS package_slug'
        )
            ->join('exam_packages AS ep', 'ep.id = exam_attempts.package_id')
            ->where('exam_attempts.user_id', $userId)
            ->where('exam_attempts.status', 'completed')
            ->orderBy('exam_attempts.finished_at', 'DESC')
            ->orderBy('exam_attempts.id', 'DESC')
            ->findAll($limit);

        $rows = array_reverse($rows);

        $skdLabels = [];
        $twkScores = [];
        $tiuScores = [];
        $tkpScores = [];
        $allLabels = [];
        $allPct    = [];

        foreach ($rows as $idx => $r) {
            $dateShort = ! empty($r['finished_at'])
                ? date('d/m', strtotime((string) $r['finished_at']))
                : '#' . ($idx + 1);
            $label = 'TO #' . ($idx + 1) . ' (' . $dateShort . ')';

            $max = max(1, (int) $r['max_possible_score']);
            $pct = round(((int) $r['total_score'] / $max) * 100, 1);

            $allLabels[] = $label;
            $allPct[]    = $pct;

            if (in_array($r['exam_group'], ['SKD', 'PAKET_LENGKAP'], true) || ((int) $r['twk_score'] + (int) $r['tiu_score'] + (int) $r['tkp_score']) > 0) {
                $skdLabels[] = $label;
                $twkScores[] = (int) $r['twk_score'];
                $tiuScores[] = (int) $r['tiu_score'];
                $tkpScores[] = (int) $r['tkp_score'];
            }
        }

        return [
            'attempts'   => $rows,
            'skd_labels' => $skdLabels,
            'twk_scores' => $twkScores,
            'tiu_scores' => $tiuScores,
            'tkp_scores' => $tkpScores,
            'all_labels' => $allLabels,
            'all_pct'    => $allPct,
            'pg'         => [
                'twk' => self::BKN_PG_TWK,
                'tiu' => self::BKN_PG_TIU,
                'tkp' => self::BKN_PG_TKP,
            ],
        ];
    }

    /**
     * Analyze topic-level accuracy across all completed tryouts for a user,
     * sorted from weakest accuracy to strongest, enriched with recommended study materials.
     */
    public function getTopicWeaknessAnalysis(int $userId): array
    {
        $db = Database::connect();

        // Get all completed attempt IDs for this user (uses idx_attempts_user_status_id)
        $attempts = $db->table('exam_attempts')
            ->select('id')
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->get()
            ->getResultArray();

        if ($attempts === []) {
            return [
                'topics'          => [],
                'weakest'         => [],
                'wrong_count'     => 0,
                'total_evaluated' => 0,
            ];
        }

        $attemptIds = array_map(static fn ($a) => (int) $a['id'], $attempts);

        // Fetch all attempt_answers for these attempts joined with questions/topics/categories
        $answers = $db->table('attempt_answers AS aa')
            ->select(
                'aa.attempt_id, aa.question_id, aa.selected_option, aa.score_earned, '
                . 'q.correct_option, q.score_a, q.score_b, q.score_c, q.score_d, q.score_e, '
                . 'q.category_id, q.topic_id, '
                . 'c.code AS category_code, c.short_name AS category_short, c.badge_color, c.scoring_type, '
                . 't.name AS topic_name, t.slug AS topic_slug'
            )
            ->join('questions AS q', 'q.id = aa.question_id')
            ->join('categories AS c', 'c.id = q.category_id')
            ->join('topics AS t', 't.id = q.topic_id')
            ->whereIn('aa.attempt_id', $attemptIds)
            ->get()
            ->getResultArray();

        $topicMap     = [];
        $wrongQids    = [];
        $totalEval    = 0;

        foreach ($answers as $row) {
            $maxQ = max(
                (int) $row['score_a'],
                (int) $row['score_b'],
                (int) $row['score_c'],
                (int) $row['score_d'],
                (int) $row['score_e']
            );
            $earned    = (int) $row['score_earned'];
            $isOptimal = ($row['selected_option'] !== null && $row['selected_option'] === $row['correct_option'])
                || ($maxQ > 0 && $earned >= $maxQ);

            $topicId = (int) $row['topic_id'];
            if (! isset($topicMap[$topicId])) {
                $topicMap[$topicId] = [
                    'topic_id'       => $topicId,
                    'topic_name'     => $row['topic_name'],
                    'topic_slug'     => $row['topic_slug'],
                    'category_id'    => (int) $row['category_id'],
                    'category_code'  => $row['category_code'],
                    'category_short' => $row['category_short'],
                    'badge_color'    => $row['badge_color'],
                    'total_answered' => 0,
                    'optimal_count'  => 0,
                    'wrong_count'    => 0,
                    'score_earned'   => 0,
                    'score_max'      => 0,
                    'wrong_qids'     => [],
                ];
            }

            $topicMap[$topicId]['total_answered']++;
            $topicMap[$topicId]['score_earned'] += $earned;
            $topicMap[$topicId]['score_max']    += $maxQ;
            $totalEval++;

            if ($isOptimal) {
                $topicMap[$topicId]['optimal_count']++;
            } else {
                $topicMap[$topicId]['wrong_count']++;
                $qid = (int) $row['question_id'];
                $topicMap[$topicId]['wrong_qids'][$qid] = true;
                $wrongQids[$qid] = true;
            }
        }

        // Load lightweight metadata of published study materials (skip heavy content_html blobs)
        $materialModel = new StudyMaterialModel();
        $allMaterials  = $materialModel->select('id, category_id, topic_id, slug, title, summary, reading_minutes, sort_order')
            ->where('is_published', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $matByTopic = [];
        $matByCat   = [];
        foreach ($allMaterials as $m) {
            if (! empty($m['topic_id']) && ! isset($matByTopic[(int) $m['topic_id']])) {
                $matByTopic[(int) $m['topic_id']] = $m;
            }
            if (! isset($matByCat[(int) $m['category_id']])) {
                $matByCat[(int) $m['category_id']] = $m;
            }
        }

        $topics = [];
        foreach ($topicMap as $t) {
            $accuracy = $t['score_max'] > 0
                ? round(($t['score_earned'] / $t['score_max']) * 100, 1)
                : 0.0;

            $matchedMat = $matByTopic[$t['topic_id']] ?? ($matByCat[$t['category_id']] ?? null);

            $topics[] = [
                'topic_id'             => $t['topic_id'],
                'topic_name'           => $t['topic_name'],
                'topic_slug'           => $t['topic_slug'],
                'category_id'          => $t['category_id'],
                'category_code'        => $t['category_code'],
                'category_short'       => $t['category_short'],
                'badge_color'          => $t['badge_color'],
                'total_answered'       => $t['total_answered'],
                'optimal_count'        => $t['optimal_count'],
                'wrong_count'          => $t['wrong_count'],
                'unique_wrong_count'   => count($t['wrong_qids']),
                'score_earned'         => $t['score_earned'],
                'score_max'            => $t['score_max'],
                'accuracy'             => $accuracy,
                'recommended_material' => $matchedMat,
            ];
        }

        // Sort weakest accuracy first, then most wrong answers first
        usort($topics, static function (array $a, array $b): int {
            if ($a['accuracy'] === $b['accuracy']) {
                return $b['wrong_count'] <=> $a['wrong_count'];
            }
            return $a['accuracy'] <=> $b['accuracy'];
        });

        // Pick top weakest topics (< 75% accuracy or has wrong answers)
        $weakest = array_values(array_filter(
            $topics,
            static fn (array $t) => $t['accuracy'] < 80 || $t['unique_wrong_count'] > 0
        ));
        $weakest = array_slice($weakest, 0, 5);

        return [
            'topics'          => $topics,
            'weakest'         => $weakest,
            'wrong_count'     => count($wrongQids),
            'total_evaluated' => $totalEval,
        ];
    }

    /**
     * Get distinct questions the user answered wrongly (or non-optimally) in past completed tryouts.
     */
    public function getWrongQuestionsForUser(int $userId, ?string $categoryCode = null, ?string $topicSlug = null): array
    {
        $db = Database::connect();

        $builder = $db->table('attempt_answers AS aa')
            ->select(
                'aa.question_id, aa.selected_option, aa.score_earned, aa.answered_at, '
                . 'q.*, c.code AS category_code, c.name AS category_name, c.short_name AS category_short, '
                . 'c.badge_color, c.scoring_type, t.name AS topic_name, t.slug AS topic_slug'
            )
            ->join('exam_attempts AS ea', 'ea.id = aa.attempt_id')
            ->join('questions AS q', 'q.id = aa.question_id')
            ->join('categories AS c', 'c.id = q.category_id')
            ->join('topics AS t', 't.id = q.topic_id')
            ->where('ea.user_id', $userId)
            ->where('ea.status', 'completed')
            ->orderBy('aa.id', 'DESC');

        if ($categoryCode) {
            $builder->where('c.code', $categoryCode);
        }
        if ($topicSlug) {
            $builder->where('t.slug', $topicSlug);
        }

        $rows = $builder->get()->getResultArray();

        $wrongMap = [];
        foreach ($rows as $row) {

            $maxQ = max(
                (int) $row['score_a'],
                (int) $row['score_b'],
                (int) $row['score_c'],
                (int) $row['score_d'],
                (int) $row['score_e']
            );
            $isOptimal = ($row['selected_option'] !== null && $row['selected_option'] === $row['correct_option'])
                || ($maxQ > 0 && (int) $row['score_earned'] >= $maxQ);

            $qid = (int) $row['question_id'];
            if (! $isOptimal) {
                if (! isset($wrongMap[$qid])) {
                    $row['wrong_times']        = 1;
                    $row['last_wrong_option']  = $row['selected_option'] ?: '-';
                    $row['last_wrong_score']   = (int) $row['score_earned'];
                    $row['max_question_score'] = $maxQ;
                    $wrongMap[$qid]            = $row;
                } else {
                    $wrongMap[$qid]['wrong_times']++;
                }
            }
        }

        // Sort most frequently missed first
        $result = array_values($wrongMap);
        usort($result, static fn (array $a, array $b) => $b['wrong_times'] <=> $a['wrong_times']);

        return $result;
    }

    /**
     * Build package leaderboard: best completed attempt per participant,
     * sorted by is_passed DESC, total_score DESC, duration_seconds ASC.
     */
    public function getPackageLeaderboard(int $packageId, int $limit = 50): array
    {
        $db = Database::connect();

        $rows = $db->table('exam_attempts AS ea')
            ->select(
                'ea.id, ea.user_id, ea.participant_name, ea.total_score, ea.max_possible_score, '
                . 'ea.twk_score, ea.tiu_score, ea.tkp_score, ea.other_score, ea.is_passed, '
                . 'ea.duration_seconds, ea.finished_at, ea.answered_count, ea.total_questions, '
                . 'u.username, u.full_name, u.target_formasi, u.leaderboard_anonymous'
            )
            ->join('users AS u', 'u.id = ea.user_id', 'left')
            ->where('ea.package_id', $packageId)
            ->where('ea.status', 'completed')
            ->orderBy('ea.is_passed', 'DESC')
            ->orderBy('ea.total_score', 'DESC')
            ->orderBy('ea.duration_seconds', 'ASC')
            ->orderBy('ea.finished_at', 'ASC')
            ->get()
            ->getResultArray();

        // Keep only the single best attempt per user (or per participant_name if guest)
        $bestByKey = [];
        foreach ($rows as $row) {
            $key = $row['user_id'] ? 'u_' . $row['user_id'] : 'g_' . strtolower(trim((string) $row['participant_name']));
            if (! isset($bestByKey[$key])) {
                $bestByKey[$key] = $row;
            }
        }

        $ranked = array_values($bestByKey);
        $result = [];
        foreach ($ranked as $i => $row) {
            $row['rank']         = $i + 1;
            $rawName             = trim((string) ($row['full_name'] ?: $row['participant_name']));
            $row['display_name'] = $rawName !== '' ? $rawName : 'Peserta CASN';
            $row['masked_name']  = self::maskName($row['display_name']);
            $result[]            = $row;
        }

        return [
            'entries'            => array_slice($result, 0, $limit),
            'all_ranked'         => $result,
            'total_participants' => count($result),
        ];
    }

    /**
     * Mask participant name for privacy, e.g. "Budi Santoso" -> "Bu*** Sa***".
     */
    public static function maskName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        if ($parts === []) {
            return 'Pe***';
        }

        $masked = [];
        foreach ($parts as $part) {
            $len = mb_strlen($part);
            if ($len <= 1) {
                $masked[] = $part . '***';
            } elseif ($len <= 3) {
                $masked[] = mb_substr($part, 0, 1) . str_repeat('*', max(2, $len - 1));
            } else {
                $masked[] = mb_substr($part, 0, 2) . str_repeat('*', min(4, $len - 2));
            }
        }

        return implode(' ', $masked);
    }
}

