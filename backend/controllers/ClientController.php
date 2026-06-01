<?php

namespace backend\controllers;

use common\models\ClientPhone;
use common\models\Invoice;
use Yii;
use common\models\Client;
use common\models\Property;
use common\models\Category;
use backend\models\search\ClientSearch;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Inflector;

/**
 * ClientController implements the CRUD actions for Client model.
 */
class ClientController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Client models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Client model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $categories = Category::find()->hasNoChildren()->all();
        foreach ($categories as $key => $category) {
            $businessName = Inflector::classify($category->name_eng);

            $propertyDataProvider[$key] = new ActiveDataProvider([
                'query' => call_user_func_array(['\\common\\models\\' . $businessName, 'find'], [])->where(['business.client_id' => $id,])->joinWith('business'),
            ]);
        }

        $phoneModels = new ActiveDataProvider([
            'query' => ClientPhone::find()->where(['client_id' => $id]),
            'pagination' => false
        ]);

        $invoiceModels = new ActiveDataProvider([
            'query' => Invoice::find()->where(['client_id' => $id]),
            'pagination' => false
        ]);

        \yii\helpers\Url::remember(); // back to previous page (запоминает текущее местоположение, и при вызове $this->back() возвращает сюда)

        return $this->render('view', [
            'client' => $this->findModel($id),
            'propertyDataProvider' => $propertyDataProvider,
            'phoneModels'    => $phoneModels,
            'invoiceModels' => $invoiceModels,
        ]);
    }

    /**
     * Creates a new Client model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Client();

        $count = count(Yii::$app->request->post('ClientPhone', []));
        $clientPhones = [new ClientPhone()];
        for($i = 1; $i < $count; $i++) {
            $clientPhones[] = new ClientPhone();
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->save();

            if (Model::loadMultiple($clientPhones, \Yii::$app->request->post()) && Model::validateMultiple($clientPhones)) {
                foreach ($clientPhones as $clientPhone) {
                    $clientPhone->client_id = $model->id;
                    $clientPhone->save();
                }
            }
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $clientPhoneModels = [new ClientPhone];
            return $this->render('create', [
                'model' => $model,
                'clientPhoneModels' => $clientPhoneModels,
            ]);
        }
    }

    /**
     * Updates an existing Client model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Client model.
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
     * Finds the Client model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Client the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Client::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
