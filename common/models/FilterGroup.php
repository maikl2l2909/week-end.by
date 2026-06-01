<?php

namespace common\models;

use Yii;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

use common\models\Category;

class FilterGroup extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'filter_group';
    }
    
    public function rules()
    {
        return [
            [['name', 'status', 'category_id'], 'required'],
            [['status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'category_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }
    
    public function behaviors()
    {
        return [
            BlameableBehavior::class,
            TimestampBehavior::class,
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id'          => 'ID',
            'name'        => 'Название',
            'status'      => 'Активно',
            'created_at'  => 'Создано',
            'updated_at'  => 'Обновлено',
            'created_by'  => 'Created By',
            'updated_by'  => 'Updated By',
            'category_id' => 'Категория',
        ];
    }
    
    public function getFilterLinks()
    {
        return $this->hasMany(FilterLinks::className(), ['group_id' => 'id']);
    }
    
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
    }
    
    public function getCategoryList()
    {
        return Category::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->column();
    }
}
