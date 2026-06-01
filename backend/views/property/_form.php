<?php

use backend\assets\RotatePhotoButtonAsset;
use common\models\BusinessPhone;
use trntv\filekit\widget\Upload;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use backend\assets\PhoneAsset;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;
use backend\assets\ChosenAsset;
use common\assets\BootstrapSelectAsset;
use yii\widgets\Pjax;
use wbraganca\dynamicform\DynamicFormWidget;

PhoneAsset::register($this);
ChosenAsset::register($this);
RotatePhotoButtonAsset::register($this);
BootstrapSelectAsset::register($this);

$action = Yii::$app->controller->action->id;

$this->registerJs(<<<JS
$(document).on('pjax:complete', function() {
            $('.selectpicker').selectpicker('toggle');
        });
JS
);

$this->registerJs(<<<JS
$('#business-city_id').on( 'change', function () {            
            $.pjax.reload({               
                url: '/' . $action,
                data: {
                    city_id: $(this).val(),
                    id: $('#business-city_id').data('property_id')
                },
                method: 'post',
                container: '#streets_data',
                timeout: false,
                replace : false,        
            });
        });
JS
);

$this->registerCss('
    .form-control {
        background-color: white;
    }
    .form-control:hover {
        background-color: white;
    }
    .house_number, .field-property-street_id {
        padding-left: 0;
        padding-right: 0;
    }
');

/* @var $this yii\web\View */
/* @var $model common\models\Property */
/* @var $modelBusiness common\models\Business */
/* @var $form yii\widgets\ActiveForm */
/* @var $positions array */

$phones = BusinessPhone::find()->select(['phone', 'id'])
                                              ->where(['business_id' => $modelBusiness->id])
                                              ->indexBy('id')
                                              ->column();

$viberPhone = BusinessPhone::find()->select(['phone', 'id'])
    ->where(['business_id' => $modelBusiness->id])
    ->andWhere(['type' => BusinessPhone::VIBER])
    ->indexBy('id')
    ->one();

$whatsAppPhone = BusinessPhone::find()->select(['phone', 'id'])
    ->where(['business_id' => $modelBusiness->id])
    ->andWhere(['type' => BusinessPhone::WHATSAPP])
    ->indexBy('id')
    ->one();
?>
<div class="property-form">

    <?php $form = ActiveForm::begin([
            'id' => 'dynamic-form',
    ]); ?>

    <div class="mdc-layout-grid__inner">
        <div class="mdc-layout-grid__cell">
            <h2 class="mdc-typography mdc-typography--headline6">Информация</h2>

            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'status')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'fix_on_first_position')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'other_properties_status')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?php echo Yii::$app->request->get('client_id')
                        ? $form->field($modelBusiness, 'client_id')->textInput(['value' => Yii::$app->request->get('client_id'), 'readOnly' => true])
                        : $form->field($modelBusiness, 'client_id')->textInput() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'position')->dropDownList($positions, ['prompt'=>'-'])->label('Позиция объявления') ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?php echo $form->field($model, 'rooms')->dropDownList([
                        100 => 'Студия',
                        1 => '1', 2 => '2', 3 => '3', 4 => '4',
                        5 => '5', 6 => '6', 7 => '7', 8 => '8',
                        9 => '9', 10 => '10+',
                    ], ['prompt' => '']); ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'guests')->textInput() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'from_price')->dropDownList([0 => '', 1 => 'От'])->label('Префикс цены') ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'price')->textInput() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'hourly_rent')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'show_statistics')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'send_sms')->checkbox() ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'start_call_time')->widget(\kartik\time\TimePicker::class, [
                        'pluginOptions' => [
                            'showMeridian' => false,
                            'minuteStep' => 30,
                            'defaultTime' => '00:00'
                        ]
                    ]) ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'end_call_time')->widget(\kartik\time\TimePicker::class, [
                        'pluginOptions' => [
                            'showMeridian' => false,
                            'minuteStep' => 30,
                            'defaultTime' => '24:00'
                        ]
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="mdc-layout-grid__cell">
            <h2 class="mdc-typography mdc-typography--headline6">Местоположение</h2>

            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?php echo $form->field($modelBusiness, 'city_id')->dropDownList(ArrayHelper::map($cities, 'id', 'name'), ['prompt'=>'Выберите город',
                        'data-property_id' => $model->id,
                        'onchange' => '
                    $.post( "/property/list-city-districts?id=' . '"+$(this).val(), function ( data ) {
                        $( "select#property-city_district_id" ).html( data );
                    });
                    
                    $.post( "/property/list-neighbourhoods?id=' . '"+$(this).val(), function ( data ) {
                        $( "select#property-neighbourhood_id" ).html( data );
                    });
                    
                    $.post( "/property/list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
                        $( "select#property-metro_station_ids" ).html( data );
                        $( "select#property-metro_station_ids" ).trigger("chosen:updated");
                    });
                    
                    $.post( "/property/list-positions?id=' . '"+$(this).val(), function ( data ) {
                        $( "select#property-position" ).html( data );
                    });
                    ']);
                    ?>
                </div>

                <style>
                    .bootstrap-select.btn-group .dropdown-toggle .filter-option {
                        white-space: nowrap;
                    }
                </style>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?php
                    Pjax::begin([
                        'timeout' => 10000,
                        'id' => 'streets_data'
                    ]);

                    echo $form->field($model, 'street_id', [
                        'options' => ['class' => 'col-lg-12']
                    ])
                        ->dropDownList($streetsData, [
                            'class' => 'selectpicker form-control',
                            'data-live-search' => 'true',
                            'data-style-base' => 'form-control',
                            'data-none-selected-text' => 'Не выбрана улица',
                            'prompt' => '-'
                        ])
                        ->label('Улица');

                    Pjax::end();
                    ?>
                </div>

                <div class="col-lg-12 house_number mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'house_number')->textInput()?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?php echo $form->field($model, 'city_district_id')->dropDownList($cityDistricts, ['prompt'=>'-'])->label('Адм. район города'); ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?php echo $form->field($model, 'neighbourhood_id')->dropDownList($cityNeighbourhoods, ['prompt'=>'-'])->label('Микрорайон'); ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($modelBusiness, 'ad_subway_station_ids')->dropDownList($metroStations ?? [], [
                        'class' => 'ad_subway_station_ids form-control', // класс не удалять, на него прикручивается chosen js
                        'multiple' => true,
                    ])->label('Станция метро'); ?>
                </div>

                <?php //$form->field($model, 'district')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="mdc-layout-grid__cell">
            <h2 class="mdc-typography mdc-typography--headline6">Контакты</h2>

            <?php /* ----------- телефоны ----------------------------------------------*/ ?>
            <div>
                <label>Телефоны</label>
                <div>
                <?php DynamicFormWidget::begin([
                        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                        'widgetBody' => '.dynamic-container-items', // required: css class selector
                        'widgetItem' => '.dynamic-item', // required: css class
                        'limit' => 4, // the maximum times, an element can be cloned (default 999)
                        'min' => 1, // 0 or 1 (default 1)
                        'insertButton' => '.add-item', // css class
                        'deleteButton' => '.remove-item', // css class
                        'model' => $businessPhones[0],
                        'formId' => 'dynamic-form',
                        'formFields' => [
                            'phone',
                        ],
                    ]); ?>

                    <div class="dynamic-container-items"><!-- widgetContainer -->
                        <?php foreach ($businessPhones as $i => $businessPhone): ?>
                            <div class="dynamic-item"><!-- widgetBody -->
                                <div>
                                    <?php
                                    // necessary for update action.
                                    if (! $businessPhone->isNewRecord) {
                                        echo Html::activeHiddenInput($businessPhone, "[{$i}]id");
                                    }
                                    ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <?= $form->field($businessPhone, "[{$i}]phone")->textInput(['maxlength' => true, 'placeholder' => 'номер'])->label(false) ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?= $form->field($businessPhone, "[{$i}]type")->dropDownList([
                                                BusinessPhone::PHONE => 'телефон',
                                                BusinessPhone::VIBER => 'viber',
                                                BusinessPhone::WHATSAPP => 'whatsapp',
                                            ])->label(false); ?>
                                        </div>
                                    </div><!-- .row -->
                                </div>
                                <div>
                                    <div style="display: flex;">
                                        <button type="button" class="add-item btn btn-success btn-xs">Добавить<i class="glyphicon glyphicon-plus"></i></button>
                                        <button type="button" class="remove-item btn btn-danger btn-xs">Удалить<i class="glyphicon glyphicon-minus"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php DynamicFormWidget::end(); ?>
                </div>
            </div>
            <?php /* ----------- конец блока телефоны ----------------------------------------------*/ ?>


            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6">
                    <?= $form->field($model, 'owner_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'fix_phone')->checkbox(); ?>
                </div>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                    <?= $form->field($model, 'our_phone')->textInput() ?>
                </div>
            </div>
        </div>

        <div class="mdc-layout-grid__cell">
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>

        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell">
                    <div class="mdc-layout-grid__inner">
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                            <div class="place-form">
                                <?php Html::beginForm(); ?>

                                <?= Html::label('Введите город, улицу или место:') ?>
                                <br>
                                <?= Html::input('text', 'address', '', ['class' => 'form-control','id' => 'address', 'placeholder' => 'Брест, Ленина 80']) ?>

                                <?= Html::button('Найти на карте', ['class' => 'mdc-button', 'id' => 'button_search_place']) ?>

                                <?php Html::endForm(); ?>
                            </div>
                        </div>
                        <div class="mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                            <?= $form->field($model, 'lat')->textInput(['id' => 'place-lat']) ?>
                        </div>
                        <div class="mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-2-phone">
                            <?= $form->field($model, 'lng')->textInput(['id' => 'place-lng']) ?>
                        </div>
                    </div>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8-desktop">
                    <!-- КАРТА -->
                    <div class="row">
                        <div class="col-md-12 map">
                            <div class="card">
                                <div class="card-content">
                                    <?php
                                    $coord = new LatLng(['lat' => $model->lat, 'lng' => $model->lng]);
                                    $map = new Map([
                                        'center' => $coord,
                                        'zoom' => 14,
                                    ]);

                                    /**
                                     * если у модели не заданы координаты, то задаём их по умолчанию на центр Минска
                                     * */
                                    if ($model->lat > 0 && $model->lng > 0) {
                                        $textJSLatLng = 'position: new google.maps.LatLng('. $coord . '),';
                                    } else {
                                        $textJSLatLng = 'position: new google.maps.LatLng(53.9045397, 27.5615244),';
                                    }
                                    $map->appendScript('
                                    var myMarker = new google.maps.Marker({'
                                        . $textJSLatLng .
                                        'draggable: true
                                    });
                                    
                                    gmap0.setCenter(myMarker.position);
                                    myMarker.setMap(gmap0);
                                    
                                    google.maps.event.addListener(myMarker, \'dragend\', function(evt){
                                        document.getElementById("place-lat").value = evt.latLng.lat();
                                        document.getElementById("place-lng").value = evt.latLng.lng();
                                    });                            
                    ');

                                    // Проценты задаются именно так
                                    $map->width = 100 . '%';
                                    $map->height = 540; // На Airbnb 650px
                                    $map->options['scrollwheel'] = true;

                                    echo $map->display();

                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
            <h2 class="mdc-typography mdc-typography--headline6">Фотографии</h2>

            <?= $form->field($modelBusiness, 'photos')->widget(
                Upload::className(),
                [
                    'url' => ['file-storage/upload'],
                    'sortable' => true,
                    'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
                    'maxFileSize' => 10000000, // 10 MiB
                    'maxNumberOfFiles' => 30
                ]);
            ?>
        </div>

        <div class="mdc-layout-grid__cell">
            <?= $form->field($modelVideo, 'link')->textInput(); ?>
        </div>

        <div class="mdc-layout-grid__cell">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?php //= $form->field($model, 'click_position')->textInput(); ?>

    <?= $model->isNewRecord ? $form->field($model, 'slug')->textInput(['maxlength' => true]) : '' ?>

    <div class="form-group">
        <?= Html::submitButton(
                Yii::t('backend', 'Save'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
