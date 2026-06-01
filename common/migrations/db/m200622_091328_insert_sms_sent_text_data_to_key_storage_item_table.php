<?php

use yii\db\Migration;

/**
 * Class m200622_091328_insert_sms_sent_text_data_to_key_storage_item_table
 */
class m200622_091328_insert_sms_sent_text_data_to_key_storage_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('key_storage_item', [
            'key' => 'sms_sent_text_data',
            'value' => 'Здесь могла быть ваша реклама',
            'comment' => 'Текст для отправки смс при просмотре телефона объявления',
            'created_at' => (new DateTime())->getTimestamp(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('key_storage_item', ['key' => 'sms_sent_text_data']);
    }
}
