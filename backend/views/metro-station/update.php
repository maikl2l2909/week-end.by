<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\MetroStation */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Metro Station',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Metro Stations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="metro-station-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'activeCityList' => $activeCityList,
    ]) ?>

</div>
