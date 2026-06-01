<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */

$this->title = Yii::t('backend', 'Create Stomatology');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Stomatologies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stomatology-create">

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
