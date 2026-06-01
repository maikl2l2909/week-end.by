<?php

namespace backend\controllers;

use backend\models\search\PaidInvoicesSearch;
use backend\models\search\PeriodSearch;
use common\models\Period;
use Yii;
use common\models\Invoice;
use backend\models\search\InvoiceSearch;
use yii\base\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * InvoiceController implements the CRUD actions for Invoice model.
 */
class InvoiceController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Invoice models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];

        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->render('index-mobile', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }

        \yii\helpers\Url::remember(); // back to previous page (запоминает текущее местоположение, и при вызове $this->back() возвращает сюда)

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists expired Invoice models.
     * @return mixed
     */
    public function actionExpired()
    {
        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query
            ->andWhere(['<', 'due_date', date('Y-m-d')])
            ->andWhere(['paid_at' => null, 'status' => true]);

        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->render('expired-mobile', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }

        \yii\helpers\Url::remember(); // back to previous page (запоминает текущее местоположение, и при вызове $this->back() возвращает сюда)

        return $this->render('expired', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Invoice model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $searchModel = new PeriodSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['invoice_id' => $id]);

        $periods = Period::find()->where(['invoice_id' => $id])->indexBy('id')->all();

        if (Model::loadMultiple($periods, Yii::$app->request->post()) && Model::validateMultiple($periods)) {
            foreach ($periods as $period) {
                $period->save(false);
            }
            return $this->redirect(['view', 'id' => $id]);
        }

        $newPeriod = new Period();
        $newPeriod->invoice_id = $id;

        if ($newPeriod->load(Yii::$app->request->post()) && $newPeriod->save()) {
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('view', [
            'model' => $this->findModel($id),
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'periods' => $periods,
            'newPeriod' => $newPeriod,
        ]);
    }

    /**
     * Creates a new Invoice model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @param $client_id integer
     */
    public function actionCreate($client_id = null)
    {
        $invoice = new Invoice();
        $invoice->scenario = 'create';
        $invoice->client_id = $client_id;

        // Значения по умолчанию
        $invoice->billed_at = date('Y-m-d');
        $invoice->due_date = mktime(0, 0, 0, date("m"), date("d")+3, date("Y"));

        $count = count(Yii::$app->request->post('Period', []));
        $periods = [new Period()];
        for ($i = 1; $i < $count; $i++) {
            $periods[] = new Period();
        }

        if ($invoice->load(Yii::$app->request->post()) && $invoice->save()) {
            if (Model::loadMultiple($periods, Yii::$app->request->post()) && Model::validateMultiple($periods)) {
                foreach ($periods as $period) {
                    $period->invoice_id = $invoice->id;
                    $period->save(false);
                }

                // можно переделать под выбор платёжной системы (eripID)
                // eripID для тестов - 11133001
                if ($invoice->payment_type == Invoice::NAL) {
                    if (YII_ENV_DEV) {
                        Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '11133001']);
                    } else {
                        Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '12878001']);
                    }
                }

                return $this->goBack(); // \yii\helpers\Url::remember();
            }
        } else {
            return $this->render('create', [
                'model' => $invoice,
                'periods' => $periods,
            ]);
        }
    }

    /**
     * Duplicates an Invoice model and creates new based on it.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionDuplicate($id)
    {
        $oldInvoice = $this->findModel($id);
        $oldPeriods = $oldInvoice->periods;

        $invoice = new Invoice();
        $invoice->scenario = 'create';
        $invoice->attributes = $oldInvoice->attributes;
        $invoice->due_date = mktime(0, 0, 0, date("m"), date("d")+3, date("Y"));

        $periods = [];
        foreach ($oldPeriods as $oldPeriod) {
            $period = new Period();
            $period->attributes = $oldPeriod->attributes;
            $periods[] = $period;
        }

        if ($invoice->load(Yii::$app->request->post())) {
            $invoice->paid_at = null;
            $invoice->save();

            $oldInvoice->archive(); // архивирование счёта, с которого клонировали

            if (Model::loadMultiple($periods, Yii::$app->request->post()) && Model::validateMultiple($periods)) {
                foreach ($periods as $period) {
                    $period->invoice_id = $invoice->id;
                    $period->save(false);
                }

                // можно переделать под выбор платёжной системы (eripID)
                // eripID для тестов - 11133001
                if ($invoice->payment_type == Invoice::NAL) {
                    if (YII_ENV_DEV) {
                        Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '11133001']);
                    } else {
                        Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '12878001']);
                    }
                }

                return $this->goBack(); // \yii\helpers\Url::remember();
            }
        } else {
            return $this->render('duplicate', [
                'model' => $invoice,
                'periods' => $periods,
            ]);
        }
    }

    public function actionMassRebill() // (долго выполняется, по-хорошему лучше переделать)
    {
        $check = Yii::$app->request->post('check');

        if (Yii::$app->request->isAjax && $check) {
            $searchModel = new InvoiceSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];
            $dataProvider->query
                ->leftJoin('period', 'invoice.id = period.invoice_id')
                ->andWhere(['<', 'end_date', (new \DateTime)->modify('+3 day')->format('Y-m-d')])
                ->andWhere(['status' => STATUS_ACTIVE])
                ->orderBy('end_date ASC')
            ;

            $dataProvider->pagination = false;
            $oldInvoices = $dataProvider->getModels();

            /**
             * @var $oldInvoices Invoice[]
             */
            foreach ($oldInvoices as $oldInvoice) {
                if (!$oldInvoice->mass_rebill_disable_status) {
                    $invoice = new Invoice();
                    $invoice->scenario = 'create';
                    $invoice->attributes = $oldInvoice->attributes;
                    $invoice->due_date = (new \DateTime)->modify('+3 day')->format('Y-m-d');
                    $invoice->paid_at = null;
                    $invoice->save();

                    $oldInvoice->archive(); // архивирование счёта, с которого клонировали

                    $oldPeriods = $oldInvoice->periods;
                    foreach ($oldPeriods as $oldPeriod) { // создаём новые периоды на основе старых, заменяя срок периода на + 1 месяц
                        $period = new Period();
                        $period->attributes = $oldPeriod->attributes;
                        $period->invoice_id = $invoice->id;
                        $period->start_date = (new \DateTime($oldPeriod->start_date))->modify('+1 month')->format('Y-m-d');
                        $period->end_date = (new \DateTime($oldPeriod->end_date))->modify('+1 month')->format('Y-m-d');
                        $period->save();
                    }

                    // eripID для тестов - 11133001
                    if ($invoice->payment_type == Invoice::NAL) {
                        if (YII_ENV_DEV) {
                            Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '11133001']);
                        } else {
                            Yii::$app->runAction('invoice-system/bill-hutkigrosh', ['invoice' => $invoice, 'eripID' => '12878001']);
                        }
                    }
                }
            }

            Yii::$app->session->setFlash('success-rebill', [
                'body' => "Счета перевысталены.",
                'options' => [
                    'class' => 'alert-success',
                ]
            ]);

            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [200, 'OK', 'reload'];
        }

        return false;
    }

    public function actionDisableForMassRebill()
    {
        $invoiceId = Yii::$app->request->post('id');
        $value = Yii::$app->request->post('value');

        if (Yii::$app->request->isAjax && $invoiceId) {
            $invoice = Invoice::findOne($invoiceId);
            $invoice->updateAttributes(['mass_rebill_disable_status' => $value]);

            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [200, 'OK'];
        }
    }

    /**
     * Updates an existing Invoice model.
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
     * Deletes an existing Invoice model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionArchive($id)
    {
        $this->findModel($id)->archive();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Invoice model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Invoice the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Invoice::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionEndingPeriods()
    {
        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];
        $dataProvider->query
            ->leftJoin('period', 'invoice.id = period.invoice_id')
            ->andWhere(['<', 'end_date', (new \DateTime)->modify('+3 day')->format('Y-m-d')])
            ->andWhere(['status' => STATUS_ACTIVE])
            ->orderBy('end_date ASC')
        ;

        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->render('ending-periods-mobile', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }

        \yii\helpers\Url::remember(); // back to previous page (запоминает текущее местоположение, и при вызове $this->back() возвращает сюда)

        return $this->render('ending-periods', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionPaidInvoices()
    {
        $searchModel = new PaidInvoicesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('paid-invoices', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }
}
