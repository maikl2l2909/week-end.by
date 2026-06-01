<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Place */
/* @var $modelBusiness common\models\Business */
/* @var $cities common\models\City[] */

$this->title = Yii::t('backend', 'Update Place') . ': ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Places'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="place-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'metroStation' => $metroStation,
        'modelVideo' => $modelVideo,
        'positions' => $positions,
    ]) ?>

</div>
