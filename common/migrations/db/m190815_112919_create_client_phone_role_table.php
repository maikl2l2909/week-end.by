<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%client_phone_role}}`.
 */
class m190815_112919_create_client_phone_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%client_phone_role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(),
        ]);

        // индекс и ключ на client_phone
        $this->createIndex(
            'idx-client_phone-client_phone_role_id',
            'client_phone',
            'client_phone_role_id'
        );

        $this->addForeignKey(
            'fk-client_phone-client_phone_role_id',
            'client_phone',
            'client_phone_role_id',
            'client_phone_role',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%client_phone_role}}');
    }
}
