<?php

use yii\db\Migration;

class m170503_062428_add_column_our_email_in_table_place extends Migration
{
    public function up()
    {
        $this->addColumn('{{%place}}', 'our_email', $this->boolean());
    }

    public function down()
    {
        echo "m170503_062428_add_column_our_email_in_table_place cannot be reverted.\n";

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
