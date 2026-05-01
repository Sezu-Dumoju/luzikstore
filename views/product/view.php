<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = $product->nazwa;
?>

<div class="product-detail">
    <div class="product-img-large">
        <img src="/images/<?= $product->obraz ?>" alt="<?= Html::encode($product->nazwa) ?>">
    </div>
    <div class="product-info">
        <h1><?= Html::encode($product->nazwa) ?></h1>
        <p class="category">Kategoria: <?= $product->kategoria ?></p>
        <p class="description"><?= Html::encode($product->opis) ?></p>
        <p class="price-big"><?= $product->cenaFormatted ?></p>

        <?php if (!Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['cart/add', 'id' => $product->id]) ?>" class="btn btn-big">
                <i class="fas fa-cart-plus"></i> Dodaj do koszyka
            </a>
        <?php else: ?>
            <a href="<?= Url::to(['site/login']) ?>" class="btn">Zaloguj się aby kupić</a>
        <?php endif; ?>

        <a href="<?= Url::to(['product/index']) ?>" class="btn btn-secondary">← Wróć do katalogu</a>
    </div>
</div>