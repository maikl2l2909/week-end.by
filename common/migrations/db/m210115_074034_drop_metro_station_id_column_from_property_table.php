<?php

use yii\db\Migration;

/**
 * Handles dropping columns from table `{{%property}}`.
 */
class m210115_074034_drop_metro_station_id_column_from_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk_metro_station', 'property');
        $this->dropIndex('fk_metro_station_id', 'property');
        $this->dropIndex('fk_property_metro_station', 'property');

        $this->dropColumn('property', 'metro_station_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
