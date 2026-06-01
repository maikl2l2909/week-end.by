<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = $cityModel->name;
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp("/css/city.css"), [
    'depends' => [\backend\assets\BackendAsset::className()]
]);
?>

<div class="content">

    <div style="display: inline-block; margin-bottom: 15px;">
        <span>Позиций на странице: <?= $cityModel->ads_per_page ?></span>
        <span style="margin-left: 15px;"><?= $countsNotUniquePositionsString ?></span>
    </div>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><?= Html::a("Уникальные " . $countBusinessesInTabUnique, ['city-position/business-unique-positions', 'slug' => $slug, 'categoryID' => $category->id]) ?></li>
        <li role="presentation"><?= Html::a("Неуникальные (платные) " . $countBusinessesInTabNotUniquePaid, ['city-position/business-not-unique-positions-paid', 'slug' => $slug, 'categoryID' => $category->id]) ?></li>
        <li role="presentation" class="active"><?= Html::a("Неуникальные (бесплатные) " . $countBusinessesInTabNotUniqueFree, ['city-position/business-not-unique-positions-free', 'slug' => $slug, 'categoryID' => $category->id]) ?></li>
        <li role="presentation"><?= Html::a('Эффективность позиций', ['city-position/position-statistic', 'slug' => $slug, 'categoryID' => $category->id]) ?></li>
    </ul>


    <!-- Tab panels -->
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        [
            'label'  => 'Фото',
            'format' => 'raw',
            'value'  => function (\common\models\UniversalBusinessCategory $model) {
                $pathPhoto = str_replace('admin/','',Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $model->path_photo,
                    'w' => 160,
                    'h' => 90,
                    'fit' => 'crop'
                ], true));
                return yii\bootstrap\Html::img($pathPhoto) ;
            },
            'headerOptions' => ['width' => '150px'],
            'contentOptions'=> ['style' => 'width: 150px;'],
        ],
        [
            'label' => 'ID объявления',
            'attribute' => 'id',
            'format' => 'raw',
            'value' => function (\common\models\UniversalBusinessCategory $model) use ($category){
                return \yii\bootstrap\Html::a($model->id, [$category->name_eng . '/view', 'id' => $model->id], ['target' => '_blank']);
            },
            'contentOptions'=> ['style' => 'width: 130px;'],
        ],
        [
            'attribute' => 'position',
            'contentOptions'=> ['style' => 'width: 100px;'],
        ],
        [
            'label' => 'Имя клиента',
            'attribute' => 'client_name',
            'value' => function ($model) {
                return Html::a($model->client_name . ' <span title="В скобках - имя в объявлении">(' . $model->owner_name . ')</span>',
                    ['/client/view', 'id' => $model->client_id],
                    ['target' => "_blank"]);
            },
            'format' => 'raw'
        ],
        [
            'label' => 'Почта клиента',
            'attribute' => 'client_email',
        ],
        'address',
        'business_phone',
    ],
]); ?>