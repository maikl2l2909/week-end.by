<?php

use yii\db\Migration;

class m170529_091732_create_table_metric_view extends Migration
{
    public function up()
    {
        $this->createTable('metric_view',[
            'id' => $this->primaryKey(),
            'business_id' => $this->integer(),
            'ip' => 'VARBINARY(255)',
            'created_at' => $this->integer(),
            'click_position' => $this->integer()
        ]);

        $this->createIndex('fk_metric_view_business', '{{%metric_view}}', 'business_id');
        $this->addForeignKey('fk_metric_view_business', '{{%metric_view}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170529_091732_create_tableMetricview cannot be reverted.\n";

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
