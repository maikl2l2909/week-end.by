<?php
return [
    'class'=>'yii\web\UrlManager',
    'enablePrettyUrl'=>true,
    'showScriptName'=>false,
    'normalizer' => [
        'class' => 'yii\web\UrlNormalizer',
        'action' => \yii\web\UrlNormalizer::ACTION_REDIRECT_PERMANENT,
    ], // убирает лишние слеши в запросе
    'rules'=> [
        // Для поддомена kvartiry.*
        ['pattern' => env('KVARTIRY_URL'), 'route' => 'kvartiry/index'],
        ['pattern' => preg_replace('|/$|', '', env('KVARTIRY_URL')) . '/page/publichnaja-oferta', 'route' => 'kvartiry/oferta'],
        ['pattern' => preg_replace('|/$|', '', env('KVARTIRY_URL')) . '/page/sposoby-oplaty', 'route' => 'kvartiry/oplata'],

        // Для поддомена kvartira.*
        ['pattern' => env('KVARTIRA_URL'), 'route' => 'kvartira/index'],
        ['pattern' => preg_replace('|/$|', '', env('KVARTIRA_URL')) . '/page/publichnaja-oferta', 'route' => 'kvartira/oferta'],
        ['pattern' => preg_replace('|/$|', '', env('KVARTIRA_URL')) . '/page/sposoby-oplaty', 'route' => 'kvartira/oplata'],

        // Sitemap
        ['pattern' => 'sitemap', 'route' => 'sitemap/default/index', 'suffix' => '.xml'],

        // Избранное
        ['pattern' => 'favorite', 'route' => 'favorite/index'],
        
        /** @see \frontend\controllers\PropertyPositionStatisticController */
        ['pattern' => 'property-position-statistic-update-clicks', 'route' => 'property-position-statistic/update-clicks'],
        
        /** @see \frontend\controllers\PlacePositionStatisticController */
        ['pattern' => 'place-position-statistic-update-clicks', 'route' => 'place-position-statistic/update-clicks'],
        
        // для записи показа номера телефона, любой тип бизнеса зиписывается через контроллер Property
        ['pattern' => 'property/phone', 'route' => 'property/phone'],

        ['class' => 'frontend\config\rules\CafeRestoranyRule'],

        ['class' => 'frontend\config\rules\FilterLinksUrlRule'],

        ['pattern' => '<citySlug>/kvartiry-na-sutki', 'route' => 'property/city'],
        ['pattern' => '<citySlug>/kvartiry-na-sutki/<slug>', 'route' => 'property/listing'],
        ['pattern' => '<citySlug>/kvartiry-na-sutki-na-karte', 'route' => 'property/city-map'],

        //['class' => 'frontend\config\rules\PlaceUrlRule'],
        // ['pattern' => '<citySlug>/restorany', 'route' => 'place/city'],
        ['pattern' => '<citySlug>/kafe-i-restorany', 'route' => 'place/city'],
        ['pattern' => '<citySlug>/kafe-i-restorany/<placeSlug>', 'route' => 'place/listing'],
        ['pattern' => '<citySlug>/kafe-i-restorany-na-karte', 'route' => 'place/city-map'],
        
        ['pattern' => 'account/stomatology/<action>', 'route' => 'account/stomatology/<action>'],
        ['pattern' => '<citySlug>/stomatology', 'route' => 'stomatology/city'],
        ['pattern' => '<citySlug>/stomatology/<slug>', 'route' => 'stomatology/listing'],

        // Усадьбы
        ['pattern' => 'account/homestead/<action>', 'route' => 'account/homestead/<action>'],
        ['pattern' => '<citySlug>/homestead', 'route' => 'homestead/city'],
        ['pattern' => '<citySlug>/homestead/<slug>', 'route' => 'homestead/listing'],

        ['pattern' => '<citySlug>/', 'route' => 'city/index'],
        ['pattern' => '<citySlug>/banketnye-zaly', 'route' => 'hall/city'],
        ['pattern' => '<citySlug>/banketnye-zaly/<hallSlug>', 'route' => 'hall/listing'],
        ['pattern' => 'place/confirm', 'route' => 'place/confirm'],

        //Квартиры на длительный срок
        ['pattern' => 'account/na-dlitelnyj-srok/<action>', 'route' => 'account/long-term-rental/<action>'],
        ['pattern' => '<citySlug>/arenda-kvartir-na-dlitelniy-srok', 'route' => 'long-term-rental/city'],
        ['pattern' => '<citySlug>/arenda-kvartir-na-dlitelniy-srok/<slug>', 'route' => 'long-term-rental/view'],
        ['pattern' => '<citySlug>/arenda-kvartir-na-dlitelniy-srok-na-karte', 'route' => 'long-term-rental/city-map'],

        // Change language
        ['pattern' => '/locale/<locale>', 'route' => 'site/set-locale'],

        // Pages
        ['pattern'=>'page/<slug>', 'route'=>'page/view'],

        // Articles
        ['pattern'=>'article/index', 'route'=>'article/index'],
        ['pattern'=>'article/attachment-download', 'route'=>'article/attachment-download'],
        ['pattern'=>'article/<slug>', 'route'=>'article/view'],

        // sms api
        ['pattern' => 'sms/send', 'route' => 'sms/send'],
        ['pattern' => 'sms/verify', 'route' => 'sms/verify'],
        ['pattern' => 'sms/discount', 'route' => 'sms/discount'],

        //hg notification
        ['pattern' => 'invoice-notification/hutkigrosh', 'route' => 'invoice-notification/hutkigrosh'],

        // complaint report api
        ['pattern' => 'complaint/create', 'route' => 'complaint/create'],
        
        // Api
        ['class' => 'yii\rest\UrlRule', 'controller' => 'api/v1/article', 'only' => ['index', 'view', 'options']],
        ['class' => 'yii\rest\UrlRule', 'controller' => 'api/v1/user', 'only' => ['index', 'view', 'options']]
    ]
];
