<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\ActivityLogModel;
use App\Models\ExamAttemptModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Account extends BaseController
{
    public function dashboard(): string
    {
        $userId       = (int) session()->get('user_id');
        $userRole     = (string) session()->get('user_role');
        $userModel    = new UserModel();
        $attemptModel = new ExamAttemptModel();
        $logModel     = new ActivityLogModel();
        $settingModel = new SettingModel();

        $user = $userModel->find($userId);

        $scope = (string) $this->request->getGet('scope');
        $showAllLogs = ($userRole === 'admin' && $scope === 'all');

        $logFilters = [
            'user_id' => $showAllLogs ? null : $userId,
            'module'  => (string) $this->request->getGet('module'),
            'action'  => (string) $this->request->getGet('action'),
            'q'       => (string) $this->request->getGet('q'),
        ];

        $logs      = $logModel->getFilteredBuilder($logFilters)->paginate(15, 'logs');
        $logPager  = $logModel->pager;
        $totalLogs = $logModel->where('user_id', $userId)->countAllResults();

        $myAttempts = $attemptModel->getRecentWithPackage($userId, 10);
        $stats      = $attemptModel->getUserStats($userId);

        $loginHistory = $logModel->where('user_id', $userId)
            ->whereIn('action', ['login', 'logout', 'login_failed'])
            ->orderBy('id', 'DESC')
            ->findAll(8);

        return view('account/dashboard', [
            'title'           => 'Dashboard Akun & Log Aktivitas — CASNEXAM',
            'activeNav'       => 'akun',
            'user'            => $user,
            'stats'           => $stats,
            'totalLogs'       => $totalLogs,
            'myAttempts'      => $myAttempts,
            'logs'            => $logs,
            'logPager'        => $logPager,
            'logFilters'      => $logFilters,
            'showAllLogs'     => $showAllLogs,
            'loginHistory'    => $loginHistory,
            'adminWhatsapp'      => $settingModel->getAdminWhatsapp(),
            'waMeNumber'         => $settingModel->getWhatsappWaMeNumber(),
            'waIsUsername'       => $settingModel->isWhatsappUsername(),
            'waMeFallbackNumber' => $settingModel->getWhatsappFallbackWaMeNumber(),
            'renewalPackages'    => SettingModel::getRenewalPackages(),
        ]);
    }

    public function updateProfile(): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user) {
            return redirect()->to('/login');
        }

        $rules = [
            'full_name'      => 'required|min_length[3]|max_length[120]',
            'target_formasi' => 'permit_empty|max_length[120]',
        ];

        $newPassword = (string) $this->request->getPost('new_password');
        if ($newPassword !== '') {
            $rules['new_password']         = 'min_length[6]';
            $rules['new_password_confirm'] = 'matches[new_password]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $rawPhone  = trim((string) $this->request->getPost('phone_number'));
        $normPhone = null;
        if ($rawPhone !== '') {
            $normPhone = UserModel::normalizePhone($rawPhone);
            if ($normPhone === null) {
                return redirect()->back()->withInput()->with('error', 'Format Nomor WhatsApp tidak valid. Gunakan 10–15 digit angka (contoh: 081234567890).');
            }
            $otherPhoneOwner = $userModel->findByPhone($normPhone, $userId);
            if ($otherPhoneOwner) {
                return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp tersebut sudah terdaftar pada akun lain. 1 Nomor WhatsApp hanya untuk 1 akun.');
            }
        }

        $updateData = [
            'full_name'             => trim((string) $this->request->getPost('full_name')),
            'phone_number'          => $normPhone,
            'target_formasi'        => trim((string) $this->request->getPost('target_formasi')),
            'leaderboard_anonymous' => $this->request->getPost('leaderboard_anonymous') === '1' ? 1 : 0,
        ];

        $changedFields = ['full_name', 'target_formasi'];
        if ($newPassword !== '') {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $changedFields[]             = 'password';
        }

        $userModel->update($userId, $updateData);
        session()->set('user_name', $updateData['full_name']);

        ActivityLogger::record(
            'profile_update',
            'profile',
            'Memperbarui profil akun (' . implode(', ', $changedFields) . ')',
            ['changed_fields' => $changedFields],
            'user',
            $userId,
            $userId
        );

        return redirect()->to('/akun')->with('success', 'Profil akun berhasil diperbarui dan tercatat di log aktivitas.');
    }
}

