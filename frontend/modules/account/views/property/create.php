<?php

use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use frontend\assets\MetroInputAsset;

//JivositeAccountAsset::register($this);
MetroInputAsset::register($this);

/* @var $this yii\web\View
 * @var $model common\models\Property
 * @var $cities [] common\models\City
 * @var $neighbourhoods [] common\models\Neighbourhood
 * @var $cityDistricts [] common\models\CityDistrict
 * @var $metroStations [] common\models\MetroStation
 */

$this->title = 'Добавить объявление';
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Flats'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<style>
    .thumbnail {
        padding: 24px;
    }
    @media (max-width: 767px) {
        .wrap > .container {
            padding-right: 0;
            padding-left: 0;
        }
        h1 {
            margin-left: 16px;
        }
        .thumbnail {
            padding: 16px;
        }
    }
    .h3 {
        font-weight: 400;
    }
</style>
<h1><?= Html::encode($this->title) ?></h1>

<div class="thumbnail">
    <div class="property-create">

        <?= $this->render('_form', [
            'model' => $model,
            'modelBusiness' => $modelBusiness,
            'modelBusinessPhone' => $modelBusinessPhone,
            'cities' => $cities,
            'neighbourhoods' => $neighbourhoods,
            'cityDistricts' => $cityDistricts,
            'metroStations' => $metroStations,
            'modelVideo' => $modelVideo,
            'streetsData' => $streetsData,
        ]) ?>

    </div>
</div>