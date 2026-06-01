<?php
/* @var $this yii\web\View */
/* @var $cityDistrictsAndNeighbourhoods */
/* @var $city common\models\city */
/* @var $searchModel frontend\models\search\PropertySearch;  */
/* @var $properties common\models\property */
/* @var $pagination $dataProvider->pagination */

use common\models\googlemapstemp\Marker;//Используем временный файл
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\InfoWindow;
use dosamigos\google\maps\overlays\Icon;
use dosamigos\google\maps\Size;
use dosamigos\google\maps\Event;

$this->title = Yii::t('frontend', 'Vacation rentals');
$this->registerMetaTag([
     'name' => 'robots',
     'content' => 'noindex, nofollow'
]);

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);

// Если не задан в SEO-модуле
$this->title = 'Квартиры посуточно - снять квартиру на сутки без посредников, недорого | Уикенд.бай';
$defaultDescription = 'Аренда квартир посуточно. Без посредников, прямые контактные данные хозяев. Здесь вы можете легко снять квартиру на сутки.';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], $checkDb);
?>
<div class="row">
    <div class="visible-xs">
        <div class="tab-1 col-xs-6 tab-active">
            <span>Список</span>
        </div>
        <div class="tab-2 col-xs-6">
            <span>Карта</span>
        </div>

    </div>
</div>
<div class="row">
    <div class="listings col-sm-7">
        <h1>Квартиры на сутки</h1>

        <div class="row">
            <?php foreach ($properties as $property) {
                $linkHref = preg_replace('|/$|', '', env('FRONTEND_URL')) . '/' . $property->business->city->slug . '/kvartiry-na-sutki/' . $property->slug; ?>
                <div class="listing col-md-6 col-xlg-4">
                    <div class="thumbnail">
                        <?php if (isset($property->business->photos[0]['path'])) { ?>
                            <?= \yii\helpers\Html::a('', $linkHref) ?>
                            <img src="<?= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $property->business->photos[0]['path'],
                                'w' => 537,
                                'h' => 302,
                                'fit' => 'crop'
                            ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                        <?php } else { ?>
                            <?= \yii\helpers\Html::a('', $linkHref) ?>
                            <img src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                        <?php } ?>
                        <div class="caption">
                            <div class="h2 address"><?= $property->address ?><span class="paragraph-end"></span></div>
                            <div class="rooms">
                                <?php echo 'Комнат: ' . $property->rooms . ' · Спальных мест: ' . $property->guests ?>
                            </div>
                            <span class="price"><?= Yii::$app->formatter->asCurrency($property->price) ?></span>
                        </div>
                        <div class="card-footer">
                            <span class="btn">
                                <?= \yii\helpers\Html::a('Подробнее', ['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug]) ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="city-map col-sm-5">
        <?php

        $cityCoord = new LatLng(['lat' => $properties[0]->business->city->lat, 'lng' => $properties[0]->business->city->lng ]);
        $zIndex = 0;
        $map = new Map([
            'center' => $cityCoord,
            'zoom' => 11,
        ]);

        /**
         * @var array coordinates Временное хранилище координат для проверки дублей
         */
        $coordinates = [
            'lat' => [],
            'lng' => [],
        ];

        /**
         * Смещает координату ширину на $offset
         *
         * @param float $lat
         * @param float $offset
         */
        $fixLat = function ($lat, $offset = 0.000200) use (&$coordinates, &$fixLat)
        {
            return $coordinates['lat'][] = array_search($lat, $coordinates['lat']) ? $fixLat($lat + $offset) : $lat;
        };

        /**
         * Смещает координату долготы на $offset
         *
         * @param float $lng
         * @param float offset
         */
        $fixLng = function ($lng, $offset = 0.000200) use (&$coordinates, &$fixLng)
        {
            return $coordinates['lng'][] = array_search($lng, $coordinates['lng']) ? $fixLng($lng + $offset) : $lng;
        };

        // Создаём маркеры.
        foreach ($properties as $property) {
            $linkHref = preg_replace('|/$|', '', env('FRONTEND_URL')) . '/' . $property->business->city->slug . '/kvartiry-na-sutki/' . $property->slug;
            $link_HTML = '';
            $coord = new LatLng(['lat' => $fixLat($property->lat), 'lng' => $fixLng($property->lng)]);
            $iconSize = new Size(['width' => '70', 'height' => '45']);
            $icon = new Icon([
                'scaledSize' => $iconSize,
                'url' => '/img/point.png'
            ]);
            $marker = new Marker([
                'position' => $coord,
                'title' => $property->address,
                'label' => $property->price . ' P',
                'icon' => $icon,
                'zIndex' => ++$zIndex
            ]);

            if (isset($property->business->photos[0]['path'])) {
                $mapBalloonImgLink = Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $property->business->photos[0]['path'],
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop'
                ], true);
                $link_HTML .= '<div class="map_balloon_img"><img src="'. $mapBalloonImgLink .'" alt="'. $property->address .'"></div>';
            }
            $link_HTML .= '<div class="h2 map_balloon_address">' . $property->address . '<span class="paragraph-end"></span></div>';
            $link_HTML .= '<div class="map_balloon_rooms">Комнат: ' . $property->rooms . ' · Спальных мест: ' . $property->guests . '</div>';
            $link_HTML .= '<div class="map_balloon_price"><b>' . Yii::$app->formatter->asCurrency($property->price) . '</b></div>';
            $marker->attachInfoWindow(
                new InfoWindow([
                    'content' => '<div class="box-infowindow">' . \yii\helpers\Html::a($link_HTML, $linkHref, ['class' => 'map_balloon_link']) . '</div>'
                ])
            );
            $map->addOverlay($marker);
        }
        // Проценты задаются именно так
        $map->width = 100 . '%';
        $map->height = 100 . '%';
        $map->options['scrollwheel'] = false;

        $event_JS = "
            gmap0infoWindow.close();
        ";
        $event = new Event(["trigger"=>"click", "js"=>$event_JS]);
        $map->addEvent($event);
        echo $map->display();

        ?>
    </div>
</div>

<!-- Pagination -->
<div class='row pagination-hide'>
    <div class='col-sm-7' style="text-align: center;">
        <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?>
    </div>
</div>
