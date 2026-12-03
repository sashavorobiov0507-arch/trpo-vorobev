<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Читает routes.csv (разделитель «;», колонки method;path;controller;action).
 */
final class RouteLoader
{
    /**
     * @return list<array{method: string, path: string, controller: string, action: string}>
     */
    public function load(string $file): array
    {
        $handle = is_file($file) ? fopen($file, 'rb') : false;
        if ($handle === false) {
            throw new RuntimeException("Не удалось открыть файл маршрутов: {$file}");
        }

        $routes = [];
        $header = null;
        while (($row = fgetcsv($handle, null, ';', '"', '\\')) !== false) {
            if ($row === [null]) {
                continue; // пустая строка
            }
            if ($header === null) {
                // у файла может быть BOM в начале — убираем его
                $row[0] = ltrim((string) $row[0], "\xEF\xBB\xBF");
                $header = array_map('trim', $row);
                continue;
            }
            if (count($row) !== count($header)) {
                continue; // повреждённая строка пропускается
            }
            /** @var array{method: string, path: string, controller: string, action: string} $route */
            $route = array_combine($header, array_map('trim', $row));
            $routes[] = $route;
        }
        fclose($handle);

        return $routes;
    }
}
