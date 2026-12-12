<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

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
<div class="incidents-index ">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('+ Создать', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm ">
        <div class="card-body p-0">
            <?php Pjax::begin(); ?>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel'  => $searchModel, 
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'summaryOptions' => ['class' => 'd-none'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'user_id',
                        'label'     => 'Пользователь',
                        'filter'    => false,
                        'value'     => function ($model) {
                            return $model->user ? $model->user->name : 'Неизвестно';
                        },
                    ],

                    [
                        'attribute' => 'title',
                        'label'     => 'Заголовок',
                        'format'    => 'raw',
                        'value'     => fn($m) => Html::a(Html::encode($m->title), ['view', 'id' => $m->id], ['class' => 'text-decoration-none']),
                        'filterInputOptions' => [
                            'class'       => 'form-control form-control-sm',
                            'placeholder' => 'Поиск по заголовку...',
                        ],
                    ],

                    [
                        'attribute' => 'status',
                        'label'     => 'Статус',
                        'filter'    => array_map(fn($v) => $v['label'], $statusMap),
                        'format'    => 'raw',
                        'value'     => function ($m) use ($statusMap) {
                            $s = $statusMap[$m->status] ?? ['label' => $m->status, 'class' => 'bg-secondary'];
                            return "<span class=\"badge {$s['class']}\">{$s['label']}</span>";
                        },
                        'filterInputOptions' => ['class' => 'form-select form-select-sm'],
                    ],

                    [
                        'attribute' => 'priority',
                        'label'     => 'Приоритет',
                        'filter'    => array_map(fn($v) => $v['label'], $priorityMap),
                        'format'    => 'raw',
                        'value'     => function ($m) use ($priorityMap) {
                            $p = $priorityMap[$m->priority] ?? ['label' => $m->priority, 'class' => 'bg-secondary'];
                            return "<span class=\"badge {$p['class']}\">{$p['label']}</span>";
                        },
                        'filterInputOptions' => ['class' => 'form-select form-select-sm'],
                    ],

                    [
                        'attribute' => 'created_at',
                        'label'     => 'Создан',
                        'format'    => ['datetime', 'php:d.m.Y H:i'],
                        'filter'    => false,
                    ],

                    [
                        'attribute' => 'updated_at',
                        'label'     => 'Обновлён',
                        'format'    => ['datetime', 'php:d.m.Y H:i'],
                        'filter'    => false,
                    ],

                    [
                        'class'      => 'yii\grid\ActionColumn',
                        'header'     => 'Действия',
                        'headerOptions' => ['style' => 'width: 220px;'],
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
                    ],
                ],
            ]); ?>

            <?php Pjax::end(); ?>
        </div>
    </div>
</div>