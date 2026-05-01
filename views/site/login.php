<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Logowanie';
?>

<div class="auth-box">
    <h2>Logowanie</h2>
    <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Email']) ?>
        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Hasło']) ?>
        <?= $form->field($model, 'rememberMe')->checkbox() ?>
        <button type="submit" class="btn">Zaloguj</button>
    <?php ActiveForm::end(); ?>
    <p>Nie masz konta? <a href="<?= \yii\helpers\Url::to(['site/register']) ?>">Zarejestruj się</a></p>
</div>