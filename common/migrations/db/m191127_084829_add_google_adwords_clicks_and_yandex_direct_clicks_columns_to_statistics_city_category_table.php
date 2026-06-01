<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%statistics_city_category}}`.
 */
class m191127_084829_add_google_adwords_clicks_and_yandex_direct_clicks_columns_to_statistics_city_category_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%statistics_city_category}}', 'google_adwords_clicks', $this->integer()->defaultValue(0));
        $this->addColumn('{{%statistics_city_category}}', 'yandex_direct_clicks', $this->integer()->defaultValue(0));
    }

    public function down()
    {
        $this->dropColumn('{{%statistics_city_category}}', 'google_adwords_clicks');
        $this->dropColumn('{{%statistics_city_category}}', 'yandex_direct_clicks');
    }
}
