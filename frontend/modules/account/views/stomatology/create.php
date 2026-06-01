<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */
/* @var $modelBusiness common\models\Business */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'Create Stomatology');
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Stomatologies'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stomatology-create">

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
