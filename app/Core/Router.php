<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, string $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, string $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, string $handler): void
    {
        $normalizedPath = $path === '/' ? '/' : rtrim($path, '/');
        $this->routes[$method][$normalizedPath] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            (new View())->render('errors/404', ['path' => $path]);
            return;
        }

        list($controllerClass, $action) = explode('@', $handler);
        $controller = new $controllerClass();
        $controller->{$action}();
    }
}
