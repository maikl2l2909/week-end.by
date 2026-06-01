<?php

namespace frontend\config\rules;

use yii\web\UrlRuleInterface;
use yii\base\BaseObject;
use yii\db\Query;

class FilterLinksUrlRule extends BaseObject implements UrlRuleInterface
{
    public $replaceables = [
        'property' => 'kvartiry-na-sutki',
        'place' => 'kafe-i-restorany',
    ];
    
    public function getOriginalNames()
    {
        return array_keys($this->replaceables);
    }
    
    public function getReplaceableNames()
    {
        return array_values($this->replaceables);
    }
    
    public function createUrl($manager, $route, $params)
    {
        if ('filter-links/index' === $route) {
            return implode('/', [
                'citySlug' => $params['citySlug'],
                'categorySlug' => str_replace(
                    $this->getOriginalNames(),
                    $this->getReplaceableNames(),
                    $params['categorySlug']
                ),
                'alias' => $params['alias'],
            ]);
        }
        
        if (
            isset(
                $params['citySlug'],
                $params['categorySlug'],
                $params['alias'] 
            )
        ) {
            $url = implode('/', [
                $params['citySlug'],
                $params['categorySlug'],
                $params['alias']
            ]);
            
            unset(
                $params['citySlug'],
                $params['categorySlug'],
                $params['alias']
            );
            
            if ( ! empty($params) ) {
                return $url . '?' . http_build_query($params);
            }
            
            return $url;
        }
        
        return false;
    }

    public function parseRequest($manager, $request)
    {
        $url = $request->getPathInfo();
        
        if (preg_match('~^([\w-]+)\/([\w-]+)\/([\w-]+)$~', $url, $matches)) {
            array_shift($matches);
            
            list($citySlug, $categorySlug, $alias) = $matches;
            
            $exists = (new Query)
                ->from('filter_links')
                ->where(['alias' => $alias])
                ->exists();
            
            if ($exists) {
                return [
                    'filter-links/index', [
                        'citySlug' => $citySlug,
                        'categorySlug' => str_replace(
                            $this->getReplaceableNames(),
                            $this->getOriginalNames(),
                            $categorySlug
                        ),
                        'alias' => $alias,
                    ]
                ];
            }
        }
        
        return false;
    }
}
