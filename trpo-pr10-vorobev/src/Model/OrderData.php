<?php

declare(strict_types=1);

namespace App\Model;

final class OrderData
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $address,
        public readonly string $delivery,
        public readonly string $deliveryTitle,
        public readonly int $deliveryPrice,
        public readonly array $items,
        public readonly int $total,
        public readonly string $createdAt,
    ) {
    }
}
