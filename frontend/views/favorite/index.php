<?php
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
?>
<div class="row">
    <div class="col-md-12">
        <h1><?php echo Yii::t('frontend', 'Favorite')?></h1>
        <?php if (empty($favoriteArray)) { ?>
            <div style="font-size:18px;">Вы не добавили ни одного объявления в Избранное.</div>
        <?php } ?>
        <?php if (!empty($properties)) { ?>
        <h3><?php echo Yii::t('frontend', 'Properties');?></h3>
    </div>
        <?php $city = ''; ?>
        <?php foreach ($properties as $property) { ?>
            <?php if ($property->business->city->name != $city) {
                $city = $property->business->city->name; ?>
            <div class="col-md-12">
                <h2 style="clear: both">
                    <?= \yii\helpers\Html::a($city,
                        ['property/city', 'citySlug' => $property->business->city->slug],
                        ['class' => 'count_clicks']
                    ) ?>
                </h2>
            </div>
           <?php } ?>
            <div class="listing-favorite col-md-4 col-lg-3">
                <div class="thumbnail">
                    <div class="favorites add-to-favorites" data-business_id="<?= $property->business->id ?>">
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                    </div>
                    <?php if (isset($property->business->businessPhotos[0]['path'])) { ?>
                        <?= \yii\helpers\Html::a('',
                            ['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                            ['class' => 'count_clicks']
                        ) ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $property->business->businessPhotos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop'
                        ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <?= \yii\helpers\Html::a('',
                            ['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                            ['class' => 'count_clicks']
                        ) ?>
                    <?php } ?>
                    <div class="caption">
                        <div class="h2 address"><?= $property->address ?><span class="paragraph-end"></span></div>
                        <div class="rooms">
                            <?php echo 'Комнат: ' . $property->rooms . ' · Спальных мест: ' . $property->guests ?>
                        </div>
                        <span class="price"><?= Yii::$app->formatter->asCurrency($property->price) ?></span>
                    </div>
                    <div class="card-footer">
                            <span class="btn">
                                <?= \yii\helpers\Html::a('Подробнее', ['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug]) ?>
                            </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
    <?php if (!empty($places)) { ?>
            <div class="col-md-12">
                <h3><?php echo Yii::t('frontend', 'Places');?></h3>
            </div>
        <?php $city = ''; ?>
        <?php foreach ($places as $place) { ?>
            <?php if ($place->business->city->name != $city) {
                $city = $place->business->city->name; ?>
            <div class="col-md-12">
                <h2 style="clear: both">
                    <?= \yii\helpers\Html::a($city,
                    ['place/city', 'citySlug' => $place->business->city->slug, 'placeTypeId' => $place->place_type_id],
                    ['class' => 'count_clicks']
                ) ?>
                </h2>
            </div>
            <?php } ?>
            <?php $place->checkOpeningHours = $place->checkOpeningHours(); ?>
            <div class="listing-favorite col-md-4 col-lg-3">
                <div class="thumbnail">
                    <div class="favorites add-to-favorites" data-business_id="<?= $place->business->id ?>">
                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                    </div>
                    <?php if (isset($place->business->businessPhotos[0]['path'])) { ?>
                        <?= \yii\helpers\Html::a('', [
                            'place/listing',
                            'citySlug' => $place->business->city->slug,
                            'placeTypeId' => $place->place_type_id,
                            'placeSlug' => $place->slug,
                        ], [
                            'class' => 'count_clicks',
                            'data-id' => $place->id,
                            'data-position' => $place->clickPosition,
                            'title' => $place->name
                        ]); ?>
                        <img src="<?= Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => $place->business->businessPhotos[0]['path'],
                            'w' => 537,
                            'h' => 302,
                            'fit' => 'crop'
                        ], true) ?>" alt="<?= $place->name ?> <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?>">
                    <?php } else { ?>
                        <?= \yii\helpers\Html::a('',
                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeTypeId' => $place->place_type_id, 'placeSlug' => $place->slug],
                            ['class' => 'count_clicks', 'data-id' => $place->id, 'data-position' => $place->clickPosition]
                        ) ?>
                        <img src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?>">
                    <?php } ?>
                    <div class="caption">
                        <div class="h2"><?= $place->name ?><span class="paragraph-end"></span></div>
                        <div class="h3"><i class="fa fa-map-marker" style="margin-right: 8px"></i><?= $place->address ?></div>
                        <?php
                        $total = count($place->cuisine);
                        $counter = 0;
                        ?>
                        <? if (isset($place->cuisine) && !empty($place->cuisine)) {?>
                            <div class="h3"><?= Yii::t('frontend', 'Cuisine'); ?>:
                                <? foreach ($place->cuisine as $key => $cuisine) {
                                    $counter++;
                                    if ($counter == $total) {
                                        // делаем что-либо с последним элементом...
                                        echo $cuisine->name . '.';
                                    } else {
                                        // делаем что-либо с каждым элементом
                                        echo $cuisine->name . ', ';
                                    }
                                } ?>
                                <span class="paragraph-end"></span>
                            </div>
                        <? } else { ?>
                            <div class="h3" style="visibility: hidden;">
                                <?= Yii::t('frontend', 'Cuisine'); ?>: Не указана.
                            </div>
                        <? } ?>

                        <div class="time"><span class="glyphicon glyphicon-time" aria-hidden="true" style="color: rgb(51,51,51); position: relative; top: 2px;"></span> <?= $place->checkOpeningHours; ?></div>

                    </div>
                    <div class="card-footer">
                        <span class="btn">
                            <?= \yii\helpers\Html::a('Подробнее', ['place/listing', 'citySlug' => $place->business->city->slug, 'placeTypeId' => $place->place_type_id, 'placeSlug' => $place->slug]) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>