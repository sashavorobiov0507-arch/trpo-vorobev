<?php

declare(strict_types=1);

use App\Repository\DeliveryRepository;
use App\Service\OrderValidator;

require dirname(__DIR__) . '/src/bootstrap.php';

$root = dirname(__DIR__);
$deliveries = new DeliveryRepository($root . '/dataset/delivery_methods.json');
$validator = new OrderValidator($deliveries);

$cases = json_decode(
    file_get_contents($root . '/dataset/order_cases.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$passed = 0;
$failed = 0;

foreach ($cases as $case) {
    $valid = $validator->validate($case['input']) === [];

    if ($valid === $case['valid']) {
        echo '[OK] ' . $case['case'] . PHP_EOL;
        $passed++;
    } else {
        echo '[FAIL] ' . $case['case'] . PHP_EOL;
        $failed++;
    }
}

$unknownDelivery = $validator->validate([
    'name' => 'Иван',
    'email' => 'ivan@example.test',
    'delivery' => 'unknown',
]);

if (isset($unknownDelivery['delivery'])) {
    echo '[OK] unknown_delivery' . PHP_EOL;
    $passed++;
} else {
    echo '[FAIL] unknown_delivery' . PHP_EOL;
    $failed++;
}

$courierWithoutAddress = $validator->validate([
    'name' => 'Иван',
    'email' => 'ivan@example.test',
    'delivery' => 'courier',
    'address' => '   ',
]);

if (isset($courierWithoutAddress['address'])) {
    echo '[OK] courier_without_address' . PHP_EOL;
    $passed++;
} else {
    echo '[FAIL] courier_without_address' . PHP_EOL;
    $failed++;
}

echo 'Успешно: ' . $passed . ', ошибок: ' . $failed . PHP_EOL;
exit($failed === 0 ? 0 : 1);
