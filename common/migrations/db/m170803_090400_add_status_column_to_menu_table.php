<?php

use yii\db\Migration;

/**
 * Handles adding status to table `menu`.
 */
class m170803_090400_add_status_column_to_menu_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%menu_item}}','status',$this->boolean()->defaultValue(1));
        $this->addColumn('{{%menu_section}}','status',$this->boolean()->defaultValue(1));
        $this->addColumn('{{%menu}}','status',$this->boolean()->defaultValue(1));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
