<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\TableReservation;

/* @var $this yii\web\View */
/* @var $model common\models\TableReservation */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Table Reservations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="table-reservation-view">

    <h1><?= Html::encode($this->title) ?></h1>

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

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'place.name',
            'user_name',
            'user_phone',
            'reservation_date:datetime',
            'guests',
            'comment:ntext',
            [
                'label' => 'ip',
                'value' => function($model) {
                    if(isset($model->ip)) {
                        return inet_ntop($model->ip);
                    } else {
                        return '';
                    }
                },
            ],
            //'ip',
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
                }
            ],
            'created_at:datetime',
            'updated_at:datetime',
            'confirm_date:datetime',
            'token'
        ],
    ]) ?>

</div>
