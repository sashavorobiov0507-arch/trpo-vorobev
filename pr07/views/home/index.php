<?php
/** @var string $storeName */
/** @var string $tagline */
/** @var list<string> $benefits */
?>
<section class="hero">
    <h1><?= e($storeName) ?></h1>
    <?php if ($tagline !== ''): ?>
        <p class="muted"><?= e($tagline) ?></p>
    <?php endif; ?>
    <a class="btn" href="/catalog">Перейти в каталог</a>
</section>

<section>
    <h2>Преимущества</h2>
    <?php if ($benefits === []): ?>
        <p class="muted">Информация о преимуществах пока не добавлена.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($benefits as $benefit): ?>
                <article class="card"><b><?= e($benefit) ?></b></article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
