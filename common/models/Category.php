<?php

namespace common\models;

use common\models\query\CategoryQuery;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property string $name
 * @property string|null $name_eng
 * @property int|null $status
 * @property int|null $parent_id
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property double $adCost
 * @property double $income
 *
 * @property BusinessPosition[] $businessPositions
 * @property BusinessPromo[] $businessPromos
 * @property Business[] $businesses
 * @property Category[] $categories
 * @property CategoryUser[] $categoryUsers
 * @property Category $parent
 * @property PositionStatistic[] $positionStatistics
 * @property StatisticsCityCategory[] $statisticsCityCategories
 * @property Zoom[] $zooms
 */
class Category extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    public $adCost;
    public $income;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * @return array statuses list
     */
    public static function statuses()
    {
        return [
            self::STATUS_INACTIVE => Yii::t('common', 'Inactive'),
            self::STATUS_ACTIVE => Yii::t('common', 'Active'),
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['status', 'parent_id', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name'], 'string', 'max' => 50],
            [['name_eng'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'name' => Yii::t('common', 'Name'),
            'name_eng' => Yii::t('common', 'Name Eng'),
            'status' => Yii::t('common', 'Status'),
            'parent_id' => Yii::t('common', 'Parent ID'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusinesses()
    {
        return $this->hasMany(Business::class, ['category_id' => 'id']);
    }

    public static function getCategoryList()
    {
        return self::find()
            ->select(['name', 'id'])
            ->where(['status' => STATUS_ACTIVE])
            ->indexBy('id')
            ->column();
    }

    public static function getСompletedActiveCategories()
    {
        return Yii::$app->db->createCommand('
            SELECT `id`, `name`, `name_eng`, `parent_id`
            FROM category as catOut
            WHERE NOT EXISTS(
                SELECT * FROM category as catIn WHERE catIn.parent_id = catOut.id
            ) AND `status` = 1')->queryAll();
    }

    public static function getCategoryIcons()
    {
        return [
            'property' => 'fa fa-bed',
            'place' => 'fas fa-utensils',
            'stomatology' => 'fa fa-plus-square',
            'homestead' => 'fa fa-home',
            'cafe' => 'fas fa-coffee',
            'longTermRental' => 'fa fa-building',
            'restorany' => 'fas fa-utensils',
            'hotel' => 'fa fa-h-square',
            'real-estate' => 'fa fa-building',
        ];
    }

    public static function find()
    {
        return new CategoryQuery(get_called_class());
    }
}
