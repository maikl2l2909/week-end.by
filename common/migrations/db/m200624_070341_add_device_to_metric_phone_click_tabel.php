<?php

use yii\db\Migration;

/**
 * Class m200624_070341_add_device_to_metric_phone_click_tabel
 */
class m200624_070341_add_device_to_metric_phone_click_tabel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metric_phone_click', 'device', $this->integer(4)->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('metric_phone_click','device');
    }
}
