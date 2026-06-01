<?php
use yii\helpers\Html;
use yii\grid\GridView;
use backend\assets\DateRangePickerPageAsset;
use kartik\export\ExportMenu;
DateRangePickerPageAsset::register($this);
?>
<h1><?= Yii::t('backend', 'Metric'); ?> <?= Yii::t('backend', 'Cafes and Restaurants')?></h1>
<div class="place-form" style="float: right;">
    <?= Html::beginForm(['metric'], 'get', ['data-pjax' => '', 'class' => 'form-inline']); ?>
    <?= Html::input('text', 'daterange', 'statistic', ['id' => 'daterange', 'class' => 'form-control'])?>
    <?= Html::submitButton('Проверить', ['class' => 'btn btn-success']) ?>
    <?= Html::endForm() ?>
</div>

<div id="metric-show">
    <?= ExportMenu::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'attribute' => 'city_id',
                'value' => 'business.city.name',
            ],
            'name',
            'address',
            'position',
            [
                'attribute' => 'status',
                'content' => function($data) {
                    switch ($data['business']['status']) {
                        case '1':
                            $data['business']['status'] = Yii::t('backend', 'Active');
                            break;
                        case '0':
                            $data['business']['status'] = Yii::t('backend', 'Inactive');
                            break;
                        case '2':
                            $data['business']['status'] = Yii::t('backend', 'Deleted');
                            break;
                    }
                    return $data['business']['status'];
                },
            ],
            [
                'label' => 'Просмотры объявления',
                'attribute' => 'metricView',
                'value' => function ($model) {
                    return $model['metricView'] ?? 0;
                }
            ],
            [
                'label' => 'Просмотры телефона',
                'attribute' => 'metricClick',
                'value' => function ($model) {
                    return $model['metricClick'] ?? 0;
                }
            ],
        ],
    ]); ?>
    
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($data) {
            switch ($data['business']['status']) {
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
            'name',
            'address',
            'position',
            [
                'attribute' => 'status',
                'content' => function($data) {
                    switch ($data['business']['status']) {
                        case '1':
                            $data['business']['status'] = Yii::t('backend', 'Active');
                            break;
                        case '0':
                            $data['business']['status'] = Yii::t('backend', 'Inactive');
                            break;
                        case '2':
                            $data['business']['status'] = Yii::t('backend', 'Deleted');
                            break;
                    }
                    return $data['business']['status'];
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ '1' => Yii::t('backend', 'Active'), '0' => Yii::t('backend', 'Inactive'), '2' => Yii::t('backend', 'Deleted')], ['class'=>'form-control', 'prompt' => '']),
            ],
            [
                'label' => 'Просмотры объявления',
                'attribute' => 'metricView',
                'value' => function ($model) {
                    return $model['metricView'] ?? 0;
                }
            ],
            [
                'label' => 'Просмотры телефона',
                'attribute' => 'metricClick',
                'value' => function ($model) {
                    return $model['metricClick'] ?? 0;
                }
            ]
        ],
    ]); ?>
</div>

