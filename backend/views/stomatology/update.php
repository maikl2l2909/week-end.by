<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Stomatology',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Stomatologies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="stomatology-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'cityNeighbourhoods' => $cityNeighbourhoods,
        'cityDistricts' => $cityDistricts,
        'metroStations' => $metroStations,
        'positions' => $positions,
    ]) ?>

</div>
