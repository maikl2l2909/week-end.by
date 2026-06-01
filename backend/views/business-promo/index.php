<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\BusinessPromo;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\BusinessPromoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Promotions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="business-promo-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Promotions'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'id' => 'gridBusinessPromoTable',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            [
                'label' => 'Тип бизнеса',
                'attribute' => 'category.name',
            ],
            'business_object_id',
            'title',
            //'text:ntext',
            [
                'attribute' => 'order',
                'format' => 'raw',
                'contentOptions' => ['class' => 'order'],
                'value' => function (BusinessPromo $businessPromo) {
                    return Html::textInput('order', $businessPromo->order, [
                        'data-id' => $businessPromo->id,
                    ]);
                },
            ],
            [
                'attribute' => 'status',
                'content' => function($data) {
                    switch ($data->status) {
                        case '1':
                            $data->status = Yii::t('backend', 'Active');
                            break;
                        case '0':
                            $data->status = Yii::t('backend', 'Inactive');
                            break;
                        case '2':
                            $data->status = Yii::t('backend', 'Deleted');
                            break;
                    }
                    return $data->status;
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ '1' => Yii::t('backend', 'Active'), '0' => Yii::t('backend', 'Inactive'), '2' => Yii::t('backend', 'Deleted')], ['class'=>'form-control', 'prompt' => '']),
            ],
            'created_at:datetime',
            // 'updated_at',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
