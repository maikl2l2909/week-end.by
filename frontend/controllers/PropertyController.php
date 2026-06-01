<?php

namespace frontend\controllers;

use common\models\ExchangeRatesDaily;
use common\helpers\BlurHelper;
use common\helpers\Metric;
use common\helpers\FavoriteCounter;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPromo;
use common\models\Category;
use common\models\City;
use common\models\CityDistrict;
use common\models\Complaint;
use common\models\FilterLinks;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\Property;
use common\models\PropertyMetroStation;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;
use common\models\Video;
use common\models\Zoom;
use frontend\helpers\BusinessFilterSearch;
use frontend\models\search\PropertyCitySearch;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;

class PropertyController extends \yii\web\Controller
{
    public $behaviorOffStatus = false;

    // Трейт для работы с логированием кликов/просмотров, показов номера телефона
    use Metric;
    // Трейт для работы с добавлениями в избранное
    use FavoriteCounter;

    public function actionCity($citySlug, $params = [])
    {
        $city = City::find()->where(['slug' => $citySlug])->one();

        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $cityDistrictsAndNeighbourhoods = self::getCityDistrictsAndNeighbourhoods($city);

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        # /PropertySearchForm
        $propertySearchFormData = $this->getPropertyFormSearchData($city->id);

        foreach ($queryParams as $fieldName => $fieldValue) {
            if (isset($propertySearchFormData[$fieldName])) {
                $propertySearchFormData[$fieldName] = $fieldValue;
            }
        }

        $queryParams = array_merge($propertySearchFormData, $queryParams);
        # ./PropertySearchForm

        // см. business, property модели, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;

        $currencyTable = ExchangeRatesDaily::find()->asArray()->indexBy('code')->all();
        $searchModel = new PropertyCitySearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);

        $dataProviderForMap = clone $dataProvider;
        $dataProviderForMap->query->asArray();

        if(Yii::$app->mobileDetect->isMobile()) {
            $dataProviderForMap->pagination->pageSize = false;
            $propertiesForMap = $dataProviderForMap->getModels();
        }else{
            $dataProviderForMap->pagination->pageSize = $city->ads_per_page;
            $propertiesForMap = $dataProviderForMap->getModels();
        }

        $dataProvider->pagination->pageSize = $city->ads_per_page;

        $properties = $dataProvider->getModels();

        if (isset($_COOKIE['currency']) && array_key_exists($_COOKIE['currency'], $currencyTable)) {
            Yii::$app->formatter->currencyCode = $_COOKIE['currency'];
            $exchangeRate = $currencyTable[$_COOKIE['currency']]['value'];
        } else {
            $exchangeRate = 1;
        }

        $buttonSearchText = BusinessFilterSearch::getButtonText($dataProvider->getTotalCount(), $queryParams);
        if (Yii::$app->request->isAjax) {
            return $buttonSearchText;
        }

        $clickPositions = $this->saveClickPositionsToSession($dataProvider, $properties);

        $randomFilterLinks = FilterLinks::getRandomLinksByCityId($city->id, Business::CATEGORY_PROPERTY);
        $groupFilterLinks = FilterLinks::getGroupLinksByCityId($city->id, Business::CATEGORY_PROPERTY);
        $category = Category::findOne(['id' => Business::CATEGORY_PROPERTY]);

