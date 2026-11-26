<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ExamPackageModel;
use App\Models\QuestionModel;
use App\Models\SettingModel;
use App\Models\StudyMaterialModel;

class Landing extends BaseController
{
    public function index(): string
    {
        $questionModel = new QuestionModel();
        $materialModel = new StudyMaterialModel();
        $packageModel  = new ExamPackageModel();
        $categoryModel = new CategoryModel();
        $settingModel  = new SettingModel();

        return view('landing/index', [
            'title'                 => 'CASNEXAM — Platform Simulasi CAT CPNS & PPPK Berbasis Kisi-Kisi BKN',
            'activeNav'             => 'landing',
            'hideFooter'            => true,
            'allowSelfRegistration' => $settingModel->isSelfRegistrationEnabled(),
            'trialDays'             => $settingModel->getSelfRegisterTrialDays(),
            'renewalPackages'       => SettingModel::getRenewalPackages(),
            'scheduledEvents'       => $packageModel->getScheduledEvents(2),
            'stats'                 => [
                'questions' => $questionModel->countAllResults(),
                'materials' => $materialModel->where('is_published', 1)->countAllResults(),
                'packages'  => $packageModel->countAllResults(),
                'categories'=> $categoryModel->countAllResults(),
            ],
        ]);
    }

    /**
     * Public 5-question interactive Mini CAT Demo (no login required).
     */
    public function demoTryout(): string
    {
        $questionModel = new QuestionModel();
        $settingModel  = new SettingModel();

        // Pick 2 TWK, 2 TIU, 1 TKP for balanced SKD taste
        $picked = [];
        $quotas = ['TWK' => 2, 'TIU' => 2, 'TKP' => 1];
        foreach ($quotas as $code => $limit) {
            $rows = $questionModel->select(
                'questions.*, c.code AS category_code, c.short_name AS category_short, '
                . 'c.badge_color, c.scoring_type, t.name AS topic_name'
            )
                ->join('categories AS c', 'c.id = questions.category_id')
                ->join('topics AS t', 't.id = questions.topic_id')
                ->where('c.code', $code)
                ->orderBy('questions.id', 'ASC')
                ->findAll($limit);
            foreach ($rows as $r) {
                $picked[] = $r;
            }
        }

        if ($picked === []) {
            $picked = $questionModel->select(
                'questions.*, c.code AS category_code, c.short_name AS category_short, '
                . 'c.badge_color, c.scoring_type, t.name AS topic_name'
            )
                ->join('categories AS c', 'c.id = questions.category_id')
                ->join('topics AS t', 't.id = questions.topic_id')
                ->findAll(5);
        }

        return view('landing/demo', [
            'title'                 => 'Coba Gratis Mini Tryout CAT (5 Soal) — CASNEXAM',
            'activeNav'             => 'demo',
            'hideFooter'            => true,
            'questions'             => $picked,
            'allowSelfRegistration' => $settingModel->isSelfRegistrationEnabled(),
            'trialDays'             => $settingModel->getSelfRegisterTrialDays(),
        ]);
    }
}

