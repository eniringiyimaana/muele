<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\CSRF;
use App\Core\Middleware;
use App\Core\Request;
use App\Core\Response;

/**
 * CSRFMiddleware
 *
 * Verifies CSRF tokens on POST, PUT, PATCH, DELETE requests.
 */
class CSRFMiddleware implements Middleware
{
    public function handle(Request $request, Response $response): void
    {
        $method = $request->method();

        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if (!CSRF::verify()) {
                http_response_code(419);
                if ($request->isAjax()) {
                    $response->json(['error' => 'CSRF token mismatch. Please refresh the page and try again.', 'code' => 419], 419);
                } else {
                    echo '<!DOCTYPE html><html><head><title>Session Expired</title>';
                    echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
                    echo '<style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f3f4f6;color:#1f2937}h1{font-size:1.5rem}</style>';
                    echo '</head><body><div style="text-align:center"><h1>Session Expired</h1><p>Your session has expired. Please go back and try again.</p><a href="javascript:history.back()" style="color:#3b82f6">Go Back</a></div></body></html>';
                }
                exit;
            }
        }
    }
}