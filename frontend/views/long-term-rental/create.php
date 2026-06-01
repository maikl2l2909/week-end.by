<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = 'Create Long Term Rental';
$this->params['breadcrumbs'][] = ['label' => 'Long Term Rentals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="long-term-rental-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
