<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%long_term_rental}}`.
 */
class m200525_082404_add_floor_and_floors_number_columns_to_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('long_term_rental', 'floor', 'integer');
        $this->addColumn('long_term_rental', 'floors_number', 'integer');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('long_term_rental', 'floor');
        $this->dropColumn('long_term_rental', 'floors_number');
    }
}
