<?php

use yii\db\Migration;

class m170526_061649_create_table_business_promo extends Migration
{
    public function up()
    {
        $tableOptions = null;

        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%business_promo}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'business_object_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'text' => $this->text(),
            'status' => $this->boolean()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx_business_promo_category_id', '{{%business_promo}}', 'category_id');
        $this->addForeignKey('fk_business_promo_category', '{{%business_promo}}', 'category_id', '{{%category}}', 'id', 'cascade', 'cascade');

    }

    public function down()
    {
        echo "m170526_061649_create_table_business_promo cannot be reverted.\n";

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
