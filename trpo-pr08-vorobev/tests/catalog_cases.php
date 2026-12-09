<?php

declare(strict_types=1);

use App\Repository\ProductRepository;

require dirname(__DIR__) . '/src/bootstrap.php';

$root = dirname(__DIR__);
$repository = new ProductRepository(
    $root . '/dataset/products.json',
    $root . '/dataset/categories.json',
);

$file = fopen($root . '/dataset/catalog_cases.csv', 'rb');
if ($file === false) {
    fwrite(STDERR, "Не удалось открыть catalog_cases.csv\n");
    exit(1);
}

$header = fgetcsv($file);
$passed = 0;
$failed = 0;

while (($row = fgetcsv($file)) !== false) {
    $case = array_combine($header, $row);
    $categoryId = $case['category_id'] === '' ? null : (int) $case['category_id'];
    $products = $repository->filterByCategory($categoryId);
    $products = $repository->sort($products, $case['sort']);
    $actual = count($products);
    $expected = (int) $case['expected_count'];

    if ($actual === $expected) {
        echo '[OK] ' . $case['scenario'] . ': ' . $actual . PHP_EOL;
        $passed++;
    } else {
        echo '[FAIL] ' . $case['scenario'] . ': ожидалось ' . $expected . ', получено ' . $actual . PHP_EOL;
        $failed++;
    }
}

fclose($file);
echo 'Успешно: ' . $passed . ', ошибок: ' . $failed . PHP_EOL;
exit($failed === 0 ? 0 : 1);
