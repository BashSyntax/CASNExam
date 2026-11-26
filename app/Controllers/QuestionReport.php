<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\QuestionModel;
use App\Models\QuestionReportModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class QuestionReport extends BaseController
{
    public function submit(): ResponseInterface
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Silakan login terlebih dahulu.']);
        }

        $payload     = $this->getRequestPayload();
        $questionId  = (int) ($payload['question_id'] ?? 0);
        $reportType  = trim((string) ($payload['report_type'] ?? 'typo'));
        $description = trim((string) ($payload['description'] ?? ''));

        if (! array_key_exists($reportType, QuestionReportModel::REPORT_TYPES)) {
            $reportType = 'other';
        }

        if (mb_strlen($description) < 8) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'message'   => 'Mohon jelaskan kendala soal minimal 8 karakter.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $question = (new QuestionModel())->find($questionId);
        if (! $question) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Soal tidak ditemukan.']);
        }

        $reportModel = new QuestionReportModel();
        $reportId    = (int) $reportModel->insert([
            'user_id'     => $userId,
            'question_id' => $questionId,
            'report_type' => $reportType,
            'description' => mb_substr($description, 0, 1000),
            'status'      => 'pending',
            'created_at'  => date('Y-m-d H:i:s'),
        ], true);

        ActivityLogger::record(
            'question_reported',
            'bank_soal',
            sprintf('Melaporkan soal %s (%s): %s', $question['question_code'], QuestionReportModel::REPORT_TYPES[$reportType], mb_strimwidth($description, 0, 90, '...')),
            ['question_code' => $question['question_code'], 'report_type' => $reportType],
            'question_report',
            $reportId
        );

        return $this->response->setJSON([
            'ok'        => true,
            'message'   => 'Terima kasih! Laporan soal ' . $question['question_code'] . ' telah masuk ke antrean moderasi Admin.',
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function adminIndex(): string
    {
        $reportModel = new QuestionReportModel();
        $status      = (string) $this->request->getGet('status');

        return view('admin_report/index', [
            'title'        => 'Moderasi Laporan Soal Peserta — Admin CASNEXAM',
            'activeNav'    => 'admin_report',
            'reports'      => $reportModel->getAllWithDetails($status ?: null, 150),
            'activeStatus' => $status,
            'pendingCount' => $reportModel->countPending(),
            'reportTypes'  => QuestionReportModel::REPORT_TYPES,
        ]);
    }

    public function resolve(int $id): RedirectResponse
    {
        return $this->updateStatus($id, 'resolved', 'Laporan ditandai selesai / soal telah diperbaiki.');
    }

    public function reject(int $id): RedirectResponse
    {
        return $this->updateStatus($id, 'rejected', 'Laporan ditolak / soal dinilai sudah sesuai kisi-kisi.');
    }

    private function updateStatus(int $id, string $status, string $defaultMsg): RedirectResponse
    {
        $reportModel = new QuestionReportModel();
        $report      = $reportModel->find($id);
        if (! $report) {
            return redirect()->to('/admin/laporan-soal')->with('error', 'Laporan soal tidak ditemukan.');
        }

        $note = mb_substr(trim((string) $this->request->getPost('admin_note')) ?: $defaultMsg, 0, 240);

        $reportModel->update($id, [
            'status'      => $status,
            'admin_note'  => $note,
            'resolved_by' => (int) session()->get('user_id'),
            'resolved_at' => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'admin_moderate_report',
            'admin_soal',
            sprintf('Moderasi laporan soal #%d → %s (%s)', $id, strtoupper($status), $note),
            ['report_id' => $id, 'status' => $status],
            'question_report',
            $id
        );

        return redirect()->to('/admin/laporan-soal')->with('success', $defaultMsg);
    }
}

