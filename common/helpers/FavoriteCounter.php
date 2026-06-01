<?php

namespace common\helpers;

use common\models\Business;

trait FavoriteCounter
{
    /**
     *
     * Метод должен вызываться через AJAX
     * сохраняет информацию о клике на добавление или удаление в избранное:
     * business_id, type operations
     * --
     * основной JS подключается отдельным файлом(favorite.js)
     *
     */
    public function actionFavorite()
    {
        if (\Yii::$app->request->isAjax) {
            $data = \Yii::$app->request->post();
            if (isset($data['businessId']) && isset($data['operation'])) {
                $businessId = (int)$data['businessId'];
                $operation = (int)$data['operation'];
            } else {
                return false;
            }
            if(isset($_COOKIE['favBtn'])) {
                $cookieFavBtn = json_decode($_COOKIE['favBtn']);
            }
            $business = Business::findOne($businessId);
            if (isset($cookieFavBtn) && !empty($cookieFavBtn) && !isset($_COOKIE['favStatus'])) {
                foreach ($cookieFavBtn as $businessId) {
                    $business = Business::findOne($businessId);
                    $business->favorite_counter += 1;
                    $business->save();
                }
            } else {
                if ($operation === 1) {
                    $business->favorite_counter += 1;
                } else {
                    $business->favorite_counter -= 1;
                }
                $business->save();
            }
            setcookie('favStatus', "counted", strtotime(date("Y-m-d H:i:s", strtotime("+1 year"))), '/');
        } else {
            $this->goHome();
        }
    }
}
