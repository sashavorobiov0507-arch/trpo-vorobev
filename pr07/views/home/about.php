<?php
/** @var string $storeName */
/** @var string $tagline */
/** @var list<string> $benefits */
?>
<section class="hero">
    <h1>О магазине</h1>
    <p><?= e($storeName) ?><?= $tagline !== '' ? ' — ' . e($tagline) : '' ?>.</p>
    <p class="muted">Учебное приложение построено по схеме Router → Controller → Model → View без фреймворка.</p>
    <?php if ($benefits !== []): ?>
        <ul>
            <?php foreach ($benefits as $benefit): ?>
                <li><?= e($benefit) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
