<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Cities');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="city-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create City'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            [
                'label' => 'ID',
                'attribute' => 'id'
            ],
            'slug',
            'name',
            //'prepositional',
            'status',
            // 'lat',
            // 'lng',
            // 'zoom',
            // 'created_at',
            // 'updated_at',
            // 'active_places_count',
            [
                'label' => 'Объявл. на стр.',
                'attribute' => 'ads_per_page'
            ],
            [
                'label' => 'Кол-во квартир',
                'attribute' => 'active_properties_count',
            ],
            [
                'label' => 'Ср. цена 1-к.',
                'attribute' => 'average_price1'
            ],
            [
                'label' => 'Реком. цена 1-к.',
                'attribute' => 'recommended_price1',
                'contentOptions' =>['style'=>'background-color: #b4ffb3;']
            ],
            [
                'label' => 'Ср. цена 2-к.',
                'attribute' => 'average_price2'
            ],
            [
                'label' => 'Реком. цена 2-к.',
                'attribute' => 'recommended_price2',
                'contentOptions' =>['style'=>'background-color: #b4ffb3;']
            ],
            [
                'label' => 'Ср. цена 3-к.',
                'attribute' => 'average_price3'
            ],
            [
                'label' => 'Реком. цена 3-к.',
                'attribute' => 'recommended_price3',
                'contentOptions' =>['style'=>'background-color: #b4ffb3;']
            ],
            [
                'label' => 'Ср. цена 4+к.',
                'attribute' => 'average_price4'
            ],
            [
                'label' => 'Реком. цена 4+ к.',
                'attribute' => 'recommended_price4',
                'contentOptions' =>['style'=>'background-color: #b4ffb3;']
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
