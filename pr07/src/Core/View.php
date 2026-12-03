<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Отвечает только за отрисовку шаблонов: подставляет массив данных
 * в представление и оборачивает результат в views/layout.php.
 */
final class View
{
    /**
     * @param string               $viewsPath путь к папке views
     * @param array<string, mixed> $shared    данные, доступные во всех шаблонах (название магазина, текущий путь)
     */
    public function __construct(
        private string $viewsPath,
        private array $shared = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = []): void
    {
        $data = $data + $this->shared;
        $content = self::capture($this->resolve($template), $data);
        echo self::capture($this->resolve('layout'), $data + ['content' => $content]);
    }

    private function resolve(string $template): string
    {
        $file = $this->viewsPath . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Представление не найдено: {$template}");
        }
        return $file;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function capture(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
