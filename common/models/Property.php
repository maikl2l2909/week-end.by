<?php

namespace common\models;

use common\components\sms\Phone;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use himiklab\sitemap\behaviors\SitemapBehavior;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use voskobovich\linker\LinkerBehavior;

/**
 * This is the model class for table "property".
 *
 * @property integer $id
 * @property string $slug
 * @property string $address
 * @property string $district
 * @property integer $rooms
 * @property integer $guests
 * @property integer $price
 * @property string $email
 * @property string $owner_name
 * @property string $description
 * @property integer $city_id
 * @property integer $city_district_id
 * @property integer $neighbourhood_id
 * @property integer $client_id
 * @property double $lat
 * @property double $lng
 * @property double $distanceToMetro
 * @property integer $status
 * @property integer $clicked_at
 * @property integer $position
 * @property integer $click_position
 * @property integer $clickPosition
 * @property string $title
 * @property integer $hourly_rent
 * @property string $our_phone
 * @property integer $business_id
 * @property boolean $other_properties_status
 * @property boolean $from_price
 * @property integer $sorting_points
 * @property string $house_number
 * @property integer $uniqueMetricPhoneClick
 *
 * @property MetroStation $metroStation
 * @property CityDistrict $cityDistrict
 * @property Neighbourhood $neighbourhood
 * @property Street $street
 * @property City $city
 * @property Business $business
 */
class Property extends \yii\db\ActiveRecord
{
    const BUSINESS_CATEGORY = 1;

    public $distanceToMetro;

    public $metricView;
    public $metricClick;
    public $uniqueMetricPhoneClick;
    /**
     * @var int
     */
    public $complaints_count;
    public $clickPosition;
    public $phone;
    public $street_ids;

