<?php

use backend\assets\BackendAsset;
use common\models\City;

/* @var $cities City[] */
/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Long Term Rental',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Long Term Rentals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<?php echo $this->render('_form', [
    'model' => $model,
    'cities' => $cities,
    'modelBusiness' => $modelBusiness,
    'cityNeighbourhoods' => $cityNeighbourhoods,
    'cityDistricts' => $cityDistricts,
    'streetsData' => $streetsData,
    'textJSLat' => $textJSLat,
    'textJSLng' => $textJSLng,
    'metroStations' => $metroStations,
    'businessPhones' => $businessPhones
]) ?>
