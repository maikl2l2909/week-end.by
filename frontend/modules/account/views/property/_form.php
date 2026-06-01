<?php

use backend\assets\RotatePhotoButtonAsset;
use common\models\Street;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\web\JsExpression;
use common\models\Amenity;
use common\models\Business;
use frontend\assets\PhoneAsset;
use frontend\assets\YandexMapsAsset;
use backend\assets\BootstrapSelectAsset;
use backend\assets\ChosenAsset;

PhoneAsset::register($this);
YandexMapsAsset::register($this);
RotatePhotoButtonAsset::register($this);
BootstrapSelectAsset::register($this);
ChosenAsset::register($this);

if($model->lat > 0 && $model->lng > 0) {
    $textJSLat = $model->lat;
    $textJSLng = $model->lng;
} else {
    $textJSLat = 53.9045397;
    $textJSLng = 27.5615244;
}

$this->registerJsVar('textJsLat', $textJSLat);
$this->registerJsVar('textJsLng', $textJSLng);

$this->registerJs('
$(document).on(\'pjax:complete\', function() {
    $(\'.selectpicker\').selectpicker(\'toggle\');
});
');

$this->registerJs('
    $(\'#business-city_id\').on( \'change\', function () {
    $.pjax.reload({
        url: \'/account/property/create\',
        data: {
            city_id: $(this).val(),
        },
        method: \'post\',
        container: \'#streets_data\',
        timeout: false,
        replace : false,        
    });
});
');

/* @var $this yii\web\View */
/* @var $model common\models\Property */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelBusinessPhone  */
/* @var $neighbourhoods  */
/* @var $modelBusiness  */
/* @var $cities  */
/* @var $cityDistricts  */
/* @var $modelVideo  */
/* @var $metroStations  */

$phones = \common\models\BusinessPhone::find()
    ->select(['phone', 'id'])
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

$amenityName = Amenity::find()
    ->select(['name', 'id'])
    ->where(['category_id' => Business::CATEGORY_PROPERTY])
    ->indexBy('id')
    ->column();

$amenityLabel = Amenity::find()
    ->select(['label', 'id'])
    ->where(['category_id' => Business::CATEGORY_PROPERTY])
    ->indexBy('id')
    ->column();

foreach ($amenityLabel as $key => $value) {
    if ($amenityLabel[$key] == '') {
        $amenityLabel[$key] = $amenityName[$key];
    }
}
?>
<style>
    div.h4 {
        margin: 0;
        padding-bottom: 24px;
    }
    label {
        font-size: 14px;
        line-height: 1.4;
        font-weight: 400;
        margin: 0;
        padding: 12px 0;
    }
    .btn-default {
        border: none;
    }
    .upload-kit .upload-kit-input, .upload-kit .upload-kit-item {
        border-radius: 2px;
    }
    .upload-kit .upload-kit-item.image > img {
        border-radius: 2px;
    }

    .form-control > button {
        border: 1px solid #ccc;
    }
</style>
<div class="property-form">

    <?php $form = ActiveForm::begin([
        'options' => [
/*            'class' => 'row'*/
        ],
        'fieldConfig' => [
            'options' => [
                'class' => 'col-sm-4 col-md-3 col-lg-2',
            ],
            /*'labelOptions' => [
                'style' => 'font-weight: 300'
            ],*/
        ],
    ]); ?>

    <?php /*Местонахождение*/?>
    <div class="row" style="margin-bottom: 46px">
        <div class="h4 col-md-12">Местонахождение</div>
        <div class="col-lg-6">
            <div class="row">
                <?php if ($model->isNewRecord) {
                    echo $form->field($modelBusiness, 'city_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->dropDownList(\yii\helpers\ArrayHelper::map($cities,'id','name'), [
                        'prompt' => 'Выберите город',
                        'onchange' => '$.post( "/account/property/list-city-districts?id=' . '"+$(this).val(), function ( data ) {
                            $( "select#property-city_district_id" ).html( data );
                            });
                            $.post( "/account/property/list-neighbourhoods?id=' . '"+$(this).val(), function ( data ) {
                            $( "select#property-neighbourhood_id" ).html( data );
                            });
                            /*$.post( "/account/property/list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
                            $( "select#property-metro_station_id" ).html( data );
                            });*/'
                    ]);

                    \yii\widgets\Pjax::begin([
                        'timeout' => 10000,
                        'id' => 'streets_data'
                    ]);
                    echo $form->field($model, 'street_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->dropDownList($streetsData, [
                            'class' => 'selectpicker form-control',
                            'data-live-search' => 'true',
                            'data-style-base' => 'form-control',
                            'data-none-results-text' => 'Если нет такой улицы напишите нам',
                            'prompt' => '-',
                        ])
                        ->label('Улица');
                    \yii\widgets\Pjax::end();

                    echo $form->field($model, 'house_number', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->textInput();
                } elseif ($model->street_id == null || $model->house_number == null) {
                    echo $form->field($model, 'street_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->dropDownList($streetsData, [
                        'class' => 'selectpicker form-control',
                        'data-live-search' => 'true',
                        'data-style-base' => 'form-control',
                        'data-none-results-text' => 'Если нет такой улицы напишите нам',
                        'prompt' => '-',
                    ])
                        ->label('Улица');

                    echo $form->field($model, 'house_number', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->textInput();
                } ?>

                <?php echo $form->field($model, 'city_district_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->dropDownList($cityDistricts, ['prompt'=>'-'])->label('Адм. район города'); ?>

                <?php echo $form->field($model, 'neighbourhood_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])->dropDownList($neighbourhoods, ['prompt'=>'-'])->label('Микрорайон'); ?>

                <?php if ($model->isNewRecord) { ?>
                    <div style="display: none" id="metro-input">
                        <?= $form->field($modelBusiness, 'ad_subway_station_ids', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-6']])
                            ->dropDownList(\yii\helpers\ArrayHelper::map(\common\models\MetroStation::find()->all(), 'id', 'name'), [
                                'class' => 'ad_subway_station_ids', // класс не удалять, на него прикручивается chosen js
                                'multiple' => true
                            ])->label('Станция метро'); ?>
                    </div>
                <?php } ?>

                <div class="clearfix"></div>

                <br>

                <div class="col-xs-12 col-sm-8 col-lg-12 property-form">
                    <?php Html::beginForm(); ?>

                    <?php /* echo $form->field($model, 'id')
                    ->textInput(['maxlength' => true, 'id' => 'address', 'name' => 'address'])
                ->label('Введите город, улицу или место:'); */ ?>

                    <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>

                    <br>

                    <?php echo Html::textInput('address', null, ['class' => 'form-control', 'id' => 'address', 'placeholder' => 'Минск, Ленина 20']) ?>

                    <p></p>

                    <?= Html::button('Найти на карте', ['class' => 'btn btn-default', 'id' => 'button_search_place']) ?>

                    <p></p>

                    <?php Html::endForm(); ?>
                </div>

                <?= $form->field($model, 'lat')->hiddenInput(['id' => 'place-lat'])->label(false); ?>

                <?= $form->field($model, 'lng')->hiddenInput(['id' => 'place-lng'])->label(false); ?>
            </div>
        </div>

        <!-- КАРТА -->
        <div class="col-xs-12 col-lg-6 map">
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
        <?php // $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

        <?php // $form->field($model, 'district')->textInput(['maxlength' => true]) ?>

    </div>

    <?php /*Контактные данные*/?>
    <div class="row" style="margin-bottom: 46px">

        <div class="h4 col-md-12">Контактные данные</div>

        <?= $form->field($model, 'owner_name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

        <?php if (!empty($phones)) {
            if($model->fix_phone) {
                foreach ($phones as $id => $number) {
                    echo $form->field($modelBusiness, "phone[{$id}]")->textInput(['value' => $number, 'readonly' => true])->label(Yii::t('frontend' , 'Phone'));
                }
            } else {
                foreach ($phones as $id => $number) {
                    echo $form->field($modelBusiness, "phone[{$id}]")
                        ->textInput(['value' => $number])
                        ->label(Yii::t('frontend' , 'Phone'));
                } ?>

                <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone2']])
                    ->textInput()->label(false) ?>

                <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone3']])
                    ->textInput()->label(false) ?>

                <?= $form->field($modelBusiness, 'phone[]',['inputOptions' => ['class' => 'form-control phone4']])
                    ->textInput()->label(false) ?>

                <a class="btn addPhone">
                    <?php echo Yii::t('frontend', 'Add another phone number') ?>
                </a>

                <?php if (!$viberPhone) {
                    echo $form->field($modelBusiness, 'viberPhone',['inputOptions' => ['class' => 'form-control viberPhone'] ])->textInput()->label(false);
                } ?>

                <?php if (!$whatsAppPhone) {
                    echo $form->field($modelBusiness, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control whatsAppPhone'] ])->textInput()->label(false);
                } ?>

                <?php if (!$viberPhone) { ?>
                    <a class="btn addViberPhone">
                        <?php echo Yii::t('frontend', 'Add Viber phone') ?>
                    </a>
                <?php } ?>

                <?php if (!$whatsAppPhone) { ?>
                    <a class="btn addWhatsAppPhone">
                        <?php echo Yii::t('frontend', 'Add WhatsApp phone') ?>
                    </a>
                <?php } ?>
                <br>
                <br>

                <?php if ($viberPhone) {
                    echo $form->field($modelBusiness, 'viberPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $viberPhone->phone])->label('Viber');
                } ?>

                <?php if ($whatsAppPhone) {
                    echo $form->field($modelBusiness, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $whatsAppPhone->phone])->label('WhatsApp');
                }
            } ?>

        <?php } else { ?>

            <?= $form->field($modelBusinessPhone, "phone[]",['inputOptions' => ['class' => 'form-control'] ])->textInput() ?>

            <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusinessPhone, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusinessPhone, 'viberPhone',['inputOptions' => ['class' => 'form-control viberPhone'] ])->textInput()->label(false) ?>

            <?= $form->field($modelBusinessPhone, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control whatsAppPhone'] ])->textInput()->label(false) ?>

            <div class="clearfix"></div>

            <a class="btn addPhone">
                <?php echo Yii::t('frontend', 'Add another phone number') ?>
            </a>

            <a class="btn addViberPhone">
                <?php echo Yii::t('frontend', 'Add Viber phone') ?>
            </a>

            <a class="btn addWhatsAppPhone">
                <?php echo Yii::t('frontend', 'Add WhatsApp phone') ?>
            </a>
            <br>
            <br>
        <?php } ?>
    </div>

    <?php /*Информация о жилье*/?>
    <div class="row" style="margin-bottom: 46px">
        <div class="h4 col-md-12">Информация о жилье</div>
        <?php echo $form->field($model, 'rooms')->dropDownList([
            100 => 'Студия',
            1 => '1', 2 => '2', 3 => '3', 4 => '4',
            5 => '5', 6 => '6', 7 => '7', 8 => '8',
            9 => '9', 10 => '10+',
        ], [
            'prompt' => '',
            'disabled' => !$model->isNewRecord,
        ]); ?>

        <?= $form->field($model, 'guests')->textInput() ?>

        <?= $form->field($model, 'price')->textInput()->label('Цена за сутки') ?>

        <div class="clearfix"></div>

        <?= $form->field($model, 'description', ['options' => ['class' => 'col-sm-8 col-lg-6']])->textarea(['rows' => 6]) ?>

        <?php if($model->isNewRecord) {
            echo $form->field($model, 'other_properties_status', ['options' => ['class' => 'col-sm-4 col-md-4 col-lg-2']])->checkbox(['checked ' => 'checked'])->label('Показывать другие Ваши квартиры? ' . Html::a('пример', '#', ['data-toggle' => "modal", 'data-target' => "#lightbox"]));
        } else {
            echo $form->field($model, 'other_properties_status')->checkbox()->label('Показывать другие ваши квартиры? ' . Html::a('пример', '#', ['data-toggle' => "modal", 'data-target' => "#lightbox"]));
        } ?>

        <div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
                <div class="modal-content">
                    <div class="modal-body">
                        <img src="/img/other-properties.png" alt="" />
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($amenityLabel)) {
            echo $form->field($model->business ?? new Business, 'amenityArray')->checkboxList($amenityLabel)->label(Yii::t('backend', 'Amenities'));
        } ?>

        <?php  echo $form->field($model, 'hourly_rent')->checkbox(); ?>
    </div>

    <?php /*Фотографии и видео*/?>
    <div class="row">
        <div class="h4 col-md-12">Фотографии и видео</div>
        <?= $form->field($modelBusiness, 'photos', ['options' => ['class' => 'col-md-12']])->widget(
            \trntv\filekit\widget\Upload::className(),
            [
                'url' => ['file-storage/upload'],
                'sortable' => true,
                'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                'maxFileSize' => 10000000, // 10 MiB
                'maxNumberOfFiles' => 30,
            ])->label(false); ?>

        <div class="clearfix"></div>
        <br>
        <?= $form->field($modelVideo, 'link', ['options' => ['class' => 'col-sm-8 col-lg-4']])->textInput(['placeholder' => 'Например: https://www.youtube.com/watch?v=XQYNUwYHV1d']); ?>
        <div class="clearfix"></div>
        <div class="col-lg-12"><a onclick="$('#exampleImgId').toggle(400)" style="cursor: pointer" class="example-youtube">Пример (показать/скрыть)</a></div>
        <img class="col-lg-6 col-sm-12" id="exampleImgId" src="/img/example-video.png" style="display: none;" alt="Пример объявления">
    </div>
    <hr>
    <div class="row">
        <div class="col-md-4 form-group" style="margin-bottom: 0;">
            <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Save') : 'Сохранить изменения',
                ['class' => $model->isNewRecord ? 'btn btn-primary' : 'btn btn-primary']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
