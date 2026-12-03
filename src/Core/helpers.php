<?php

declare(strict_types=1);

/**
 * Экранирование значения для вывода в HTML.
 * Используется во всех представлениях.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
