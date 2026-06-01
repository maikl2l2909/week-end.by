<?php

use common\models\City;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\PropertySearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="property-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'class' => 'form-inline',
        ],
    ]); ?>

    <?php // echo $form->field($model, 'id') ?>

    <?php // echo $form->field($model, 'slug') ?>

    <?php echo $form->field($model, 'city_id')
        ->dropDownList(
                ArrayHelper::map(City::find()->asArray()->orderBy('name')->all(), 'id', 'name'),
            ['prompt' => '']
        ) ?>

    <?php echo $form->field($model, 'address') ?>

    <?php // echo $form->field($model, 'district') ?>

    <?php echo $form->field($model, 'rooms')
        ->dropDownList(
            [
                100 => 'Студия',
                1 => '1', 2 => '2', 3 => '3', 4 => '4',
                5 => '5', 6 => '6', 7 => '7', 8 => '8',
                9 => '9', 10 => '10+',
            ],
            ['prompt' => '']
        ) ?>

    <?php // echo $form->field($model, 'guests') ?>

    <?php // echo $form->field($model, 'price') ?>

    <?php // echo $form->field($model, 'email') ?>

    <?php // echo $form->field($model, 'phone1') ?>

    <?php // echo $form->field($model, 'phone2') ?>

    <?php // echo $form->field($model, 'owner_name') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'city_district_id') ?>

    <?php // echo $form->field($model, 'neighbourhood_id') ?>

    <?php // echo $form->field($model, 'metro_station_id') ?>

    <?php // echo $form->field($model, 'client_id') ?>

    <?php // echo $form->field($model, 'lat') ?>

    <?php // echo $form->field($model, 'lng') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'clicked_at') ?>

    <?php echo $form->field($model, 'position') ?>

    <?php // echo $form->field($model, 'click_position') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Сбросить', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
