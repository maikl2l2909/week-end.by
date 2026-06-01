<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 02.07.2018
 * Time: 9:31
 */

namespace console\controllers;

use common\models\Business;
use common\models\BusinessPosition;
use common\models\Category;
use common\models\City;
use yii\console\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;

class PositionController extends Controller
{
    public function actionCreate()
    {
        $start = microtime(true);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();
        $businessCategories = Category::find()->orderBy('name')->all();

        /**
         * @var $businessCategories Category []
         * @var $cities City []
         * */

        foreach ($cities as $city) {

            foreach ($businessCategories as $businessCategory) {

                $businesses = Business::find()
                    ->addSelect('business.id , ' . $businessCategory->name_eng . '.position')
                    ->where(['status' => STATUS_ACTIVE, 'category_id' => $businessCategory->id])
                    ->andWhere(['city_id' => $city->id])
                    ->andWhere(['not', [$businessCategory->name_eng . '.position' => null]])
                    ->joinWith($businessCategory->name_eng, false)
                    ->asArray()
                    ->all();

                $positions = ArrayHelper::map($businesses, 'id', 'position');

                $countUnique = array_count_values($positions);

                $uniquePositions = array_keys($countUnique, 1);

                sort($uniquePositions);

                if (!$uniquePositions) {
                    $numberLastPosition = 24;
                    $numberFirstPosition = 1;
                } else {
                    rsort($uniquePositions);
                    $numberLastPosition = $uniquePositions[0];
                    sort($uniquePositions);
                    $numberFirstPosition = $uniquePositions[0];
                }


                // на случай, если позиции типа 900, 1000, 1500 будут в 1 кол-ве в городе (посчитаются как уникальныые) и если позиций меньше 24, то создадим 24 на город
                if ($numberLastPosition >= 100 || $numberLastPosition < 24) {
                    $numberLastPosition = 32;
                }

                if ($numberFirstPosition > 1) {
                    $numberFirstPosition = 1;
                }
                // cоздание уникальных позиций
                for ($startPosition = $numberFirstPosition; $startPosition <= $numberLastPosition; $startPosition++) {
                    if ($startPosition == 0) {
                        continue;
                    }

                    // cоздание уникальных позиций
                    //foreach ($uniquePositions as $typePosition) {
                    if (BusinessPosition::find()->where(['city_id' => $city->id])->andWhere(['category_id' => $businessCategory->id, 'type' => $startPosition])->one() == null) {
                        $position = new BusinessPosition();
                        $position->city_id = $city->id;
                        $position->category_id = $businessCategory->id;
                        $position->type = $startPosition;
                        $position->unique = 1;
                        $business = Business::find()
                            ->addSelect('business.*, ' . $businessCategory->name_eng . '.position')
                            ->joinWith($businessCategory->name_eng)
                            ->where(['status' => STATUS_ACTIVE, 'category_id' => $businessCategory->id])
                            ->andWhere(['city_id' => $city->id])
                            ->andWhere([$businessCategory->name_eng . '.position' => $startPosition])
                            ->one();
                        if ($business) {
                            $position->business_id = $business->id;
                        }
                        $position->save();
                    }
                    //}
                }

                // создание неуникальных позиций
                $notUniquePositions = array_diff(array_keys($countUnique),$uniquePositions);
                if ($notUniquePositions) {
                    foreach ($notUniquePositions as $key => $value) {
                        if (BusinessPosition::find()->where(['city_id' => $city->id])->andWhere(['category_id' => $businessCategory->id, 'type' => $value])->one() == null) {
                            $position = new BusinessPosition();
                            $position->city_id = $city->id;
                            $position->category_id = $businessCategory->id;
                            $position->type = $value;
                            $position->unique = 0;
                            $position->save();
                        }
                    }
                }

            }

        }

        Console::output('Время создания позиций во всех городах всех категорий выполнена за ' . round(microtime(true) - $start, 2) . ' сек');
    }
}