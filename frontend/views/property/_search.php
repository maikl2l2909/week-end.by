<?php

use common\models\MetroStation;
use common\models\Amenity;
use frontend\assets\PropertySearchFormAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use dosamigos\multiselect\MultiSelect;
use frontend\assets\MultiSelectAsset;
use common\models\Property;
use common\models\Street;
use common\assets\BootstrapSelectAsset;

/* @var $this yii\web\View */
/* @var $model frontend\models\search\PropertySearch */
/* @var $form yii\widgets\ActiveForm */
/* @var $buttonSearchText string */
/* @var $propertySearchFormData */

if (isset($queryParams['cityDistrictsAndNeighbourhoods'])) {
    $model->cityDistrictsAndNeighbourhoods = $queryParams['cityDistrictsAndNeighbourhoods'];
}

$metroStationList = MetroStation::getAllByCityId($city->id);
$categoryAmenityList = Amenity::getAmenityList(Property::BUSINESS_CATEGORY);
$streetsData = Street::find()->select(['name', 'id'])->where(['city_id' => $city->id, 'status' => Street::STATUS_ACTIVE])->indexBy('id')->orderBy('name')->column();

PropertySearchFormAsset::register($this);
$this->registerCss("input[type=\"text\"]::placeholder { color: #555; }");
MultiSelectAsset::register($this);
BootstrapSelectAsset::register($this);

foreach ($propertySearchFormData as $fieldName => $fieldValue) {
    $model->{$fieldName} = $fieldValue;
}
?>
<div class="property-search">

    <?php $form = ActiveForm::begin([
        'id' => 'PropertySearchForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $slug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <?php echo $form
        ->field($model, 'rooms', [
            'options' => ['class' => 'form-group input-field'],
            'template' => '{input}'
        ])
        ->dropDownList([100 => 'Студии', 1 => '1 комната', 2 => '2 комнаты', 3 => '3 комнаты', 4 => '4 и более комнат'], [
            'prompt' => 'Комнат',
        ])
        ->label(false); ?>

    <?php echo $form->field($model, 'guests', [
        'options' => ['class' => 'form-group input-field'],
    ])->textInput(['placeholder' => "Гостей"])->label(false); ?>

    <?php echo $form
        ->field($model, 'cityDistrictsAndNeighbourhoods', [
            'options' => ['class' => 'form-group input-field'],
        ])
        ->dropDownList($cityDistrictsAndNeighbourhoods, [
            'prompt' => 'Район',
            'class' => 'selectpicker'
        ])
        ->label(false); ?>

    <?php echo $form
        ->field($model, 'street_ids', [
            'options' => ['class' => 'form-group input-field'],
        ])
        ->dropDownList($streetsData, [
            'class' => 'selectpicker',
            'data-live-search' => 'true',
            'multiple' => 'multiple',
            'data-none-selected-text' => 'Улицы',
            'data-mobile' => true,
            'data-none-results-text' => 'Нет такой улицы:',
            'options' => ['class' => 'form-control'],
            'size' => 1,
        ])
        ->label(false);
    ?>

    <?php if ($metroStationList) {
        echo $form
            ->field($model, 'ad_subway_stations', ['options' => ['class' => 'form-group input-field']])
            ->widget(MultiSelect::class, [
                'id' => "ad_subway_stations",
                'data' => $metroStationList,
                'options' => [
                    ['class' => 'form-group input-field'],
                    'multiple' => 'multiple',
                    'size' => 1
                ],
                'clientOptions' =>
                    [
                        'nonSelectedText' => 'Станции метро',
                        'nSelectedText' => 'Метро',
                        'multiple' => true,
                        'numberDisplayed' => 1
                    ],
            ]) ->label(false);
    } ?>

    <?= $form->field($model, 'amenity_ids', ['options' => ['class' => 'form-group input-field']])
        ->widget(MultiSelect::class, [
            'id' => "amenity_ids",
            'data' => $categoryAmenityList,
            'options' => [
                ['class' => 'form-group input-field'],
                'multiple' => 'multiple',
                'size' => 1
            ],
            'clientOptions' =>
                [
                    'nonSelectedText' => 'Удобства',
                    'nSelectedText' => 'Удобства',
                    'multiple' => true,
                    'numberDisplayed' => 1
                ],
        ]) ->label(false); ?>

    <div class="form-group input-field blockBtn" style="display: flex">
        <div class="form-group button-clear" style="margin-left: 5px; align-items: center;">
            <?php echo Html::a('Очистить',
                Url::to([$city->slug . '/kvartiry-na-sutki' .  (isset($onMapStatus) ? '-na-karte' : '')]), [
                    'class' => 'mdc-button',
                    'id' => 'clearSearchParams'
                ]
            ) ?>
        </div>
        <div class="form-group button-find" style="padding:0; vertical-align: top; align-self: center;">
            <?= Html::submitButton($buttonSearchText, [
                'class' => 'mdc-button mdc-button--unelevated',
                'id' => 'btnResult',
                'style' => 'width: 100%; display:flex; justify-content:center;'
            ]) ?>

            <div id="btnPreloader" class="preloader-wrapper small" style="display: none">
                <div class="spinner-layer spinner-white-only">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
