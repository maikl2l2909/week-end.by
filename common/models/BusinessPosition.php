<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "business_position".
 *
 * @property int $id
 * @property int $city_id
 * @property int $category_id
 * @property int $subcategory_id
 * @property int $business_id
 * @property int $type
 * @property string $price
 * @property string $next_price
 * @property int $unique
 * @property int $count_free_adverts
 *
 * @property Business $business
 * @property Category $category
 * @property City $city
 */
class BusinessPosition extends \yii\db\ActiveRecord
{
    static $PAID = 1; // платные
    static $FREE = 0; // бесплатные

    public $businessAddress;
    public $businessObjectId;
    public $businessOwnerName;
    
    /** @var int */
    public $totalClicks;
    
    /** @var float */
    public $costClicks;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'business_position';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['city_id', 'category_id', 'unique'], 'required'],
            [['city_id', 'category_id', 'subcategory_id', 'business_id', 'type', 'unique', 'count_free_adverts'], 'integer'],
            [['price', 'next_price'], 'number'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'category_id' => Yii::t('common', 'Category'),
            'subcategory_id' => Yii::t('common', 'Subcategory'),
            'business_id' => Yii::t('common', 'Business ID'),
            'type' => Yii::t('common', 'Type'),
            'price' => Yii::t('common', 'Price'),
            'next_price' => Yii::t('common', 'Next Price'),
            'unique' => Yii::t('common', 'Unique'),
            'count_free_adverts' => Yii::t('common', 'Count Free Adverts'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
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
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    /**
     * @return BusinessPosition []
     * @param $cityModel City
     * @param $category Category
     */
    public static function getUniquePositions(City $cityModel,Category $category)
    {
        $positions = BusinessPosition::find()
            ->addSelect('business_position.*, ' . $category->name_eng . '.address AS businessAddress, ' . $category->name_eng . '.id AS ' . $category->name_eng . '_id, business.business_object_id AS businessObjectId')
            ->joinWith('business')
            ->joinWith(['business.businessPhotos'])
            ->joinWith('business.businessPhones')
            ->joinWith('business.client')
            ->leftJoin($category->name_eng, $category->name_eng . '.business_id = business.id')
            ->where(['business_position.city_id' => $cityModel->id, 'business_position.category_id' => $category->id])
            ->andWhere(['unique' => 1])
            ->groupBy(['id', $category->name_eng . '_id'])
            ->orderBy('type')
            ->all();

        return $positions;
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPositionStatistic()
    {
        return $this->hasMany(\common\models\PositionStatistic::class, [
            'city_id' => 'city_id',
            'position_type' => 'type',
            'category_id' => 'category_id',
        ]);
    }
}
