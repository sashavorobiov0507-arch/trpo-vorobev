<?php

declare(strict_types=1);

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $price,
        public readonly Category $category,
        public readonly int $stock,
    ) {
    }

    public function formattedPrice(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }
}
