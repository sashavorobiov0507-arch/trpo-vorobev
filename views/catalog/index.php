<?php
/** @var list<\App\Model\Product> $products */
?>
<h1>Каталог</h1>
<?php if ($products === []): ?>
    <p class="muted">Товаров пока нет.</p>
<?php else: ?>
    <table class="table">
        <thead>
        <tr><th>ID</th><th>Название</th><th>Цена</th><th>Наличие</th></tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product->id ?></td>
                <td><?= e($product->title) ?></td>
                <td><?= e($product->formattedPrice()) ?></td>
                <td>
                    <span class="pill<?= $product->inStock ? '' : ' pill-off' ?>">
                        <?= $product->inStock ? 'в наличии' : 'нет в наличии' ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
