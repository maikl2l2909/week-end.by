<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $name common\models\Place->name */
/* @var $model common\models\OpeningHours */

$this->title = Yii::t('backend', 'Opening hours') . ": $name";
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Places'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $name, 'url' => ['view', 'id' => $model->stomatology_id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Opening hours');
$this->registerCss('.separator {margin: 5px 0px;}');

?>
<div class="work-time-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_openingHoursForm', [
        'model' => $model,
    ]) ?>

</div>
