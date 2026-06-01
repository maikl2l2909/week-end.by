<?php

use yii\db\Migration;

class m170510_083332_create_table_city_photo extends Migration
{
    public function up()
    {
        $this->createTable('{{%city_photo}}', [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer()->notNull(),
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

        $this->createIndex('fk_city_photo_city', '{{%city_photo}}', 'city_id');
        $this->addForeignKey('fk_city_photo_city', '{{%city_photo}}', 'city_id', '{{%city}}', 'id', 'cascade', 'cascade');

    }

    public function down()
    {
        echo "m170510_083332_create_table_city_photo cannot be reverted.\n";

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
