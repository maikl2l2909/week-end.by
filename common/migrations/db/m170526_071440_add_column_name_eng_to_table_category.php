<?php

use yii\db\Migration;

class m170526_071440_add_column_name_eng_to_table_category extends Migration
{
    public function up()
    {
        $this->addColumn('{{%category}}', 'name_eng', $this->string());
    }

    public function down()
    {
        echo "m170526_071440_add_column_name_eng_to_table_category cannot be reverted.\n";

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
