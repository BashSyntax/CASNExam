<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Turnstile extends BaseConfig
{
    /**
     * Enable or disable Cloudflare Turnstile verification.
     * Controlled via TURNSTILE_ENABLED in .env (defaults to true).
     */
    public bool $enabled = true;

    /**
     * Cloudflare Turnstile public Site Key (used in frontend widgets only).
     * Controlled via TURNSTILE_SITE_KEY in .env.
     */
    public string $siteKey = '';

    /**
     * Cloudflare Turnstile private Secret Key (backend verification only).
     * Controlled via TURNSTILE_SECRET_KEY in .env. Never expose in HTML/JS/logs.
     */
    public string $secretKey = '';

    /**
     * Expected hostname(s) verified against Cloudflare siteverify response.
     * Supports a single domain (e.g. bashcode.my.id) or comma-separated domains.
     * Controlled via TURNSTILE_HOSTNAME in .env.
     */
    public string $hostname = 'bashcode.my.id';

    /**
     * Cloudflare Turnstile Siteverify API endpoint.
     */
    public string $verifyUrl = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * Cloudflare Turnstile frontend widget script URL.
     */
    public string $scriptUrl = 'https://challenges.cloudflare.com/turnstile/v0/api.js';

    /**
     * HTTP connection timeout in seconds when contacting Cloudflare.
     */
    public int $connectTimeout = 5;

    /**
     * Total HTTP request timeout in seconds when contacting Cloudflare.
     */
    public int $timeout = 10;

    public function __construct()
    {
        parent::__construct();

        $enabledRaw = $this->readEnvValue('TURNSTILE_ENABLED');
        if ($enabledRaw !== null) {
            $parsed = filter_var($enabledRaw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($parsed !== null) {
                $this->enabled = $parsed;
            }
        }

        $siteKeyRaw = $this->readEnvValue('TURNSTILE_SITE_KEY');
        if ($siteKeyRaw !== null) {
            $this->siteKey = trim((string) $siteKeyRaw);
        }

        $secretKeyRaw = $this->readEnvValue('TURNSTILE_SECRET_KEY');
        if ($secretKeyRaw !== null) {
            $this->secretKey = trim((string) $secretKeyRaw);
        }

        $hostnameRaw = $this->readEnvValue('TURNSTILE_HOSTNAME');
        if ($hostnameRaw !== null) {
            $this->hostname = trim((string) $hostnameRaw);
        }

        $connectTimeoutRaw = $this->readEnvValue('TURNSTILE_CONNECT_TIMEOUT');
        if ($connectTimeoutRaw !== null && is_numeric($connectTimeoutRaw)) {
            $this->connectTimeout = max(1, (int) $connectTimeoutRaw);
        }

        $timeoutRaw = $this->readEnvValue('TURNSTILE_TIMEOUT');
        if ($timeoutRaw !== null && is_numeric($timeoutRaw)) {
            $this->timeout = max(2, (int) $timeoutRaw);
        }
    }

    /**
     * Return normalized list of allowed hostnames (lowercase, without scheme/port/path).
     *
     * @return list<string>
     */
    public function getAllowedHostnames(): array
    {
        $rawList = explode(',', $this->hostname);
        $result  = [];

        foreach ($rawList as $item) {
            $host = trim($item);
            if ($host === '') {
                continue;
            }

            if (str_contains($host, '://')) {
                $parsedHost = parse_url($host, PHP_URL_HOST);
                $host       = is_string($parsedHost) ? $parsedHost : '';
            } else {
                $host = explode('/', $host, 2)[0];
                $host = explode(':', $host, 2)[0];
            }

            $host = strtolower(trim($host));
            if ($host !== '' && ! in_array($host, $result, true)) {
                $result[] = $host;
            }
        }

        return $result;
    }

    private function readEnvValue(string $key): mixed
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }

        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }

        $val = getenv($key);
        if ($val !== false) {
            return $val;
        }

        return env($key);
    }
}

