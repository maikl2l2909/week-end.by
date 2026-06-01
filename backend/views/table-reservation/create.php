<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\TableReservation */

$this->title = Yii::t('backend', 'Create Table Reservation');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Table Reservations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="table-reservation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'placeList' => $placeList,
    ]) ?>

</div>
