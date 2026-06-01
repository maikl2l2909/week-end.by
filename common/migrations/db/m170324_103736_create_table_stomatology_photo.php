<?php

use yii\db\Migration;

class m170324_103736_create_table_stomatology_photo extends Migration
{
    public function up()
    {
        $this->createTable('{{%stomatology_photo}}', [
            'id' => $this->primaryKey(),
            'stomatology_id' => $this->integer()->notNull(),
            'path' => $this->string(1024)->notNull(),
            'base_url' => $this->string(),
            'type' => $this->string(),
            'size' => $this->integer(),
            'name' => $this->string(),
            'order' => $this->integer(),
            'created_at' => $this->integer(),
            'image_width' => $this->integer(4)->unsigned(),
            'image_height' => $this->integer(4)->unsigned(),

        ]);

        $this->createIndex('fk_stomatology_photo_stomatology', '{{%stomatology_photo}}', 'stomatology_id');
        $this->addForeignKey('fk_stomatology_photo_stomatology', '{{%stomatology_photo}}', 'stomatology_id', '{{%stomatology}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170324_102858_create_table_stomatology_photo cannot be reverted.\n";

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
