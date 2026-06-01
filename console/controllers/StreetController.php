<?php


namespace console\controllers;


use common\models\City;
use yii\console\Controller;
use common\models\Street;
use yii\helpers\Console;

class StreetController extends Controller
{

    /**
     * Добавление в таблицу Street улиц из json файла
     */
    public function actionAddStreets()
    {
        $start = microtime(true);

        $data = json_decode(file_get_contents(__DIR__ . '/../../streets.json'), true);

        $cities = City::find()
            ->select(['slug', 'id'])
            ->indexBy('id')
            ->column()
        ;

        foreach (array_intersect($cities, array_keys($data)) as $id => $slug) {
            foreach ($data[$slug] as $item) {
                $model = new Street();
                $model->city_id = $id;
                $model->name = $item;
                $model->status = Street::STATUS_ACTIVE;
                $model->save();
            }

        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    /**
     * Добавление в таблицу Street улиц из json файла для Новополоцка
     */
    public function actionAddStreetsNovopolock()
    {
        $start = microtime(true);

        $data = json_decode(file_get_contents(__DIR__ . '/../../streets.json'), true);

        foreach ($data['novopolock'] as $street_name) {
            $model = new Street();
            $model->city_id = 11;
            $model->name = $street_name;
            $model->status = Street::STATUS_ACTIVE;
            $model->save();
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    /**
     * Добавление в таблицу Street улиц из json файла для Бобруйска
     */
    public function actionAddStreetsBobruisk()
    {
        $start = microtime(true);

        $data = json_decode(file_get_contents(__DIR__ . '/../../streets.json'), true);

        foreach ($data['bobruisk'] as $street_name) {
            $model = new Street();
            $model->city_id = 12;
            $model->name = $street_name;
            $model->status = Street::STATUS_ACTIVE;
            $model->save();
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    /**
     * Добавление в таблицу Street улиц из json файла для Борисов
     */
    public function actionAddStreetsBorisov()
    {
        $start = microtime(true);

        $data = json_decode(file_get_contents(__DIR__ . '/../../streets_zhlobin_borisov_soligorsk_molodechno.json'), true);

        foreach ($data['borisov'] as $street_name) {
            $model = new Street();
            $model->city_id = 13;
            $model->name = $street_name;
            $model->status = Street::STATUS_ACTIVE;
            $model->save();
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    /**
     * Переименование названия улицы с "пр-кт" на "пр-т"
     */
    public function actionRenameStreet() // street/rename-street
    {
        $start = microtime(true);

        \Yii::$app->db->createCommand('UPDATE
                    street
                SET NAME
                    =
                REPLACE
                    (NAME, \'пр-кт\', \'пр-т\')
                WHERE NAME LIKE \'%пр-кт%\'')
        ->execute();

        Console::output('Время выполнения скрипта: ' . round(microtime(true) - $start, 2) . ' сек');
    }

}