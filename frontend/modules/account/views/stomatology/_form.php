<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use frontend\assets\PhoneAsset;
use frontend\assets\MetroInputAsset;
use frontend\assets\YandexMapsAsset;

PhoneAsset::register($this);
MetroInputAsset::register($this);
YandexMapsAsset::register($this);

if($model->lat > 0 && $model->lng > 0) {
    $textJSLat = $model->lat;
    $textJSLng = $model->lng;
} else {
    $textJSLat = 53.9045397;
    $textJSLng = 27.5615244;
}

$this->registerJsVar('textJsLat', $textJSLat);
$this->registerJsVar('textJsLng', $textJSLng);

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */
/* @var $form yii\widgets\ActiveForm */

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
    ->where(['business_id' => $modelBusiness->id])
    ->indexBy('id')
    ->column();
?>
<div class="stomatology-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php //echo Yii::$app->request->get('client_id') ? $form->field($model, 'client_id')->textInput(['value'=>Yii::$app->request->get('client_id'),'readOnly'=> true]) : $form->field($model, 'client_id')->textInput() ?>

    <?php echo $form->field($modelBusiness, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map(
        $cities,
        'id',
        'name'
    ), ['prompt'=>'Выберите город',
        'onchange' => '
        $.post( "/account/stomatology/list-city-districts?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-city_district_id" ).html( data );
        });
        $.post( "/account/stomatology/list-neighbourhoods?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-neighbourhood_id" ).html( data );
        });
         $.post( "/account/stomatology/list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-metro_station_id" ).html( data );
        });
        ']);
    ?>

    <?//= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?//= $form->field($model, 'client_id')->textInput() ?>

    <?php echo $form->field($model, 'city_district_id')->dropDownList($cityDistricts, ['prompt'=>'-'])->label('Адм. район города'); ?>

    <?php echo $form->field($model, 'neighbourhood_id')->dropDownList($neighbourhoods, ['prompt'=>'-'])->label('Микрорайон'); ?>

    <?php
        echo '<div style="display: none" id="metro-input">';
        echo $form->field($model, 'metro_station_id')->dropDownList($metroStations, ['prompt'=>'-'])->label('Станция метро');
        echo '</div>';
    ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?php if (!empty($phones) ) { ?>
        <? if($model->fix_phone) { ?>
            <?php foreach ($phones as $id => $number) { ?>
                <?= $form->field($modelBusiness, "phone[{$id}]")->textInput(['value' => $number, 'readonly' => true])->label(Yii::t('frontend' , 'Phone')) ?>
            <?php } ?>
        <? } else { ?>
            <?php foreach ($phones as $id => $number) { ?>
                <?= $form->field($modelBusiness, "phone[{$id}]")->textInput(['value' => $number])->label(Yii::t('frontend' , 'Phone')) ?>
            <?php } ?>
            <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>
            <a class="btn btn-success addPhone">Добавить телефон</a>
        <? } ?>
    <?php } else { ?>
        <?= $form->field($modelBusinessPhone, "phone[]",['inputOptions' => ['class' => 'form-control'] ])->textInput() ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>
        <a class="btn btn-success addPhone">Добавить телефон</a>
    <?php } ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'UNP')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'site')->textInput(['maxlength' => true]) ?>

    <div class="stomatology-form">

        <?php Html::beginForm(); ?>
        <?= Html::label('Введите город, улицу или место:') ?>
        <br>
        <?= Html::input('text', 'address', '', [ 'class' => '','id' => 'address', 'placeholder' => 'Минск, Ленина 20']) ?>
        <p></p>
        <?= Html::button('Найти на карте', ['class' => 'btn btn-success', 'id' => 'button_search_place']) ?>
        <p></p>
        <?php Html::endForm(); ?>

    </div>

    <?= $form->field($model, 'lat')->textInput(['id' => 'place-lat']) ?>

    <?= $form->field($model, 'lng')->textInput(['id' => 'place-lng']) ?>

    <!-- КАРТА -->
    <div class="row">
        <div class="col-md-12 map">
            <div class="card">
                <div class="card-content">
                    <!-- КАРТА -->
                    <div class="row">
                        <div class="col-md-12 map">
                            <div class="card">
                                <div class="card-content">
                                    <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?//= $form->field($model, 'status')->textInput() ?>

    <?//= $form->field($model, 'position')->textInput() ?>

    <?= $form->field($model, 'other')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'parking')->checkbox() ?>

    <?= $form->field($model, 'installment')->checkbox() ?>

    <?= $form->field($model, 'children')->checkbox() ?>

    <?= $form->field($model, 'halva')->checkbox() ?>

    <?= $form->field($model, 'card_payments')->checkbox() ?>

    <?//= $form->field($model, 'created_at')->textInput() ?>

    <?//= $form->field($model, 'updated_at')->textInput() ?>

    <?//= $form->field($model, 'created_by')->textInput() ?>

    <?//= $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Add') : Yii::t('frontend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
