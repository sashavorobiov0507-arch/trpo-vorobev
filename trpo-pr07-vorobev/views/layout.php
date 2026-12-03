<?php
/** @var string $title */
/** @var string $content */
/** @var string $storeName */
/** @var string $currentPath */
$nav = ['/' => 'Главная', '/catalog' => 'Каталог', '/about' => 'О магазине'];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — <?= e($storeName) ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="/">
        <img src="/assets/shop-logo.svg" alt="Логотип" width="48" height="28">
        <span><?= e($storeName) ?></span>
    </a>
    <nav>
        <?php foreach ($nav as $path => $label): ?>
            <a href="<?= e($path) ?>"<?= $path === $currentPath ? ' class="active"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main class="wrap">
    <?= $content ?>
</main>
<footer class="site-footer">
    <?= e($storeName) ?> · Практическая работа №7
</footer>
</body>
</html>
