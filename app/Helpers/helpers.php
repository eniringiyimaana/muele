<?php

declare(strict_types=1);

use App\Config\Config;
use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Session;

if (!function_exists('config')) {
    /**
     * Get a config value.
     */
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML output.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('asset')) {
    /**
     * Generate an asset URL.
     */
    function asset(string $path): string
    {
        $base = rtrim(Config::get('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Generate a URL.
     */
    function url(string $path = ''): string
    {
        $base = rtrim(Config::get('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get the CSRF token.
     */
    function csrf_token(): string
    {
        return CSRF::token();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Render a CSRF hidden input.
     */
    function csrf_field(): string
    {
        return CSRF::field();
    }
}

if (!function_exists('auth')) {
    /**
     * Get the Auth instance.
     */
    function auth(): Auth
    {
        return Auth::instance();
    }
}

if (!function_exists('session')) {
    /**
     * Get/set session values.
     */
    function session(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_SESSION;
        }
        return Session::get($key, $default);
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value.
     */
    function old(string $key, mixed $default = ''): mixed
    {
        $old = Session::getFlash('old', []);
        return $old[$key] ?? $default;
    }
}

if (!function_exists('format_date')) {
    /**
     * Format a date string.
     */
    function format_date(?string $date, string $format = 'M j, Y'): string
    {
        if ($date === null || $date === '') {
            return '';
        }
        $timestamp = strtotime($date);
        return $timestamp === false ? '' : date($format, $timestamp);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format a datetime string.
     */
    function format_datetime(?string $date, string $format = 'M j, Y g:i A'): string
    {
        return format_date($date, $format);
    }
}

if (!function_exists('money')) {
    /**
     * Format a number as currency.
     */
    function money(float $amount, string $currency = 'UGX'): string
    {
        return $currency . ' ' . number_format($amount, 2, '.', ',');
    }
}

if (!function_exists('truncate')) {
    /**
     * Truncate a string to a given length.
     */
    function truncate(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('str_slug')) {
    /**
     * Generate a URL-friendly slug.
     */
    function str_slug(string $text): string
    {
        $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        return $text ?? '';
    }
}

if (!function_exists('human_filesize')) {
    /**
     * Convert bytes to human-readable file size.
     */
    function human_filesize(int $bytes, int $decimals = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = (int)floor(log($bytes, 1024));
        $factor = min($factor, count($units) - 1);
        return sprintf("%.{$decimals}f %s", $bytes / pow(1024, $factor), $units[$factor]);
    }
}

if (!function_exists('random_string')) {
    /**
     * Generate a random string.
     */
    function random_string(int $length = 32): string
    {
        return bin2hex(random_bytes((int)ceil($length / 2)));
    }
}

if (!function_exists('is_active_route')) {
    /**
     * Check if the current route matches a pattern.
     */
    function is_active_route(string $pattern): string
    {
        $current = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($current, PHP_URL_PATH) ?? '';
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
        $path = str_replace($base, '', $path);
        $path = '/' . ltrim($path, '/');

        if ($pattern === $path) {
            return 'bg-primary-900 text-white';
        }
        if (str_starts_with($path, $pattern) && $pattern !== '/') {
            return 'bg-primary-900/50 text-white';
        }
        return '';
    }
}