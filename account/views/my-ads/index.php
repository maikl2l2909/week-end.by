<?php

use account\assets\AccountAsset;
use common\models\Business;
use common\models\Category;
use yii\helpers\Url;

/**
 * @var $categories Category[]
 * @var $ads Business[]
 * @var $dataProvider yii\data\ActiveDataProvider
 */

$this->title = 'Мои объявления';

$this->registerCssFile(appendTimestamp('/css/my-ads-index.css'), ['depends' => AccountAsset::class]);
?>
    <div class="mdc-layout-grid__inner">
        <?php foreach ($categories as $category) { ?>
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                <h2 class="mdc-typography mdc-typography--headline6 m-0">
                    <?php echo $category->name ?>
                </h2>
            </div>

            <?php foreach ($ads as $ad) { ?>
                <?php if ($ad->category_id == $category->id) { ?>
                    <div class="mdc-layout-grid__cell" >
                        <?php echo $this->render("../" . $category->name_eng . "/_card-horizontal.php", ['model' => $ad]) ?>
                    </div>
                <?php } ?>
            <?php } ?>
        <?php } ?>
    </div>

<?php // foreach ($advertisementDataProvider as $dataProvider) { ?>
 <?php if (0/*$dataProvider->getCount()*/) { ?>
        <?php $modelClass = $dataProvider->query->modelClass; ?>

        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                <a href="<?php echo Url::to(['create', 'category_id' => ($dataProvider->getModels()[0])->business->category_id]) ?>"
                   class="mdc-button">
                    <div class="mdc-button__ripple"></div>
                    <i class="material-icons mdc-button__icon" aria-hidden="true">add</i>
                    <span class="mdc-button__label"><?php echo Yii::t('account', 'Add') ?></span>
                </a>
            </div>


        </div>

    <?php }?>
<?php // } ?>