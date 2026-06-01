<?php

use common\models\MetroStation;
use common\models\Amenity;
use frontend\assets\PropertySearchFormAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
/* Отключены так как вместо них изменен элемент формы
 * use dosamigos\multiselect\MultiSelect;
 * use frontend\assets\MultiSelectAsset;]
 * */
use common\models\Property;
use common\models\Street;
use common\assets\BootstrapSelectAsset;

/* @var $this yii\web\View */
/* @var $model frontend\models\search\PropertySearch */
/* @var $form yii\widgets\ActiveForm */
/* @var $buttonSearchText string */
/* @var $propertySearchFormData */

$this->registerJs("
    $('#RoomsSearchForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY);

if (isset($queryParams['cityDistrictsAndNeighbourhoods'])) {
    $model->cityDistrictsAndNeighbourhoods = $queryParams['cityDistrictsAndNeighbourhoods'];
}

$metroStationList = MetroStation::getAllByCityId($city->id);
$categoryAmenityList = Amenity::getAmenityList(Property::BUSINESS_CATEGORY);
$streetsData = Street::find()->select(['name', 'id'])->where(['city_id' => $city->id, 'status' => Street::STATUS_ACTIVE])->indexBy('id')->orderBy('name')->column();

PropertySearchFormAsset::register($this);
$this->registerCss("input[type=\"text\"]::placeholder { color: #555; }");
BootstrapSelectAsset::register($this);

foreach ($propertySearchFormData as $fieldName => $fieldValue) {
    $model->{$fieldName} = $fieldValue;
} ?>

<?php $form = ActiveForm::begin([
    'id' => 'RoomsSearchForm',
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

<?php ActiveForm::end(); ?>

<div class="modal fade modal-mobile" tabindex="-1" role="dialog" aria-labelledby="filtersModalLabel" id="filtersModal">
    <?php $form = ActiveForm::begin([
        'id' => 'PropertySearchForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $slug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-btn-block">
                <button type="button" class="close btn-filter" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="width: 30px;">&times;</span></button>
            </div>
            <div class="modal-title-block">
                <h4 class="modal-title">Фильтры</h4>
            </div>
            <a href="<?php echo Url::to([$city->slug . '/kvartiry-na-sutki' .  (isset($onMapStatus) ? '-na-karte' : '')]) ?>"
               class="mdc-button" id="clearSearchParams">Очистить</a>
        </div>
        <div class="modal-body">

            <?= $form->field($model, 'guests',
                [
                    'options' => ['class' => 'form-group'],
                    'template' => '{label}<div class="number-btn"><label class="sub disabled"><span>-</span></label>{input}<label class="add"><span>+</span></label></div>'
                ])
                ->textInput(['type' => 'number', 'value' => '1', 'readonly' => true])
                ->label("Гостей"); ?>

            <hr/>

            <?= $form->field($model, 'cityDistrictsAndNeighbourhoods', ['options' => ['class' => 'form-group']])
                ->dropDownList($cityDistrictsAndNeighbourhoods, ['prompt' => 'Район', 'class' => 'selectpicker'])
                ->label("Районы"); ?>

            <hr/>

            <?= $form
                ->field($model, 'street_ids', [
                    'options' => ['class' => 'form-group'],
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
                ->label("Улицы");
            ?>

            <hr/>

            <?php if ($metroStationList) {
                echo $form
                    ->field($model, 'ad_subway_stations', [
                        'options' => ['class' => 'form-group'],
                    ])
                    ->checkboxList(
                        $metroStationList,
                        [
                            'unselect' => null,
                            'item' => function ($index, $label, $name, $checked, $value) {
                                return '<div class="radio"><label>' . Html::checkbox($name, $checked, ['value' => $value, 'class' => 'radio-btn']) . '<span>' . $label . '</span></label></div>';
                            },
                        ]
                    )
                    ->label("Метро");
            } ?>

            <hr/>

            <?= $form
                ->field($model, 'amenity_ids', [
                    'options' => ['class' => 'form-group'],
                ])
                ->checkboxList(
                    $categoryAmenityList,
                    [
                        'item' => function ($index, $label, $name, $checked, $value) {
                            return '<div class="radio"><label><span>' . $label . '</span>' . Html::checkbox($name, $checked, ['value' => $value, 'class' => 'checkbox-btn']) . '</label></div>';
                        },
                    ]
                )
                ->label("Удобства"); ?>

        </div>
        <div class="modal-footer filter-btns" style="position: -webkit-sticky; position: sticky; bottom: 0; left: 0; right: 0;">
            <div class="button-find">
                <div>
                    <?= Html::submitButton($buttonSearchText, [
                        'class' => 'mdc-button mdc-button--unelevated',
                        'id' => 'btnResult',
                    ]) ?>
                </div>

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
    </div>
    <?php ActiveForm::end(); ?>
</div>

