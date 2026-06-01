<?php

use yii\db\Migration;

class m170719_122208_add_place_type_id_to_filter_links_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%filter_links}}', 'business_type_id', $this->integer()->defaultValue(null));
    }
}
