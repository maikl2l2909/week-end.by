<?php
/**
 * @var $this View
 * @var $content string
 */

use common\widgets\BreadcrumbsMicrodata;
use yii\web\View;

$this->beginContent('@frontend/views/layouts/base.php');
$this->registerJsVar( 'business', Yii::$app->controller->id, $this::POS_HEAD );
?>
    <div class="mdc-layout-grid layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell">

                <!-- Breadcrumbs -->
                <?php try {
                    echo BreadcrumbsMicrodata::widget([
                        'homeLink' => ['label' => 'Главная', 'url' => '/'],
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                        'options' => [
                            'itemscope' => '',
                            'itemtype' => 'http://schema.org/BreadcrumbList',
                            'class' => 'breadcrumb',
                            'style' => 'background-color: transparent; padding-left: 0'
                        ]
                    ]);
                } catch (Exception $e) {
                } ?>

                <div class="mdc-layout-grid__inner">

                    <!-- Tabs -->
                    <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                        <div class="mdc-tab-bar tab-bar" role="tablist">
                            <div class="mdc-tab-scroller">
                                <div class="mdc-tab-scroller__scroll-area">
                                    <div class="mdc-tab-scroller__scroll-content">
                                        <a class="mdc-tab mdc-tab--active tab" role="tab" aria-selected="true" tabindex="0">
                                        <span class="mdc-tab__content">
                                            <span class="mdc-tab__icon material-icons" aria-hidden="true">view_list</span>
                                            <span class="mdc-tab__text-label">Список</span>
                                        </span>
                                            <span class="mdc-tab-indicator mdc-tab-indicator--active">
                                            <span class="mdc-tab-indicator__content mdc-tab-indicator__content--underline"></span>
                                        </span>
                                            <span class="mdc-tab__ripple"></span>
                                        </a>
                                        <a class="mdc-tab tab" role="tab" aria-selected="false" tabindex="-1" href="<?= $this->params['path'] ?>">
                                        <span class="mdc-tab__content">
                                            <span class="mdc-tab__icon material-icons" aria-hidden="true">map</span>
                                            <span class="mdc-tab__text-label">Карта</span>
                                        </span>
                                            <span class="mdc-tab-indicator">
                                            <span class="mdc-tab-indicator__content mdc-tab-indicator__content--underline"></span>
                                        </span>
                                            <span class="mdc-tab__ripple"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Header -->
                    <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                        <h1 class="mdc-typography mdc-typography--headline5">
                            <?php echo isset($this->blocks['header']) ? $this->blocks['header'] : '' ?>
                        </h1>
                    </div>

                    <?php if(isset($this->blocks['filter'])): ?>
                        <!-- Filter -->
                        <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone" id="filter">
                            <button class="mdc-button mdc-button--outlined" type="button" data-toggle="modal" data-target="#filtersModal">
                                Фильтры
                            </button>
                            <?php echo isset($this->blocks['filter']) ? $this->blocks['filter'] : '' ?>
                        </div>
                    <?php endif;?>

                    <!-- Subcategories -->
                    <?php if (isset($this->blocks['sub-categories'])) { ?>
                        <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                            <div class="sub-categories">
                                <?php echo $this->blocks['sub-categories']; ?>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Subcategories -->
                    <?php if (isset($this->blocks['filter-links'])) { ?>
                        <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                            <div class="filter-links">
                                <?php echo $this->blocks['filter-links']; ?>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Sorting -->
                    <?php if (isset($this->blocks['sorting'])) { ?>
                        <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                            <?php echo $this->blocks['sorting']; ?>
                        </div>
                    <?php } ?>

                    <!-- Grid of Cards -->
                    <div class="grid-of-cards mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
                        <?php echo isset($this->blocks['grid-of-cards']) ? $this->blocks['grid-of-cards'] : '' ?>
                    </div>

                    <!-- Pagination -->
                    <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone" style="text-align: center;">
                        <?php echo isset($this->blocks['pagination']) ? $this->blocks['pagination'] : '' ?>
                    </div>

                </div>
            </div>
        </div>

        <?php echo $content ?>

    </div>
<?php $this->endContent() ?>