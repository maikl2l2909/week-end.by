<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

class Amenity extends ActiveRecord
{
    const INACTIVE = 0;
    const ACTIVE = 1;
    
    public static function tableName()
    {
        return '{{%amenities}}';
    }
    
    public function behaviors()
    {
        return [
            BlameableBehavior::class,
            TimestampBehavior::class,
        ];
    }
    
    public function rules()
    {
        return [
            [['category_id', 'name'], 'required'],
            [['category_id', 'active', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name','label'], 'string', 'max' => 255],
            [['name'], 'trim'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id'          => Yii::t('common', 'ID'),
            'category_id' => Yii::t('common', 'Business Type'),
            'name'        => Yii::t('common', 'Name'),
            'active'      => Yii::t('common', 'Active'),
            'created_at'  => Yii::t('common', 'Created At'),
            'updated_at'  => Yii::t('common', 'Updated At'),
            'created_by'  => Yii::t('common', 'Created By'),
            'updated_by'  => Yii::t('common', 'Updated By'),
            'label'       => Yii::t('common', 'Label'),
        ];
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
    public static function getAmenityList($category_id)
    {
        return Amenity::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->where(['category_id' => $category_id])
            ->column();
    }
}
