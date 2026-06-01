<?php

namespace common\models\query;

use common\models\Category;
use yii\db\ActiveQuery;

/**
 * This is the ActiveQuery class for [[\common\models\Category]].
 *
 * @see \common\models\Category
 */

class CategoryQuery extends ActiveQuery
{
    public function hasNoChildren()
    {
        $categoryParentId = Category::find()->select('parent_id')->distinct()->where(['IS NOT', 'parent_id', NULL ])->indexBy('parent_id')->column();

        return $this->where(['NOT IN', 'id', array_keys($categoryParentId)])->andWhere(['status' => STATUS_ACTIVE])->orderBy('name');
    }

}
