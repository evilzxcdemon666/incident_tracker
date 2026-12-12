<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Comments;

/** @var yii\web\View $this */
/** @var app\models\Incidents $model */
/** @var app\models\Comments $commentModel */

$this->title = $model->title;

$isAdmin = Yii::$app->user->identity && (int)Yii::$app->user->identity->role === 1;
$canEdit = $isAdmin || (int)$model->user_id === (int)Yii::$app->user->id;

$authorName = $model->user ? $model->user->name : 'Пользователь #' . $model->user_id;
$created    = Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H:i');
$updated    = Yii::$app->formatter->asDatetime($model->updated_at, 'php:d.m.Y H:i');

$statusMap   = ['Новый' => 'Новый', 'В работе' => 'В работе', 'Закрыт' => 'Закрыт'];
$priorityMap = ['Низкий' => 'Низкий', 'Средний' => 'Средний', 'Высокий' => 'Высокий'];



$commentModel = $commentModel ?? new Comments();
?>
<div class="incidents-view">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0"><?= Html::encode($model->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a(
                '← К списку',
                $isAdmin ? ['incident/index'] : ['site/index'],
                ['class' => 'btn btn-outline-secondary btn-sm']
            ) ?>


        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="text-muted small mb-3">
                        <?= Html::encode($authorName) ?> • <?= Html::encode($created) ?>
                        <?php if ($model->updated_at): ?>
                            <span class="ms-2">(обновлён: <?= Html::encode($updated) ?>)</span>
                        <?php endif; ?>
                    </div>

                    <p class="mb-4" style="white-space: pre-line;"><?= Html::encode($model->description) ?></p>

                    <hr>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Статус</label>
                            <div><?= Html::encode($model->status) ?></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Приоритет</label>
                            <div><?= Html::encode($model->priority) ?></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">Комментарии</div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <?php if (!$model->comments): ?>
                        <p class="text-muted small mb-0">Пока нет комментариев.</p>
                    <?php else: ?>
                        <?php foreach ($model->comments as $comment): ?>
                            <div class="mb-3 pb-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center small">
                                    <span class="fw-semibold">
                                        <?= Html::encode(
                                            $comment->user
                                                ? $comment->user->name
                                                : 'Пользователь #' . $comment->user_id
                                        ) ?>
                                    </span>
                                    <span class="text-muted">
                                        <?= Yii::$app->formatter->asDatetime($comment->created_at, 'php:d.m.Y H:i') ?>
                                    </span>
                                </div>
                                <div class="mt-1" style="white-space: pre-line;">
                                    <?= Html::encode($comment->comment) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-white fw-semibold">Новый комментарий</div>
                <div class="card-body">
                    <?php $commentForm = ActiveForm::begin([
                        'action'  => ['comment/create', 'incident_id' => $model->id],
                        'options' => ['class' => 'row g-3'],
                    ]); ?>

                    <div class="col-12">
                        <?= $commentForm->field($commentModel, 'comment')
                            ->textarea(['rows' => 3, 'placeholder' => 'Напишите комментарий…'])
                            ->label(false) ?>
                    </div>

                    <div class="col-12">
                        <?= Html::submitButton('Добавить', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

        </div>
    </div>
</div>