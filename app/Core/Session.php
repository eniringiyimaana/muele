<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;

/**
 * Session
 *
 * Secure session management with configurable cookie parameters.
 */
class Session
{
    private static bool $started = false;

    /**
     * Start a secure session.
     */
    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        $cookieName = Config::get('SESSION_COOKIE', 'muele_session');
        $secure = Config::getBool('SESSION_SECURE', false);
        $lifetime = Config::getInt('SESSION_LIFETIME', 120) * 60;

        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_name($cookieName);

        // Use strict mode to prevent session fixation
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_start();

        // Regenerate ID periodically to prevent fixation
        if (!isset($_SESSION['_created'])) {
            $_SESSION['_created'] = time();
        } elseif (time() - (int)$_SESSION['_created'] > 1800) {
            self::regenerate();
        }

        self::$started = true;
    }

    /**
     * Regenerate the session ID.
     */
    public static function regenerate(bool $deleteOld = true): void
    {
        session_regenerate_id($deleteOld);
        $_SESSION['_created'] = time();
    }

    /**
     * Get a session value.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Set a session value.
     */
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Check if a session key exists.
     */
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a session value.
     */
    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Get and remove a session value (flash).
     */
    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = self::get($key, $default);
        self::forget($key);
        return $value;
    }

    /**
     * Flash a value for the next request.
     */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    /**
     * Get a flashed value.
     */
    public static function getFlash(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_flash'][$key] ?? $default;
    }

    /**
     * Reflash all flash data (keep it for another request).
     */
    public static function reflash(): void
    {
        foreach (self::get('_flash.new', []) as $key) {
            if (isset($_SESSION['_flash'][$key])) {
                $_SESSION['_flash.new'][] = $key;
            }
        }
    }

    /**
     * Clear flash data at end of request.
     */
    public static function sweepFlash(): void
    {
        unset($_SESSION['_flash']);
    }

    /**
     * Destroy the session entirely.
     */
    public static function destroy(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        self::$started = false;
    }
}