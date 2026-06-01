<?php

use common\models\FilterLinks;
use frontend\assets\FrontendAsset;
use yii\web\View;

$this->registerCssFile(appendTimestamp('css/filter.css'), [
    'depends'  => FrontendAsset::class,
    'position' => View::POS_HEAD,
]);

$this->registerCss("input[type=\"text\"]::placeholder { color: #555; }");

/**
 * @var $randomFilterLinks array
 * @var $groupFilterLinks array
 * @var $citySlug string
 * @var $categorySlug string
 */

?>

<?php if ($randomFilterLinks) { ?>
    <div class="row random-filter-links">
        
        <!-- случайные ссылки -->
        <div class="col-md-10 col-sm-12 col-xs-12">
            <div class="random-filter-links__overflow">
                <ul class="list-inline list-unstyled random-filter-links__list">
                    <?php foreach ($randomFilterLinks as $anchor => $alias) { ?>
                        <li class="random-filter-links__item">
                            <a class="random-filter-links__link" href="<?php echo FilterLinks::createUri($citySlug, $categorySlug, $alias); ?>">
                                <span class="random-filter-links__text">
                                    <?php echo $anchor; ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        
        <!-- кнопка -->
        <div class="col-md-2 col-sm-12 col-xs-12 filter-links-button__container">
            <span data-toggle="collapse"
                  data-target=".group-filter-links"
                  class="filter-links-button">
                <span class="filter-links-button__text"><?= Yii::t('frontend' ,'More filters')?></span>
            </span>
        </div>
    </div>
    
    <!-- ссылки по группам -->
    <div class="row collapse group-filter-links">
        <?php foreach ($groupFilterLinks as $groups => $group) { ?>
            <div class="col-md-3 col-sm-6 col-xs-6">
                <ul class="list-unstyled group-filter-links__list">
                    <?php foreach ($group as $anchor => $alias) { ?>
                        <li class="group-filter-links__item">
                            <a class="group-filter-links__link" href="<?php echo FilterLinks::createUri($citySlug, $categorySlug, $alias); ?>">
                                <span class="group-filter-links__text">
                                    <?php echo $anchor ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </div>
<?php } ?>
