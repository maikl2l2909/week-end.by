<?php

use yii\db\Migration;

class m170321_084924_metric_property_phone_click extends Migration
{
    public function up()
    {
        $this->createTable('{{%metric_property_phone_click}}', [
            'id' => $this->primaryKey(),
            'property_id' => $this->integer()->notNull(),
            'ip' => 'VARBINARY(255)',
            'created_at' => $this->integer()
        ]);

        $this->createIndex('fk_phone_click_property', '{{%metric_property_phone_click}}', 'property_id');
        $this->addForeignKey('fk_phone_click_property', '{{%metric_property_phone_click}}', 'property_id', '{{%property}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170321_084924_metric_property_phone_click cannot be reverted.\n";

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
