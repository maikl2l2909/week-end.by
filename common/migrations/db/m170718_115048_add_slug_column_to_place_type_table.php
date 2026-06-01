<?php

use yii\db\Migration;

/**
 * Handles adding slug to table `place_type`.
 */
class m170718_115048_add_slug_column_to_place_type_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place_type}}', 'slug', $this->string()->notNull());
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
