<?php

declare(strict_types=1);

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Core\Router;
use App\Core\View;
use App\Repository\ProductRepository;
use App\Service\CartService;

session_start();
$_SESSION['cart'] ??= [];

if (!is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$root = dirname(__DIR__);
require $root . '/src/bootstrap.php';

try {
    $repository = new ProductRepository(
        $root . '/dataset/products.json',
        $root . '/dataset/categories.json',
    );

    $cart = new CartService($repository, $_SESSION['cart']);
    $view = new View($root . '/views');

    $catalog = new CatalogController($view, $repository, $cart);
    $cartController = new CartController($view, $cart);

    $router = new Router();
    $router->get('/', static function (): void {
        header('Location: /catalog');
        exit;
    });
    $router->get('/catalog', [$catalog, 'index']);
    $router->get('/cart', [$cartController, 'index']);
    $router->post('/cart/add', [$cartController, 'add']);
    $router->post('/cart/update', [$cartController, 'update']);
    $router->post('/cart/remove', [$cartController, 'remove']);

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $_SERVER['REQUEST_URI'] ?? '/'
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    echo 'Не удалось открыть магазин';
}
