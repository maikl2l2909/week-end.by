<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 25.11.2019
 * Time: 10:59
 */

namespace console\controllers;

use backend\services\GoogleAdWordsService;
use backend\services\YandexDirectService;
use common\components\NbrbExchangeRates;
use common\components\UpdateCaseBuilder;
use common\models\Category;
use common\models\City;
use common\models\StatisticsCityCategory;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;
use DateTime;
use yii\db\Connection;
use Yii;

class StatisticsCityCategoryController extends \yii\console\Controller
{
    /**
     * @var GoogleAdWordsService $googleAdWordsService
     * @var YandexDirectService $yandexDirectService
     */
    public $googleAdWordsService,
            $yandexDirectService;

    /**
     * Внедрим зависимости через конструктор
     *
     * @param string $id
     * @param \yii\base\Module $module
     * @param GoogleAdWordsService $googleAdWordsService
     * @param YandexDirectService $yandexDirectService
     * @param array $config
     */
    public function __construct(
        $id,
        $module,
        GoogleAdWordsService $googleAdWordsService,
        YandexDirectService $yandexDirectService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);

        $this->googleAdWordsService = $googleAdWordsService;
        $this->yandexDirectService = $yandexDirectService;

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();
        foreach ($cities as $city) {
            StatisticsCityCategory::insertNextRows($city->id);
        }
    }

    public function actionUpdateYandexDirectCost($startDate = null, $endDate = null)
    {
        // statistics-city-category/update-yandex-direct-cost 2020-01-01    --> статистика от 2020-01-01 до сегодня
        $start = microtime(true);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        $activeCategoriesIds = ArrayHelper::getColumn(Category::find()->hasNoChildren()->all(), 'id');

        foreach ($cities as $city) {
            foreach ($activeCategoriesIds as $category_id) {
                $yandexDirectCampaignIds = (new \yii\db\Query)
                    ->from('{{%yandex_direct_campaigns}}')
                    ->select(['campaign_id'])
                    ->where(['city_id' => $city->id, 'category_id' => $category_id])
                    ->all()
                ;

                $campaigns = [
                    env('YANDEX_DIRECT_LOGIN') => ArrayHelper::getColumn($yandexDirectCampaignIds, 'campaign_id')
                ];

                if (!$yandexDirectCampaignIds) {
                    continue;
                }

                $yandexDirectCost = $this->yandexDirectService->getCost($campaigns, $startDate, $endDate);

                $result = [];
                foreach ($yandexDirectCost as $item) {
                    $result [] = [
                        'date' => $item['Date'],
                        'city_id' => $city->id,
                        'category_id' => $category_id,
                        'yandex_direct_cost' => $item['Cost'] / 1000000,
                    ];
                }

                // создаём записи по статистике, если дата+город+категория совпадают, то обновляем данные
                $command = \Yii::$app->db
                    ->createCommand()
                    ->batchInsert('statistics_city_category', ['date', 'city_id', 'category_id', 'yandex_direct_cost'], $result);
                $sql = $command->getRawSql();
                $sql .= ' ON DUPLICATE KEY UPDATE yandex_direct_cost = VALUES(yandex_direct_cost)';
                $command->setRawSql($sql);
                $command->execute();
            }
        }

        Console::output('Update {{%statistics_city_category}}.yandex_direct_cost: ' . round(microtime(true) - $start, 2) . ' s');
    }

    public function actionUpdateYandexDirectClicks()
    {
        // statistics-city-category/update-yandex-direct-clicks
        $start = microtime(true);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        $activeCategoriesIds = ArrayHelper::getColumn(Category::find()->hasNoChildren()->all(), 'id');

        foreach ($cities as $city) {
            foreach ($activeCategoriesIds as $category_id) {
                $yandexDirectCampaignIds = (new \yii\db\Query)
                    ->from('{{%yandex_direct_campaigns}}')
                    ->select(['campaign_id'])
                    ->where(['city_id' => $city->id, 'category_id' => $category_id])
                    ->all()
                ;

                $campaigns = [
                    env('YANDEX_DIRECT_LOGIN') => ArrayHelper::getColumn($yandexDirectCampaignIds, 'campaign_id')
                ];

                if (!$yandexDirectCampaignIds) {
                    continue;
                }

                $yandexDirectClicks = $this->yandexDirectService->getClicks($campaigns);

                $result = [];
                foreach ($yandexDirectClicks as $item) {
                    $result [] = [
                        'date' => $item['Date'],
                        'city_id' => $city->id,
                        'category_id' => $category_id,
                        'yandex_direct_clicks' => $item['Clicks'],
                    ];
                }

                // создаём записи по статистике, если дата+город+категория совпадают, то обновляем данные
                $command = \Yii::$app->db
                    ->createCommand()
                    ->batchInsert('statistics_city_category', ['date', 'city_id', 'category_id', 'yandex_direct_clicks'], $result);
                $sql = $command->getRawSql();
                $sql .= ' ON DUPLICATE KEY UPDATE yandex_direct_clicks = VALUES(yandex_direct_clicks)';
                $command->setRawSql($sql);
                $command->execute();
            }
        }

        Console::output('Update {{%statistics_city_category}}.yandex_direct_clicks: ' . round(microtime(true) - $start, 2) . ' s');
    }

    public function actionUpdateGoogleAdwordsCost($startDate = null, $endDate = null)
    {
        // statistics-city-category/update-google-adwords-cost 2020-01-01    --> статистика от 2020-01-01 до сегодня
        $start = microtime(true);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        $activeCategoriesIds = ArrayHelper::getColumn(Category::find()->hasNoChildren()->all(), 'id');

        foreach ($cities as $city) {
            foreach ($activeCategoriesIds as $category_id) {
                $googleAdWordsCampaignIds = (new \yii\db\Query)
                    ->from('{{%google_adwords_campaigns}}')
                    ->select(['campaign_id'])
                    ->where(['city_id' => $city->id, 'category_id' => $category_id])
                    ->all()
                ;

                $campaigns = ArrayHelper::getColumn($googleAdWordsCampaignIds, 'campaign_id');

                if (!$googleAdWordsCampaignIds) {
                    continue;
                }

                $googleAdWordsCost = $this->googleAdWordsService->getCost($campaigns, $startDate, $endDate);

                $result = [];
                foreach ($googleAdWordsCost as $item) {
                    $result [] = [
                        'date' => $item['Date'],
                        'city_id' => $city->id,
                        'category_id' => $category_id,
                        'google_adwords_cost' => $item['Cost'] / 1000000,
                    ];
                }

                // создаём записи по статистике, если дата+город+категория совпадают, то обновляем данные
                $command = \Yii::$app->db
                    ->createCommand()
                    ->batchInsert('statistics_city_category', ['date', 'city_id', 'category_id', 'google_adwords_cost'], $result);
                $sql = $command->getRawSql();
                $sql .= ' ON DUPLICATE KEY UPDATE google_adwords_cost = VALUES(google_adwords_cost)';
                $command->setRawSql($sql);
                $command->execute();
            }
        }

        Console::output('Update {{%statistics_city_category}}.google_adwords_cost time: ' . round(microtime(true) - $start, 2) . ' s');
    }

    public function actionUpdateGoogleAdwordsClicks()
    {
        // statistics-city-category/update-google-adwords-clicks
        $start = microtime(true);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        $activeCategoriesIds = ArrayHelper::getColumn(Category::find()->hasNoChildren()->all(), 'id');

        foreach ($cities as $city) {
            foreach ($activeCategoriesIds as $category_id) {
                $googleAdWordsCampaignIds = (new \yii\db\Query)
                    ->from('{{%google_adwords_campaigns}}')
                    ->select(['campaign_id'])
                    ->where(['city_id' => $city->id, 'category_id' => $category_id])
                    ->all()
                ;

                $campaigns = ArrayHelper::getColumn($googleAdWordsCampaignIds, 'campaign_id');

                if (!$googleAdWordsCampaignIds) {
                    continue;
                }

                $googleAdWordsClicks = $this->googleAdWordsService->getClicks($campaigns);

                $result = [];
                foreach ($googleAdWordsClicks as $item) {
                    $result [] = [
                        'date' => $item['Date'],
                        'city_id' => $city->id,
                        'category_id' => $category_id,
                        'google_adwords_clicks' => $item['Clicks'],
                    ];
                }

                // создаём записи по статистике, если дата+город+категория совпадают, то обновляем данные
                $command = \Yii::$app->db
                    ->createCommand()
                    ->batchInsert('statistics_city_category', ['date', 'city_id', 'category_id', 'google_adwords_clicks'], $result);
                $sql = $command->getRawSql();
                $sql .= ' ON DUPLICATE KEY UPDATE google_adwords_clicks = VALUES(google_adwords_clicks)';
                $command->setRawSql($sql);
                $command->execute();
            }
        }

        Console::output('Update {{%statistics_city_category}}.google_adwords_clicks time: ' . round(microtime(true) - $start, 2) . ' s');
    }

    /**
     * Делает запрос к API НБРБ и получает курс BYN/USD за последние 365 дней, а далее
     * формирует SQL-запрос на вставку и обновляет {{statistics_city_category}}.exchange_rate_USD
     *
     * @throws \Exception|\Throwable
     *
     * @return void
     */
    public function actionUpdateExchangeRateUsd()
    {
        // statistics-city-category/update-exchange-rate-usd
        $dynamicsRatesUSD = (new NbrbExchangeRates)->getDynamicsRates(
            NbrbExchangeRates::USD,
            (new DateTime)->modify('-364 days'),
            new DateTime
        );

        $ratesRules = ArrayHelper::getColumn($dynamicsRatesUSD, function ($element) {
            return [
                (new \DateTime($element['Date']))->format('Y-m-d'),
                $element['Cur_OfficialRate'],
            ];
        });

        $sql = new UpdateCaseBuilder([
            'statistics_city_category' => [
                [
                    'updateColumn' => 'exchange_rate_USD',
                    'caseColumn' => 'date',
                    'rules' => $ratesRules,
                    'default' => '0.0000',
                ],
            ],
        ]);

        Yii::$app->db->transaction(function (Connection $db) use ($sql) {
            $db->createCommand($sql)->execute();
        });
    }

    public function actionUpdateStatisticsGoogleAdwordsCampaigns($startDate = null, $endDate = null)
    {
        // statistics-city-category/update-statistics-google-adwords-campaigns 2020-01-01    --> статистика от 2020-01-01 до сегодня
        $start = microtime(true);

        // получаем рекламные компании
        $googleAdWordsCampaigns = (new \yii\db\Query)
            ->select(['google_adwords_campaigns.*'])
            ->from('city')
            ->leftJoin('google_adwords_campaigns', 'google_adwords_campaigns.city_id = city.id')
            ->where(['city.status' => STATUS_ACTIVE])
            ->andWhere(['not', ['google_adwords_campaigns.campaign_id' => null]])
            ->all()
        ;

        // статистика по рекламным компаниям от googleAdwords
        $googleAdWordsStatistics = $this->googleAdWordsService->getStatistics($googleAdWordsCampaigns, $startDate, $endDate);

        $campaignsIds = ArrayHelper::map($googleAdWordsCampaigns, 'campaign_id', 'id');

        $result = [];
        foreach ($googleAdWordsStatistics as $item) {
            $result [] = [
                'google_adwords_campaigns_id' => $campaignsIds[$item['Campaign ID']],
                'date' => $item['Day'],
                'clicks' => $item['Clicks'],
                'conversions' => $item['Conversions'],
                'cost' => $item['Cost'] / 1000000,
            ];
        }

        // создаём записи по статистике, если campaigns_id + date совпадают, то обновляем данные
        $command = \Yii::$app->db
            ->createCommand()
            ->batchInsert('statistics_google_adwords_campaigns', ['google_adwords_campaigns_id', 'date', 'clicks', 'conversions', 'cost'], $result);
        $sql = $command->getRawSql();
        $sql .= ' ON DUPLICATE KEY UPDATE clicks = VALUES(Clicks), cost = VALUES(Cost), conversions = VALUES(Conversions)';
        $command->setRawSql($sql);
        $command->execute();

        Console::output('Update statistics google adwords campaigns time: ' . round(microtime(true) - $start, 2) . ' s');
    }

    public function actionUpdateStatisticsYandexDirectCampaigns($startDate = null, $endDate = null)
    {
        // прим. statistics-city-category/update-statistics-yandex-direct-campaigns 2020-01-01    --> статистика от 2020-01-01 до сегодня
        $start = microtime(true);

        // получаем рекламные компании
        $yandexDirectCampaigns = (new \yii\db\Query)
            ->select(['yandex_direct_campaigns.*'])
            ->from('city')
            ->leftJoin('yandex_direct_campaigns', 'yandex_direct_campaigns.city_id = city.id')
            ->where(['city.status' => STATUS_ACTIVE])
            ->andWhere(['not', ['yandex_direct_campaigns.campaign_id' => null]])
            ->all()
        ;

        $campaigns = [
            env('YANDEX_DIRECT_LOGIN') => ArrayHelper::getColumn($yandexDirectCampaigns, 'campaign_id')
        ];

        // статистика по рекламным компаниям от googleAdwords
        $yandexDirectStatistics = $this->yandexDirectService->getStatistics($campaigns, $startDate, $endDate);

        $campaignsIds = ArrayHelper::map($yandexDirectCampaigns, 'campaign_id', 'id');

        $result = [];
        foreach ($yandexDirectStatistics as $item) {
            $result [] = [
                'yandex_direct_campaigns_id' => $campaignsIds[$item['CampaignId']],
                'date' => $item['Date'],
                'clicks' => $item['Clicks'],
                'conversions' => $item['Conversions'],
                'cost' => $item['Cost'] / 1000000,
            ];
        }

        // создаём записи по статистике, если campaigns_id + date совпадают, то обновляем данные
        $command = \Yii::$app->db
            ->createCommand()
            ->batchInsert('statistics_yandex_direct_campaigns', ['yandex_direct_campaigns_id', 'date', 'clicks', 'conversions', 'cost'], $result);
        $sql = $command->getRawSql();
        $sql .= ' ON DUPLICATE KEY UPDATE clicks = VALUES(Clicks), cost = VALUES(Cost), conversions = VALUES(Conversions)';
        $command->setRawSql($sql);
        $command->execute();

        Console::output('Update statistics yandex direct campaigns time: ' . round(microtime(true) - $start, 2) . ' s');
    }
}