<?php

use yii\db\Migration;

class m170321_133841_property_add_hourly_rent extends Migration
{
    public function up()
    {
        $this->addColumn('property', 'hourly_rent', $this->boolean());
    }

    public function down()
    {
        echo "m170321_133841_property_add_hourly_rent cannot be reverted.\n";

        return false;
    }

    /*
    // Use safeUp/safeDown to run migration code within a transaction
    public function safeUp()
    {
    }

    public function safeDown()
    {
    }
    */
}
