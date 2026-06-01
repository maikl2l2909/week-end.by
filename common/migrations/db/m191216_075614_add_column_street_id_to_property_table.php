<?php

use yii\db\Migration;

/**
 * Class m191216_075614_add_column_street_id_to_property_table
 */
class m191216_075614_add_column_street_id_to_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('property', 'street_id', $this->integer()
        );

        $this->addForeignKey(
            'property_ibfk_1',
            'property',
            'street_id',
            'street',
            'id',
            'SET NULL',
            'SET NULL'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'property_ibfk_1',
            'property'
        );

        $this->dropColumn('property', 'street_id');
    }

}
