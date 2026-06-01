<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel frontend\models\search\MenuSectionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('frontend', 'Menu Sections');
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-section-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Menu Section'), ['create', 'place_id' => $place_id, 'menu_id' => $menu_id], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'name',
            'menu_id',
            'created_at:date',
            'updated_at:date',
            // 'created_by',
            // 'updated_by',

            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu-section/view', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu-section/update', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu-section/delete', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                }
            ],
        ],
    ]); ?>
</div>
