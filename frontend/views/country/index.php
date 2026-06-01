<?php
/* @var $this yii\web\View */

use \yii\helpers\Html;

$this->registerCssFile(appendTimestamp('css/country.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
?>

<div class="container">
    <div class="row">
        <div class="h2"><?= Yii::t('frontend', 'Property') ?></div>
        <div class="col-md-6">
            <!-- СЛАЙДЕР -->
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <?php \drmabuse\slick\SlickWidget::widget([
                            'container' => '.single-item',
                            'settings'  => [
                                'slick' => [
                                    'adaptiveHeight' => true,
                                    'dots' => false,
                                    'infinite' =>  true,
                                    'slidesToShow' => 1,
                                    'centerMode' => true,
                                    'centerPadding' => 600,
                                    'variableWidth' => true,
                                    // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                                    // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                                    'responsive' => [
                                        [
                                            'breakpoint'=> 768,
                                            'settings'=> [
                                                'arrows'=> false,
                                                'centerMode'=> true,
                                                'centerPadding'=> 40,
                                                'slidesToShow'=> 3
                                            ]
                                        ]
                                    ],
                                ],
                                // 'slickGoTo' => 3,
                            ]
                        ]) ?>
                            <div class="slider single-item">
                                <?php foreach ($properties as $property) {
                                    if (isset($property->propertyPhotos[0]->path)) { ?>
                                    <div>
                                        <img src="<?php echo Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $property->propertyPhotos[0]->path,
                                            // 'w' => 800
                                        ], true) ?>">
                                    </div>
                                <?php }
                                } ?>
                            </div>
                    </div>
                </div>
            </div>
            <!-- /СЛАЙДЕР -->
        </div>
        <div class="col-md-6">
            <div class="h3">Ваш город:</div>
            <?php foreach ($cities as $city) { ?>
                <div class="city_link">
                    <?= Html::a($city->name, ['property/city', 'citySlug' => $city->slug]); ?>
                </div>
            <?php } ?>
        </div>
    </div>
<!-- -->
    <div class="row">
        <div class="h2"><?= Yii::t('frontend', 'Places') ?></div>
        <div class="col-md-6">
            <!-- СЛАЙДЕР -->
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <?php \drmabuse\slick\SlickWidget::widget([
                            'container' => '.single-item',
                            'settings'  => [
                                'slick' => [
                                    'adaptiveHeight' => true,
                                    'dots' => false,
                                    'infinite' =>  true,
                                    'slidesToShow' => 1,
                                    'centerMode' => true,
                                    'centerPadding' => 600,
                                    'variableWidth' => true,
                                    // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                                    // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                                    'responsive' => [
                                        [
                                            'breakpoint'=> 768,
                                            'settings'=> [
                                                'arrows'=> false,
                                                'centerMode'=> true,
                                                'centerPadding'=> 40,
                                                'slidesToShow'=> 3
                                            ]
                                        ]
                                    ],
                                ],
                                // 'slickGoTo' => 3,
                            ]
                        ]) ?>
                        <div class="slider single-item">
                            <?php foreach ($places as $place) {
                                if (isset($place->placePhotos[0]->path)) { ?>
                                    <div>
                                        <img src="<?php echo Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $place->placePhotos[0]->path,
                                            // 'w' => 800
                                        ], true) ?>">
                                    </div>
                                <?php }
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /СЛАЙДЕР -->
        </div>
        <div class="col-md-6">
            <div class="h3">Ваш город:</div>
            <?php foreach ($cities as $city) { ?>
                <div class="city_link">
                    <?= Html::a($city->name, ['place/city', 'citySlug' => $city->slug]); ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>