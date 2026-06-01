<?php

use yii\db\Migration;

class m170328_141449_menu_item_price_type_to_float extends Migration
{
    public function up()
    {
        $this->alterColumn('menu_item', 'price', 'FLOAT');
        $this->alterColumn('menu_portion', 'price', 'FLOAT');

    }

    public function down()
    {
        echo "m170328_141449_menu_item_price_type_to_float cannot be reverted.\n";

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
