<?php

namespace backend\controllers;

use backend\services\YandexDirectService;
use Yii;
use backend\models\YandexDirectCampaigns;
use backend\models\search\YandexDirectCampaignsSearch;
use yii\filters\ContentNegotiator;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * YandexDirectCampaignsController implements the CRUD actions for YandexDirectCampaigns model.
 */
class YandexDirectCampaignsController extends Controller
{
    public $yandexDirectService;

    public function __construct($id, $module, YandexDirectService $yandexDirectService, $config = [])
    {
        parent::__construct($id, $module, $config);

        $this->yandexDirectService = $yandexDirectService;
    }

    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::class,
                'only' => ['update'],
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            [
                'class' => VerbFilter::class,
                'actions' => [
                    'update' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all YandexDirectCampaigns models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new YandexDirectCampaignsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdate()
    {
        $attributeId = Yii::$app->request->post('attributeId');
        $attributeName = Yii::$app->request->post('attributeName');
        $attributeValue = Yii::$app->request->post('attributeValue');

        $yandexDirectCampaigns = YandexDirectCampaigns::findOne($attributeId);
        $yandexDirectCampaigns->{$attributeName} = $attributeValue;

        if ($yandexDirectCampaigns->validate() && $yandexDirectCampaigns->save()) {
            return [
                'status_code' => 200,
                'reason_phrase' => 'OK',
            ];
        }

        throw new BadRequestHttpException;
    }

    public function actionRefresh()
    {
        $campaigns = $this->yandexDirectService->getCampaigns();

        /**
         * @var string $userLogin
         * @var \Biplane\YandexDirect\Api\V5\Contract\CampaignGetItem[] $list
         */
        foreach ($campaigns as $userLogin => $list) {

            /** @var $item \Biplane\YandexDirect\Api\V5\Contract\CampaignGetItem */
            foreach ($list as $item) {
                $yandexDirectCampaigns = YandexDirectCampaigns::findOne([
                        'campaign_id' => $item->getId(),
                    ]) ?? new YandexDirectCampaigns;

                $yandexDirectCampaigns->campaign_id = $item->getId();
                $yandexDirectCampaigns->name = $item->getName();

                if (!$yandexDirectCampaigns->save()) {
                    throw new \RuntimeException('Ошибка при сохранении или обновлении рекламной '
                        . 'кампании Яндекс.Директ. Проверьте правила валидации '
                        . 'в \backend\models\YandexDirectCampaigns');
                }
            }
        }

        $this->redirect(['index']);
    }
}
