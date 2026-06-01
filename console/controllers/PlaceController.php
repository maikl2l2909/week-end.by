<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 04.12.2019
 * Time: 10:49
 */

namespace console\controllers;

use common\models\Place;
use yii\console\Controller;

class PlaceController extends Controller
{
    public function actionUnsetOurEmail()
    {
        Place::updateAll(['our_email' => STATUS_INACTIVE], ['our_email' => STATUS_ACTIVE]);
        Place::updateAll(['email' => null], ['like', 'email', 'info@weekend.by']);
    }
}