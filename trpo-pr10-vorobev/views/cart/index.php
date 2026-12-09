<h1>Корзина</h1>

<?php if (!empty($flash)): ?>
    <p class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if ($lines === []): ?>
    <div class="empty">
        <p>Корзина пока пустая</p>
        <a href="/catalog">Перейти в каталог</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lines as $line): ?>
                    <tr>
                        <td><?= htmlspecialchars($line['product']->name, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($line['product']->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form class="quantity-form" method="post" action="/cart/update">
                                <input type="hidden" name="product_id" value="<?= $line['product']->id ?>">
                                <input type="number" name="quantity" min="1" max="<?= $line['product']->stock ?>" step="1" value="<?= $line['quantity'] ?>" required>
                                <button type="submit">Изменить</button>
                            </form>
                        </td>
                        <td><?= number_format($line['sum'], 0, ',', ' ') ?> ₽</td>
                        <td>
                            <form method="post" action="/cart/remove">
                                <input type="hidden" name="product_id" value="<?= $line['product']->id ?>">
                                <button class="remove" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="total">Итого: <?= number_format($total, 0, ',', ' ') ?> ₽</p>
    <div class="actions">
        <a href="/catalog">Продолжить покупки</a>
        <a class="button-link" href="/checkout">Оформить заказ</a>
    </div>
<?php endif; ?>
