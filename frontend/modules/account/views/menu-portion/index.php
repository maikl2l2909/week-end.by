<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel frontend\models\search\MenuPortionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('frontend', 'Menu Portions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-portion-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Menu Portion'), ['create', 'place_id' => $place_id, 'menu_id' => $menu_id, 'menu_section_id' => $menu_section_id, 'menu_item_id' => $menu_item_id], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'name',
            'menu_item_id',
            'price',
            'unit',
            'created_at:date',
            'updated_at:date',
            // 'created_by',
            // 'updated_by',
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu-portion/view',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu-portion/update',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu-portion/delete',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                }
            ],
        ],
    ]); ?>
</div>
