<?php

use yii\db\Migration;

/**
 * Class m200427_083815_update_long_term_rental_table
 */
class m200427_083815_update_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%long_term_rental}}', 'city_district_id', $this->integer()->notNull()->unsigned());

        $this->dropForeignKey('long_term_rental_metro_station_id_fk', '{{%long_term_rental}}');
        $this->dropColumn('{{%long_term_rental}}', 'metro_station_id');

        $this->alterColumn('{{%long_term_rental}}', 'updated_by', $this->integer()->null());

        $this->addForeignKey('fk_long_term_rental_city_district',
            '{{%long_term_rental}}', 'city_district_id',
            '{{%city_district}}', 'id',
            'cascade', 'cascade'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_long_term_rental_city_district', '{{%long_term_rental}}');

        $this->addColumn('{{%long_term_rental}}', 'metro_station_id', $this->integer());
        $this->addForeignKey('long_term_rental_metro_station_id_fk',
            '{{%long_term_rental}}', 'metro_station_id',
            '{{%metro_station}}', 'id',
            'cascade', 'cascade'
        );

        $this->alterColumn('{{%long_term_rental}}', 'city_district_id', $this->integer()->notNull());
    }
}
