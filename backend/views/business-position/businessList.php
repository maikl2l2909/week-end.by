<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel  */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $position_id integer */
/* @var $cities \common\models\City [] */
/* @var $categoryID integer */
/* @var $slug string */

?>

<div>
    <?php \yii\widgets\Pjax::begin(['timeout' => 3000]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model) {
            if ($model->status == STATUS_ACTIVE) {
                return ['class' => 'success'];
            }
        },
        'columns' => [
            'id',
            'business.city.name',
            [
                'attribute' => 'position',
                'label' => 'Позиция'
            ],
            [
                'label' => 'Почта клиента',
                'attribute' => 'client_email',
            ],
            'business_phone',
            'address',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status ? Yii::t('common', 'Active') : Yii::t('common', 'Not Active');
                },
                'filter' => [1 => Yii::t('common', 'Active'), 0 => Yii::t('common', 'Not Active')],
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{addPropertyToPosition}',
                'buttons' => [
                    'addPropertyToPosition' => function ($url, $model) use ($position_id, $slug, $categoryID) {
                            return
                                Html::a(
                                    '<span class="glyphicon glyphicon-plus"></span>',
                                    Url::toRoute(['business-position/add-business-on-position', 'business_id' => $model->business_id, 'position_id' => $position_id, 'slug' => $slug, 'categoryID' => $categoryID]),
                                    [
                                        'title' => 'Добавить бизнес к позиции',
                                        'data-pjax' => '0',
                                    ]
                                );
                    },
                ],
            ],
        ],
    ]); ?>

    <?php \yii\widgets\Pjax::end(); ?>
</div>

