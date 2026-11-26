<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\CategoryModel;
use App\Models\ReferenceModel;
use App\Models\TopicModel;

class Referensi extends BaseController
{
    public function index(): string
    {
        if (session()->get('is_logged_in')) {
            ActivityLogger::record('view_referensi', 'referensi', 'Membuka halaman Kisi-Kisi Resmi & Katalog Referensi CASN');
        }

        $categoryModel  = new CategoryModel();
        $topicModel     = new TopicModel();
        $referenceModel = new ReferenceModel();

        $categories = $categoryModel->getWithStats();
        $allTopics  = $topicModel->getWithCategory();

        $topicsByCategory = [];
        foreach ($allTopics as $topic) {
            $topicsByCategory[(int) $topic['category_id']][] = $topic;
        }

        $references = $referenceModel->orderBy('id', 'ASC')->findAll();
        foreach ($references as &$ref) {
            $decoded          = json_decode((string) $ref['key_points'], true);
            $ref['points']    = is_array($decoded) ? $decoded : [];
        }
        unset($ref);

        return view('referensi/index', [
            'title'            => 'Kisi-Kisi Resmi, Passing Grade & Referensi CASN/CPNS — CASNEXAM',
            'activeNav'        => 'referensi',
            'categories'       => $categories,
            'topicsByCategory' => $topicsByCategory,
            'references'       => $references,
        ]);
    }
}

