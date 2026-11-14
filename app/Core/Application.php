<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;
use Throwable;

/**
 * Application
 *
 * Bootstraps the application: loads config, starts session,
 * sets security headers, and dispatches the router.
 */
class Application
{
    private Router $router;
    private Request $request;
    private Response $response;

    public function __construct()
    {
        $this->router = new Router();
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * Get the router instance.
     */
    public function getRouter(): Router
    {
        return $this->router;
    }

    /**
     * Bootstrap and run the application.
     */
    public function run(): void
    {
        $this->loadConfig();
        $this->setTimezone();
        $this->startSession();
        $this->setSecurityHeaders();
        $this->loadRoutes();
        $this->dispatch();
    }

    /**
     * Load the .env configuration.
     */
    private function loadConfig(): void
    {
        $envPath = dirname(__DIR__, 2) . '/.env';
        Config::load($envPath);
    }

    /**
     * Set the default timezone.
     */
    private function setTimezone(): void
    {
        $timezone = Config::get('TIMEZONE', 'UTC');
        date_default_timezone_set($timezone);
    }

    /**
     * Start the session.
     */
    private function startSession(): void
    {
        Session::start();
    }

    /**
     * Set security headers.
     */
    private function setSecurityHeaders(): void
    {
        // Only set if not already sent
        if (!headers_sent()) {
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: SAMEORIGIN');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

            if (Config::getBool('APP_DEBUG', false) === false) {
                // In production, enable HSTS
                header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
            }
        }
    }

    /**
     * Load route definitions.
     */
    private function loadRoutes(): void
    {
        $webRoutes = dirname(__DIR__, 2) . '/routes/web.php';
        $apiRoutes = dirname(__DIR__, 2) . '/routes/api.php';

        if (is_file($webRoutes)) {
            $router = $this->router;
            require $webRoutes;
        }

        if (is_file($apiRoutes)) {
            $router = $this->router;
            require $apiRoutes;
        }
    }

    /**
     * Dispatch the request through the router.
     */
    private function dispatch(): void
    {
        try {
            $this->router->dispatch($this->request, $this->response);
        } catch (Throwable $e) {
            $this->handleException($e);
        }

        // Sweep flash data at end of request
        Session::sweepFlash();
    }

    /**
     * Handle uncaught exceptions.
     */
    private function handleException(Throwable $e): void
    {
        $isDebug = Config::getBool('APP_DEBUG', false);

        if ($this->request->isAjax()) {
            $this->response->setStatusCode(500);
            $this->response->json([
                'error' => $isDebug ? $e->getMessage() : 'Internal server error',
                'trace' => $isDebug ? $e->getTraceAsString() : null,
            ]);
            return;
        }

        http_response_code(500);

        if ($isDebug) {
            echo '<!DOCTYPE html><html><head><title>Error</title>';
            echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
            echo '<style>body{font-family:monospace;background:#1e293b;color:#e2e8f0;padding:2rem;line-height:1.6}h1{color:#f87171}.trace{white-space:pre-wrap;background:#0f172a;padding:1rem;border-radius:8px;overflow-x:auto}</style>';
            echo '</head><body>';
            echo '<h1>Application Error</h1>';
            echo '<p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<p><strong>File:</strong> ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine() . '</p>';
            echo '<div class="trace">' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</div>';
            echo '</body></html>';
        } else {
            echo '<!DOCTYPE html><html><head><title>Error</title>';
            echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
            echo '<style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f3f4f6;color:#1f2937}h1{font-size:2rem}</style>';
            echo '</head><body><div style="text-align:center"><h1>Something went wrong</h1><p>Please try again later.</p></div></body></html>';
        }

        // Log the error
        $logEntry = date('Y-m-d H:i:s') . ' ERROR: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n";
        $logPath = dirname(__DIR__, 2) . '/storage/logs/error.log';
        @file_put_contents($logPath, $logEntry, FILE_APPEND);
    }
}