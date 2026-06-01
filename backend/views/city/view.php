<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\City */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Cities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="city-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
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
            'prepositional',
            'status',
            'lat',
            'lng',
            'zoom',
            'created_at:datetime',
            'updated_at:datetime',
            'active_places_count',
            'active_properties_count',
            'ads_per_page',
            'average_price1',
            'average_price2',
            'average_price3',
            'average_price4',
            'recommended_price1',
            'recommended_price2',
            'recommended_price3',
            'recommended_price4',
            'order_sort',
        ],
    ]) ?>

</div>
