<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;
use Config\Turnstile as TurnstileConfig;

/**
 * Centralized Cloudflare Turnstile integration library (Managed mode).
 *
 * Handles frontend widget rendering, single-include script management,
 * and strict server-side token verification via Cloudflare Siteverify API.
 */
class Turnstile
{
    public const RESPONSE_FIELD = 'cf-turnstile-response';

    private TurnstileConfig $config;
    private ?CURLRequest $httpClient;
    private bool $isProduction;
    private bool $scriptNeeded   = false;
    private bool $scriptRendered = false;

    public function __construct(?TurnstileConfig $config = null, ?CURLRequest $httpClient = null, ?bool $isProduction = null)
    {
        $this->config       = $config ?? config(TurnstileConfig::class);
        $this->httpClient   = $httpClient;
        $this->isProduction = $isProduction ?? (defined('ENVIRONMENT') && ENVIRONMENT === 'production');
    }

    public function isEnabled(): bool
    {
        return $this->config->enabled;
    }

    public function getSiteKey(): string
    {
        return trim($this->config->siteKey);
    }

    public function getScriptUrl(): string
    {
        return $this->config->scriptUrl;
    }

    public function isScriptNeeded(): bool
    {
        return $this->scriptNeeded && $this->isEnabled() && $this->getSiteKey() !== '';
    }

    public function resetRenderState(): void
    {
        $this->scriptNeeded   = false;
        $this->scriptRendered = false;
    }

    /**
     * Render the Cloudflare Turnstile Managed widget container for a form.
     *
     * @param array<string, mixed> $options Optional attributes: id, theme, size, class, callback, expired_callback, error_callback
     */
    public function renderWidget(string $action, array $options = []): string
    {
        if (! $this->isEnabled()) {
            return '';
        }

        $safeAction = $this->sanitizeAction($action);
        $siteKey    = $this->getSiteKey();

        if ($siteKey === '') {
            log_message('warning', 'Turnstile widget cannot render: TURNSTILE_SITE_KEY is empty (action={action}).', [
                'action' => $safeAction,
            ]);

            return '<div class="alert alert-warning py-2 px-3 small rounded-3 my-3 mb-3" role="alert">'
                . '<i class="bi bi-shield-exclamation me-1"></i>'
                . 'Verifikasi keamanan belum dikonfigurasi. Hubungi Administrator.'
                . '</div>';
        }

        $this->scriptNeeded = true;

        $themeCandidate = (string) ($options['theme'] ?? 'auto');
        $theme          = in_array($themeCandidate, ['auto', 'light', 'dark'], true)
            ? $themeCandidate
            : 'auto';

        $sizeCandidate = (string) ($options['size'] ?? 'flexible');
        $size          = in_array($sizeCandidate, ['flexible', 'normal', 'compact'], true)
            ? $sizeCandidate
            : 'flexible';

        $wrapperClass = trim('turnstile-widget-wrap ' . (string) ($options['class'] ?? 'my-3'));

        $attrs = [
            'class'        => 'cf-turnstile',
            'data-sitekey' => $siteKey,
            'data-action'  => $safeAction,
            'data-theme'   => $theme,
            'data-size'    => $size,
        ];

        if (! empty($options['id']) && is_string($options['id'])) {
            $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', $options['id']) ?? '';
            if ($safeId !== '') {
                $attrs['id'] = $safeId;
            }
        }

        $optionalCallbacks = [
            'callback'         => 'data-callback',
            'expired_callback' => 'data-expired-callback',
            'error_callback'   => 'data-error-callback',
        ];
        foreach ($optionalCallbacks as $optKey => $attrName) {
            if (! empty($options[$optKey]) && is_string($options[$optKey])) {
                $fn = preg_replace('/[^a-zA-Z0-9_$.]/', '', $options[$optKey]) ?? '';
                if ($fn !== '') {
                    $attrs[$attrName] = $fn;
                }
            }
        }

        $attrHtml = [];
        foreach ($attrs as $name => $value) {
            $attrHtml[] = $name . '="' . esc($value) . '"';
        }

        return '<div class="' . esc($wrapperClass) . '">'
            . '<div ' . implode(' ', $attrHtml) . '></div>'
            . '</div>';
    }

    /**
     * Render the Cloudflare Turnstile JS script tag at most once per request.
     */
    public function renderScriptTag(): string
    {
        if (! $this->isEnabled() || $this->getSiteKey() === '' || $this->scriptRendered) {
            return '';
        }

        $this->scriptRendered = true;

        return '<script src="' . esc($this->config->scriptUrl) . '" async defer></script>';
    }

    /**
     * Extract the Turnstile token from JSON/AJAX payload or POST form data.
     *
     * @param array<string, mixed>|null $payload
     */
    public function extractToken(IncomingRequest $request, ?array $payload = null): string
    {
        $raw = null;

        if (is_array($payload) && array_key_exists(self::RESPONSE_FIELD, $payload)) {
            $raw = $payload[self::RESPONSE_FIELD];
        } else {
            $raw = $request->getPost(self::RESPONSE_FIELD);
        }

        if (! is_string($raw)) {
            return '';
        }

        return trim($raw);
    }

