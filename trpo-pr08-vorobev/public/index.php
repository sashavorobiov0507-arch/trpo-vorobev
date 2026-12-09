<?php

declare(strict_types=1);

use App\Controller\CatalogController;
use App\Core\Router;
use App\Core\View;
use App\Repository\ProductRepository;

$root = dirname(__DIR__);
require $root . '/src/bootstrap.php';

try {
    $repository = new ProductRepository(
        $root . '/dataset/products.json',
        $root . '/dataset/categories.json',
    );

    $view = new View($root . '/views');
    $catalog = new CatalogController($view, $repository);

    $router = new Router();
    $router->get('/', static function (): void {
        header('Location: /catalog');
        exit;
    });
    $router->get('/catalog', [$catalog, 'index']);
    $router->get('/product', [$catalog, 'show']);

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $_SERVER['REQUEST_URI'] ?? '/'
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    echo 'Не удалось загрузить каталог. Проверьте файлы dataset.';
}
