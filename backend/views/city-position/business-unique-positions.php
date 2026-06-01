<?php
/* @var $this yii\web\View */
/* @var $category \common\models\Category */
/* @var $positions \common\models\BusinessPosition []  */

use backend\assets\BackendAsset;
use yii\base\InvalidConfigException;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\Modal;

$this->title = $cityModel->name . ' ' . $category->name;
$this->params['breadcrumbs'][] = ['label' => 'Позиции', 'url' => 'country'];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp("/css/city-position-business-unique-positions.css"), [
    'depends' => [BackendAsset::className()]
]);

$this->registerJs("
 $('.modalButton').on('click', function () {
        $('#modal').modal('show').find('#modalContent').load($(this).attr('value'));
    });
");
?>

<div class="content">

    <div style="display: inline-block; margin-bottom: 15px;">
        <span>Позиций на странице: <?= $cityModel->ads_per_page ?></span>
        <span style="margin-left: 15px;">Стоимость занятых позиций: <?= Yii::$app->formatter->asCurrency($sumPricePositions) ?></span>
    </div>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><?= Html::a("Уникальные " . $countBusinessesInTabUnique, ['city-position/business-unique-positions', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
        <li role="presentation"><?= Html::a("Неуникальные (платные) " . $countBusinessesInTabNotUniquePaid, ['city-position/business-not-unique-positions-paid', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
        <li role="presentation"><?= Html::a("Неуникальные (бесплатные) " . $countBusinessesInTabNotUniqueFree, ['city-position/business-not-unique-positions-free', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
        <li role="presentation"><?= Html::a('Эффективность позиций', ['city-position/position-statistic', 'slug' => $slug, 'categoryID' => $category->id]) ?></li>
    </ul>
    <br>

    <!-- Tab panels -->

    <div class="row">

        <?php
        $counter = 0;
        $lineNumber = 1;
        $pageNumber = 1;

        foreach ($positions as $position) {
            if ($counter%$cityModel->ads_per_page == 0) {
                $lineNumber = 1; ?>
                <div style="width: 100%; height: 40px; clear: both; font-size: 24px; border-top: 1px solid #ddd; margin: 15px 0;">Страница № <?= $pageNumber ?></div>
            <?php } ?>

            <?php if ($counter%3 == 0) { ?>
                <div class="col-md-2 line-number "><?= $lineNumber ?></div>
            <?php } ?>

            <?php if ($position->business_id) { ?>
                <div style="width: 32%; padding-right: 4px; padding-left: 4px;" class="col-sm-6">
                    <div class="mdc-card mdc-card--outlined card">
                        <div class="card__primary">
                            <h2 class="card__title mdc-typography mdc-typography--headline6">Позиция <?= $position->type ?></h2>
                            <h3 class="card__subtitle mdc-typography mdc-typography--subtitle2">
                                <div><label class="position-caption-label">Цена позиции:</label> <?php
                                    echo $position->price ? Yii::$app->formatter->asDecimal($position->price, 0) . ' BYN' : 'не задана';
                                    if ($position->price !== $position->next_price && isset($position->next_price)) {
                                        echo ' → ';
                                        echo $position->next_price ? Yii::$app->formatter->asDecimal($position->next_price, 0) . ' BYN' : 'не задана';
                                    }
                                    echo isset($position->price) && isset($position->count_free_adverts) ? ' · ' : ''?>
                                    <label class="position-caption-label">Бесплатных объявлений:</label>
                                    <?= $position->count_free_adverts ? $position->count_free_adverts : 'не задано' ?>
                                </div>
                            </h3>
                        </div>
                        <div class="mdc-card__primary-action mdc-ripple-upgraded" tabindex="0">
                            <?php try {
                                $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                                    'glide/index',
                                    'path' => $position->business->businessPhotos[0]['path'],
                                    'w' => 480,
                                    // 'h' => 350,
                                    'fit' => 'crop',
                                    'q' => 85,
                                ], true);
                            } catch (InvalidConfigException $e) {
                            } ?>
                            <div class="mdc-card__media mdc-card__media--16-9 card__media<?= $position->business->status == STATUS_ACTIVE ?: ' disabled' ?>" style="background-image: url('<?= $backgroundImageURL ?>');"></div>
                            <div class="thumbnail-caption" style="padding: 10px 24px 0; position: relative;">
                                <div><label class="position-caption-label">Клиент:</label> <?= \yii\bootstrap\Html::a(
                                        $position->business->client->company_name . ' <i class="fa fa-external-link"></i>',
                                        ['/client/view', 'id' => $position->business->client->id],
                                        ['target' => "_blank"]
                                    ) ?>
                                </div>
                                <div><label class="position-caption-label">Почта клиента:</label> <?= $position->business->client->email ?></div>
                                <?php $phone = $position->business->businessPhones[0]->phone ?>
                                <div><label class="position-caption-label">Телефон квартиры:&nbsp</label><?= $phone ?></div>
                                <?php if ($position->business_id) { ?>
                                    <?= Html::a('#' . $position->business->business_object_id . ' ' . $position->businessAddress,
                                        [$category->name_eng . '/view', 'id' => $position->business->business_object_id,],
                                        ['target' => '_blank']
                                    ); ?>
                                <?php } else {
                                    echo '-';
                                } ?>
                            </div>
                        </div>
                        <div class="mdc-card__actions">
                            <div class="mdc-card__action-buttons">
                                <?php if (!$position->business_id) {
                                    echo Html::button('Добавить бизнес', [
                                        'value' => Url::to([
                                            '/business-position/business-list',
                                            'position_id' => $position->id,
                                            'slug' => $slug,
                                            'categoryID' => $categoryID
                                        ]),
                                        'class' => 'mdc-button modalButton'
                                    ]);
                                } ?>
                            </div>
                            <div class="mdc-card__action-icons">
                                <?= Html::a(
                                    '<i class="material-icons mdc-icon-button__icon">edit</i>',
                                    ['/business-position/update', 'id' => $position->id],
                                    [
                                        'class' => 'mdc-card__action mdc-card__action--icon mdc-icon-button mdc-ripple-upgraded mdc-ripple-upgraded--unbounded',
                                        'target' => "_blank"
                                    ]);
                                ?>

                                <?php if ($position->business_id) {
                                    echo Html::a('person',
                                        ['/client/view', 'id' =>  $position->business->client->id],
                                        [
                                            'class' => 'mdc-icon-button material-icons mdc-card__action mdc-card__action--icon mdc-ripple-upgraded--unbounded mdc-ripple-upgraded',
                                            'target' => "_blank",
                                            'title' => 'Карточка клиента'
                                        ]);
                                    echo Html::a('close',
                                        ['/business-position/remove-business-from-position', 'id' => $position->id, 'slug' => $slug],
                                        [
                                            'class' => 'mdc-icon-button material-icons mdc-card__action mdc-card__action--icon mdc-ripple-upgraded--unbounded mdc-ripple-upgraded',
                                            'title' => "Убрать с позиции",
                                            'data' => ['confirm' => "Удалить квартиру {$position->businessAddress} из позиции?", 'toggle' => 'tooltip']
                                        ]);
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
          <?php } else { ?>
                <div style="width: 32%; padding-right: 4px; padding-left: 4px;" class="col-sm-6">
                    <div class="mdc-card mdc-card--outlined card">
                        <div class="card__primary">
                            <h2 class="card__title mdc-typography mdc-typography--headline6">Позиция <?= $position->type ?></h2>
                            <h3 class="card__subtitle mdc-typography mdc-typography--subtitle2">
                                <?php if ($position->business_id) { ?>
                                    <?= Html::a('#' . $position->business->business_object_id . ' ' . $position->businessAddress,
                                        [$category->name_eng . '/view', 'id' => $position->business->business_object_id,],
                                        ['target' => '_blank']
                                    ); ?>
                                <?php } else {
                                    echo '-';
                                } ?></h3>
                        </div>
                        <div class="mdc-card__primary-action card__primary-action">
                            <div class="mdc-card__media mdc-card__media--16-9 card__media" style="background: lightgray;"></div>
                            <div class="card__secondary mdc-typography mdc-typography--body2">
                                <div><span>Цена позиции:</span> <?= $position->price ? Yii::$app->formatter->asDecimal($position->price, 0) . ' BYN' : '' ?></div>
                                <div><span>Кол-во бесплатных объявлений:</span> <?= $position->count_free_adverts ? $position->count_free_adverts : '' ?></div>
                            </div>
                        </div>
                        <div class="mdc-card__actions">
                            <div class="mdc-card__action-buttons">
                                <?= \yii\bootstrap\Html::button('Добавить бизнес', [
                                    'value' => Url::to([
                                        '/business-position/business-list',
                                        'position_id' => $position->id,
                                        'slug' => $slug,
                                        'categoryID' => $categoryID
                                    ]),
                                    'class' => 'mdc-button mdc-card__action mdc-card__action--button mdc-ripple-upgraded modalButton'
                                ]); ?>
                            </div>
                        </div>
                    </div>
                </div>
          <?php }
            if (($counter+1)%3 == 0) {?>
                <div class="clearfix"></div>
                <?php $lineNumber++;
            }
            if (($counter+1)%$cityModel->ads_per_page == 0) {
                $pageNumber++;
            }
            $counter++;
        } ?>
    </div>

    <?php
        Modal::begin([
            'header' => '<h3>Квартиры</h3>',
            'id' => 'modal',
            'size' => 'modal-lg',
        ]);

        echo "<div id='modalContent'></div>";

        Modal::end();
    ?>
