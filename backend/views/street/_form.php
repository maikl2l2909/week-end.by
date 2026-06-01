<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Street;

/* @var $this yii\web\View */
/* @var $model common\models\Street */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="street-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map($cities, 'id', 'name'))->label('Город') ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('Название улицы') ?>

    <?= $form->field($model, 'status')->checkbox()->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
