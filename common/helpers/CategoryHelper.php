<?php

namespace common\helpers;

class CategoryHelper
{
    public function getTableNameByCategoryId($categoryId)
    {
        $categories = (new \yii\db\Query)
            ->from('category')
            ->select(['name_eng', 'id'])
            ->indexBy('id')
            ->column()
        ;
        
        if (!isset($categories[$categoryId])) {
            throw new \yii\base\Exception('Business category id not found.');
        }
        
        return $categories[$categoryId];
    }
}
