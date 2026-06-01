<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%metric_phone_click}}`.
 */
class m200421_074753_add_sorting_points_column_to_metric_phone_click_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metric_phone_click', 'sorting_points', $this->integer()->defaultValue(0)->comment('баллы для сортировки'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('metric_phone_click', 'sorting_points');
    }
}
