<?php

use yii\db\Migration;

/**
 * Class m200520_144657_alter_house_number_column_on_long_term_rental_table
 */
class m200520_144657_alter_house_number_column_on_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('long_term_rental', 'house_number', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
