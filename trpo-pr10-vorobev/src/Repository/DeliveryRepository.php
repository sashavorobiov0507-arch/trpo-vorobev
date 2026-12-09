<?php

declare(strict_types=1);

namespace App\Repository;

use RuntimeException;

final class DeliveryRepository
{
    private ?array $methods = null;

    public function __construct(private string $file)
    {
    }

    public function all(): array
    {
        if ($this->methods !== null) {
            return $this->methods;
        }

        if (!is_file($this->file) || !is_readable($this->file)) {
            throw new RuntimeException('Не удалось прочитать способы доставки');
        }

        $content = file_get_contents($this->file);
        if ($content === false) {
            throw new RuntimeException('Не удалось открыть способы доставки');
        }

        $methods = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($methods)) {
            throw new RuntimeException('Неверный формат способов доставки');
        }

        $this->methods = $methods;
        return $this->methods;
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $method) {
            if (($method['id'] ?? '') === $id) {
                return $method;
            }
        }

        return null;
    }
}
