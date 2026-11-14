<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router
 *
 * A lightweight router supporting GET, POST, PUT, PATCH, DELETE,
 * route parameters, middleware, and controller@action dispatch.
 */
class Router
{
    /** @var array<int,array{method:string,pattern:string,handler:mixed,middleware:array<int,string>}> */
    private array $routes = [];

    /** @var array<string,string> */
    private array $namedRoutes = [];

    /** @var array<int,string> */
    private array $globalMiddleware = [];

    /**
     * Register a GET route.
     * @param string $pattern URL pattern, e.g. "/users/{id}"
     * @param mixed $handler Closure, [Controller::class, 'method'], or "Controller@action"
     * @param array<int,string> $middleware Middleware class names
     */
    public function get(string $pattern, mixed $handler, array $middleware = []): self
    {
        return $this->addRoute('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, mixed $handler, array $middleware = []): self
    {
        return $this->addRoute('POST', $pattern, $handler, $middleware);
    }

    public function put(string $pattern, mixed $handler, array $middleware = []): self
    {
        return $this->addRoute('PUT', $pattern, $handler, $middleware);
    }

    public function patch(string $pattern, mixed $handler, array $middleware = []): self
    {
        return $this->addRoute('PATCH', $pattern, $handler, $middleware);
    }

    public function delete(string $pattern, mixed $handler, array $middleware = []): self
    {
        return $this->addRoute('DELETE', $pattern, $handler, $middleware);
    }

    /**
     * Register a route for multiple methods.
     * @param array<int,string> $methods
     */
    public function match(array $methods, string $pattern, mixed $handler, array $middleware = []): self
    {
        foreach ($methods as $method) {
            $this->addRoute(strtoupper($method), $pattern, $handler, $middleware);
        }
        return $this;
    }

    /**
     * Add a route to the collection.
     */
    private function addRoute(string $method, string $pattern, mixed $handler, array $middleware): self
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
        return $this;
    }

    /**
     * Register global middleware that runs on every route.
     */
    public function middleware(string $middleware): self
    {
        $this->globalMiddleware[] = $middleware;
        return $this;
    }

    /**
     * Dispatch the request to the matching route.
     */
    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $params = $this->matchRoute($route['pattern'], $path);
            if ($params === false) {
                continue;
            }

            // Run global middleware
            foreach ($this->globalMiddleware as $mw) {
                $this->runMiddleware($mw, $request, $response);
            }

            // Run route-specific middleware
            foreach ($route['middleware'] as $mw) {
                $this->runMiddleware($mw, $request, $response);
            }

            // Dispatch handler
            $this->dispatchHandler($route['handler'], $params, $request, $response);
            return;
        }

        // No route matched
        if ($request->isAjax()) {
            $response->notFound('Route not found: ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8'));
        } else {
            http_response_code(404);
            $this->render404($path);
        }
    }

    /**
     * Match a route pattern against the path and extract parameters.
     *
     * @return array<string,string>|false
     */
    private function matchRoute(string $pattern, string $path): array|false
    {
        // Convert {param} to named regex groups
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $pattern);
        if ($regex === null) {
            return false;
        }
        $regex = '#^' . $regex . '$#';

        if (!preg_match($regex, $path, $matches)) {
            return false;
        }

        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }
        return $params;
    }

    /**
     * Run a single middleware class.
     */
    private function runMiddleware(string $middleware, Request $request, Response $response): void
    {
        if (!class_exists($middleware)) {
            throw new \RuntimeException("Middleware class not found: {$middleware}");
        }
        $instance = new $middleware();
        if (!($instance instanceof Middleware)) {
            throw new \RuntimeException("Middleware must implement Middleware interface: {$middleware}");
        }
        $instance->handle($request, $response);
    }

    /**
     * Dispatch the matched handler.
     *
     * Supports: [Controller::class, 'method'], Closure, "Controller@action"
     *
     * @param array<string,string> $params
     */
    private function dispatchHandler(mixed $handler, array $params, Request $request, Response $response): void
    {
        // Handle array format [ControllerClass::class, 'method']
        if (is_array($handler) && count($handler) === 2 && isset($handler[0], $handler[1])) {
            $controllerClass = is_string($handler[0]) ? $handler[0] : get_class($handler[0]);
            $action = $handler[1];

            if (!class_exists($controllerClass)) {
                throw new \RuntimeException("Controller not found: {$controllerClass}");
            }

            $controller = new $controllerClass($request, $response);

            if (!method_exists($controller, $action)) {
                throw new \RuntimeException("Method {$action} not found in {$controllerClass}");
            }

            $controller->{$action}($params);
            return;
        }

        // Handle closure
        if ($handler instanceof \Closure) {
            $handler($request, $response, $params);
            return;
        }

        // Handle string format "Controller@action"
        if (is_string($handler) && str_contains($handler, '@')) {
            [$controllerClass, $action] = explode('@', $handler, 2);

            if (!class_exists($controllerClass)) {
                throw new \RuntimeException("Controller not found: {$controllerClass}");
            }

            $controller = new $controllerClass($request, $response);

            if (!method_exists($controller, $action)) {
                throw new \RuntimeException("Method {$action} not found in {$controllerClass}");
            }

            $controller->{$action}($params);
            return;
        }

        throw new \RuntimeException('Invalid route handler');
    }

    /**
     * Render a 404 page.
     */
    private function render404(string $path): void
    {
        $isAuth = Session::has('user_id');
        if ($isAuth) {
            // Show in-app 404
            $view = new View();
            $view->render('errors/404', ['path' => $path]);
        } else {
            // Simple 404 for unauthenticated
            echo '<!DOCTYPE html><html><head><title>404 - Not Found</title>';
            echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
            echo '<style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f3f4f6;color:#1f2937}h1{font-size:3rem;margin:0}p{color:#6b7280}</style>';
            echo '</head><body><div style="text-align:center"><h1>404</h1><p>Page not found.</p></div></body></html>';
        }
    }
}