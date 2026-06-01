<?php


namespace frontend\config\rules;

use yii\base\BaseObject;
use yii\web\UrlRuleInterface;

use common\models\PlaceType;

class PlaceUrlRule extends BaseObject implements UrlRuleInterface
{
    /**
     * todo
     * ключи параметров оформлены в camelCase
     * при создании урлов в проекте приходится так же их и передавать URL::to([$route, 'citySlug' => $v]) вместо Url::to([$route, 'city_slug' => $v])
     * Все другие ссылки принимают параметры с "_"
     *
    */
    public $placeTypeList;
    
    public function __construct()
    {
        $this->placeTypeList = PlaceType::getList();
        
        parent::__construct();
    }
    
    public function createUrl($manager, $route, $params)
    {
        if ('place/city' === $route) {
            $url = implode('/', [
                $params['citySlug'],
                str_replace(
                    array_keys($this->placeTypeList),
                    $this->placeTypeList,
                    $params['placeTypeId']
                ),
            ]);
            
            // удалим базовые параметры маршрута, которые идут в основу URL
            unset($params['citySlug'], $params['placeTypeId']);
            
            if ( ! empty($params) ) {
                return $url . '?' . http_build_query($params);
            }
            
            return $url;
        }

        if ('place/listing' === $route) {
            return implode('/', [
                $params['citySlug'],
                str_replace(
                    array_keys($this->placeTypeList),
                    $this->placeTypeList,
                    $params['placeTypeId']
                ),
                $params['placeSlug'],
            ]);
        }
        
        return false;
    }

    public function parseRequest($manager, $request)
    {
        if (
            preg_match(
                // <citySlug>/<placeTypeId>
                '~^([\w-]+)\/(' . implode('|', $this->placeTypeList) . ')$~',
                $request->getPathInfo(),
                $matches
            )
        ) {
            return [
                'place/city', [
                    'citySlug'  => $matches[1],
                    'placeTypeId' => str_replace(
                        $this->placeTypeList,
                        array_keys($this->placeTypeList),
                        $matches[2]
                    ),
                ]
            ];
        }
        
        if (
            preg_match(
                // <citySlug>/<placeTypeId>/<placeSlug>
                '~^([\w-]+)\/(' . implode('|', $this->placeTypeList) . ')\/([\w-]+)$~',
                $request->getPathInfo(),
                $matches
            )
        ) {
            return [
                'place/listing', [
                    'citySlug'  => $matches[1],
                    'placeTypeId' => str_replace(
                        $this->placeTypeList,
                        array_keys($this->placeTypeList),
                        $matches[2]
                    ),
                    'placeSlug' => $matches[3],
                ]
            ];
        }
        
        return false;
    }
}
