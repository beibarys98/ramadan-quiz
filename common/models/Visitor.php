<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "visitor".
 *
 * @property int $id
 * @property string $uid
 *
 * @property VisitorAnswer[] $visitorAnswers
 */
class Visitor extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visitor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['uid'], 'required'],
            [['uid'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'uid' => 'Uid',
        ];
    }

    /**
     * Gets query for [[VisitorAnswers]].
     *
     * @return \yii\db\ActiveQuery|\common\models\query\VisitorAnswerQuery
     */
    public function getVisitorAnswers()
    {
        return $this->hasMany(VisitorAnswer::class, ['visitor_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\query\VisitorQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\VisitorQuery(get_called_class());
    }

}
