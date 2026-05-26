<?php

declare(strict_types=1);

namespace ForumCMS\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $handler = $this->routes[$method][$path] ?? null;
        if ($handler === null) {
            http_response_code(404);
            echo 'Pagina non trovata';
            return;
        }

        [$controller, $action] = explode('@', $handler);
        $class = 'ForumCMS\\Controllers\\' . $controller;
        (new $class())->{$action}();
    }
}
