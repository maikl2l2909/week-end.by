<div class="card-content">
    <? if($stomatology->fix_phone) { ?>
        <div class="phone">
            <span class="phone_inner_wrap">
                <?= substr($stomatology->our_phone,-13,4)." ".substr($stomatology->our_phone,-9,2)." ".substr($stomatology->our_phone,-7,3)."-".substr($stomatology->our_phone,-4,2)."-".substr($stomatology->our_phone,-2); ?>
                <span class="phone_blur">... <a href="#" class="show_phones" data-id="<?= $stomatology->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">Показать</a></span>
            </span>
        </div>
    <? } else { ?>
        <? foreach ($businessPhone as $modelPhone) { ?>
            <div class="phone">
                <span class="phone_inner_wrap">
                    <? if (iconv_strlen($modelPhone->phone) == 4) { ?>
                        <?= $modelPhone->phone; ?>
                        <span class="phone_blur" style="right:-40px;">... <a href="#" class="show_phones" data-id="<?= $place->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">Показать</a></span>
                    <? } else { ?>
                        <?= substr($modelPhone->phone,-13,4)." ".substr($modelPhone->phone,-9,2)." ".substr($modelPhone->phone,-7,3)."-".substr($modelPhone->phone,-4,2)."-".substr($modelPhone->phone,-2); ?>
                        <span class="phone_blur">... <a href="#" class="show_phones" data-id="<?= $stomatology->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">Показать</a></span>
                <? } ?>
                </span>
            </div>
        <? } ?>
    <? }?>
    <?
    if (isset($stomatology->email) && $stomatology->email != "") { ?>
        <div class="email" style="<?= $stomatology->emailFontSize() ?>">
            <?= $stomatology->email; ?>
        </div>
    <? } ?>
    <hr class="delimiter" style="margin: 10px 0;">
    <div style="text-align: center" class="ya-share2" data-services="vkontakte,facebook,gplus,viber,telegram,whatsapp" data-counter></div>
</div>