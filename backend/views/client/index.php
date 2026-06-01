<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\StringHelper;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ClientSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Clients');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Client'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            'user_id',
            'id',
            'company_name',
            'secondname',
            'email:email',
            [
                'attribute' => 'comments',
                'value' => function ($data) {
                    return Html::tag('p', StringHelper::truncate($data['comments'], 20), ['title' => $data['comments']]);
                },
                'format' => 'raw',
            ],
            'created_at:datetime',
            // 'updated_at',
            
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update}'
            ]
        ],
    ]); ?>
</div>
