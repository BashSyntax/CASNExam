<?php

namespace App\Models;

use CodeIgniter\Model;

class TopicModel extends Model
{
    protected $table         = 'topics';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['category_id', 'slug', 'name', 'description'];

    public function getWithCategory(?int $categoryId = null): array
    {
        $builder = $this->select('topics.*, c.code AS category_code, c.short_name AS category_short, c.badge_color, COUNT(q.id) AS question_count')
            ->join('categories AS c', 'c.id = topics.category_id')
            ->join('questions AS q', 'q.topic_id = topics.id', 'left')
            ->groupBy('topics.id')
            ->orderBy('c.sort_order', 'ASC')
            ->orderBy('topics.id', 'ASC');

        if ($categoryId) {
            $builder->where('topics.category_id', $categoryId);
        }

        return $builder->findAll();
    }
}
