<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\assets\GoogleAdWordsAsset;
use shifrin\noty\NotyAsset;

GoogleAdWordsAsset::register($this);
NotyAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\GoogleAdwordsCampaignsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Google Adwords Campaigns';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="google-adwords-campaigns-index">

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
                'value' => function (\backend\models\GoogleAdwordsCampaigns $googleAdWordsCampaign) {
                    return Html::dropDownList('city_id', $googleAdWordsCampaign->city_id, \common\models\City::getCityList(), [
                        'prompt' => '',
                        'class' => 'form-control',
                        'data-id' => $googleAdWordsCampaign->id,
                        'data-name' => 'city_id',
                    ]);
                },
            ],
            [
                'label' => 'Категория',
                'attribute' => 'category_id',
                'filter' =>  \common\models\Category::getCategoryList(),
                'format' => 'raw',
                'value' => function (\backend\models\GoogleAdwordsCampaigns $googleAdWordsCampaign) {
                    return Html::dropDownList('category_id', $googleAdWordsCampaign->category_id,  \common\models\Category::getCategoryList(), [
                        'prompt' => '',
                        'class' => 'form-control',
                        'data-id' => $googleAdWordsCampaign->id,
                        'data-name' => 'category_id',
                    ]);
                },
            ],
        ],
    ]); ?>

</div>
