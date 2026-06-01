<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ClientPhoneSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Client Phones';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-phone-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Client Phone', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            //'id',
            [
                'attribute' => 'client_id',
                'value' => function ($model) {
                    return Html::a($model->client_id, ['client/view', 'id' => $model->client_id], ['target' => '_blank']);
                },
                'format' => 'raw',
            ],
            'phone',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return \common\enums\ClientPhoneType::getLabel($model->type);
                }
            ],
            [
                'attribute' => 'client_phone_role_id',
                'value' => function ($model) {
                    return $model->clientPhoneRole ? $model->clientPhoneRole->name : '';
                },
                'filter' => \yii\helpers\ArrayHelper::map(\common\models\ClientPhoneRole::find()->all(), 'id', 'name'),
            ],
            'comment',
            'created_at:datetime',
            'updated_at:datetime',
            'created_by',
            'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
