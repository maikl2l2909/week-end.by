<?php

namespace frontend\controllers;

use common\models\MetricPhoneClick;

class PropertyPositionStatisticController extends \yii\web\Controller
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
        $propertyId = \Yii::$app->request->post('propertyId');
        $property = \common\models\Property::findOne($propertyId);
        
        if (
            !$propertyId
            || !$property
            || !$property->position
            || !$property->business->city_id
        ) {
            return false;
        }

        $userClicksShowPhonesOnThisBusinessToday =  MetricPhoneClick::find()
            ->select('business_id')
            ->where(['ip' => inet_pton(\Yii::$app->request->userIP)])
            ->andWhere([
                'between',
                'created_at',
                (new \DateTime())->modify('-1 day')->format('U'),
                (new \DateTime())->format('U')
            ])
            ->andWhere(['business_id' => $property->business_id])
            ->distinct()
            ->count();
        
        $positionStatistic = \common\models\PositionStatistic::findOne([
            'date' => date('Y-m-d'),
            'city_id' => $property->business->city_id,
            'category_id' => \common\models\Business::CATEGORY_PROPERTY,
            'position_type' => $property->position,
        ]);
        
        if (!$positionStatistic) {
            $positionStatistic = new \common\models\PositionStatistic;
            $positionStatistic->date = date('Y-m-d');
            $positionStatistic->city_id = $property->business->city_id;
            $positionStatistic->category_id = \common\models\Business::CATEGORY_PROPERTY;
            $positionStatistic->position_type = $property->position;
            $positionStatistic->clicks = 1;
            return $positionStatistic->save();
        }

        if ($userClicksShowPhonesOnThisBusinessToday == 0) {
            return $positionStatistic->updateCounters(['clicks' => 1]);
        } else {
            return false;
        }
    }
}
