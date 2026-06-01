<?php

namespace console\controllers;

use common\models\Category;
use common\models\StatisticsCityCategory;
use common\models\WidgetCarouselItem;
use Yii;
use yii\base\ErrorException;
use yii\console\Controller;
use common\models\FileStorageItem;
use common\models\PropertyPhoto;
use common\models\UserProfile;
use yii\helpers\ArrayHelper;
use yii\base\InvalidParamException;
use yii\helpers\Console;

class CleanupController extends Controller
{
    /**
     *  Действие по умолчанию
     *  выводит общую информацию
     */
    public function actionIndex()
    {
        echo "
            Доступные действия: \n
            info - проверка записей базы данных и вывод информации\n
            remove - удаление непривязанных файлов и соответствующих записей из таблицы FileStorageItem \n
            ------\n
            вызывать через cleanup/действие\n";
    }

    /**
     *  Выводит информацию
     *  список id записей из FileStorageItem, которые никуда не привязаны
     *  и список несуществующих файлов, записи для которых почему-то есть
     */
    public function actionInfo()
    {
        // Проверяем наличие необходимого алиаса
        try {
            Yii::getAlias('@storage');
        }
        catch (InvalidParamException $exception) {
            echo "Ошибка      Необходим алиас @storage \n";
            return;
        }

        $missingFilePaths = array();

        // Массив путей всех загруженных файлов
        $fileStorageItemPaths = ArrayHelper::getColumn(FileStorageItem::find()->select('path')->all(), 'path');

        // Массив путей всех изображений квартир
        $propertyPhotoPaths = ArrayHelper::getColumn(PropertyPhoto::find()->select('path')->all(), 'path');
        // Массив путей всех изображений виджетов
        $widgetCarouselItemPhotoPaths = ArrayHelper::getColumn(WidgetCarouselItem::find()->select('path')->all(), 'path');
        // Массив путей всех изображений аватаров
        $userProfilePaths = ArrayHelper::getColumn(UserProfile::find()->select(['avatar_path'])->all(), 'avatar_path');

        // Массив путей изображений(из таблицы fileStorageItem), которые никуда не прикреплены
        $resultArray = array_diff($fileStorageItemPaths,
            $propertyPhotoPaths,
            $widgetCarouselItemPhotoPaths,
            $userProfilePaths
        );

        if (!empty($resultArray)) {
            foreach ($resultArray as $path) {
                $filePath = Yii::getAlias('@storage') . '/web/source/' . $path;
                if (!file_exists($filePath)) {
                    $missingFilePaths[] = $filePath;
                };
            }

            // Выводим список id записей для удаления
            $deleteRows = FileStorageItem::find()->where(['path' => $resultArray])->all();
            if (empty($deleteRows)) {
                echo "Нечего удалять \n";
            } else {
                echo "  id непривязанных записей: \n";
                foreach ($deleteRows as $deleteRow) {
                    echo "$deleteRow->id \n";
                }
                echo "  всего записей: " . count($deleteRows) . "\n----\n";
                echo "  Несуществующие файлы: \n";
                foreach ($missingFilePaths as $missingFilePath) {
                    echo "$missingFilePath \n";
                }
                echo "  всего несуществующих файлов: " . count($missingFilePaths) . "\n";
            }
        } else {
            echo "  Все записи привязаны и соответствуют файлам\n";
        }
    }

    /**
     * Удаление записей из таблицы FileStorageItem,
     * если если они не привязаны к другим моделям
     * и удаление соответствующих файлов
     */
    public function actionRemove()
    {
        // Проверяем наличие необходимого алиаса
        try {
            Yii::getAlias('@storage');
        }
        catch (InvalidParamException $exception) {
            echo "Ошибка      Необходим алиас @storage \n";
            return;
        }

        // Массив путей всех загруженных файлов
        $fileStorageItemPaths = ArrayHelper::getColumn(FileStorageItem::find()->select('path')->all(), 'path');


        // Массив путей всех изображений квартир
        $propertyPhotoPaths = ArrayHelper::getColumn(PropertyPhoto::find()->select('path')->all(), 'path');

        // Массив путей всех изображений виджетов
        $widgetCarouselItemPhotoPaths = ArrayHelper::getColumn(WidgetCarouselItem::find()->select('path')->all(), 'path');

        // Массив путей всех изображений аватаров
        $userProfilePaths = ArrayHelper::getColumn(UserProfile::find()->select(['avatar_path'])->all(), 'avatar_path');

        // Массив путей изображений(из таблицы fileStorageItem), которые никуда не прикреплены
        // Важно!!! Добавить в array_diff массивы с путями каждой таблицы с изображениями.
        $resultArray = array_diff($fileStorageItemPaths,
            $propertyPhotoPaths,
            $widgetCarouselItemPhotoPaths,
            $userProfilePaths
        );

        if (!empty($resultArray)) {
            // Удаляем изображения(файлы)
            // Нужны права на удаление

            foreach ($resultArray as $path) {
                $filePath = Yii::getAlias('@storage') . '/web/source/' . $path;
                try {
                    unlink($filePath);
                } catch (ErrorException $error) {
                    if (strpos($error->getMessage(), 'Permission denied')) {
                        // Если возникла ошибка с правами, выходим
                        // не удаляя записи из таблицы
                        echo "Проблема с правами на удаление файла \n";
                        echo "  " . $error->getMessage() . "\n";
                        return;
                    } elseif (strpos($error->getMessage(), 'No such file or directory')) {
                        // Файл для удаления не найден
                        // Работа не останавливается
                    } else {
                        // Какая-то другая ошибка, выходим
                        echo $error->getName() . "\n";
                        echo $error->getMessage() . "\n";
                        return;
                    }
                }
            }

            // Удаление записей из базы
            // возвращает кол-во удалённых записей
            $delete = FileStorageItem::deleteAll(['path' => $resultArray]);
            echo "  Удалено записей: $delete \n";

        } else {
            echo "  Нечего удалять. \n";
        }
    }

    public function actionRemoveDataWithInactiveCategory()
    { // cleanup/remove-data-with-inactive-category

        $start = microtime(true);
        $inacntiveCategoriesIds = Category::find()->where(['status' => STATUS_INACTIVE])->select('id')->column();

        StatisticsCityCategory::deleteAll(['category_id' => $inacntiveCategoriesIds]);

        Console::output('Cleanup {{%statistics_city_category}}: ' . round(microtime(true) - $start, 2) . ' s');
    }
}