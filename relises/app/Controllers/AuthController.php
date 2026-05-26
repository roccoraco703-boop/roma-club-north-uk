<?php

declare(strict_types=1);

namespace ForumCMS\Controllers;

use ForumCMS\Core\Controller;
use ForumCMS\Core\Database;

final class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('auth/login');
    }

    public function authenticate(): void
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ? OR username = ?');
        $stmt->execute([trim($_POST['login'] ?? ''), trim($_POST['login'] ?? '')]);
        $user = $stmt->fetch();
        if (!$user || !password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
            $this->view('auth/login', ['error' => 'Credenziali non valide.']);
            return;
        }

        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
        $this->redirect('/');
    }

    public function register(): void
    {
        $this->view('auth/register');
    }

    public function store(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $this->view('auth/register', ['error' => 'Usa un nome, una email valida e una password di almeno 8 caratteri.']);
            return;
        }

        try {
            $stmt = Database::connection()->prepare('INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'member', date('c')]);
        } catch (\Throwable) {
            $this->view('auth/register', ['error' => 'Nome utente o email gia registrati.']);
            return;
        }

        $this->redirect('/login');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }
}
