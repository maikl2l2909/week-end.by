<?php

use yii\db\Migration;

class m170418_094412_del_column_place_id_in_table_cuisine extends Migration
{
    public function up()
    {
        $this->dropForeignKey('fk_cuisine_place', '{{%cuisine}}');
        $this->dropIndex('fk_cuisine_place', '{{%cuisine}}');
        $this->dropColumn('{{%cuisine}}', 'place_id');
    }

    public function down()
    {
        echo "m170418_094412_del_column_place_id_in_table_cuisine cannot be reverted.\n";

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
