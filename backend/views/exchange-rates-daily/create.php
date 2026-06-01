<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\ExchangeRatesDaily */

$this->title = 'Create Exchange Rates Daily';
$this->params['breadcrumbs'][] = ['label' => 'Exchange Rates Dailies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="exchange-rates-daily-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
