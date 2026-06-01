<?php

use yii\db\Migration;

class m170210_114510_metric_place_view extends Migration
{
    public function up()
    {
        $this->createTable('metric_place_view', [
            'id' => $this->primaryKey(6)->unsigned(),
            'place_id' => $this->integer(6)->unsigned(),
            'ip' => 'VARBINARY(255)',
            'created_at' => $this->integer(11)->unsigned(),
            'click_position' => $this->integer(4)->unsigned()
        ]);
    }

    public function down()
    {
        echo "m170210_114510_metric_place_view cannot be reverted.\n";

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
