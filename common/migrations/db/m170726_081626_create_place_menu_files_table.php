<?php

use yii\db\Migration;

class m170726_081626_create_place_menu_files_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%place_menu_files}}', [
            'id'           => $this->primaryKey(),
            'place_id'     => $this->integer()->notNull(),
            'path'         => $this->string(1024)->notNull(),
            'base_url'     => $this->string(),
            'type'         => $this->string(),
            'size'         => $this->integer(),
            'name'         => $this->string(),
            'order'        => $this->integer(),
        ]);
        
        $this->createIndex('idx-place_menu_files-place_id', '{{%place_menu_files}}', 'place_id');
        $this->addForeignKey('fk-place_menu_files-place_id', '{{%place_menu_files}}', 'place_id', '{{%place}}', 'id', 'CASCADE', 'CASCADE');
    }
    
    public function down()
    {
        $this->dropTable('{{%place_menu_files}}');
    }
}
