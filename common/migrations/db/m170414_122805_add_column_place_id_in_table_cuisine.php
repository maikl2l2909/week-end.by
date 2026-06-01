<?php

use yii\db\Migration;

class m170414_122805_add_column_place_id_in_table_cuisine extends Migration
{
    public function up()
    {
        $this->addColumn('{{%cuisine%}}', 'place_id', $this->integer()->notNull());

        $this->createIndex('fk_cuisine_place', '{{%cuisine}}', 'place_id');
        $this->addForeignKey('fk_cuisine_place', '{{%cuisine}}', 'place_id', '{{%place}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170414_122805_add_column_place_id_in_table_cuisine cannot be reverted.\n";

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
