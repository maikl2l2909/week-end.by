<?php

use yii\db\Migration;

class m170421_120357_add_column_childrens_play_area_in_table_place extends Migration
{
    public function up()
    {
        $this->addColumn('{{%place}}', 'childrens_play_area', $this->boolean()->defaultValue(0));
    }

    public function down()
    {
        echo "m170421_120357_add_column_childrens_play_area_in_table_place cannot be reverted.\n";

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
