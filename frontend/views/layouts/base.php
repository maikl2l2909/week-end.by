<?php

use common\models\ExchangeRatesDaily;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use common\models\City;
use common\models\PlaceType;

/* @var $this \yii\web\View */
/* @var $content string */

$this->beginContent('@frontend/views/layouts/_clear.php');

 // @param bool $setCanonical true, try to create a canonical url and og url, action needs to have params
 // @param bool $checkDb try to get from DB params, true: try to get info from DB if it doesn't find save a new field
 // associated to current host + '/' + path, false: it just set the params give in the call. The db params has priority
 // over the call function params. It does a merge
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([/*'title' => \Yii::t('title','A good title for this page')*/], $setCanonical, $checkDb);

?>

<?php /*
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function (d, w, c) {
        (w[c] = w[c] || []).push(function() {
            try {
                w.yaCounter42383329 = new Ya.Metrika({
                    id:42383329,
                    clickmap:true,
                    trackLinks:true,
                    accurateTrackBounce:true,
                    webvisor:true
                });
            } catch(e) { }
        });

        var n = d.getElementsByTagName("script")[0],
            s = d.createElement("script"),
            f = function () { n.parentNode.insertBefore(s, n); };
        s.type = "text/javascript";
        s.async = true;
        s.src = "https://mc.yandex.ru/metrika/watch.js";

        if (w.opera == "[object Opera]") {
            d.addEventListener("DOMContentLoaded", f, false);
        } else { f(); }
    })(document, window, "yandex_metrika_callbacks");
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/42383329" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
 */ ?>

