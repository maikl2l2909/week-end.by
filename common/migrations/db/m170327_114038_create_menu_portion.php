<?php

use yii\db\Migration;

class m170327_114038_create_menu_portion extends Migration
{
    public function up()
    {
        $this->createTable('{{%menu_portion}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull(),
            'menu_item_id' => $this->integer(10)->notNull(),
            'price' => $this->integer()->notNull(),
            'unit' => $this->string(20),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        $this->createIndex('fk_menu_portion_item', '{{%menu_portion}}', 'menu_item_id');
        $this->addForeignKey('fk_menu_portion_item', '{{%menu_portion}}', 'menu_item_id', '{{%menu_item}}', 'id', 'cascade', 'cascade');
    }

    // public function down()
    // {
    //     $this->dropForeignKey('fk_menu_portion_item', '{{%menu_portion}}');
    // 
    //     $this->dropTable('{{%menu_portion}}');
    // }
}
