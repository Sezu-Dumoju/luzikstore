<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> | LuzikStore.pl</title>
    <link rel="stylesheet" href="<?= \yii\helpers\Url::base(true) ?>/css/style.css">
    <link rel="stylesheet" href="<?= Url::base(true) ?>/css/style.css">
</head>
<body>
<nav>
    <div class="nav-container">
        <a href="<?= Url::to(['site/index']) ?>" class="logo">LuzikStore.pl</a>
        <div class="nav-links">
            <a href="<?= Url::to(['site/index']) ?>">Strona główna</a>
            <a href="<?= Url::to(['product/index']) ?>">Produkty</a>
            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['cart/index']) ?>"><i class="fas fa-shopping-cart"></i> Koszyk</a>
                <?= Html::beginForm(['site/logout'], 'post') ?>
                    <?= Html::submitButton('Wyloguj', ['class' => 'btn-nav']) ?>
                <?= Html::endForm() ?>
                <span class="user">Cześć, <?= Html::encode(Yii::$app->user->identity->imie) ?>!</span>
            <?php else: ?>
                <a href="<?= Url::to(['site/login']) ?>">Zaloguj</a>
                <a href="<?= Url::to(['site/register']) ?>">Rejestracja</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert success"><?= Yii::$app->session->getFlash('success') ?></div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer>
    <p>© 2024 LuzikStore.pl — Wszystko na luzie! 😊</p>
</footer>
</body>
</html>