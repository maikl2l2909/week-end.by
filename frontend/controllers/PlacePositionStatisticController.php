<?php

namespace frontend\controllers;

class PlacePositionStatisticController extends \yii\web\Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\filters\ContentNegotiator::class,
                'only' => ['update-clicks'],
                'formats' => ['application/json' => \yii\web\Response::FORMAT_JSON],
            ],
            [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => ['update-clicks' => ['post']],
            ],
        ];
    }
    
    public function actionUpdateClicks()
    {
        $placeId = \Yii::$app->request->post('placeId');
        $place = \common\models\Place::findOne($placeId);
        
        if (
            !$placeId
            || !$place
            || !$place->position
            || !$place->business->city_id
        ) {
            return false;
        }
        
        $positionStatistic = \common\models\PositionStatistic::findOne([
            'date' => date('Y-m-d'),
            'city_id' => $place->business->city_id,
            'category_id' => \common\models\Business::CATEGORY_PLACE,
            'position_type' => $place->position,
        ]);
        
        if (!$positionStatistic) {
            $positionStatistic = new \common\models\PositionStatistic;
            $positionStatistic->date = date('Y-m-d');
            $positionStatistic->city_id = $place->business->city_id;
            $positionStatistic->category_id = \common\models\Business::CATEGORY_PLACE;
            $positionStatistic->subcategory_id = $place->place_type_id;
            $positionStatistic->position_type = $place->position;
            $positionStatistic->clicks = 1;
            return $positionStatistic->save();
        }
        
        return $positionStatistic->updateCounters(['clicks' => 1]);
    }
}
