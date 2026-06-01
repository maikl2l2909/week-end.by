<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\models\YandexDirectCampaigns;
use backend\assets\YandexDirectAsset;
use shifrin\noty\NotyAsset;

YandexDirectAsset::register($this);
NotyAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\YandexDirectCampaignsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Yandex Direct Campaigns';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="yandex-direct-campaigns-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Обновить список', ['refresh'], ['class' => 'btn btn-primary']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'label' => Yii::t('backend', 'Campaign id'),
                'attribute' => 'campaign_id',
            ],
            [
                'label' => Yii::t('backend', 'Campaign name'),
                'attribute' => 'name',
            ],
            [
                'label' => Yii::t('backend', 'City name'),
                'attribute' => 'city_id',
                'filter' => \common\models\City::getCityList(),
                'format' => 'raw',
                'value' => function (YandexDirectCampaigns $yandexDirectCampaign) {
                    return Html::dropDownList('city_id', $yandexDirectCampaign->city_id, \common\models\City::getCityList(), [
                        'prompt' => '',
                        'class' => 'form-control',
                        'data-id' => $yandexDirectCampaign->id,
                        'data-name' => 'city_id',
                    ]);
                },
            ],
            [
                'label' => 'Категория',
                'attribute' => 'category_id',
                'filter' =>  \common\models\Category::getCategoryList(),
                'format' => 'raw',
                'value' => function (YandexDirectCampaigns $yandexDirectCampaign) {
                    return Html::dropDownList('category_id', $yandexDirectCampaign->category_id,  \common\models\Category::getCategoryList(), [
                        'prompt' => '',
                        'class' => 'form-control',
                        'data-id' => $yandexDirectCampaign->id,
                        'data-name' => 'category_id',
                    ]);
                },
            ],
        ],
    ]); ?>

</div>
