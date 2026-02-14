<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\VisitorAnswer $model */

$this->title = 'Create Visitor Answer';
$this->params['breadcrumbs'][] = ['label' => 'Visitor Answers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="visitor-answer-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
