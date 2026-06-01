<?php

use yii\db\Migration;

/**
 * Handles adding label to table `amenities`.
 */
class m170720_115217_add_label_column_to_amenities_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%amenities}}','label',$this->string()->notNull());
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
