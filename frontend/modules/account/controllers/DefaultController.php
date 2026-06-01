<?php

namespace frontend\modules\account\controllers;

use frontend\modules\account\models\search\BusinessSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Default controller for the `account` module
 */
class DefaultController extends Controller
{
    public $layout = 'common-bootstrap-4';

    /**
     * Renders the index view for the module
     * @return string
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionIndex()
    {
        //$this->layout = '/main-non-fluid';

        if(\Yii::$app->user->id != null) {
            $searchModel = new BusinessSearch();
            $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
            $dataProvider->query->where([
                'client_id' => \Yii::$app->user->identity->client->id,
            ]);

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }
}
