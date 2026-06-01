<?php

use yii\db\Migration;

class m170406_124946_create_table_business extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%business}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'business_object_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('fk_business_category', '{{%business}}', 'category_id');
        $this->addForeignKey('fk_business_category', '{{%business}}', 'category_id', '{{%category}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170406_124946_create_table_business cannot be reverted.\n";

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
