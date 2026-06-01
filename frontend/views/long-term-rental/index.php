<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel frontend\models\search\LongTermRentalSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Long Term Rentals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="long-term-rental-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Long Term Rental', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'slug',
            'business_id',
            'address',
            'rooms',
            //'price',
            //'description:ntext',
            //'city_id',
            //'city_district_id',
            //'neighbourhood_id',
            //'metro_station_id',
            //'client_id',
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
