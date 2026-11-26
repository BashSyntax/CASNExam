<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code', 'name', 'short_name', 'exam_group', 'scoring_type',
        'passing_grade', 'max_score', 'official_question_count',
        'badge_color', 'icon', 'description', 'regulation_ref', 'sort_order',
    ];

    public function getWithStats(): array
    {
        // Pre-aggregated subqueries avoid Cartesian multiplication (topics x questions)
        return $this->db->table('categories AS c')
            ->select('c.*, COALESCE(q.question_count, 0) AS question_count, COALESCE(t.topic_count, 0) AS topic_count', false)
            ->join('(SELECT category_id, COUNT(*) AS topic_count FROM topics GROUP BY category_id) AS t', 't.category_id = c.id', 'left', false)
            ->join('(SELECT category_id, COUNT(*) AS question_count FROM questions GROUP BY category_id) AS q', 'q.category_id = c.id', 'left', false)
            ->orderBy('c.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }
}
