<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use backend\assets\PhoneAsset;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;

PhoneAsset::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */
/* @var $modelBusiness common\models\Business */
/* @var $form yii\widgets\ActiveForm */
/* @var $positions array */

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                              ->where(['business_id' => $modelBusiness->id])
                                              ->indexBy('id')
                                              ->column();
?>

<div class="stomatology-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo Yii::$app->request->get('client_id') ? $form->field($modelBusiness, 'client_id')->textInput(['value'=>Yii::$app->request->get('client_id'),'readOnly'=> true]) : $form->field($modelBusiness, 'client_id')->textInput() ?>

    <?php echo $form->field($modelBusiness, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map(
        $cities,
        'id',
        'name'
    ), ['prompt'=>'Выберите город',
        'onchange' => '
        $.post( "/stomatology/list-city-districts?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-city_district_id" ).html( data );
        });
        $.post( "/stomatology/list-neighbourhoods?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-neighbourhood_id" ).html( data );
        });
         $.post( "/stomatology/list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
        $( "select#stomatology-metro_station_id" ).html( data );
        });
        $.post( "/stomatology/list-positions?id=' . '"+$(this).val(), function ( data ) {
            $( "select#stomatology-position" ).html( data );
        });
        ']);
    ?>

    <?//= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?//= $form->field($model, 'client_id')->textInput() ?>

    <?php echo $form->field($model, 'city_district_id')->dropDownList($cityDistricts, ['prompt'=>'-'])->label('Адм. район города'); ?>

    <?php echo $form->field($model, 'neighbourhood_id')->dropDownList($cityNeighbourhoods, ['prompt'=>'-'])->label('Микрорайон'); ?>

    <?php echo $form->field($model, 'metro_station_id')->dropDownList($metroStations, ['prompt'=>'-'])->label('Станция метро'); ?>

    <?php if (!empty($phones) ) { ?>
        <?php foreach ($phones as $id => $number) { ?>
            <?= $form->field($modelBusiness, "phone[{$id}]")->textInput(['value' => $number])->label(Yii::t('backend' , 'Phone')) ?>
        <?php } ?>
        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>
        <a class="btn btn-success addPhone">Добавить телефон</a>
    <?php } else { ?>
        <?= $form->field($modelBusinessPhone, "phone[]")->textInput() ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>
        <a class="btn btn-success addPhone">Добавить телефон</a>
    <?php } ?>
    <br/><br/>
    <?= $form->field($model, 'our_phone')->textInput() ?>

    <?= $form->field($model, 'fix_phone')->checkbox(); ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'UNP')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'site')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'parking')->checkbox() ?>


    <div class="place-form">

        <?php Html::beginForm(); ?>
        <?= Html::label('Введите город, улицу или место:') ?>
        <br>
        <?= Html::input('text', 'address', '', [ 'class' => '','id' => 'address', 'placeholder' => 'Брест, Ленина 80']) ?>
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
                    <?php

                    $coord = new LatLng(['lat' => $model->lat, 'lng' => $model->lng ]);
                    $map = new Map([
                        'center' => $coord,
                        'zoom' => 14,
                    ]);

                    /**
                     * если у модели не заданы координаты, то задаём их по умолчанию на центр Минска
                     * */
                    if($model->lat > 0 && $model->lng > 0) {
                        $textJSLatLng = 'position: new google.maps.LatLng('. $coord . '),';
                    }
                    else {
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

    <?= $form->field($model, 'installment')->checkbox() ?>

    <?= $form->field($model, 'children')->checkbox() ?>

    <?= $form->field($model, 'halva')->checkbox() ?>

    <?= $form->field($model, 'card_payments')->checkbox() ?>

    <?= $form->field($modelBusiness, 'status')->checkbox() ?>

    <?= $form->field($model, 'position')->dropDownList($positions, ['prompt'=>'-'])->label('Позиция объявления') ?>

    <?= $form->field($model, 'other')->textarea(['rows' => 6]) ?>

    <?//= $form->field($model, 'created_at')->textInput() ?>

    <?//= $form->field($model, 'updated_at')->textInput() ?>

    <?//= $form->field($model, 'created_by')->textInput() ?>

    <?//= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($modelBusiness, 'photos')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ]);
    ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
