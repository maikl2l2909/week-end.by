<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = 'Update Long Term Rental: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Long Term Rentals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="long-term-rental-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
