<?php

use backend\assets\BackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;


/* @var $this yii\web\View */
/* @var $model common\models\Invoice */

$this->title = 'Новый счёт';
$this->params['breadcrumbs'][] = ['label' => 'Счета', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/invoice-create.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="invoice-create">
    <div class="mdc-layout-grid">

        <?php echo $this->render('_form', [
            'model' => $model,
            'periods' => $periods,
        ]) ?>

    </div>
</div>
