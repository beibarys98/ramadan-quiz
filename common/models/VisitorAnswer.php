<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "visitor_answer".
 *
 * @property int $id
 * @property int $visitor_id
 * @property int $question_id
 * @property string|null $answer
 * @property string $created_at
 *
 * @property Question $question
 * @property Visitor $visitor
 */
class VisitorAnswer extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visitor_answer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['answer'], 'default', 'value' => null],
            [['visitor_id', 'question_id'], 'required'],
            [['visitor_id', 'question_id'], 'integer'],
            [['created_at'], 'safe'],
            [['answer'], 'string', 'max' => 255],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => Question::class, 'targetAttribute' => ['question_id' => 'id']],
            [['visitor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Visitor::class, 'targetAttribute' => ['visitor_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'visitor_id' => 'Visitor ID',
            'question_id' => 'Question ID',
            'answer' => 'Answer',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Question]].
     *
     * @return \yii\db\ActiveQuery|\common\models\query\QuestionQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Question::class, ['id' => 'question_id']);
    }

    /**
     * Gets query for [[Visitor]].
     *
     * @return \yii\db\ActiveQuery|\common\models\query\VisitorQuery
     */
    public function getVisitor()
    {
        return $this->hasOne(Visitor::class, ['id' => 'visitor_id']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\query\VisitorAnswerQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\VisitorAnswerQuery(get_called_class());
    }

}
