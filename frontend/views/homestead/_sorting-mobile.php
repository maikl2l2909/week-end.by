<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \yii\helpers\ArrayHelper;
use yii\helpers\Url;

$this->registerCss("
.field-sort {
    margin-right: 15px;
} 
@media (max-width: 770px and min-width: 750px) {
    .container-fluid{
        padding-right: 5px;
        padding-left: 5px; 
        margin: 0; 
        width: calc(100% - 20px);
    } 
    .navbar > .container .navbar-brand, .navbar > .container-fluid .navbar-brand {
        margin-left: 0; 
        font-size: 16px; 
        padding: 0 5px;
    } 
    .navbar .navbar-nav > li > a {
        font-size: 12px; 
        padding: 0 5px;
    } 
    .btn, .btn.btn-primary {
        font-size: 12px; 
        padding: 5px 10px;
    } 
    .footer {
        width: calc(100% - 3px);
    } 
    .footer .container {
        width:calc(100% - 25px); 
        padding: 0 10px;
    } 
    .mdc-layout-grid {
        padding-right: 0px;
    } 
    .col-sm-5, .col-xs-5, .col-xs-5, .col-sm-1 {
        padding: 0 5px; 
        font-size: 12px;
    } 
    .col-sm-5 {
        width: 36%;
    } 
} 
@media (max-width: 750px) {
    .field-sort { 
        margin-right: 0;
    } 
    .mdc-layout-grid {
        padding: 0;
    } 
    .container-fluid {
        width: calc(100% - 30px )
    } 
    .form-group {
        margin-bottom: 0;
    }
}");

$this->registerJs("
    $('#filterForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY); ?>

<div class="sort-block">
    <?php
    $form = ActiveForm::begin([
        'id' => 'filterForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $citySlug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]);
    if ( !isset(Yii::$app->request->get()['sort']) )
        $model->sort = 'actually';
    echo $form->field($model, 'sort')
        ->radioList(['actually' => 'По актуальности', 'price' => 'По возрастанию цены', '-price' => 'По убыванию цены'],
            [
                'unselect' => null,
                'item' => function ($index, $label, $name, $checked, $value) {
                    return Html::radio($name, $checked, ['value' => $value, 'id' => $value, 'class' => 'radio-sorting']) .
                        '<label for=' . $value . '><span>' . $label . '</span></label>';
                },
            ])
        ->label(false);

    ActiveForm::end(); ?>
</div>