<?php

use yii\db\Migration;

class m170418_102747_create_table_place_cuisine extends Migration
{
    public function up()
    {
        $this->createTable('{{%place_cuisine%}}', [
            'place_id' => $this->integer(),
            'cuisine_id' => $this->integer(),
            'PRIMARY KEY(place_id, cuisine_id)',
        ]);

        $this->createIndex('idx-place_cuisine_place_id', '{{%place_cuisine%}}', 'place_id');

        $this->addForeignKey('fk-place_cuisine_place_id', '{{%place_cuisine%}}', 'place_id', 'place', 'id', 'CASCADE');

        $this->createIndex('idx-place_cuisine_cuisine_id', '{{%place_cuisine%}}', 'cuisine_id');

        $this->addForeignKey('fk-place_cuisine_cuisine_id', '{{%place_cuisine%}}', 'cuisine_id', 'cuisine', 'id', 'CASCADE');
    }

    public function down()
    {
        echo "m170418_102747_create_table_place_cuisine cannot be reverted.\n";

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
