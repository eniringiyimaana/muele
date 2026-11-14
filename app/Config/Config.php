<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Config
 *
 * Loads environment variables from .env and provides typed access.
 */
class Config
{
    /** @var array<string,string> */
    private static array $items = [];

    /** @var bool */
    private static bool $loaded = false;

    /**
     * Load the .env file into static cache.
     */
    public static function load(string $path): void
    {
        if (self::$loaded) {
            return;
        }

        if (!is_file($path)) {
            throw new \RuntimeException(".env file not found at: {$path}");
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments and empty lines
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Parse KEY=VALUE
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $pos));
            $value = trim(substr($line, $pos + 1));

            // Remove surrounding quotes
            if (strlen($value) >= 2) {
                $first = $value[0];
                $last = $value[strlen($value) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            // Set into environment and internal cache
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
            self::$items[$key] = $value;
        }

        self::$loaded = true;
    }

    /**
     * Get a config value with optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (isset(self::$items[$key])) {
            return self::$items[$key];
        }

        $env = getenv($key);
        if ($env !== false && $env !== '') {
            return $env;
        }

        return $default;
    }

    /**
     * Get a config value as boolean.
     */
    public static function getBool(string $key, bool $default = false): bool
    {
        $value = self::get($key);
        if ($value === null) {
            return $default;
        }
        return in_array(strtolower((string)$value), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Get a config value as integer.
     */
    public static function getInt(string $key, int $default = 0): int
    {
        $value = self::get($key);
        if ($value === null) {
            return $default;
        }
        return (int)$value;
    }

    /**
     * Set a runtime config value.
     */
    public static function set(string $key, string $value): void
    {
        self::$items[$key] = $value;
        $_ENV[$key] = $value;
        putenv("{$key}={$value}");
    }

    /**
     * Get all config items.
     *
     * @return array<string,string>
     */
    public static function all(): array
    {
        return self::$items;
    }
}