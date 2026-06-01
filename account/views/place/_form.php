<?php

use yii\helpers\Html;
use yii\web\JsExpression;
use yii\bootstrap\ActiveForm;
use \yii\helpers\ArrayHelper;
use frontend\assets\MultiSelectAsset;
use frontend\assets\PhoneAsset;
use common\models\Amenity;
use common\models\Business;
use frontend\assets\YandexMapsAsset;

MultiSelectAsset::register($this);
PhoneAsset::register($this);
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
$this->registerJs('$(function() {
        $(\'#business-city_id\').change(function() {
            if ($(this).val() != 1) {
                $(\'#metro-input\').hide();
            } else {
                $(\'#metro-input\').show();
            }
        });
    });');

/* @var $this yii\web\View */
/* @var $model common\models\Place */
/* @var $form yii\widgets\ActiveForm */

$cuisineData = \common\models\Cuisine::find()->select(['name', 'id'])
                                             ->indexBy('id')
                                             ->orderBy('name ASC')
                                             ->column();

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                              ->where(['business_id' => $ad->id])
                                              ->andWhere(['type' => \common\models\BusinessPhone::PHONE])
                                              ->indexBy('id')
                                              ->column();

$viberPhone = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                            ->where(['business_id' => $ad->id])
                                            ->andWhere(['type' => \common\models\BusinessPhone::VIBER])
                                            ->indexBy('id')
                                            ->one();

$whatsAppPhone = \common\models\BusinessPhone::find()->select(['phone', 'id'])
                                            ->where(['business_id' => $ad->id])
                                            ->andWhere(['type' => \common\models\BusinessPhone::WHATSAPP])
                                            ->indexBy('id')
                                            ->one();

$placeType = \common\models\PlaceType::find()->select(['name', 'id'])
                                             ->indexBy('id')
                                             ->orderBy('name ASC')
                                             ->column();

$amenityName = Amenity::find()
    ->select(['name', 'id'])
    ->where(['category_id' => Business::CATEGORY_PLACE])
    ->indexBy('id')
    ->column();

$amenityLabel = Amenity::find()
    ->select(['label', 'id'])
    ->where(['category_id' => Business::CATEGORY_PLACE])
    ->indexBy('id')
    ->column();

