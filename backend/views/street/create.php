<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Street */

$this->title = 'Create Street';
$this->params['breadcrumbs'][] = ['label' => 'Streets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="street-create">

    <h1>Добавить улицу</h1>

    <?= $this->render('_form', [
        'model' => $model,
        'cities' => $cities,
    ]) ?>

</div>
