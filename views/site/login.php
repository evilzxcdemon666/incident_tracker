<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

$this->title = 'Вход';
?>
<div class="site-login d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-sm" style="width: 100%; max-width: 420px;">
        <div class="card-body p-4">

            <h1 class="h3 mb-3 text-center"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted text-center mb-4">Войдите, чтобы продолжить</p>

            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label fw-semibold'],
                    'inputOptions' => ['class' => 'form-control'],
                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                ],
            ]); ?>

            <?= $form->field($model, 'email')->textInput([
                'autofocus'   => true,
                'placeholder' => 'Введите электронную почту',
            ])->label('Электронная почта') ?>

            <?= $form->field($model, 'password')->passwordInput([
                'placeholder' => '••••••••',
            ])->label('Пароль') ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Войти', [
                    'class' => 'btn btn-primary',
                    'name'  => 'login-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <hr class="my-4">

            <p class="text-center mb-0">
                Нет аккаунта?
                <?= Html::a('Зарегистрироваться', ['site/register'], ['class' => 'text-decoration-none']) ?>
            </p>

        </div>
    </div>
</div>