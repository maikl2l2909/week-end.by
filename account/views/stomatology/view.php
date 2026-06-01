<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Stomatology;
use common\models\Business;
use common\models\BusinessPhone;

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */

$this->title = $model->name;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Stomatologies'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stomatology-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'id' => $model->id, 'modelClass' => $model::className()], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('frontend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'slug',
            'name',
            'description:ntext',
            'address',
            //'client_id',
            [
                'attribute' => 'business.city_id',
                'value' => $model->business->city->name,
            ],
            [
                'attribute' => 'city_district_id',
                'value' => $model->cityDistrict->name,
            ],
            [
                'attribute' => 'neighbourhood_id',
                'value' => $model->neighbourhood->name,
            ],
            [
                'attribute' => 'metro_station_id',
                'value' => $model->metroStation->name,
            ],
            [
                'label' => 'Телефоны',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
                    return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                }
            ],
            'email:email',
            'UNP',
            'site',
            'parking',
            'lat',
            'lng',
            'installment',
            'children',
            'halva',
            'card_payments',
            //'status',
            //'position',
            'other:ntext',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
        ],
    ]) ?>

</div>
