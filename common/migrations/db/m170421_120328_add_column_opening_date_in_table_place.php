<?php

use yii\db\Migration;

class m170421_120328_add_column_opening_date_in_table_place extends Migration
{
    public function up()
    {
        $this->addColumn('{{%place}}', 'opening_date', $this->integer());
    }

    public function down()
    {
        echo "m170421_120328_add_column_opening_date_in_table_place cannot be reverted.\n";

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
