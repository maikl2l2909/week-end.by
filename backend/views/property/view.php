<?php

use backend\assets\DateRangePickerAsset;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\Property;
use frontend\assets\FrontendAsset;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use common\models\MetricPhoneClick;
use kartik\daterange\DateRangePicker;
use common\models\Period;
use common\helpers\SmartDateTimeFormatHelper;

DateRangePickerAsset::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Property */
/* @var $searchModel backend\models\search\PeriodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $propertyComplaints array */
/* @var $complaintsList array */
/* @var $dataProviderPhoneClick yii\data\ActiveDataProvider */
/* @var $searchModelPhoneClick \backend\models\search\MetricPhoneClickSearch */

$this->title = $model->business->city->name . ', ' . $model->address;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Properties'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$metroStationData = ArrayHelper::map($model->metroStations, 'id', 'name');

$this->registerCssFile(appendTimestamp('/css/property-view.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="property-view">
    <div class="mdc-layout-grid">

        <a href="<?= Url::to(['client/view', 'id' => $model->business->client_id]) ?>" class="mdc-button" target="_blank">
            <span class="mdc-button__label">Клиент</span>
            <i class="material-icons mdc-button__icon" aria-hidden="true">open_in_new</i>
        </a>
        <a href="<?= Url::to( preg_replace('|/$|', '', env('FRONTEND_URL')) . '/' . $model->business->city->slug . '/kvartiry-na-sutki/' . $model->slug, true) ?>" class="mdc-button" target="_blank">
            <span class="mdc-button__label">Карточка квартиры во фронтенде</span>
            <i class="material-icons mdc-button__icon" aria-hidden="true">open_in_new</i>
        </a>

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active"><a href="#place-view-home" aria-controls="place-view-home" role="tab" data-toggle="tab">Информация</a></li>
            <li role="presentation"><a href="#place-view-statistic" aria-controls="place-view-statistic" role="tab" data-toggle="tab">Статистика</a></li>
            <li role="presentation"><a href="#place-view-complaints" aria-controls="place-view-complaints" role="tab" data-toggle="tab">Жалобы <?php if ($complaintsList) echo '('.array_sum($complaintsList).')'; ?></a></li>
            <li role="presentation"><a href="#place-view-metric-phone-click" aria-controls="place-view-metric-phone-click" role="tab" data-toggle="tab">Клики на кнопку "показать номер"</a></li>
        </ul>

        <!-- Tab panels -->
        <div class="tab-content">

            <? //Информация ?>
            <div role="tabpanel" class="tab-pane active" id="place-view-home">
                <div class="mdc-layout-grid__inner">
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                        <h2 class="mdc-typography mdc-typography--headline6">Информация</h2>
                        <p>
                            <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                            <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                                'class' => 'btn btn-danger',
                                'data' => [
                                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </p>

                        <?php try {
                            echo DetailView::widget([
                                'model' => $model,
                                'attributes' => [
                                    'business.client_id',
                                    'business_id',
                                    'id',
                                    'slug',
                                    [
                                        'label' => 'Город',
                                        'attribute' => 'business.city.name',
                                    ],
                                    'address',
                                    'cityDistrict.name',
                                    'neighbourhood.name',
                                    [
                                        'label' => Yii::t('common', 'Metro stations'),
                                        'value' => $metroStationData
                                            ? implode(', ', $metroStationData)
                                            : null,
                                    ],
                                    //'city_district_id',
                                    //'neighbourhood_id',
                                    //'metro_station_id',
                                    [
                                        'attribute' => 'rooms',
                                        'value' => ($model->rooms == 100) ? 'Студия' : $model->rooms,
                                    ],
                                    'guests',
                                    'price',
                                    'from_price:boolean',
                                    'email:email',
                                    [
                                        'label' => 'Телефоны',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
                                            return implode(", ", ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                                        }
                                    ],
                                    [
                                        'label' => 'Viber',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->all();
                                            return implode(", ", ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                                        }
                                    ],
                                    [
                                        'label' => 'WhatsApp',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->all();
                                            return implode("", ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                                        }
                                    ],
                                    [
                                        'label' => 'Кол-во кликов на "Показать телефон"',
                                        'value' => $model->business->getMetricClicks()->count(),
                                    ],
                                    [
                                        'label' => 'Кол-во добавлений в избранное',
                                        'value' =>  $model->business->favorite_counter,
                                    ],
                                    [
                                        'label' => 'Кол-во открытий объявлений',
                                        'value' => $model->business->getMetricViews()->count(),
                                    ],
                                    'business.send_sms:boolean',
                                    'our_phone',
                                    [
                                        'label' => Yii::t('backend', 'Fix Phone'),
                                        'value' => function ($model) {
                                            return ($model->fix_phone) ? 'да' : 'нет';
                                        }
                                    ],
                                    'owner_name',
                                    'description:ntext',
                                    [
                                        'label' => 'Блок другие квартиры владельца',
                                        'attribute' => 'other_properties_status',
                                        'value' => $model->other_properties_status ? 'Да' : 'Нет',

                                    ],
                                    'lat',
                                    'lng',
                                    'business.status',
//                                    'position',
                                    //'click_position',
                                    'title',
                                    'hourly_rent',
                                    [
                                        'label' => 'Ссылка на видео (youtube.com)',
                                        'value' => function ($model) {
                                            if (isset($model->business->videos[0]) && $model->business->videos[0]->link != '') {
                                                $link = $model->business->videos[0]->link;
                                            } else {
                                                $link = 'нет';
                                            }

                                            return $link;
                                        }
                                    ],
                                    'complaints_count',
                                    'business.created_at:datetime',
                                    'business.updated_at:datetime',
                                    'business.created_by',
                                    'business.updated_by',
                                    'sorting_points'
                                ],
                            ]);
                        } catch (Exception $e) {
                        } ?>
                    </div>

                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                        <h2 class="mdc-typography mdc-typography--headline6">Периоды</h2>

                        <?php try {
                            echo GridView::widget([
                                'dataProvider' => $dataProvider,
                                'filterModel' => $searchModel,
                                'columns' => [
                                    //'business_id',
                                    'invoice_id',
                                    'id',
                                    [
                                        'attribute' => 'start_date',
                                        'value' => function (Period $model) {
                                            return SmartDateTimeFormatHelper::go(strtotime($model->start_date));
                                        },
                                    ],
                                    [
                                        'attribute' => 'end_date',
                                        'value' => function (Period $model) {
                                            return SmartDateTimeFormatHelper::go(strtotime($model->end_date));
                                        },
                                    ],
                                    [
                                        'attribute' => 'total',
                                        'value' => function (Period $model) {
                                            return Yii::$app->formatter->asDecimal($model->total, '2');
                                        }
                                    ],
//                                    'position',
                                    'description:ntext',
                                    // 'created_at',
                                    // 'updated_at',

                                    [
                                        'class' => 'yii\grid\ActionColumn',
                                        'urlCreator' => function ($action, $model, $key, $index) {
                                            if ($action === 'view') {
                                                $url = Url::to(['period/view', 'id' => $model->id ]);
                                                return $url;
                                            }

                                            if ($action === 'update') {
                                                $url = Url::to(['period/update', 'id' => $model->id ]);
                                                return $url;
                                            }

                                            if ($action === 'delete') {
                                                $url = Url::to(['period/delete', 'id' => $model->id ]);
                                                return $url;
                                            }

                                        }
                                    ],
                                ],
                            ]);
                        } catch (Exception $e) {
                        } ?>
                    </div>

                </div>
            </div>

            <? //Cтатистика ?>
            <div role="tabpanel" class="tab-pane" id="place-view-statistic">
                <?= $this->render('_date-range-picker-form', ['id' => $model->id]) ?>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Просмотры объявления</th>
                        <th>Уникальные просмотры</th>
                        <th>Просмотры телефона</th>
                        <th>Уникальные просмотры телефона</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="st1"><span></span></td>
                        <td class="st0"><span></span></td>
                        <td class="st2"><span></span></td>
                        <td class="st3"><span></span></td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <?php // Жалобы ?>
            <div role="tabpanel" class="tab-pane" id="place-view-complaints">
                <table class="table table-bordered" style="border-top: 0;">
                    <thead>
                    <tr>
                        <th>Название</th>
                        <th>Количество</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($propertyComplaints as $reportType => $complaintName) { ?>
                        <tr>
                            <td>123</td>
                            <td><?= $complaintName; ?></td>
                            <td><?= $complaintsList[$reportType] ?? 0; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php // Клики на кнопку "показать номер"?>
            <div role="tabpanel" class="tab-pane" id="place-view-metric-phone-click">
                <?php try {
                    echo GridView::widget([
                    'dataProvider' => $dataProviderPhoneClick,
                    'filterModel' => $searchModelPhoneClick,
                    'columns' => [
                        [
                            'label' => 'Период',
                            'format' => 'raw',
                            'headerOptions' => ['class' => 'col-md-2'],
                            'contentOptions' => ['class' => 'col-md-2'],
                            'value' => function (MetricPhoneClick $model) use ($searchModelPhoneClick) {
                                return Yii::$app->formatter->asDate($searchModelPhoneClick->clickAtStart, 'dd.MM.y') . ' — '
                                    . Yii::$app->formatter->asDate($searchModelPhoneClick->clickAtEnd, 'dd.MM.y');
                            },
                            'filter' => DateRangePicker::widget([
                                'model' => $searchModelPhoneClick,
                                'attribute' => 'clickAtRange',
                                'convertFormat' => true,
                                'pluginOptions' => [
                                    'alwaysShowCalendars' => true,
                                    'clearBtn' => true,
                                    'locale' => [
                                        'format' => 'd.m.Y',
                                    ],
                                    'ranges' => [
                                        'Сегодня' => ["moment().startOf('day')", "moment()"],
                                        'Вчера' => ["moment().startOf('day').subtract(1,'days')", "moment().endOf('day').subtract(1,'days')"],
                                        'Последние 7 дней' => ["moment().startOf('day').subtract(6, 'days')", "moment()"],
                                        'Последние 30 дней' => ["moment().startOf('day').subtract(29, 'days')", "moment()"],
                                        'Этот месяц' => ["moment().startOf('month')", "moment().endOf('month')"],
                                        'Предыдущий месяц' => ["moment().subtract(1, 'month').startOf('month')", "moment().subtract(1, 'month').endOf('month')"],
                                    ],
                                ],
                            ]),
                        ],
                        [
                            'label' => 'ip-адрес',
                            'attribute' => 'ip',
                            'format' => 'raw',
                            'value' => function(MetricPhoneClick $model) use ($searchModel) {
                                return inet_ntop($model->ip);
                            }
                        ],
                        [
                            'label' => 'Область',
                            'attribute' => 'geo_ip',
                            'format' => 'raw',
                            'value' => function(MetricPhoneClick $model) {
                                if(isset(json_decode($model->geo_ip)->regionName)){
                                    return json_decode($model->geo_ip)->regionName;
                                } else {
                                    return '';
                                }
                            }
                        ],
                        [
                            'label' => 'Интернет провайдер',
                            'attribute' => 'geo_ip',
                            'format' => 'raw',
                            'value' => function(MetricPhoneClick $model) {
                                if(isset(json_decode($model->geo_ip)->isp)) {
                                    return json_decode($model->geo_ip)->isp;
                                } else {
                                    return '';
                                }
                            }
                        ],
                        [
                            'label' => 'Устройство',
                            'attribute' => 'device',
                            'format' => 'raw',
                            'value' => function(MetricPhoneClick $model) {
                                if(isset($model->device)) {
                                    return $model::getDevise()[$model->device];
                                } else {
                                    return '';
                                }
                            }
                        ],
                        [
                            'attribute' => 'created_at',
                            'label' => 'Время просмотра объявления',
                            'format' => 'datetime',
                        ],

                    ],
                ]);
                } catch (Exception $e) {
                } ?>

            </div>
        </div>
    </div>
</div>
