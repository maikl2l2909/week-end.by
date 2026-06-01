<?php

use yii\db\Migration;

class m170505_063423_drop_table_stomatology_photo extends Migration
{
    public function up()
    {
        $this->dropTable('{{%stomatology_photo}}');
    }

    public function down()
    {
        echo "m170505_063423_drop_table_stomatology_photo cannot be reverted.\n";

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
