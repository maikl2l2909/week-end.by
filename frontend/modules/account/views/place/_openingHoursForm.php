<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use kartik\time\TimePicker;
use frontend\assets\OpeningHoursAsset;

/* @var $this yii\web\View */
/* @var $model common\models\OpeningHours */
/* @var $form ActiveForm */

OpeningHoursAsset::register($this);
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
    <?= $form->field($model, 'mon_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'mon_round_the_clock')->checkbox()->label('Круглосуточно'); ?>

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
    <?= $form->field($model, 'tue_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'tue_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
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
    <?= $form->field($model, 'wed_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'wed_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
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
    <?= $form->field($model, 'thu_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'thu_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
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
    <?= $form->field($model, 'fri_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'fri_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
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
    <?= $form->field($model, 'sat_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'sat_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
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
    <?= $form->field($model, 'sun_off')->checkbox()->label('Выходной'); ?>
    <?= $form->field($model, 'sun_round_the_clock')->checkbox()->label('Круглосуточно'); ?>
    
    <div class="empty_separator"></div>
    <div class="form-group">
        <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>

</div><!-- modules-account-place-time -->