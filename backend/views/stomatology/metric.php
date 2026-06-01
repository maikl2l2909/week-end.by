<?php
use yii\helpers\Html;
use yii\grid\GridView;
use backend\assets\DateRangePickerPageAsset;
DateRangePickerPageAsset::register($this);
?>
<h1><?= Yii::t('backend', 'Metric'); ?> <?= Yii::t('backend', 'Stomatologies')?></h1>
<div class="stomatology-form" style="float: right;">
    <?= Html::beginForm(['metric'], 'get', ['data-pjax' => '', 'class' => 'form-inline']); ?>
    <?= Html::input('text', 'daterange', 'statistic', ['id' => 'daterange', 'class' => 'form-control'])?>
    <?= Html::submitButton('Проверить', ['class' => 'btn btn-success']) ?>
    <?= Html::endForm() ?>
</div>

<div id="metric-show">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($data) {
            switch ($data->business->status) {
                case 'Не активно':
                    return ['class' => 'warning'];
                    break;
                case 'Активно':
                    return ['class' => 'success'];
                    break;
                case 'Удалено':
                    return ['class' => 'danger'];
                    break;
            }
        },
        'columns' => [
            [
                'attribute' => 'id',
                'contentOptions' => ['width' => '100px'],
            ],
            [
                'attribute'=>'city_id',
                'value' => 'business.city.name',
                'label'=>'Город',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', \yii\helpers\ArrayHelper::map(\common\models\City::find()->asArray()->orderBy('name')->all(), 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            'address',
            'position',
            [
                'attribute' => 'business.status',
                'content' => function($data) {
                    switch ($data->business->status) {
                        case '1':
                            $data->business->status = Yii::t('backend', 'Active');
                            break;
                        case '0':
                            $data->business->status = Yii::t('backend', 'Inactive');
                            break;
                        case '2':
                            $data->business->status = Yii::t('backend', 'Deleted');
                            break;
                    }
                    return $data->business->status;
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ '1' => Yii::t('backend', 'Active'), '0' => Yii::t('backend', 'Inactive'), '2' => Yii::t('backend', 'Deleted')], ['class'=>'form-control', 'prompt' => '']),
            ],
            [
                'label' => 'Просмотры объявления',
                'value' => function ($model) {
                    $get = Yii::$app->request->get('daterange');
                    $from = strtotime(str_replace('/', '-', substr($get, 0, 10)));
                    $to = strtotime(str_replace('/', '-', substr($get,-10))) + 3600 * 24;

                    if(empty($get)) {
                        $to = time();
                    }
                    $count = \common\models\MetricView::find()
                        ->where(['business_id' => $model->business_id])
                        ->andWhere(['>=', 'created_at', $from])
                        ->andWhere(['<=', 'created_at', $to])
                        ->count();

                    return $count;
                },
            ],
            [
                'label' => 'Просмотры телефона',
                'value' => function ($model) {
                    $get = Yii::$app->request->get('daterange');
                    $from = strtotime(str_replace('/', '-', substr($get, 0, 10)));
                    $to = strtotime(str_replace('/', '-', substr($get,-10))) + 3600 * 24;

                    if(empty($get)) {
                        $to = time();
                    }
                    $count = \common\models\MetricPhoneClick::find()
                        ->where(['business_id' => $model->business_id])
                        ->andWhere(['>=', 'created_at', $from])
                        ->andWhere(['<=', 'created_at', $to])
                        ->count();
                    return $count;
                }
            ]
        ],
    ]); ?>
</div>

