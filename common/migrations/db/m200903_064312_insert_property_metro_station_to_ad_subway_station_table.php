<?php

use yii\db\Migration;

/**
 * Class m200903_064312_insert_property_metro_station_to_ad_subway_station_table
 */
class m200903_064312_insert_property_metro_station_to_ad_subway_station_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("
            INSERT INTO `ad_subway_station` (ad_id, subway_station_id)
            SELECT `business`.`id` as `business_id`, `property_metro_station`.metro_station_id
            FROM `property_metro_station`
            LEFT JOIN `business` ON `business`.`business_object_id` = `property_id` AND `business`.`category_id` = 1
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200903_064312_insert_property_metro_station_to_ad_subway_station_table cannot be reverted.\n";

        return false;
    }
}
