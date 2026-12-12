<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Incidents $model */

$this->title = 'Создать инцидент';

?>
<div class="incidents-form">

    <div class="card shadow-sm">
        <div class="card-body">

            <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>

                <div class="col-12">
                    <?= $form->field($model, 'title')
                        ->textInput([
                            'maxlength'   => true,
                            'placeholder' => 'Название инцидента',
                        ])
                        ->label('Название инцидента', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-12">
                    <?= $form->field($model, 'description')
                        ->textarea([
                            'rows'        => 5,
                            'placeholder' => 'Описание проблемы',
                        ])
                        ->label('Описание', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'priority')
                        ->dropDownList(
                            [
                                'Низкий'  => 'Низкий',
                                'Средний' => 'Средний',
                                'Высокий' => 'Высокий',
                            ],
                            [
                                'prompt' => 'Выберите приоритет…',
                                'class'  => 'form-select',
                            ]
                        )
                        ->label('Приоритет', ['class' => 'form-label fw-semibold']) ?>
                </div>

                <div class="col-12 mt-3">
                    <?= Html::submitButton('Создать', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Отмена', ['site/index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
                </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>