<?php

declare(strict_types=1);

/**
 * API Routes
 *
 * RESTful API endpoints for future integrations (mobile apps, etc.)
 * All API routes are prefixed with /api/ via .htaccess or a future group.
 */

/** @var \App\Core\Router $router */

// API health check
$router->get('/api/health', function (\App\Core\Request $request, \App\Core\Response $response) {
    $response->json([
        'status' => 'ok',
        'version' => '1.0.0',
        'timestamp' => date('c'),
    ]);
});