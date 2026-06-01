<?php

use common\grid\EnumColumn;
use common\models\Business;
use common\models\Category;
use common\models\City;
use common\widgets\ActionColumn;
use kartik\date\DatePicker;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\AdSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Ads');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="business-index">

    <div class="card-header">
        <?php echo Html::a(FAS::icon('user-plus') . ' ' . Yii::t('backend', 'Add New {modelClass}', [
                'modelClass' => Yii::t('backend', 'Ad')
            ]), ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <div class="card-body p-0">
        <?php echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'options' => [
                'class' => ['gridview', 'table-responsive'],
            ],
            'tableOptions' => [
                'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0', 'table-sm'],
            ],
            'columns' => [
                [
                    'attribute' => 'id',
                    'options' => ['style' => 'width: 5%'],
                ],
                [
                    'attribute' => 'category_id',
//                    'options' => ['style' => 'width: 10%'],
                    'value' => function ($model) {
                        return $model->category ? $model->category->name : null;
                    },
                    'filter' => ArrayHelper::map(Category::find()->all(), 'id', 'name'),
                ],
                [
                    'attribute' => 'city_id',
//                    'options' => ['style' => 'width: 10%'],
                    'value' => function ($model) {
                        return $model->city ? $model->city->name : null;
                    },
                    'filter' => ArrayHelper::map(City::find()->all(), 'id', 'name'),
                ],
                [
                    'attribute' => 'client_id',
                    'format' => 'raw',
                    'value' => function (Business $business) {
                        return Html::a($business->client_id, \yii\helpers\Url::to(['client/view', 'id' => $business->client_id]));
                    }
                ],
                [
                    'class' => EnumColumn::class,
                    'attribute' => 'status',
//                    'options' => ['style' => 'width: 10%'],
                    'enum' => Business::statuses(),
                    'filter' => Business::statuses(),
                ],
                [
                    'attribute' => 'created_at',
                    'value' => function ($model) {
                        return \common\helpers\SmartDateTimeFormatHelper::go($model->created_at);
                    }
                ],
                /*[
                    'attribute' => 'created_at',
                    'options' => ['style' => 'width: 10%'],
                    'format' => 'datetime',
                    'filter' => DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'created_at',
                        'type' => DatePicker::TYPE_COMPONENT_APPEND,
                        'pluginOptions' => [
                            'format' => 'dd-mm-yyyy',
                            'showMeridian' => true,
                            'todayBtn' => true,
                            'endDate' => '0d',
                        ]
                    ]),
                ],*/
                [
                    'class' => ActionColumn::class,
                    'options' => ['style' => 'width: 5%'],
                    'template' => '{view} {update} {delete}',
                ],
            ],
        ]); ?>
    </div>

    <div class="card-footer">
        <?php echo getDataProviderSummary($dataProvider) ?>
    </div>
</div>
