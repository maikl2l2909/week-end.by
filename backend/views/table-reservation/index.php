<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use backend\assets\GridReservationTableAsset;
use common\models\TableReservation;

GridReservationTableAsset::register($this);
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TableReservationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Table Reservation');
$this->params['breadcrumbs'][] = $this->title;

$script = <<< JS
$(document).ready(function() {
    if (Notification.permission !== "denied") {
                Notification.requestPermission(function (permission) {});
            }
    setInterval(function(){ $("#refreshButton").click(); }, 5000);
});
JS;
$this->registerJs($script);
?>
<div class="table-reservation-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Table Reservation'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php $status = Yii::$app->request->get('TableReservationSearch')['status']; ?>
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <?php if($status == null) { ?>
        <li role="presentation" class="active"><?= Html::a("Все заказы", ['table-reservation/index']) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Все заказы", ['table-reservation/index']) ?></li>
        <?php } ?>

        <?php if($status == '' . TableReservation::EXPECTS) { ?>
            <li role="presentation" class="active"><?= Html::a("Ожидает", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::EXPECTS]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Ожидает", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::EXPECTS]) ?></li>
        <?php } ?>

        <?php if($status == TableReservation::CONFIRMED) { ?>
            <li role="presentation" class="active"><?= Html::a("Подтверждён", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::CONFIRMED]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Подтверждён", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::CONFIRMED]) ?></li>
        <?php } ?>

        <?php if($status == TableReservation::DECLINED) { ?>
            <li role="presentation" class="active"><?= Html::a("Отклонён", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::DECLINED]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Отклонён", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::DECLINED]) ?></li>
        <?php } ?>

        <?php if($status == TableReservation::OUR_CALL) { ?>
            <li role="presentation" class="active"><?= Html::a("Наш звонок", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::OUR_CALL]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Наш звонок", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::OUR_CALL]) ?></li>
        <?php } ?>

        <?php if($status == TableReservation::TO_PAY) { ?>
            <li role="presentation" class="active"><?= Html::a("К оплате", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::TO_PAY]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("К оплате", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::TO_PAY]) ?></li>
        <?php } ?>

        <?php if($status == TableReservation::NON_APPEARANCE) { ?>
            <li role="presentation" class="active"><?= Html::a("Неявка", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::NON_APPEARANCE]) ?></li>
        <?php } else { ?>
            <li role="presentation"><?= Html::a("Неявка", ['table-reservation/index', 'TableReservationSearch[status]' => TableReservation::NON_APPEARANCE]) ?></li>
        <?php } ?>

    </ul>
    <br>
    <!-- Tab panels -->
    <div class="tab-content">
        <? //Все заказы ?>
        <div role="tabpanel" class="tab-pane active" id="reservation-view-all">
        <?php Pjax::begin(); ?>

        <?php // push-уведомление
        if($notification) {
            \backend\assets\NotificationAsset::register($this);
        }
        ?>

            <?= Html::a("Обновить", ['table-reservation/index', 'page' => Yii::$app->request->get('page'), 'TableReservationSearch[status]' => Yii::$app->request->get('TableReservationSearch')['status'], 'countReservation' => $dataProvider->getTotalCount() ], ['style' => 'display:none', 'id' => 'refreshButton']) ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'rowOptions' => function ($model) {
                    switch ($model->status) {
                        case TableReservation::EXPECTS:
                            return ['class' => 'warning'];
                            break;
                        case TableReservation::CONFIRMED:
                            return ['class' => 'success'];
                            break;
                        case TableReservation::DECLINED:
                            return ['class' => 'danger'];
                            break;
                        case TableReservation::OUR_CALL:
                            return ['class' => 'info'];
                            break;
                        case TableReservation::TO_PAY:
                            return ['style' => 'background:rgba(0, 108, 82, 0.3);'];
                            break;
                        case TableReservation::NON_APPEARANCE:
                            return ['style' => 'background:rgba(254, 147, 82, 0.4);'];
                            break;
                    }
                    if($model->status == 0) {
                        return ['class' => 'info'];
                    }
                },
                'columns' => [
                    'id',
                    'created_at:datetime',
                    [
                        'label' => Yii::t('backend', 'Timer'),
                        'value' => function ($model) {
                            $datetime1 = new DateTime("now");
                            $datetime2 = new DateTime(date('d-m-Y H:i:s', $model->created_at));
                            $interval = $datetime1->diff($datetime2);

                            if($model->status == 0) {

                                if($interval->d > 0) {
                                    $timer = $interval->format('%d ') . 'дн. назад';
                                    return $timer;
                                }
                                if($interval->h > 0) {
                                    $timer = $interval->format('%h ') . 'ч. назад';
                                    return $timer;
                                }
                                if($interval->i > 0) {
                                    $timer = $interval->format('%i ') . 'мин. назад';
                                    return $timer;
                                }
                                if($interval->s > 0) {
                                    $timer = $interval->format('%s ') . 'сек назад';
                                    return $timer;
                                }
                            } else {
                                return false;
                            }
                        },
                    ],
                    'user_name',
                    'user_phone',
                    'place.name',
                    'reservation_date:datetime',

                    // 'guests',
                    [
                        'attribute' => 'guests',
                        /*'value' => function ($model) {
                            return $model->guests >= 21 ? '20+' : $model->guests;
                        },*/
                        'headerOptions' => ['style' => 'width:5%'],
                    ],
                    //'comment:ntext',
                    //'ip',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'status'],
                        'value' => function($model) {
                            return Html::dropDownList('status', $model->status, \common\models\TableReservation::getStatusList(),
                            [
                                   'data-id' => $model->id
                            ]);
                        },
                        'filter' => '',
                        'headerOptions' => ['style' => 'width:7%'],
                    ],
                    //'type_reservation',
                    [
                        'attribute' => 'type_reservation',
                        'value' => function ($model) {
                            if($model->type_reservation == 1) {
                                return 'менеджер';
                            } else {
                                return 'автоматически';
                            }
                        },
                        'headerOptions' => ['style' => 'width:5%'],
                    ],
                    'confirm_date:datetime',

                    //'updated_at:datetime',

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{copy} {view} {update} {delete}',
                        'buttons' => [
                            'copy' => function ($url) {
                                return Html::a('<i class="glyphicon glyphicon-copy"></i>', $url, ['title' => 'Копировать бронь']);
                            },
                        ],
                    ],
                ],
            ]); ?>
        <?php Pjax::end(); ?>
        </div>
    </div>
</div>
