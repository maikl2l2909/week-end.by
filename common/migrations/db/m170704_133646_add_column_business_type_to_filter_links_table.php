<?php

use yii\db\Migration;

class m170704_133646_add_column_business_type_to_filter_links_table extends Migration
{
    public function up()
    {
        $this->addColumn(
            '{{%filter_links}}',
            'category_id',
            $this->integer()->notNull()
        );
    }

    public function down()
    {
        return true;
    }
}
