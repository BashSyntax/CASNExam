<?php

namespace App\Models;

use CodeIgniter\Model;

class StudyMaterialModel extends Model
{
    protected $table         = 'study_materials';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id', 'topic_id', 'slug', 'title', 'summary', 'content_html',
        'key_takeaways', 'source_name', 'source_url', 'reading_minutes',
        'difficulty', 'sort_order', 'is_published', 'created_by',
    ];

    public function getFiltered(array $filters = [], bool $onlyPublished = true, ?int $limit = null): array
    {
        // Select lightweight listing fields (skip heavy content_html / key_takeaways blobs on list views)
        $builder = $this->select(
            'study_materials.id, study_materials.category_id, study_materials.topic_id, '
            . 'study_materials.slug, study_materials.title, study_materials.summary, '
            . 'study_materials.source_name, study_materials.reading_minutes, study_materials.difficulty, '
            . 'study_materials.sort_order, study_materials.is_published, study_materials.updated_at, '
            . 'c.code AS category_code, c.name AS category_name, '
            . 'c.short_name AS category_short, c.badge_color, c.icon AS category_icon, '
            . 't.name AS topic_name, t.slug AS topic_slug'
        )
            ->join('categories AS c', 'c.id = study_materials.category_id')
            ->join('topics AS t', 't.id = study_materials.topic_id', 'left');

        if ($onlyPublished) {
            $builder->where('study_materials.is_published', 1);
        }

        if (! empty($filters['category'])) {
            $builder->where('c.code', $filters['category']);
        }

        if (! empty($filters['difficulty'])) {
            $builder->where('study_materials.difficulty', $filters['difficulty']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('study_materials.title', $q)
                ->orLike('study_materials.summary', $q)
                ->orLike('study_materials.source_name', $q)
                ->orLike('t.name', $q)
                ->groupEnd();
        }

        $builder->orderBy('c.sort_order', 'ASC')
            ->orderBy('study_materials.sort_order', 'ASC')
            ->orderBy('study_materials.id', 'ASC');

        return $limit !== null ? $builder->findAll($limit) : $builder->findAll();
    }

    public function findBySlugDetailed(string $slug): ?array
    {
        return $this->select(
            'study_materials.*, c.code AS category_code, c.name AS category_name, '
            . 'c.short_name AS category_short, c.badge_color, c.icon AS category_icon, '
            . 't.name AS topic_name, t.slug AS topic_slug'
        )
            ->join('categories AS c', 'c.id = study_materials.category_id')
            ->join('topics AS t', 't.id = study_materials.topic_id', 'left')
            ->where('study_materials.slug', $slug)
            ->first();
    }
}

