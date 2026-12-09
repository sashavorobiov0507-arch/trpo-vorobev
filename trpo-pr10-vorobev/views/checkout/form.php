<h1>Оформление заказа</h1>

<?php if (isset($errors['cart'])): ?>
    <p class="error"><?= htmlspecialchars($errors['cart'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form class="checkout-form" method="post" action="/checkout">
    <div class="form-fields">
        <label>
            Имя
            <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['name'])): ?>
                <span class="error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label>
            Email
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['email'])): ?>
                <span class="error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label>
            Адрес или пункт получения
            <input type="text" name="address" value="<?= htmlspecialchars($old['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['address'])): ?>
                <span class="error"><?= htmlspecialchars($errors['address'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
    </div>

    <h2>Способ доставки</h2>
    <div class="delivery-options">
        <?php foreach ($deliveries as $method): ?>
            <label class="delivery-option">
                <input type="radio" name="delivery" value="<?= htmlspecialchars($method['id'], ENT_QUOTES, 'UTF-8') ?>" <?= ($old['delivery'] ?? '') === $method['id'] ? 'checked' : '' ?>>
                <span><?= htmlspecialchars($method['title'], ENT_QUOTES, 'UTF-8') ?></span>
                <strong><?= (int) $method['price'] === 0 ? 'Бесплатно' : number_format((int) $method['price'], 0, ',', ' ') . ' ₽' ?></strong>
            </label>
        <?php endforeach; ?>
    </div>
    <?php if (isset($errors['delivery'])): ?>
        <p class="error"><?= htmlspecialchars($errors['delivery'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2>Ваш заказ</h2>
    <div class="order-summary">
        <?php foreach ($lines as $line): ?>
            <p>
                <?= htmlspecialchars($line['product']->name, ENT_QUOTES, 'UTF-8') ?>
                x <?= $line['quantity'] ?>
                <span><?= number_format($line['sum'], 0, ',', ' ') ?> ₽</span>
            </p>
        <?php endforeach; ?>
        <strong>Товары: <?= number_format($total, 0, ',', ' ') ?> ₽</strong>
    </div>

    <button type="submit">Подтвердить заказ</button>
</form>
