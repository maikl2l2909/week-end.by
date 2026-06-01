<?php

use yii\db\Migration;

class m170530_071313_create_table_business_phone extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        $this->createTable('{{%business_phone}}', [
            'id' => $this->primaryKey(),
            'business_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),

        ], $tableOptions);

        $this->createIndex('fk_business_phone_business_id', '{{%business_phone}}', 'business_id');
        $this->addForeignKey('fk_business_phone_business', '{{%business_phone}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');

    }

    public function down()
    {
        echo "m170530_071313_create_table_business_phone cannot be reverted.\n";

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
