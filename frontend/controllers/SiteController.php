<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use yii\web\Cookie;
use common\models\Visitor;
use common\models\VisitorAnswer;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        //save visitor cookie
        $requestCookies = Yii::$app->request->cookies;
        $responseCookies = Yii::$app->response->cookies;

        $visitor = null;

        if ($requestCookies->has('visitor_uid')) {
            $uid = $requestCookies->getValue('visitor_uid');
            $visitor = Visitor::find()->andWhere(['uid' => $uid])->one();
        }

        if (!$visitor) {
            $visitor = new Visitor();
            $visitor->uid = Yii::$app->security->generateRandomString(32);
            $visitor->save(false);

            $responseCookies->add(new Cookie([
                'name' => 'visitor_uid',
                'value' => $visitor->uid,
                'expire' => time() + (60 * 60 * 24 * 300), // 30 days
                'httpOnly' => true,
            ]));
        }

        // save answer
        $request = Yii::$app->request;
        if ($request->isPost) {

            $questionId = $request->post('question_id');
            $answer = $request->post('answer');

            if ($questionId && $answer && $visitor) {

                // prevent double answer
                $exists = VisitorAnswer::find()
                    ->andWhere([
                        'visitor_id' => $visitor->id,
                        'question_id' => $questionId
                    ])
                    ->exists();

                if (!$exists) {
                    $model = new VisitorAnswer();
                    $model->visitor_id = $visitor->id;
                    $model->question_id = $questionId;
                    $model->answer = $answer;
                    $model->save(false);
                }
            }

            return $this->refresh(); // reload page
        }

        //all questions that are created today
        $start = date('Y-m-d 00:00:00');
        $end   = date('Y-m-d 23:59:59');
        $questions = \common\models\Question::find()
            ->andWhere(['between', 'created_at', $start, $end])
            ->all();

        //return
        return $this->render('index', [
            'questions' => $questions,
            'visitor' => $visitor
        ]);
    }

    public function actionJournal()
    {
        $requestCookies = Yii::$app->request->cookies;

        $visitor = null;

        if ($requestCookies->has('visitor_uid')) {
            $uid = $requestCookies->getValue('visitor_uid');
            $visitor = Visitor::find()->andWhere(['uid' => $uid])->one();
        }

        $questions = \common\models\Question::find()
            ->andWhere(['<', 'created_at', date('Y-m-d 00:00:00')])
            ->all();

        //return
        return $this->render('journal', [
            'questions' => $questions,
            'visitor' => $visitor
        ]);
    }

    public function actionRanking()
    {
        $requestCookies = Yii::$app->request->cookies;

        $currentVisitor = null;
        if ($requestCookies->has('visitor_uid')) {
            $uid = $requestCookies->getValue('visitor_uid');
            $currentVisitor = \common\models\Visitor::find()
                ->andWhere(['uid' => $uid])
                ->one();
        }

        // Daily ranking
        $dailyQuery = \common\models\Visitor::find()
            ->orderBy(['daily_score' => SORT_DESC, 'id' => SORT_ASC]);
        $dailyDataProvider = new \yii\data\ActiveDataProvider([
            'query' => $dailyQuery,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        // Weekly ranking
        $weeklyQuery = \common\models\Visitor::find()
            ->orderBy(['weekly_score' => SORT_DESC, 'id' => SORT_ASC]);
        $weeklyDataProvider = new \yii\data\ActiveDataProvider([
            'query' => $weeklyQuery,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        // Monthly ranking
        $monthlyQuery = \common\models\Visitor::find()
            ->orderBy(['monthly_score' => SORT_DESC, 'id' => SORT_ASC]);
        $monthlyDataProvider = new \yii\data\ActiveDataProvider([
            'query' => $monthlyQuery,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('ranking', [
            'currentVisitor' => $currentVisitor,
            'dailyDataProvider' => $dailyDataProvider,
            'weeklyDataProvider' => $weeklyDataProvider,
            'monthlyDataProvider' => $monthlyDataProvider,
        ]);
    }
}