        // Массив ID квартир добавленных в избранное
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn) ? $favoriteArray = json_decode($favBtn) : $favoriteArray = [];

        $pageNameForRender = 'city';
        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            $pageNameForRender = 'city-mobile';
            $this->layout = 'main-city-with-map-mobile';
        } else { // Данные нужны только для десктопной версии
            $zoom = Zoom::find()->where(['city_id' => $city->id, 'category_id' => $category->id])->one();

            /**
             * @var array coordinates Временное хранилище координат для проверки дублей
             */
            $coordinates = [
                'lat' => [],
                'lng' => [],
            ];

            /**
             * Смещает координату ширину на $offset
             *
             * @param float $lat
             * @param float $offset
             * @return array
             */
            $fixLat = function ($lat, $offset = 0.000100) use (&$coordinates, &$fixLat)
            {
                return $coordinates['lat'][] = array_search($lat, $coordinates['lat'])  !== false  ? $fixLat($lat + $offset) : $lat;
            };

            /**
             * Смещает координату долготы на $offset
             *
             * @param float $lng
             * @param float offset
             * @return array
             */
            $fixLng = function ($lng, $offset = 0.000100) use (&$coordinates, &$fixLng)
            {
                return $coordinates['lng'][] = array_search($lng, $coordinates['lng']) !== false ? $fixLng($lng + $offset) : $lng;
            };

            $centerMapPosition = [$city->lat, $city->lng];
            $cityZoom = $zoom ? $zoom->value : ScaleMap::getZoom(ScaleMapInterface::APARTMENT);
            foreach ($propertiesForMap as $key => $property ) {
                $placemarkData[$key]['type'] = 'Feature';
                $placemarkData[$key]['id'] = $key;
                $placemarkData[$key]['geometry']['type'] = 'Point';
                $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($property['lat']), $fixLng($property['lng'])];
                $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">'.$property['address'].'</span>';
                $placemarkData[$key]['properties']['balloonContentBody'] =
                    "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                    "<a target='_blank' href='" . Url::to(['listing', 'slug' => $property['slug'], 'citySlug' => $property['business']['city']['slug']]) . "'>" .
                    "<img src='". Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => isset($property['business']['businessPhotos'][0]) ? $property['business']['businessPhotos'][0]['path'] : '',
                        'w' => 260,
                        'h' => 170,
                        'fit' => 'crop',
                        'q' => 85,
                    ], true) . "'/>" .
                    "<div class='h2 map_balloon_address'>" . $property['address'] . "<span class='paragraph-end'></span></div>" .
                    "<div class='map_balloon_rooms'>Комнат: " . $property['rooms']. " · Спальных мест: " . $property['guests'] . "</div>" .
                    "<div class='map_balloon_price'><b>" . ($exchangeRate ?
                        Yii::$app->formatter->asCurrency($property['price'] / $exchangeRate) :
                        Yii::$app->formatter->asCurrency($property['price'])) . "</b></div>" .
                    "</a>" .
                    "</div>";
                $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
                $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
                $placemarkData[$key]['properties']['iconContent'] = '<span style="font-size: 11px; font-weight: 700">' .
                    ($exchangeRate ? Yii::$app->formatter->asCurrency($property['price'] / $exchangeRate) :
                        Yii::$app->formatter->asCurrency($property['price'])) . '</span>';
                $placemarkData[$key]['properties']['hintContent'] = $property['address'];
            }

            $placemarkData = [
                'type' => 'FeatureCollection',
                'features' => $placemarkData ?? []
            ];

            $this->layout = 'main-city-with-map';
        }

        $this->view->params['currencyTable'] = $currencyTable;

        $minPriceForMicrodata = $dataProvider->query->min('price');
        $maxPriceForMicrodata = $dataProvider->query->max('price');

        return $this->render($pageNameForRender, [
            'placemarkData' => $placemarkData ?? [],
            'centerMapPosition' => $centerMapPosition ?? [],
            'cityZoom' => $cityZoom ?? null,
            'zoom' => $zoom ?? null,
            'searchModel' => $searchModel,
            'city' => $city,
            'pagination' => $dataProvider->pagination,
            'properties' => $properties,
            'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'favoriteArray' => $favoriteArray,
            'propertySearchFormData' => $propertySearchFormData,
            // filter links
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'queryParams' => $queryParams,
            'category' => $category,
            'buttonSearchText' => $buttonSearchText,
            'minPriceForMicrodata' => $minPriceForMicrodata,
            'maxPriceForMicrodata' => $maxPriceForMicrodata,
            'exchangeRate' => $exchangeRate,
            'clickPositions' => $clickPositions
        ]);
    }

    public function actionCityMap($citySlug, $params = [])
    {
        $city = City::find()->where(['slug' => $citySlug])->one();

        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $cityDistrictsAndNeighbourhoods = self::getCityDistrictsAndNeighbourhoods($city);

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        # /PropertySearchForm
        $propertySearchFormData = $this->getPropertyFormSearchData($city->id);

        foreach ($queryParams as $fieldName => $fieldValue) {
            if (isset($propertySearchFormData[$fieldName])) {
                $propertySearchFormData[$fieldName] = $fieldValue;
            }
        }

        $queryParams = array_merge($propertySearchFormData, $queryParams);
        # ./PropertySearchForm

        $searchModel = new PropertyCitySearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);

        $dataProvider->query->asArray();
        $dataProvider->pagination->pageSize = false;
        $propertiesForMap = $dataProvider->getModels();

        $buttonSearchText = BusinessFilterSearch::getButtonText($dataProvider->getTotalCount(), $queryParams);
        if (Yii::$app->request->isAjax) {
            return $buttonSearchText;
        }

        $category = Category::findOne(['id' => Business::CATEGORY_PROPERTY]);
        $zoom = Zoom::find()->where(['city_id' => $city->id, 'category_id' => $category->id])->one();

        /**
         * @var array coordinates Временное хранилище координат для проверки дублей
         */
        $coordinates = [
            'lat' => [],
            'lng' => [],
        ];

        /**
         * Смещает координату ширину на $offset
         *
         * @param float $lat
         * @param float $offset
         * @return array
         */
        $fixLat = function ($lat, $offset = 0.000100) use (&$coordinates, &$fixLat)
        {
            return $coordinates['lat'][] = array_search($lat, $coordinates['lat'])  !== false  ? $fixLat($lat + $offset) : $lat;
        };

        /**
         * Смещает координату долготы на $offset
         *
         * @param float $lng
         * @param float offset
         * @return array
         */
        $fixLng = function ($lng, $offset = 0.000100) use (&$coordinates, &$fixLng)
        {
            return $coordinates['lng'][] = array_search($lng, $coordinates['lng']) !== false ? $fixLng($lng + $offset) : $lng;
        };

        $centerMapPosition = [$city->lat, $city->lng];
        $cityZoom = $zoom ? $zoom->value : ScaleMap::getZoom(ScaleMapInterface::APARTMENT);
        $currencyTable = ExchangeRatesDaily::find()->asArray()->indexBy('code')->all();
        if (isset($_COOKIE['currency']) && array_key_exists($_COOKIE['currency'], $currencyTable)) {
            Yii::$app->formatter->currencyCode = $_COOKIE['currency'];
            $exchangeRate = $currencyTable[$_COOKIE['currency']]['value'];
        } else {
            $exchangeRate = 1;
        }
        foreach ($propertiesForMap as $key => $property ) {
            $placemarkData[$key]['type'] = 'Feature';
            $placemarkData[$key]['id'] = $key;
            $placemarkData[$key]['geometry']['type'] = 'Point';
            $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($property['lat']), $fixLng($property['lng'])];
            $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">' . $property['address'] . '</span>';
            $placemarkData[$key]['properties']['balloonContentBody'] =
                "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                "<a class='' href='" . Url::to(['listing', 'slug' => $property['slug'], 'citySlug' => $property['business']['city']['slug']]) . "'>" .
                "<img src='". Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => isset($property['business']['businessPhotos'][0]) ? $property['business']['businessPhotos'][0]['path'] : '',
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true) . "'/>" .
                "<div class='h2 map_balloon_address'>" . $property['address'] . "<span class='paragraph-end'></span></div>" .
                "<div class='map_balloon_rooms'>Комнат: " . $property['rooms']. " · Спальных мест: " . $property['guests'] . "</div>" .
                "<div class='map_balloon_price'><b>" . ($exchangeRate ?
                    Yii::$app->formatter->asCurrency($property['price'] / $exchangeRate) :
                    Yii::$app->formatter->asCurrency($property['price'])) . "</b></div>" .
                "</a>" .
                "</div>";
            $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
            $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
            $placemarkData[$key]['properties']['iconContent'] = '<span style="font-size: 11px; font-weight: 700">' .
                ($exchangeRate ? Yii::$app->formatter->asCurrency($property['price'] / $exchangeRate) :
                    Yii::$app->formatter->asCurrency($property['price'])) . '</span>';
            $placemarkData[$key]['properties']['hintContent'] = $property['address'];
        }

        $placemarkData = [
            'type' => 'FeatureCollection',
            'features' => $placemarkData ?? []
        ];

        return $this->render('city-map-mobile', [
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
            'searchModel' => $searchModel,
            'city' => $city,
            'pagination' => $dataProvider->pagination,
            'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'zoom' => $zoom,
            'propertySearchFormData' => $propertySearchFormData,
            'queryParams' => $queryParams,
            'category' => $category,
            'buttonSearchText' => $buttonSearchText,
            'currencyTable' => $currencyTable,
        ]);
    }

    public function actionListing($slug)
    {
        /**
         * @var Property $property
         */
        $property = Property::find()
            ->joinWith(['business.client', 'business.subwayStations'])
            ->where(['slug' => $slug, 'business.status' => [STATUS_INACTIVE, STATUS_ACTIVE]])
            ->one();

        if (!$property) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $business = $property->business;

        if (!$business) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $client = $property->business->client;

        $this->clicksAndViewsMetric($property);

        $phones = ArrayHelper::map($property->business->getBusinessPhones()->orderBy(['type' => SORT_ASC])->all(), 'type', 'phone', 'id');

        $propertyComplaints = Complaint::getPropertyComplaints();

        $metroStationsQuery = $property->business->getSubwayStations()->select(['metro_station.*']);

        if ($property->lat && $property->lng) {
            $metroStationsQuery->addSelect([
                'distance' => '6371 * acos (
                      cos ( radians(`metro_station`.`lat`) )
                      * cos( radians(' . $property->lat . ') )
                      * cos( radians(' . $property->lng . ') - radians(`metro_station`.`lng`) )
                      + sin ( radians(`metro_station`.`lat`) )
                      * sin( radians(' . $property->lat . ') ))'
            ]);
        }

        $metroStations = $metroStationsQuery->all();

        $userCreatedYear = $client && $client->created_at ? 'На Weekend.by с ' . date("Y", $client->created_at) . ' г.' : null;

        $businessPromos = BusinessPromo::find()->where(['business_object_id' => $property->id, 'category_id' => Property::BUSINESS_CATEGORY, 'status' => STATUS_ACTIVE])->all();

        $video = Video::findOne(['business_id' => $business->id]);

        $otherProperties = $property->getOtherProperties();
        
        $this->view->registerJsVar('propertyId', $property->id);

        $defaultDescription = StringHelper::truncate($property->description, 140);

        $this->layout = 'main-ad';

        return $this->render('view', [
            'property' => $property,
            'modelBusiness' => $business,
            'phones' => $phones,
            'propertyComplaints' => $propertyComplaints,
            'businessPromos' => $businessPromos,
            'video' => $video,
            'otherProperties' => $otherProperties,
            'metroStations' => $metroStations,
            'userCreatedYear' => $userCreatedYear,
            'defaultDescription' => $defaultDescription,
        ]);
    }

    private function actionListingMobile($slug)
    {
        $property = Property::findOne(['slug' => $slug]);

        if (!$property) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PROPERTY, 'business_object_id' => $property->id, 'business.status' => [STATUS_INACTIVE, STATUS_ACTIVE]])->one();

        if (!$modelBusiness) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $businessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
        $businessViberPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->one();
        $businessWhatsAppPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->one();
        $this->clicksAndViewsMetric($property);
        //$thisMonthViews = $this->getThisMonthViews($property);
        $propertyComplaints = Complaint::getPropertyComplaints();

        $metroStationsIds = PropertyMetroStation::find()
            ->select('metro_station_id')
            ->where(['property_id' => $property->id])
            ->column();

        $metroStations = MetroStation::find()
            ->select([
                'metro_station.*',
                'distance' => '6371 * acos (
                      cos ( radians(`metro_station`.`lat`) )
                      * cos( radians( ' . $property->lat . ' ) )
                      * cos( radians( ' . $property->lng . ' ) - radians(`metro_station`.`lng`) )
                      + sin ( radians(`metro_station`.`lat`) )
                      * sin( radians( ' . $property->lat . ' ) ))'
            ])
            ->where(['id' => $metroStationsIds])
            ->all();

        if (isset($modelBusiness->photos[0])) {
            $mainImage = $modelBusiness->photos[0];
            $blurClass = isset($mainImage->image_width) ? BlurHelper::getBlurClass($mainImage->image_width) : '';
        } else {
            $blurClass = '';
        }

        $client = $property->business->client;
        if($client->created_at) {
            $userCreatedYear = 'На Weekend.by с ' . date("Y", $client->created_at) . ' г.';
        } else {
            $userCreatedYear = null;
        }

        $businessPromos = BusinessPromo::find()->where(['business_object_id' => $property->id, 'category_id' => $property::BUSINESS_CATEGORY, 'status' => STATUS_ACTIVE])->all();

        $video = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        $otherProperties = Property::find()->joinWith('business')->where(['business.client_id' => $property->business->client_id, 'business.city_id' => $property->business->city_id  ,'business.status' => 1, 'business.category_id' => 1])->andWhere(['<>','business.id', $property->business_id])->all();

        $this->view->registerJsVar('propertyId', $property->id);

        return $this->render('listing-mobile', [
            'property' => $property,
            'modelBusiness' => $modelBusiness,
            'businessPhone' => $businessPhone,
            'businessViberPhone' => $businessViberPhone,
            'businessWhatsAppPhone' => $businessWhatsAppPhone,
            //'thisMonthViews' => $thisMonthViews,
            'blurClass' => $blurClass,
            'propertyComplaints' => $propertyComplaints,
            'businessPromos' => $businessPromos,
            'video' => $video,
            'otherProperties' => $otherProperties,
            'metroStations' => $metroStations,
            'userCreatedYear' => $userCreatedYear,
        ]);
    }

    /**
     * @var $city City;
     * @return array | city districts and neighbourhoods
     */
    public static function getCityDistrictsAndNeighbourhoods($city)
    {
        $neighbourhoods = Neighbourhood::find()->where(['city_id' => $city->attributes['id']])->orderBy('name')->all();
        $cityDistricts = CityDistrict::find()->where(['city_id' => $city->attributes['id']])->orderBy('name')->all();

        $cityDistrictsAndNeighbourhoods = [];
        if (count($cityDistricts) > 0) {
            foreach ($cityDistricts as $cityDistrict) {
                $cityDistrictsAndNeighbourhoods['Административные районы']['citydistrict-' . $cityDistrict['id']] = $cityDistrict['name'];
            }
        }
        if (count($neighbourhoods) > 0) {
            foreach ($neighbourhoods as $neighbourhood) {
                $cityDistrictsAndNeighbourhoods['Микрорайоны']['neighbourhood-' . $neighbourhood['id']] = $neighbourhood['name'];
            }
        }
        return $cityDistrictsAndNeighbourhoods;
    }
    
    /**
     * Получает данные формы из куки, которые записываются для каждого
     * города при поиске объявлений в JS-скрипте ../web/js/PropertySearchForm.js
     * 
     * @param int $cityId
     * 
     * @return array
     */
    private function getPropertyFormSearchData($cityId)
    {
        $serializedData = filter_input(INPUT_COOKIE, 'property_search' . $cityId);
        
        if ($serializedData) {
            parse_str($serializedData, $propertyFormSearchData);
            return array_filter($propertyFormSearchData);
        }
        
        return [];
    }
}
