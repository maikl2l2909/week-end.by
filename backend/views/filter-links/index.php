<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Filter Links';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-links-index">


    <p>
        <?php echo Html::a('Create Filter Links', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'category_id',
                'value' => 'category.name',
            ],
            [
                'attribute' => 'city_id',
                'value' => function ($model) {
                    return $model->city->name;
                }, 
            ],
            [
                'attribute' => 'group_id',
                'value' => function ($model) {
                    return $model->group->name;
                }, 
            ],
            'link_text',
            'query_params',
            'alias',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status === 1 ? 'Да' : 'Нет';
                },
            ],
            'click_counter',
            // 'created_at',
            // 'updated_at',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
