<?php

namespace console\controllers;

use Yii;

use yii\console\Controller;
use yii\helpers\Console;
use yii\db\Expression;

use common\models\Property;
use common\models\Place;
use common\models\Stomatology;

class DebugController extends Controller
{
    public function actionDebug()
    {
        $frontendUrl = 'http://weekend.by';
        // $urlManager = require Yii::getAlias('@frontend/config/_urlManager.php');
        
        $routes = [
            ['pattern' => '<citySlug>/kvartiry-na-sutki',        'route' => 'property/city'],
            ['pattern' => '<citySlug>/kvartiry-na-sutki/<slug>', 'route' => 'property/listing'],
            ['pattern' => '<citySlug>/restorany',                'route' => 'place/city'],
            ['pattern' => '<citySlug>/restorany/<slug>',         'route' => 'place/listing'],
            ['pattern' => '<citySlug>/stomatology',              'route' => 'stomatology/city'],
            ['pattern' => '<citySlug>/stomatology/<slug>',       'route' => 'stomatology/listing'],
            ['pattern' => '<citySlug>/',                         'route' => 'city/index'],
        ];
        
        // проверяем всё на Минске, т. к. здесь
        // заполнены все типы бизнесов.
        $randomCitySlug = [1 => 'minsk'];
        
        $randomPropertySlug = Property::find()->select(['slug', 'id'])->where(['status' => Property::STATUS_ACTIVE, 'city_id' => array_keys($randomCitySlug)])->limit(1)->orderBy( new Expression('RAND()') )->indexBy('id')->column();
        $randomPlaceSlug = Place::find()->select(['slug', 'id'])->where(['status' => Place::STATUS_ACTIVE, 'city_id' => array_keys($randomCitySlug)])->limit(1)->orderBy( new Expression('RAND()') )->indexBy('id')->column();
        $randomStomatologySlug = Stomatology::find()->select(['slug', 'id'])->where(['status' => Stomatology::STATUS_ACTIVE, 'city_id' => array_keys($randomCitySlug)])->limit(1)->orderBy( new Expression('RAND()') )->indexBy('id')->column();
        
        foreach ($routes as $route) {
            $route['pattern'] = str_replace('<citySlug>', reset($randomCitySlug), $route['pattern']);
            
            if ($route['route'] === 'property/listing') $route['pattern'] = str_replace('<slug>', reset($randomPropertySlug), $route['pattern']);
            if ($route['route'] === 'place/listing') $route['pattern'] = str_replace('<slug>', reset($randomPlaceSlug), $route['pattern']);
            if ($route['route'] === 'stomatology/listing') $route['pattern'] = str_replace('<slug>', reset($randomStomatologySlug), $route['pattern']);
            
            Console::output( $route['route'] . ': ' . $this->getHttpCode($frontendUrl . $route['patternt']) );
        }
    }
    
    public function getHttpCode($url)
    {
        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_NOBODY         => true
        ]);
        
        curl_exec($ch);
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        return $httpCode;
    }
}
