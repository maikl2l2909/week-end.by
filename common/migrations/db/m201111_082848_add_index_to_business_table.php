<?php

use yii\db\Migration;

/**
 * Class m201111_082848_add_index_to_business_table
 */
class m201111_082848_add_index_to_business_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'idx-business-status',
            'business',
            'status'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex(
            'idx-business-status',
            'business'
        );
    }
}
