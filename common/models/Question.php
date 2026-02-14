<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "question".
 *
 * @property int $id
 * @property string $question
 * @property string $answer
 * @property string $created_at
 *
 * @property VisitorAnswer[] $visitorAnswers
 */
class Question extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'question';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question', 'answer'], 'required'],
            [['created_at'], 'safe'],
            [['question', 'answer'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'question' => 'Question',
            'answer' => 'Answer',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[VisitorAnswers]].
     *
     * @return \yii\db\ActiveQuery|\common\models\query\VisitorAnswerQuery
     */
    public function getVisitorAnswers()
    {
        return $this->hasMany(VisitorAnswer::class, ['question_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\query\QuestionQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\QuestionQuery(get_called_class());
    }

}
