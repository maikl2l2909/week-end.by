<?php

namespace frontend\controllers;

use common\models\Place;
use common\models\Property;
use yii\web\Controller;

class FavoriteController extends Controller
{
    public function actionIndex()
    {
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        $favoritePropertyIdArray = json_decode($favBtn);

        if ($favoritePropertyIdArray) {
            $properties = Property::find()->where(['business_id' => $favoritePropertyIdArray])->joinWith('business')->orderBy('business.city_id')->all();
            $places = Place::find()->where(['business_id' => $favoritePropertyIdArray])->joinWith('business')->orderBy('business.city_id')->all();
        }

        // Массив BUSINESS ID добавленных в избранное
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn)
            ? $favoriteArray = json_decode($favBtn)
            : $favoriteArray = [];

        return $this->render('index', [
            'properties' => $properties ?? [],
            'places' => $places ?? [],
            'favoriteArray' => $favoriteArray,
        ]);
    }
}
