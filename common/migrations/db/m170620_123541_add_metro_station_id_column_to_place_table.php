<?php

use yii\db\Migration;

/**
 * Handles adding metro_station_id to table `place`.
 */
class m170620_123541_add_metro_station_id_column_to_place_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place}}' , 'metro_station_id', $this->integer());

        $this->createIndex('idx_place_metro_station_id', '{{%place}}', 'metro_station_id');
        $this->addForeignKey('fk_place_metro_station', '{{%place}}', 'metro_station_id', '{{%metro_station}}', 'id', 'cascade', 'cascade');

    }



    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
