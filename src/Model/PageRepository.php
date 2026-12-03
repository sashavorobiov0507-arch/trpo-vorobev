<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Данные страниц магазина из dataset/pages.json.
 * Если файл повреждён или отсутствует, используются значения по умолчанию.
 */
final class PageRepository
{
    /** @var array{store_name: string, tagline: string, benefits: list<string>} */
    private array $data;

    public function __construct(string $file)
    {
        $defaults = ['store_name' => 'Интернет-магазин', 'tagline' => '', 'benefits' => []];
        $decoded = null;

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
        }

        $this->data = is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public function storeName(): string
    {
        return (string) $this->data['store_name'];
    }

    public function tagline(): string
    {
        return (string) $this->data['tagline'];
    }

    /**
     * @return list<string>
     */
    public function benefits(): array
    {
        return array_values(array_map('strval', (array) $this->data['benefits']));
    }
}
