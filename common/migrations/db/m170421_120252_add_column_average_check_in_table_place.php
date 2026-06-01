<?php

use yii\db\Migration;

class m170421_120252_add_column_average_check_in_table_place extends Migration
{
    public function up()
    {
        $this->addColumn('{{%place}}', 'average_check', $this->float());
    }

    public function down()
    {
        echo "m170421_120252_add_column_average_check_in_table_place cannot be reverted.\n";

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