    /**
     * Verify a Turnstile token directly from an IncomingRequest.
     *
     * @param array<string, mixed>|null $payload
     *
     * @return array{success:bool, message:string, error_codes:list<string>, hostname:?string, action:?string}
     */
    public function verifyRequest(IncomingRequest $request, string $expectedAction, ?array $payload = null): array
    {
        $token    = $this->extractToken($request, $payload);
        $remoteIp = $this->resolveClientIp($request);

        return $this->verify($token, $expectedAction, $remoteIp);
    }

    /**
     * Verify a Cloudflare Turnstile token via Cloudflare Siteverify API.
     *
     * Validates:
     * - Token presence & format bounds
     * - HTTP status & valid JSON response
     * - Strict boolean `success === true`
     * - Exact `hostname` match against TURNSTILE_HOSTNAME
     * - Exact `action` match against `$expectedAction`
     *
     * @return array{success:bool, message:string, error_codes:list<string>, hostname:?string, action:?string}
     */
    public function verify(?string $token, string $expectedAction, ?string $remoteIp = null): array
    {
        $safeExpectedAction = $this->sanitizeAction($expectedAction);

        if (! $this->isEnabled()) {
            return [
                'success'     => true,
                'message'     => '',
                'error_codes' => ['disabled'],
                'hostname'    => null,
                'action'      => $safeExpectedAction,
            ];
        }

        $secretKey = trim($this->config->secretKey);
        if ($secretKey === '') {
            log_message('error', 'Turnstile verification rejected: TURNSTILE_SECRET_KEY is not configured (action={action}).', [
                'action' => $safeExpectedAction,
            ]);

            return $this->fail(
                'Verifikasi keamanan belum dikonfigurasi dengan benar. Silakan hubungi Administrator.',
                ['missing-secret-key']
            );
        }

        $allowedHostnames = $this->config->getAllowedHostnames();
        if ($allowedHostnames === []) {
            log_message('error', 'Turnstile verification rejected: TURNSTILE_HOSTNAME is not configured (action={action}).', [
                'action' => $safeExpectedAction,
            ]);

            return $this->fail(
                'Konfigurasi domain verifikasi keamanan tidak valid. Silakan hubungi Administrator.',
                ['missing-hostname-config']
            );
        }

        if ($safeExpectedAction === '') {
            log_message('error', 'Turnstile verification rejected: expected action is empty.');

            return $this->fail(
                'Konfigurasi verifikasi formulir tidak valid.',
                ['missing-expected-action']
            );
        }

        $tokenStr = is_string($token) ? trim($token) : '';
        if ($tokenStr === '' || strlen($tokenStr) > 2048) {
            return $this->fail(
                'Verifikasi keamanan (CAPTCHA) wajib diselesaikan sebelum mengirim formulir.',
                ['missing-input-response']
            );
        }

        $formParams = [
            'secret'   => $secretKey,
            'response' => $tokenStr,
        ];

        $cleanIp = is_string($remoteIp) ? trim($remoteIp) : '';
        if ($cleanIp !== '' && filter_var($cleanIp, FILTER_VALIDATE_IP) !== false) {
            $formParams['remoteip'] = $cleanIp;
        }

        try {
            $client   = $this->getHttpClient();
            $response = $client->post($this->config->verifyUrl, [
                'headers' => [
                    'Accept' => 'application/json',
                ],
                'form_params'     => $formParams,
                'connect_timeout' => $this->config->connectTimeout,
                'timeout'         => $this->config->timeout,
                'http_errors'     => false,
            ]);
        } catch (\Throwable $e) {
            $safeErr = $this->scrubSecrets($e->getMessage(), $secretKey, $tokenStr);
            log_message('error', 'Turnstile siteverify connection failed (action={action}): {error}', [
                'action' => $safeExpectedAction,
                'error'  => $safeErr,
            ]);

            return $this->fail(
                'Layanan verifikasi keamanan sedang tidak dapat dihubungi. Silakan coba beberapa saat lagi.',
                ['connection-failed']
            );
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            log_message('error', 'Turnstile siteverify HTTP error {status} (action={action}).', [
                'status' => $statusCode,
                'action' => $safeExpectedAction,
            ]);

            return $this->fail(
                'Layanan verifikasi keamanan mengalami gangguan sementara. Silakan muat ulang halaman dan coba lagi.',
                ['http-error-' . $statusCode]
            );
        }

        $rawBody = (string) $response->getBody();
        $data    = json_decode($rawBody, true);
        if (! is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'Turnstile siteverify returned invalid JSON (action={action}).', [
                'action' => $safeExpectedAction,
            ]);

            return $this->fail(
                'Respons verifikasi keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.',
                ['invalid-json']
            );
        }

