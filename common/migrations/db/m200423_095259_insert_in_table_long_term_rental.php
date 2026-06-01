<?php

use common\models\Business;
use common\models\LongTermRental;
use yii\db\Migration;
use \yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * Class m200423_095259_insert_in_table_long_term_rental
 */
class m200423_095259_insert_in_table_long_term_rental extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%business}}', 'business_object_id', $this->integer()->null());

        if (!isset(Yii::$app->db->schema->getTableSchema('{{%long_term_rental}}', true)->columns['advance_payment_period']))
            $this->addColumn('{{%long_term_rental}}', 'advance_payment_period', $this->tinyInteger()
                ->null()->comment('Срок предоплаты в месяцах'));

        if (!isset(Yii::$app->db->schema->getTableSchema('{{%long_term_rental}}', true)->columns['room_area']))
            $this->addColumn('{{%long_term_rental}}', 'room_area', $this->smallInteger()
                ->null()->comment('Общая площадь помещения в метрах'));

        $this->insert('{{%business}}', [
            'category_id' => Business::CATEGORY_LONG_TERM_RENTAL,
            'client_id' => 1,
            'city_id' => 1,
        ]);

        $i = 0;
        while ( $i != 2 ) {
            $this->insert('{{%business_photo}}', [
                'business_id' => Business::find()->max('id'),
                'path' => 'long-term-rental/a' . $i . 'a' . $i . '.jpg',
                'base_url' => env('STORAGE_URL') . '/source',
                'type' => 'image/jpeg',
                'name' => $i . 'a' . $i . 'a.jpg'
            ]);
            $i++;
        }

        if(LongTermRental::findOne(['slug' => 'rafieva-ul-48'])) {
            $this->update('{{%long_term_rental}}', [
                'business_id' => Business::find()->max('id'),
                'address' => 'Рафиева ул. 48',
                'rooms' => 1,
                'price' => 450,
                'phone_number' => '+375 (33) 617-28-24',
                'description' => 'В Малиновке по ул. Рафиева сдается бюджетная 1-ка. В квартире в счет аренды, (по желанию),
             можно переклеить обои. Имеется двух-спальная кровать, шкафы, комод, холодильник, стиралка. Сдается на длительный
              срок. Ком услуги лето 30р зима 70р.',
                'city_id' => 1,
                'city_district_id' => 1,
                'neighbourhood_id' => 14,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'advance_payment_period' => 2,
                'room_area' => 75
            ]);
            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::findOne(['slug' => 'rafieva-ul-48'])->id],
                ['id' => Business::find()->max('id')]
            );
        } else {
            $this->insert('{{%long_term_rental}}', [
                'slug' => 'rafieva-ul-48',
                'business_id' => Business::find()->max('id'),
                'address' => 'Рафиева ул. 48',
                'rooms' => 1,
                'price' => 450,
                'phone_number' => '+375 (33) 617-28-24',
                'description' => 'В Малиновке по ул. Рафиева сдается бюджетная 1-ка. В квартире в счет аренды, (по желанию),
                 можно переклеить обои. Имеется двух-спальная кровать, шкафы, комод, холодильник, стиралка. Сдается на длительный
                  срок. Ком услуги лето 30р зима 70р.',
                'city_id' => 1,
                'city_district_id' => 1,
                'neighbourhood_id' => 14,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'advance_payment_period' => 2,
                'room_area' => 75,
            ]);

            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::find()->max('id')],
                ['id' => Business::find()->max('id')]
            );
        }

        $this->insert('{{%business}}', [
            'category_id' => Business::CATEGORY_LONG_TERM_RENTAL,
            'client_id' => 1,
            'city_id' => 1,
        ]);

        $i = 0;
        while ( $i != 3 ) {
            $this->insert('{{%business_photo}}', [
                'business_id' => Business::find()->max('id'),
                'path' => 'long-term-rental/b' . $i . 'b' . $i . '.jpg',
                'base_url' => env('STORAGE_URL') . '/source',
                'type' => 'image/jpeg',
                'name' => $i . 'b' . $i . 'b.jpg'
            ]);
            $i++;
        }
        if(LongTermRental::findOne(['slug' => 'gazeta-pravda-pr-17'])) {
            $this->update('{{%long_term_rental}}', [
                'business_id' => Business::find()->max('id'),
                'address' => 'Газеты Правда пр. 17',
                'rooms' => 1,
                'price' => 820,
                'phone_number' => '+375 (33) 633-54-06',
                'description' => 'Сдам 1к квартиру в районе метро Петровщина. Новый дом, 21 этаж, шикарный вид из окна! 
                        Сделан современный ремонт, хорошая мебель и бытовая техника. В зале два спальных места, 
                        телевизор, интернет оптоволокно , с/у в плитке, стиральная машина, хорошая кухня, микроволновка, 
                        интернет оптика. Квартира в отличном состоянии, сдаётся порядочным людям на длительный срок.',
                'city_id' => 1,
                'city_district_id' => 3,
                'neighbourhood_id' => 27,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'room_area' => 55,
            ]);

            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::findOne(['slug' => 'gazeta-pravda-pr-17'])->id],
                ['id' => Business::find()->max('id')]
            );
        } else {
            $this->insert('{{%long_term_rental}}', [
                'slug' => 'gazeta-pravda-pr-17',
                'business_id' => Business::find()->max('id'),
                'address' => 'Газеты Правда пр. 17',
                'rooms' => 1,
                'price' => 820,
                'phone_number' => '+375 (33) 633-54-06',
                'description' => 'Сдам 1к квартиру в районе метро Петровщина. Новый дом, 21 этаж, шикарный вид из окна! 
                        Сделан современный ремонт, хорошая мебель и бытовая техника. В зале два спальных места, 
                        телевизор, интернет оптоволокно , с/у в плитке, стиральная машина, хорошая кухня, микроволновка, 
                        интернет оптика. Квартира в отличном состоянии, сдаётся порядочным людям на длительный срок.',
                'city_id' => 1,
                'city_district_id' => 3,
                'neighbourhood_id' => 27,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'room_area' => 55,
            ]);

            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::find()->max('id')],
                ['id' => Business::find()->max('id')]
            );
        }

        $this->insert('{{%business}}', [
            'category_id' => Business::CATEGORY_LONG_TERM_RENTAL,
            'client_id' => 1,
            'city_id' => 1,
        ]);

        $i = 0;
        while ( $i != 2 ) {
            $this->insert('{{%business_photo}}', [
                'business_id' => Business::find()->max('id'),
                'path' => 'long-term-rental/c' . $i . 'c' . $i . '.jpg',
                'base_url' => env('STORAGE_URL') . '/source',
                'type' => 'image/jpeg',
                'name' => $i . 'c' . $i . 'c.jpg'
            ]);
            $i++;
        }
        if(LongTermRental::findOne(['slug' => 'platonova-ul-21'])) {
            $this->update('{{%long_term_rental}}', [
                'business_id' => Business::find()->max('id'),
                'address' => 'Платонова ул. 21',
                'rooms' => 1,
                'price' => 520,
                'phone_number' => '+375 (29) 509-68-18',
                'description' => 'Сдается 1-комнатная квартира по ул.Платонова, 21. Квартира в аккуратном состоянии, имеется все 
                        необходимое для проживания(диван, тахта, кухня,шкаф-купе, холодильник и стиральная машина, письменный 
                        стол). Лоджия застеклена. Окна стеклопакеты. Квартира уже готова к заселению.',
                'city_id' => 1,
                'city_district_id' => 5,
                'neighbourhood_id' => NULL,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'advance_payment_period' => 12,
                'room_area' => 345,
            ]);

            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::findOne(['slug' => 'platonova-ul-21'])->id],
                ['id' => Business::find()->max('id')]
            );
        } else {
            $this->insert('{{%long_term_rental}}', [
                'slug' => 'platonova-ul-21',
                'business_id' => Business::find()->max('id'),
                'address' => 'Платонова ул. 21',
                'rooms' => 1,
                'price' => 520,
                'phone_number' => '+375 (29) 509-68-18',
                'description' => 'Сдается 1-комнатная квартира по ул.Платонова, 21. Квартира в аккуратном состоянии, имеется все 
                        необходимое для проживания(диван, тахта, кухня,шкаф-купе, холодильник и стиральная машина, письменный 
                        стол). Лоджия застеклена. Окна стеклопакеты. Квартира уже готова к заселению.',
                'city_id' => 1,
                'city_district_id' => 5,
                'neighbourhood_id' => NULL,
                'client_id' => 2252,
                'created_by' => 1,
                'created_at' => time(),
                'advance_payment_period' => 12,
                'room_area' => 345,
            ]);

            $this->update('{{%business}}',
                ['business_object_id' => LongTermRental::find()->max('id')],
                ['id' => Business::find()->max('id')]
            );
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%long_term_rental}}', 'ID IS NOT NULL ORDER BY ID DESC LIMIT 3');

        $lastThreeBusiness = Business::find()->orderBy('id DESC')->limit(3)->asArray()->all();

        $i = 0;
        while ( $i != 3 ) {
            $this->delete('{{%business_photo}}', ['business_id' => $lastThreeBusiness[$i]['id']]);
            $i++;
        }

        $this->delete('{{%business}}', 'ID IS NOT NULL ORDER BY ID DESC LIMIT 3');

        $this->dropColumn('{{%long_term_rental}}', 'room_area');

        $this->dropColumn('{{%long_term_rental}}', 'advance_payment_period');
    }
}
