<?php
/* @var $property \common\models\Property */
/* @var $businessPhone \common\models\BusinessPhone[] */
/* @var $this \yii\web\View */

use yii\helpers\Html;

$this->registerCssFile('/css/ownerInfo.css'); ?>

<div class="card-content">
    <div class="price mdc-typography mdc-typography--headline5">
        <?= $property->from_price ? 'от ' : '' ?>
        <?= Yii::$app->formatter->asCurrency($property->price) ?>
        <span> / сутки<span>
    </div>
    <hr class="delimiter">
    <?php if ($property->fix_phone) { ?> // Что за, блядь, `fix_phone`? Стационарный телефон? Фиксированный телефон?
        <div class="phone">
            <span class="phone_inner_wrap">
                <?= substr($property->our_phone,-13,4) . " " .
                    substr($property->our_phone,-9,2) . " " .
                    substr($property->our_phone,-7,3) . "-" .
                    substr($property->our_phone,-4,2) . "-" .
                    substr($property->our_phone,-2); ?>
                <span class="phone_blur">
                    <a href="#"
                       class="show_phones"
                       data-id="<?= $property->business_id ;?>"
                       onclick="gtag('event', 'property_show_phones', { 'event_category': 'contact_view'});
                                yaCounter42383329.reachGoal('click_show_phone');"
                    >... Показать номер</a>
                </span>
            </span>
        </div>
    <?php } else { ?>
        <?php foreach ($businessPhone as $modelPhone) { ?>
            <div class="phone">
                <span class="phone_inner_wrap">
                    <?php if (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) { ?>
                        <?php if (iconv_strlen($modelPhone->phone) == 4) { ?>
                            <?= Html::a($modelPhone->phone, "tel:" . $modelPhone->phone); ?>
                            <span class="phone_blur phone_blur_position">
                                <a href="#"
                                   class="show_phones"
                                   data-id="<?= $property->business_id ;?>"
                                   onclick="gtag('event', 'property_show_phones', { 'event_category': 'contact_view'});
                                            yaCounter42383329.reachGoal('click_show_phone');"
                                >..Показать номер</a>
                            </span>
                        <?php } else {
                            $phone = substr($modelPhone->phone,-13,4) . " " .
                                substr($modelPhone->phone,-9,2) . " " .
                                substr($modelPhone->phone,-7,3) . "-" .
                                substr($modelPhone->phone,-4,2) . "-" .
                                substr($modelPhone->phone,-2);

                            echo Html::a($phone, "tel:" . $modelPhone->phone); ?>
                            <span class="phone_blur">
                                <a href="#"
                                   class="show_phones"
                                   data-id="<?= $property->business_id ;?>"
                                   onclick="gtag('event', 'property_show_phones', { 'event_category': 'contact_view'});
                                            yaCounter42383329.reachGoal('click_show_phone');"
                                >... Показать номер</a>
                            </span>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if (iconv_strlen($modelPhone->phone) == 4) { ?>
                            <?= $modelPhone->phone; ?>
                            <span class="phone_blur phone_blur_position">
                                <a href="#"
                                   class="show_phones"
                                   data-id="<?= $property->business_id ;?>"
                                   onclick="gtag('event', 'property_show_phones', { 'event_category': 'contact_view'});
                                            yaCounter42383329.reachGoal('click_show_phone');"
                                >..Показать номер</a>
                            </span>
                        <?php } else { ?>
                            <?= substr($modelPhone->phone,-13,4) . " " .
                                substr($modelPhone->phone,-9,2) . " " .
                                substr($modelPhone->phone,-7,3) . "-" .
                                substr($modelPhone->phone,-4,2) . "-" .
                                substr($modelPhone->phone,-2); ?>
                            <span class="phone_blur">
                                <a href="#"
                                   class="show_phones"
                                   data-id="<?= $property->business_id ;?>"
                                   onclick="gtag('event', 'property_show_phones', { 'event_category': 'contact_view'});
                                            yaCounter42383329.reachGoal('click_show_phone');"
                                >... Показать номер</a>
                            </span>
                        <?php } ?>
                    <?php } ?>
                </span>
            </div>
        <?php } ?>
    <?php } ?>

    <?php if($businessViberPhone || $businessWhatsAppPhone) { ?>
        <div class="media_phone">
            <?php if ($businessViberPhone) { ?>
                <a class="mdc-button mdc-button--unelevated viber" href="viber://chat?number=<?= $businessViberPhone->phone; ?>">
                    <img src="/img/viber.png" alt="">
                    Написать в viber
                </a>
            <?php }
            if ($businessWhatsAppPhone) { ?>
                <a class="mdc-button mdc-button--unelevated whatsapp" href="https://api.whatsapp.com/send?phone=<?= substr($businessViberPhone->phone,1); ?>">
                    <img src="/img/whatsapp.png" alt="">
                    Написать в whatsapp
                </a>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if (isset($property->email) && $property->email != "") {
        ?>
        <div class="email" style="<?= $property->emailFontSize() ?>">
            <?= $property->email; ?>
        </div>
    <?php } ?>

    <?php if (isset($property->owner_name) && $property->owner_name != "") { ?>
        <div class="owner" style="display: flex">
            <style>
                .default-avatar {
                    display: inline-flex;
                    background-color: rgba(0,0,0,.16);
                    color: #fff;
                    margin-left: 0;
                    margin-right: 16px;
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    -ms-flex-negative: 0;
                    flex-shrink: 0;
                    -ms-flex-align: center;
                    align-items: center;
                    -ms-flex-pack: center;
                    justify-content: center;
                }
            </style>
            <i class="material-icons default-avatar">person</i>
            <div class="mdc-typography mdc-typography--subtitle1">
                <div style="text-align:left;"><?= $property->owner_name ?></div>
                <div style="font-size: 12px;font-weight: normal;color: #929292;line-height: 10px;"><?= $userCreatedYear ?></div>
            </div>
        </div>
    <? } ?>
    <hr class="delimiter" style="margin: 10px 0;">
    <div style="text-align: center; margin-bottom: 5px;"><?= Yii::t('frontend', 'Share'); ?></div>
    <div style="text-align: center" class="ya-share2" data-services="vkontakte,facebook,gplus,viber,telegram,whatsapp" data-counter></div>
    
    <?php // Complaint link ?>
    <div class="text-center" style="margin-top: 10px;">
        <span data-toggle="modal" data-target="#complaints-modal" style="cursor: pointer;">
            <i class="far fa-flag"></i>
            <?= Yii::t('common', 'Report this listing'); ?>
        </span>
    </div>
    <?php // end ?>

</div>
