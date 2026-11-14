<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Middleware;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * AuthMiddleware
 *
 * Redirects unauthenticated users to the login page.
 */
class AuthMiddleware implements Middleware
{
    public function handle(Request $request, Response $response): void
    {
        if (!Auth::instance()->check()) {
            Session::flash('error', 'Please log in to continue.');
            $response->redirect(url('auth/login'));
        }
    }
}