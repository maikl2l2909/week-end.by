<?php

use yii\db\Migration;

/**
 * Handles adding delivery to table `place`.
 */
class m170629_112151_add_delivery_column_to_place_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place}}','delivery',$this->boolean()->defaultValue(0));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
