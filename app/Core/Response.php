<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Response
 *
 * Helpers for sending HTTP responses, redirects, and JSON.
 */
class Response
{
    /** @var array<string,string> */
    private array $headers = [];

    private int $statusCode = 200;

    /**
     * Set the HTTP status code.
     */
    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    /**
     * Add a header.
     */
    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * Send all accumulated headers.
     */
    public function sendHeaders(): void
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
    }

    /**
     * Send a text/html response.
     */
    public function send(string $content, int $statusCode = 200): void
    {
        $this->setStatusCode($statusCode);
        $this->sendHeaders();
        echo $content;
    }

    /**
     * Send a JSON response.
     *
     * @param array<string,mixed>|array<int,mixed> $data
     */
    public function json(array $data, int $statusCode = 200): void
    {
        $this->setStatusCode($statusCode);
        $this->setHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->sendHeaders();
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Redirect to a URL.
     */
    public function redirect(string $url, int $statusCode = 302): void
    {
        $this->setStatusCode($statusCode);
        $this->setHeader('Location', $url);
        $this->sendHeaders();
        exit;
    }

    /**
     * Redirect back to the previous page.
     */
    public function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    /**
     * Send a 404 Not Found response.
     */
    public function notFound(string $message = 'Not Found'): void
    {
        $this->setStatusCode(404);
        $this->setHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->sendHeaders();
        echo json_encode(['error' => $message, 'code' => 404]);
    }

    /**
     * Send a 403 Forbidden response.
     */
    public function forbidden(string $message = 'Forbidden'): void
    {
        $this->setStatusCode(403);
        $this->setHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->sendHeaders();
        echo json_encode(['error' => $message, 'code' => 403]);
    }

    /**
     * Send a 401 Unauthorized response.
     */
    public function unauthorized(string $message = 'Unauthorized'): void
    {
        $this->setStatusCode(401);
        $this->setHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->sendHeaders();
        echo json_encode(['error' => $message, 'code' => 401]);
    }

    /**
     * Send a 422 Unprocessable Entity response (validation errors).
     *
     * @param array<string,string> $errors
     */
    public function validationError(array $errors, string $message = 'Validation failed'): void
    {
        $this->setStatusCode(422);
        $this->setHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->sendHeaders();
        echo json_encode(['error' => $message, 'errors' => $errors, 'code' => 422]);
    }
}