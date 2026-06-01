<?php

namespace console\controllers;

use common\models\City;
use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\Console;
use common\models\Property;
use common\models\PropertyMetroStation;

class PropertyController extends Controller
{
    public function actionFillMetroStationIds()
    {
        $start = microtime(true);
        
        /** @var array */
        $properties = Property::find()
            ->select(['id', 'metro_station_id'])
            ->where(['not', ['metro_station_id' => null]])
            ->asArray()
            ->all()
        ;
        
        foreach ($properties as $property) {
            PropertyMetroStation::create($property['id'], $property['metro_station_id']);
        }
        
        Console::output('Время заполнения станций метро: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionUpdateColumnStreetIdInPropertyTable()
    {
        $start = microtime(true);

        $city = City::find()->all();

        foreach ($city as $cites) {
            \Yii::$app->db
                ->createCommand(new Expression("
            UPDATE property p
            LEFT JOIN street s ON p.address LIKE concat('%', s.name, '%')
            SET street_id = s.id
            WHERE (p.id IN
                    (SELECT id
                    FROM business
                    WHERE city_id = $cites->id))
            "))
                ->execute();
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
