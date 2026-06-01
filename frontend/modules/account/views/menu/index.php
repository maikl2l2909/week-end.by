<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel frontend\models\search\MenuSearch */
/* @var $place common\models\Place */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('frontend', 'Menu');
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-index">

    <h1><?= Yii::t('frontend', 'Menu') . ' : ' . $place->name?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Menu'), ['create', 'place_id' => $place->id], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'name',
            //'place_id',
            'created_at:date',
            'updated_at:date',
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu/view', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu/update', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu/delete', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => $model->id]);
                    }
                }
            ],
            // 'created_by',
            // 'updated_by',

            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
