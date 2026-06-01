<?php

use yii\db\Migration;

/**
 * Class m200527_060235_drop_columns_created_at_update_at_created_by_updated_by_in_property_place_homested_hotel_tables
 */
class m200527_060235_drop_columns_created_at_update_at_created_by_updated_by_in_property_place_homested_hotel_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('place', 'created_at');
        $this->dropColumn('place', 'updated_at');
        $this->dropColumn('place', 'created_by');
        $this->dropColumn('place', 'updated_by');

        $this->dropColumn('property', 'created_at');
        $this->dropColumn('property', 'updated_at');
        $this->dropColumn('property', 'created_by');
        $this->dropColumn('property', 'updated_by');
        $this->dropColumn('property', 'clicked_at');

        $this->dropColumn('stomatology', 'created_at');
        $this->dropColumn('stomatology', 'updated_at');
        $this->dropColumn('stomatology', 'created_by');
        $this->dropColumn('stomatology', 'updated_by');
        $this->dropColumn('stomatology', 'clicked_at');

        $this->dropColumn('hotel', 'created_at');
        $this->dropColumn('hotel', 'updated_at');
        $this->dropColumn('hotel', 'created_by');
        $this->dropColumn('hotel', 'updated_by');

        $this->dropColumn('homestead', 'created_at');
        $this->dropColumn('homestead', 'updated_at');
        $this->dropColumn('homestead', 'created_by');
        $this->dropColumn('homestead', 'updated_by');
        $this->dropColumn('homestead', 'clicked_at');

        $this->dropColumn('long_term_rental', 'created_at');
        $this->dropColumn('long_term_rental', 'updated_at');
        $this->dropColumn('long_term_rental', 'created_by');
        $this->dropColumn('long_term_rental', 'updated_by');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200527_060235_drop_columns_created_at_update_at_created_by_updated_by_in_property_place_homested_hotel_tables cannot be reverted.\n";

        return false;
    }
}
