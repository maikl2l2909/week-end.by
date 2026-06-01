<?php

use yii\db\Migration;

class m180802_084102_create_yandex_metrika_conversions_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%yandex_metrika_conversions}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'city_id' => $this->integer()->notNull(),
            'conversion_rate' => $this->float()->defaultValue(0),
        ]);
        
        $this->createIndex('idx-yandex_metrika_conversions-city_id', '{{%yandex_metrika_conversions}}', 'city_id');
        $this->addForeignKey('fk-yandex_metrika_conversions-city_id', '{{%yandex_metrika_conversions}}', 'city_id', '{{%city}}', 'id');
    }
    
    public function down()
    {
        $this->dropTable('{{%yandex_metrika_conversions}}');
    }
}
