<?php

use yii\db\Migration;

class m170417_061627_add_column_fix_phone_in_table_stomatology extends Migration
{
    public function up()
    {
        $this->addColumn('{{%stomatology}}', 'fix_phone', $this->boolean());
    }

    public function down()
    {
        echo "m170417_061627_add_column_fix_phone_in_table_stomatology cannot be reverted.\n";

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
