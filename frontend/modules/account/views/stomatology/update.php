<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'Update {modelClass}: ', [
    'modelClass' => 'Stomatology',
]) . $model->name;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Stomatologies'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');
?>
<div class="stomatology-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'neighbourhoods' => $neighbourhoods,
        'cityDistricts' => $cityDistricts,
        'metroStations' => $metroStations,
    ]) ?>

</div>
