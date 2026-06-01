<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $businessPositionModels common\models\BusinessPosition [] */
/* @var $cities \common\models\City [] */
/* @var $businessCategories \common\models\Category [] */

$this->title = 'Create Business Position';
$this->params['breadcrumbs'][] = ['label' => 'Business Positions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="business-position-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form-create', [
        'businessPositionModels' => $businessPositionModels,
        'cities' => $cities,
        'businessCategories' => $businessCategories,
        'placeType' => $placeType,
    ]) ?>

</div>
