<?php

use yii\helpers\Html;
use app\models\Incidents;

/** @var yii\web\View $this */

if (Yii::$app->user->isGuest) {
    return Yii::$app->response->redirect(['site/login']);
}

$incidents = Incidents::find()
    ->where(['user_id' => Yii::$app->user->id])
    ->orderBy(['created_at' => SORT_DESC])
    ->all();
?>

<div class="site-index">

    <h2>Мои инциденты</h2>

    <?php if (empty($incidents)): ?>
        <p>У вас пока нет инцидентов.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Инцидент</th>
                    <th scope="col">Создан</th>
                    <th scope="col">Приоритет</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incidents as $i => $incident): ?>
                    <tr>
                        <th scope="row"><?= $i + 1 ?></th>
                        <td><?= Html::encode($incident->title) ?></td>
                        <td><?= Yii::$app->formatter->asDatetime($incident->created_at, 'php:d.m.Y H:i') ?></td>
                        <td><?= Html::encode($incident->priority) ?></td>
                        <td><?= Html::encode($incident->status) ?></td>
                        <td>
                            <?= Html::a('Просмотр', ['incident/view', 'id' => $incident->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= Html::a('Редактировать', ['incident/update', 'id' => $incident->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?= Html::a('Создать инцидент', ['incident/create'], ['class' => 'btn btn-primary']) ?>
</div>