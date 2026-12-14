<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\RegisterForm $model */

$this->title = 'Регистрация';

?>
<div class="site-register d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-sm" style="width: 100%; max-width: 460px;">
        <div class="card-body p-4">

            <h1 class="h3 mb-3 text-center"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted text-center mb-4">Создайте новый аккаунт</p>

            <?php $form = ActiveForm::begin([
                'id' => 'register-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label fw-semibold'],
                    'inputOptions' => ['class' => 'form-control'],
                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                ],
            ]); ?>

            <?= $form->field($model, 'name')->textInput([
                'autofocus'   => true,
                'placeholder' => 'Ваше имя',
            ])->label('Имя') ?>

            <?= $form->field($model, 'email')->textInput([
                'placeholder' => 'you@example.com',
            ])->label('Email') ?>

            <?= $form->field($model, 'password')->passwordInput([
                'placeholder' => '••••••••',
            ])->label('Пароль') ?>

            <?= $form->field($model, 'role')
                ->dropDownList([
                    '' => 'Выберите роль',
                    0  => 'Сотрудник',
                    1  => 'Администратор',
                ], [
                    'class' => 'form-select',
                    'options' => [
                        '' => ['disabled' => true, 'hidden' => true, 'selected' => true],
                    ],
                ])
                ->label('Роль', ['class' => 'form-label fw-semibold']) ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Зарегистрироваться', [
                    'class' => 'btn btn-primary',
                    'name'  => 'register-button',
                ]) ?>
            </div>
            <?php ActiveForm::end(); ?>

            <hr class="my-4">

            <p class="text-center mb-0">
                Уже есть аккаунт?
                <?= Html::a('Войти', ['site/login'], ['class' => 'text-decoration-none']) ?>
            </p>

        </div>
    </div>
</div>