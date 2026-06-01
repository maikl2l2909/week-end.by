<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;

use common\models\City;
use common\models\Category;
use common\models\FilterLinks;
use common\models\PlaceType;

class FilterLinksController extends Controller
{
    public function actionIndex($citySlug, $categorySlug, $alias)
    {
        $city = City::findOne([
            'slug'   => $citySlug,
            'status' => STATUS_ACTIVE,
        ]);

        if (null === $city) {
            throw new NotFoundHttpException(
                Yii::t('frontend', 'Page not found')
            );
        }

        $placeTypeList = PlaceType::getList();

        // cafe|restorany -> place
        $controllerName = str_replace($placeTypeList, 'place', $categorySlug);

        $category = Category::findOne([
            'name_eng' => $controllerName,
        ]);

        if (null === $category) {
            throw new NotFoundHttpException(
                Yii::t('frontend', 'Page not found')
            );
        }

        $queryFilterLink = FilterLinks::find()
            ->where([
                'city_id'     => $city->id,
                'category_id' => $category->id,
                'alias'       => $alias,
                'status'      => STATUS_ACTIVE,
            ]);

        if ($businessTypeId = array_search($categorySlug, $placeTypeList)) {
            $queryFilterLink->andWhere([
                'business_type_id' => $businessTypeId, // cafe — 1, restorany — 2, ...
            ]);
        }


        $filterLink = $queryFilterLink->one();

        if (null === $filterLink) {
            throw new NotFoundHttpException(
                Yii::t('frontend', 'Page not found')
            );
        }

        /////////////////////////////////////////////
        ///// ПОДСЧЁТ КЛИКОВ ПО БЫСТРЫМ ССЫЛКАМ /////
        /////////////////////////////////////////////

        // Безопасное получение куки
        $linkText = filter_input(INPUT_COOKIE, 'link_text');

        // Если link_text быстрой ссылки совпадает с анкором нажатой ссылки
        if ($filterLink->link_text === $linkText) {

            // Обновим счётчик
            $filterLink->updateCounters(['click_counter' => 1]);

            // Удалим куку
            setcookie('link_text', null, time() - 3600);
        }

        // ----------------------------------------------------------------


        $params = ArrayHelper::getValue($filterLink, 'query_params');

        return $this->run("{$controllerName}/city", [
            'citySlug' => $citySlug,
            'placeTypeId' => $filterLink->business_type_id,
            'params' => $params,
        ]);
    }
}