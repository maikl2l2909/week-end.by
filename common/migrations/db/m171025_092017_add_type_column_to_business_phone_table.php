<?php

use yii\db\Migration;

/**
 * Handles adding type to table `business_phone`.
 */
class m171025_092017_add_type_column_to_business_phone_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%business_phone}}', 'type', $this->integer()->defaultValue(null));
        $this->update('{{%business_phone}}', ['type' => 0]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%business_phone}}', 'type');
    }
}
