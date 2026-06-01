<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\LongTermRentalSearch */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="long-term-rental-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div style="display: inline-flex; align-items: center;">
        <div class="col-md-2">
            <?= $form
                ->field($model, 'city_id')
                ->label('Город')
                ->dropDownList(common\models\City::getCityList(), ['class'=>'form-control', 'prompt' => 'Все города'])
            ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'address') ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'phone')->label('Телефон') ?>
        </div>

        <div class="col-md-3">
            <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Сбросить', \yii\helpers\Url::to(['index']), [
                'class' => 'btn btn-warning',
            ]); ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
