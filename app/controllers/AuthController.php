<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController {
    public function loginForm() {
        return $this->view('auth/login');
    }

    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            header('Location: /');
            exit;
        }

        return $this->view('auth/login', ['error' => 'Invalid credentials']);
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