    /**
     * Виртуальные поля. Перенесены в таблицу business.
     * 
     * @var int
     * @var int
     * @var int
     */
    public $city_id,
           $client_id,
           $status;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'property';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::class,
                'attribute' => ['street.name', 'house_number'],
                'ensureUnique' => true,
                'immutable' => true
            ],
            'sitemap' => [
                'class' => SitemapBehavior::class,
                'scope' => function ($model) {
                    $model->select(['property.slug', 'business.updated_at', 'business.city_id', 'property.business_id'])
                        ->andWhere(['business.status' => 1])
                        ->joinWith('business.city')
                        ->all();
                },
                'dataClosure' => function ($model) {
                    if (isset($model->business->city->slug)) {
                        return [
                            'loc' => $model->business->city->slug . '/kvartiry-na-sutki/' . $model->slug,
                            'lastmod' => $model->business->updated_at,
                            'changefreq' => SitemapBehavior::CHANGEFREQ_DAILY,
                            //'priority' => 0.8
                        ];
                    } else {
                        return '';
                    }
                }
            ],
            /*[
                'class' => LinkerBehavior::class,
                'relations' => [
                    'metro_station_ids' => 'subwayStations',
                ],
            ],*/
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
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!$insert && isset($changedAttributes['position']) && $this->position != $changedAttributes['position']) {
            /* при изменении позиции меняем баллы сортировки */
            $lastMetricPhoneClick = MetricPhoneClick::find()->where(['business_id' => $this->business_id])->all() ?
                MetricPhoneClick::find()->where(['business_id' => $this->business_id])->max('created_at') :
                null;

            $diffDays = $lastMetricPhoneClick ?
                (new \DateTime())->diff((new \DateTime())->setTimestamp($lastMetricPhoneClick))->days :
                null;

            if ($lastMetricPhoneClick == null || $diffDays > 14) {
                $sortingPointsForNewProperty = Property::find()
                        ->joinWith('business')
                        ->where([
                            'business.city_id' => $this->city_id,
                            'property.position' => $this->position
                        ])
                        ->andWhere(['not', ['property.id' => $this->id]])
                        ->min('sorting_points') - 1;

                $this->updateAttributes([
                    'sorting_points' => $sortingPointsForNewProperty
                ]);
            } else {
                $sortingPointsForNewProperty = Property::find()
                        ->joinWith('business')
                        ->where([
                            'business.city_id' => $this->city_id,
                            'property.position' => $this->position
                        ])
                        ->andWhere(['not', ['property.id' => $this->id]])
                        ->max('sorting_points') + 1;

                $this->updateAttributes([
                    'sorting_points' => $sortingPointsForNewProperty
                ]);
            }
        }


        /**
         *   Подсчитываем и записываем количество активных объявлений в городе
         */

        if (!isset($this->business)) {
            $modelBusiness = new Business();
            $modelBusinessPhone = new BusinessPhone();
            $modelVideo = new Video();
            $modelBusiness->client_id = \Yii::$app->user->identity->client->id;

            $post = Yii::$app->request->post();

            $modelBusiness->load($post);
            $modelBusiness->category_id = Business::CATEGORY_PROPERTY;
            $modelBusiness->business_object_id = $this->id;
            $modelBusiness->save();

            if (!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => Business::CATEGORY_PROPERTY])->one()) {
                $categoryUser = new CategoryUser();
                $categoryUser->user_id = Yii::$app->user->id;
                $categoryUser->category_id = Business::CATEGORY_PROPERTY;
                $categoryUser->save();
            }

            $this->updateAttributes(['business_id' => $modelBusiness->id]);

            if($modelBusinessPhone->load($post)) {
                if($modelBusinessPhone->viberPhone != '' && $modelBusinessPhone->viberPhone != null) {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->viberPhone);
                    $newModelBusinessPhone->type = BusinessPhone::VIBER;
                    $newModelBusinessPhone->save();
                }

                if($modelBusinessPhone->whatsAppPhone != '' && $modelBusinessPhone->whatsAppPhone != null) {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->whatsAppPhone);
                    $newModelBusinessPhone->type = BusinessPhone::WHATSAPP;
                    $newModelBusinessPhone->save();
                }

                if (isset($modelBusinessPhone['phone']) && $modelBusinessPhone['phone'])  {
                    foreach($modelBusinessPhone['phone'] as $phone) {
                        if($phone != '') {
                            $modelBusinessPhone = new BusinessPhone();
                            $modelBusinessPhone->business_id = $modelBusiness->id;
                            $modelBusinessPhone->phone = Phone::normalizeNumberBelarus($phone);
                            $modelBusinessPhone->type = BusinessPhone::PHONE;
                            $modelBusinessPhone->save();
                        }
                    }
                }
            }

            if ($this->position) {
                if($insert) { // новая квартира, баллы сортировки min - 1 по этой позиции в городе
                    $sortingPointsForNewProperty = Property::find()
                            ->joinWith('business')
                            ->where([
                                'business.city_id' => $modelBusiness->city_id,
                                'property.position' => $this->position,
                            ])
                            ->andWhere(['not', ['property.id' => $this->id]])
                            ->min('sorting_points') - 1;

                    $this->updateAttributes([
                        'sorting_points' => $sortingPointsForNewProperty
                    ]);
                }

                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Property::BUSINESS_CATEGORY])->andWhere(['type' => $this->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }

            // Сохраняем видео
            if($modelVideo->load($post)) {
                if($modelVideo->link != '') {
                    $modelVideoNew = new Video();
                    $modelVideoNew->business_id = $modelBusiness->id;
                    $modelVideoNew->link = $modelVideo->link;
                    $modelVideoNew->save();
                }
            }
        }

        if (isset($modelBusiness)) {
            $tempModel = $modelBusiness;
        } else {
            $tempModel = $this->business;
        }

        if ($insert && $tempModel->status == 1) {
            $countActiveProperties = Property::find()->where(['business.status' => 1, 'business.city_id' => $tempModel->city_id])->joinWith('business')->count();
            $updatedCity = City::findOne(['id' => $tempModel->city_id]);
            $updatedCity->active_properties_count = $countActiveProperties;
            $updatedCity->save();
        }

        /**
         *  Если создана новая запись со статусом Активно ИЛИ если изменяется цена или статус и при этом статус post = Активно
         *  ИЛИ если изменился статус на отличный от Активно (удаление, дезактивация объявления),
         *  то пересчитываем среднюю цену объявлений для текущего города без крайних значений, но если всего  в городе 1 или 2 квартиры,
         *  то считается их среднее арифметическое)
         */

        if (($insert && $tempModel->status == 1) || (isset($changedAttributes['price']) && ((($changedAttributes['price'] != $this['price']) && $tempModel->status == 1) || ($this['status'] != 1)))) {

            $properties = Property::find()
                ->where(['business.city_id' => $tempModel->city->id, 'business.status' => 1, 'rooms' => $this['rooms']])
                ->orderBy('price')
                ->joinWith('business')
                ->all();

            $countProperties = count($properties);

            if ($countProperties == 1 || $countProperties == 2) {
                $averagePrice = round($this->sumPrices($properties, 'price')/count($properties)); //среднее арифметическое
            } elseif ($countProperties == 0) {
                $averagePrice = 0;
            } else {
                array_shift($properties);
                array_pop($properties);
                $averagePrice = round($this->sumPrices($properties, 'price')/count($properties)); //среднее арифметическое без крайних значений
            }

            if (!empty($this['rooms'])) {
                if ($this['rooms'] > 0 && $this['rooms'] <= 4) {
                    switch ($this['rooms']) {
                        case 1:
                            $tempModel->city->average_price1 = $averagePrice;
                            break;
                        case 2:
                            $tempModel->city->average_price2 = $averagePrice;
                            break;
                        case 3:
                            $tempModel->city->average_price3 = $averagePrice;
                            break;
                        case 4:
                            $tempModel->city->average_price4 = $averagePrice;
                            break;
                    }
                } elseif ($this['rooms'] > 4) {
                    $tempModel->city->average_price4 = $averagePrice;
                }
                $tempModel->city->save();
            }
        }
    }

    /**
     * Сумма цен
     * @param $arr
     * @param $col_name
     * @return int
     */
    protected function sumPrices($arr, $col_name){
        $sum = 0;
        foreach ($arr as $item) {
            $sum += $item[$col_name];
        }
        return $sum;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['rooms', 'guests', 'price', 'owner_name', 'description', 'house_number', 'street_id'], 'required'],
            ['address', 'filter', 'filter' => function () {
                return $this->street->name . ' ' . $this->house_number;
            }],
            ['our_phone', 'required',
                'when' => function ($model) {
                    return $model->fix_phone == true;
                }, 'whenClient' => "function (attribute, value) {
                        return $('#our_phone').val() == true;
            }"],
            [['rooms', 'guests', 'price', 'city_district_id', 'neighbourhood_id', 'position', 'click_position', 'hourly_rent', 'sorting_points'], 'integer'],
            [['description', 'phone'], 'string'],
            [['district'], 'default', 'value' => 'old_field'],
            [['lat', 'lng', 'distanceToMetro'], 'number'],
            [['slug', 'address', 'email', 'title'], 'string', 'max' => 255],
            [['owner_name'], 'string', 'max' => 35],
            [['our_phone'], 'string', 'max' => 18],
            [['city_district_id'], 'exist', 'skipOnError' => true, 'targetClass' => CityDistrict::className(), 'targetAttribute' => ['city_district_id' => 'id']],
            [['neighbourhood_id'], 'exist', 'skipOnError' => true, 'targetClass' => Neighbourhood::className(), 'targetAttribute' => ['neighbourhood_id' => 'id']],
            //['price', 'minPrice'],
            [['fix_phone', 'other_properties_status', 'fix_on_first_position', 'from_price'], 'boolean'],
            //[['metro_station_ids'], 'each', 'rule' => ['integer']],
            
            // [старые поля] нужно для выгрузки данных из формы
            // и подсчёта в afterSave() и minPrice().
            [['status', 'city_id'], 'safe'],
        ];
    }

    /**
     *     Правило ограничения стоимости: на местах с 1 по 6 нельзя ставить цену за сутки ниже, чем 120 % от средней/рекомендованной по городу,
     *     на местах с 7 по 14 нельзя было ставить цену за сутки ниже, чем средняя/рекомендованная по городу.
     *
     *     Если установлена рекомендованная цена, то учитывается рекомендованная (устанавливается менеджером)
     *     для формирования минимальной стоимости квартиры, размещаемой на верхних позициях. Если менеджер не прописал
     *     рекомендуемую стоимость, учитывается средняя стоимость.
     */

    public function minPrice()
    {
        if ($this->business->status == 1) {
            
            $contentRecommendedPrice = null;
            $contentAveragePrice = null;
            if (!empty($this->rooms)) {
                if ($this->rooms > 0 && $this->rooms <= 4 || $this->rooms == 100) {
                    switch ($this->rooms) {
                        case 100:
                            $contentAveragePrice = $this->business->city->average_price1;
                            $contentRecommendedPrice = $this->business->city->recommended_price1;
                            break;
                        case 1:
                            $contentAveragePrice = $this->business->city->average_price1;
                            $contentRecommendedPrice = $this->business->city->recommended_price1;
                            break;
                        case 2:
                            $contentAveragePrice = $this->business->city->average_price2;
                            $contentRecommendedPrice = $this->business->city->recommended_price2;
                            break;
                        case 3:
                            $contentAveragePrice = $this->business->city->average_price3;
                            $contentRecommendedPrice = $this->business->city->recommended_price3;
                            break;
                        case 4:
                            $contentAveragePrice = $this->business->city->average_price4;
                            $contentRecommendedPrice = $this->business->city->recommended_price4;
                            break;
                    }
                } elseif ($this->rooms > 4) {
                    $contentAveragePrice = $this->business->city->average_price4;
                    $contentRecommendedPrice = $this->business->city->recommended_price4;
                }
            }

            if(!empty($contentRecommendedPrice)) {
                //Рекомендованная цена
                $price = $contentRecommendedPrice;
            } else {
                //Средняя цена

                //Если нет средней цены для города, подсчитываем среднюю цену аренды по городу
                if (empty($contentAveragePrice)) {
                    $properties = Property::find()
                        ->where(['business.city_id' => $this->business->city->id, 'business.status' => 1, 'rooms' => $this->rooms])
                        ->andWhere(['>', 'position', '14'])
                        ->orderBy('price')
                        ->joinWith('business')
                        ->all();

                    $countProperties = count($properties);

                    if ($countProperties == 1 || $countProperties == 2) {
                        $averagePrice = round($this->sumPrices($properties, 'price')/count($properties)); //среднее арифметическое
                    } elseif ($countProperties == 0) {
                        $averagePrice = 0;
                    } else {
                        array_shift($properties);
                        array_pop($properties);
                        $averagePrice = round($this->sumPrices($properties, 'price')/count($properties)); //среднее арифметическое без крайних значений
                    }

                    if (!empty($this->rooms)) {
                        if ($this->rooms > 0 && $this->rooms <= 4 || $this->rooms == 100) {
                            switch ($this['rooms']) {
                                case 100:
                                    $this->business->city->average_price1 = $averagePrice;
                                    break;
                                case 1:
                                    $this->business->city->average_price1 = $averagePrice;
                                    break;
                                case 2:
                                    $this->business->city->average_price2 = $averagePrice;
                                    break;
                                case 3:
                                    $this->business->city->average_price3 = $averagePrice;
                                    break;
                                case 4:
                                    $this->business->city->average_price4 = $averagePrice;
                                    break;
                            }
                        } elseif ($this->rooms > 4) {
                            $this->business->city->average_price4 = $averagePrice;
                        }
                        $this->business->city->save();
                    }
                }

                $price = null;
                if ($this->rooms > 0 && $this->rooms <= 4 || $this->rooms == 100) {
                    switch ($this->rooms) {
                        case 100:
                            $price = $this->business->city->average_price1;
                            break;
                        case 1:
                            $price = $this->business->city->average_price1;
                            break;
                        case 2:
                            $price = $this->business->city->average_price2;
                            break;
                        case 3:
                            $price = $this->business->city->average_price3;
                            break;
                        case 4:
                            $price = $this->business->city->average_price4;
                            break;
                    }
                } else if ($this->rooms > 4) {
                    $price = $this->business->city->average_price4;
                }
            }
            
            $roomType = ($this->rooms == 100) ? 'студии' : $this->rooms . '-комнатной квартиры';
            
            if(($this->position >= 1) && ($this->position <= 6)) {
                if(round($price * 1.2) > $this->price) {
                    $this->addError('price', 'Цена за сутки для ' . $roomType . ' на позициях с 1 по 6 должна быть не ниже, чем ' . round($price * 1.2) . ' рублей. Пожалуйста, введите другую цену.');
                }
            }

            if(($this->position >= 7) && ($this->position <= 14)) {
                if($price > $this->price) {
                    $this->addError('price', 'Цена за сутки для ' . $roomType . ' на позициях с 7 по 14 должна быть не ниже, чем ' . $price . ' рублей. Пожалуйста, введите другую цену.');
                }
            }
        }
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID Property'),
            'slug' => Yii::t('common', 'Slug'),
            'address' => Yii::t('common', 'Address'),
            'district' => Yii::t('common', 'District'),
            'rooms' => Yii::t('common', 'Rooms'),
            'guests' => Yii::t('common', 'Guests'),
            'price' => Yii::t('common', 'Price'),
            'email' => Yii::t('common', 'Email'),
            'fix_phone' => Yii::t('common', 'Fix Phone'),
            'owner_name' => Yii::t('common', 'Owner Name'),
            'description' => Yii::t('common', 'Description'),
            'city_district_id' => Yii::t('common', 'City District ID'),
            'neighbourhood_id' => Yii::t('common', 'Neighbourhood ID'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
            'clicked_at' => Yii::t('common', 'Clicked At'),
            'position' => Yii::t('common', 'Position'),
            'title' => 'Заголовок h1',
            'hourly_rent' => Yii::t('common', 'Do you give your apartment for hourly rent?'),
            'business_id' => Yii::t('common', 'ID Business'),
            'our_phone' => Yii::t('common', 'Our Phone'),
            'other_properties_status' => Yii::t('common', 'Owners other properties'),
            //'metro_station_ids' => Yii::t('common', 'Metro stations'),
            'fix_on_first_position' => 'Зафиксировать на первой позиции',
            'from_price' => 'Предлог "от" для цены',

            // old (для подписей полей в бекенде)
            'client_id' => Yii::t('common', 'Client ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'status' => Yii::t('common', 'Status'),
            'street_id' => 'Улица',
            'house_number' => 'Номер дома',
            'sorting_points' => 'Баллы сортировки'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricPropertyViews()
    {
        return $this->hasMany(MetricPropertyView::className(), ['property_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetroStations()
    {
        return $this
            ->hasMany(MetroStation::class, ['id' => 'metro_station_id'])
            ->viaTable('{{%property_metro_station}}', ['property_id' => 'id'])
        ;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCityDistrict()
    {
        return $this->hasOne(CityDistrict::className(), ['id' => 'city_district_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNeighbourhood()
    {
        return $this->hasOne(Neighbourhood::className(), ['id' => 'neighbourhood_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }

    public function getStreet()
    {
        return $this->hasOne(Street::class, ['id' => 'street_id']);
    }

    /**
     * @return self[]
     */
    public function getOtherProperties()
    {
        return self::find()
            ->joinWith('business')
            ->where([
                'business.client_id' => $this->business->client_id,
                'business.city_id' => $this->business->city_id,
                'business.status' => STATUS_ACTIVE,
                'business.category_id' => Business::CATEGORY_PROPERTY
            ])
            ->andWhere(['<>','business.id', $this->business_id])
            ->all();
    }

    /**
     * @inheritdoc
     * $reverse - true/false Обратный порядок
     * Выводит названия района и микрорайона в нужном порядке
     * и в зависимости от наличия данных
     */
    public function printLocation($reverse = true)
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
                echo $neighbourhoodName . ' · ' . $districtName;
            } else {
                echo $districtName;
            }
        } else {
            if ('' != $neighbourhoodName) {
                echo $districtName . ' · ' . $neighbourhoodName;
            } else {
                echo $districtName;
            }
        }
    }

    /**
     * Размер шрифта в зависимости от кол-ва символов
     *
     * @return string
     */
    public function emailFontSize()
    {
        $length = strlen($this->email);
        $fontSize = 24;

        if ($length <= 20) {
            $fontSize = 20;
        } elseif ($length <= 24) {
            $fontSize = 18;
        } elseif ($length > 24) {
            $fontSize = 16;
        }

        return 'font-size:' . $fontSize . 'px';
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricViews()
    {
        return $this->hasMany(MetricView::className(), ['business_id' => 'business_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricClicks()
    {
        return $this->hasMany(MetricPhoneClick::className(), ['business_id' => 'business_id']);
    }

    public static function getCoordinatesByIp($ip)
    {
        $api = new \Yandex\Locator\Api('AJV3614BAAAABZQKIgIALTVW4J9Ow9-iAlHPPUrJorYxENcAAAAAAAAAAAATnzgQ-Zmnzi1qh5c45H8sdOakgA==');
        $api->setIp($ip);

        try {
            $api->load();


            $response = $api->getResponse();



            if ($response->getLatitude() && $response->getLongitude()) {
//                return [
//                    'latitude' => $response->getLatitude(),
//                    'longitude' => $response->getLongitude(),
//                ];
               return Property::getLocationByCoordinates($response->getLongitude(), $response->getLatitude());
            }

        } catch (\Yandex\Locator\Exception $ex) {


        }

        return false;
    }

    public static function getLocationByCoordinates($longitude, $latitude)
    {
        $api = new \Yandex\Geo\Api();
        $api->setPoint($longitude, $latitude);

        try {
        $api
            ->setToken('5ca88998-ac4f-4e01-87dd-6f6c0a3c7c3a')
            ->setLimit(1)
            ->setLang(\Yandex\Geo\Api::LANG_RU)
            ->load();

        $data = $api->getResponse()->getFirst()->getData();

//        return [
//            'region'=> $data['AdministrativeAreaName'] ?? false,
//            'city'=> $data['LocalityName'] ?? false,
//        ];
            return $data['LocalityName'] ?? false;

        } catch (\Yandex\Geo\Exception $exception){

        }

        return false;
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
