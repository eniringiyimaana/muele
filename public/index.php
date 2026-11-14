<?php

declare(strict_types=1);

/**
 * Muele LMS - Application Entry Point
 *
 * All requests are routed through this file via .htaccess URL rewriting.
 */

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load Composer autoloader
$autoload = BASE_PATH . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    echo 'Composer autoloader not found. Please run "composer install".';
    exit;
}
require $autoload;

// Bootstrap and run the application
$app = new \App\Core\Application();
$app->run();