<div class="wrap">
    <?php NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-fixed-top',
        ],
        'innerContainerOptions' => ['class' => 'container-fluid']
    ]) ?>

    <?php
    $allCitiesModel = City::find()->where(['status' => '1'])->orderBy('name')->with('cityPhotos')->all();
    if (Yii::$app->request->get('citySlug')) {
        $currentCity = Yii::$app->request->get('citySlug');
    } else {
        $currentCity = 'minsk';
    }

    $currentPropertyType = Yii::$app->controller->id;
    if ($currentPropertyType == 'property') {
        $currentPropertyText = 'Vacation rentals';
    } elseif ($currentPropertyType == 'place') {
        $currentPropertyText = 'Cafes and Restaurants';
    } elseif ($currentPropertyType == 'stomatology') {
        $currentPropertyText = 'Stomatology';
    } elseif ($currentPropertyType == 'hall') {
        $currentPropertyText = 'Banquet Halls';
    } elseif ($currentPropertyType == 'homestead') {
        $currentPropertyText = 'Vacation Homes';
    } elseif ($currentPropertyType == 'long-term-rental') {
        $currentPropertyText = 'Long Term Rentals';
    } elseif ($currentPropertyType == 'hotel') {
        $currentPropertyText = 'Hotels';
    } else {
        $currentPropertyText = $currentPropertyType;
    }
    
    if (preg_match('~^([\w-]+)\/([\w-]+)(\/([\w-]+))?\/?$~', Yii::$app->request->getPathInfo(), $matches)) {
        /**
         *  businessType - тип бизнеса или подтип бизнеса
         *  может быть kvartiry-na-sutki, cafe, restorany и др.
         */
        $businessType = $matches[2];
        switch ($matches[2]) {
            case 'cafe':
                $currentPropertyText = 'Cafes';
                break;

            case 'banketnye-zaly':
                $currentPropertyText = 'Banquet Halls';
                break;
            // ...
        }
    }
    
    $currentCityModel = City::find()->where(['slug' => $currentCity])->one();
    if (Yii::$app->controller->id != 'city' && Yii::$app->controller->action->id != 'index') {
        $menuItemsLeft = [
            [
                'label' => isset($currentCityModel->name) ? $currentCityModel->name : 'Выберите город…',
                'items' => [],
                'dropDownOptions' => ['class' => 'mdc-list'],
            ],
            [
                'label' => '<i class="material-icons hidden-xs">keyboard_arrow_right</i>',
                'linkOptions' => ['class' => 'no_padding'],
            ],
            [
                'label' => Yii::t('frontend', $currentPropertyText),
                'items' => [
                    ['label' => Yii::t('frontend', 'Vacation rentals'), 'url' => ['property/city', 'citySlug' => $currentCity]],
                    ['label' => Yii::t('frontend', 'Cafes and Restaurants'), 'url' => ['place/city', 'citySlug' => $currentCity]],
                    [
                        'label' => Yii::t('frontend', 'Stomatology'),
                        'url' => ['stomatology/city', 'citySlug' => $currentCity],
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('frontend', 'Long Term Rentals'),
                        'url' => ['long-term-rental/city', 'citySlug' => $currentCity],
                    ],
                    [
                        'label' => Yii::t('frontend', 'Vacation Homes'),
                        'url' => ['homestead/city', 'citySlug' => $currentCity]
                    ],
                    [
                        'label' => Yii::t('frontend', 'Banquet Halls'),
                        'url' => ['hall/city', 'citySlug' => $currentCity],
                        'visible' => Yii::$app->user->can('manager'),
                    ],
                    [
                        'label' => Yii::t('frontend', 'Hotels'),
                        'url' => ['hotel/city', 'citySlug' => $currentCity],
                        'visible' => Yii::$app->user->can('manager'),
                    ]
                ],
                'dropDownOptions' => ['class' => 'mdc-list'],
            ]
        ];
    } else {
        $menuItemsLeft = [
            [
                'label' => isset($currentCityModel->name) ? $currentCityModel->name : 'Выберите город…',
                'items' => []
            ],
        ];
    }

    if (Yii::$app->controller->id != 'city') {
        /**
         *  если есть подтип бизнеса - то передаём его как параметр в createUrl
         */
        if($currentPropertyType === 'place') {
            foreach ($allCitiesModel as $city) {
                $menuItemsLeft[0]['items'][] = ['label' => $city['name'], 'url' => [$currentPropertyType . '/city', 'citySlug' => $city['slug']]];
            }
        } else {
            foreach ($allCitiesModel as $city) {
                $menuItemsLeft[0]['items'][] = ['label' => $city['name'], 'url' => [$currentPropertyType . '/city', 'citySlug' => $city['slug']]];
            }
        }
    } else {
        foreach ($allCitiesModel as $city) {
            $menuItemsLeft[0]['items'][] = ['label' => $city['name'], 'url' => ['city/index', 'citySlug' => $city['slug']]];
        }
    }

    if (Yii::$app->request->get('citySlug')) {
        echo Nav::widget([
            'encodeLabels' => false,
            'options' => ['class' => 'navbar-nav navbar-left'],
            'items' => $menuItemsLeft,
        ]);
    }

    $menuItemsRight = [];

    $categories = \common\models\CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->all();
    $categoryList = \yii\helpers\ArrayHelper::map($categories, 'id', 'category_id');

    /*
     * Закоментировано так как объявления вынесены в приложение account
     *
     * if (in_array('1', $categoryList)) {
        $menuItemsRight [] =  [
            'label' => Yii::t('frontend', 'Property Management'),
            'url' => ['/account/property/index']
        ];
    }
    if (in_array('2', $categoryList)) {
        $menuItemsRight [] =  [
            'label'   => Yii::t('frontend', 'Place Management'),
            'url'     => ['/account/place/index'],
        ];
    }
    if (in_array('3', $categoryList)) {
        $menuItemsRight [] =  [
            'label'   => Yii::t('frontend', 'Stomatology Management'),
            'url'     => ['/account/stomatology/index'],
            'visible' => Yii::$app->user->can('manager'),
        ];
    }
    if(in_array('4', $categoryList)) {
        $menuItemsRight [] =  [
            'label'   => Yii::t('frontend', 'Homestead Management'),
            'url'     => ['/account/homestead/index'],
            'visible' => Yii::$app->user->can('manager'),
        ];
    }*/

    $menuItemsRight [] =  [
        'label' => Yii::t('frontend', 'Ad Management'),
        'url' => Yii::$app->urlManagerAccount->createUrl(['/'])
        ];
    $menuItemsRight [] =  [
        'label' => Yii::t('frontend', 'Settings'),
        'url' => ['/user/default/index']
        ];
    $menuItemsRight [] = [
            'label' => Yii::t('frontend', 'Backend'),
            'url' => Yii::getAlias('@backendUrl'),
            'visible'=>Yii::$app->user->can('manager') || Yii::$app->user->can('seo')
        ];
    $menuItemsRight [] = [
            'label' => Yii::t('frontend', 'Logout'),
            'url' => ['/user/sign-in/logout'],
            'linkOptions' => ['data-method' => 'post']
        ];

    $favorite = '';
    if (\Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {
        $favorite = '<span style="float: left"><i class="material-icons" style="float: left">favorite_border</i>&nbsp;'
            . Yii::t('frontend', 'Favorite').'</span>';
    } else {
        $favorite = '<i class="material-icons" style="float: left">favorite_border</i>&nbsp;' . '<span style="float: left">'
            . Yii::t('frontend', 'Favorite').'</span>';
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav navbar-right'],
        'encodeLabels' => false,
        'items' => [
            ['label' => Yii::t('frontend', 'Signup'), 'url' => ['/user/sign-in/signup'], 'visible'=>Yii::$app->user->isGuest],
            ['label' => Yii::t('frontend', 'Login'), 'url' => ['/user/sign-in/login'], 'visible'=>Yii::$app->user->isGuest],
            [
                'label' => Yii::$app->user->isGuest ? '' : Yii::$app->user->identity->getPublicIdentity(),
                'visible'=>!Yii::$app->user->isGuest,
                'items'=> $menuItemsRight
            ],
            [
                'label' => $favorite,
                'url' => ['/favorite/index'],
                'linkOptions' => [
                    'style' => 'display:flex;',
                ],
            ],
            [
                'label' => '<button class="mdc-button mdc-button--unelevated" 
                    style="line-height: 0.875rem" 
                    onclick="ym(42383329,\'reachGoal\',\'FRONTEND_BUTTON_POST_AD\'); gtag(\'event\', \'buttonPostAd\', { \'event_category\': \'frontend\'})">
                    Подать объявление
                </button>',
                'url' => Yii::$app->user->isGuest ? ['/user/sign-in/login', 'flagCreate' => true] : Yii::$app->urlManagerAccount->createUrl(['/my-ads/create']),
                'linkOptions' => [
                    'style' => 'display: flex; align-items: center;',
                ],
            ]
        ]
    ]); ?>

    <?php NavBar::end(); ?>

    <?php echo $content ?>

