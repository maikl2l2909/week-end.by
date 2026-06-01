<?php

use frontend\assets\AccountAsset;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Property;
use common\models\Business;
use common\models\BusinessPhone;

/* @var $this yii\web\View */
/* @var $model common\models\Property */

$this->title = $model->address;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Flats'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
$amenity = ArrayHelper::map($model->business->amenity, 'id', 'name');
$metroStationData = ArrayHelper::map($model->business->subwayStations, 'id', 'name');

/*$this->registerCssFile(appendTimestamp('/css/my-ads--view.css'), [
    'depends' => AccountAsset::class
]);*/
?>
<div class="property-view">
    <div class="card shadow mb-4">
        <div class="card-body">
            <p>
                <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'adID' => $model->business_id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'adID' => $model->business_id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('frontend', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]) ?>
            </p>

            <?php
            switch ($model->business->status) {
                case "1":
                    $model->business->status = Yii::t('frontend', 'Active');
                    break;
                case "0":
                    $model->business->status = Yii::t('frontend', 'Inactive');
                    break;
            };
            ?>
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    //'slug',
                    //'city_id',
                    [
                        'label' => 'Город',
                        'attribute' => 'business.city.name',
                    ],
                    //'city_district_id',
                    'cityDistrict.name',
                    //'neighbourhood_id',
                    'neighbourhood.name',
                    [
                        'label' => Yii::t('common', 'Metro stations'),
                        'value' => $metroStationData
                            ? implode(', ', $metroStationData)
                            : null,
                    ],
                    'address',
                    //'district',
                    'rooms',
                    'guests',
                    'price',
                    'email:email',
                    [
                        'label' => 'Телефоны',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
                            return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    [
                        'label' => 'Viber',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->all();
                            return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    [
                        'label' => 'WhatsApp',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->all();
                            return implode("" , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    'owner_name',
                    'description:ntext',
                    [
                        'label' => Yii::t('backend', 'Amenities'),
                        'attribute' => 'amenityArray',
                        'value' => $amenity ? implode(', ', $amenity) : null,
                    ],
                    // 'client_id',
                    // 'lat',
                    // 'lng',
                    //'created_by',
                    //'updated_by',
                    'business.status',
                    //'viewed_at',
                    //'position',
                    //'click_position',
                    [
                        'attribute' => 'hourly_rent',
                        'value' => $model->hourly_rent ? 'Да' : 'Нет',

                    ],
                    [
                        'label' => 'Показывать другие Ваши квартиры',
                        'attribute' => 'other_properties_status',
                        'value' => $model->other_properties_status ? 'Да' : 'Нет',

                    ],
                    [
                        'label' => 'Ссылка на видео (youtube.com)',
                        'value' => function ($model) {
                            if(isset($model->business->videos[0]) && $model->business->videos[0]->link != '') {
                                $link = $model->business->videos[0]->link;
                            } else {
                                $link = 'нет';
                            }

                            return $link;
                        }
                    ],
                    'business.created_at:datetime',
                ],
            ]) ?>

        </div>
    </div>
</div>
