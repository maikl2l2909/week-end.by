<div class="card-content">
    <? if(!empty($homestead->price_per_house)) { ?>
        <div class="price"><?= Yii::$app->formatter->asCurrency($homestead->price_per_house) ?><span>/сутки<span></div>
    <? } ?>
    <? if(!empty($homestead->price_per_guest)) { ?>
        <div class="price"><?= Yii::$app->formatter->asCurrency($homestead->price_per_guest) ?><span>/за человека<span></div>
    <? } ?>
    <hr class="delimiter">
        <? foreach ($businessPhone as $modelPhone) { ?>
            <div class="phone">
                <span class="phone_inner_wrap">
                    <? if (iconv_strlen($modelPhone->phone) == 4) { ?>
                        <?= $modelPhone->phone; ?>
                        <span class="phone_blur phone_blur_position">
                            <a href="#"
                               class="show_phones"
                               data-id="<?= $place->business_id ;?>"
                               data-hiden-btn="true"
                               onclick="gtag('event', 'vacation_homes_show_phones', { 'event_category': 'contact_view'});
                                        yaCounter42383329.reachGoal('click_show_phone');"
                            >..Показать</a>
                        </span>
                    <? } else { ?>
                        <?= substr($modelPhone->phone,-13,4) . " " .
                            substr($modelPhone->phone,-9,2) . " " .
                            substr($modelPhone->phone,-7,3) . "-" .
                            substr($modelPhone->phone,-4,2) . "-" .
                            substr($modelPhone->phone,-2);
                        ?>
                        <span class="phone_blur">
                            <a href="#"
                               class="show_phones"
                               data-hiden-btn="true"
                               data-id="<?= $homestead->business_id ;?>"
                               onclick="gtag('event', 'vacation_homes_show_phones', { 'event_category': 'contact_view'});
                                        yaCounter42383329.reachGoal('click_show_phone');"
                            >... Показать</a>
                        </span>
                    <? } ?>
                </span>
            </div>
        <? } ?>

    <?
    if (!empty($homestead->email)) { ?>
        <div class="email" style="<?= $homestead->emailFontSize() ?>">
            <?= $homestead->email; ?>
        </div>
    <? }
    if (!empty($homestead->bussiness->clients->id)) { ?>
        <div class="owner">
            <?= $homestead->bussiness->clients->id ?>
        </div>
    <? } ?>
    <hr class="delimiter" style="margin: 10px 0;">
    <div style="text-align: center; margin-bottom: 5px;"><?= Yii::t('frontend', 'Share'); ?></div>
    <div style="text-align: center" class="ya-share2" data-services="vkontakte,facebook,gplus,viber,telegram,whatsapp" data-counter></div>

</div>
