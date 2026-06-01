<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%client_phone}}`.
 */
class m190815_110934_add_role_column_to_client_phone_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('client_phone','client_phone_role_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('client_phone','client_phone_role_id');
    }
}
