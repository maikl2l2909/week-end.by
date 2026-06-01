<?php

use frontend\assets\AccountAsset;
use yii\helpers\Html;

//JivositeAccountAsset::register($this);
/* @var $this yii\web\View
 * @var $model common\models\Property
 * @var $cities [] common\models\City
 * @var $neighbourhoods [] common\models\Neighbourhood
 * @var $cityDistricts [] common\models\CityDistrict
 * @var $metroStations [] common\models\MetroStation
 */

$this->title = Yii::t('frontend', 'Update listing') . ": $model->address";
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Flats'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->address, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');

$this->registerCssFile(appendTimestamp('/css/account-property-update.css'), [
    'depends' => AccountAsset::class
]);
?>
<div class="property-update">

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'neighbourhoods' => $neighbourhoods,
        'cityDistricts' => $cityDistricts,
        'metroStations' => $metroStations,
        'streetsData' => $streetsData,
        'modelVideo' => $modelVideo,
    ]) ?>

</div>
