<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch($method, $uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Handle subdirectory installations (like /PHP/student-registration-system/public/)
        $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptPath !== '/' && strpos($path, $scriptPath) === 0) {
            $path = substr($path, strlen($scriptPath));
        }
        
        // Ensure path starts with /
        $path = '/' . ltrim($path, '/');
        
        // Basic match
        $callback = $this->routes[$method][$path] ?? null;

        if (!$callback) {
            http_response_code(404);
            echo "404 Not Found - Path: " . htmlspecialchars($path);
            return;
        }

        if (is_array($callback)) {
            [$controller, $action] = $callback;
            if (!class_exists($controller)) {
                 echo "Controller $controller not found.";
                 return;
            }
            $controllerInstance = new $controller();
            $controllerInstance->$action();
        } else {
            call_user_func($callback);
        }
    }
}
