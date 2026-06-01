<?php

namespace common\models;

class PositionStatistic extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%position_statistic}}';
    }
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'city_id', 'category_id', 'position_type'], 'required'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['city_id', 'category_id', 'subcategory_id', 'position_type', 'clicks'], 'integer'],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(\common\models\Category::class, ['id' => 'category_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(\common\models\City::class, ['id' => 'city_id']);
    }
}
