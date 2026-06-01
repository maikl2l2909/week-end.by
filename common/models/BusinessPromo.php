<?php

namespace common\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use trntv\filekit\behaviors\UploadBehavior;

/**
 * This is the model class for table "business_promo".
 *
 * @property integer $id
 * @property integer $category_id
 * @property integer $business_object_id
 * @property string $title
 * @property string $text
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 *
 * @property Category $category
 * @property BusinessPromoPhoto[] $businessPromoPhotos
 */
class BusinessPromo extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    public $photos;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'business_promo';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
            BlameableBehavior::className(),
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'photos',
                'multiple' => true,
                'uploadRelation' => 'businessPromoPhotos',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['category_id', 'business_object_id', 'title', 'status'], 'required'],
            [['category_id', 'business_object_id', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'order'], 'integer'],
            [['text'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['photos'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'category_id' => Yii::t('common','Category ID'),
            'business_object_id' => Yii::t('common','Business Object ID'),
            'title' => Yii::t('common','Title'),
            'text' => Yii::t('common','Text'),
            'status' => Yii::t('common','Status'),
            'created_at' => Yii::t('common','Created At'),
            'updated_at' => Yii::t('common','Updated At'),
            'created_by' => Yii::t('common','Created By'),
            'updated_by' => Yii::t('common','Updated By'),
            'photos' => Yii::t('common','Photos'),
            'order' => Yii::t('common','Order'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessPromoPhotos()
    {
        return $this->hasMany(BusinessPromoPhoto::className(), ['business_promo_id' => 'id'])->orderBy(['order' => SORT_ASC]);
    }
}
