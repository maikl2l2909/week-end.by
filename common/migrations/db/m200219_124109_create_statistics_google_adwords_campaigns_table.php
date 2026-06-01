<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%statistics_google_adwords_campaigns}}`.
 */
class m200219_124109_create_statistics_google_adwords_campaigns_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%statistics_google_adwords_campaigns}}', [
            'google_adwords_campaigns_id' => $this->integer(),
            'date' => $this->date(),
            'clicks' => $this->integer(),
            'conversions' => $this->integer(),
            'cost' => $this->decimal(8,2),
        ]);

        $this->addPrimaryKey(
            'idx-google_adwords_campaigns_id-date',
            'statistics_google_adwords_campaigns',
            ['google_adwords_campaigns_id', 'date']
        );

        $this->createIndex(
            'idx-google_adwords_campaigns_id',
            'statistics_google_adwords_campaigns',
            'google_adwords_campaigns_id'
        );

        $this->addForeignKey(
            'fk-google_adwords_campaigns_id',
            'statistics_google_adwords_campaigns',
            'google_adwords_campaigns_id',
            'google_adwords_campaigns',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%statistics_google_adwords_campaigns}}');
    }
}
