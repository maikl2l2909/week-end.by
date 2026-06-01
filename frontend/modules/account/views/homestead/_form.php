<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\web\JsExpression;
use common\models\Amenity;
use common\models\Business;
use frontend\assets\PhoneAsset;
use frontend\assets\YandexMapsAsset;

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

/* @var $this yii\web\View */
/* @var $model common\models\Homestead */
/* @var $form yii\widgets\ActiveForm */

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
    ->where(['business_id' => $modelBusiness->id])
    ->indexBy('id')
    ->column();
?>

<div class="homestead-form">

    <?php $form = ActiveForm::begin(); ?>

    <?//= $form->field($model, 'position')->textInput() ?>

    <?//= $form->field($model, 'business_id')->textInput() ?>

    <?//= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($modelBusiness, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map($cities, 'id', 'name'), ['prompt'=>'Выберите город']); ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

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

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'guests')->textInput() ?>

    <?= $form->field($model, 'price_per_guest')->textInput() ?>

    <?= $form->field($model, 'price_per_house')->textInput() ?>

    <div class="homestead-form">

        <?php Html::beginForm(); ?>
        <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>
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

    <?//= $form->field($modelBusiness, 'status')->checkbox() ?>

    <?//= $form->field($model, 'created_at')->textInput() ?>

    <?//= $form->field($model, 'updated_at')->textInput() ?>

    <?//= $form->field($model, 'created_by')->textInput() ?>

    <?//= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($modelVideo, 'link')->textInput(['placeholder' => 'Например: https://www.youtube.com/watch?v=XQYNUwYHV1d'] ); ?>

    <div class="col-lg-12" ><a onclick="$('#exampleImgId').toggle(400)" style="cursor: pointer" class="example-youtube">Пример (показать/скрыть)</a></div>
    <img class="col-lg-6 col-sm-12" id="exampleImgId" src="/img/example-video.png" style="display: none;" alt="Пример объявления">
    <div class="clearfix"></div>
    <br>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Add') : Yii::t('frontend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
