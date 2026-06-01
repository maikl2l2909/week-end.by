<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\CityDistrict */

$this->title = Yii::t('backend', 'Create City District');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'City Districts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="city-district-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'activeCityList' => $activeCityList,
    ]) ?>

</div>
