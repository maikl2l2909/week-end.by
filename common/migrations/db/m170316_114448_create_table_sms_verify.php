<?php

use yii\db\Migration;

class m170316_114448_create_table_sms_verify extends Migration
{
    public function up()
    {
        $this->createTable('sms_verify', [
            'id'         => $this->primaryKey(),
            'number'     => $this->string()->notNull(),
            'code'       => $this->integer(3)->notNull(),
            'ip'         => $this->string()->notNull(),
            'status'     => $this->integer(1)->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);
    }

    // public function down()
    // {
    //     $this->dropTable('sms_verify');
    // }
}
