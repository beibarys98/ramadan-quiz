<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header>
        <?php
        NavBar::begin([
            'options' => [
                'class' => 'navbar navbar-expand navbar-dark bg-dark fixed-bottom',
            ],
        ]);

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav m-auto'],
            'encodeLabels' => false,   // IMPORTANT
            'items' => [
                [
                    'label' => '<i class="fa-solid fa-book"></i>',
                    'url' => ['/site/journal']
                ],
                [
                    'label' => '<i class="fa-solid fa-house mx-5"></i>',
                    'url' => ['/site/index']
                ],
                [
                    'label' => '<i class="fa-solid fa-trophy"></i>',
                    'url' => ['/site/ranking']
                ],
            ],
        ]);

        NavBar::end();
        ?>
    </header>

    <main role="main" class="flex-shrink-0">
        <div class="container">
            <?= Breadcrumbs::widget([
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ]) ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </main>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage();
