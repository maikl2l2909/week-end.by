<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TableReservation */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Table Reservation',
]) . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Table Reservations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="table-reservation-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'placeList' => $placeList,
    ]) ?>

</div>
