<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\ExchangeRatesDaily */

$this->title = 'Update Exchange Rates Daily: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Exchange Rates Dailies', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="exchange-rates-daily-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
