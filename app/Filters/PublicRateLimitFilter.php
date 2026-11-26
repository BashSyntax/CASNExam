<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Lightweight per-IP rate limiter for sensitive public endpoints
 * (voucher checks, phone/referral checks, login/register/reset submissions)
 * to prevent automated scraping, enumeration, and spam.
 */
class PublicRateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        $throttler = Services::throttler();
        $ip        = (string) $request->getIPAddress();
        $bucket    = is_array($arguments) && isset($arguments[0]) ? (string) $arguments[0] : 'public';
        $capacity  = is_array($arguments) && isset($arguments[1]) ? max(5, (int) $arguments[1]) : 30;
        $seconds   = is_array($arguments) && isset($arguments[2]) ? max(10, (int) $arguments[2]) : 60;

        $key = 'rl_' . $bucket . '_' . md5($ip);
        if ($throttler->check($key, $capacity, $seconds) === false) {
            $retrySec = max(1, (int) $throttler->getTokenTime());
            $msg      = 'Terlalu banyak permintaan dari jaringan Anda. Silakan tunggu ' . $retrySec . ' detik lalu coba lagi.';

            if ($request->isAJAX() || str_contains(strtolower((string) $request->getHeaderLine('Accept')), 'application/json')) {
                return Services::response()
                    ->setStatusCode(429)
                    ->setHeader('Retry-After', (string) $retrySec)
                    ->setJSON([
                        'ok'      => false,
                        'valid'   => false,
                        'error'   => $msg,
                        'message' => $msg,
                    ]);
            }

            return redirect()->back()->with('error', $msg);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

