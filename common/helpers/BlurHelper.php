<?php

namespace common\helpers;

/**
 *
 * Класс для управления размытием изображений
 * недостаточных размеров
 * зависит от медиа-запросов
 *
 */
Class BlurHelper {

    /**
     * @param integer $imageWidth
     * @param integer $diffPercent Изображение может быть немного меньше брейкпоинта
     * @param array $breakPoints [int,int,...]
     * @return string Имя класса, с нужными параметрами filter: blur(...);
     */
    public static function getBlurClass ($imageWidth, $diffPercent=0, $breakPoints=[]) {
        $blurClass = '';

        if ([] == $breakPoints) {
            $breakPoints = [
                1920,
                1280,
                980,
                768,
                480,
                320
            ];
        }

        if (0 == $diffPercent) {
            $diffPercent = 10;
        }
        // Добавляем размытие только меньшим изображениям
        if ($imageWidth < (1920 - (1920*$diffPercent/100))) {
            // Проверяем брейкпоинт
            foreach ($breakPoints as $breakPoint) {
                if ($imageWidth > ($breakPoint - ($breakPoint*$diffPercent/100))) {
                    $blurClass = 'blur-' . $breakPoint;
                    break;
                }
            }
        }

        return $blurClass;
    }
}

?>
