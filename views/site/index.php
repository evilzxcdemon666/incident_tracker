<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\IncidentsSearch;

/** @var yii\web\View $this */

if (Yii::$app->user->isGuest) {
    return Yii::$app->response->redirect(['site/login']);
}

$searchModel  = new IncidentsSearch();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$incidents    = $dataProvider->getModels();

$statusMap = [
    'Новый'    => 'bg-info',
    'В работе' => 'bg-warning text-dark',
    'Закрыт'   => 'bg-secondary',
];
$priorityMap = [
    'Низкий'  => 'bg-success',
    'Средний' => 'bg-warning text-dark',
    'Высокий' => 'bg-danger',
];
?>

<div class="site-index">

    <h1 class="h3 mb-4 ">Мои инциденты</h2>

    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['site/index'],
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

    <?php if (empty($incidents)): ?>
        <p>У вас пока нет инцидентов.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col"><?= $dataProvider->sort->link('title', ['label' => 'Инцидент']) ?></th>
                        <th scope="col"><?= $dataProvider->sort->link('created_at', ['label' => 'Создан']) ?></th>
                        <th scope="col"><?= $dataProvider->sort->link('priority', ['label' => 'Приоритет']) ?></th>
                        <th scope="col"><?= $dataProvider->sort->link('status', ['label' => 'Статус']) ?></th>
                        <th scope="col">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $i => $incident): ?>
                        <tr>
                            <th scope="row"><?= $i + 1 + $dataProvider->pagination->offset ?></th>
                            <td><?= Html::encode($incident->title) ?></td>
                            <td><?= Yii::$app->formatter->asDatetime($incident->created_at, 'php:d.m.Y H:i') ?></td>
                            <td><span class="badge <?= $priorityMap[$incident->priority] ?? 'bg-secondary' ?>"><?= Html::encode($incident->priority) ?></span></td>
                            <td><span class="badge <?= $statusMap[$incident->status] ?? 'bg-secondary' ?>"><?= Html::encode($incident->status) ?></span></td>
                            <td class="text-nowrap">
                                <?= Html::a('Просмотр', ['incident/view', 'id' => $incident->id], ['class' => 'btn btn-sm btn-outline-primary me-1']) ?>
                                <?= Html::a('Редактировать', ['incident/update', 'id' => $incident->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= \yii\widgets\LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    <?php endif; ?>

    <div class="mt-3">
        <?= Html::a('Создать инцидент', ['incident/create'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>