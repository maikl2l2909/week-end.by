<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Zoom */
/* @var $cities \common\models\City [] */
/* @var $businessCategories \common\models\Category [] */

$this->title = 'Update Zoom: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Zooms', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="zoom-update">

    <?php echo $this->render('_form-update', [
        'model' => $model,
        'cities' => $cities,
        'businessCategories' => $businessCategories,
    ]) ?>

</div>
