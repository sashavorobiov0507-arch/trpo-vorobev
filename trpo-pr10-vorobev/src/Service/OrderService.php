<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\OrderData;
use App\Repository\DeliveryRepository;
use App\Repository\OrderRepository;

final class OrderService
{
    public function __construct(
        private OrderRepository $orders,
        private DeliveryRepository $deliveries,
        private CartService $cart,
    ) {
    }

    public function create(array $input): OrderData
    {
        $delivery = $this->deliveries->find((string) $input['delivery']);
        if ($delivery === null) {
            throw new \RuntimeException('Способ доставки не найден');
        }

        $items = [];
        foreach ($this->cart->lines() as $line) {
            $items[] = [
                'product_id' => $line['product']->id,
                'name' => $line['product']->name,
                'price' => $line['product']->price,
                'quantity' => $line['quantity'],
                'sum' => $line['sum'],
            ];
        }

        if ($items === []) {
            throw new \RuntimeException('Корзина пуста');
        }

        $order = new OrderData(
            $this->orders->nextId(),
            trim((string) $input['name']),
            trim((string) $input['email']),
            trim((string) $input['address']),
            $delivery['id'],
            $delivery['title'],
            (int) $delivery['price'],
            $items,
            $this->cart->total() + (int) $delivery['price'],
            date(DATE_ATOM),
        );

        $this->orders->save($order);
        $this->cart->clear();

        return $order;
    }

    public function find(int $id): ?array
    {
        return $this->orders->find($id);
    }
}
