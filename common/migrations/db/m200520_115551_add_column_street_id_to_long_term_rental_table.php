<?php

use yii\db\Migration;

/**
 * Class m200520_115551_add_column_street_id_to_long_term_rental_table
 */
class m200520_115551_add_column_street_id_to_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%long_term_rental}}', 'street_id', $this->integer());
        $this->addForeignKey('fk-long_term_rental-street_id',
            '{{%long_term_rental}}', 'street_id',
            '{{%street}}', 'id',
            'SET NULL', 'cascade'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-long_term_rental-street_id','{{%long_term_rental}}');
        $this->dropColumn('{{%long_term_rental}}', 'street_id');
    }
}
