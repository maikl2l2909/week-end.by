<?php

use yii\db\Migration;

/**
 * Handles the creation of table `business_position`.
 */
class m180626_132547_create_business_position_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('business_position', [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'subcategory_id' => $this->integer(),
            'business_id' => $this->integer(),
            'type' => $this->integer(),
            'price' => $this->decimal(8,2),
            'next_price' => $this->decimal(8,2)->defaultValue(null),
            'unique' => $this->boolean()->notNull(),
            'count_free_adverts' => $this->integer()->defaultValue(null),
        ], $tableOptions);

        $this->createIndex('idx-business_position-city', '{{%business_position}}', 'city_id');
        $this->addForeignKey('fk-business_position-city_id', '{{%business_position}}', 'city_id', '{{%city}}', 'id');

        $this->createIndex('idx-business_position-category', '{{%business_position}}', 'category_id');
        $this->addForeignKey('fk-business_position-category_id', '{{%business_position}}', 'category_id', '{{%category}}', 'id');

        $this->createIndex('idx-business_position-busines', '{{%business_position}}', 'business_id');
        $this->addForeignKey('fk-business_position-business_id', '{{%business_position}}', 'business_id', '{{%business}}', 'id');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('business_position');
    }
}
