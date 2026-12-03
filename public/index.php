<?php

declare(strict_types=1);

// Единая точка входа: здесь только сборка объектов и запуск Router.
// Никакой HTML-разметки.

use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Core\RouteLoader;
use App\Core\View;
use App\Model\PageRepository;
use App\Model\ProductRepository;

$root = dirname(__DIR__);
require $root . '/src/bootstrap.php';

try {
    // Данные из dataset
    $pages = new PageRepository($root . '/dataset/pages.json');
    $routes = (new RouteLoader())->load($root . '/dataset/routes.csv');

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $currentPath = rtrim((string) parse_url($uri, PHP_URL_PATH), '/') ?: '/';

    $view = new View($root . '/views', [
        'storeName' => $pages->storeName(),
        'currentPath' => $currentPath,
    ]);

    // Контроллеры получают зависимости через конструктор
    $router = new Router([
        'HomeController' => new HomeController($view, $pages),
        'CatalogController' => new CatalogController($view, new ProductRepository()),
        'ErrorController' => new ErrorController($view),
    ]);

    foreach ($routes as $route) {
        $router->add($route['method'], $route['path'], $route['controller'], $route['action']);
    }

    $router->dispatch($method, $uri);
} catch (Throwable $e) {
    // Необработанная ошибка приложения: без вывода деталей пользователю
    error_log((string) $e);
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Ошибка сервера</title>'
        . '<h1>Ошибка сервера</h1><p>Попробуйте зайти позже.</p>';
}
