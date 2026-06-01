<?php

use yii\db\Migration;

/**
 * Class m200626_060926_rename_column_to_city
 */
class m200626_060926_rename_column_to_city extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('city', 'order', 'order_sort');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       return true;
    }
}
