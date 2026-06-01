<?php

use yii\db\Migration;

class m170406_124252_create_table_category extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull(),
        ], $tableOptions);

        $this->insert('{{%category}}', ['name' => 'Квартиры']);
        $this->insert('{{%category}}', ['name' => 'Рестораны']);
        $this->insert('{{%category}}', ['name' => 'Стоматологии']);
    }

    public function down()
    {
        echo "m170406_124252_create_table_category cannot be reverted.\n";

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
