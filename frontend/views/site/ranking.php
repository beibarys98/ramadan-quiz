<?php

/** @var yii\web\View $this */
/** @var \yii\data\ActiveDataProvider $dailyDataProvider */
/** @var \yii\data\ActiveDataProvider $weeklyDataProvider */
/** @var \yii\data\ActiveDataProvider $monthlyDataProvider */
/** @var \common\models\Visitor $currentVisitor */

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Ramadan Quiz Ranking';
?>

<div class="site-index">

    <h5 class="text-center">Бүгінгі рейтинг</h5>
    <div class="card" style="max-height: 300px; overflow-y: auto;">
        <?= GridView::widget([
            'dataProvider' => $dailyDataProvider,
            'summary' => false,
            'showHeader' => false,
            'tableOptions' => [
                'class' => 'table table-sm table-hover table-striped mb-0'
            ],
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => 'Rank',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'uid',
                    'label' => 'Visitor',
                    'value' => function ($model) use ($currentVisitor) {
                        $uidShort = substr($model->uid, 0, 7);
                        return $uidShort;
                    },
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'daily_score',
                    'label' => 'Score',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
            ],
        ]); ?>
    </div>

    <h5 class="text-center mt-5">Апталық рейтинг</h5>
    <div class="card" style="max-height: 300px; overflow-y: auto;">
        <?= GridView::widget([
            'dataProvider' => $weeklyDataProvider,
            'summary' => false,
            'showHeader' => false,
            'tableOptions' => [
                'class' => 'table table-sm table-hover table-striped mb-0'
            ],
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => 'Rank',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'uid',
                    'label' => 'Visitor',
                    'value' => function ($model) use ($currentVisitor) {
                        return substr($model->uid, 0, 7);
                    },
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'weekly_score',
                    'label' => 'Score',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
            ],
        ]); ?>
    </div>

    <h5 class="text-center mt-5">Айлық рейтинг</h5>
    <div class="card" style="max-height: 300px; overflow-y: auto;">
        <?= GridView::widget([
            'dataProvider' => $monthlyDataProvider,
            'summary' => false,
            'showHeader' => false,
            'tableOptions' => [
                'class' => 'table table-sm table-hover table-striped mb-0'
            ],
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => 'Rank',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'uid',
                    'label' => 'Visitor',
                    'value' => function ($model) use ($currentVisitor) {
                        return substr($model->uid, 0, 7);
                    },
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
                [
                    'attribute' => 'monthly_score',
                    'label' => 'Score',
                    'contentOptions' => function ($model) use ($currentVisitor) {
                        return $model->id == $currentVisitor->id
                            ? ['style' => 'background-color: #dff0d8; font-weight:bold;']
                            : [];
                    }
                ],
            ],
        ]); ?>
    </div>

</div>