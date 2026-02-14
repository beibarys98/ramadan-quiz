<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\search\VisitorAnswerSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Visitor Answers';
?>
<div class="visitor-answer-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager'
        ],
        'columns' => [
            [
                'attribute' => 'question.answer',
                'label' => 'Correct answer',
            ],
            [
                'attribute' => 'answer',
                'enableSorting' => false,
                'label' => 'Visitor answer',
            ],
            [
                'label' => 'Result',
                'format' => 'raw',
                'value' => function ($model) {

                    // default: both buttons active
                    $correctClass = 'btn btn-success';
                    $wrongClass = 'btn btn-danger';

                    if ($model->is_correct === 1) {
                        // correct pressed → disable wrong
                        $correctClass .= ' disabled';
                        $wrongClass .= ' active';
                    } elseif ($model->is_correct === 0) {
                        // wrong pressed → disable correct
                        $wrongClass .= ' disabled';
                        $correctClass .= ' active';
                    }

                    return
                        Html::a(
                            '<i class="fa-regular fa-circle-xmark"></i>',
                            ['visitor-answer/set-correct', 'id' => $model->id, 'value' => 0],
                            ['class' => $wrongClass, 'data-method' => 'post']
                        )
                        . ' ' .
                        Html::a(
                            '<i class="fa-regular fa-circle-check"></i>',
                            ['visitor-answer/set-correct', 'id' => $model->id, 'value' => 1],
                            ['class' => $correctClass, 'data-method' => 'post']
                        );
                }
            ],

        ],
    ]); ?>


</div>