<?php
/* @var $this yii\web\View
 * @var $businessPhotos array
 */
use frontend\assets\FrontendAsset;
use yii\helpers\Html;

//JivositeAccountAsset::register($this);
?>

<h1 style="text-align: center; margin-top: 11%; margin-bottom: 11%;"><?= Yii::t('frontend', 'Welcome to') . ' Weekend.by' ?></h1>

<div class="h2" style="text-align: center; margin-bottom: 5%; font-weight: 400;"><?= Yii::t('frontend', 'Choose which type of business you want to add to the site') . ':' ?></div>
<div class="row" style="margin-top: 30px">
    <?php foreach ($businessPhotos as $businessPhoto) { ?>
        <div class="col-md-4" style="text-align: center">
            <?= Html::a(
                Html::tag('i',$businessPhoto['iconFont'] , ['class' => 'material-icons', 'style' => 'font-size:80px']),
                [$businessPhoto['category'] . '/index']
            ); ?>
            <div class="clearfix"></div>
            <?= Html::a($businessPhoto['name'], [$businessPhoto['category'] . '/index']);?>
        </div>
    <?php } ?>
</div>


