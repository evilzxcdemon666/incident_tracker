<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Incidents $model */

$this->title = Yii::t('app', 'Создание инцидента');

?>
<div class="incidents-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>


    



</div>
