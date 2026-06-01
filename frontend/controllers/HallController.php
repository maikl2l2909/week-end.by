<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;

use common\models\City;
use common\models\Business;
use frontend\models\search\HallSearch;
use common\helpers\Metric;
use common\models\Place;
use yii\web\NotFoundHttpException;
use common\models\Homestead;

class HallController extends Controller
{
    use Metric;
    
    public function actionCity($citySlug)
    {
        $city = City::findOne([
            'slug' => $citySlug,
        ]);
        
        if (null === $city) {
            throw new NotFoundHttpException(
                Yii::t('frontend', 'Page not found')
            );
        }
        
        $dataProvider = (new HallSearch)->search(Yii::$app->request->queryParams, $city);
        $dataProvider->pagination->pageSize = $city->ads_per_page;
        
        /**
         * @todo Перед передачей в представление проверить на наличие
         *       интерфейса, который задаёт общие поля для типов бизнеса.
         */
        $models = array_map(function (Business $business) {
            return $business->{ $business->getTypeName() };
        }, $dataProvider->getModels());
        
        $this->saveClickPositionsToSession($dataProvider, $models);
        
        //
        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');

        if ($statusBtn == 'mapBtnDown') {
            $mapBtnActive = 'style="display:block"';
            $listBtnActive = 'style="display:none"';
            $tab2Active = 'tab-active';
            $tab1Active = '';
        }
        if ($statusBtn == 'listBtnDown') {
            $mapBtnActive = '';
            $listBtnActive = 'style="display:block"';
            $tab2Active = '';
            $tab1Active = 'tab-active';
        }
        if ($statusBtn == null) {
            $mapBtnActive = 'style="display:block"';
            $listBtnActive = 'style="display:block"';
            $tab2Active = '';
            $tab1Active = 'tab-active';
        }

        $viewParam = [
            'mapBtnActive' => $mapBtnActive,
            'listBtnActive' => $listBtnActive,
            'tab2Active' => $tab2Active,
            'tab1Active' => $tab1Active,
        ];
        //
        
        return $this->render('city', [
            'city'       => $city,
            'models'     => $models,
            'pagination' => $dataProvider->pagination,
            'viewParam'  => $viewParam,
        ]);
    }
    
    public function actionListing($citySlug, $hallSlug)
    {
        $city = City::findOne([
            'slug' => $citySlug,
            'status' => STATUS_ACTIVE,
        ]);
        
        if (null === $city) {
            throw new NotFoundHttpException(
                Yii::t('frontend', 'Page not found')
            );
        }
        
        $place = Place::find()
            ->joinWith('business')
            ->where([
                'slug' => $hallSlug,
                '{{%business}}.status' => STATUS_ACTIVE,
            ])
            ->one();
        
        if ($place) {
            return $this->run('place/listing', [
                'placeTypeId' => $place->place_type_id,
                'placeSlug' => $place->slug,
            ]);
        }
        
        $homestead = Homestead::find()
            ->joinWith('business')
            ->where([
                'slug' => $hallSlug,
                '{{%business}}.status' => STATUS_ACTIVE,
            ])
            ->one();
        
        if ($homestead) {
            return $this->run('homestead/listing', [
                'slug' => $homestead->slug,
            ]);
        }
        
        throw new NotFoundHttpException(
            Yii::t('frontend', 'Page not found')
        );
    }
}
