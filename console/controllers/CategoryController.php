<?php


namespace console\controllers;


use backend\models\search\Category;
use yii\console\Controller;
use yii\helpers\Console;

class CategoryController extends Controller
{

    /**
     * Добавление в таблицу category в столбец parent_id родительских значений
     */
    public function actionAddParentIdValue() // php yii category/add-parent-id-value разовая консольная команда
    {
        $start = microtime(true);

        $categories = Category::find()
            ->select(['id', 'name_eng'])
            ->asArray()
            ->all();

        foreach($categories as $category) {
            if($category['name_eng'] == 'real-estate') {
                $idParent = $category['id'];
            }
        }

        foreach ($categories as $category) {
            if($category['name_eng'] == 'property' || $category['name_eng'] == 'longTermRental' || $category['name_eng'] == 'homestead')
                $model = Category::findOne($category['id']);
                $model->parent_id = $idParent;
                $model->save();
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}