<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Business;

/* @var $this yii\web\View */
/* @var $places \common\models\Place[] */

$this->title = 'Ваши заведения';
//$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile(appendTimestamp('/css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
//JivositeAccountAsset::register($this);
?>
<div class="place-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Place'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php /* GridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            // 'slug',
            'address',
            [
                'label' => Yii::t('common', 'Place Name'),
                'value' => function ($data) {
                    return Html::a(Html::encode($data->name), ['view', 'id' => $data->id]);
                },
                'format' => 'raw',
            ],
            [
                'label' => 'Город',
                'attribute' => 'city.name',
            ],
            // 'status',
            // 'position',
            // 'created_at',
            // 'updated_at:datetime',
            // 'created_by',
            // 'updated_by',
            // 'description:ntext',
            // 'lat',
            // 'lng',
            // 'place_type_id',
            // 'client_id',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); */ ?>

    <div class="row">
        <?php foreach ($places as $place) { ?>
            <div class="listing col-md-4">
                <div class="thumbnail">
                    <? $businessModel = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $place->id])->one(); ?>

                    <?php if (isset($businessModel->photos[0]['path'])) { ?>

                        <?= \yii\helpers\Html::a('', ['view', 'id' => $place->id]) ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $businessModel->photos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop'
                        ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <img src="https://placeholdit.imgix.net/~text?txtsize=45&txt=%D0%9D%D0%B5%D1%82+%D1%84%D0%BE%D1%82%D0%BE%D0%B3%D1%80%D0%B0%D1%84%D0%B8%D0%B8&w=537&h=302&txttrack=0" >
                    <?php } ?>
                    <div class="caption">
                        <div class="h2 address"><?= $place->address ?><span class="paragraph-end"></span></div>
                    </div>
                    <div class="card-footer">
                        <span class="btn">
                            <?= \yii\helpers\Html::a('Редактировать', ['view', 'id' => $place->id]) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
