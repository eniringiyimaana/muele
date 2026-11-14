<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Request
 *
 * Wraps the HTTP request superglobals with sanitization helpers.
 */
class Request
{
    /**
     * Get the HTTP method (supports _method override).
     */
    public function method(): string
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper((string)$_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                return $override;
            }
        }
        return $method;
    }

    /**
     * Get the request URI path.
     */
    public function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        // Remove the subdirectory if the app is in a subfolder
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        if ($baseDir !== '' && $baseDir !== '/' && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir));
        }
        $path = '/' . ltrim($path, '/');
        return $path === '/.' ? '/' : $path;
    }

    /**
     * Get the full query string.
     */
    public function queryString(): string
    {
        return $_SERVER['QUERY_STRING'] ?? '';
    }

    /**
     * Get a GET parameter.
     */
    public function query(string $key, mixed $default = null): mixed
    {
        return $this->sanitize($_GET[$key] ?? $default);
    }

    /**
     * Get all GET parameters.
     *
     * @return array<string,mixed>
     */
    public function allQuery(): array
    {
        return $this->sanitizeArray($_GET);
    }

    /**
     * Get a POST parameter.
     */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->sanitize($_POST[$key] ?? $default);
    }

    /**
     * Get all POST parameters.
     *
     * @return array<string,mixed>
     */
    public function all(): array
    {
        return $this->sanitizeArray($_POST);
    }

    /**
     * Get a value from either POST or GET.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return $this->sanitize($value);
    }

    /**
     * Check if a key exists in POST or GET.
     */
    public function has(string $key): bool
    {
        return isset($_POST[$key]) || isset($_GET[$key]);
    }

    /**
     * Get an uploaded file.
     *
     * @return array<string,mixed>|null
     */
    public function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /**
     * Check if a file was uploaded.
     */
    public function hasFile(string $key): bool
    {
        return isset($_FILES[$key]) && $_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Get JSON body as associative array.
     *
     * @return array<string,mixed>
     */
    public function json(): array
    {
        $body = file_get_contents('php://input');
        if ($body === false || $body === '') {
            return [];
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : [];
    }

    /**
     * Get the raw body.
     */
    public function body(): string
    {
        $body = file_get_contents('php://input');
        return $body === false ? '' : $body;
    }

    /**
     * Get the client IP address.
     */
    public function ip(): string
    {
        return $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['HTTP_X_REAL_IP']
            ?? $_SERVER['REMOTE_ADDR']
            ?? '0.0.0.0';
    }

    /**
     * Get the User-Agent string.
     */
    public function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    /**
     * Check if the request is AJAX.
     */
    public function isAjax(): bool
    {
        $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return strtolower($requestedWith) === 'xmlhttprequest';
    }

    /**
     * Check if the request is over HTTPS.
     */
    public function isSecure(): bool
    {
        return (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    }

    /**
     * Sanitize a single value.
     */
    private function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            return $this->sanitizeArray($value);
        }
        if (is_string($value)) {
            return trim($value);
        }
        return $value;
    }

    /**
     * Recursively sanitize an array.
     *
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private function sanitizeArray(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[$key] = $this->sanitize($value);
        }
        return $result;
    }
}