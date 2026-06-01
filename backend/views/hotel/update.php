<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $business common\models\Business */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Hotel',
]) . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Hotels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="hotel-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'business' => $business,
    ]) ?>

</div>
