<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ZoomSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities \common\models\City [] */
/* @var $businessCategories \common\models\Category [] */

$this->title = 'Zooms';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="zoom-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a('Создать Zoom', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //'id',
            [
                'attribute' => 'city_id',
                'value' => 'city.name',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', \yii\helpers\ArrayHelper::map($cities, 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            [
                'attribute' => 'category_id',
                'value' => 'category.name',
                'filter' => Html::activeDropDownList($searchModel, 'category_id', \yii\helpers\ArrayHelper::map($businessCategories, 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            //'category_id',
            'value',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
