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
            <?php if (!$visitorAnswer): ?>

                <!-- SHOW FORM -->
                <?= \yii\helpers\Html::beginForm('', 'post', ['class' => 'mt-3']) ?>

                <?= \yii\helpers\Html::hiddenInput('question_id', $question->id) ?>

                <div class="input-group">
                    <?= \yii\helpers\Html::textInput('answer', '', [
                        'class' => 'form-control',
                        'placeholder' => 'Жауабыңыз',
                        'required' => true
                    ]) ?>
                    <button class="btn btn-outline-primary" type="submit">
                        Жауап беру
                    </button>
                </div>

                <?= \yii\helpers\Html::endForm() ?>

            <?php else: ?>

                <!-- SHOW RESULTS -->
                <div class="alert alert-success mt-3 text-center py-1">
                    <?= $question->answer ?>
                </div>

                <div class="alert alert-primary text-center py-1">
                    <?= $visitorAnswer->answer ?>
                </div>

                <div class="card text-center" style="max-height: 8em; overflow-y: auto;">
                    Басқа қатысушылар жауаптары:
                    <hr class="m-0">
                    <?php foreach ($otherAnswers as $ans): ?>
                        <?= $ans->answer ?>
                        <br>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>