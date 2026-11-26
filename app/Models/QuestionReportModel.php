<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionReportModel extends Model
{
    protected $table         = 'question_reports';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'question_id', 'report_type', 'description',
        'status', 'admin_note', 'resolved_by', 'resolved_at', 'created_at',
    ];

    public const REPORT_TYPES = [
        'typo'         => 'Typo / Kesalahan Penulisan',
        'wrong_key'    => 'Kunci Jawaban / Bobot Diragukan',
        'unclear'      => 'Soal Tidak Jelas / Gambar Rusak',
        'outdated'     => 'Regulasi / Materi Sudah Berubah',
        'other'        => 'Lainnya',
    ];

    public function countPending(): int
    {
        try {
            return (int) $this->where('status', 'pending')->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getAllWithDetails(?string $status = null, int $limit = 100): array
    {
        $builder = $this->select(
            'question_reports.*, q.question_code, q.question_text, '
            . 'c.short_name AS category_short, c.badge_color, '
            . 'u.username, u.full_name, r.username AS resolver_username'
        )
            ->join('questions AS q', 'q.id = question_reports.question_id')
            ->join('categories AS c', 'c.id = q.category_id')
            ->join('users AS u', 'u.id = question_reports.user_id', 'left')
            ->join('users AS r', 'r.id = question_reports.resolved_by', 'left')
            ->orderBy('question_reports.id', 'DESC');

        if ($status && in_array($status, ['pending', 'resolved', 'rejected'], true)) {
            $builder->where('question_reports.status', $status);
        }

        return $builder->findAll($limit);
    }
}

