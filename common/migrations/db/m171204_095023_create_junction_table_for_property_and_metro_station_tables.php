<?php

use yii\db\Migration;

/**
 * Handles the creation of table `property_metro_station`.
 * Has foreign keys to the tables:
 *
 * - `property`
 * - `metro_station`
 */
class m171204_095023_create_junction_table_for_property_and_metro_station_tables extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->createTable('property_metro_station', [
            'property_id' => $this->integer(),
            'metro_station_id' => $this->integer(),
            'PRIMARY KEY(property_id, metro_station_id)',
        ]);

        // creates index for column `property_id`
        $this->createIndex(
            'idx-property_metro_station-property_id',
            'property_metro_station',
            'property_id'
        );

        // add foreign key for table `property`
        $this->addForeignKey(
            'fk-property_metro_station-property_id',
            'property_metro_station',
            'property_id',
            'property',
            'id',
            'CASCADE'
        );

        // creates index for column `metro_station_id`
        $this->createIndex(
            'idx-property_metro_station-metro_station_id',
            'property_metro_station',
            'metro_station_id'
        );

        // add foreign key for table `metro_station`
        $this->addForeignKey(
            'fk-property_metro_station-metro_station_id',
            'property_metro_station',
            'metro_station_id',
            'metro_station',
            'id',
            'CASCADE'
        );
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        // drops foreign key for table `property`
        $this->dropForeignKey(
            'fk-property_metro_station-property_id',
            'property_metro_station'
        );

        // drops index for column `property_id`
        $this->dropIndex(
            'idx-property_metro_station-property_id',
            'property_metro_station'
        );

        // drops foreign key for table `metro_station`
        $this->dropForeignKey(
            'fk-property_metro_station-metro_station_id',
            'property_metro_station'
        );

        // drops index for column `metro_station_id`
        $this->dropIndex(
            'idx-property_metro_station-metro_station_id',
            'property_metro_station'
        );

        $this->dropTable('property_metro_station');
    }
}
