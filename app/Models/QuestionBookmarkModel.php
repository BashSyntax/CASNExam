<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionBookmarkModel extends Model
{
    protected $table         = 'question_bookmarks';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'question_id', 'note', 'created_at'];

    /**
     * Return associative map [question_id => true] for quick lookup in views.
     */
    public function getBookmarkedIdsMap(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        try {
            $rows = $this->select('question_id')
                ->where('user_id', $userId)
                ->findAll();

            $map = [];
            foreach ($rows as $row) {
                $map[(int) $row['question_id']] = true;
            }
            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function toggleBookmark(int $userId, int $questionId, ?string $note = null): array
    {
        $existing = $this->where('user_id', $userId)
            ->where('question_id', $questionId)
            ->first();

        if ($existing) {
            $this->delete((int) $existing['id']);
            return ['bookmarked' => false];
        }

        $this->insert([
            'user_id'     => $userId,
            'question_id' => $questionId,
            'note'        => $note !== null ? mb_substr(trim($note), 0, 250) : null,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return ['bookmarked' => true];
    }

    public function updateNote(int $userId, int $questionId, string $note): bool
    {
        $existing = $this->where('user_id', $userId)
            ->where('question_id', $questionId)
            ->first();

        if (! $existing) {
            return false;
        }

        return (bool) $this->update((int) $existing['id'], [
            'note' => mb_substr(trim($note), 0, 250) ?: null,
        ]);
    }

    public function getDetailedByUser(int $userId, ?string $categoryCode = null): array
    {
        $builder = $this->select(
            'question_bookmarks.id AS bookmark_id, question_bookmarks.note AS bookmark_note, '
            . 'question_bookmarks.created_at AS bookmarked_at, '
            . 'q.*, c.code AS category_code, c.name AS category_name, c.short_name AS category_short, '
            . 'c.badge_color, c.scoring_type, t.name AS topic_name, t.slug AS topic_slug'
        )
            ->join('questions AS q', 'q.id = question_bookmarks.question_id')
            ->join('categories AS c', 'c.id = q.category_id')
            ->join('topics AS t', 't.id = q.topic_id')
            ->where('question_bookmarks.user_id', $userId)
            ->orderBy('question_bookmarks.id', 'DESC');

        if ($categoryCode) {
            $builder->where('c.code', $categoryCode);
        }

        return $builder->findAll();
    }

    public function countByUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }
        try {
            return (int) $this->where('user_id', $userId)->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

