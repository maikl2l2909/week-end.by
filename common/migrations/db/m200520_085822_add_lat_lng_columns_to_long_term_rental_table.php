<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%long_term_rental}}`.
 */
class m200520_085822_add_lat_lng_columns_to_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('long_term_rental', 'lat', 'FLOAT(10,6)');
        $this->addColumn('long_term_rental', 'lng', 'FLOAT(10,6)');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('long_term_rental', 'lat');
        $this->dropColumn('long_term_rental', 'lng');
    }
}
