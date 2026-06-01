<?php

use common\models\Place;
use common\models\Business;
use common\models\BusinessPhone;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PlaceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Places');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="place-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Place'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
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
            [
                'label' => 'Тип заведения',
                'attribute' => 'placeType.name',
                'filter' => Html::activeDropDownList($searchModel, 'place_type_id', \yii\helpers\ArrayHelper::map(\common\models\PlaceType::find()->asArray()->orderBy('name')->all(), 'id', 'name'), ['class'=>'form-control' , 'prompt' => '']),
            ],
            'name',
            'address',
            [
                'label' => 'Телефоны',
                'attribute' => 'phone',
                'format'=>'raw',
                'value' => function ($model){
                    $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                    $modelBusinessPhone = $modelBusiness ? BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all() : [];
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
            // 'updated_at',
            // 'created_by',
            // 'updated_by',
            // 'description:ntext',
            // 'lat',
            // 'lng',
            // 'place_type_id',
            [
                'attribute' => 'business.created_at',
                'label' => 'Создано',
                'format' => 'datetime'
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
