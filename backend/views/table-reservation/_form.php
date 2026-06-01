<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model common\models\TableReservation */
/* @var $form yii\widgets\ActiveForm */

// автозаполнение DropDownList
$this->registerCssFile(appendTimestamp('filter/bootstrap-chosen.css'),['depends' => [\backend\assets\BackendAsset::className()], 'position' => View::POS_END]);
$this->registerJsFile(appendTimestamp('filter/chosen.jquery.js'),['depends' => [\backend\assets\BackendAsset::className()], 'position' => View::POS_END]);
?>

<div class="table-reservation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'place_id')->dropdownList(\yii\helpers\ArrayHelper::map($placeList, 'id', function($model, $defaultValue) {
        return $model['name'].'-'.$model['address'];
    }), ['prompt' => ''])->label('Название заведения'); ?>

    <?= $form->field($model, 'user_name')->textInput(['maxlength' => true]) ?>

    <?php if(Yii::$app->controller->action->id == 'create') {
        echo $form->field($model, 'user_phone')->textInput(['value' => '+375']);
    } else {
        echo $form->field($model, 'user_phone')->textInput();
    } ?>

    <?= $form->field($model, 'reservation_date')->label('Когда')->widget('trntv\yii\datetime\DateTimeWidget', [
        'clientOptions' => [
            'stepping' => 15,
            'defaultDate' => new \yii\web\JsExpression('moment(new Date()).hours(19).minutes(0)'),
            'allowInputToggle' => false,
            'sideBySide' => true,
            'locale' => 'ru-cn',
            'widgetPositioning' => [
                'horizontal' => 'auto',
                'vertical' => 'auto',
            ],
        ],
    ]); ?>

    <?= $form->field($model, 'guests')->textInput() ?>

    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

    <?//= $form->field($model, 'ip')->textInput() ?>

    <?= $form->field($model, 'status')->dropDownList(\common\models\TableReservation::getStatusList()); ?>

    <?= $form->field($model, 'type_reservation')->hiddenInput()->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
