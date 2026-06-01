<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = Yii::t('backend','Update Long Term Rental') . ' : ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Long Term Rentals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>

<?php echo $this->render('_form', [
    'model' => $model,
    'cities' => $cities,
    'modelBusiness' => $modelBusiness,
    'cityNeighbourhoods' => $cityNeighbourhoods,
    'cityDistricts' => $cityDistricts,
    'streetsData' => $streetsData,
    'metroStations' => $metroStations,
    'textJSLat' => $textJSLat,
    'textJSLng' => $textJSLng,
    'businessPhones' => $businessPhones
]) ?>

