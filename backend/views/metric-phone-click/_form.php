<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\MetricPhoneClick */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="metric-phone-click-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'business_id')->textInput() ?>

    <?= $form->field($model, 'ip')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
