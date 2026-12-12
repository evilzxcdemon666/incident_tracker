<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Incidents $model */

$this->title = 'Редактировать: ' . $model->title;

$isAdmin = Yii::$app->user->identity && (int)Yii::$app->user->identity->role === 1;

$statusMap = [
    'Новый'    => 'Новый',
    'В работе' => 'В работе',
    'Закрыт'   => 'Закрыт',
];
$priorityMap = [
    'Низкий'  => 'Низкий',
    'Средний' => 'Средний',
    'Высокий' => 'Высокий',
];
?>
<div class="incident-update">

    <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>

                <div class="col-12">
                    <?= $form->field($model, 'title')
                        ->textInput(['maxlength' => true])
                        ->label('Заголовок', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-12">
                    <?= $form->field($model, 'description')
                        ->textarea(['rows' => 5])
                        ->label('Описание', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'status')
                        ->dropDownList($statusMap, [
                            'prompt'   => 'Выберите статус…',
                            'disabled' => !$isAdmin,
                        ])
                        ->label('Статус', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'priority')
                        ->dropDownList($priorityMap, [
                            'prompt'   => 'Выберите приоритет…',
                            'disabled' => !$isAdmin,
                        ])
                        ->label('Приоритет', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-12">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Отмена', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary ms-2']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>