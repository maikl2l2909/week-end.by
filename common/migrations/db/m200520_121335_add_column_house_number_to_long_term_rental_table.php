<?php

use yii\db\Migration;

/**
 * Class m200520_121335_add_column_house_number_to_long_term_rental_table
 */
class m200520_121335_add_column_house_number_to_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%long_term_rental}}', 'house_number', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%long_term_rental}}', 'house_number', $this->integer());
    }
}
