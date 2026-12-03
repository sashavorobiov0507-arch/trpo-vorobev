<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Временный источник данных: тестовый массив товаров.
 * В следующей работе заменяется настоящей моделью.
 */
final class ProductRepository
{
    /**
     * @return list<Product>
     */
    public function all(): array
    {
        return [
            new Product(1, 'Тетрадь 48 листов', 120),
            new Product(2, 'Набор ручек (5 шт.)', 350),
            new Product(3, 'Учебник «PHP для начинающих»', 1490, false),
        ];
    }
}
