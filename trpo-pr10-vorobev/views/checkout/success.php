<section class="success">
    <h1>Заказ оформлен</h1>
    <p>Спасибо за заказ!</p>
    <div class="order-summary">
        <p>Номер заказа: <strong>#<?= (int) $order['id'] ?></strong></p>
        <p>Способ доставки: <strong><?= htmlspecialchars($order['delivery_title'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>Стоимость доставки: <strong><?= number_format((int) $order['delivery_price'], 0, ',', ' ') ?> ₽</strong></p>
        <p class="total">Итого: <?= number_format((int) $order['total'], 0, ',', ' ') ?> ₽</p>
    </div>
    <a class="button-link" href="/catalog">Вернуться в каталог</a>
</section>
