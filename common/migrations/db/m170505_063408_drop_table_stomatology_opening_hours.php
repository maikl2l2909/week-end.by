<?php

use yii\db\Migration;

class m170505_063408_drop_table_stomatology_opening_hours extends Migration
{
    public function up()
    {
        $this->dropTable('{{%stomatology_opening_hours}}');
    }

    public function down()
    {
        echo "m170505_063408_drop_table_stomatology_opening_hours cannot be reverted.\n";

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
