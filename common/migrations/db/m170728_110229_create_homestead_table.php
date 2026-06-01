<?php

use yii\db\Migration;

/**
 * Handles the creation of table `homestead`.
 */
class m170728_110229_create_homestead_table extends Migration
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

        $this->createTable('homestead', [
            'id'              => $this->primaryKey(),
            'position'        => $this->integer(6),
            'business_id'     => $this->integer(),
            'slug'            => $this->string()->notNull(),
            'name'            => $this->string()->notNull(),
            'address'         => $this->string()->notNull(),
            'description'     => $this->text(),
            'email'           => $this->string(50),
            'guests'          => $this->integer()->notNull(),
            'price_per_guest' => $this->integer(),
            'price_per_house' => $this->integer(),
            'lat'             => 'FLOAT(10,6)',
            'lng'             => 'FLOAT(10,6)',
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),

        ], $tableOptions);

        $this->createIndex('fk_homestead_business_id', '{{%homestead}}', 'business_id');
        $this->addForeignKey('fk_homestead_business', '{{%homestead}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');

    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('homestead');
    }
}
