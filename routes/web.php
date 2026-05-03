<?php

/** @var \App\Core\Router $router */

use App\Controllers\AuthController;

$router->get('/', function() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }
    echo "Welcome, " . e($_SESSION['username']) . "! <a href='/logout'>Logout</a>";
});

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
