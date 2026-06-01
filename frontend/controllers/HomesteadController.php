<?php

namespace frontend\controllers;

use common\models\ExchangeRatesDaily;
use common\models\BusinessPromo;
use common\models\Homestead;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;
use common\models\Video;
use common\models\Zoom;
use Yii;

use common\helpers\BlurHelper;
use common\helpers\Metric;
use common\helpers\FavoriteCounter;
use common\models\City;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\CityDistrict;
//use common\models\MetricHomesteadView;
use common\models\Neighbourhood;
use frontend\models\search\HomesteadSearch;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Complaint;
use common\models\FilterLinks;
use common\models\Category;
use mirocow\yandexmaps\Map as YandexMap;
use mirocow\yandexmaps\objects\Placemark;

class HomesteadController extends Controller
{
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

        //$cityDistrictsAndNeighbourhoods = self::getCityDistrictsAndNeighbourhoods($city);

        /* ... */
        if (!empty($params)) {
            parse_str($params, $queryParams);
            $queryParams = array_merge(['citySlug' => $citySlug], $queryParams);
        } else {
            $queryParams = Yii::$app->request->queryParams;
        }
        /* ... */
        $searchModel = new HomesteadSearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);
        $dataProvider->pagination->pageSize = $city->ads_per_page;

        $dataProvider->query->andWhere(['status' => STATUS_ACTIVE]);
        $homesteads = $dataProvider->getModels();

        $currencyTable = ExchangeRatesDaily::find()->asArray()->indexBy('code')->all();
        if (isset($_COOKIE['currency']) && array_key_exists($_COOKIE['currency'], $currencyTable)) {
            Yii::$app->formatter->currencyCode = $_COOKIE['currency'];
            $exchangeRate = $currencyTable[$_COOKIE['currency']]['value'];
        } else {
            $exchangeRate = 1;
        }

        $clickPositions = $this->saveClickPositionsToSession($dataProvider, $homesteads);

        $randomFilterLinks = FilterLinks::getRandomLinksByCityId($city->id, Business::CATEGORY_HOMESTEAD);
        $groupFilterLinks = FilterLinks::getGroupLinksByCityId($city->id, Business::CATEGORY_HOMESTEAD);
        $category = Category::findOne(['id' => Business::CATEGORY_HOMESTEAD]);

        /*$models = Property::find()
                ->where(['business.city_id' => $city->id, 'business.status' => Property::STATUS_ACTIVE])
                ->with('business.city.cityPhotos')
                ->with('business.businessPhotos')
                ->joinWith('business')
                ->all();*/

        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');

        if ($statusBtn == 'mapBtnDown') {
            $mapBtnActive = 'style="display:block"';
            $listBtnActive = 'style="display:none"';
            $tab2Active = 'tab-active';
            $tab1Active = '';
        }
        if ($statusBtn == 'listBtnDown') {
            $mapBtnActive = '';
            $listBtnActive = 'style="display:block"';
            $tab2Active = '';
            $tab1Active = 'tab-active';
        }
        if ($statusBtn == null) {
            $mapBtnActive = 'style="display:block"';
            $listBtnActive = 'style="display:block"';
            $tab2Active = '';
            $tab1Active = 'tab-active';
        }

        $viewParam = ['mapBtnActive' => $mapBtnActive,
            'listBtnActive' => $listBtnActive,
            'tab2Active' => $tab2Active,
            'tab1Active' => $tab1Active,
        ];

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


        /**
         * @var $zoom \common\models\Zoom
         * */
        $mapYandex = new YandexMap('yandex_map', [
            'center' => [$city->lat, $city->lng],
            'zoom' => $zoom ?  $zoom->value : ScaleMap::getZoom(ScaleMapInterface::HOMESTEAD),
            // Enable zoom with mouse scroll
            'behaviors' => array('default', 'scrollZoom'),
            'type' => "yandex#map",
        ],
            [
                // Permit zoom only fro 9 to 11
                'minZoom' => 9,
            ]
        );

        /**
         * @var $homesteads \common\models\Homestead []
         * */
        foreach ($homesteads as $homestead) {
            $mapBalloonImgLink = Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $homestead->business->businessPhotos[0]['path'],
                'w' => 260,
                'h' => 170,
                'fit' => 'crop',
                'q' => 85,
            ], true);
            $placemark = new Placemark(
                [$fixLat($homestead->lat), $fixLng($homestead->lng)],
                ['balloonContent' =>
                    '<div class="balloon">' .
                    '<a target="_blank" class="map_balloon_link" href="' . Url::to(['listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug]) . '">' .
                    '<div class="img-ballon">' . '<img src="'. $mapBalloonImgLink .'" alt="'. $homestead->address .'">' .  '</div>' .
                    '<div class="h2 map_balloon_address">' . $homestead->address . '<span class="paragraph-end"></span></div>' .
                    '<div class="map_balloon_rooms">Спальных мест: ' . $homestead->guests . '</div>' .
                    '<div class="map_balloon_price"><b>' . ($homestead->price_per_house && $exchangeRate ?
                        Yii::$app->formatter->asCurrency($homestead->price_per_house / $exchangeRate) :
                        Yii::$app->formatter->asCurrency($homestead->price_per_house)) . '</b></div>' .
                    '</a>' .
                    '</div>',
                //'iconContent' => Yii::$app->formatter->asCurrency($homestead->price_per_house)
                'iconContent' => $homestead->name
                ],
                ['preset' => 'islands#darkorangeStretchyIcon', 'iconColor' => '#2874f0']
                //['iconLayout' => 'default#imageWithContent', 'iconImageHref' => '/img/point.png', 'iconImageSize' => [70, 45], 'iconContentOffset' => [13, 12], 'iconImageOffset' =>  [-28, -34]]
            );
            $mapYandex->addObject($placemark);
        }

        if (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {
            $view = 'city-mobile';
        } else {
            $view = 'city';
            $this->layout = 'main-city-with-map';
        }

        $this->view->params['currencyTable'] = $currencyTable;

        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn) ? $favoriteArray = json_decode($favBtn) : $favoriteArray = [];

        return $this->render($view, [
            'searchModel' => $searchModel,
            'mapYandex' => $mapYandex,
            //'models' => $models,
            'city' => $city,
            'pagination' => $dataProvider->pagination,
            'homesteads' => $homesteads,
            //'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'viewParam' => $viewParam,
            'zoom' => $zoom,
            'favoriteArray' => $favoriteArray,
            // filter links
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'queryParams' => $queryParams,
            'category' => $category,
            'exchangeRate' => $exchangeRate,
            'clickPositions' => $clickPositions
        ]);
    }

    public function actionListing($slug)
    {
        $homestead = Homestead::findOne(['slug' => $slug]);

        if (!$homestead) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_HOMESTEAD, 'business_object_id' => $homestead->id])->one();
        $businessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
        $this->clicksAndViewsMetric($homestead);
        $thisMonthViews = $this->getThisMonthViews($homestead);

        if (isset($modelBusiness->photos[0])) {
            $mainImage = $modelBusiness->photos[0];
            $blurClass = isset($mainImage->image_width) ? BlurHelper::getBlurClass($mainImage->image_width) : '';
        } else {
            $blurClass = '';
        }

        $businessPromos = BusinessPromo::find()->where(['business_object_id' => $homestead->id, 'category_id' => $homestead::BUSINESS_CATEGORY, 'status' => STATUS_ACTIVE])->all();

        $video = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        return $this->render('listing', [
            'homestead' => $homestead,
            'modelBusiness' => $modelBusiness,
            'businessPhone' => $businessPhone,
            'thisMonthViews' => $thisMonthViews,
            'blurClass' => $blurClass,
            'businessPromos' => $businessPromos,
            'video' => $video,
        ]);
    }
}
