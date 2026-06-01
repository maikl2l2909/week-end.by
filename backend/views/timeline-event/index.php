<?php
/**
 * Eugine Terentev <eugine@terentev.net>
 * @var $this \yii\web\View
 * @var $model \common\models\TimelineEvent
 * @var $dataProvider \yii\data\ActiveDataProvider
 * @var $dataForIncomeWidget array
 */

use backend\assets\BackendAsset;
use common\models\StatisticsCityCategory;
use yii\widgets\LinkPager;
use yii\widgets\Pjax;
use miloschuman\highcharts\Highcharts;
use yii\helpers\ArrayHelper;
use common\helpers\BigNumberFormatHelper;

$this->title = Yii::t('backend', 'Application timeline');
$icons = [
    'user'=>'<i class="fa fa-user bg-blue"></i>'
];
$this->registerCssFile(appendTimestamp('/css/timeline-event-index.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="mdc-layout-grid" style="padding: 0 0 25px 0;">
    <div style="padding: 0;" class="mdc-layout-grid__inner">
        <?php // Виджет "Платежи" ?>
        <?php if (Yii::$app->user->can('administrator')) { ?>
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
                <div class="card" style="margin: 0">
                    <div class="card-header">
                        <h4 class="card-title">Br Платежи</h4>
                    </div>
                    <div class="card-body">
                        <div class="card-data">
                            <div><span><?= BigNumberFormatHelper::leadToThousand($amountsPerDayData['1']); ?></span><br>
                                <span class="caption">сегодня</span>
                            </div>
                            <div><span><?= BigNumberFormatHelper::leadToThousand($amountsPerDayData['7']); ?></span><br>
                                <span class="caption">за 7 дней</span>
                            </div>
                            <div><span><?= BigNumberFormatHelper::leadToThousand($amountsPerDayData['30']); ?></span><br>
                                <span class="caption">за 30 дней</span>
                            </div>
                        </div>
                        <div class="card-chart">
                            <?php try {
                                echo Highcharts::widget([
                                    'options' => [
                                        'title' => false,
                                        'chart' => [
                                            'height' => 100,
                                            'spacingLeft' => 0,
                                            //'marginLeft' => 30,
                                            'spacingRight' => 0,
                                        ],
                                        'xAxis' => [
                                            'categories' => array_keys(ArrayHelper::map($amountsPerDay, 'day', 'amountDay')),
                                            'type' => 'datetime',
                                            'visible' => false,
                                            'title' => false,
                                        ],
                                        'yAxis' => [
                                            'title' => false,
                                            'visible' => true,
                                            'gridLineColor' => 'transparent',
                                            'minorGridLineColor' => 'transparent',
                                            'labels' => [
                                                'align' => 'right',
                                                'x' => 0,
                                                'y' => 0,
                                            ]
                                        ],
                                        'legend' => false,
                                        'series' => [
                                            [
                                                'type' => 'area',
                                                'name' => 'Сумма',
                                                'data' => array_values(array_map('intval', ArrayHelper::map($amountsPerDay, 'day', 'amountDay'))),
                                                'marker' => [
                                                    'radius' => 2,
                                                ],
                                            ],
                                        ],
                                    ]
                                ]);
                            } catch (Exception $e) {
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } // конец виджета "Платежи" ?>

        <?php // ВИДЖЕТ РЕКЛАМА ?>
        <?php if (Yii::$app->user->can('administrator')) { ?>
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
                <div class="card" style="margin: 0">
                    <div class="card-header">
                        <h4 class="card-title">$ Реклама</h4>
                    </div>
                    <div class="card-body">
                        <div class="card-data">
                            <div><span><?= $amountAdvertisingCostToday; ?></span><br>
                                <span class="caption">сегодня</span>
                            </div>
                            <div><span><?= $amountAdvertisingCostPer7Days; ?></span><br>
                                <span class="caption">за 7 дней</span>
                            </div>
                            <div><span><?= $amountAdvertisingCostPer30Days; ?></span><br>
                                <span class="caption">за 30 дней</span>
                            </div>
                        </div>
                        <div class="card-chart">
                            <?php  try {

                                echo Highcharts::widget([
                                    'options' => [
                                        'title' => false,
                                        'chart' => [
                                            'height' => 100,
                                            'spacingLeft' => 0,
                                            //'marginLeft' => 30,
                                            'spacingRight' => 0,
                                        ],
                                        'xAxis' => [
                                            'categories' => array_keys($advertisingCostPerDay),
                                            'type' => 'datetime',
                                            'visible' => false,
                                            'title' => false,
                                        ],
                                        'yAxis' => [
                                            'title' => false,
                                            'visible' => true,
                                            'gridLineColor' => 'transparent',
                                            'minorGridLineColor' => 'transparent',
                                            'labels' => [
                                                'align' => 'right',
                                                'x' => 0,
                                                'y' => 0,
                                            ]
                                        ],
                                        'legend' => false,
                                        'series' => [
                                            [
                                                'type' => 'area',
                                                'name' => 'Сумма',
                                                'data' => array_map( 'intval', array_values($advertisingCostPerDay)),
                                                'marker' => [
                                                    'radius' => 2,
                                                ],
                                            ],
                                        ],
                                    ]
                                ]);
                            } catch (Exception $e) {
                            }

                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } // КОНЕЦ ВИДЖЕТА РЕКЛАМА ?>

        <div class="mdc-card mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
            <div class="mdc-typography--headline6">Целевые визиты</div>
            <div>Минск 35</div>
            <div>Брест 48</div>
        </div>

        <?php // Виджет "Поступления/реклама" ?>
        <?php if (Yii::$app->user->can('administrator')) { ?>

            <div class="data-table mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                <table class="data-table__table">
                    <thead>
                    <tr class="data-table__header-row">
                        <th class="data-table__header-cell" scope="col">Показатель</th>
                        <th class="data-table__header-cell" scope="col" title="<?= Yii::$app->formatter->asDate($dataForIncomeWidget['startDatePrevious2Month']) . ' — ' .
                        Yii::$app->formatter->asDate($dataForIncomeWidget['endDatePrevious2Month']) ?>">
                            Позапрошлый месяц
                        </th>
                        <th class="data-table__header-cell" scope="col" title="<?= Yii::$app->formatter->asDate($dataForIncomeWidget['startDatePrevious1Month']) . ' — ' .
                        Yii::$app->formatter->asDate($dataForIncomeWidget['endDatePrevious1Month']) ?>">
                            Прошлый месяц
                        </th>
                        <th class="data-table__header-cell" scope="col">30 дней</th>
                    </tr>
                    </thead>
                    <tbody class="data-table__content">
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Поступления</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious2Month'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious2MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious1Month'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious1MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Реклама</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious2Month'], 'BYN')?> ">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious2MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious1Month'], 'BYN')?> ">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious1MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCost30days'], 'BYN')?> ">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCost30daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Маржа</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious2Month'] - $dataForIncomeWidget['advertisingCostPrevious2Month'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious2MonthUSD'] - $dataForIncomeWidget['advertisingCostPrevious2MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious1Month'] - $dataForIncomeWidget['advertisingCostPrevious1Month'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['incomePrevious1MonthUSD'] - $dataForIncomeWidget['advertisingCostPrevious1MonthUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'] - $dataForIncomeWidget['advertisingCost30days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'] - $dataForIncomeWidget['advertisingCost30daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="data-table mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                <table class="data-table__table">
                    <thead>
                    <tr class="data-table__header-row">
                        <th class="data-table__header-cell" scope="col">Показатель</th>
                        <th class="data-table__header-cell" scope="col"title="<?= Yii::$app->formatter->asDate($dataForIncomeWidget['startDatePrevious2Week']) . ' — ' .
                        Yii::$app->formatter->asDate($dataForIncomeWidget['endDatePrevious2Week']) ?>">
                            Позапрошлая неделя
                        </th>
                        <th class="data-table__header-cell" scope="col" title="<?= Yii::$app->formatter->asDate($dataForIncomeWidget['startDatePrevious1Week']) . ' — ' .
                        Yii::$app->formatter->asDate($dataForIncomeWidget['endDatePrevious1Week']) ?>">
                            Прошлая неделя
                        </th>
                        <th class="data-table__header-cell" scope="col">7 дней</th>
                    </tr>
                    </thead>
                    <tbody class="data-table__content">
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Поступления</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Реклама</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious2Week'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious2WeekUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious1Week'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCostPrevious1WeekUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCost7days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['advertisingCost7daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    <tr class="data-table__row">
                        <td class="data-table__cell" scope="row">Маржа</td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'] - $dataForIncomeWidget['advertisingCostPrevious2Week'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'] - $dataForIncomeWidget['advertisingCostPrevious2WeekUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'] - $dataForIncomeWidget['advertisingCostPrevious1Week'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'] - $dataForIncomeWidget['advertisingCostPrevious1WeekUSD'], 'USD') ?>
                        </td>
                        <td class="data-table__cell data-table__cell--numeric" title="<?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30days'] - $dataForIncomeWidget['advertisingCost7days'], 'BYN') ?>">
                            <?= Yii::$app->formatter->asCurrency($dataForIncomeWidget['income30daysUSD'] - $dataForIncomeWidget['advertisingCost7daysUSD'], 'USD') ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

        <?php } // конец виджета "Поступления/реклама" ?>


        <div class = 'mdc-layout-grid__cell mdc-layout-grid__cell--span-12'>
            <div class="mdc-card">

                <ul class="nav nav-tabs">
                    <li role="presentation"><a data-toggle="tab" href="#panel1">7 дней</a></li>
                    <li role="presentation"><a data-toggle="tab" href="#panel2">14 дней</a></li>
                    <li role="presentation" class="active"><a data-toggle="tab" href="#panel3">30 дней</a></li>
                </ul>

                <div class="tab-content">
                    <div id="panel1" class="table-responsive tab-pane fade">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Город</th>
                                <th class="text-right">Платные</th>
                                <th class="text-right">Всего</th>
                                <th class="text-right">Поступления</th>
                                <th class="text-right">Реклама</th>
                                <th class="text-right">Маржа</th>
                                <th class="text-right">Маржинальность</th>
                                <th class="text-right">Конверсия</th>
                                <th class="text-right" style="display: flex; flex-direction: column;"
                                    title="Целевые визиты на одно платное объявление в месяц">
                                    <span>Целевые визиты на объявление</span>
                                </th>
                            </thead>
                            <tbody>

                            <?php
                            /**
                             * @var $statisticsCityCategory StatisticsCityCategory []
                             * @var $city StatisticsCityCategory
                             */
                            foreach ($statisticsCityCategory['week'] as $city) { ?>
                                <tr>
                                    <td><?= $city->cityName ?></td>
                                    <td class="text-right"><?= ($city->paid_listings ? $city->paid_listings : '—') ?> </td>
                                    <td class="text-right"><?= ($city->total_listings ? $city->total_listings : '—') ?> </td>
                                    <td class="text-right"><?= $city->income ? Yii::$app->formatter->asCurrency($city->income, 'USD') : '—' ?> </td>
                                    <td class="text-right"><?= $city->advertisingCost ? Yii::$app->formatter->asCurrency($city->advertisingCost, 'USD') : '—' ?> </td>
                                    <td class="text-right">
                                        <?= $city->advertisingCost || $city->income ? Yii::$app->formatter->asCurrency($city->income - $city->advertisingCost, 'USD') : '—' ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $city->income ? Yii::$app->formatter->asPercent(($city->income - $city->advertisingCost) / $city->income) : '—' ?>
                                    </td>
                                    <td class="text-right"><?= $city->conversion ? Yii::$app->formatter->asPercent($city->conversion, 1) : '—' ?> </td>
                                    <td class="text-right"><?= $city->paid_listings ? \Yii::$app->formatter->asDecimal($city->sumGoalVisitsPerMonth / $city->paid_listings, 1) : 0 ?> </td>
                                </tr>
                            <?php } ?>
                            <tr class="warning" style="font-weight: 500;">
                                <td>Всего</td>
                                <td class="text-right"><?= $totalValuesForWidget['week']['totalPaidListings'] ?></td>
                                <td class="text-right"><?= $totalValuesForWidget['week']['totalListings'] ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['week']['totalIncome'], 'USD') ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['week']['totalAdvertisingCost'], 'USD') ?></td>
                                <td class="text-right">
                                    <?= Yii::$app->formatter->asCurrency($totalValuesForWidget['week']['totalIncome'] - $totalValuesForWidget['week']['totalAdvertisingCost'], 'USD') ?>
                                </td>
                                <td class="text-right">
                                    <?= $totalValuesForWidget['week']['totalIncome'] ?
                                        Yii::$app->formatter->asPercent(($totalValuesForWidget['week']['totalIncome'] - $totalValuesForWidget['week']['totalAdvertisingCost']) / $totalValuesForWidget['week']['totalIncome']) :
                                        '—' ?>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="panel2" class="table-responsive tab-pane fade">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Город</th>
                                <th class="text-right">Платные</th>
                                <th class="text-right">Всего</th>
                                <th class="text-right">Поступления</th>
                                <th class="text-right">Реклама</th>
                                <th class="text-right">Маржа</th>
                                <th class="text-right">Маржинальность</th>
                                <th class="text-right">Конверсия</th>
                                <th class="text-right" style="display: flex; flex-direction: column;"
                                    title="Целевые визиты на одно платное объявление в месяц">
                                    <span>Целевые визиты на объявление</span>
                                </th>
                            </thead>
                            <tbody>

                            <?php
                            /**
                             * @var $statisticsCityCategory StatisticsCityCategory []
                             * @var $city StatisticsCityCategory
                             */
                            foreach ($statisticsCityCategory['twoWeek'] as $city) { ?>
                                <tr>
                                    <td><?= $city->cityName ?></td>
                                    <td class="text-right"><?= ($city->paid_listings ? $city->paid_listings : '—') ?> </td>
                                    <td class="text-right"><?= ($city->total_listings ? $city->total_listings : '—') ?> </td>
                                    <td class="text-right"><?= $city->income ? Yii::$app->formatter->asCurrency($city->income, 'USD') : '—' ?> </td>
                                    <td class="text-right"><?= $city->advertisingCost ? Yii::$app->formatter->asCurrency($city->advertisingCost, 'USD') : '—' ?> </td>
                                    <td class="text-right">
                                        <?= $city->advertisingCost || $city->income ? Yii::$app->formatter->asCurrency($city->income - $city->advertisingCost, 'USD') : '—' ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $city->income ? Yii::$app->formatter->asPercent(($city->income - $city->advertisingCost) / $city->income) : '—' ?>
                                    </td>
                                    <td class="text-right"><?= $city->conversion ? Yii::$app->formatter->asPercent($city->conversion, 1) : '—' ?> </td>
                                    <td class="text-right"><?= $city->paid_listings ? \Yii::$app->formatter->asDecimal($city->sumGoalVisitsPerMonth / $city->paid_listings, 1) : 0 ?> </td>
                                </tr>
                            <?php } ?>
                            <tr class="warning" style="font-weight: 500;">
                                <td>Всего</td>
                                <td class="text-right"><?= $totalValuesForWidget['twoWeek']['totalPaidListings'] ?></td>
                                <td class="text-right"><?= $totalValuesForWidget['twoWeek']['totalListings'] ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['twoWeek']['totalIncome'], 'USD') ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['twoWeek']['totalAdvertisingCost'], 'USD') ?></td>
                                <td class="text-right">
                                    <?= Yii::$app->formatter->asCurrency($totalValuesForWidget['twoWeek']['totalIncome'] - $totalValuesForWidget['twoWeek']['totalAdvertisingCost'], 'USD') ?>
                                </td>
                                <td class="text-right">
                                    <?= $totalValuesForWidget['twoWeek']['totalIncome'] ?
                                        Yii::$app->formatter->asPercent(($totalValuesForWidget['twoWeek']['totalIncome'] - $totalValuesForWidget['twoWeek']['totalAdvertisingCost']) / $totalValuesForWidget['twoWeek']['totalIncome']) :
                                        '—' ?>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="panel3" class="table-responsive tab-pane fade in active">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Город</th>
                                <th class="text-right">Платные</th>
                                <th class="text-right">Всего</th>
                                <th class="text-right">Поступления</th>
                                <th class="text-right">Реклама</th>
                                <th class="text-right">Маржа</th>
                                <th class="text-right">Маржинальность</th>
                                <th class="text-right">Конверсия</th>
                                <th class="text-right" style="display: flex; flex-direction: column;"
                                    title="Целевые визиты на одно платное объявление в месяц">
                                    <span>Целевые визиты на объявление</span>
                                </th>
                            </thead>
                            <tbody>

                            <?php
                            /**
                             * @var $statisticsCityCategory StatisticsCityCategory []
                             * @var $city StatisticsCityCategory
                             */
                            foreach ($statisticsCityCategory['month'] as $city) { ?>
                                <tr>
                                    <td><?= $city->cityName ?></td>
                                    <td class="text-right"><?= ($city->paid_listings ? $city->paid_listings : '—') ?> </td>
                                    <td class="text-right"><?= ($city->total_listings ? $city->total_listings : '—') ?> </td>
                                    <td class="text-right"><?= $city->income ? Yii::$app->formatter->asCurrency($city->income, 'USD') : '—' ?> </td>
                                    <td class="text-right"><?= $city->advertisingCost ? Yii::$app->formatter->asCurrency($city->advertisingCost, 'USD') : '—' ?> </td>
                                    <td class="text-right">
                                        <?= $city->advertisingCost || $city->income ? Yii::$app->formatter->asCurrency($city->income - $city->advertisingCost, 'USD') : '—' ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $city->income ? Yii::$app->formatter->asPercent(($city->income - $city->advertisingCost) / $city->income) : '—' ?>
                                    </td>
                                    <td class="text-right"><?= $city->conversion ? Yii::$app->formatter->asPercent($city->conversion, 1) : '—' ?> </td>
                                    <td class="text-right"><?= $city->paid_listings ? \Yii::$app->formatter->asDecimal($city->sumGoalVisitsPerMonth / $city->paid_listings, 1) : 0 ?> </td>
                                </tr>
                            <?php } ?>
                            <tr class="warning" style="font-weight: 500;">
                                <td>Всего</td>
                                <td class="text-right"><?= $totalValuesForWidget['month']['totalPaidListings'] ?></td>
                                <td class="text-right"><?= $totalValuesForWidget['month']['totalListings'] ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['month']['totalIncome'], 'USD') ?></td>
                                <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForWidget['month']['totalAdvertisingCost'], 'USD') ?></td>
                                <td class="text-right">
                                    <?= Yii::$app->formatter->asCurrency($totalValuesForWidget['month']['totalIncome'] - $totalValuesForWidget['month']['totalAdvertisingCost'], 'USD') ?>
                                </td>
                                <td class="text-right">
                                    <?= $totalValuesForWidget['month']['totalIncome'] ?
                                        Yii::$app->formatter->asPercent(($totalValuesForWidget['month']['totalIncome'] - $totalValuesForWidget['month']['totalAdvertisingCost']) / $totalValuesForWidget['month']['totalIncome']) :
                                        '—' ?>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <?php Pjax::begin(['timeout' => 5000, 'options' =>['class' => 'mdc-layout-grid__cell mdc-layout-grid__cell--span-6']]); ?>
        <div class="mdc-card">
            <div class="btn-group">
                <?php
                $periodsFilter = [
                    'week' => '7 дней',
                    'previous1week' => 'прошлая неделя',
                    'previous2week' => 'позапрошлая неделя',
                    'month' => '30 дней',
                    'previous1month' => 'прошлый месяц',
                    'previous2month' => 'позапрошлый месяц',
                ];

                foreach ($periodsFilter as $period => $periodText) {
                    $buttonClass = 'btn btn-default btn-xs';

                    if ($period === $periodCategoryWidget) {
                        $buttonClass .= ' active';
                    }

                    echo \yii\helpers\Html::a(
                        $periodText,
                        [
                            'timeline-event/index',
                            'periodCategoryWidget' => $period,
                        ],
                        [
                            'class' => $buttonClass,
                        ]
                    );
                } ?>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Категория</th>
                        <th class="text-right">Поступления</th>
                        <th class="text-right">Реклама</th>
                        <th class="text-right">Маржа</th>
                        <th class="text-right">Маржинальность</th>
                    </thead>
                    <tbody>

                    <?php
                    /**
                     * @var $statisticCategories \common\models\Category []
                     * @var $category \common\models\Category
                     */
                    foreach ($statisticCategories as $category) { ?>
                        <tr>
                            <td><?= $category->name ?></td>
                            <td class="text-right"><?= $category->income ? Yii::$app->formatter->asCurrency($category->income, 'USD') : '—' ?> </td>
                            <td class="text-right"><?= (int)$category->adCost ? Yii::$app->formatter->asCurrency($category->adCost, 'USD') : '—' ?> </td>
                            <td class="text-right">
                                <?= (int)$category->adCost || $category->income ? Yii::$app->formatter->asCurrency($category->income - $category->adCost, 'USD') : '—' ?>
                            </td>
                            <td class="text-right">
                                <?= $category->income ? Yii::$app->formatter->asPercent(($category->income - $category->adCost) / $category->income) : '—' ?>
                            </td>
                        </tr>
                    <?php } ?>
                    <tr class="warning" style="font-weight: 500;" >
                        <td>Всего</td>
                        <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForCategoryWidget['totalIncome'], 'USD') ?></td>
                        <td class="text-right"><?= Yii::$app->formatter->asCurrency($totalValuesForCategoryWidget['totalAdCost'], 'USD') ?></td>
                        <td class="text-right">
                            <?= Yii::$app->formatter->asCurrency($totalValuesForCategoryWidget['totalIncome'] - $totalValuesForCategoryWidget['totalAdCost'], 'USD') ?>
                        </td>
                        <td class="text-right">
                            <?= $totalValuesForCategoryWidget['totalIncome'] ?
                                Yii::$app->formatter->asPercent(($totalValuesForCategoryWidget['totalIncome'] - $totalValuesForCategoryWidget['totalAdCost']) / $totalValuesForCategoryWidget['totalIncome']) :
                                '—' ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <?php Pjax::end(); ?>
    </div>
