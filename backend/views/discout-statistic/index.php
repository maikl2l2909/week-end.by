<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\DiscoutStatisticSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Discout Statistics');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="discout-statistic-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <!-- <p> -->
        <?php // echo Html::a(Yii::t('backend', 'Create {modelClass}', ['modelClass' => 'Discout Statistic']), ['create'], ['class' => 'btn btn-success']) ?>
    <!-- </p> -->

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'phone_number',
            'discount_rate',
            'sms_send_date:datetime',
            [
                'attribute' => 'expiration_date',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDatetime($model->expiration_date, "php:j M o г., 23:59:59");
                },
            ],

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
