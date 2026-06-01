<?php

use backend\assets\BackendAsset;


/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $business common\models\Business */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Hotel',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Hotels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile(appendTimestamp('/css/hotel-create.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="hotel-create">
    <div class="mdc-layout-grid">

        <?php echo $this->render('_form', [
            'model' => $model,
            'business' => $business,
        ]) ?>

    </div>
</div>
