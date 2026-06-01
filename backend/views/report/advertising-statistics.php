<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 20.02.2020
 * Time: 10:21
 */

use backend\assets\BackendAsset;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use backend\assets\OpenedCityAsset;

/**
 * @var $cities \common\models\City []
 * @var $otherAdsCities \common\models\City []
 * @var $googleAdwordsCampaign \backend\models\GoogleAdwordsCampaigns
 * @var $activeYandexDirectCampaign \backend\models\YandexDirectCampaigns
 * @var $searchModel \backend\models\search\ReportAdvertisingStatisticsSearch
 * @var $this \yii\web\View
 */
OpenedCityAsset::register($this);

$this->registerCssFile(appendTimestamp('css/report-advertising-statistics.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="tableFixHead">
    <table class="table" style="position: relative;">
        <thead class="thead-dark" style="width: inherit;">
        <tr>
            <td colspan="13" class="td_fixed">
            <!-- /Search -->
            <div class="city-report-search" style="left: unset; right: unset; padding: 10px 30px; width: 100%;">
                <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['advertising-statistics'], 'method' => 'get']); ?>
                <div class="container-fluid" style="margin: 0 -15px;">
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-md-2">
                            <?= $form
                                ->field($searchModel, 'startDate')
                                ->label('Начало периода')
                                ->widget(DatePicker::class, [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd',
                                        'todayHighlight' => true,
                                    ],
                                ])
                            ?>
                        </div>
                        <div class="col-md-2">
                            <?= $form
                                ->field($searchModel, 'endDate')
                                ->label('Конец периода')
                                ->widget(DatePicker::class, [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd',
                                        'todayHighlight' => true,
                                    ],
                                ])
                            ?>
                        </div>
                        <div>
                            <?= \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                        </div>
                        <div class="btn-group" style="margin-left: 50px;">
                            <?php foreach (['week' => '7 дней', 'two_week' => '14 дней', 'month' => '30 дней', 'three_month' => '90 дней'] as $period => $periodText) {
                                $buttonClass = 'btn btn-default btn-xs btn-period';

                                if ($period === $searchModel->periodParam) {
                                    $buttonClass .= ' active';
                                }

                                echo \yii\helpers\Html::a(
                                    $periodText,
                                    [
                                        'report/advertising-statistics',
                                        'ReportAdvertisingStatisticsSearch[periodParam]' => $period,
                                    ],
                                    [
                                        'class' => $buttonClass,
                                    ]
                                );
                            } ?>
                        </div>
                    </div>
                </div>
                <?php \yii\widgets\ActiveForm::end(); ?>
            </div>
            <!-- ./Search -->
            </td>
        </tr>
        <tr style="font-size: 1.1em">
            <th class="th_fixed" scope="col"></th>
            <th class="th_fixed" scope="col" style="font-size: 1.5em">Google —</th>
            <th class="th_fixed" scope="col">конверсий</th>
            <th class="th_fixed" scope="col">стоимость</th>
            <th class="th_fixed" scope="col">сред. цена</th>
            <th class="th_fixed" scope="col" style="font-size: 1.5em">Yandex —</th>
            <th class="th_fixed" scope="col">конверсий</th>
            <th class="th_fixed" scope="col">стоимость</th>
            <th class="th_fixed" scope="col">сред. цена</th>
            <th class="th_fixed" scope="col"> — </th>
            <th class="th_fixed" scope="col">ср. кол. объявлений</th>
            <th class="th_fixed" scope="col">конв / объявлен</th>
            <th class="th_fixed" scope="col"></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($cities as $city) { ?>
        <?php
        $countConversionsGooogle = array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'countConversions'));
        $countConversionsYandex  = array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'countConversions'));
        $costConversionsGoogle = array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'costConversions')) ;
        $averagePriceGoogle = $countConversionsGooogle ? array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'costConversions')) / $countConversionsGooogle : 0;
        $costConversionsYandex = array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'costConversions'));
        $averagePriceYandex = $countConversionsYandex ? array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'costConversions')) / $countConversionsYandex : 0;
        ?>
        <tr>
            <tr style="border-top: 1px solid #777;" data-toggle="collapse" data-target="#collapse<?= $city->id ?>" aria-expanded="false" aria-controls="collapse<?= $city->id ?>">
                <th style="font-size: 1.2em; font-weight: bold; width: 200px; vertical-align: middle" scope="row"><?= $city->name ?></th>
                <td>
                    <td style="text-align: center; vertical-align: middle"><?= $countConversionsGooogle ?></td>
                    <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle, 'USD') ?></td>
                    <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($averagePriceGoogle, 'USD') ?></td>
                    <td></td>
                    <td style="text-align: center; vertical-align: middle"><?= $countConversionsYandex ?></td>
                    <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($costConversionsYandex, 'USD') ?></td>
                    <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($averagePriceYandex, 'USD') ?></td>
                    <td></td>
                    <td style="text-align: center; vertical-align: middle"><?= $city->averageCountPaidProperties ?></td>
                    <td style="text-align: center; vertical-align: middle">
                        <?php
                        //данные, экстраполированные на 30 дней, исходя из фактических данных за выбранный период
                        $startDate = new DateTime($searchModel->startDate);
                        $endDate = new DateTime($searchModel->endDate);
                        $numberOfDaysOfTheSelectedPeriod = $startDate->diff($endDate, true)->days + 1 ;
                        ?>
                        <?= $numberOfDaysOfTheSelectedPeriod && $city->averageCountPaidProperties ?
                        ceil((($countConversionsGooogle + $countConversionsYandex) / $numberOfDaysOfTheSelectedPeriod * 30) / $city->averageCountPaidProperties) :
                        0 ?>
                    </td>
                    <td>
                        <div class="box-tools pull-right">
                            <button
                                    type="button"
                                    class="btn btn-box-tool"
                                    data-toggle="collapse"
                                    data-target="#collapse<?= $city->id ?>"
                                    aria-expanded="false"
                                    aria-controls="collapse<?= $city->id ?>">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </td>
                </td>
            </tr>
            <tr class="collapse" id="collapse<?= $city->id ?>" style="width: 100%; height: 50px;">
                <td colspan="13" style="border: none;">
                    <div>
                        <table class="table" style="margin: 0;">
                            <tr class="mdc-typography mdc-typography--headline6">
                                <td><span>Google</span></td>
                                <td><span>Yandex</span></td>
                                <td width="270px"><span>Итого</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th style="width: 50%;" scope="col">Название компании</th>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсии</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($city->googleAdwordsCampaigns as $googleAdwordsCampaign) { ?>
                                            <tr>
                                                <td style="text-align: left"><?= $googleAdwordsCampaign->name ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= $googleAdwordsCampaign->countConversions ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= Yii::$app->formatter->asCurrency($googleAdwordsCampaign->costConversions, 'USD') ?></td>
                                                <td class="col-md-2" style="text-align: center">
                                                    <?php $averageCost = $googleAdwordsCampaign->countConversions ? $googleAdwordsCampaign->costConversions / $googleAdwordsCampaign->countConversions : 0; ?>
                                                    <?= Yii::$app->formatter->asCurrency($averageCost, 'USD') ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </td>

                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th style="width: 50%;" scope="col">Название компании</th>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсии</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($city->activeYandexDirectCampaigns as $activeYandexDirectCampaign) { ?>
                                            <tr>
                                                <td style="text-align: left"><?= $activeYandexDirectCampaign->name ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= $activeYandexDirectCampaign->countConversions ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= Yii::$app->formatter->asCurrency($activeYandexDirectCampaign->costConversions, 'USD') ?></td>
                                                <td class="col-md-2" style="text-align: center">
                                                    <?php $averageCost = $activeYandexDirectCampaign->countConversions ? $activeYandexDirectCampaign->costConversions / $activeYandexDirectCampaign->countConversions : 0; ?>
                                                    <?= Yii::$app->formatter->asCurrency($averageCost, 'USD') ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </td>

                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсий</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td style="width: 50%; border: none;">Итого</td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsGooogle ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($averagePriceGoogle, 'USD') ?></td>
                                        </tr>
                                    </table>
                                </td>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td style="border: none; width: 50%"></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsYandex ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsYandex, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($averagePriceYandex, 'USD') ?></td>
                                        </tr>
                                    </table>
                                </td>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsGooogle + $countConversionsYandex ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle + $costConversionsYandex, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;">
                                                <?= ($countConversionsGooogle + $countConversionsYandex) ?
                                                    Yii::$app->formatter->asCurrency(
                                                            ($costConversionsGoogle + $costConversionsYandex) / ($countConversionsGooogle + $countConversionsYandex),
                                                            'USD') :
                                                    0;
                                                ?>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </tr>
        <?php } ?>
        <tr>
            <?php foreach ($otherAdsCities as $city) { ?>
            <?php
            $countConversionsGooogle = array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'countConversions'));
            $countConversionsYandex  = array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'countConversions'));
            $costConversionsGoogle = array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'costConversions')) ;
            $averagePriceGoogle = $countConversionsGooogle ? array_sum(ArrayHelper::map($city->googleAdwordsCampaigns, 'id', 'costConversions')) / $countConversionsGooogle : 0;
            $costConversionsYandex = array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'costConversions'));
            $averagePriceYandex = $countConversionsYandex ? array_sum(ArrayHelper::map($city->activeYandexDirectCampaigns, 'id', 'costConversions')) / $countConversionsYandex : 0;
            ?>
            <tr>
            <tr style="border-top: 1px solid #777;" data-toggle="collapse" data-target="#collapseOther<?= $city->id ?>" aria-expanded="false" aria-controls="collapseOther<?= $city->id ?>">
                <th style="font-size: 1.2em; font-weight: bold; width: 200px; vertical-align: middle" scope="row"><?= $city->name . ' остальное' ?></th>
                <td>
                <td style="text-align: center; vertical-align: middle"><?= $countConversionsGooogle ?></td>
                <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle, 'USD') ?></td>
                <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($averagePriceGoogle, 'USD') ?></td>
                <td></td>
                <td style="text-align: center; vertical-align: middle"><?= $countConversionsYandex ?></td>
                <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($costConversionsYandex, 'USD') ?></td>
                <td style="text-align: center; vertical-align: middle"><?= Yii::$app->formatter->asCurrency($averagePriceYandex, 'USD') ?></td>
                <td colspan="3"></td>
                <td>
                    <div class="box-tools pull-right">
                        <button
                                type="button"
                                class="btn btn-box-tool"
                                data-toggle="collapse"
                                data-target="#collapseOther<?= $city->id ?>"
                                aria-expanded="false"
                                aria-controls="collapseOther<?= $city->id ?>">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                </td>
                </td>
                </td>
            </tr>
            <tr class="collapse" id="collapseOther<?= $city->id ?>" style="width: 100%; height: 50px;">
                <td colspan="13" style="border: none;">
                    <div>
                        <table class="table" style="margin: 0;">
                            <tr class="mdc-typography mdc-typography--headline6">
                                <td><span>Google</span></td>
                                <td><span>Yandex</span></td>
                                <td width="270px"><span>Итого</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th style="width: 50%;" scope="col">Название компании</th>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсии</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($city->googleAdwordsCampaigns as $googleAdwordsCampaign) { ?>
                                            <tr>
                                                <td style="width: 50%; text-align: left"><?= $googleAdwordsCampaign->name ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= $googleAdwordsCampaign->countConversions ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= Yii::$app->formatter->asCurrency($googleAdwordsCampaign->costConversions, 'USD') ?></td>
                                                <td class="col-md-2" style="text-align: center">
                                                    <?php $averageCost = $googleAdwordsCampaign->countConversions ? $googleAdwordsCampaign->costConversions / $googleAdwordsCampaign->countConversions : 0; ?>
                                                    <?= Yii::$app->formatter->asCurrency($averageCost, 'USD') ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </td>

                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th style="width: 50%;" scope="col">Название компании</th>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсии</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($city->activeYandexDirectCampaigns as $activeYandexDirectCampaign) { ?>
                                            <tr>
                                                <td style="width: 50%; text-align: left"><?= $activeYandexDirectCampaign->name ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= $activeYandexDirectCampaign->countConversions ?></td>
                                                <td class="col-md-2" style="text-align: center"><?= Yii::$app->formatter->asCurrency($activeYandexDirectCampaign->costConversions, 'USD') ?></td>
                                                <td class="col-md-2" style="text-align: center">
                                                    <?php $averageCost = $activeYandexDirectCampaign->countConversions ? $activeYandexDirectCampaign->costConversions / $activeYandexDirectCampaign->countConversions : 0; ?>
                                                    <?= Yii::$app->formatter->asCurrency($averageCost, 'USD') ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </td>

                                <td>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col">Кол-во конверсий</th>
                                            <th scope="col">Стоимость</th>
                                            <th scope="col">Ср. цена конверсий</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td style="width: 50%; border: none;">Итого</td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsGooogle ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($averagePriceGoogle, 'USD') ?></td>
                                        </tr>
                                    </table>
                                </td>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td style="border: none;"></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsYandex ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsYandex, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($averagePriceYandex, 'USD') ?></td>
                                        </tr>
                                    </table>
                                </td>
                                <td>
                                    <table class="table" style="margin-bottom: 30px; font-size: 1.1em; font-weight: bold;">
                                        <tr>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= $countConversionsGooogle + $countConversionsYandex ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;"><?= Yii::$app->formatter->asCurrency($costConversionsGoogle + $costConversionsYandex, 'USD') ?></td>
                                            <td class="col-md-2" style="text-align: center; border: none;">
                                                <?= ($countConversionsGooogle + $countConversionsYandex) ?
                                                    Yii::$app->formatter->asCurrency(
                                                        ($costConversionsGoogle + $costConversionsYandex) / ($countConversionsGooogle + $countConversionsYandex),
                                                        'USD') :
                                                    0;
                                                ?>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            </tr>
        <?php } ?>
        </tr>
        </tbody>
    </table>
</div>
