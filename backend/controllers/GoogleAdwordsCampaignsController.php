<?php

namespace backend\controllers;

use backend\services\GoogleAdWordsService;
use Yii;
use backend\models\GoogleAdwordsCampaigns;
use backend\models\search\GoogleAdwordsCampaignsSearch;
use yii\filters\ContentNegotiator;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * GoogleAdwordsCampaignsController implements the CRUD actions for GoogleAdwordsCampaigns model.
 */
class GoogleAdwordsCampaignsController extends Controller
{
    public $googleAdWordsService;

    public function __construct($id, $module, GoogleAdWordsService $googleAdWordsService, $config = [])
    {
        parent::__construct($id, $module, $config);

        $this->googleAdWordsService = $googleAdWordsService;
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
     * Lists all GoogleAdwordsCampaigns models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new GoogleAdwordsCampaignsSearch();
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

        $googleAdWordsCampaign = GoogleAdwordsCampaigns::findOne($attributeId);
        $googleAdWordsCampaign->{$attributeName} = $attributeValue;

        if ($googleAdWordsCampaign->validate() && $googleAdWordsCampaign->save()) {
            return [
                'status_code' => 200,
                'reason_phrase' => 'OK',
            ];
        }

        throw new BadRequestHttpException;
    }

    public function actionRefresh()
    {
        $campaigns = $this->googleAdWordsService->getCampaigns();

        foreach ($campaigns as $campaign) {
            $googleAdWordsCampaign = GoogleAdwordsCampaigns::findOne([
                    'campaign_id' => $campaign->getId(),
                ]) ?? new GoogleAdwordsCampaigns;

            $googleAdWordsCampaign->campaign_id = $campaign->getId();
            $googleAdWordsCampaign->name = $campaign->getName();

            if (!$googleAdWordsCampaign->save()) {
                throw new \RuntimeException('Ошибка при сохранении или обновлении рекламной '
                    . 'кампании Google AdWords. Проверьте правила валидации '
                    . 'в \backend\models\GoogleAdwordsCampaigns');
            }
        }

        $this->redirect(['index']);
    }
}
