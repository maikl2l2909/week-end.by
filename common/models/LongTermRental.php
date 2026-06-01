<?php

namespace common\models;

use himiklab\sitemap\behaviors\SitemapBehavior;
use voskobovich\linker\LinkerBehavior;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "long_term_rental".
 *
 * @property int $id
 * @property string|null $slug
 * @property int|null $business_id
 * @property string $address
 * @property int $rooms
 * @property int $price
 * @property string|null $description
 * @property int $city_district_id
 * @property int|null $neighbourhood_id
 * @property int|null $street_id
 * @property int|null $house_number
 * @property int|null $advance_payment_period Срок предоплаты в месяцах
 * @property int|null $room_area Общая площадь помещения в метрах
 * @property double $lat
 * @property double $lng
 *
 * @property Business $business
 * @property City $city
 * @property CityDistrict $cityDistrict
 * @property Street $street
 * @property MetroStation subwayStations
 */
class LongTermRental extends \yii\db\ActiveRecord
{
    const BUSINESS_CATEGORY = 7;

    const STATUSES = [
        STATUS_DELETED => 'Удален',
        STATUS_ACTIVE => 'Активен',
        STATUS_INACTIVE => 'Не активен'
    ];

    public $city_id, $client_id;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'long_term_rental';
    }

    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::className(),
                'attribute' => ['street.name', 'house_number'],
                'ensureUnique' => true,
                'immutable' => true
            ],
            'sitemap' => [
                'class' => SitemapBehavior::className(),
                'scope' => function ($model) {
                    $model->select(['longtermrental.slug', 'longtermrental.updated_at', 'business.city_id', 'longtermrental.business_id'])
                        ->andWhere(['business.status' => 1])
                        ->joinWith('business.city')
                        ->all();
                },
                'dataClosure' => function ($model) {
                    if (isset($model->business->city->slug)) {
                        return [
                            'loc' => $model->business->city->slug . '/long-term-rental/' . $model->slug,
                            'lastmod' => $model->busienss->updated_at,
                            'changefreq' => SitemapBehavior::CHANGEFREQ_DAILY,
                        ];
                    } else {
                        return '';
                    }
                }
            ],
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!isset($this->business)) {
            $modelBusiness = new Business();
            $modelBusiness->client_id = \Yii::$app->user->identity->client->id;
            $modelBusiness->status = STATUS_ACTIVE;

            $post = Yii::$app->request->post();

            $modelBusiness->load($post);
            $modelBusiness->category_id = Business::CATEGORY_LONG_TERM_RENTAL;
            $modelBusiness->business_object_id = $this->id;
            $modelBusiness->save();

            if (!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => Business::CATEGORY_LONG_TERM_RENTAL])->one()) {
                $categoryUser = new CategoryUser();
                $categoryUser->user_id = Yii::$app->user->id;
                $categoryUser->category_id = Business::CATEGORY_LONG_TERM_RENTAL;
                $categoryUser->save();
            }

            $this->updateAttributes(['business_id' => $modelBusiness->id]);
        }

        if (isset($modelBusiness)) {
            $tempModel = $modelBusiness;
        } else {
            $tempModel = $this->business;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['business_id', 'rooms', 'price', 'city_district_id', 'neighbourhood_id',
                'street_id', 'advance_payment_period', 'room_area', 'floor', 'floors_number'], 'integer'],
            [['rooms', 'price', 'city_district_id', 'house_number', 'street_id', 'floor'], 'required'],
            [['description'], 'string'],
            [['slug', 'address', 'house_number'], 'string', 'max' => 255],
            ['address', 'filter', 'filter' => function () {
                return $this->street->name . ' ' . $this->house_number;
            }],
            [['slug'], 'unique'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::class, 'targetAttribute' => ['business_id' => 'id']],
            [['city_district_id'], 'exist', 'skipOnError' => true, 'targetClass' => CityDistrict::class, 'targetAttribute' => ['city_district_id' => 'id']],
            [['neighbourhood_id'], 'exist', 'skipOnError' => true, 'targetClass' => Neighbourhood::class, 'targetAttribute' => ['neighbourhood_id' => 'id']],
            [['street_id'], 'exist', 'skipOnError' => true, 'targetClass' => Street::class, 'targetAttribute' => ['street_id' => 'id']],
            [['lat', 'lng'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'address' => Yii::t('common', 'Address'),
            'rooms' => Yii::t('common', 'Number of Rooms'),
            'price' => Yii::t('common', 'Price'),
            'description' => Yii::t('common', 'Description'),
            'city_id' => Yii::t('common', 'City ID'),
            'city_district_id' => Yii::t('common', 'City District ID'),
            'neighbourhood_id' => Yii::t('common', 'Neighbourhood ID'),
            'client_id' => Yii::t('common', 'Client ID'),
            'street_id' => Yii::t('common', 'Street ID'),
            'house_number' => Yii::t('common', 'House Number'),
            'advance_payment_period' => Yii::t('common', 'Advance Payment Period'),
            'room_area' => Yii::t('common', 'Room Area'),
            'floor' => 'Этаж',
            'floors_number' => 'Всего этажей в доме',
        ];
    }

    /**
     * Gets query for [[Business]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::class, ['id' => 'business_id']);
    }

    /**
     * Gets query for [[Neighbourhood]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNeighbourhood()
    {
        return $this->hasOne(Neighbourhood::class, ['id' => 'neighbourhood_id']);
    }

    public function getSubwayStations()
    {
        return $this
            ->hasMany(MetroStation::class, ['id' => 'subway_station_id'])
            ->viaTable('{{%ad_subway_station}}', ['ad_id' => 'business_id']);
    }

    /**
     * Gets query for [[CityDistrict]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCityDistrict()
    {
        return $this->hasOne(CityDistrict::class, ['id' => 'city_district_id']);
    }

    /**
     * Gets query for [[Street]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreet()
    {
        return $this->hasOne(Street::class, ['id' => 'street_id']);
    }

    public function location($reverse = true)
    {
        if (isset($this->cityDistrict->name)) {
            $districtName = $this->cityDistrict->name;
        } else {
            $districtName = '';
        }

        if (isset($this->neighbourhood->name)) {
            $neighbourhoodName = $this->neighbourhood->name;
        } else {
            $neighbourhoodName = '';
        }

        if ($reverse) {
            if ('' != $neighbourhoodName) {
                return $neighbourhoodName . ' · ' . $districtName;
            } else {
                return $districtName;
            }
        } else {
            if ('' != $neighbourhoodName) {
                return $districtName . ' · ' . $neighbourhoodName;
            } else {
                return $districtName;
            }
        }
    }
}
