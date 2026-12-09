<?php

declare(strict_types=1);

use App\Repository\ProductRepository;
use App\Service\CartService;

require dirname(__DIR__) . '/src/bootstrap.php';

$root = dirname(__DIR__);
$repository = new ProductRepository(
    $root . '/dataset/products.json',
    $root . '/dataset/categories.json',
);

$scenarios = json_decode(
    file_get_contents($root . '/dataset/cart_scenarios.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$expectedTotals = [1830, 0, 2790];
$passed = 0;
$failed = 0;

foreach ($scenarios as $index => $scenario) {
    $items = [];
    $cart = new CartService($repository, $items);

    foreach ($scenario['steps'] as $step) {
        $parts = explode(':', $step);

        if ($parts[0] === 'add') {
            $cart->add((int) $parts[1]);
        } elseif ($parts[0] === 'remove') {
            $cart->remove((int) $parts[1]);
        } elseif ($parts[0] === 'set') {
            $cart->setQuantity((int) $parts[1], (int) $parts[2]);
        }
    }

    ksort($items);
    $expected = [];
    foreach ($scenario['expected'] as $id => $quantity) {
        $expected[(int) $id] = (int) $quantity;
    }
    ksort($expected);

    $totalOk = $cart->total() === $expectedTotals[$index];
    if ($items === $expected && $totalOk) {
        echo '[OK] Сценарий ' . ($index + 1) . ', сумма ' . $cart->total() . PHP_EOL;
        $passed++;
    } else {
        echo '[FAIL] Сценарий ' . ($index + 1) . PHP_EOL;
        echo 'Количество: ' . json_encode($items) . PHP_EOL;
        echo 'Сумма: ' . $cart->total() . PHP_EOL;
        $failed++;
    }
}

echo 'Успешно: ' . $passed . ', ошибок: ' . $failed . PHP_EOL;
exit($failed === 0 ? 0 : 1);
