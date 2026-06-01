<?php
/* @var $this yii\web\View */

use yii\helpers\Url;

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
?>
<h1>Рестораны в <?= $city->prepositional ?></h1>

<div class="row">
    <?php foreach ($places as $place) { ?>

        <?php if ($place->position < 0) { // Если это ВИП-объявление ?>
            <div class="col-sm-6 col-md-6">
                <div class="thumbnail">
                    <a href="<?= Url::to(['/place/view', 'city_slug' => $city->slug, 'slug' => $place->slug]) ?>"></a>
                    <?php if (isset($place->placePhotos[0])) { ?>
                    <img src="<?= Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => $place->placePhotos[0]->path,
                        'w' => 555,
                        'h' => 312,
                        'fit' => 'crop'
                    ], true) ?>" alt="...">
                    <?php } else { ?>
                        <span>Image missing</span>
                    <?php } ?>
                    <div class="caption">
                        <h2><?= $place->name ?><span class="paragraph-end"></span></h2>
                    </div>
                </div>
            </div>
        <?php } else { // Иначе это обычное объявление ?>
            <div class="col-sm-6 col-md-4">
                <div class="thumbnail">
                    <a href="<?= Url::to(['/place/view', 'city_slug' => $city->slug, 'slug' => $place->slug]) ?>"></a>
                    <?php if (isset($place->placePhotos[0])) { ?>
                    <img src="<?= Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => $place->placePhotos[0]->path,
                        'w' => 555,
                        'h' => 312,
                        'fit' => 'crop'
                    ], true) ?>" alt="...">
                    <?php } else { ?>
                        <span>Image missing</span>
                    <?php } ?>
                    <div class="caption">
                        <h2><?= $place->name ?><span class="paragraph-end"></span></h2>
                        <div class="neighborhood">Дубровка</div>
                        <div class="cuisine">Итальянская | Японская | Пицца | Мороженое</div>
                        <div class="price-rating" style="padding-top: 16px">$$$</div>
                    </div>
                </div>
            </div>
        <?php } ?>

    <?php } ?>
</div>
