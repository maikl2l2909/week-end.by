<?php

use yii\db\Migration;

class m170622_095009_add_our_phone_column_to_property_and_place_and_stomatology_tables extends Migration
{
    public function up()
    {
        $this->addColumn('{{%property}}', 'our_phone', $this->string(20));
        $this->addColumn('{{%place}}', 'our_phone', $this->string(20));
        $this->addColumn('{{%stomatology}}', 'our_phone', $this->string(20));
    }

    public function down()
    {
        echo "m170622_095009_add_our_phone_column_to_property_and_place_and_stomatology_tables cannot be reverted.\n";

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
