<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Place;
use common\models\Business;
use common\models\BusinessPhone;

/* @var $this yii\web\View */
/* @var $model common\models\Place */

$this->title = $model->name;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Places'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
$cuisine = ArrayHelper::map($model->cuisine, 'id', 'name');
$amenity = ArrayHelper::map($model->business->amenity, 'id', 'name');
?>
<div class="place-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'id' => $model->id, 'modelClass' => $model::className()], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('frontend', 'Are you sure you want to delete this item?'),
                'method' => 'post'
            ]
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            // 'slug',
            [
                'label' => 'Тип заведения',
                'attribute' => 'placeType.name',
            ],
            [
                'label' => Yii::t('common', 'Place Name'),
                'attribute' => 'name',
            ],
            [
                'attribute' => 'cuisineArray',
                'value' => $cuisine ? implode(', ', $cuisine) : null,
            ],
            'guest_count',
            'address',
            [
                'label' => 'Телефоны',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
                    return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                }
            ],
            [
                'label' => 'Viber',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->all();
                    return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                }
            ],
            [
                'label' => 'WhatsApp',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->all();
                    return implode("" , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                }
            ],
            'email',
            [
                'label' => 'Город',
                'attribute' => 'business.city.name',
            ],
            [
                'label' => 'Метро',
                'attribute' => 'metroStations.name',
            ],
            // 'status',
            // 'position',
            // 'created_by',
            // 'updated_by',
            'description:ntext',
            'average_check',
            [
                'label' => 'Дата открытия',
                'attribute' => function($model){
                    return date('d-m-Y',$model->opening_date);
                },
            ],
            [
                'label' => Yii::t('backend', 'Amenities'),
                'attribute' => 'amenityArray',
                'value' => $amenity ? implode(', ', $amenity) : null,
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
            'created_at:datetime',
            'updated_at:datetime',
            // 'lat',
            // 'lng',
            // 'place_type_id',
            // 'client_id',
        ],
    ]) ?>

</div>
