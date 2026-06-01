<?php

namespace frontend\controllers;

use common\helpers\BlurHelper;
use common\helpers\Metric;
use common\models\Category;
use common\models\City;
use common\models\CityDistrict;
use common\models\Neighbourhood;
use common\models\Stomatology;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\Zoom;
use frontend\models\search\StomatologySearch;
use Yii;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
use mirocow\yandexmaps\Map as YandexMap;
use mirocow\yandexmaps\objects\Placemark;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;

class StomatologyController extends \yii\web\Controller
{

    // Трейт для работы с логированием кликов/просмотров, показов номера телефона
    use Metric;

    public function actionCity($citySlug)
    {
        $city = City::find()->where(['slug' => $citySlug])->one();
        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $cityDistrictsAndNeighbourhoods = $this->getCityDistrictsAndNeighbourhoods($city);

        $searchModel = new StomatologySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $city->id);
        $dataProvider->pagination->pageSize = $city->ads_per_page;

        $stomatologies = $dataProvider->getModels();

        $this->saveClickPositionsToSession($dataProvider, $stomatologies);

        $models = Stomatology::find()
                ->where(['business.city_id' => $city->id, 'business.status' => STATUS_ACTIVE])
                ->joinWith('business')
                ->all();

        $category = Category::findOne(['id' => Business::CATEGORY_STOMATOLOGY]);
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
            'zoom' => $zoom ?  $zoom->value : ScaleMap::getZoom(ScaleMapInterface::STOMATOLOGY),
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
         * @var $stomatologies \common\models\Stomatology []
         * */
        foreach ($stomatologies as $stomatology) {
            $mapBalloonImgLink = Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $stomatology->business->businessPhotos[0]['path'],
                'w' => 260,
                'h' => 170,
                'fit' => 'crop',
                'q' => 85,
            ], true);
            $placemark = new Placemark(
                [$fixLat($stomatology->lat), $fixLng($stomatology->lng)],
                ['balloonContent' =>
                    '<div class="balloon">' .
                    '<a class="map_balloon_link" href="' . Url::to(['listing', 'slug' => $stomatology->slug, 'citySlug' => $stomatology->business->city->slug]) . '">' .
                    '<div class="img-ballon">' . '<img src="'. $mapBalloonImgLink .'" alt="'. $stomatology->address .'">' .  '</div>' .
                    '<div class="h2 map_balloon_address">' . $stomatology->address . '<span class="paragraph-end"></span></div>' .
                    '</a>' .
                    '</div>',
                    'hintContent' => $stomatology->name
                ],
                ['preset' => 'islands#redDotIcon']
            );
            $mapYandex->addObject($placemark);
        }

        return $this->render('city', [
            'searchModel' => $searchModel,
            'mapYandex' => $mapYandex,
            'models' => $models,
            'city' => $city,
            'pagination' => $dataProvider->pagination,
            'stomatologies' => $stomatologies,
            'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'zoom' => $zoom,
        ]);
    }

    public function actionListing($slug)
    {
        $stomatology = Stomatology::findOne(['slug' => $slug]);
        if (!$stomatology) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_STOMATOLOGY, 'business_object_id' => $stomatology->id])->one();
        $businessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();

        $this->clicksAndViewsMetric($stomatology);

        $thisMonthViews = $this->getThisMonthViews($stomatology);

        if (isset($modelBusiness->photos[0])) {
            $mainImage = $modelBusiness->photos[0];
            $blurClass = isset($mainImage->image_width) ? BlurHelper::getBlurClass($mainImage->image_width) : '';
        } else {
            $blurClass = '';
        }

        return $this->render('listing', [
            'stomatology' => $stomatology,
            'modelBusiness' => $modelBusiness,
            'businessPhone' => $businessPhone,
            'thisMonthViews' => $thisMonthViews,
            'blurClass' => $blurClass
        ]);
    }

    /**
     * @var $city \common\models\City;
     * @return array | city districts and neighbourhoods
     */
    protected function getCityDistrictsAndNeighbourhoods($city)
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

}
