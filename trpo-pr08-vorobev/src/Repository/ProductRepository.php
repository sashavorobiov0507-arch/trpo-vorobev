<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;
use App\Model\Product;
use RuntimeException;

final class ProductRepository
{
    /** @var list<Product>|null */
    private ?array $products = null;

    /** @var list<Category>|null */
    private ?array $categories = null;

    public function __construct(
        private string $productsFile,
        private string $categoriesFile,
    ) {
    }

    /** @return list<Product> */
    public function all(): array
    {
        if ($this->products !== null) {
            return $this->products;
        }

        $categories = [];
        foreach ($this->readJson($this->categoriesFile) as $row) {
            $category = new Category((int) $row['id'], (string) $row['name']);
            $categories[$category->id] = $category;
        }

        $products = [];
        foreach ($this->readJson($this->productsFile) as $row) {
            $categoryId = (int) $row['category_id'];
            if (!isset($categories[$categoryId])) {
                continue;
            }

            $products[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                (int) $row['price'],
                $categories[$categoryId],
                (int) $row['stock'],
            );
        }

        $this->categories = array_values($categories);
        $this->products = $products;

        return $this->products;
    }

    /** @return list<Category> */
    public function categories(): array
    {
        $this->all();
        return $this->categories ?? [];
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }

        return null;
    }

    /** @return list<Product> */
    public function filterByCategory(?int $categoryId): array
    {
        if ($categoryId === null) {
            return $this->all();
        }

        return array_values(array_filter(
            $this->all(),
            static fn (Product $product): bool => $product->category->id === $categoryId
        ));
    }

    /**
     * @param list<Product> $products
     * @return list<Product>
     */
    public function sort(array $products, string $field, string $direction = 'asc'): array
    {
        if (!in_array($field, ['name', 'price'], true)) {
            $field = 'name';
        }

        $direction = $direction === 'desc' ? 'desc' : 'asc';

        usort($products, static function (Product $a, Product $b) use ($field, $direction): int {
            $result = $field === 'price'
                ? $a->price <=> $b->price
                : strnatcasecmp($a->name, $b->name);

            return $direction === 'desc' ? -$result : $result;
        });

        return $products;
    }

    /** @return array<int, array<string, mixed>> */
    private function readJson(string $file): array
    {
        if (!is_file($file) || !is_readable($file)) {
            throw new RuntimeException('Не удалось прочитать файл данных: ' . basename($file));
        }

        $content = file_get_contents($file);
        if ($content === false) {
            throw new RuntimeException('Не удалось открыть файл данных: ' . basename($file));
        }

        try {
            $rows = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new RuntimeException('Ошибка в JSON-файле: ' . basename($file), 0, $exception);
        }

        if (!is_array($rows)) {
            throw new RuntimeException('Неверный формат данных: ' . basename($file));
        }

        return $rows;
    }
}
