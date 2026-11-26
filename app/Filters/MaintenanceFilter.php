<?php

namespace App\Filters;

use App\Models\SettingModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * 1-Click Maintenance Mode filter.
 * When enabled in Admin -> Sistem, shows HTTP 503 maintenance page to regular visitors
 * while always allowing Administrators, /login, /logout, and payment gateway webhooks.
 */
class MaintenanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        // Always allow Admin users who are already logged in
        if (session()->get('is_logged_in') && session()->get('user_role') === 'admin') {
            return null;
        }

        // Always allow login/logout and payment gateway webhooks so Admin & PG never get blocked
        $path = trim($request->getUri()->getPath(), '/');
        if (
            $path === 'login'
            || $path === 'logout'
            || str_starts_with($path, 'webhook/')
            || str_starts_with($path, 'assets/')
        ) {
            return null;
        }

        $settingModel = new SettingModel();
        if ($settingModel->getValue('maintenance_mode', '0') !== '1') {
            return null;
        }

        $message = $settingModel->getValue(
            'maintenance_message',
            'CASNEXAM sedang melakukan pemeliharaan sistem dan pembaruan bank soal. Silakan kembali beberapa saat lagi.'
        );
        $waUrl = $settingModel->buildWhatsappUrl('Halo Admin CASNEXAM, saya melihat situs sedang dalam pemeliharaan. Kapan perkiraan aktif kembali?');

        if ($request->isAJAX()) {
            return Services::response()
                ->setStatusCode(503)
                ->setJSON(['ok' => false, 'error' => $message]);
        }

        return Services::response()
            ->setStatusCode(503)
            ->setHeader('Retry-After', '1800')
            ->setBody(view('errors/html/maintenance', [
                'message' => $message,
                'waUrl'   => $waUrl,
            ]));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

