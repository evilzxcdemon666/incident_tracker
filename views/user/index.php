<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';

$roleLabels = [
    0 => ['label' => 'Сотрудник',        'class' => 'bg-secondary'],
    1 => ['label' => 'Администратор',    'class' => 'bg-success'],
    2 => ['label' => 'Ожидает подтверждения', 'class' => 'bg-warning text-dark'],
];
?>
<div class="user-index">
    <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'name',
                    'email',
                    [
                        'attribute' => 'role',
                        'label' => 'Роль',
                        'format' => 'raw',
                        'value' => function ($m) use ($roleLabels) {
                            $r = $roleLabels[$m->role] ?? ['label' => 'Неизвестно', 'class' => 'bg-secondary'];
                            return "<span class=\"badge {$r['class']}\">{$r['label']}</span>";
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Действия',
                        'template' => '{approve} {demote}',
                        'buttons' => [
                            'approve' => function ($url, $m) {
                                if ((int) $m->role === 2) {
                                    return Html::a('Подтвердить', ['approve', 'id' => $m->id], [
                                        'class' => 'btn btn-sm btn-success',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Подтвердить права администратора?',
                                    ]);
                                }
                                return '';
                            },
                            'demote' => function ($url, $m) {
                                if ((int) $m->role === 1) {
                                    return Html::a('Понизить', ['demote', 'id' => $m->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Понизить пользователя до сотрудника?',
                                    ]);
                                }
                                return '';
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>