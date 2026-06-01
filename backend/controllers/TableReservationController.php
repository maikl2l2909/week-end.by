<?php

namespace backend\controllers;

use common\models\Place;
use Yii;
use common\models\TableReservation;
use backend\models\search\TableReservationSearch;
use yii\base\Response;
use yii\filters\ContentNegotiator;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TableReservationController implements the CRUD actions for TableReservation model.
 */
class TableReservationController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::className(),
                'only' => ['update-status'],
                'formats' => ['application/json' => \yii\web\Response::FORMAT_JSON]
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                    'update-status' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all TableReservation models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TableReservationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->setSort(['defaultOrder' => ['id' => SORT_DESC]]);

        /* push-уведомление */
        $notification = false;
        if (Yii::$app->request->get()) {
            $countReservation = Yii::$app->request->get('countReservation');
            $currentCountReservation = $dataProvider->getTotalCount();
            if ($countReservation < $currentCountReservation) {
                $notification = true;
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'notification' => $notification,
        ]);
    }

    /**
     * Displays a single TableReservation model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TableReservation model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new TableReservation(['scenario' => TableReservation::SCENARIO_RESERVATION_MANAGER]);

        $placeList = Place::find()->joinWith('business')->select(['place.id', 'place.name', 'place.address', 'place.business_id'])->indexBy('id')->where(['business.status' => 1])->asArray()->all();

        if ($model->load(Yii::$app->request->post())) {
            $model->reservation_date = strtotime(Yii::$app->request->post('TableReservation')['reservation_date']);
            $model->save();
            return $this->redirect('index');
        } else {
            return $this->render('create', [
                'model' => $model,
                'placeList' => $placeList,
            ]);
        }
    }

    /**
     * Updates an existing TableReservation model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $placeList = Place::find()->joinWith('business')->select(['place.id', 'place.name', 'place.address', 'place.business_id'])->indexBy('id')->where(['business.status' => 1])->asArray()->all();

        if ($model->load(Yii::$app->request->post())) {
            $model->reservation_date = strtotime(Yii::$app->request->post('TableReservation')['reservation_date']);
            if($model->status == TableReservation::TO_PAY) {
                $model->confirm_date = time();
            }
            $model->save();
            return $this->redirect('index');
        } else {
            return $this->render('update', [
                'model' => $model,
                'placeList' => $placeList,
            ]);
        }
    }

    /**
     * Deletes an existing TableReservation model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $model->updateAttributes([
            'status' => STATUS_DELETED,
        ]);

        return $this->redirect(['index']);
    }

    /**
     * Finds the TableReservation model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TableReservation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TableReservation::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionCopy()
    {
        $reservation = TableReservation::findOne(Yii::$app->request->get('id'));
        $model = new TableReservation(['scenario' => TableReservation::SCENARIO_RESERVATION_MANAGER]);

        $model->user_name = $reservation->user_name;
        $model->user_phone = $reservation->user_phone;
        $model->reservation_date = $reservation->reservation_date;
        $model->guests = $reservation->guests;
        $model->comment = $reservation->comment;
        $model->ip = $reservation->ip;

        $placeList = Place::find()->joinWith('business')->select(['place.id', 'place.name', 'place.address', 'place.business_id'])->indexBy('id')->where(['business.status' => 1])->asArray()->all();

        if ($model->load(Yii::$app->request->post())) {
            $model->reservation_date = strtotime(Yii::$app->request->post('TableReservation')['reservation_date']);
            if($model->status == TableReservation::TO_PAY) {
                $model->confirm_date = time();
            }
            $model->save();
            return $this->redirect('index');
        } else {
            return $this->render('create', [
                'model' => $model,
                'placeList' => $placeList,
            ]);
        }
    }

    public function actionUpdateStatus()
    {
        $id    = Yii::$app->request->post('id');
        $value = Yii::$app->request->post('value');

        $model = TableReservation::findOne($id);

        $model->updateAttributes(['status' => $value]);

        if($value == TableReservation::TO_PAY) {
            $model->updateAttributes(['confirm_date' => time()]);
        }
    }
}
