<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%metro_station}}`.
 */
class m190830_065757_add_lat_lng_columns_to_metro_station_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metro_station', 'lat', $this->float());
        $this->addColumn('metro_station', 'lng', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('metro_station', 'lat');
        $this->dropColumn('metro_station', 'lng');
    }
}
