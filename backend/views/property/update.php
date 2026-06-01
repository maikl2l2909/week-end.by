<?php

use backend\assets\BackendAsset;

/* @var $this yii\web\View */
/* @var $model common\models\Property */
/* @var $positions array */

$this->title = 'Квартира на сутки: ' . $modelBusiness->city->name . ', ' . $model->address;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Properties'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $modelBusiness->city->name . ', ' . $model->address, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

$this->registerCssFile(appendTimestamp('/css/property-update.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="property-update">

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'cityNeighbourhoods' => $cityNeighbourhoods,
        'cityDistricts' => $cityDistricts,
        'metroStations' => $metroStations,
        'modelVideo' => $modelVideo,
        'positions' => $positions,
        'streetsData' => $streetsData,
        'businessPhones' => $businessPhones
    ]) ?>

</div>
