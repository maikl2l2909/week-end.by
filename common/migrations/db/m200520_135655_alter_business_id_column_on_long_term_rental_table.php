<?php

use yii\db\Migration;

/**
 * Class m200520_135655_alter_business_id_column_on_long_term_rental_table
 */
class m200520_135655_alter_business_id_column_on_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('long_term_rental', 'business_id', $this->integer()->defaultValue(null));

        $this->dropForeignKey('long_term_rental_business_id_fk', 'long_term_rental');

        $this->addForeignKey(
            'fk-long_term_rental-business_id',
            'long_term_rental',
            'business_id',
            'business',
            'id',
            'cascade',
            'cascade'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
