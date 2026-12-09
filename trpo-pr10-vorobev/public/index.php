<?php

declare(strict_types=1);

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\CheckoutController;
use App\Core\Router;
use App\Core\View;
use App\Repository\DeliveryRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;
use App\Service\OrderService;
use App\Service\OrderValidator;

session_start();
$_SESSION['cart'] ??= [];

if (!is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$root = dirname(__DIR__);
require $root . '/src/bootstrap.php';

try {
    $products = new ProductRepository(
        $root . '/dataset/products.json',
        $root . '/dataset/categories.json',
    );
    $deliveries = new DeliveryRepository($root . '/dataset/delivery_methods.json');
    $orderRepository = new OrderRepository($root . '/dataset/orders_seed.json');
    $cart = new CartService($products, $_SESSION['cart']);
    $view = new View($root . '/views');

    $catalog = new CatalogController($view, $products, $cart);
    $cartController = new CartController($view, $cart);
    $orderService = new OrderService($orderRepository, $deliveries, $cart);
    $checkout = new CheckoutController(
        $view,
        $cart,
        $deliveries,
        new OrderValidator($deliveries),
        $orderService,
    );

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
    $router->get('/checkout', [$checkout, 'form']);
    $router->post('/checkout', [$checkout, 'create']);
    $router->get('/checkout/success', [$checkout, 'success']);

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $_SERVER['REQUEST_URI'] ?? '/'
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    echo 'Не удалось открыть магазин';
}
