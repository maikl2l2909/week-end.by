<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CityDistrict */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'City District',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'City Districts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="city-district-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'activeCityList' => $activeCityList,
    ]) ?>

</div>
