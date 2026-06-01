<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\BusinessPositionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var array $cities */
/* @var array $businessCategories */

$this->title = 'Business Positions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="business-position-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Business Position', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'city_id',
                'value' => 'city.name',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', $cities, ['class'=>'form-control', 'prompt' => 'Все города']),
            ],
            [
                'attribute' => 'category_id',
                'value' => 'category.name',
                'filter' => Html::activeDropDownList($searchModel, 'category_id', $businessCategories, ['class'=>'form-control', 'prompt' => '']),
            ],
            'subcategory_id',
            'type',
            //'business_id',
            'price',
            'next_price',
            'unique:boolean',
            'count_free_adverts',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
