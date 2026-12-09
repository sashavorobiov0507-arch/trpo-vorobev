<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\OrderData;
use RuntimeException;

final class OrderRepository
{
    public function __construct(private string $file)
    {
    }

    public function all(): array
    {
        if (!is_file($this->file) || !is_readable($this->file)) {
            throw new RuntimeException('Не удалось прочитать заказы');
        }

        $content = file_get_contents($this->file);
        if ($content === false) {
            throw new RuntimeException('Не удалось открыть заказы');
        }

        $orders = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($orders)) {
            throw new RuntimeException('Неверный формат заказов');
        }

        return $orders;
    }

    public function save(OrderData $order): void
    {
        $orders = $this->all();
        $orders[] = [
            'id' => $order->id,
            'name' => $order->name,
            'email' => $order->email,
            'address' => $order->address,
            'delivery' => $order->delivery,
            'delivery_title' => $order->deliveryTitle,
            'delivery_price' => $order->deliveryPrice,
            'items' => $order->items,
            'total' => $order->total,
            'created_at' => $order->createdAt,
        ];

        $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $result = file_put_contents($this->file, $json . PHP_EOL, LOCK_EX);

        if ($result === false) {
            throw new RuntimeException('Не удалось сохранить заказ');
        }
    }

    public function nextId(): int
    {
        $orders = $this->all();
        $ids = array_column($orders, 'id');
        return $ids === [] ? 1 : max(array_map('intval', $ids)) + 1;
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $order) {
            if ((int) ($order['id'] ?? 0) === $id) {
                return $order;
            }
        }

        return null;
    }
}
