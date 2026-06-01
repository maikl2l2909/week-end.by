<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%metric_property_view_month}}`.
 */
class m191216_120225_create_metric_view_month_table extends Migration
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

        $this->createTable('{{%metric_view_month}}', [
            'id' => $this->primaryKey(),
            'business_id' => $this->integer(),
            'date' => $this->date(),
            'views' => $this->integer(),
            'unique_users' => $this->integer(),
        ], $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%metric_view_month}}');
    }
}
