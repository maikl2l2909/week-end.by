<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 03.10.2017
 * Time: 9:19
 */
use yii\helpers\Html;
?>

<h1 style="text-align: center; margin-top: 70px; margin-bottom: 5%;"><?php echo 'Добро пожаловать на WEEKEND.BY' ?></h1>

<?php if($businessPhotos[0]['iconFont'] == 'settings') { ?>
    <div class="h4" style="text-align: center; margin-bottom: 3%; font-weight: 400;"><?= Yii::t('frontend', 'You have to select a busyness type(s) to work with. Follow the link below :')?></div>
<?php } else { ?>
    <div class="lead" style="text-align: center; margin-bottom: 3%; font-weight: 400;"><?php echo 'Выберите, в какую категорию вы хотите подать объявление' ?></div>
<?php } ?>
<div class="row" style="margin-top: 30px; display: flex; justify-content: center">
    <?php foreach ($businessPhotos as $businessPhoto) { ?>
        <div class="col-md-2" style="text-align: center; ">
            <a href="<?php echo \yii\helpers\Url::to([$businessPhoto['category'] . '/index']) ?>">
                <i class="material-icons" style="font-size:80px"><?php echo $businessPhoto['iconFont'] ?></i>
            </a>
            <div class="clearfix"></div>
            <?php echo Html::a($businessPhoto['name'],
                [$businessPhoto['category'] . '/index']
            ) ?>
        </div>
    <?php } ?>
</div>