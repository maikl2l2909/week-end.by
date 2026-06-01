<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\HotelSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Hotels');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Hotel',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'business_id',
            'name',
            'slug',
            'address',
            // 'description:ntext',
            // 'city_district_id',
            // 'neighbourhood_id',
            // 'metro_station_id',
            // 'lat',
            // 'lng',
            // 'created_by',
            // 'updated_by',
            // 'created_at',
            // 'updated_at',
            // 'position',
            // 'show_on_city_page',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
