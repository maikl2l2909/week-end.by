<?php

namespace frontend\modules\account\controllers;

use Yii;
use yii\web\HttpException;

class WelcomeController extends \yii\web\Controller
{
    private $businessPhotos = [];

    private $businessPhotoBasePath = 'img/business/';

    public $layout = '/main-non-fluid';

    public function actionIndex()
    {
        if(!Yii::$app->getUser()->isGuest) {
            $this->businessPhotos = [
                [
                    'name' => Yii::t('frontend', 'Cafes and Restaurants'),
                    'iconFont' => 'restaurant',
                    'category' => 'place',
                ],
                [
                    'name' => Yii::t('frontend', 'Stomatology'),
                    'iconFont' => 'local_hospital',
                    'category' => 'stomatology',
                ],
                [
                    'name' => Yii::t('frontend', 'Vacation rentals'),
                    'iconFont' => 'local_hotel',
                    'category' => 'property',
                ],

            ];

            return $this->render('index', [
                'businessPhotos' => $this->businessPhotos,
            ]);
        } else {
            return $this->redirect('404');
        }
    }
}
