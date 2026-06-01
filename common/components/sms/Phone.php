<?php

namespace common\components\sms;

class Phone
{
    /**
     * Фильтрует номер телефона: удаляет все символы, кроме цифр.
     * Номер 8 029 777-77-77 преобразует в +375297777777
     * 
     * @param string $number
     * 
     * @return string
     */
    public static function normalizeNumberBelarus($phoneNumber)
    {
        if ( empty($phoneNumber) ) {
            return null;
        }
        
        $normalized = preg_replace('/\D/', null, $phoneNumber);
        
        if ( preg_match('/^80(17|25|29|33|44)(\d{7})$/', $normalized, $partials) ) {
            $partials[0] = '+375';
            return join($partials);
            
        // Подставляем "+" для номеров, которые начинаются на 375
        } elseif ( preg_match('/^375(17|25|29|33|44)(\d{7})$/', $normalized, $partials) ) {
            return '+' . $partials[0];
        }
        
        return $normalized;
    }
}
