<?php

namespace App\Filters;

use App\Libraries\ActivityLogger;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('is_logged_in')) {
            $path = trim($request->getUri()->getPath(), '/');
            if ($request->getMethod() === 'GET' && $path !== '' && $path !== 'index.php') {
                $session->set('intended_url', current_url(true)->__toString());
            }

            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'ok'      => false,
                    'message' => 'Silakan login terlebih dahulu untuk melanjutkan.',
                ]);
            }

            if ($path === '' || $path === 'index.php') {
                return redirect()->to('/login');
            }

            return redirect()->to('/login')->with('info', 'Silakan login terlebih dahulu untuk mengakses fitur CASNEXAM.');
        }

        // Sync active status, account expiry, single active session, role & hardware lock from DB
        $userId = (int) $session->get('user_id');
        if ($userId > 0) {
            $userModel = new UserModel();
            $user      = $userModel->find($userId);

            if (! $user || ! (int) $user['is_active']) {
                $session->destroy();
                return $this->kickResponse($request, 'Sesi berakhir atau akun Anda sedang dinonaktifkan oleh Administrator.');
            }

            if ($userModel->isExpired($user)) {
                ActivityLogger::record(
                    'login_expired',
                    'auth',
                    'Sesi dihentikan otomatis karena masa aktif akun @' . $user['username'] . ' telah berakhir (' . $user['expires_at'] . ')',
                    ['expires_at' => $user['expires_at']],
                    'user',
                    $userId,
                    $userId
                );
                $session->destroy();
                return $this->kickResponse($request, 'Masa aktif akun Anda telah berakhir pada ' . $user['expires_at'] . '. Hubungi Administrator untuk perpanjangan.');
            }

            // Single Active Session Enforcement (1 Account = 1 Active Session)
            $dbSessionToken   = (string) ($user['active_session_token'] ?? '');
            $sessSessionToken = (string) ($session->get('active_session_token') ?? '');
            if ($dbSessionToken !== '' && $sessSessionToken !== '' && ! hash_equals($dbSessionToken, $sessSessionToken)) {
                ActivityLogger::record(
                    'session_kicked',
                    'auth',
                    'Sesi lama akun @' . $user['username'] . ' dihentikan karena login baru dari sesi lain',
                    [],
                    'user',
                    $userId,
                    $userId
                );
                $session->destroy();
                return $this->kickResponse($request, 'Akun Anda sedang digunakan pada sesi login lain. Hanya 1 sesi aktif yang diizinkan.');
            }

            // Hardware Lock Sync
            if ((int) ($user['enforce_hardware_lock'] ?? 1) === 1) {
                $dbHw   = strtoupper(trim((string) ($user['hardware_code'] ?? '')));
                $sessHw = strtoupper(trim((string) ($session->get('hardware_code') ?? '')));
                if ($dbHw !== '' && $sessHw !== '' && $dbHw !== $sessHw) {
                    $session->destroy();
                    return $this->kickResponse($request, 'Perangkat terdaftar untuk akun ini telah diubah oleh Administrator. Silakan login kembali dari perangkat yang terdaftar.');
                }
            }

            $today     = date('Y-m-d');
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $lastQuiz  = (string) ($user['last_daily_quiz_date'] ?? '');
            $liveStreak = ($lastQuiz === $today || $lastQuiz === $yesterday)
                ? (int) ($user['daily_streak'] ?? 0)
                : 0;

            $session->set([
                'user_name'         => $user['full_name'],
                'user_role'         => $user['role'],
                'user_expires_at'   => $user['expires_at'] ?? null,
                'user_daily_streak' => $liveStreak,
            ]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function kickResponse(RequestInterface $request, string $message): ResponseInterface
    {
        if ($request->isAJAX()) {
            return service('response')->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => $message,
            ]);
        }

        return redirect()->to('/login')->with('error', $message);
    }
}
