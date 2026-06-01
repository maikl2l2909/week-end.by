<?php

namespace frontend\controllers;

use common\models\Business;
use common\models\Category;
use common\models\City;
use common\models\ExchangeRatesDaily;
use common\models\FilterLinks;
use common\models\LongTermRental;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;
use common\models\Zoom;
use frontend\helpers\BusinessFilterSearch;
use frontend\models\search\LongTermRentalCitySearch;
use frontend\models\search\LongTermRentalSearch;
use common\helpers\FavoriteCounter;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;

class LongTermRentalController extends \yii\web\Controller
{

    // Трейт для работы с добавлениями в избранное
    use FavoriteCounter;

    public function actionCity($citySlug, $params = [])
    {
        $cityModel = City::find()->where(['slug' => $citySlug])->one();

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        $searchModel = new LongTermRentalCitySearch();
        $dataProvider = $searchModel->search($queryParams, $cityModel->id);
        $dataProvider->pagination->pageSize = $cityModel->ads_per_page;

        $dataProviderForMap = clone $dataProvider;
        $dataProviderForMap->query->asArray();

        $usdCurrency = ExchangeRatesDaily::findOne(['code'=>'USD']);

        $dataProviderForMap->pagination->pageSize = false;
        $longTermRentalForMap = $dataProviderForMap->getModels();

        $properties = $dataProvider->getModels();
        $category = Category::findOne(['id' => Business::CATEGORY_LONG_TERM_RENTAL]);

        $currencyTable = ExchangeRatesDaily::find()->asArray()->indexBy('code')->all();

        if (isset($_COOKIE['currency']) && array_key_exists($_COOKIE['currency'], $currencyTable)) {
            Yii::$app->formatter->currencyCode = $_COOKIE['currency'];
            $exchangeRate = $currencyTable[$_COOKIE['currency']]['value'];
        } else {
            $exchangeRate = 1;
        }

        $exchangeRateUSD = ExchangeRatesDaily::findOne(['code' => 'USD']);

        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn) ? $favoriteArray = json_decode($favBtn) : $favoriteArray = [];

        $zoom = Zoom::find()->where(['city_id' => $cityModel->id, 'category_id' => $category->id])->one();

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

