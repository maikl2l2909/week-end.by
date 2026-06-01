<?php

use common\models\Business;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

/* @var $this yii\web\View
 * @var $dataProvider yii\data\ActiveDataProvider
 * @var $homesteads [] common\models\Homestead
 */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'Your Homesteads');
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Homestead Management');
$this->registerCssFile(appendTimestamp('/css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
?>
<div class="property-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Create Homestead'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="row">
        <?php foreach ($homesteads as $homestead) { ?>
            <div class="listing col-md-4">
                <div class="thumbnail">
                    <? $businessModel = Business::find()->where(['category_id' => Business::CATEGORY_HOMESTEAD, 'business_object_id' => $homestead->id])->one(); ?>

                    <?php if (isset($businessModel->photos[0]['path'])) { ?>

                        <?= \yii\helpers\Html::a('', ['view', 'id' => $homestead->id]) ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $businessModel->photos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop'
                        ], true) ?>" alt="Усадьба посуточно &mdash; <?= htmlspecialchars($homestead->address, ENT_QUOTES) ?>, <?= htmlspecialchars($homestead->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <img src="https://placeholdit.imgix.net/~text?txtsize=45&txt=%D0%9D%D0%B5%D1%82+%D1%84%D0%BE%D1%82%D0%BE%D0%B3%D1%80%D0%B0%D1%84%D0%B8%D0%B8&w=537&h=302&txttrack=0" >
                    <?php } ?>
                    <div class="caption">
                        <div class="h2 address"><?= $homestead->address ?><span class="paragraph-end"></span></div>
                        <div class="rooms">
                            <?php echo 'Спальных мест: ' . $homestead->guests ?>
                        </div>
                        <span class="price"><?= $homestead->price_per_house ?> P. за сутки</span>
                        <span class="price"><?= $homestead->price_per_guest ?> P. за человека</span>
                    </div>
                    <div class="card-footer">
                        <span class="btn">
                            <?= \yii\helpers\Html::a('Редактировать', ['view', 'id' => $homestead->id]) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
