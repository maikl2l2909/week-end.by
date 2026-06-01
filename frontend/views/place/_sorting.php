<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->registerCss("@media (max-width: 760px){ .col-xs-12, .col-lg-8{ width: 100% } }");

$this->registerJs("
    $('#filterForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY); ?>

<div class="filter-block">
    <?php
    $form = ActiveForm::begin([
        'id' => 'filterForm',
        'class' => 'col-md-12',
        'action' => ['place/city', 'citySlug' => $citySlug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]);

    echo $form->field($model, 'sort')
        ->dropDownList(['name' => 'По названию (от А до Я)', '-name' => 'По названию (от Я до А)'], ['prompt' => 'Сортировка'])
        ->label(false);
    ActiveForm::end(); ?>
</div>
