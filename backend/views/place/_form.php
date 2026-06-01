<?php

use yii\helpers\Html;
use yii\web\JsExpression;
use yii\bootstrap\ActiveForm;
use \yii\helpers\ArrayHelper;
use backend\assets\MultiSelectAsset;
use backend\assets\PhoneAsset;
use common\models\Amenity;
use common\models\Business;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;

MultiSelectAsset::register($this);
PhoneAsset::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Place */
/* @var $modelBusiness common\models\Business */
/* @var $cities \common\models\City[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $positions array */

$cuisineData = \common\models\Cuisine::find()->select(['name', 'id'])
                                             ->indexBy('id')
                                             ->orderBy('name ASC')
                                             ->column();

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                              ->where(['business_id' => $modelBusiness->id])
                                              ->andWhere(['type' => \common\models\BusinessPhone::PHONE])
                                              ->indexBy('id')
                                              ->column();

$viberPhone = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                                  ->where(['business_id' => $modelBusiness->id])
                                                  ->andWhere(['type' => \common\models\BusinessPhone::VIBER])
                                                  ->indexBy('id')
                                                  ->one();

$whatsAppPhone = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                                     ->where(['business_id' => $modelBusiness->id])
                                                     ->andWhere(['type' => \common\models\BusinessPhone::WHATSAPP])
                                                     ->indexBy('id')
                                                     ->one();


$placeType = \common\models\PlaceType::find()->select(['name', 'id'])
                                             ->indexBy('id')
                                             ->orderBy('name ASC')
                                             ->column();

$amenityData = Amenity::find()
    ->select(['name', 'id'])
    ->where(['category_id' => Business::CATEGORY_PLACE])
    ->indexBy('id')
    ->column();
?>

<div class="place-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'place_type_id')->dropDownList($placeType, ['prompt' => 'Тип заведения']) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($modelBusiness, 'city_id')->dropDownList(ArrayHelper::map(
        $cities,
        'id',
        'name'
    ), ['prompt'=>'Выберите город',
        'onchange' => '
         $.post( "/place/list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
        $( "select#place-metro_station_id" ).html( data );
        });
         
        $.post( "/place/list-positions?id=' . '"+$(this).val(), function ( data ) {
            $( "select#place-position" ).html( data );
        });
        ']);
    ?>
    <?= $form->field($model, 'out_of_city')->checkbox()->label(Yii::t('common', 'Out of city')); ?>

    <?php echo $form->field($model, 'metro_station_id')->dropDownList($metroStation, ['prompt'=>'-'])->label('Станция метро'); ?>

    <?= $form->field($model, 'guest_count')->textInput() ?>

    <?= $form->field($modelBusiness, 'status')->checkbox() ?>

    <?php if (!empty($phones) ) { ?>
        <?php foreach ($phones as $id => $number) { ?>
            <?= $form->field($modelBusiness, "phone[{$id}]")->textInput(['value' => $number])->label(Yii::t('backend' , 'Phone')) ?>
        <?php } ?>
        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>

        <?php if (!$viberPhone) { ?>
            <?= $form->field($modelBusiness, 'viberPhone',['inputOptions' => ['class' => 'form-control viberPhone'] ])->textInput()->label(false) ?>
        <?php } ?>

        <?php if (!$whatsAppPhone) { ?>
            <?= $form->field($modelBusiness, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control whatsAppPhone'] ])->textInput()->label(false) ?>
        <?php } ?>

        <a class="btn btn-success addPhone">
            <?php echo Yii::t('frontend', 'Add another phone number') ?>
        </a>

        <?php if (!$viberPhone) { ?>
            <a class="btn btn-success addViberPhone">
                <?php echo Yii::t('frontend', 'Add Viber phone') ?>
            </a>
        <?php } ?>

        <?php if (!$whatsAppPhone) { ?>
            <a class="btn btn-success addWhatsAppPhone">
                <?php echo Yii::t('frontend', 'Add WhatsApp phone') ?>
            </a>
        <?php } ?>
        <br>
        <br>

        <?php if ($viberPhone) { ?>
            <?= $form->field($modelBusiness, 'viberPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $viberPhone->phone])->label('Viber') ?>
        <?php } ?>

        <?php if ($whatsAppPhone) { ?>
            <?= $form->field($modelBusiness, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $whatsAppPhone->phone])->label('WhatsApp') ?>
        <?php } ?>

    <?php } else { ?>
        <?= $form->field($modelBusinessPhone, "phone[]")->textInput() ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'viberPhone',['inputOptions' => ['class' => 'form-control viberPhone'] ])->textInput()->label(false) ?>

        <?= $form->field($modelBusinessPhone, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control whatsAppPhone'] ])->textInput()->label(false) ?>

        <a class="btn btn-success addPhone">
            <?php echo Yii::t('frontend', 'Add another phone number') ?>
        </a>
        <a class="btn btn-success addViberPhone">
            <?php echo Yii::t('frontend', 'Add Viber phone') ?>
        </a>
        <a class="btn btn-success addWhatsAppPhone">
            <?php echo Yii::t('frontend', 'Add WhatsApp phone') ?>
        </a>
        <br>
        <br>
    <?php } ?>
    <br/><br/>
    <?= $form->field($model, 'our_phone')->textInput() ?>

    <?= $form->field($model, 'fix_phone')->checkbox(); ?>

    <?= $form->field($model, 'email')->textInput() ?>
    
    <?= $form->field($model, 'email_recipient')->textInput() ?>

    <?= $form->field($model, 'our_email')->checkbox() ?>

    <?= $form->field($model, 'position')->dropDownList($positions, ['prompt'=>'-'])->label('Позиция объявления') ?>

    <?= $form->field($model, 'cuisineArray')->dropDownList($cuisineData, ['id' => 'example-inheritButton', 'multiple' => 'multiple']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

        <div class="place-form">

            <?php Html::beginForm(); ?>
            <?= Html::label('Введите город, улицу или место:') ?>
            <br>
            <?= Html::input('text', 'address', '', [ 'class' => '','id' => 'address', 'placeholder' => 'Минск, У Барысыча']) ?>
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

    <?php echo Yii::$app->request->get('client_id') ? $form->field($modelBusiness, 'client_id')->textInput(['value'=>Yii::$app->request->get('client_id'),'readOnly'=> true]) : $form->field($modelBusiness, 'client_id')->textInput() ?>

    <?= $form->field($model, 'average_check')->textInput() ?>

    <?= $form->field($model, 'opening_date')->widget(\yii\jui\DatePicker::classname(), [
        //'language' => 'ru',
        'dateFormat' => 'php:d-m-Y',
        'options' => ['style' => 'display:block']
    ]) ?>
    
    <?= $form->field($model->business ?? new Business, 'amenityArray')->checkboxList($amenityData)->label(Yii::t('backend', 'Amenities')); ?>
    
    <?= $form->field($model, 'promo_status')->checkbox()->label(Yii::t('backend', 'Activate Promotional Code')); ?>
    
    <?= $form->field($model, 'rent_hall')->checkbox()->label(Yii::t('backend', 'Rent Hall')); ?>
    
    <?= $form->field($model, 'menu_files')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upld'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(pdf|txt|doc|docx|xls|xlsx)$/i'),
            'maxFileSize' => 1024 * 1024 * 10,
            'maxNumberOfFiles' => 50
        ]);
    ?>
    
    <?= $form->field($modelBusiness, 'photos')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 50
        ]);
    ?>

    <?= $form->field($modelVideo, 'link')->textInput(); ?>
    
    <?= $form->field($model, 'fix_on_first_position')->checkbox() ?>
    
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
