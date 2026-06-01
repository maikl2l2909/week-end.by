<?php

use yii\db\Migration;

class m170403_133201_create_filter_group_table extends Migration
{
    public function up()
    {
        $this->createTable('filter_group', [
            'id'         => $this->primaryKey(),
            'name'       => $this->string()->notNull(),
            'status'     => $this->integer(1)->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);
    }
    
    // public function down()
    // {
    //     $this->dropTable('filter_group');
    // }
}
