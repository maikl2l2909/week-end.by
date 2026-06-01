<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 04.07.2018
 * Time: 14:56
 */

namespace common\models;

use yii\db\ActiveRecord;
use Yii;

class UniversalBusinessCategory extends ActiveRecord
{
    public static $category_name;

    public  $city_id,
            $business_phone,
            $position_price,
            $position_next_price,
            $client_id,
            $client_name,
            $client_email,
            $path_photo,
            $positionsCost,
            $status;


    public function rules()
    {
        return [
            [['id', 'city_id', 'status', 'position', 'position_price', 'position_next_price', 'client_id', 'positionsCost'], 'integer'],
            [['address', 'client_name', 'client_email', 'business_phone', 'path_photo'], 'string'],
        ];
    }


    public static function tableName()
    {
        return self::$category_name;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }
}