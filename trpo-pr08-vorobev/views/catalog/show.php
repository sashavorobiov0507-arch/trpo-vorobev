<a class="back-link" href="/catalog">← Вернуться в каталог</a>
<article class="product-details">
    <p class="category"><?= htmlspecialchars($product->category->name, ENT_QUOTES, 'UTF-8') ?></p>
    <h1><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="price large"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
    <p>Артикул: <?= $product->id ?></p>
    <p><?= $product->isAvailable() ? 'В наличии: ' . $product->stock : 'Нет в наличии' ?></p>
</article>
