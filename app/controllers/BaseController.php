<?php

namespace App\Controllers;

abstract class BaseController {
    protected function view($path, $data = []) {
        extract($data);
        $file = __DIR__ . "/../views/{$path}.php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo "View $path not found at $file";
        }
    }

    protected function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
    }
}
