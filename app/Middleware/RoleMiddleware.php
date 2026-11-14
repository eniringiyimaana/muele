<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Middleware;
use App\Core\Request;
use App\Core\Response;

/**
 * RoleMiddleware
 *
 * Checks that the authenticated user has one of the allowed roles.
 * The allowed roles are passed via the constructor.
 */
class RoleMiddleware implements Middleware
{
    /** @var array<int,string> */
    private array $roles;

    /**
     * @param array<int,string> $roles
     */
    public function __construct(array $roles = [])
    {
        $this->roles = $roles;
    }

    public function handle(Request $request, Response $response): void
    {
        $auth = Auth::instance();

        if (!$auth->check()) {
            $response->redirect(url('auth/login'));
        }

        if (!$auth->hasRole($this->roles)) {
            http_response_code(403);
            $view = new \App\Core\View();
            $view->render('errors/403');
            exit;
        }
    }
}