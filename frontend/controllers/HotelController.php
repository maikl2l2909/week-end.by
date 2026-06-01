<?php

namespace frontend\controllers;

use common\models\Category;
use common\models\City;
use common\models\Hotel;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;
use common\models\Zoom;
use mirocow\yandexmaps\Map as YandexMap;

class HotelController extends \yii\web\Controller
{
    public function actionCity($slug)
    {
        $this->layout = 'mdc-main';

        $city = City::find()
            ->where(['slug' => $slug])
            ->joinWith(['neighbourhoods', 'cityDistricts'])
            ->one();

        $header = 'Отели в ' . $city->prepositional;

        $hotels = Hotel::find()
            ->joinWith(['business', 'business.businessPhotos'])
            ->where(['business.city_id' => $city->id])
            ->all();

        /**
         * @var $zoom Zoom
         */
        $zoom = Zoom::find()
            ->joinWith('category')
            ->where(['city_id' => $city->id, 'category.name_eng' => 'hotel',])
            ->one();
        $yandexMap = new YandexMap('yandex_map',
            [
                'center' => [$city->lat, $city->lng],
                'zoom' => $zoom ? $zoom->value : ScaleMap::getZoom(ScaleMapInterface::HOMESTEAD),
                'behaviors' => array('default', 'scrollZoom'), // Enable zoom with mouse scroll
                'type' => "yandex#map",
            ],
            ['minZoom' => 9] // Permit zoom only from 9 to 11
        );
        return $this->render('/city/grid-and-map', [
            'city' => $city,
            'header' => $header,
            'hotels' => $hotels,
            'yandexMap' => $yandexMap,
        ]);
    }

    public function actionListing($slug, $citySlug)
    {
        /** @var object $hotel */
        $hotel = Hotel::findOne(['slug' => $slug]);

        return $this->render('/business/listing', [
            'model' => $hotel
        ]);
    }
}
