<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Koszyk';
?>

<h1>Twój koszyk</h1>

<?php if (empty($items)): ?>
    <div class="empty-cart">
        <p>Koszyk jest pusty 🛒</p>
        <a href="<?= Url::to(['product/index']) ?>" class="btn">Przeglądaj produkty</a>
    </div>
<?php else: ?>
    <div class="cart-items">
        <?php foreach ($items as $item): ?>
        <div class="cart-item">
            <img src="/images/<?= $item->product->obraz ?>" alt="">
            <div class="cart-info">
                <h3><?= Html::encode($item->product->nazwa) ?></h3>
                <p><?= $item->product->cenaFormatted ?>/szt</p>
                <form method="GET" action="<?= Url::to(['cart/update', 'id' => $item->product_id]) ?>">
                    <input type="number" name="ilosc" value="<?= $item->ilosc ?>" min="0">
                    <button type="submit" class="btn">Zmień</button>
                </form>
            </div>
            <div class="cart-subtotal">
                <p><?= number_format($item->product->cena * $item->ilosc, 2, ',', ' ') ?> zł</p>
                <a href="<?= Url::to(['cart/remove', 'id' => $item->product_id]) ?>" class="btn delete">Usuń</a>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="cart-summary">
            <h3>Razem: <?= number_format($total, 2, ',', ' ') ?> zł</h3>
            <a href="<?= Url::to(['product/index']) ?>" class="btn">Kontynuuj zakupy</a>
            <button class="btn primary">Złóż zamówienie</button>
        </div>
    </div>
<?php endif; ?>