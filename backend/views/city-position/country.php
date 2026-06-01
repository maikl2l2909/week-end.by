<?php
/* @var $this yii\web\View */

use backend\assets\BackendAsset;
use yii\base\InvalidConfigException;
use yii\helpers\Html;

/* @var $cities \common\models\City [] */

/*$this->registerCssFile(appendTimestamp("/css/country.css"), [
    'depends' => [\backend\assets\BackendAsset::class]
]);*/
$this->registerCssFile(appendTimestamp("/css/city-position-country.css"), [
    'depends' => [BackendAsset::class]
]);
?>
<div class="mdc-layout-grid">
    <h1 class="mdc-typography--headline5">Позиции</h1>

    <div class="mdc-layout-grid__inner">

        <?php foreach ($cities as $city) { ?>
            <div class="mdc-layout-grid__cell">
                <div class="mdc-card mdc-card--outlined card">
                    <div class="mdc-card__primary-action mdc-ripple-upgraded card__primary-action">
                        <?php try {
                            $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $city->photos? $city->photos[0]['path'] : '',
                                'w' => 480,
                                // 'h' => 350,
                                'fit' => 'crop'
                            ], true);
                        } catch (InvalidConfigException $e) {
                        } ?>
                        <div class="mdc-card__media mdc-card__media--16-9" style="background-image: url('<?= $backgroundImageURL ?>');">
                            <div class="mdc-card__media-content card__media-content">
                                <div class="card__primary">
                                    <h2 class="card__title mdc-typography mdc-typography--headline6"><?= $city->name ?></h2>
                                    <!--<h3 class="card__subtitle mdc-typography mdc-typography--subtitle2"></h3>-->
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="mdc-list">
                        <?php foreach ($categories as $category) { ?>
                            <li class="mdc-list-item list-item">
                                <span class="mdc-list-item__text"><?= $category->name ?></span>
                                <?= Html::a('', ['/city-position/business-unique-positions', 'slug' => $city->slug, 'categoryID' => $category->id]); ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
