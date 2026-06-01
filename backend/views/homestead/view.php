<?php

use backend\assets\BackendAsset;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Homestead */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Homesteads'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/homestead-view.css'), [
    'depends' => BackendAsset::class
]);
?>
<p>
    <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
            'method' => 'post',
        ],
    ]) ?>
</p>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'position',
        'business_id',
        'slug',
        'name',
        'address',
        'description:ntext',
        'email:email',
        [
            'label' => 'Телефоны',
            'format'=>'raw',
            'value' => function ($model){
                $modelBusiness = \common\models\Business::find()->where(['business_object_id' => $model->id, 'category_id' => \common\models\Homestead::BUSINESS_CATEGORY])->one();
                $modelBusinessPhone = \common\models\BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
                return implode(", " , \yii\helpers\ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
            }
        ],
        'guests',
        'price_per_guest',
        'price_per_house',
        [
            'label' => 'Кол-во кликов на "Показать телефон"',
            'value' => $model->business->getMetricClicks()->count(),
        ],
        [
            'label' => 'Кол-во добавлений в избранное',
            'value' =>  $model->business->favorite_counter,
        ],
        [
            'label' => 'Кол-во открытий объявлений',
            'value' => $model->business->getMetricViews()->count(),
        ],
        'lat',
        'lng',
        'business.status',
        [
            'label' => Yii::t('backend', 'Rent Hall'),
            'attribute' => 'rent_hall',
            'format' => 'boolean',
        ],
        [
            'label' => 'Ссылка на видео (youtube.com)',
            'value' => function ($model) {
                if(isset($model->business->videos[0]->link) && $model->business->videos[0]->link != '') {
                    $link = $model->business->videos[0]->link;
                } else {
                    $link = 'нет';
                }

                return $link;
            }
        ],
        'business.created_at:date',
        'business.updated_at:date',
        'business.created_by',
        'business.updated_by',
    ],
]) ?>

