<?php

use yii\db\Migration;

class m170704_140446_add_column_category_id_to_filter_group_table extends Migration
{
    public function up()
    {
        $this->addColumn(
            '{{%filter_group}}',
            'category_id',
            $this->integer()->notNull()
        );
    }

    public function down()
    {
        return true;
    }
}
