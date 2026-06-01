<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Place */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stomatology-form" style="float: right; margin-top: 30px;">
    <?= Html::beginForm(['view'], 'get', ['data-pjax' => '', 'class' => 'form-inline']); ?>
    <?= Html::hiddenInput('id', $id);?>
    <?= Html::input('text', 'daterange', 'statistic', ['id' => 'daterange', 'class' => 'form-control'])?>
    <?= Html::endForm() ?>
</div>
