<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $action): void
    {
        $this->routes['GET ' . $this->normalize($path)] = $action;
    }

    public function post(string $path, callable $action): void
    {
        $this->routes['POST ' . $this->normalize($path)] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalize((string) parse_url($uri, PHP_URL_PATH));
        $action = $this->routes[strtoupper($method) . ' ' . $path] ?? null;

        if ($action === null) {
            http_response_code(404);
            echo 'Страница не найдена';
            return;
        }

        $action();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }
}
