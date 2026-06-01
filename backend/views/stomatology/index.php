<?php

use common\models\Stomatology;
use common\models\Business;
use common\models\BusinessPhone;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\StomatologySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Stomatologies');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stomatology-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Stomatology'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
<?php Pjax::begin(); ?>    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'client_id',
                'label' => Yii::t('backend', 'Client ID'),
                'format' => 'raw',
                'value' => function($data) {
                    if (isset($data->business->client_id)) {
                        return Html::a(
                            $data->business->client_id,
                            [
                                'client/view',
                                'id' => $data->business->client_id
                            ],
                            [
                                'title' => $data->business->client->lastname
                                    . " " . $data->business->client->company_name
                                    . " " . $data->business->client->secondname
                            ]);
                    }
                }
            ],
            'business_id',
            'id',
            //'slug',
            [
                'attribute'=>'city_id',
                'value' => 'business.city.name',
                'label'=>'Город',
                'filter' => Html::activeDropDownList($searchModel, 'city_id', \yii\helpers\ArrayHelper::map(\common\models\City::find()->asArray()->orderBy('name')->all(), 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            'name',
            // 'description:ntext',
            'address',
            // 'client_id',
            // 'city_district_id',
            // 'neighbourhood_id',
            // 'metro_station_id',
            // 'UNP',
            // 'site',
            // 'parking',
            // 'lat',
            // 'lng',
            // 'installment',
            // 'children',
            // 'halva',
            // 'card_payments',
            [
                'label' => 'Телефоны',
                'attribute' => 'phone',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
                    return implode("<br> " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                }
            ],
            'email:email',
            [
                'attribute' => 'status',
                'content' => function($data) {
                    switch ($data->business->status) {
                        case '1':
                            $data->business->status = Yii::t('backend', 'Active');
                            break;
                        case '0':
                            $data->business->status = Yii::t('backend', 'Inactive');
                            break;
                        case '2':
                            $data->business->status = Yii::t('backend', 'Deleted');
                            break;
                    }
                    return $data->business->status;
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ '1' => Yii::t('backend', 'Active'), '0' => Yii::t('backend', 'Inactive'), '2' => Yii::t('backend', 'Deleted')], ['class'=>'form-control', 'prompt' => '']),
            ],
            'position',
            // 'other:ntext',
            [
                'attribute' => 'business.created_at',
                'format' => 'datetime',
            ],
            //'updated_at:datetime',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>
