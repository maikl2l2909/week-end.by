<?php

namespace frontend\controllers;

use common\models\City;
use common\models\Place;
use common\models\Property;

class CountryController extends \yii\web\Controller
{

    public function actionIndex()
    {
        $cities = City::find()
            ->where(['status' => STATUS_ACTIVE])
            ->orderBy('name')
            ->all();

        $randomProperties = Property::find()
            ->where(['status' => STATUS_ACTIVE])
            ->orderBy('rand()')
            ->limit(4)
            ->all();

        $randomPlaces = Place::find()
            ->where(['status' => STATUS_ACTIVE])
            ->orderBy('rand()')
            ->limit(4)
            ->all();

        return $this->render('index', [
            'cities' => $cities,
            'properties' => $randomProperties,
            'places' => $randomPlaces
        ]);
    }

    public function actionView()
    {
        $cities = City::find()->all();

        return $this->render('view', [
            'cities' => $cities,
        ]);
    }

}