</div>
<footer class="footer" style="padding-bottom: 20px">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <p style="font-size: 11px"><?php echo date('Y') ?> &copy; WEEKEND.BY<br>Часы работы: пн—пт, 9:00—18:00.</p>
                <p style="font-size: 11px">ООО «Уикенд Бай», УНП 291301716, ул. 8 марта 34В, г. Каменец, 225051. Зарегистровано Каменецким райисполкомом 23.02.2017 г.</p>
			</div>
            <div class="col-xs-5 col-sm-3"><a href="mailto:info@weekend.by">info@weekend.by</a>
                <?php if (Yii::$app->controller->id == 'place') { ?>
                    <p>+375 (44) 730-21-20<br>+375 (29) 808-20-25<br>+375 (44) 777-00-12</p>
                <?php } else { ?>
                    <p>+375 (44) 749-66-76</p>
                <?php } ?>
            </div>
            <div class="col-xs-5 col-sm-3">
                <ul>
                    <li><a href="http://weekend.by/page/publichnaja-oferta">Публичная оферта</a></li>
                    <li><a href="http://weekend.by/page/sposoby-oplaty">Способы оплаты</a></li>
                    <li><a href="http://weekend.by/page/contacts">Контакты</a></li>
                    <li><?= \yii\helpers\Html::a('Обратная связь', ['site/contact']) ?></li>
                </ul>
            </div>
            <div class="dropup dropup-footer">
                <button type="button" class="btn btn-default dropdown-toggle col-xs-12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?= Yii::t('frontend', 'Language', [], Yii::$app->language === 'en-US' ? 'ru-RU' : 'en-US') ?>
                    <span class="caret"></span>
                </button>
                <div class="dropdown-menu footer-dropdown">
                    <div><a class="dropdown-item" href="/locale/en-US">English (US)</a></div>
                    <div><a class="dropdown-item" href="/locale/ru-RU">Русский (РФ)</a></div>
                </div>
            </div>
            <?php if (isset($this->params['currencyTable'])) {
               $this->registerJs('
                $(".currency").click(function () {
                    document.cookie = "currency="+$(this).data("currency");
                    location.reload();
                }); '); ?>
            <div class="dropup dropup-footer">
                <button type="button" class="btn btn-default dropdown-toggle col-xs-12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?= isset($_COOKIE['currency']) && isset($this->params['currencyTable'][$_COOKIE['currency']]['currency_designation']) ?
                        $this->params['currencyTable'][$_COOKIE['currency']]['currency_designation'] :
                        "Белоруский рубль"; ?>
                    <span class="caret"></span>
                </button>
                <div class="dropdown-menu footer-dropdown">
                    <?php foreach($this->params['currencyTable'] as $currency)
                        echo '<div class="dropdown-item currency"
                            data-currency="' . $currency['code'] . '">' . $currency['currency_designation'] .
                            '</div>'; ?>
                </div>
            </div>
            <? } ?>
    </div>
</footer>

<?php $this->endContent()?>