// если нет amenity->label, то выводим amenity->name
foreach ($amenityLabel as $key => $value) {
    if ($amenityLabel[$key] == '') {
        $amenityLabel[$key] = $amenityName[$key];
    }
}
?>
<div class="place-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php // $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'place_type_id')->dropDownList($placeType, ['prompt' => 'Тип заведения']) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($ad, 'city_id')->dropDownList(ArrayHelper::map(
        $cities,
        'id',
        'name'
    ), ['prompt'=>'Выберите город',
        'onchange' => '
                $.post( "list-metro-stations?id=' . '"+$(this).val(), function ( data ) {
                $( "select#place-metro_station_id" ).html( data );
            });
            ']);
    ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?php if ($model->isNewRecord) {
        echo '<div style="display: none"; id="metro-input">';
        echo $form
            ->field($model, 'metro_station_id', ['options' => ['class' => 'form-group field-place-metro_station required']])
            ->dropDownList(\yii\helpers\ArrayHelper::map(\common\models\MetroStation::find()->all(), 'id', 'name'), ['prompt'=>'-'])
            ->label('Станция метро');
        echo '</div>';
    } ?>

    <?= $form->field($model, 'out_of_city')->checkbox()->label(Yii::t('common', 'Out of city')); ?>

    <?php if (!empty($phones)) {

        if ($model->fix_phone) {
            foreach ($phones as $id => $number) {
                echo $form->field($ad, "phone[{$id}]")->textInput(['value' => $number, 'readonly' => true])->label(Yii::t('frontend' , 'Phone'));
            }
        } else { ?>

            <?php foreach ($phones as $id => $number) {
                echo $form->field($ad, "phone[{$id}]")->textInput(['value' => $number])->label(Yii::t('frontend' , 'Phone'));
            } ?>

            <?= $form->field($ad, 'phone[]',['inputOptions' => ['class' => 'form-control phone2'] ])->textInput()->label(false) ?>

            <?= $form->field($ad, 'phone[]',['inputOptions' => ['class' => 'form-control phone3'] ])->textInput()->label(false) ?>

            <?= $form->field($ad, 'phone[]',['inputOptions' => ['class' => 'form-control phone4'] ])->textInput()->label(false) ?>

            <?php if (!$viberPhone) { ?>
                <?= $form->field($ad, 'viberPhone',['inputOptions' => ['class' => 'form-control viberPhone'] ])->textInput()->label(false) ?>
            <?php } ?>

            <?php if (!$whatsAppPhone) { ?>
                <?= $form->field($ad, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control whatsAppPhone'] ])->textInput()->label(false) ?>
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
                <?= $form->field($ad, 'viberPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $viberPhone->phone])->label('Viber') ?>
            <?php } ?>

            <?php if ($whatsAppPhone) { ?>
                <?= $form->field($ad, 'whatsAppPhone',['inputOptions' => ['class' => 'form-control'] ])->textInput(['value' => $whatsAppPhone->phone])->label('WhatsApp') ?>
            <?php } ?>


        <? } ?>

    <?php } else { ?>

        <?= $form->field($modelBusinessPhone, "phone[]",['inputOptions' => ['class' => 'form-control'] ])->textInput() ?>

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

    <?php if($model->our_email) {
        echo $form->field($model, 'email')->textInput(['readOnly'=> true]);
    } else {
        echo $form->field($model, 'email')->textInput();
    } ?>

    <?= $form->field($model, 'guest_count')->textInput() ?>

    <?= $form->field($model, 'cuisineArray')->dropDownList($cuisineData, ['id' => 'example-inheritButton', 'multiple' => 'multiple']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'average_check')->textInput() ?>

    <?= $form->field($model, 'opening_date')->widget(\yii\jui\DatePicker::classname(), [
        'dateFormat' => 'php:d-m-Y',
        'options' => ['style' => 'display:block', 'class' => 'form-control']
    ]) ?>

    <div class="place-form">

        <?php Html::beginForm(); ?>
        <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>
        <br>
        <?= Html::input('text', 'address', '', [ 'class' => 'form-control', 'id' => 'address', 'placeholder' => 'Минск, Кинотеатр Мир']) ?>
        <p></p>
        <?= Html::button('Найти на карте', ['class' => 'btn btn-success', 'id' => 'button_search_place']) ?>
        <p></p>
        <?php Html::endForm(); ?>

    </div>

    <?= $form->field($model, 'lat')->hiddenInput(['id' => 'place-lat'])->label(false); ?>

    <?= $form->field($model, 'lng')->hiddenInput(['id' => 'place-lng'])->label(false); ?>

    <!-- КАРТА -->
    <div class="map">
        <div class="card">
            <div class="card-content">
                <div id="yandex-map" style="width: 100%; height: 540px;"></div>
            </div>
        </div>
    </div>

    <?= $form->field($model->business ?? new Business, 'amenityArray')->checkboxList($amenityLabel)->label(Yii::t('backend', 'Amenities')); ?>

    <?= $form->field($model, 'menu_files')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upld'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(pdf|txt|doc|docx|xls|xlsx)$/i'),
            'maxFileSize' => 1024 * 1024 * 10,
            'maxNumberOfFiles' => 50,
        ]);
    ?>

    <?= $form->field($modelVideo, 'link')->textInput(['placeholder' => 'Например: https://www.youtube.com/watch?v=XQYNUwYHV1d']); ?>

    <div class="col-lg-12" ><a onclick="$('#exampleImgId').toggle(400)" style="cursor: pointer" class="example-youtube">Пример (показать/скрыть)</a></div>
    <img class="col-lg-6 col-sm-12" id="exampleImgId" src="/img/example-video.png" style="display: none;" alt="Пример объявления">
    <div class="clearfix"></div>
    <br>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Add') : Yii::t('frontend', 'Save'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
