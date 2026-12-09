<h1>Каталог товаров</h1>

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
    <p class="empty">Товаров нет</p>
<?php else: ?>
    <div class="products">
        <?php foreach ($products as $product): ?>
            <article class="card">
                <p class="category"><?= htmlspecialchars($product->category->name, ENT_QUOTES, 'UTF-8') ?></p>
                <h2><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="price"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
                <p class="muted"><?= $product->isAvailable() ? 'В наличии: ' . $product->stock : 'Нет в наличии' ?></p>
                <form method="post" action="/cart/add">
                    <input type="hidden" name="product_id" value="<?= $product->id ?>">
                    <button type="submit" <?= !$product->isAvailable() ? 'disabled' : '' ?>>В корзину</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
