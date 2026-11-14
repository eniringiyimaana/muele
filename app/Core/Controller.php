<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;

/**
 * Controller
 *
 * Base controller providing request/response access, view rendering,
 * validation, and JSON helpers.
 */
abstract class Controller
{
    protected Request $request;
    protected Response $response;
    protected View $view;

    /** @var array<string,string> */
    protected array $validationErrors = [];

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
        $this->view = new View();
    }

    /**
     * Render a view with data.
     *
     * @param string $view
     * @param array<string,mixed> $data
     */
    protected function view(string $view, array $data = []): void
    {
        // Share flash messages and errors with all views
        $this->view::share([
            'errors' => Session::getFlash('errors', []),
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
            'info' => Session::getFlash('info'),
            'warning' => Session::getFlash('warning'),
            'old' => Session::getFlash('old', []),
        ]);

        $this->view->render($view, $data);
    }

    /**
     * Render a view with a specific layout.
     *
     * @param string $view
     * @param string $layout
     * @param array<string,mixed> $data
     */
    protected function viewWithLayout(string $view, string $layout, array $data = []): void
    {
        $this->view->extends($layout);
        $this->view($view, $data);
    }

    /**
     * Redirect to a URL.
     */
    protected function redirect(string $path = '', array $flash = []): void
    {
        foreach ($flash as $key => $value) {
            Session::flash($key, $value);
        }

        $url = $this->buildUrl($path);
        $this->response->redirect($url);
    }

    /**
     * Redirect to a named route path.
     */
    protected function redirectTo(string $path = '', array $flash = []): void
    {
        $this->redirect($path, $flash);
    }

    /**
     * Redirect back with flash data.
     */
    protected function redirectBack(array $flash = []): void
    {
        foreach ($flash as $key => $value) {
            Session::flash($key, $value);
        }
        $this->response->back();
    }

    /**
     * Return a JSON response.
     *
     * @param array<string,mixed>|array<int,mixed> $data
     */
    protected function json(array $data, int $status = 200): void
    {
        $this->response->json($data, $status);
    }

    /**
     * Return a JSON error response.
     */
    protected function jsonError(string $message, int $status = 400, array $errors = []): void
    {
        $this->response->setStatusCode($status);
        $this->response->json(['error' => $message, 'errors' => $errors]);
    }

    /**
     * Validate request data against rules.
     *
     * @param array<string,mixed> $data
     * @param array<string,string> $rules
     * @return array<string,string> Errors keyed by field
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            $ruleList = explode('|', $rule);

            foreach ($ruleList as $singleRule) {
                $params = [];
                if (str_contains($singleRule, ':')) {
                    [$singleRule, $paramStr] = explode(':', $singleRule, 2);
                    $params = explode(',', $paramStr);
                }

                $error = $this->checkRule($field, $value, $singleRule, $params, $data);
                if ($error !== null) {
                    $errors[$field] = $error;
                    break; // First error per field
                }
            }
        }

        $this->validationErrors = $errors;
        return $errors;
    }

    /**
     * Check a single validation rule.
     *
     * @param string $field
     * @param mixed $value
     * @param string $rule
     * @param array<int,string> $params
     * @param array<string,mixed> $data
     */
    private function checkRule(string $field, mixed $value, string $rule, array $params, array $data): ?string
    {
        $label = ucfirst(str_replace('_', ' ', $field));

        switch ($rule) {
            case 'required':
                if ($value === null || $value === '' || $value === []) {
                    return "{$label} is required.";
                }
                break;
            case 'string':
                if ($value !== null && !is_string($value)) {
                    return "{$label} must be a string.";
                }
                break;
            case 'integer':
                if ($value !== null && $value !== '' && !preg_match('/^-?\d+$/', (string)$value)) {
                    return "{$label} must be an integer.";
                }
                break;
            case 'numeric':
                if ($value !== null && $value !== '' && !is_numeric($value)) {
                    return "{$label} must be a number.";
                }
                break;
            case 'email':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return "{$label} must be a valid email address.";
                }
                break;
            case 'min':
                $min = (int)($params[0] ?? 0);
                if (is_string($value) && mb_strlen($value) < $min) {
                    return "{$label} must be at least {$min} characters.";
                }
                if (is_numeric($value) && (float)$value < $min) {
                    return "{$label} must be at least {$min}.";
                }
                break;
            case 'max':
                $max = (int)($params[0] ?? 255);
                if (is_string($value) && mb_strlen($value) > $max) {
                    return "{$label} must not exceed {$max} characters.";
                }
                break;
            case 'in':
                if ($value !== null && $value !== '' && !in_array($value, $params, true)) {
                    return "{$label} is invalid.";
                }
                break;
            case 'date':
                if ($value !== null && $value !== '' && strtotime((string)$value) === false) {
                    return "{$label} must be a valid date.";
                }
                break;
            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($data[$confirmField] ?? null)) {
                    return "{$label} confirmation does not match.";
                }
                break;
            case 'alpha':
                if ($value !== null && $value !== '' && !preg_match('/^[a-zA-Z]+$/', (string)$value)) {
                    return "{$label} may only contain letters.";
                }
                break;
            case 'alpha_num':
                if ($value !== null && $value !== '' && !preg_match('/^[a-zA-Z0-9]+$/', (string)$value)) {
                    return "{$label} may only contain letters and numbers.";
                }
                break;
            case 'alpha_dash':
                if ($value !== null && $value !== '' && !preg_match('/^[a-zA-Z0-9\-_]+$/', (string)$value)) {
                    return "{$label} may only contain letters, numbers, dashes, and underscores.";
                }
                break;
            case 'phone':
                if ($value !== null && $value !== '' && !preg_match('/^[\d\s\+\-\(\)]{7,20}$/', (string)$value)) {
                    return "{$label} must be a valid phone number.";
                }
                break;
            case 'url':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                    return "{$label} must be a valid URL.";
                }
                break;
        }

        return null;
    }

    /**
     * Check if validation passed.
     */
    protected function validationPassed(): bool
    {
        return count($this->validationErrors) === 0;
    }

    /**
     * Build a full URL from a path.
     */
    protected function buildUrl(string $path): string
    {
        if (preg_match('/^https?:\/\//', $path)) {
            return $path;
        }
        $base = rtrim(Config::get('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }

    /**
     * Require authentication - redirect to login if not authenticated.
     */
    protected function requireAuth(): void
    {
        if (!Auth::instance()->check()) {
            Session::flash('error', 'Please log in to continue.');
            $this->redirect('auth/login');
        }
    }

    /**
     * Require a specific role.
     *
     * @param array<int,string> $roles
     */
    protected function requireRole(array $roles): void
    {
        $this->requireAuth();

        $user = Auth::instance()->user();
        if (!in_array($user['role'] ?? '', $roles, true)) {
            http_response_code(403);
            $this->view('errors/403');
            exit;
        }
    }

    /**
     * Get the current authenticated user.
     *
     * @return array<string,mixed>|null
     */
    protected function user(): ?array
    {
        return Auth::instance()->user();
    }

    /**
     * Get the current school ID (for multi-tenant scoping).
     */
    protected function schoolId(): ?int
    {
        return Auth::instance()->schoolId();
    }
}