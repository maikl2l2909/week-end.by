<?php

use yii\db\Migration;

class m170530_073855_create_table_metric_phone_click extends Migration
{
    public function up()
    {
        $this->createTable('metric_phone_click',[
            'id' => $this->primaryKey(),
            'business_id' => $this->integer(),
            'ip' => 'VARBINARY(255)',
            'created_at' => $this->integer()
        ]);

        $this->createIndex('fk_metric_phone_click_business', '{{%metric_phone_click}}', 'business_id');
        $this->addForeignKey('fk_metric_phone_click_business', '{{%metric_phone_click}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170530_073855_create_table_metric_phone_click cannot be reverted.\n";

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
