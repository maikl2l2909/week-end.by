<?php

use yii\db\Migration;

class m170526_064533_create_table_business_promo_photo extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        $this->createTable('{{%business_promo_photo}}', [
            'id' => $this->primaryKey(),
            'business_promo_id' => $this->integer()->notNull(),
            'path' => $this->string(1024)->notNull(),
            'base_url' => $this->string(),
            'type' => $this->string(),
            'size' => $this->integer(),
            'name' => $this->string(),
            'order' => $this->integer(),
            'created_at' => $this->integer(),
            'image_width' => $this->integer(4)->unsigned(),
            'image_height' => $this->integer(4)->unsigned(),

        ], $tableOptions);

        $this->createIndex('fk_business_promo_photo_business_promo_id', '{{%business_promo_photo}}', 'business_promo_id');
        $this->addForeignKey('fk_business_promo_photo_business_promo', '{{%business_promo_photo}}', 'business_promo_id', '{{%business_promo}}', 'id', 'cascade', 'cascade');

    }

    public function down()
    {
        echo "m170526_064533_create_table_business_promo_photo cannot be reverted.\n";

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
