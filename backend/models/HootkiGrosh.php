<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 14.08.2019
 * Time: 10:56
 * переопределённый класс
 */

namespace backend\models;


class HootkiGrosh extends \Alexantr\HootkiGrosh\HootkiGrosh
{
    /**
     * Добавляет новый счет в систему
     * @param array $data
     * @return bool|string
     */
    public function apiBillNew($data)
    {
        // выберем валюту
        $curr = isset($data['curr']) ? trim($data['curr']) : $this->default_currency;
        if (!in_array($curr, $this->currencies)) {
            $curr = $this->currencies[0];
        }

        // формируем xml
        $Bill = new \SimpleXMLElement('<Bill></Bill>');
        $Bill->addAttribute('xmlns', 'http://www.hutkigrosh.by/api/invoicing');
        $Bill->addChild('eripId', trim($data['eripId']));
        $Bill->addChild('invId', trim($data['invId']));
        $Bill->addChild('dueDt', date('c', (new \DateTime($data['dueDt']))->setTime(23, 59, 59)->getTimestamp())); // срок оплаты из Invoice (переопределено от стандартного вида в 1 день)
        $Bill->addChild('addedDt', date('c'));
        $Bill->addChild('fullName', trim($data['fullName']));
        $Bill->addChild('mobilePhone', trim($data['mobilePhone']));

        /* переопределенное назначение свойства ***************************/
        if (isset($data['mobilePhone']) &&  $data['notifyByMobilePhone']) {
            $Bill->addChild('notifyByMobilePhone', 'true');
        } else {
            $Bill->addChild('notifyByMobilePhone', 'false');
        }
        /******************************************************************/

        if (isset($data['email'])) {
            $Bill->addChild('email', trim($data['email'])); // опционально
        }

        /* переопределенное назначение свойства ***************************/
        if (isset($data['email']) && $data['notifyByEMail']) {
            $Bill->addChild('notifyByEMail', 'true');
        } else {
            $Bill->addChild('notifyByEMail', 'false');
        }
        /******************************************************************/

        if (isset($data['fullAddress'])) {
            $Bill->addChild('fullAddress', trim($data['fullAddress'])); // опционально
        }
        if (isset($data['amt'])) {
            $Bill->addChild('amt', (float)$data['amt']); // опционально
        }
        $Bill->addChild('curr', $curr);
        $Bill->addChild('statusEnum', 'NotSet');
        // Список товаров/услуг
        if (isset($data['products']) && !empty($data['products'])) {
            $products = $Bill->addChild('products');
            foreach ($data['products'] as $pr) {
                $ProductInfo = $products->addChild('ProductInfo');
                if (isset($pr['invItemId'])) {
                    $ProductInfo->addChild('invItemId', trim($pr['invItemId'])); // опционально
                }
                $ProductInfo->addChild('desc', trim($pr['desc']));
                $ProductInfo->addChild('count', (int)$pr['count']);
                if (isset($pr['amt'])) {
                    $ProductInfo->addChild('amt', (float)$pr['amt']); // опционально
                }
            }
        }

        $xml = $Bill->asXML();

        // запрос
        $res = $this->requestPost('Invoicing/Bill', $xml);

        if ($res) {
            $array = $this->responseToArray();

            if (is_array($array) && isset($array['status']) && isset($array['billID'])) {
                $this->status = (int)$array['status'];
                $billID = trim("{$array['billID']}");

                // есть ошибка
                if ($this->status > 0) {
                    $this->error = $this->getStatusError($this->status);
                    return false;
                }

                return $billID;
            } else {
                $this->error = $this->response_error_text;
            }
        }

        return false;
    }
}