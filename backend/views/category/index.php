<?php

use common\grid\EnumColumn;
use common\helpers\SmartDateTimeFormatHelper;
use common\models\Category;
use common\widgets\ActionColumn;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Category */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Categories');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php echo $this->render('_form', [
    'model' => $model,
//    'categories' => $categories,
]) ?>

<div class="category-index">

    <?php Pjax::begin(); ?>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'layout' => "{items}\n{pager}",
        'options' => [
            'class' => ['gridview', 'table-responsive'],
        ],
        'tableOptions' => [
            'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
        ],
        'columns' => [
            [
                'attribute' => 'id',
                'options' => ['style' => 'width: 5%'],
            ],
            [
                'attribute' => 'name',
                'value' => function ($model) {
                    return Html::a(Html::encode($model->name), ['update', 'id' => $model->id]);
                },
                'format' => 'raw',
            ],
            'name_eng',
            [
                'class' => EnumColumn::class,
                'attribute' => 'status',
                'options' => ['style' => 'width: 10%'],
                'enum' => Category::statuses(),
                'filter' => Category::statuses(),
            ],
            'parent_id',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return SmartDateTimeFormatHelper::go($model->created_at);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    return SmartDateTimeFormatHelper::go($model->updated_at);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'created_by',
                'value' => function ($model) {
                    return $model->created_by ? $model->created_by : 'хз';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'updated_by',
                'value' => function ($model) {
                    return $model->updated_by ? $model->updated_by : 'хз';
                },
                'format' => 'raw',
            ],
            [
                'class' => ActionColumn::class,
                'options' => ['style' => 'width: 5%'],
                'template' => '{update} {delete}',
            ],
        ],
    ]); ?>

    <div class="card-footer">
        <?php echo getDataProviderSummary($dataProvider) ?>
    </div>

    <?php Pjax::end(); ?>

</div>
