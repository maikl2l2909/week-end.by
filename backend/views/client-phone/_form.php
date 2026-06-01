<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\ClientPhone */
/* @var $form yii\widgets\ActiveForm */
/* @var $clientPhoneModels common\models\ClientPhone [] */
?>

<div class="client-phone-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'client_id')->textInput() ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, "type")->dropDownList(\common\enums\ClientPhoneType::$list, ['prompt' => 'Выберите тип']); ?>

    <?= $form->field($model, "client_phone_role_id")->dropDownList(\yii\helpers\ArrayHelper::map(\common\models\ClientPhoneRole::find()->all(), 'id','name'), ['prompt' => 'Выберите роль']); ?>

    <?= $form->field($model, 'comment')->textarea(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>



