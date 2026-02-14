<?php
// Include Yii autoload and config
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
require __DIR__ . '/../config/bootstrap.php';

// Use web config to access DB and models
$config = require __DIR__ . '/../config/web.php';
$application = new yii\web\Application($config);

// Use your Visitor model
use common\models\Visitor;

// Reset daily score every day
Visitor::updateAll(['daily_score' => 0]);

// Reset weekly score on Monday
if (date('N') == 1) {
    Visitor::updateAll(['weekly_score' => 0]);
}

// Reset monthly score on first day of month
if (date('j') == 1) {
    Visitor::updateAll(['monthly_score' => 0]);
}

echo "Scores reset completed.\n";
