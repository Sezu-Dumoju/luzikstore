<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Rejestracja';
?>

<div class="auth-box">
    <h2>Rejestracja</h2>
    <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'imie')->textInput(['placeholder' => 'Imię']) ?>
        <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Email']) ?>
        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Hasło (min. 6 znaków)']) ?>
        <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Powtórz hasło']) ?>
        <button type="submit" class="btn">Zarejestruj się</button>
    <?php ActiveForm::end(); ?>
    <p>Masz już konto? <a href="<?= \yii\helpers\Url::to(['site/login']) ?>">Zaloguj się</a></p>
</div>