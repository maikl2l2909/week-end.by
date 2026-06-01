<?php

use backend\assets\BackendAsset;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Homestead */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Homestead',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Homesteads'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

$this->registerCssFile(appendTimestamp('/css/homestead-update.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="homestead-update mdc-layout-grid">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'modelVideo' => $modelVideo,
        'positions' => $positions,
    ]) ?>

</div>
