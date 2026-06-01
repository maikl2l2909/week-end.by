<?php
/* @var $place common\models\Place */

$regArray = [' гп ', 'г.п', 'г.п.', 'гп.', 'г. п.', ' аг ', 'а.г.', 'аг.', 'а. г.', 'д.', ' д ', 'д. ', 'г. ', 'р-н', 'район', 'обл', 'пос.', 'пос ', 'поселок', 'посёлок'];
$address;
foreach ($regArray as $reg) {
    $reg = preg_match_all('/' . $reg . '/i', $place->address);
    if ($reg) {
        $address = trim($place->address);
        break;
    } else {
        $address = trim($place->address) . ', ' . $place->business->city->name ;
    }
}
$total = count($place->cuisine);
$counter = 0;
?>
<h1 class="mdc-typography--headline5" style="margin: 0;"><?= $place->name ?></h1>
<h2 class="mdc-typography--body2"><i class="fa fa-map-marker" style="margin-left: 1px; margin-right: 8px"></i><?= $address ?></h2>

<!--СЧЁТЧИК ОТЗЫВОВ-->
<!--<span class="disqus-comment-count" data-disqus-url="<?php /*echo \yii\helpers\Url::canonical() */?>">First article</span>-->
<!--<a href="<?php /*echo \yii\helpers\Url::canonical() */?>#disqus_thread">Second article</a>-->

<?php if (isset($place->cuisine) && !empty($place->cuisine)) { ?>
    <h2 class="mdc-typography--body2">
        <?= Yii::t('frontend', 'Cuisine'); ?>:
        <?php foreach ($place->cuisine as $key => $cuisine) {
            $counter++;
            if ($counter == $total) {
                // делаем что-либо с последним элементом...
                echo $cuisine->name . '.';
            } else {
                // делаем что-либо с каждым элементом
                echo $cuisine->name . ', ';
            }
        } ?>
    </h2>
<? } ?>

<div class="time">
    <span data-toggle='modal' data-target='#opening_hours__modal' style="display: flex; align-items: baseline">
        <i class="fa fa-clock-o" aria-hidden="true" style="color: inherit; position: relative; margin-right: 8px"></i>
        <?= $place->checkOpeningHours() ?>
    </span>
</div>

<?php if ($place->promo_status) { ?>
    <div class="discount">
        <span class="discount--text">Если собираетесь посетить этот <?= mb_strtolower($place->placeType->name, 'utf-8') ?>, получите скидку.</span>
        <button data-toggle="modal"
                data-target="#discount--modal"
                class="discount--button">Получить скидку 10%</button>
    </div>
<?php } ?>

