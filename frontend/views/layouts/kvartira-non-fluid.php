<?php

use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use common\models\City;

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

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(42383329, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true
        });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/42383329" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->

    <div class="wrap">
        <div class="container">
            <?php
            NavBar::begin([
                'brandLabel' => Yii::$app->name,
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                    'class' => 'navbar navbar-fixed-top',
                ],
                'innerContainerOptions' => ['class' => 'container-fluid'],
            ]);
            ?>
            <?php
            $allCitiesModel = City::find()->where(['status' => '1'])->orderBy('name')->with('cityPhotos')->all();
            if(Yii::$app->request->get('citySlug')) {
                $currentCity = Yii::$app->request->get('citySlug');
            } else {
                $currentCity = 'minsk';
            }

            $currentPropertyType = Yii::$app->controller->id;
            if ($currentPropertyType == 'property') {
                $currentPropertyText = 'Vacation rentals';
            } elseif ($currentPropertyType == 'place') {
                $currentPropertyText = 'Restaurants';
            } elseif ($currentPropertyType = 'stomatology'){
                $currentPropertyText = 'Stomatology';
            } else {
                $currentPropertyText = $currentPropertyType;
            }

            $currentCityModel = City::find()->where(['slug' => $currentCity])->one();
            if(Yii::$app->controller->id != 'city' && Yii::$app->controller->action->id != 'index') {
                $menuItemsLeft = [
                    [
                        'label' => isset($currentCityModel->name) ? $currentCityModel->name : 'Выберите город…',
                        'items' => []
                    ],
                    [
                        'label' => '<i class="material-icons hidden-xs">keyboard_arrow_right</i>',
                        'linkOptions' => ['class' => 'no_padding'],
                    ],
                    [
                        'label' => Yii::t('frontend', $currentPropertyText),
                        'items' => [
                            ['label' => Yii::t('frontend', 'Vacation rentals'), 'url' => ['property/city', 'citySlug' => $currentCity]],
                            ['label' => Yii::t('frontend', 'Restaurants'), 'url' => ['place/city', 'citySlug' => $currentCity]],
                            [
                                'label' => Yii::t('frontend', 'Stomatology'),
                                'url' => ['stomatology/city', 'citySlug' => $currentCity],
                                'visible' => Yii::$app->user->can('manager')]
                        ]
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

            if(Yii::$app->controller->id != 'city') {
                foreach ($allCitiesModel as $city) {
                    $menuItemsLeft[0]['items'][] = ['label' => $city['name'], 'url' => [$currentPropertyType . '/city', 'citySlug' => $city['slug']]];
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

            $favorite = '';
            if (!\Yii::$app->mobileDetect->isMobile()) {
                $favorite = '<i class="material-icons" style="float: left">favorite_border</i>' . '<span style="float: left">'.Yii::t('frontend', 'Favorite').'</span>';
            }

            echo Nav::widget([
                'options' => ['class' => 'navbar-nav navbar-right'],
                'encodeLabels' => false,
                'items' => [
                    /*['label' => Yii::t('frontend', 'Home'), 'url' => ['/site/index']],
                    ['label' => Yii::t('frontend', 'About'), 'url' => ['/page/view', 'slug'=>'about']],
                    ['label' => Yii::t('frontend', 'Articles'), 'url' => ['/article/index']],
                    ['label' => Yii::t('frontend', 'Contact'), 'url' => ['/site/contact']],*/
                    ['label' => Yii::t('frontend', 'Signup'), 'url' => ['/user/sign-in/signup'], 'visible'=>Yii::$app->user->isGuest],
                    ['label' => Yii::t('frontend', 'Login'), 'url' => ['/user/sign-in/login'], 'visible'=>Yii::$app->user->isGuest],
                    [
                        'label' => Yii::$app->user->isGuest ? '' : Yii::$app->user->identity->getPublicIdentity(),
                        'visible'=>!Yii::$app->user->isGuest,
                        'items'=>[
                            [
                                'label'   => Yii::t('frontend', 'Place Management'),
                                'url'     => ['/account/place/index'],
                            ],
                            [
                                'label' => Yii::t('frontend', 'Property Management'),
                                'url' => ['/account/property/index']
                            ],
                            [
                                'label'   => Yii::t('frontend', 'Stomatology Management'),
                                'url'     => ['/account/stomatology/index'],
                                'visible' => Yii::$app->user->can('manager'),
                            ],
                            [
                                'label' => Yii::t('frontend', 'Settings'),
                                'url' => ['/user/default/index']
                            ],
                            [
                                'label' => Yii::t('frontend', 'Backend'),
                                'url' => Yii::getAlias('@backendUrl'),
                                'visible'=>Yii::$app->user->can('manager') || Yii::$app->user->can('seo')
                            ],
                            [
                                'label' => Yii::t('frontend', 'Logout'),
                                'url' => ['/user/sign-in/logout'],
                                'linkOptions' => ['data-method' => 'post']
                            ]
                        ]
                    ],
                    /* [
                        'label'=>Yii::t('frontend', 'Language'),
                        'items'=>array_map(function ($code) {
                            return [
                                'label' => Yii::$app->params['availableLocales'][$code],
                                'url' => ['/site/set-locale', 'locale'=>$code],
                                'active' => Yii::$app->language === $code
                            ];
                        }, array_keys(Yii::$app->params['availableLocales']))
                    ], */
                    ['label' => $favorite, 'url' => ['/favorite/index']],
                ]
            ]); ?>
            <?php NavBar::end(); ?>

            <?php echo $content ?>

        </div>
    </div>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <p style="font-size: 11px">ИП Кулич Григорий Викторович, УНП 290051091, 224013, г. Брест, ул. Папанина, д. 6, кв. 10. Зарегистрирован Администрацией Московского района г. Бреста 07.09.2000 года.</p>
                </div>
                <div class="col-md-2"><a href="mailto:info@weekend.by">info@weekend.by</a></div>
                <div class="col-md-2">
                    <?php if (Yii::$app->controller->id == 'place') { ?>
                        <p>
                            +375 (44) 730-21-20<br />
                            +375 (29) 808-20-25<br />
                            +375 (44) 777-00-12
                        </p>
                    <?php } else { ?>
                        <p>+375 (44) 749-66-76</p>
                    <?php } ?>
                </div>
                <div class="col-md-4">
                    <p style="font-size: 11px"><?php echo date('Y') ?> &copy; Kvartira.weekеnd.by. Часы работы: пн-пт, 9:00-18:00.<br>
                        <a href="<?= preg_replace('|/$|', '', env('KVARTIRA_URL')) ?>/page/publichnaja-oferta">Публичная оферта</a>
                        <a href="<?= preg_replace('|/$|', '', env('KVARTIRA_URL')) ?>/page/sposoby-oplaty">Способы оплаты</a>
                       <!-- <a href="<?/*= preg_replace('|/$|', '', env('KVARTIRA_URL')) */?>/page/contacts">Контакты</a>-->
                    </p>
                </div>
            </div>
    </footer>

<?php $this->endContent() ?>