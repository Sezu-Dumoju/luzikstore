<?php $this->title = 'Strona główna'; ?>

<header class="hero">
    <div class="hero-content">
        <h1>LuzikStore.pl</h1>
        <p>Zakupy na luzie, bez stresu! 😎</p>
        <a href="<?= \yii\helpers\Url::to(['product/index']) ?>" class="btn-hero">Przeglądaj produkty</a>
    </div>
</header>

<section class="featured">
    <h2>🔥 Polecane produkty</h2>
    <div class="products-grid">
        <?php foreach ($featured as $product): ?>
        <div class="product-card">
            <div class="product-img">
                <img src="/images/<?= $product->obraz ?>" alt="<?= \yii\helpers\Html::encode($product->nazwa) ?>">
            </div>
            <div class="product-card-content">
                <h3><?= \yii\helpers\Html::encode($product->nazwa) ?></h3>
                <p class="category"><?= $product->kategoria ?></p>
                <p class="price"><?= $product->cenaFormatted ?></p>
                <a href="<?= \yii\helpers\Url::to(['product/view', 'id' => $product->id]) ?>" class="btn">Zobacz szczegóły</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>