        $mapСenter = [$cityModel->lat, $cityModel->lng];
        $cityZoom = $zoom ? $zoom->value : ScaleMap::getZoom(ScaleMapInterface::APARTMENT);
        foreach ($longTermRentalForMap as $key => $longTermRental ) {
            $placemarkData[$key]['type'] = 'Feature';
            $placemarkData[$key]['id'] = $key;
            $placemarkData[$key]['geometry']['type'] = 'Point';
            $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($longTermRental['lat']), $fixLng($longTermRental['lng'])];
            $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">'.$longTermRental['address'].'</span>';
            $placemarkData[$key]['properties']['balloonContentBody'] =
                "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                "<a target='_blank href='" . Url::to(['listing', 'slug' => $longTermRental['slug'], 'citySlug' => $longTermRental['business']['city']['slug']]) . "'>" .
                "<img src='". Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => isset($longTermRental['business']['businessPhotos'][0]) ? $longTermRental['business']['businessPhotos'][0]['path'] : '',
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true) . "'/>" .
                "<div class='h2 map_balloon_address'>" . $longTermRental['address'] . "<span class='paragraph-end'></span></div>" .
                "<div class='map_balloon_rooms'>Комнат: " . $longTermRental['rooms']. "</div>" .
                "<div class='map_balloon_price'><b>" . ($exchangeRateUSD ?
                    Yii::$app->formatter->asCurrency($longTermRental['price'] / $exchangeRateUSD->value, 'USD') :
                    Yii::$app->formatter->asCurrency($longTermRental['price'])) . "</b></div>" .
                "</a>" .
                "</div>";
            $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
            $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
            $placemarkData[$key]['properties']['iconContent'] = '<span style="font-size: 11px; font-weight: 700">' .
                ($exchangeRateUSD ? Yii::$app->formatter->asCurrency($longTermRental['price'] / $exchangeRateUSD->value, 'USD') :
                    Yii::$app->formatter->asCurrency($longTermRental['price'])) . '</span>';
            $placemarkData[$key]['properties']['hintContent'] = $longTermRental['address'];
        }

        $placemarkData = [
            'type' => 'FeatureCollection',
            'features' => $placemarkData ?? []
        ];

        $this->view->params['currencyTable'] = $currencyTable;

        if (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {
            $this->layout = 'main-city-with-map-mobile';
        } else {
            $this->layout = 'main-city-with-map';
        }
        $randomFilterLinks = FilterLinks::getRandomLinksByCityId($cityModel->id, Business::CATEGORY_LONG_TERM_RENTAL);
        $groupFilterLinks = FilterLinks::getGroupLinksByCityId($cityModel->id, Business::CATEGORY_LONG_TERM_RENTAL);
        $category = Category::findOne(['id' => Business::CATEGORY_LONG_TERM_RENTAL]);

        $minPriceForMicrodata = $dataProvider->query->min('price');
        $maxPriceForMicrodata = $dataProvider->query->max('price');

        return $this->render('city', [
            'centerMapPosition' => $mapСenter ?? [],
            'placemarkData' => $placemarkData ?? [],
            'favoriteArray' => $favoriteArray,
            'cityZoom' => $cityZoom ?? null,
            'zoom' => $zoom ?? null,
            'city' => $cityModel,
            'properties' => $properties,
            'exchangeRate' => $exchangeRate,
            'usdCurrency' => $usdCurrency,
            'searchModel' => $searchModel,
            'minPriceForMicrodata' => $minPriceForMicrodata,
            'maxPriceForMicrodata' => $maxPriceForMicrodata,

            // filter links
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'category' => $category,
        ]);
    }

    public function actionCityMap($citySlug, $params = [])
    {
        $city = City::find()->where(['slug' => $citySlug])->one();

        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        $searchModel = new LongTermRentalCitySearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);

        $dataProvider->query->asArray();
        $dataProvider->pagination->pageSize = false;
        $longTermRentalsForMap = $dataProvider->getModels();

        $buttonSearchText = BusinessFilterSearch::getButtonText($dataProvider->getTotalCount(), $queryParams);
        if (Yii::$app->request->isAjax) {
            return $buttonSearchText;
        }

        $category = Category::findOne(['id' => Business::CATEGORY_LONG_TERM_RENTAL]);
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

        $exchangeRateUSD = ExchangeRatesDaily::findOne(['code' => 'USD']);

        foreach ($longTermRentalsForMap as $key => $longTermRental ) {
            $placemarkData[$key]['type'] = 'Feature';
            $placemarkData[$key]['id'] = $key;
            $placemarkData[$key]['geometry']['type'] = 'Point';
            $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($longTermRental['lat']), $fixLng($longTermRental['lng'])];
            $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">' . $longTermRental['address'] . '</span>';
            $placemarkData[$key]['properties']['balloonContentBody'] =
                "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                "<a class='' href='" . Url::to(['listing', 'slug' => $longTermRental['slug'], 'citySlug' => $longTermRental['business']['city']['slug']]) . "'>" .
                "<img src='". Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => isset($longTermRental['business']['businessPhotos'][0]) ? $longTermRental['business']['businessPhotos'][0]['path'] : '',
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true) . "'/>" .
                "<div class='h2 map_balloon_address'>" . $longTermRental['address'] . "<span class='paragraph-end'></span></div>" .
                "<div class='map_balloon_rooms'>Комнат: " . $longTermRental['rooms']. "</div>" .
                "<div class='map_balloon_price'><b>" . ($exchangeRateUSD ?
                    Yii::$app->formatter->asCurrency($longTermRental['price'] / $exchangeRateUSD->value, 'USD') :
                    Yii::$app->formatter->asCurrency($longTermRental['price'])) . "</b></div>" .
                "</a>" .
                "</div>";
            $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
            $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
            $placemarkData[$key]['properties']['iconContent'] = '<span style="font-size: 11px; font-weight: 700">' .
                ($exchangeRateUSD ? Yii::$app->formatter->asCurrency($longTermRental['price'] / $exchangeRateUSD->value, 'USD') :
                    Yii::$app->formatter->asCurrency($longTermRental['price'])) . '</span>';
            $placemarkData[$key]['properties']['hintContent'] = $longTermRental['address'];
        }

        $placemarkData = [
            'type' => 'FeatureCollection',
            'features' => $placemarkData ?? []
        ];

        return $this->render('city-map-mobile', [
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
            'city' => $city,
        ]);
    }

    /**
     * @param $slug
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($slug)
    {
        $this->layout = 'main-ad';

        $model = LongTermRental::findOne(['slug' => $slug]);
        if (!$model) {
            throw new NotFoundHttpException;
        }

        $numberOfRooms = ($model->rooms == 100) ? 'Студия' : $model->rooms . '-комнатная квартира';

        $subwayStations = implode(', ', ArrayHelper::getColumn($model->business->subwayStations, 'name'));

        $phones = ArrayHelper::map($model->business->getBusinessPhones()->orderBy(['type' => SORT_ASC])->all(), 'type', 'phone', 'id');

        $defaultDescription = StringHelper::truncate($model->description, 140);

        return $this->render('view', [
            'model' => $model,
            'numberOfRooms' => $numberOfRooms,
            'subwayStations' => $subwayStations,
            'phones' => $phones,
            'defaultDescription' => $defaultDescription,
        ]);
    }
}
