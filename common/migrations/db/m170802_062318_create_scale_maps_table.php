<?php

use yii\db\Migration;

use common\models\ScaleMapInterface;

class m170802_062318_create_scale_maps_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%scale_maps}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'value' => $this->integer()->notNull(),
        ]);
        
        $this->batchInsert(
            '{{%scale_maps}}',
            ['id', 'name', 'value'],
            [
                [ScaleMapInterface::APARTMENT,    'Квартиры',       11],
                [ScaleMapInterface::RESTAURANT,   'Рестораны',      11],
                [ScaleMapInterface::CAFE,         'Кафе',           11],
                [ScaleMapInterface::STOMATOLOGY,  'Стоматологии',   11],
                [ScaleMapInterface::BANQUET_HALL, 'Банкетные залы', 11],
                [ScaleMapInterface::HOMESTEAD,    'Усадьбы',        11],
            ]
        );
    }
    
    public function down()
    {
        $this->dropTable('{{%scale_maps}}');
    }
}
