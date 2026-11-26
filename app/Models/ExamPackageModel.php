<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamPackageModel extends Model
{
    protected $table         = 'exam_packages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'slug', 'title', 'subtitle', 'exam_group', 'mode',
        'duration_minutes', 'passing_info', 'badge_color', 'is_featured',
        'is_scheduled_event', 'scheduled_start', 'scheduled_end', 'announcement_text', 'max_attempts',
        'description',
    ];

    public function getAllWithCounts(?string $group = null): array
    {
        // Pre-aggregated subqueries prevent O(questions * attempts) Cartesian explosion
        $builder = $this->db->table('exam_packages AS ep')
            ->select('ep.*, COALESCE(pq.question_count, 0) AS question_count, COALESCE(ea.attempt_count, 0) AS attempt_count', false)
            ->join('(SELECT package_id, COUNT(*) AS question_count FROM package_questions GROUP BY package_id) AS pq', 'pq.package_id = ep.id', 'left', false)
            ->join('(SELECT package_id, COUNT(*) AS attempt_count FROM exam_attempts GROUP BY package_id) AS ea', 'ea.package_id = ep.id', 'left', false)
            ->orderBy('ep.is_scheduled_event', 'DESC')
            ->orderBy('ep.is_featured', 'DESC')
            ->orderBy('ep.id', 'ASC');

        if ($group) {
            $builder->where('ep.exam_group', $group);
        }

        return $builder->get()->getResultArray();
    }

    public function getScheduledEvents(int $limit = 4): array
    {
        try {
            $rows = $this->db->table('exam_packages AS ep')
                ->select('ep.*, COALESCE(pq.question_count, 0) AS question_count, COALESCE(ea.attempt_count, 0) AS attempt_count', false)
                ->join('(SELECT package_id, COUNT(*) AS question_count FROM package_questions GROUP BY package_id) AS pq', 'pq.package_id = ep.id', 'left', false)
                ->join('(SELECT package_id, COUNT(*) AS attempt_count FROM exam_attempts GROUP BY package_id) AS ea', 'ea.package_id = ep.id', 'left', false)
                ->where('ep.is_scheduled_event', 1)
                ->orderBy('ep.scheduled_start', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($rows as &$r) {
                $r['schedule_state'] = self::evaluateSchedule($r);
            }
            unset($r);

            return $rows;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Evaluate Tryout Akbar schedule status: open_regular | upcoming | live | closed
     */
    public static function evaluateSchedule(array $pkg): array
    {
        if (empty($pkg['is_scheduled_event'])) {
            return [
                'is_event'    => false,
                'status'      => 'open_regular',
                'can_start'   => true,
                'label'       => 'Tersedia Kapan Saja',
                'badge_color' => 'primary',
                'target_ts'   => null,
            ];
        }

        $now     = time();
        $startTs = ! empty($pkg['scheduled_start']) ? strtotime((string) $pkg['scheduled_start']) : null;
        $endTs   = ! empty($pkg['scheduled_end']) ? strtotime((string) $pkg['scheduled_end']) : null;

        if ($startTs && $now < $startTs) {
            return [
                'is_event'    => true,
                'status'      => 'upcoming',
                'can_start'   => false,
                'label'       => 'Segera Dibuka',
                'badge_color' => 'warning',
                'target_ts'   => $startTs,
                'message'     => 'Tryout Akbar ini baru dibuka pada ' . date('d/m/Y H:i', $startTs) . ' WIB.',
            ];
        }

        if ($endTs && $now > $endTs) {
            return [
                'is_event'    => true,
                'status'      => 'closed',
                'can_start'   => false,
                'label'       => 'Sudah Ditutup',
                'badge_color' => 'secondary',
                'target_ts'   => $endTs,
                'message'     => 'Jadwal Tryout Akbar ini telah berakhir pada ' . date('d/m/Y H:i', $endTs) . ' WIB.',
            ];
        }

        return [
            'is_event'    => true,
            'status'      => 'live',
            'can_start'   => true,
            'label'       => 'Sedang Berlangsung (LIVE)',
            'badge_color' => 'danger',
            'target_ts'   => $endTs,
            'message'     => $endTs ? ('Dibuka s.d. ' . date('d/m/Y H:i', $endTs) . ' WIB') : 'Sedang dibuka sekarang',
        ];
    }

    public static function groupLabel(string $group): string
    {
        return match ($group) {
            'PAKET_LENGKAP' => 'Paket Lengkap',
            'SKD'           => 'SKD CPNS',
            'PPPK'          => 'PPPK',
            'SKB'           => 'SKB',
            default         => $group,
        };
    }

    public static function isSkdGroup(?string $group): bool
    {
        return in_array((string) $group, ['SKD', 'PAKET_LENGKAP'], true);
    }

    public function getGroupCounts(): array
    {
        $rows = $this->db->table($this->table)
            ->select('exam_group, COUNT(*) AS cnt')
            ->groupBy('exam_group')
            ->get()
            ->getResultArray();
        $map   = [];
        $total = 0;
        foreach ($rows as $r) {
            $c = (int) ($r['cnt'] ?? 0);
            $map[(string) $r['exam_group']] = $c;
            $total += $c;
        }
        $map['_all'] = $total;
        return $map;
    }

    public function findBySlugWithCount(string $slug): ?array
    {
        return $this->select('exam_packages.*, COUNT(DISTINCT pq.question_id) AS question_count')
            ->join('package_questions AS pq', 'pq.package_id = exam_packages.id', 'left')
            ->where('exam_packages.slug', $slug)
            ->groupBy('exam_packages.id')
            ->first();
    }
}
