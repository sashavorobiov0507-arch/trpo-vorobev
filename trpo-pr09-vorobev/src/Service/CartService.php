<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\ProductRepository;

final class CartService
{
    private array $items;

    public function __construct(
        private ProductRepository $products,
        array &$items,
    ) {
        $this->items =& $items;
    }

    public function add(int $productId): bool
    {
        if ($this->products->findById($productId) === null) {
            return false;
        }

        $this->items[$productId] = ($this->items[$productId] ?? 0) + 1;
        return true;
    }

    public function remove(int $productId): bool
    {
        if (!isset($this->items[$productId])) {
            return false;
        }

        unset($this->items[$productId]);
        return true;
    }

    public function setQuantity(int $productId, int $quantity): bool
    {
        if ($quantity < 1 || $this->products->findById($productId) === null) {
            return false;
        }

        $this->items[$productId] = $quantity;
        return true;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }

    public function total(): int
    {
        $total = 0;

        foreach ($this->lines() as $line) {
            $total += $line['sum'];
        }

        return $total;
    }

    public function lines(): array
    {
        $lines = [];

        foreach ($this->items as $id => $quantity) {
            $product = $this->products->findById((int) $id);

            if ($product === null) {
                continue;
            }

            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'sum' => $product->price * $quantity,
            ];
        }

        return $lines;
    }

    public function items(): array
    {
        return $this->items;
    }
}
