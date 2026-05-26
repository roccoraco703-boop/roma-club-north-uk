<?php

declare(strict_types=1);

namespace ForumCMS\Core;

abstract class Controller
{
    protected function view(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $view = dirname(__DIR__) . '/Views/' . $name . '.php';
        require dirname(__DIR__) . '/Views/layouts/main.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('/login');
        }
    }

    protected function requireRole(array $roles): void
    {
        $this->requireAuth();
        if (!in_array($_SESSION['user']['role'] ?? 'member', $roles, true)) {
            http_response_code(403);
            $this->view('forum/error', ['message' => 'Permessi insufficienti.']);
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            $this->view('forum/error', ['message' => 'Accesso riservato agli amministratori.']);
            exit;
        }
    }
}
