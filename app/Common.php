<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('format_question_text')) {
    /**
     * Safely format question/explanation/option text for HTML display:
     * - Converts escaped literal `\n` / `\r\n` into actual line breaks
     * - Escapes HTML to prevent XSS
     * - Renders Markdown **bold**, *italic*, and `code` cleanly
     * - Preserves line breaks via nl2br()
     */
    function format_question_text(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        // Normalize actual CRLF/CR line endings first
        $normalized = str_replace(["\r\n", "\r"], "\n", $text);

        // Escape raw HTML safely first
        $safe = esc($normalized);

        // Protect LaTeX math spans ($...$ and $$...$$) BEFORE converting literal \n or Markdown
        // so LaTeX macros like \neg, \neq, \nu, or * multiplication inside math stay untouched.
        $mathStore = [];
        $safe      = preg_replace_callback('/\$\$.+?\$\$|\$[^$\n]+?\$/s', static function ($m) use (&$mathStore) {
            $key             = '@@MATH' . count($mathStore) . '@@';
            $mathStore[$key] = $m[0];
            return $key;
        }, $safe) ?? $safe;

        // Convert literal backslash-n sequences (e.g. from single-quoted seed strings or CSV imports)
        $safe = str_replace(["\\r\\n", "\\n"], "\n", $safe);

        // **bold** -> <strong>bold</strong>
        $safe = preg_replace('/\*\*([^*\n]+?)\*\*/', '<strong>$1</strong>', $safe) ?? $safe;
        // __bold__ -> <strong>bold</strong>
        $safe = preg_replace('/__([^_\n]+?)__/', '<strong>$1</strong>', $safe) ?? $safe;
        // *italic* -> <em>italic</em> (avoid matching standalone multiplication like 5 * 3)
        $safe = preg_replace('/(?<!\w)\*(?!\s)([^*\n]+?)(?<!\s)\*(?!\w)/', '<em>$1</em>', $safe) ?? $safe;
        // `code` -> <code>code</code>
        $safe = preg_replace('/`([^`\n]+?)`/', '<code>$1</code>', $safe) ?? $safe;

        if ($mathStore !== []) {
            $safe = strtr($safe, $mathStore);
        }

        return nl2br($safe, false);
    }
}

if (! function_exists('format_question_excerpt')) {
    /**
     * Clean single-line preview of a question (removes literal \n and markdown markers).
     */
    function format_question_excerpt(?string $text, int $limit = 90): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        $plain = str_replace(["\\r\\n", "\\n", "\r\n", "\r", "\n"], ' ', $text);
        $plain = preg_replace('/\*\*([^*\n]+?)\*\*/', '$1', $plain) ?? $plain;
        $plain = preg_replace('/__([^_\n]+?)__/', '$1', $plain) ?? $plain;
        $plain = preg_replace('/(?<!\w)\*(?!\s)([^*\n]+?)(?<!\s)\*(?!\w)/', '$1', $plain) ?? $plain;
        $plain = preg_replace('/`([^`\n]+?)`/', '$1', $plain) ?? $plain;
        $plain = preg_replace('/\s+/', ' ', trim($plain)) ?? trim($plain);

        if ($limit > 0) {
            $plain = mb_strimwidth($plain, 0, $limit, '...');
        }

        return esc($plain);
    }
}

if (! function_exists('sanitize_svg')) {
    /**
     * Defensively strip executable tags/attributes from SVG markup before rendering.
     */
    function sanitize_svg(?string $svg): string
    {
        if ($svg === null || trim($svg) === '') {
            return '';
        }

        // Remove dangerous elements (<script>, <foreignObject>, <iframe>, <object>, <embed>)
        $clean = preg_replace('#<\s*(script|foreignObject|iframe|object|embed)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $svg) ?? $svg;
        $clean = preg_replace('#<\s*(script|foreignObject|iframe|object|embed)\b[^>]*\/?>#is', '', $clean) ?? $clean;
        // Remove inline event handlers (onload=, onclick=, onerror=, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        // Neutralize javascript: or data:text/html URIs in href/xlink:href
        $clean = preg_replace('/(href\s*=\s*["\'])\s*(?:javascript:|data:text\/html)/i', '$1#blocked:', $clean) ?? $clean;

        return $clean;
    }
}
