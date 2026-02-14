<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\VisitorAnswer $model */

$this->title = 'Update Visitor Answer: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Visitor Answers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="visitor-answer-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
