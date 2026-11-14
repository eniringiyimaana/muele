<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Middleware interface.
 */
interface Middleware
{
    /**
     * Handle the incoming request.
     */
    public function handle(Request $request, Response $response): void;
}