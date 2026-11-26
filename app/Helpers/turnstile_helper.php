<?php

use Config\Services;

if (! function_exists('turnstile_enabled')) {
    /**
     * Check whether Cloudflare Turnstile protection is currently enabled.
     */
    function turnstile_enabled(): bool
    {
        return Services::turnstile()->isEnabled();
    }
}

if (! function_exists('turnstile_widget')) {
    /**
     * Render a Cloudflare Turnstile Managed widget inside a form.
     *
     * @param array<string, mixed> $options
     */
    function turnstile_widget(string $action, array $options = []): string
    {
        return Services::turnstile()->renderWidget($action, $options);
    }
}

if (! function_exists('turnstile_needs_script')) {
    /**
     * Check whether any Turnstile widget has been rendered during the current request.
     */
    function turnstile_needs_script(): bool
    {
        return Services::turnstile()->isScriptNeeded();
    }
}

if (! function_exists('turnstile_script')) {
    /**
     * Render the Cloudflare Turnstile API script tag at most once per request.
     */
    function turnstile_script(): string
    {
        return Services::turnstile()->renderScriptTag();
    }
}

