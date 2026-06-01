<?php

namespace common\models;

use backend\models\GoogleAdwordsCampaigns;
use backend\models\YandexDirectCampaigns;
use common\bootstrap\DirectSetup;
use Yii;
use trntv\filekit\behaviors\UploadBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use himiklab\sitemap\behaviors\SitemapBehavior;
use yii\helpers\Url;

/**
 * This is the model class for table "city".
 *
 * @property integer $id
 * @property string $slug
 * @property string $name
 * @property string $prepositional
 * @property integer $status
 * @property double $lat
 * @property double $lng
 * @property integer $zoom
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $active_places_count
 * @property integer $active_properties_count
 * @property integer $ads_per_page
 * @property string $average_price1
 * @property string $average_price2
 * @property string $average_price3
 * @property string $average_price4
 * @property string $recommended_price1
 * @property string $recommended_price2
 * @property string $recommended_price3
 * @property string $recommended_price4
 * @property string $h1_header
 * @property CityDistrict[] $cityDistricts
 * @property MetroStation[] $metroStations
 * @property Neighbourhood[] $neighbourhoods
 * @property Place[] $places
 * @property Property[] $properties
 * @property Stomatology[] $stomatologies
 * @property CityPhoto[] $cityPhotos
 * @property integer $order_sort
 */
class City extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    public $photos;

    public $countConversionsGoogle, $countConversionsYandex;
    public $averagePriceGoogle, $averagePriceYandex;
    public $averageCountPaidProperties;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'city';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'immutable' => true
            ],
            'sitemap' => [
                'class' => SitemapBehavior::className(),
                'scope' => function ($model) {
                    $model->select(['slug', 'updated_at'])
                        ->where(['status' => 1])
                        ->all();
                },
                'dataClosure' => function ($model) {
                    return [
                        'loc' => Url::to($model->slug, true),
                        'lastmod' => $model->updated_at,
                        'changefreq' => SitemapBehavior::CHANGEFREQ_DAILY,
                        //'priority' => 0.8
                    ];
                }
            ],
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'photos',
                'multiple' => true,
                'uploadRelation' => 'cityPhotos',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
        ];
    }

    public function afterFind()
    {
        if(isset(Yii::$app->controller->behaviorOffStatus) && Yii::$app->controller->behaviorOffStatus){
            $this->detachBehaviors();
        }
        parent::afterFind();
    }
            
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'prepositional'], 'required'],
            [['status', 'zoom', 'created_at', 'updated_at', 'active_places_count', 'active_properties_count',
                'ads_per_page', 'average_price1', 'average_price2', 'average_price3', 'average_price4', 'order_sort',
                'recommended_price1', 'recommended_price2', 'recommended_price3', 'recommended_price4'], 'integer'],
            [['lat', 'lng'], 'number'],
            [['slug', 'name', 'prepositional', 'h1_header'], 'string', 'max' => 255],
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
            'slug' => Yii::t('common', 'Slug'),
            'name' => Yii::t('common', 'Name'),
            'prepositional' => Yii::t('common', 'Prepositional'),
            'status' => Yii::t('common', 'Status'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
            'zoom' => Yii::t('common', 'Zoom'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'active_places_count' => Yii::t('common', 'Active Places Count'),
            'active_properties_count' => Yii::t('common', 'Active Properties Count'),
            'ads_per_page' => Yii::t('common', 'Ads Per Page'),
            'average_price1' => Yii::t('common', 'Средняя цена аренды 1-комн. кв.'),
            'average_price2' => Yii::t('common', 'Средняя цена аренды 2-комн. кв.'),
            'average_price3' => Yii::t('common', 'Средняя цена аренды 3-комн. кв.'),
            'average_price4' => Yii::t('common', 'Средняя цена аренды 4+ комн. кв.'),
            'recommended_price1' => Yii::t('common', 'Рекомендованная цена аренды 1-комн. кв.'),
            'recommended_price2' => Yii::t('common', 'Рекомендованная цена аренды 2-комн. кв.'),
            'recommended_price3' => Yii::t('common', 'Рекомендованная цена аренды 3-комн. кв.'),
            'recommended_price4' => Yii::t('common', 'Рекомендованная цена аренды 4+ комн. кв.'),
            'h1_header' => Yii::t('common', 'Header'),
            'order_sort' => 'Порядок'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGoogleAdwordsCampaigns()
    {
        return $this->hasMany(GoogleAdwordsCampaigns::class, ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActiveYandexDirectCampaigns()
    {
        return $this->hasMany(YandexDirectCampaigns::class, ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCityDistricts()
    {
        return $this->hasMany(CityDistrict::className(), ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetroStations()
    {
        return $this->hasMany(MetroStation::className(), ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNeighbourhoods()
    {
        return $this->hasMany(Neighbourhood::className(), ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlaces()
    {
        return $this->hasMany(Place::className(), ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProperties()
    {
        return $this->hasMany(Property::className(), ['city_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStomatologies()
    {
        return $this->hasMany(Stomatology::className(), ['city_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CityQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CityQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCityPhotos()
    {
        return $this->hasMany(CityPhoto::className(), ['city_id' => 'id'])->orderBy(['order' => SORT_ASC]);
    }

    public static function getCityList()
    {
        return self::find()
            ->select(['name', 'id'])
            ->where(['status' => STATUS_ACTIVE])
            ->indexBy('id')
            ->column()
            ;
    }
}
