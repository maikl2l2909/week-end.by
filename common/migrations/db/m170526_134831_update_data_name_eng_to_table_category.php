<?php

use yii\db\Migration;

class m170526_134831_update_data_name_eng_to_table_category extends Migration
{
    public function up()
    {
        $this->update('category',['name_eng' => 'property'], 'id = 1');
        $this->update('category',['name_eng' => 'place'], 'id = 2');
        $this->update('category',['name_eng' => 'stomatology'], 'id = 3');
    }

    public function down()
    {
        echo "m170526_134831_update_data_name_eng_to_table_category cannot be reverted.\n";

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
