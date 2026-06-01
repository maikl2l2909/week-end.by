<?php

use yii\db\Migration;

class m170622_094652_drop_phone1_and_phone2_columns_from_place_and_property_and_stomatology_tables extends Migration
{
    public function up()
    {
        $this->dropColumn('{{%property}}', 'phone1');
        $this->dropColumn('{{%property}}', 'phone2');
        $this->dropColumn('{{%place}}', 'phone1');
        $this->dropColumn('{{%place}}', 'phone2');
        $this->dropColumn('{{%stomatology}}', 'phone1');
        $this->dropColumn('{{%stomatology}}', 'phone2');
    }

    public function down()
    {
        echo "m170622_094652_drop_phone1_and_phone2_columns_from_place_and_property_and_stomatology_tables cannot be reverted.\n";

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
