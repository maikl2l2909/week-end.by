<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;

use common\models\Complaint;

class ComplaintController extends Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::className(),
                'only' => ['create'],
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'create'   => ['POST'],
                ],
            ],
        ];
    }
    
    public function actionCreate()
    {
        $model = new Complaint;
        
        $data = ['Complaint' => Yii::$app->request->post()];
        
        return ['status' => ($model->load($data) && $model->save(false)) ? 200 : 500];
    }
}
