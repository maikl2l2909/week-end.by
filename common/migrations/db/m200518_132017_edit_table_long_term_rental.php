<?php

use yii\db\Migration;

/**
 * Class m200518_132017_edit_table_long_term_rental
 */
class m200518_132017_edit_table_long_term_rental extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('long_term_rental_city_id_fk','{{%long_term_rental}}');

        $this->dropColumn('{{%long_term_rental}}', 'city_id');
        $this->dropColumn('{{%long_term_rental}}', 'client_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%long_term_rental}}', 'city_id', $this->integer());
        $this->addColumn('{{%long_term_rental}}', 'client_id', $this->integer());

        $this->addForeignKey('long_term_rental_city_id_fk',
            '{{%long_term_rental}}', 'city_id',
            '{{%city}}', 'id',
            'cascade', 'cascade'
        );
    }
}
