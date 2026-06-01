<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model common\models\TableReservation */
/* @var $form ActiveForm */
?>

<!-- (1) Стартовая орма бронирования -->
<div class="ReservationForm">
    <div class="description-title">Заказать столик</div>
    
    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'smsSendForm-step1'],
    ]); ?>
    
    <?= $form->field($model, 'guests')->label('Гостей')->dropDownList([
        1 => '1 гость',
        2 => '2 гостя',
        3 => '3 гостя',
        4 => '4 гостя',
        5 => '5 гостей',
        6 => '6 гостей',
        7 => '7 гостей',
        8 => '8 гостей',
        9 => '9 гостей',
        10 => '10 гостей',
        11 => '11 гостей',
        12 => '12 гостей',
        13 => '13 гостей',
        14 => '14 гостей',
        15 => '15 гостей',
        16 => '16 гостей',
        17 => '17 гостей',
        18 => '18 гостей',
        19 => '19 гостей',
        20 => '20 гостей',
        21 => 'Больше гостей (20+)'
    ]); ?>
    
    <?= $form->field($model, 'reservation_date')->label('Когда')->widget('trntv\yii\datetime\DateTimeWidget', [
        'clientOptions' => [
            'minDate' => new \yii\web\JsExpression('new Date()'),
            'allowInputToggle' => false,
            'sideBySide' => true,
            'locale' => 'ru-cn',
            'widgetPositioning' => [
                'horizontal' => 'auto',
                'vertical' => 'auto',
            ],
        ],
    ]); ?>
    
    <div class="form-group" style="text-align: center">
        <?= Html::submitButton('Заказать столик', [
            'type' => 'button',
            'class' => 'btn btn-warning btn-group-justified smsSendButton-step1',
        ]); ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>
<!-- / -->
