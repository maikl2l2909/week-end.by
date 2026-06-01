<?php

use yii\db\Migration;

/**
 * Handles dropping columns from table `{{%long_term_rental}}`.
 */
class m200522_111439_drop_phone_number_column_from_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('long_term_rental', 'phone_number');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
