<?php

use account\assets\AccountAsset;
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\MetricPhoneClick;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\MetricPhoneClickSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Нажатия на кнопку «Показать телефон»';

$this->registerCssFile(appendTimestamp('/css/my-ads-statistics.css'), ['depends' => AccountAsset::class]);

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metric-phone-click-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'label' => 'ip-адрес',
                'attribute' => 'ip',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) use ($searchModel) {
                    return inet_ntop($model->ip);
                }
            ],
            [
                'label' => 'Область',
                'attribute' => 'geo_ip',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) {
                    if(isset(json_decode($model->geo_ip)->regionName)){
                        return json_decode($model->geo_ip)->regionName;
                    } else {
                        return '';
                    }
                }
            ],
            [
                'label' => 'Интернет провайдер',
                'attribute' => 'geo_ip',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) {
                    if(isset(json_decode($model->geo_ip)->isp)) {
                        return json_decode($model->geo_ip)->isp;
                    } else {
                        return '';
                    }
                }
            ],
            [
                'label' => 'Устройство',
                'attribute' => 'device',
                'format' => 'raw',
                'value' => function(MetricPhoneClick $model) {
                    if(isset($model->device)) {
                        return $model::getDevise()[$model->device];
                    } else {
                        return '';
                    }
                }
            ],
            [
                'attribute' => 'created_at',
                'label' => 'Время просмотра объявления',
                'format' => 'datetime'
            ],

        ],
    ]); ?>


</div>