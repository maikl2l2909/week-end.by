<?php

namespace backend\controllers;

use backend\models\search\UniversalBusinessNotUniquePositionSearch;
use common\models\Category;
use common\models\City;
use common\models\UniversalBusinessCategory;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use Yii;
use common\models\BusinessPosition;

class CityPositionController extends Controller
{
    public function actionCountry()
    {
        $cities = City::find()
            ->where(['status' => STATUS_ACTIVE])
            ->orderBy('name')
            ->all();

        $categories = Category::find()->all();

        return $this->render('country', [
            'cities' => $cities,
            'categories' => $categories,
        ]);
    }

    public function actionBusinessUniquePositions($slug, $categoryID)
    {
        $cityModel = City::find()->where(['slug' => $slug, 'status' => STATUS_ACTIVE])->one();
        if (!$cityModel) {
            throw new NotFoundHttpException(\Yii::t('frontend', 'Page not found'));
        }

        $category = Category::findOne($categoryID);

        $positions = BusinessPosition::getUniquePositions($cityModel, $category);

        $sumPricePositions =  BusinessPosition::find()->select(['price'])->where(['city_id' => $cityModel->id, 'category_id' => $categoryID])->andWhere(['unique' => 1])->andWhere(['not', ['business_id' => null]])->sum('price');

        // количество объявлений во вкладке
        $searchModel = new UniversalBusinessNotUniquePositionSearch();
        $countBusinessesInTabNotUniqueFree = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$FREE)->getTotalCount();
        $countBusinessesInTabNotUniquePaid = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$PAID)->getTotalCount();
        $countBusinessesInTabUnique = BusinessPosition::find()->where(['city_id' => $cityModel->id, 'category_id' => $categoryID])->andWhere(['unique' => 1])->andWhere(['not', ['business_id' => null]])->count();

        return $this->render('business-unique-positions', [
            'positions' => $positions,
            'slug' => $slug,
            'cityModel' => $cityModel,
            'categoryID' => $categoryID,
            'sumPricePositions' => $sumPricePositions,
            'countBusinessesInTabUnique' => $countBusinessesInTabUnique,
            'countBusinessesInTabNotUniquePaid' => $countBusinessesInTabNotUniquePaid,
            'countBusinessesInTabNotUniqueFree' => $countBusinessesInTabNotUniqueFree,
            'category' => $category,
        ]);
    }

    public function actionBusinessNotUniquePositionsPaid($slug, $categoryID)
    {
       $cityModel = City::find()->where(['slug' => $slug, 'status' => STATUS_ACTIVE])->one();

       $notUniquePositions = BusinessPosition::find()->joinWith('business')->where(['business_position.city_id' => $cityModel->id])->andWhere(['unique' => 0])->andWhere(['>', 'business_position.price', 0])->andWhere(['>', 'type', 0])->all();

       $category = Category::findOne($categoryID);
       UniversalBusinessCategory::$category_name = $category->name_eng;

       $searchModel = new UniversalBusinessNotUniquePositionSearch();

        // количество объявлений во вкладке
        $countBusinessesInTabNotUniqueFree = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$FREE)->getTotalCount();
        $countBusinessesInTabNotUniquePaid = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$PAID)->getTotalCount();
        $countBusinessesInTabUnique = BusinessPosition::find()->where(['city_id' => $cityModel->id, 'category_id' => $categoryID])->andWhere(['unique' => 1])->andWhere(['not', ['business_id' => null]])->count();

       // сумма цен всех неуникальных(платных) позиций
       $totalCostPositions = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$PAID)->query->sum('position_price');

       // кол-ва позиций на странице (прим. Позиция 600:15   Позиция 1000:21)
       $countsNotUniquePositions = array_count_values(ArrayHelper::map($searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$PAID)->query->all(), 'id', 'position'));
       $countsNotUniquePositionsString = '';

       foreach ($countsNotUniquePositions as $key => $value) {
           $countsNotUniquePositionsString .=  'Позиция ' . $key . ' : ' . $value . ' &nbsp&nbsp&nbsp&nbsp ';
       }

       $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $cityModel->id, $categoryID, BusinessPosition::$PAID);

       return $this->render('business-not-unique-positions-paid', [
           'notUniquePositions' => ArrayHelper::map($notUniquePositions, 'id', 'type'),
           'countsNotUniquePositionsString' => $countsNotUniquePositionsString,
           'slug' => $slug,
           'cityModel' => $cityModel,
           'dataProvider' => $dataProvider,
           'searchModel' => $searchModel,
           'category' => $category,
           'countBusinessesInTabUnique' => $countBusinessesInTabUnique,
           'countBusinessesInTabNotUniquePaid' => $countBusinessesInTabNotUniquePaid,
           'countBusinessesInTabNotUniqueFree' => $countBusinessesInTabNotUniqueFree,
           'totalCostPositions' => $totalCostPositions,
       ]);
    }

   public function actionBusinessNotUniquePositionsFree($slug, $categoryID)
   {
       $cityModel = City::find()->where(['slug' => $slug, 'status' => STATUS_ACTIVE])->one();

       $notUniquePositions = BusinessPosition::find()->joinWith('business')->where(['business_position.city_id' => $cityModel->id])->andWhere(['unique' => 0])->andWhere(['business_position.price' => null])->andWhere(['>', 'type', 0])->all();

       $category = Category::findOne($categoryID);
       UniversalBusinessCategory::$category_name = $category->name_eng;

       $searchModel = new UniversalBusinessNotUniquePositionSearch();

       // количество объявлений во вкладке
       $countBusinessesInTabNotUniqueFree = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$FREE)->getTotalCount();
       $countBusinessesInTabNotUniquePaid = $searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$PAID)->getTotalCount();
       $countBusinessesInTabUnique = BusinessPosition::find()->where(['city_id' => $cityModel->id, 'category_id' => $categoryID])->andWhere(['unique' => 1])->andWhere(['not', ['business_id' => null]])->count();

       // кол-ва позиций на странице (прим. Позиция 600:15   Позиция 1000:21)
       $countsNotUniquePositions = array_count_values(ArrayHelper::map($searchModel->search(null, $cityModel->id, $categoryID, BusinessPosition::$FREE)->query->all(), 'id', 'position'));
       $countsNotUniquePositionsString = '';

       foreach ($countsNotUniquePositions as $key => $value) {
           $countsNotUniquePositionsString .=  'Позиция ' . $key . ' : ' . $value . ' &nbsp&nbsp&nbsp&nbsp ';
       }

       $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $cityModel->id, $categoryID, BusinessPosition::$FREE);

       return $this->render('business-not-unique-positions-free', [
           'notUniquePositions' => ArrayHelper::map($notUniquePositions, 'id', 'type'),
           'slug' => $slug,
           'cityModel' => $cityModel,
           'dataProvider' => $dataProvider,
           'searchModel' => $searchModel,
           'category' => $category,
           'countBusinessesInTabUnique' => $countBusinessesInTabUnique,
           'countBusinessesInTabNotUniquePaid' => $countBusinessesInTabNotUniquePaid,
           'countBusinessesInTabNotUniqueFree' => $countBusinessesInTabNotUniqueFree,
           'countsNotUniquePositionsString' => $countsNotUniquePositionsString,
       ]);
   }
   
    public function actionPositionStatistic($slug, $categoryID)
    {
        $cityModel = \common\models\City::findOne([
            'slug' => $slug,
            'status' => STATUS_ACTIVE,
        ]);
        
        $tableName = (new \common\helpers\CategoryHelper)->getTableNameByCategoryId($categoryID);
        
        $propertiesCountQuery = <<<SQL
SELECT COUNT(*)
FROM {{%business}}
LEFT JOIN {{%{$tableName}}} ON {{%{$tableName}}}.[[business_id]] = {{%business}}.[[id]]
WHERE {{%business}}.[[category_id]] = {{%business_position}}.[[category_id]]
    AND {{%business}}.[[city_id]] = {{%business_position}}.[[city_id]]
    AND {{%business}}.[[status]] = 1
    AND {{%{$tableName}}}.[[position]] = {{%business_position}}.[[type]]
SQL;
        
        $propertiesCount = new \yii\db\Expression("IF({{%business_position}}.[[unique]] = 0, ({$propertiesCountQuery}), 1)");
        $totalClicks = new \yii\db\Expression("IFNULL(SUM({{%position_statistic}}.[[clicks]]) / {$propertiesCount}, 0)");
        $costClicks = new \yii\db\Expression("IFNULL({{%business_position}}.[[price]] / ({$totalClicks}), 0)");
        
        $query = \common\models\BusinessPosition::find()
            ->select('{{%business_position}}.*')
            ->addSelect(['totalClicks' => $totalClicks])
            ->addSelect(['costClicks' => $costClicks])
            ->joinWith('positionStatistic')
            ->where([
                '{{%business_position}}.city_id' => $cityModel->id,
                '{{%business_position}}.category_id' => $categoryID,
            ])
            ->groupBy('{{%business_position}}.id')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'type' => SORT_ASC,
                ],
                'attributes' => [
                    'type',
                    'price',
                    'totalClicks',
                    'costClicks',
                ],
            ],
        ]);
        
        return $this->render('position-statistic', [
            'slug' => $slug,
            'categoryID' => $categoryID,
            'cityModel' => $cityModel,
            'dataProvider' => $dataProvider,
        ]);
   }
}
