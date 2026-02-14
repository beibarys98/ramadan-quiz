<?php

/** @var yii\web\View $this */

$this->title = 'Ramadan Quiz';
?>
<div class="site-index">
    <?php foreach ($questions as $question): ?>
        <?php
        $visitorAnswer = \common\models\VisitorAnswer::find()
            ->andWhere([
                'visitor_id' => $visitor->id,
                'question_id' => $question->id
            ])
            ->one();

        $otherAnswers = \common\models\VisitorAnswer::find()
            ->andWhere(['question_id' => $question->id])
            ->andWhere(['!=', 'visitor_id', $visitor->id])
            ->all();
        ?>

        <div class="card p-3 mb-3 shadow">
            <div class="card px-3 py-1 text-center">
                <?= $question->question ?>
            </div>
            <!-- SHOW RESULTS -->
            <div class="alert alert-success mt-3 text-center py-1">
                <?= $question->answer ?>
            </div>

            <div class="alert alert-primary text-center py-1">
                <?= $visitorAnswer ? $visitorAnswer->answer : '<br>' ?>
            </div>

            <div class="card text-center" style="max-height: 8em; overflow-y: auto;">
                Басқа қатысушылар жауаптары:
                <hr class="m-0">
                <?php foreach ($otherAnswers as $ans): ?>
                    <?= $ans->answer ?>
                    <br>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>