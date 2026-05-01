<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Katalog produktów';
?>

<h1>Katalog produktów</h1>

<div class="filters">
    <form method="GET">
        <input type="text" name="szukaj" placeholder="Szukaj..." value="<?= Html::encode($szukaj) ?>">
        <select name="kategoria">
            <option value="">Wszystkie kategorie</option>
            <?php foreach ($kategorie as $kat): ?>
                <option value="<?= $kat ?>" <?= $kategoria == $kat ? 'selected' : '' ?>>
                    <?= $kat ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Szukaj</button>
        <a href="<?= Url::to(['product/index']) ?>" class="btn">Wyczyść</a>
    </form>
</div>

<div class="products-grid">
    <?php if (empty($products)): ?>
        <p>Brak produktów spełniających kryteria.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="product-img">
                <img src="/images/<?= $product->obraz ?>" alt="<?= Html::encode($product->nazwa) ?>">
            </div>
            <div class="product-card-content">
                <h3><?= Html::encode($product->nazwa) ?></h3>
                <p class="category"><?= $product->kategoria ?></p>
                <p class="price"><?= $product->cenaFormatted ?></p>
                <div class="product-actions">
                    <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>" class="btn">Szczegóły</a>
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <a href="<?= Url::to(['cart/add', 'id' => $product->id]) ?>" class="btn">Do koszyka</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>