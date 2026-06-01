<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Homestead */

$this->title = Yii::t('backend', 'Create Homestead');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Homesteads'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="homestead-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'modelVideo' => $modelVideo,
        'positions' => $positions,
    ]) ?>

</div>
