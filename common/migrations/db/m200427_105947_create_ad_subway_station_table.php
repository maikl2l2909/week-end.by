<?php

use common\models\Business;
use yii\db\Migration;

/**
 * Handles the creation of table `{{%ad_subway_station}}`.
 */
class m200427_105947_create_ad_subway_station_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%ad_subway_station}}', [
            'ad_id' => $this->integer(),
            'subway_station_id' => $this->integer(),
        ]);

        $this->addPrimaryKey('pk-ad_subway_station-ad_id-subway_station_id', '{{%ad_subway_station}}', ['ad_id', 'subway_station_id']);

        $this->addForeignKey('fk-ad_subway_station-ad_id',
            '{{%ad_subway_station}}',
            'ad_id',
            '{{%business}}',
            'id',
            'cascade',
            'cascade'
        );

        $this->addForeignKey('fk-ad_subway_station-subway_station_id',
            '{{%ad_subway_station}}',
            'subway_station_id',
            '{{%metro_station}}',
            'id',
            'cascade',
            'cascade'
        );

        $this->insert('{{%ad_subway_station}}', [
            'ad_id' => Business::find()->max('id') - 2,
            'subway_station_id' => 15,
        ]);

        $this->insert('{{%ad_subway_station}}', [
            'ad_id' => Business::find()->max('id') - 2,
            'subway_station_id' => 14,
        ]);

        $this->insert('{{%ad_subway_station}}', [
            'ad_id' => Business::find()->max('id') - 1,
            'subway_station_id' => 7,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%ad_subway_station}}', 'AD_ID IS NOT NULL ORDER BY AD_ID DESC LIMIT 3');

        $this->dropTable('{{%ad_subway_station}}');
    }
}
