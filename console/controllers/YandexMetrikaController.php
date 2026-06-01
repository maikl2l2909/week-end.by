<?php

namespace console\controllers;

use backend\models\search\UniversalBusinessNotUniquePositionSearch;
use common\models\Business;
use common\models\BusinessPosition;
use common\models\Category;
use common\models\City;
use common\models\StatisticsCityCategory;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;

class YandexMetrikaController extends \yii\console\Controller
{
    public $yandexMetrikaService;
    
    public function __construct($id, $module, \backend\models\YandexMetrikaService $yandexMetrikaService, $config = [])
    {
        parent::__construct($id, $module, $config);
        
        $this->yandexMetrikaService = $yandexMetrikaService;
    }
    
    public function afterAction($action, $result)
    {
        $result = parent::afterAction($action, $result);
        
        $wastedTime = microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
        $consoleOutput = sprintf('Wasted time: %.2F sec', round($wastedTime, 2));
        \yii\helpers\Console::output($consoleOutput);
        
        return $result;
    }
    
    public function actionUpdateConversionRates($startDate = null, $endDate = null)
    {
        $cities = (new \yii\db\Query)
            ->from('city')
            ->select(['slug', 'id'])
            ->indexBy('id')
            ->column()
        ;
        
        $goalId = \Yii::$app->params['yandexMetrika']['goalId'];
        
        foreach ($cities as $cityId => $citySlug) {
            $data = $this->yandexMetrikaService->getDailyReport($citySlug, $goalId, $startDate, $endDate);
            
            foreach ($data as $item) {
                $yandexMetrikaConversions = \backend\models\YandexMetrikaConversions::findOne([
                    'date' => $item['date'],
                    'city_id' => $cityId,
                ]) ?? new \backend\models\YandexMetrikaConversions;
                
                $yandexMetrikaConversions->date = $item['date'];
                $yandexMetrikaConversions->city_id = $cityId;
                $yandexMetrikaConversions->conversion_rate = $item['conversion_rate'];
                
                if (!$yandexMetrikaConversions->save()) {
                    throw new \yii\db\Exception(
                        sprintf(
                            'Не удалось записать данные в таблицу %s. Проверьте правила валидации модели %s',
                            \backend\models\YandexMetrikaConversions::tableName(),
                            \backend\models\YandexMetrikaConversions::class
                        )
                    );
                }
            }
        }
    }

    public function actionUpdateStatisticsCityCategory($startDate = null, $endDate = null)
    {
        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        foreach ($cities as $city) {
            StatisticsCityCategory::insertNextRows($city->id);
        }

        $goalId = \Yii::$app->params['yandexMetrika']['goalId'];

        $activeCategories = ArrayHelper::getColumn(Category::find()->where(['status' => STATUS_ACTIVE])->all(), 'id');
        $urlCategoryNames = [
            Business::CATEGORY_PROPERTY => 'kvartiry-na',
            Business::CATEGORY_STOMATOLOGY => 'stomatology',
            Business::CATEGORY_HOMESTEAD => 'homestead',
            Business::CATEGORY_CAFE => 'cafe',
            Business::CATEGORY_RESTORANY => 'restorany',
        ];

        $urlCategoryNames = array_intersect_key($urlCategoryNames,array_flip($activeCategories));

        foreach ($cities as $city) {
            foreach ($urlCategoryNames as $category_id => $urlCategoryName) {
                $data = $this->yandexMetrikaService->getDailyVisitsReport($city->slug, $goalId, $startDate, $endDate, $urlCategoryName);

                foreach ($data as $item) {
                    $statisticsCityCategory = StatisticsCityCategory::findOne([
                            'date' => $item['date'],
                            'city_id' => $city->id,
                            'category_id' => $category_id,
                        ]) ?? new StatisticsCityCategory;

                    $statisticsCityCategory->date = $item['date'];
                    $statisticsCityCategory->city_id = $city->id;
                    $statisticsCityCategory->category_id = $category_id;
                    $statisticsCityCategory->goal_visits = $item['goal_visits'];
                    $statisticsCityCategory->visits = $item['visits'];

                    if (!$statisticsCityCategory->save()) {
                        throw new \yii\db\Exception(
                            sprintf(
                                'Не удалось записать данные в таблицу %s. Проверьте правила валидации модели %s',
                                StatisticsCityCategory::tableName(),
                                StatisticsCityCategory::class
                            )
                        );
                    }
                }
            }
        }

    }


    public function actionUpdateActiveBusinessCount()
    {
        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();
        $activeCategories = Category::find()->where(['status' => STATUS_ACTIVE])->all();

        foreach ($cities as $city) {
            foreach ($activeCategories as $activeCategory) {
                // количество всего/платных объявлений
                try {
                    $searchModel = new UniversalBusinessNotUniquePositionSearch();
                    $countBusinessesInTabNotUniquePaid = $searchModel->search(null, $city->id, $activeCategory->id, BusinessPosition::$PAID);
                    $countBusinessesInTabNotUniqueFree = $searchModel->search(null, $city->id, $activeCategory->id, BusinessPosition::$FREE);
                    $countBusinessesInTabUnique = BusinessPosition::find()
                        ->where(['city_id' => $city->id, 'category_id' => $activeCategory->id])
                        ->andWhere(['unique' => 1])
                        ->andWhere(['not', ['business_id' => null]]);

                    $paidListings = $countBusinessesInTabNotUniquePaid->getTotalCount() + $countBusinessesInTabUnique->count();
                    $totalListings = $paidListings + $countBusinessesInTabNotUniqueFree->getTotalCount();
                    $positionsCost = $countBusinessesInTabNotUniquePaid->query->sum('position_price') + $countBusinessesInTabUnique->sum('price');
                } catch (\Exception $exception) {
                    $paidListings = 0;
                    $positionsCost = 0;
                    $totalListings = 0;
                }

                \Yii::$app->db
                    ->createCommand()
                    ->update('{{%statistics_city_category}}', [
                        'paid_listings' => $paidListings,
                        'total_listings' => $totalListings,
                        'positions_cost' => $positionsCost,
                    ], [
                        'city_id' => $city->id,
                        'date' => (new \DateTime)->modify('yesterday')->format('Y-m-d'),
                        'category_id' => $activeCategory->id,
                    ])
                    ->execute()
                ;
            }
        }
    }
}
