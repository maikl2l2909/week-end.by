<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 27.07.2018
 * Time: 11:22
 */

namespace frontend\helpers;

use Yii;

/**
 * Class CitySearch
 * @package frontend\helpers
 * @param $dataProvider
 */
class BusinessFilterSearch
{
    public static function getButtonText($businessTotalCount, $queryParams)
    {
        $paramsForSearch = $queryParams;
        unset($paramsForSearch['citySlug']);
        unset($paramsForSearch['placeTypeId']);

        if ($paramsForSearch || Yii::$app->request->isAjax) {
            $countAdverts = $businessTotalCount;
        } else {
            $countAdverts = null;
        }

        $buttonSearchText = Yii::t('frontend', 'Find');
        if ($countAdverts === 0) {
            $buttonSearchText = 'Ничего не найдено.';
        }
        if ($countAdverts > 0) {
            $buttonSearchText = 'Показать ' . $countAdverts . ' ' . Yii::t('common', '{advertsCount, plural, one{advert} other{adverts}}', ['advertsCount' => $countAdverts]);
        }

        return $buttonSearchText;
    }

    public static function getBusinessSearchParams($citySlug, $params = [])
    {
        if (Yii::$app->request->isAjax) {
            $params = Yii::$app->request->post();
            $advertSearchParams = array_merge(['citySlug' => $citySlug], $params);
        } else {
            if (!empty($params)) {
                parse_str($params, $advertSearchParams);
                $advertSearchParams = array_merge(['citySlug' => $citySlug], $advertSearchParams);
            } else {
                $advertSearchParams = Yii::$app->request->queryParams;
            }
        }

        return $advertSearchParams;
    }
}