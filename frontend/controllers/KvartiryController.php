<?php

namespace frontend\controllers;

use common\models\City;
use common\models\Page;
use common\models\Property;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class KvartiryController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $this->layout = 'kvartiry';

        $cityIds = City::find()->select('id')->where(['status' => STATUS_ACTIVE])->indexBy('id')->column();

        $query = Property::find()->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityIds])
            ->joinWith('business')
            ->with('business.businessPhotos')
            ->with('business.city')
            ->orderBy('business.city_id ASC, position ASC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $properties = $dataProvider->getModels();
        return $this->render('index', [
            'pagination' => $dataProvider->pagination,
            'properties' => $properties,
        ]);
    }

    public function actionOferta()
    {
        $this->layout = 'kvartiry-non-fluid';

        $model = Page::find()->where(['slug'=> 'kvartiry-oferta', 'status'=>Page::STATUS_PUBLISHED])->one();

        if (!$model) {
            throw new NotFoundHttpException(\Yii::t('frontend', 'Page not found'));
        }

        $viewFile = $model->view ?: 'view';
        return $this->render($viewFile, ['model'=>$model]);
    }

    public function actionOplata()
    {
        $this->layout = 'kvartiry-non-fluid';

        $model = Page::find()->where(['slug'=> 'kvartiry-oplata', 'status'=>Page::STATUS_PUBLISHED])->one();
        if (!$model) {
            throw new NotFoundHttpException(\Yii::t('frontend', 'Page not found'));
        }

        $viewFile = $model->view ?: 'view';
        return $this->render($viewFile, ['model'=>$model]);
    }

}
