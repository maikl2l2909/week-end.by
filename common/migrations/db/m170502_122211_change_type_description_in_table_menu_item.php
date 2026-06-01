<?php

use yii\db\Migration;

class m170502_122211_change_type_description_in_table_menu_item extends Migration
{
    public function up()
    {
        $this->alterColumn('menu_item','description', $this->text());
    }

    public function down()
    {
        echo "m170502_122211_change_type_description_in_table_menu_item cannot be reverted.\n";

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
