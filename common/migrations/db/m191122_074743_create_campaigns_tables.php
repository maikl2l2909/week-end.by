<?php

use yii\db\Migration;

/**
 * Class m191122_074743_create_campaigns_tables
 */
class m191122_074743_create_campaigns_tables extends Migration
{
    public function up()
    {
        $tableOptions = null;

        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        # /Google AdWords
        $this->createTable('{{%google_adwords_campaigns}}', [
            'id' => $this->primaryKey(),
            'campaign_id' => $this->bigInteger()->notNull(),
            'name' => $this->string()->notNull(),
            'city_id' => $this->integer()->defaultValue(null),
            'category_id' => $this->integer()->defaultValue(null),
        ], $tableOptions);

        $this->createIndex('idx-google_adwords_campaigns-city_id', '{{%google_adwords_campaigns}}', 'city_id');
        $this->addForeignKey('fk-google_adwords_campaigns-city_id', '{{%google_adwords_campaigns}}', 'city_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
        # ./Google AdWords

        # /Яндекс.Директ
        $this->createTable('{{%yandex_direct_campaigns}}', [
            'id' => $this->primaryKey(),
            'campaign_id' => $this->bigInteger()->notNull(),
            'name' => $this->string()->notNull(),
            'city_id' => $this->integer()->defaultValue(null),
            'category_id' => $this->integer()->defaultValue(null),
        ], $tableOptions);

        $this->createIndex('idx-yandex_direct_campaigns-city_id', '{{%yandex_direct_campaigns}}', 'city_id');
        $this->addForeignKey('fk-yandex_direct_campaigns-city_id', '{{%yandex_direct_campaigns}}', 'city_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
        # ./Яндекс.Директ
    }

    public function down()
    {
        $this->dropTable('{{%yandex_direct_campaigns}}');
        $this->dropTable('{{%google_adwords_campaigns}}');
    }
}
