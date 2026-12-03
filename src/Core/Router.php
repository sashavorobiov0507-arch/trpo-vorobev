<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Сопоставляет «метод + путь» с действием контроллера.
 * Router ничего не знает про HTML: он только выбирает и вызывает действие.
 */
final class Router
{
    /** @var array<string, array{controller: string, action: string}> */
    private array $routes = [];

    /**
     * @param array<string, object> $controllers контроллеры по короткому имени (как в routes.csv)
     */
    public function __construct(
        private array $controllers,
        private string $fallbackController = 'ErrorController',
        private string $fallbackAction = 'notFound',
    ) {
    }

    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[$this->key($method, $path)] = [
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $route = $this->routes[$this->key($method, $path)] ?? null;

        if ($route !== null && $this->call($route['controller'], $route['action'])) {
            return;
        }

        // Неизвестный путь или битая запись в таблице маршрутов
        if (!$this->call($this->fallbackController, $this->fallbackAction)) {
            throw new RuntimeException('Не настроен обработчик для ответа 404.');
        }
    }

    private function call(string $controller, string $action): bool
    {
        $instance = $this->controllers[$controller] ?? null;
        if ($instance === null || !method_exists($instance, $action)) {
            return false;
        }
        $instance->$action();
        return true;
    }

    private function key(string $method, string $path): string
    {
        $path = rtrim($path, '/');
        return strtoupper($method) . ' ' . ($path === '' ? '/' : $path);
    }
}
