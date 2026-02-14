<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\Visitor]].
 *
 * @see \common\models\Visitor
 */
class VisitorQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \common\models\Visitor[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\Visitor|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
