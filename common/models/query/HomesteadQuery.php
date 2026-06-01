<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[Homestead]].
 *
 * @see \common\models\Homestead
 */
class HomesteadQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\Homestead[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\Homestead|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
