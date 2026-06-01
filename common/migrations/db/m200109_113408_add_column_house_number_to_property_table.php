<?php

use yii\db\Migration;

/**
 * Class m200109_113408_add_column_house_number_to_property_table
 */
class m200109_113408_add_column_house_number_to_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('property', 'house_number', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('property', 'house_number');
    }
}
