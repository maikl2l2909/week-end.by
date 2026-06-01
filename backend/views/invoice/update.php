<?php

use backend\assets\BackendAsset;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Invoice */

$this->title = 'Update Invoice: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';

$this->registerCssFile(appendTimestamp('/css/invoice-update.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="invoice-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'periods' => $periods ?? null,
    ]) ?>

</div>
