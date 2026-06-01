<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Homestead;
use common\models\Business;
use common\models\BusinessPhone;

/* @var $this yii\web\View */
/* @var $model common\models\Homestead */

$this->title = $model->address;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Flats'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="property-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'id' => $model->id, 'modelClass' => $model::className()], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('frontend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php
    switch ($model->business->status) {
        case "1":
            $model->business->status = Yii::t('frontend', 'Active');
            break;
        case "0":
            $model->business->status = Yii::t('frontend', 'Inactive');
            break;
    };
    ?>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'position',
            //'business_id',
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
            'lat',
            'lng',
            'business.status',
            [
                'label' => 'Ссылка на видео (youtube.com)',
                'value' => function ($model) {
                    if(isset($model->business->videos[0]) && $model->business->videos[0]->link != '') {
                        $link = $model->business->videos[0]->link;
                    } else {
                        $link = 'нет';
                    }

                    return $link;
                }
            ],
            'created_at:date',
            //'updated_at:date',
            //'created_by:date',
            //'updated_by:date',
        ],
    ]) ?>

</div>
