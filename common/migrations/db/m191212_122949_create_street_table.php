<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%street}}`.
 */
class m191212_122949_create_street_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%street}}', [
            'id' => $this->primaryKey(),
            'city_id' =>  $this->integer(11),
            'name' => $this->string()->notNull(),
            'status' => $this->smallInteger()->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        $this->createIndex(
            'idx-street-city_id',
            'street',
            'city_id'
        );

        $this->addForeignKey(
            'fk-street-city_id',
            'street',
            'city_id',
            'city',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-street-city_id',
            'street'
        );

        $this->dropTable('{{%street}}');
    }
}
