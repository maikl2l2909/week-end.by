<?php

use yii\db\Migration;

class m171026_074724_add_order_column_to_business_promo_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%business_promo}}', 'order', $this->integer()->defaultValue(null));
    }

    public function down()
    {
        $this->dropColumn('{{%business_promo}}', 'order');
    }
}
