<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSRF
 *
 * Cross-Site Request Forgery token generation and verification.
 */
class CSRF
{
    private const TOKEN_KEY = '_csrf_token';

    /**
     * Generate (or reuse) a CSRF token stored in the session.
     */
    public static function token(): string
    {
        $token = Session::get(self::TOKEN_KEY);
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::set(self::TOKEN_KEY, $token);
        }
        return $token;
    }

    /**
     * Verify the CSRF token from POST data or header.
     */
    public static function verify(): bool
    {
        $token = $_POST[self::TOKEN_KEY] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

        if (!is_string($token) || $token === '') {
            return false;
        }

        $sessionToken = Session::get(self::TOKEN_KEY);

        if (!is_string($sessionToken) || $sessionToken === '') {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    /**
     * Render a hidden input field containing the CSRF token.
     */
    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="' . self::TOKEN_KEY . '" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Get the token as a meta tag for JS usage.
     */
    public static function meta(): string
    {
        $token = self::token();
        return '<meta name="csrf-token" content="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}