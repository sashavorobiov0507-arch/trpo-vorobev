<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\DeliveryRepository;

final class OrderValidator
{
    public function __construct(private DeliveryRepository $deliveries)
    {
    }

    public function validate(array $input): array
    {
        $errors = [];
        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $delivery = trim((string) ($input['delivery'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Укажите имя';
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Укажите корректный email';
        }

        if ($delivery === '' || $this->deliveries->find($delivery) === null) {
            $errors['delivery'] = 'Выберите способ доставки';
        } elseif ($delivery === 'courier' && $address === '') {
            $errors['address'] = 'Укажите адрес доставки';
        }

        return $errors;
    }
}
