<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\IncidentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Инциденты';

$statusMap = [
    'Новый'    => ['label' => 'Новый',    'class' => 'bg-info'],
    'В работе' => ['label' => 'В работе', 'class' => 'bg-warning'],
    'Закрыт'   => ['label' => 'Закрыт',   'class' => 'bg-secondary'],
];
$priorityMap = [
    'Низкий'  => ['label' => 'Низкий',  'class' => 'bg-success'],
    'Средний' => ['label' => 'Средний', 'class' => 'bg-warning'],
    'Высокий' => ['label' => 'Высокий', 'class' => 'bg-danger'],
];
?>
<div class="incidents-index">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('+ Создать', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>

    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
        'options' => ['class' => 'row g-2 mb-3'],
    ]); ?>

    <div class="col-md-4">
        <?= $form->field($searchModel, 'search_text')->textInput([
            'placeholder' => 'Поиск по заголовку или описанию',
            'class'       => 'form-control form-control-sm',
        ])->label(false) ?>
    </div>

    <div class="col-md-2">
        <?= $form->field($searchModel, 'status')->dropDownList(
            ['Новый' => 'Новый', 'В работе' => 'В работе', 'Закрыт' => 'Закрыт'],
            ['prompt' => 'Статус', 'class' => 'form-select form-select-sm']
        )->label(false) ?>
    </div>

    <div class="col-md-2">
        <?= $form->field($searchModel, 'priority')->dropDownList(
            ['Низкий' => 'Низкий', 'Средний' => 'Средний', 'Высокий' => 'Высокий'],
            ['prompt' => 'Приоритет', 'class' => 'form-select form-select-sm']
        )->label(false) ?>
    </div>

    <div class="col-md-2">
        <?= $form->field($searchModel, 'created_at')->input('date', [
            'class' => 'form-control form-control-sm',
        ])->label(false) ?>
    </div>

    <div class="col-md-2">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-sm btn-primary w-100']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php Pjax::begin(); ?>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel'  => null,
                'options'      => ['class' => 'table-responsive'],
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'summaryOptions' => ['class' => 'd-none'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'user_id',
                        'label'     => 'Пользователь',
                        'value'     => function ($model) {
                            return $model->user ? $model->user->name : 'Неизвестно';
                        },
                    ],
                    [
                        'attribute' => 'title',
                        'label'     => 'Заголовок',
                        'format'    => 'raw',
                        'value'     => fn($m) => Html::a(Html::encode($m->title), ['view', 'id' => $m->id], ['class' => 'text-decoration-none']),
                    ],

                    [
                        'attribute' => 'status',
                        'label'     => 'Статус',
                        'format'    => 'raw',
                        'value'     => function ($m) use ($statusMap) {
                            $s = $statusMap[$m->status] ?? ['label' => $m->status, 'class' => 'bg-secondary'];
                            return "<span class=\"badge {$s['class']}\">{$s['label']}</span>";
                        },
                    ],
                    [
                        'attribute' => 'priority',
                        'label'     => 'Приоритет',
                        'format'    => 'raw',
                        'value'     => function ($m) use ($priorityMap) {
                            $p = $priorityMap[$m->priority] ?? ['label' => $m->priority, 'class' => 'bg-secondary'];
                            return "<span class=\"badge {$p['class']}\">{$p['label']}</span>";
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'label'     => 'Создан',
                        'format'    => ['datetime', 'php:d.m.Y H:i'],
                    ],

                    [
                        'attribute' => 'updated_at',
                        'label'     => 'Обновлён',
                        'format'    => ['datetime', 'php:d.m.Y H:i'],
                    ],

                    [
                        'class'      => 'yii\grid\ActionColumn',
                        'header'     => 'Действия',
                        'contentOptions' => ['class' => 'text-nowrap'],
                        'template'   => '{view} {update} {delete}',
                        'buttons'    => [
                            'view'   => fn($url, $m) => Html::a('Просмотр', $url, ['class' => 'btn btn-sm btn-outline-secondary me-1', 'title' => 'Просмотр']),
                            'update' => fn($url, $m) => Html::a('Изменить', $url, ['class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'Редактировать']),
                            'delete' => fn($url, $m) => Html::a('Удалить', $url, [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'title' => 'Удалить',
                                'data-confirm' => 'Удалить инцидент?',
                                'data-method'  => 'post',
                            ]),
                        ],
                    ]
                ],
            ]); ?>

            <?php Pjax::end(); ?>
        </div>
    </div>
</div>