<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('is_logged_in')) {
            return redirect()->to('/login')->with('info', 'Silakan login menggunakan akun Administrator.');
        }

        $userId    = (int) $session->get('user_id');
        $userModel = new UserModel();
        $user      = $userId > 0 ? $userModel->find($userId) : null;

        if (! $user || ! (int) $user['is_active'] || $userModel->isExpired($user)) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif atau telah kedaluwarsa.');
        }

        $dbToken   = (string) ($user['active_session_token'] ?? '');
        $sessToken = (string) ($session->get('active_session_token') ?? '');
        if ($dbToken !== '' && $sessToken !== '' && ! hash_equals($dbToken, $sessToken)) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda sedang login di sesi lain. Silakan login ulang.');
        }

        $session->set([
            'user_name' => $user['full_name'],
            'user_role' => $user['role'],
        ]);

        if ($user['role'] !== 'admin') {
            return redirect()->to('/akun')->with('error', 'Akses ditolak. Halaman ini hanya untuk akun Administrator.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
