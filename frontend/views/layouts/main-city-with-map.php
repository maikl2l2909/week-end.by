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
    <div class="layout-grid mdc-layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-5-tablet mdc-layout-grid__cell--span-7-desktop">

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
                } catch (Exception $e) {} ?>

                <div class="mdc-layout-grid__inner">

                    <!-- Header -->
                    <div class="mdc-layout-grid__cell--span-12">
                        <h1 class="mdc-typography mdc-typography--headline4">
                            <?php echo isset($this->blocks['header']) ? $this->blocks['header'] : '' ?>
                        </h1>
                    </div>

                    <!-- Filter -->
                    <?php if (isset($this->blocks['filter'])) { ?>
                        <div class="mdc-layout-grid__cell--span-12">
                            <?php echo isset($this->blocks['filter']) ? $this->blocks['filter'] : '' ?>
                        </div>
                    <?php } ?>

                    <!-- Subcategories -->
                    <?php if (isset($this->blocks['sub-categories'])) { ?>
                        <div class="mdc-layout-grid__cell--span-12">
                            <div class="sub-categories">
                                <?php echo $this->blocks['sub-categories']; ?>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Filter Links -->
                    <?php if (isset($this->blocks['filter-links'])) { ?>
                        <div class="mdc-layout-grid__cell--span-12">
                            <?php echo $this->blocks['filter-links'] ?>
                        </div>
                    <?php } ?>

                    <!-- Sorting -->
                    <?php if (isset($this->blocks['sorting'])) { ?>
                        <div class="mdc-layout-grid__cell--span-12">
                            <?php echo $this->blocks['sorting'] ?>
                        </div>
                    <?php } ?>

                    <!-- Grid of Cards -->
                    <div class="mdc-layout-grid__cell--span-12">
                        <div class="grid-of-cards">
                            <?php echo isset($this->blocks['grid-of-cards']) ? $this->blocks['grid-of-cards'] : '' ?>
                        </div>
                    </div>


                    <!-- Pagination -->
                    <?php if (isset($this->blocks['pagination'])) { ?>
                        <div class="mdc-layout-grid__cell--span-12">
                            <div class="pagination">
                                <?php echo isset($this->blocks['pagination']) ? $this->blocks['pagination'] : '' ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3-tablet mdc-layout-grid__cell--span-5-desktop hidden-xs">
                <!-- Map -->
                <div class="city-map">
                    <?php echo isset($this->blocks['city-map']) ? $this->blocks['city-map'] : '' ?>
                </div>
            </div>
        </div>

        <?php echo $content ?>

    </div>
<?php $this->endContent() ?>