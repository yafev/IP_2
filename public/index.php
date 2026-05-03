<?php

/**
 * Manual PSR-4 Autoloader
 */
spl_autoload_register(function ($class) {
    if (strncmp('App\\', $class, 4) === 0) {
        $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (file_exists($file)) require $file;
    }
    if (strncmp('Config\\', $class, 7) === 0) {
        $file = __DIR__ . '/../config/' . str_replace('\\', '/', substr($class, 7)) . '.php';
        if (file_exists($file)) require $file;
    }
});

// Load helpers
if (file_exists(__DIR__ . '/../app/helpers.php')) {
    require_once __DIR__ . '/../app/helpers.php';
}

// Basic .env loader (Alternative to vlucas/phpdotenv)
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $_ENV[trim($parts[0])] = trim($parts[1]);
        }
    }
}

use App\Core\Router;

session_start();

$router = new Router();

if (file_exists(__DIR__ . '/../routes/web.php')) {
    require_once __DIR__ . '/../routes/web.php';
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

