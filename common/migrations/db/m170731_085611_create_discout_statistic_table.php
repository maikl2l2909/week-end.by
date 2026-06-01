<?php

use yii\db\Migration;

class m170731_085611_create_discout_statistic_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%discout_statistic}}', [
            'id' => $this->primaryKey(),
            'phone_number' => $this->string()->notNull(),
            'discount_rate' => $this->integer()->notNull(),
            'sms_send_date' => $this->integer()->notNull(),
            'expiration_date' => $this->integer()->notNull(),
        ]);
    }
    
    public function safeDown()
    {
        $this->dropTable('{{%discout_statistic}}');
    }
}
