<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 03.10.2017
 * Time: 9:16
 */

namespace frontend\modules\account\controllers;

use common\models\CategoryUser;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\HttpException;
use yii\web\Controller;

class BusinessController extends Controller
{
    public function actionIndex()
    {

        $categories = CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->all();
        $categoryList = ArrayHelper::map($categories, 'id', 'category_id');

        if(in_array('2', $categoryList)) {
            $businessPhotos [] =  [
                'name' => Yii::t('frontend', 'Cafes and Restaurants'),
                'iconFont' => 'restaurant',
                'category' => 'place',
            ];
        }

        if(in_array('1', $categoryList)) {
            $businessPhotos [] =  [
                'name' => Yii::t('frontend', 'Vacation rentals'),
                'iconFont' => 'local_hotel',
                'category' => 'property',
            ];
        }

        if (Yii::$app->user->can('manager')) {
            if (in_array('3', $categoryList)) {
                $businessPhotos [] = [
                    'name' => Yii::t('frontend', 'Stomatology'),
                    'iconFont' => 'local_hospital',
                    'category' => 'stomatology',
                ];
            }
        }

        if (Yii::$app->user->can('manager')) {
            if (in_array('4', $categoryList)) {
                $businessPhotos [] = [
                    'name' => Yii::t('frontend', 'Homesteads'),
                    'iconFont' => 'store_mall_directory',
                    'category' => 'homestead',
                ];
            }
        }

        if (empty($businessPhotos)) {
            $businessPhotos [] = [
                'name' => Yii::t('frontend', 'Settings'),
                'iconFont' => 'settings',
                'category' => '/user/default',
            ];
        }

            return $this->render('index', [
                'businessPhotos' => $businessPhotos,
            ]);

    }

}