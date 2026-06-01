<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Business;

/* @var $this yii\web\View */
/* @var $searchModel frontend\modules\account\models\search\StomatologySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'Stomatology');
//$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile(appendTimestamp('/css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
?>
<div class="stomatology-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Stomatology'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php /* GridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'columns' => [
            'id',
            // 'slug',
            'name',
            // 'description:ntext',
            [
                'label' => 'Город',
                'attribute' => 'city.name',
            ],
            'address',
            // 'client_id',
            // 'city_id',
            // 'city_district_id',
            // 'neighbourhood_id',
            // 'metro_station_id',
            'email:email',
            // 'UNP',
            // 'site',
            // 'parking',
            // 'lat',
            // 'lng',
            // 'installment',
            // 'children',
            // 'halva',
            // 'card_payments',
            // 'status',
            // 'position',
            // 'other:ntext',
            // 'created_at',
            'updated_at',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); */ ?>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $stomatology) { ?>
            <div class="listing col-md-4">
                <div class="thumbnail">
                    <? $businessModel = Business::find()->where(['category_id' => Business::CATEGORY_STOMATOLOGY, 'business_object_id' => $stomatology->id])->one(); ?>

                    <?php if (isset($businessModel->photos[0]['path'])) { ?>

                        <?= \yii\helpers\Html::a('', ['view', 'id' => $stomatology->id]) ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $businessModel->photos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop'
                        ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($stomatology->address, ENT_QUOTES) ?>, <?= htmlspecialchars($stomatology->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <img src="https://placeholdit.imgix.net/~text?txtsize=45&txt=%D0%9D%D0%B5%D1%82+%D1%84%D0%BE%D1%82%D0%BE%D0%B3%D1%80%D0%B0%D1%84%D0%B8%D0%B8&w=537&h=302&txttrack=0" >
                    <?php } ?>
                    <div class="caption">
                        <div class="h2 address"><?= $stomatology->address ?><span class="paragraph-end"></span></div>
                    </div>
                    <div class="card-footer">
                        <span class="btn">
                            <?= \yii\helpers\Html::a('Редактировать', ['view', 'id' => $stomatology->id]) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
