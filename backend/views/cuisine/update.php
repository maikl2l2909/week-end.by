<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Cuisine */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Cuisine',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Cuisines'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="cuisine-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
