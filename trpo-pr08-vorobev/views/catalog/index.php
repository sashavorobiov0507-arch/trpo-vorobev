<section class="page-heading">
    <div>
        <p class="eyebrow">Интернет-магазин</p>
        <h1>Каталог товаров</h1>
        <p class="muted">Товары загружаются из JSON через ProductRepository.</p>
    </div>
</section>

<form class="filters" method="get" action="/catalog">
    <label>
        Категория
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>" <?= $selectedCategory === $category->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Сортировка
        <select name="sort">
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>По названию</option>
            <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>По цене</option>
        </select>
    </label>
    <label>
        Порядок
        <select name="direction">
            <option value="asc" <?= $direction === 'asc' ? 'selected' : '' ?>>По возрастанию</option>
            <option value="desc" <?= $direction === 'desc' ? 'selected' : '' ?>>По убыванию</option>
        </select>
    </label>
    <button type="submit">Применить</button>
</form>

<?php if ($products === []): ?>
    <div class="empty-state">
        <h2>Товары не найдены</h2>
        <p>В выбранной категории пока нет товаров.</p>
        <a href="/catalog">Показать весь каталог</a>
    </div>
<?php else: ?>
    <p class="muted">Найдено товаров: <?= count($products) ?></p>
    <div class="products">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <p class="category"><?= htmlspecialchars($product->category->name, ENT_QUOTES, 'UTF-8') ?></p>
                <h2><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="price"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
                <p class="muted"><?= $product->isAvailable() ? 'В наличии: ' . $product->stock : 'Нет в наличии' ?></p>
                <a class="link" href="/product?id=<?= $product->id ?>">Подробнее</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
