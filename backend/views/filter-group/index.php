<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Группы фильтрации';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-group-index">


    <p>
        <?php echo Html::a('Создать группу', ['create'], ['class' => 'btn btn-success']) ?>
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
            'name',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status === 1 ? 'Да' : 'Нет';
                },
            ],
            // 'created_at',
            // 'updated_at',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
