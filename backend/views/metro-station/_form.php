<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\MetroStation */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="metro-station-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->field($model, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map($activeCityList, 'id', 'name'), ['prompt'=>'Выберите город'])->label('Город'); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'lat')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'lng')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
