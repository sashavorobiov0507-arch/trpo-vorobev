<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Магазин', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="header">
    <a class="logo" href="/catalog">Мой магазин</a>
    <nav>
        <a href="/catalog">Каталог</a>
        <a href="/cart">Корзина (<?= (int) ($cartCount ?? 0) ?>)</a>
    </nav>
</header>
<main class="container">
    <?= $content ?>
</main>
<footer class="footer">Практическая работа №10</footer>
</body>
</html>
