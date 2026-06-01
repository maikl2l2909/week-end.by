<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\MetricPhoneClick;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\MetricPhoneClickSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities array*/

$this->title = 'Нажатия на кнопку «Показать телефон»';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metric-phone-click-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'label' => 'Id квартиры',
                'attribute' => 'business_id',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) {
                    if(!empty($model->business->property->id)){
                        return Html::a($model->business->property->id,
                            [
                                '/property/view',
                                'id' => $model->business->property->id
                            ]
                            , ['target' => '_blank']);
                    } else {
                        return 'Другой тип бизнеса';
                    }
                }
            ],
            [
                'label' => 'Адрес квартиры',
                'attribute' => 'property_address',
                'value' => function(MetricPhoneClick $model) {
                    if(!empty($model->business->property->address)){
                        return $model->business->property->address;
                    } else {
                        return 'Другой тип бизнеса';
                    }
                }
            ],
            [
                'label' => 'Кол-во комнат',
                'value' => function($model) {
                    if(!empty($model->business->property->rooms)){
                        return $model->business->property->rooms;
                    } else {
                        return 'Другой тип бизнеса';
                    }
                }
            ],
            [
                'label' => 'Цена за сутки',
                'value' => function($model) {
                    if(!empty($model->business->property->price)){
                        return $model->business->property->price . ' BYN';
                    } else {
                        return 'Другой тип бизнеса';
                    }
                }
            ],
            [
                'label' => 'Город',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', $cities, ['class'=>'form-control' , 'prompt' => '']),
                'attribute' => 'city_id',
                'value' => function(MetricPhoneClick $model) {
                    if(!empty($model->business->city->name)){
                        return $model->business->city->name;
                    } else {
                        return 'Другой тип бизнеса';
                    }
                }
            ],
            [
                'label' => 'ip-адрес',
                'attribute' => 'ip',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) use ($searchModel) {
                    return Html::a(inet_ntop($model->ip), [
                        '/metric-phone-click/index',
                        $searchModel->formName() => ['ip' => inet_ntop($model->ip)]
                    ]);
                }
            ],
            'created_at:datetime',
            'used_to_sort:boolean',
            'sorting_points',
            'sms_sent:boolean'

        ],
    ]); ?>


</div>