</div>

<div class="mdc-layout-grid" style="padding: 0">
    <div class="mdc-layout-grid__inner">
        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
            <?php Pjax::begin() ?>
            <?php if ($dataProvider->count > 0): ?>
                <ul class="timeline">
                    <?php foreach($dataProvider->getModels() as $model): ?>
                        <?php if(!isset($date) || $date != Yii::$app->formatter->asDate($model->created_at)): ?>
                            <!-- timeline time label -->
                            <li class="time-label">
                            <span class="bg-blue">
                                <?php echo Yii::$app->formatter->asDate($model->created_at) ?>
                            </span>
                            </li>
                            <?php $date = Yii::$app->formatter->asDate($model->created_at) ?>
                        <?php endif; ?>
                        <li>
                            <?php
                            try {
                                $viewFile = sprintf('%s/%s', $model->category, $model->event);
                                echo $this->render($viewFile, ['model' => $model]);
                            } catch (\yii\base\InvalidParamException $e) {
                                echo $this->render('_item', ['model' => $model]);
                            }
                            ?>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <i class="fa fa-clock-o">
                        </i>
                    </li>
                </ul>
            <?php else: ?>
                <?php echo Yii::t('backend', 'No events found') ?>
            <?php endif; ?>
            <div class="text-center">
                <?php try {
                    echo LinkPager::widget([
                        'pagination' => $dataProvider->pagination,
                        'options' => ['class' => 'pagination']
                    ]);
                } catch (Exception $e) {
                } ?>
            </div>
            <?php Pjax::end() ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
    </div>
    <div class="col-md-12 text-center">
    </div>
</div>

