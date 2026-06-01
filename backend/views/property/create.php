<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Property */
/* @var $modelBusiness common\models\Business */

$this->title = Yii::t('backend', 'Create Property');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Properties'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="property-create">

    <h1><?= Html::encode($this->title) ?></h1>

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
        'businessPhones' => $businessPhones,
    ]) ?>

</div>
