<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%statistics_yandex_direct_campaigns}}`.
 */
class m200219_124124_create_statistics_yandex_direct_campaigns_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%statistics_yandex_direct_campaigns}}', [
            'yandex_direct_campaigns_id' => $this->integer(),
            'date' => $this->date(),
            'clicks' => $this->integer(),
            'conversions' => $this->integer(),
            'cost' => $this->decimal(8,2),
        ]);

        $this->addPrimaryKey(
            'idx-yandex_direct_campaigns_id-date',
            'statistics_yandex_direct_campaigns',
            ['yandex_direct_campaigns_id', 'date']
        );

        $this->createIndex(
            'idx-yandex_direct_campaigns_id',
            'statistics_yandex_direct_campaigns',
            'yandex_direct_campaigns_id'
        );

        $this->addForeignKey(
            'fk-yandex_direct_campaigns_id',
            'statistics_yandex_direct_campaigns',
            'yandex_direct_campaigns_id',
            'yandex_direct_campaigns',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%statistics_yandex_direct_campaigns}}');
    }
}
