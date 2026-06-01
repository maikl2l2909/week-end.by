<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%exchange_rates_daily}}`.
 */
class m191127_072736_create_exchange_rates_daily_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%exchange_rates_daily}}', [
            'id' => $this->primaryKey(),
            'code' => $this->char(3)->notNull(),
            'name' => $this->string()->notNull(),
            'value' => $this->decimal(8, 4)->notNull()->defaultValue(0),
        ]);

        $this->batchInsert('{{%exchange_rates_daily}}', ['code', 'name'], [
            ['USD', 'Доллар'],
            ['RUB', 'Российский рубль'],
            ['UAH', 'Украинская гривна'],
            ['KZT', 'Казахстанский тенге'],
        ]);
    }

    public function down()
    {
        $this->dropTable('{{%exchange_rates_daily}}');
    }
}
