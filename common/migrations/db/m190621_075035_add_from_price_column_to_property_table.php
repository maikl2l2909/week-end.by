<?php

use yii\db\Migration;

/**
 * Handles adding from_price to table `{{%property}}`.
 */
class m190621_075035_add_from_price_column_to_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('property', 'from_price', $this->boolean());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('property', 'from_price');
    }
}
