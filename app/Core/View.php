<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;

/**
 * View
 *
 * Renders PHP view templates with layout support and data extraction.
 */
class View
{
    /** @var string */
    private string $viewsPath;

    /** @var string */
    private string $layout = 'app';

    /** @var array<string,mixed> */
    private array $sections = [];

    /** @var array<string,mixed> */
    private static array $shared = [];

    public function __construct()
    {
        $this->viewsPath = dirname(__DIR__, 2) . '/app/Views';
    }

    /**
     * Render a view with optional data.
     *
     * @param string $view Dot notation e.g. "dashboard/index"
     * @param array<string,mixed> $data
     */
    public function render(string $view, array $data = []): void
    {
        $data = array_merge(self::$shared, $data);
        $data['csrf'] = new CSRF();
        $data['session'] = new class {
            public function __call(string $name, array $args): mixed
            {
                return Session::$name(...$args);
            }
        };
        $data['auth'] = Auth::instance();
        $data['config'] = new Config();

        $viewFile = $this->viewsPath . '/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$view} ({$viewFile})");
        }

        // Extract data to variables
        extract($data, EXTR_SKIP);

        // Start output buffering
        ob_start();

        try {
            require $viewFile;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        $content = ob_get_clean();

        // If a layout was set via extends(), render it
        if ($this->layout !== '' && isset($this->sections['layout'])) {
            $layoutFile = $this->viewsPath . '/layouts/' . $this->sections['layout'] . '.php';
            if (is_file($layoutFile)) {
                $data['content'] = $content;
                extract($data, EXTR_SKIP);
                require $layoutFile;
                return;
            }
        }

        // Default: just output the content
        echo $content;
    }

    /**
     * Render a partial view (no layout).
     *
     * @param string $view
     * @param array<string,mixed> $data
     */
    public function partial(string $view, array $data = []): void
    {
        $viewFile = $this->viewsPath . '/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("Partial not found: {$view}");
        }

        extract($data, EXTR_SKIP);
        require $viewFile;
    }

    /**
     * Set the layout to use for this view.
     */
    public function extends(string $layout): void
    {
        $this->sections['layout'] = $layout;
    }

    /**
     * Start capturing a section.
     */
    public function section(string $name): void
    {
        $this->sections['current'] = $name;
        ob_start();
    }

    /**
     * End capturing a section and store it.
     */
    public function end(): void
    {
        $content = ob_get_clean();
        if ($content === false) {
            $content = '';
        }
        $name = $this->sections['current'] ?? 'content';
        $this->sections[$name] = $content;
        unset($this->sections['current']);
    }

    /**
     * Get a section's content.
     */
    public function yield(string $name, string $default = ''): void
    {
        echo $this->sections[$name] ?? $default;
    }

    /**
     * Check if a section exists.
     */
    public function hasSection(string $name): bool
    {
        return isset($this->sections[$name]);
    }

    /**
     * Share data across all views.
     *
     * @param array<string,mixed> $data
     */
    public static function share(array $data): void
    {
        self::$shared = array_merge(self::$shared, $data);
    }

    /**
     * Escape HTML output.
     */
    public function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Generate a URL relative to the app base URL.
     */
    public function url(string $path = ''): string
    {
        $base = rtrim(Config::get('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }

    /**
     * Generate an asset URL.
     */
    public function asset(string $path): string
    {
        $base = rtrim(Config::get('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}