        $returnedHost   = isset($data['hostname']) && is_string($data['hostname']) ? strtolower(trim($data['hostname'])) : null;
        $returnedAction = isset($data['action']) && is_string($data['action']) ? trim($data['action']) : null;

        if (($data['success'] ?? false) !== true) {
            $errorCodes = [];
            if (isset($data['error-codes']) && is_array($data['error-codes'])) {
                foreach ($data['error-codes'] as $code) {
                    if (is_string($code) && $code !== '') {
                        $errorCodes[] = $code;
                    }
                }
            }
            if ($errorCodes === []) {
                $errorCodes = ['verification-failed'];
            }

            log_message('warning', 'Turnstile verification failed (action={action}, codes={codes}).', [
                'action' => $safeExpectedAction,
                'codes'  => implode(',', $errorCodes),
            ]);

            $userMessage = in_array('timeout-or-duplicate', $errorCodes, true)
                ? 'Token verifikasi keamanan sudah kedaluwarsa atau telah digunakan. Silakan selesaikan verifikasi ulang.'
                : 'Verifikasi keamanan gagal. Silakan selesaikan verifikasi ulang lalu coba lagi.';

            return $this->fail($userMessage, $errorCodes, $returnedHost, $returnedAction);
        }

        $isTestingKeyResult = is_array($data['metadata'] ?? null)
            && (($data['metadata']['result_with_testing_key'] ?? false) === true);

        // Never allow Cloudflare dummy testing keys in production
        if ($this->isProduction && $isTestingKeyResult) {
            log_message('error', 'Turnstile rejected: Cloudflare testing key was used in production (action={action}).', [
                'action' => $safeExpectedAction,
            ]);

            return $this->fail(
                'Konfigurasi verifikasi keamanan tidak valid untuk lingkungan production.',
                ['testing-key-in-production'],
                $returnedHost,
                $returnedAction
            );
        }

        if ($returnedHost === null || $returnedHost === '' || ! in_array($returnedHost, $allowedHostnames, true)) {
            log_message('warning', 'Turnstile hostname mismatch (action={action}, returned={returned}).', [
                'action'   => $safeExpectedAction,
                'returned' => $returnedHost ?? '(empty)',
            ]);

            return $this->fail(
                'Verifikasi keamanan ditolak karena domain tidak sesuai.',
                ['hostname-mismatch'],
                $returnedHost,
                $returnedAction
            );
        }

        // Cloudflare's official dummy testing keys return an empty action string in non-production environments
        $allowEmptyTestingAction = ! $this->isProduction
            && $isTestingKeyResult
            && ($returnedAction === null || $returnedAction === '');

        if (! $allowEmptyTestingAction && ($returnedAction === null || $returnedAction === '' || ! hash_equals($safeExpectedAction, $returnedAction))) {
            log_message('warning', 'Turnstile action mismatch (expected={expected}, returned={returned}).', [
                'expected' => $safeExpectedAction,
                'returned' => $returnedAction ?? '(empty)',
            ]);

            return $this->fail(
                'Verifikasi keamanan tidak cocok dengan formulir ini. Silakan muat ulang halaman dan coba lagi.',
                ['action-mismatch'],
                $returnedHost,
                $returnedAction
            );
        }

        return [
            'success'     => true,
            'message'     => '',
            'error_codes' => [],
            'hostname'    => $returnedHost,
            'action'      => $allowEmptyTestingAction ? $safeExpectedAction : $returnedAction,
        ];
    }

    private function getHttpClient(): CURLRequest
    {
        if ($this->httpClient !== null) {
            return $this->httpClient;
        }

        return Services::curlrequest([
            'connect_timeout' => $this->config->connectTimeout,
            'timeout'         => $this->config->timeout,
            'http_errors'     => false,
        ], null, null, false);
    }

    private function resolveClientIp(IncomingRequest $request): ?string
    {
        $ip = trim((string) $request->getIPAddress());

        return ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP) !== false) ? $ip : null;
    }

    private function sanitizeAction(string $action): string
    {
        $cleaned = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($action)) ?? '';

        return substr($cleaned, 0, 32);
    }

    private function scrubSecrets(string $text, string $secretKey, string $token): string
    {
        $scrubbed = $text;
        if ($secretKey !== '') {
            $scrubbed = str_replace($secretKey, '[REDACTED_SECRET]', $scrubbed);
        }
        if ($token !== '') {
            $scrubbed = str_replace($token, '[REDACTED_TOKEN]', $scrubbed);
        }

        return $scrubbed;
    }

    /**
     * @param list<string> $errorCodes
     *
     * @return array{success:bool, message:string, error_codes:list<string>, hostname:?string, action:?string}
     */
    private function fail(
        string $message,
        array $errorCodes,
        ?string $hostname = null,
        ?string $action = null
    ): array {
        return [
            'success'     => false,
            'message'     => $message,
            'error_codes' => $errorCodes,
            'hostname'    => $hostname,
            'action'      => $action,
        ];
    }
}
