<?php

use yii\db\Migration;

/**
 * Class m200619_124929_add_geo_ip_to_metric_phone_click_table
 */
class m200619_124929_add_geo_ip_to_metric_phone_click_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metric_phone_click', 'geo_ip', $this->json()->defaultValue(null));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropColumn('metric_phone_click', 'geo_ip');
    }
}
