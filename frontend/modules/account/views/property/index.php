<?php

use common\models\Business;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

/* @var $this yii\web\View
 * @var $dataProvider yii\data\ActiveDataProvider
 * @var $properties [] common\models\Property
 */
//JivositeAccountAsset::register($this);
$this->title = Yii::t('frontend', 'Your Flats');
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Property Management');
$this->registerCssFile(appendTimestamp('/css/card.css'), ['depends' => [FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('/css/account-property-index.css'), ['depends' => [FrontendAsset::className()]]);
?>
<div class="property-index">

    <h1 class="mdc-typography mdc-typography--headline4"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Flat'), ['create'], ['class' => 'mdc-button mdc-button--raised mdc-ripple-upgraded']) ?>
    </p>

    <div class="row">
        <?php foreach ($properties as $property) { ?>
            <div class="listing col-md-4">
                <div class="thumbnail">
                    <? $businessModel = Business::find()->where(['category_id' => Business::CATEGORY_PROPERTY, 'business_object_id' => $property->id])->one(); ?>
                    
                    <?php if (isset($businessModel->photos[0]['path'])) { ?>
                        
                        <?= Html::a('', ['view', 'id' => $property->id]) ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $businessModel->photos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop',
                            'q' => 85
                        ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <img src="https://placeholdit.imgix.net/~text?txtsize=45&txt=%D0%9D%D0%B5%D1%82+%D1%84%D0%BE%D1%82%D0%BE%D0%B3%D1%80%D0%B0%D1%84%D0%B8%D0%B8&w=537&h=302&txttrack=0" >
                    <?php } ?>
                    <div class="caption">
                        <div class="h2 address"><?= $property->address ?><span class="paragraph-end"></span></div>
                        <div class="rooms">
                            <?php echo 'Комнат: ' . $property->rooms . ' · Спальных мест: ' . $property->guests ?>
                        </div>
                        <span class="price"><?= $property->price ?> P.</span>
                    </div>
                    <div class="card-footer">
                        <span class="btn">
                            <?= Html::a('Редактировать', ['view', 'id' => $property->id]) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
