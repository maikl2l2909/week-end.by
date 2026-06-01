<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\City;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\NeighbourhoodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Neighbourhoods');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="neighbourhood-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Neighbourhood'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            //'city_id',
            [
                'attribute'=>'city_id',
                'value' => 'city.name',
                'label'=>'Город',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', ArrayHelper::map(City::find()->asArray()->orderBy('name')->all(), 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
