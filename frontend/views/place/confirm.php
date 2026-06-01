<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TableReservation */

?>
<div class="table-reservation-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id',
            //'place_id',
            'created_at:datetime',
            'user_name',
            'user_phone',
            'reservation_date:datetime',
            'guests',
            'comment:ntext',
            //'ip',
            //'status',
            //'updated_at',
            //'token'
        ],
    ]) ?>
    <p>
        <?php if($model->status == 0) { ?>
            <?= Html::a(Yii::t('frontend', 'Accept'), ['', 'token' => $model->token, 'status' => '1'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a(Yii::t('frontend', 'Cancel'), ['', 'token' => $model->token, 'status' => '2'], ['class' => 'btn btn-danger']) ?>
        <?php } ?>
    </p>
</div>
