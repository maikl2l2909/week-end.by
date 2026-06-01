<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model common\models\OpeningHours */
/* @var $form ActiveForm */
?>
<div class="modules-account-place-time">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'form-inline']
    ]); ?>

    <div class="separator">Понедельник</div>
    <?= $form->field($model, 'mon_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
            ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'mon_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Вторник</div>
    <?= $form->field($model, 'tue_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'tue_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Среда</div>
    <?= $form->field($model, 'wed_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'wed_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Четверг</div>
    <?= $form->field($model, 'thu_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'thu_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Пятница</div>
    <?= $form->field($model, 'fri_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'fri_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Суббота</div>
    <?= $form->field($model, 'sat_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'sat_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="separator">Воскресение</div>
    <?= $form->field($model, 'sun_from')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '09:00'
        ]
    ])->label('С:'); ?>
    <?= $form->field($model, 'sun_to')->widget(TimePicker::classname(), [
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'minuteStep' => 30,
            'defaultTime' => '23:00'
        ]
    ])->label('До:'); ?>
    <div class="empty_separator"></div>
    <div class="form-group">
        <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>

</div><!-- modules-account-place-time -->