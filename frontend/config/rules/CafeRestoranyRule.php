<?php


namespace frontend\config\rules;

use common\models\Place;
use yii\base\BaseObject;
use yii\web\UrlRuleInterface;

class CafeRestoranyRule extends BaseObject implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $params = explode('/', $request->pathInfo);

        $match = array_intersect($params, ['cafe', 'restorany']);
        reset($match);
        $matchKey = key($match);

        if ($match && count($params) > 2) {
            $params[$matchKey] = 'kafe-i-restorany';
            \Yii::$app->response->redirect(['/' . implode('/', $params) . ($request->queryParams ? ('?' . http_build_query($request->queryParams)) : '')], 301);
            \Yii::$app->end();
        } elseif ($match && count($params) == 2) {
            return ['place/city', ['citySlug' => $params[0], 'place_type_id' => array_shift($match) == 'cafe' ? Place::TYPE_CAFE : Place::TYPE_RESTORANY]];
        }

        return false;
    }

    public function createUrl($manager, $route, $params)
    {
        return false;
    }
}
