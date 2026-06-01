<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 11.09.2017
 * Time: 12:39
 */

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\TableReservation;
use common\models\Place;

\backend\assets\DateRangePickerAsset::register($this);
\frontend\assets\DateRangeInputAsset::register($this);


$this->title = Yii::t('common', 'Reservation') . ": $place->name - $place->address"; ?>

<div class="date-range-picker" style="margin-bottom: 20px; display: flex">
        <?php
            echo Html::beginForm(['reservation'], 'get', ['class' => 'form-inline']);
            echo Html::hiddenInput('id',Yii::$app->request->get('id'), null);
            echo Html::input('text', 'daterange', null, ['id' => 'daterangeinput', 'class' => 'form-control']);
            echo Html::submitButton('Посмотреть за период', ['class' => 'btn btn-success']);
            echo Html::endForm();
        ?>
    <div style="margin-bottom: 5px; margin-left: 10px;">
        <a class="btn btn-info" href="/account/place/reservation?id=<?= Yii::$app->request->get('id')?>">Сбросить фильтрацию</a>
    </div>
</div>


<?php $totalGuests = 0;
echo GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'options' => ['style' => 'margin-bottom:70px;'],
    'showFooter'=> TRUE,
    'footerRowOptions'=>['style'=>'font-weight:bold;text-decoration: underline;'],
    'columns' => [
        [
            'attribute' => 'user_name',
            'footer' => 'ВСЕГО : броней - ' . $dataProvider->getTotalCount(),
        ],
        'user_phone',
        'reservation_date:datetime',
        [
            'attribute' => 'guests',
            'footer' => 'гостей - ' . Place::totalGuests($dataProvider->models,'guests'),
        ],
        [
            'attribute' => 'status',
            'value' => function($model) {
                switch ($model->status) {
                    case TableReservation::EXPECTS:
                        return 'Ожидает';
                        break;
                    case TableReservation::CONFIRMED:
                        return 'Подтвержден';
                        break;
                    case TableReservation::DECLINED:
                        return 'Отклонен';
                        break;
                    case TableReservation::OUR_CALL:
                        return 'Наш звонок';
                        break;
                    case TableReservation::TO_PAY:
                        return 'К оплате';
                        break;
                    case TableReservation::NON_APPEARANCE:
                        return 'Неявка';
                        break;
                }
            },
            'filter' => Html::activeDropDownList($searchModel, 'status', \common\models\TableReservation::getStatusList(), ['class'=>'form-control', 'prompt' => 'Все статусы']),
        ],
        'created_at:datetime',
    ],
]);