<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%homestead}}`.
 */
class m200121_143132_add_clicked_at_column_to_homestead_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('homestead', 'clicked_at', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('homestead', 'clicked_at');
    }
}
