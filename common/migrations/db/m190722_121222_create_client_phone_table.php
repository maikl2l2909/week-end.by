<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%client_phone}}`.
 */
class m190722_121222_create_client_phone_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%client_phone}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'phone' => $this->string(),
            'type' => $this->integer(),
            'comment' => $this->string(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer()
        ], $tableOptions);

        $this->createIndex('idx-client_phone_client_id', '{{%client_phone}}', 'client_id');
        $this->addForeignKey('fk_client_phone_client_id', '{{%client_phone}}', 'client_id', '{{%client}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%client_phone}}');
    }
}
