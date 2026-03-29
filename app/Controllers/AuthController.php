<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', [
            'title' => 'Dang nhap',
        ]);
    }

    public function showRegister(): void
    {
        $this->view('auth/register', [
            'title' => 'Dang ky',
        ]);
    }

    public function register(): void
    {
        $name = trim((string) Request::input('name', ''));
        $email = trim((string) Request::input('email', ''));
        $password = (string) Request::input('password', '');

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['error'] = 'Vui long nhap day du thong tin.';
            $this->redirect('/register');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email da ton tai.';
            $this->redirect('/register');
        }

        $userId = $userModel->create($name, $email, password_hash($password, PASSWORD_DEFAULT));

        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => 'user',
        ];

        $this->redirect('/dashboard');
    }

    public function login(): void
    {
        $email = trim((string) Request::input('email', ''));
        $password = (string) Request::input('password', '');

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Sai email hoac mat khau.';
            $this->redirect('/login');
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        $this->redirect('/');
    }
}
