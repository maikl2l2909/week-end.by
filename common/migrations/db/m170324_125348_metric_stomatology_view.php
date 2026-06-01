<?php

use yii\db\Migration;

class m170324_125348_metric_stomatology_view extends Migration
{
    public function up()
    {
        $this->createTable('metric_stomatology_view', [
            'id' => $this->primaryKey(6)->unsigned(),
            'stomatology_id' => $this->integer(6),
            'ip' => 'VARBINARY(255)',
            'created_at' => $this->integer(11)->unsigned(),
            'click_position' => $this->integer(4)->unsigned()
        ]);
    }

    public function down()
    {
        echo "m170324_125140_metric_stomatology_view cannot be reverted.\n";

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

