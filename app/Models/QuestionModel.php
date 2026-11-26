<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table         = 'questions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id', 'topic_id', 'question_code', 'question_text', 'question_svg', 'question_image',
        'option_a', 'option_b', 'option_c', 'option_d', 'option_e',
        'score_a', 'score_b', 'score_c', 'score_d', 'score_e',
        'correct_option', 'explanation', 'difficulty', 'source_reference', 'year_tag',
    ];

    public function getFilteredBuilder(array $filters = [])
    {
        $builder = $this->select(
            'questions.*, c.code AS category_code, c.name AS category_name, '
            . 'c.short_name AS category_short, c.badge_color, c.scoring_type, '
            . 't.name AS topic_name, t.slug AS topic_slug'
        )
            ->join('categories AS c', 'c.id = questions.category_id')
            ->join('topics AS t', 't.id = questions.topic_id');

        if (! empty($filters['category'])) {
            $builder->where('c.code', $filters['category']);
        }

        if (! empty($filters['topic'])) {
            $builder->where('t.slug', $filters['topic']);
        }

        if (! empty($filters['difficulty'])) {
            $builder->where('questions.difficulty', $filters['difficulty']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('questions.question_text', $q)
                ->orLike('questions.explanation', $q)
                ->orLike('questions.question_code', $q)
                ->orLike('t.name', $q)
                ->orLike('questions.source_reference', $q)
                ->groupEnd();
        }

        return $builder->orderBy('c.sort_order', 'ASC')
            ->orderBy('questions.id', 'ASC');
    }

    public function getDetailedById(int $id): ?array
    {
        return $this->select(
            'questions.*, c.code AS category_code, c.name AS category_name, '
            . 'c.short_name AS category_short, c.badge_color, c.scoring_type, '
            . 't.name AS topic_name'
        )
            ->join('categories AS c', 'c.id = questions.category_id')
            ->join('topics AS t', 't.id = questions.topic_id')
            ->where('questions.id', $id)
            ->first();
    }

    public function getByPackageId(int $packageId): array
    {
        return $this->select(
            'questions.*, pq.sort_order AS pkg_order, '
            . 'c.code AS category_code, c.short_name AS category_short, '
            . 'c.badge_color, c.scoring_type, t.name AS topic_name, t.slug AS topic_slug'
        )
            ->join('package_questions AS pq', 'pq.question_id = questions.id')
            ->join('categories AS c', 'c.id = questions.category_id')
            ->join('topics AS t', 't.id = questions.topic_id')
            ->where('pq.package_id', $packageId)
            ->orderBy('pq.sort_order', 'ASC')
            ->findAll();
    }

    public function getOptionScore(array $question, ?string $option): int
    {
        if (! $option) {
            return 0;
        }
        $key = 'score_' . strtolower($option);
        return (int) ($question[$key] ?? 0);
    }

    public function getMaxScore(array $question): int
    {
        return max(
            (int) $question['score_a'],
            (int) $question['score_b'],
            (int) $question['score_c'],
            (int) $question['score_d'],
            (int) $question['score_e']
        );
    }
}
