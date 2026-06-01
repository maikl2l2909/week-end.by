<?php

namespace common\helpers;

use common\models\Business;
use common\models\BusinessPhone;
use common\models\ClientPhone;
use common\models\ClientPhoneRole;
use common\models\MetricPhoneClick;
use common\models\MetricView;
use common\models\Property;
use yii\httpclient\Client;

trait Metric
{
    /**
     * Запись просмотра страницы + информации о позиции клика(если он был)
     * Обновление времени просмотра объявления(по необходимости)
     * @param $model mixed модель любого типа бизнеса
     */
    protected function clicksAndViewsMetric ($model)
    {
//    /**
//     * @see https://trello.com/c/HNFM0K1A
//    */
//    return false;

        $businessModel = Business::find()
            ->where(['category_id' => $model::BUSINESS_CATEGORY, 'business_object_id' => $model->id])
            ->select('id')
            ->one();
        if ( isset($_COOKIE["redirect"]) ) {
            (new MetricView(['business_id' => $businessModel->id, 'click_position' => $_COOKIE["click_position"], 'ip' => inet_pton(\Yii::$app->request->userIP)]))->save();
            // Обнуляем информацию о позициях, чтобы при обновлении страницы запись шла уже без неё
            setcookie('redirect', null, -1, '/');
            setcookie('click_position', null, -1, '/');
        } else {
            (new MetricView(['business_id' => $businessModel->id, 'ip' => inet_pton(\Yii::$app->request->userIP)]))->save();
        }

        /*
        // Выбираем записи просмотров за последнюю неделю, с учётом IP
        // обновляем время просмотра объявления, если текущий просмотр единственный(за неделю)
        $metricPropertyViewCount = MetricView::find()
            ->where([
                'business_id' => $businessModel->id,
                'ip' => inet_pton(\Yii::$app->request->userIP)
            ])
            ->andWhere(['>', 'created_at', time() - (7 * 24 * 60 * 60)])
            ->count();
        if ($metricPropertyViewCount == 1) {
            $model->touch('clicked_at');
        }*/
    }

    /**
     * Запись позиций объявлений
     * нужно вызывать на business/city
     * @param $dataProvider
     * @param array $models
     * @param array $vipModels | Баннеры и т.п. если есть. Они не идут в счёт обычных позиций
     */
    protected function saveClickPositionsToSession ($dataProvider, $models, $vipModels = [])
    {
        $clickPositions = [];

        // Баннерам прописываем позицию 0
        if (!empty($modelsVip)) {
            foreach ($vipModels as $vipModel) {
                $clickPositions[$vipModel->id] = 0;
            }
        }

        $i = 1 + $dataProvider->pagination->pageSize * $dataProvider->pagination->page;
        foreach ($models as $model) {
            $clickPositions[$model->id] = $i++;
        }
        return $clickPositions;
    }

    /**
     * @param $model mixed Модель любого бизнеса
     * @return integer
     */
    protected function getThisMonthViews($model)
    {
        // Кол-во просмотров этого объявления с начала месяца
        $thisMonthViews = MetricView::find()
            ->where([
                'business_id' => $model->business_id,
            ])
            ->andWhere(['>', 'created_at', mktime(0, 0, 0, date("m"), 1, date("Y"))])
            ->count();
        return $thisMonthViews;
    }

    /**
     *
     * Метод должен вызываться через AJAX
     * сохраняет информацию о клике по номеру телефона:
     * business_id, ip юзера, время
     * --
     * основной JS подключается отдельным файлом(phone_click.js)
     *
     */
    public function actionPhone()
    {
        if (\Yii::$app->request->isAjax) {
            $data = \Yii::$app->request->post();
            if (isset($data['id'])) {
                $id = (int)$data['id'];
                $ip = inet_pton(\Yii::$app->request->userIP);
            } else {
                return false;
            }

            $userClicks =  MetricPhoneClick::find()
                ->select('business_id')
                ->where(['ip' => inet_pton(\Yii::$app->request->userIP)])
                ->andWhere([
                    'between',
                    'created_at',
                    (new \DateTime())->modify('-1 day')->format('U'),
                    (new \DateTime())->format('U')
                ])
                ->distinct()
                ->count();

            $userClickThisBusiness =  MetricPhoneClick::find()
                ->select('business_id')
                ->where(['ip' => inet_pton(\Yii::$app->request->userIP), 'business_id' => $id, 'used_to_sort' => STATUS_ACTIVE])
                ->andWhere([
                    'between',
                    'created_at',
                    (new \DateTime())->modify('-7 days')->format('U'),
                    (new \DateTime())->format('U')
                ])
                ->count();

            $property = Property::findOne(['business_id' => $id]);

            $deviceType = MetricPhoneClick::DEVICE_TYPE_DESKTOP;

            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                $deviceType = MetricPhoneClick::DEVICE_TYPE_MOBILE;
            }

            if (\Yii::$app->mobileDetect->isMobile() && \Yii::$app->mobileDetect->isTablet()) {
                $deviceType = MetricPhoneClick::DEVICE_TYPE_TABLET;
            }

            if ($userClicks <= 5 && $userClickThisBusiness == 0) {
                // Добавляем запись в базу
                $metricPhoneClick = new MetricPhoneClick();
                $metricPhoneClick->business_id = $id;
                $metricPhoneClick->ip = $ip;
                $metricPhoneClick->geo_ip = $this->getIpJson(inet_ntop($ip));
                $metricPhoneClick->device = $deviceType;
                $metricPhoneClick->used_to_sort = STATUS_ACTIVE;

                if(!empty($property)) {
                    $property->updateCounters(['sorting_points' => 1]);
                    $metricPhoneClick->sorting_points = $property->sorting_points;
                }

                $metricPhoneClick->save();

            } else {
                // Добавляем запись в базу

                $metricPhoneClick = new MetricPhoneClick();
                $metricPhoneClick->business_id = $id;
                $metricPhoneClick->ip = $ip;
                $metricPhoneClick->geo_ip = $this->getIpJson(inet_ntop($ip));
                $metricPhoneClick->device = $deviceType;

                if(!empty($property)) {
                    $metricPhoneClick->sorting_points = $property->sorting_points;
                }
                $metricPhoneClick->save();
            }

            $userClicksThisBusinessPerMinutes =  MetricPhoneClick::find()
                ->select('business_id')
                ->where(['ip' => inet_pton(\Yii::$app->request->userIP), 'business_id' => $id])
                ->andWhere([
                    'between',
                    'created_at',
                    (new \DateTime())->modify('-1 min')->format('U'),
                    (new \DateTime())->format('U')
                ])
                ->count();

            if(!empty($property) && $property->business->send_sms && $property->business->client->clientPhones && $userClicksThisBusinessPerMinutes == 1) {

                \Yii::$app->formatter->defaultTimeZone = 'Europe/Minsk';
                $timeNow = \Yii::$app->formatter->asTime('now');
                $startCallTime = $property->business->start_call_time ?? '00:00';
                $endCallTime = $property->business->end_call_time ?? '24:00';

                if ($startCallTime <= $timeNow && $timeNow <=  $endCallTime) { // отправлять смс только в указанный промежуток времени

                    try {
                        // @var $smsClient SmsAssistantClient
                        $smsClient = \Yii::$app->sms;

                        // если есть обычный телефон -> то берём его, иначе -> первый указанный
                        //$userNumber =  $property->business->getBusinessPhones()->where(['type' => BusinessPhone::PHONE])->one() ?
                        $userNumber =  $property->business->client->getClientPhones()->andWhere(['client_phone_role_id' => 1])->one() ?
                            $property->business->client->getClientPhones()->andWhere(['client_phone_role_id' => 1])->one()->phone :
                            $property->business->client->clientPhones[0]->phone;

                        $textMessage = str_replace('{$adId}', $property->id, \Yii::$app->keyStorage->get('sms_sent_text_data'));
                        // Для отправки сообщений должен быть указан в лич кабинете разрешённый IP-адресс отправителя
                        $smsClient->sendMessage($userNumber, $textMessage);

                        $metricPhoneClick->updateAttributes(['sms_sent' => true]);

                    } catch (\ByZer0\SmsAssistantBy\Exceptions\Exception $e) {
                        if (!\Yii::$app->keyStorage->get('sms_sent_text_data')) {
                            \Yii::warning('Не удалось отправить sms-сообщение. Не определенно значение в keyStorage' , 'sms');
                        }
                        $errorCode    = $e->getCode();
                        $errorMessage = $e->getMessage();

                        $warningMessage =  get_class($e) . " ";
                        $warningMessage .= "Код ошибки: {$errorCode} . ";
                        $warningMessage .= "Текст ошибки: {$errorMessage} . Показ телефонов в объявлении №$property->id, тел. объявления: $userNumber, № клиента: {$property->business->client->id} . ";

                        // Логируем ошибку
                        \Yii::warning($warningMessage, 'SMS');
                    }
                }
            }

        } else {
            // Если обратились через строку - отправляем домой
            $this->goHome();
        }
    }

    /**
     *
     * Метод для показа колическа уникальных пользователей
     * Принимает параметр $model(типа бизнеса)
     *
     */
    public function getMetricUniqueViews($model)
    {
        $count = '';
        $text = '';
        $period = \Yii::$app->request->get();
        $business = Business::find()->where(['business_object_id' => $model->id, 'category_id' => $model::BUSINESS_CATEGORY])->one();

        if(isset($period['from']) && !empty($period['from']) && empty($period['to'])){
            $count = MetricView::find()->select(['ip'])->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])->distinct()->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['to']) && !empty($period['to']) && empty($period['from'])){
            $count = MetricView::find()->select(['ip'])->where(['business_id' => $business->id])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->distinct()->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['from']) && !empty($period['from']) && isset($period['to']) && !empty($period['to'])){
            $count = MetricView::find()->select(['ip'])->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->distinct()->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        return $text;
    }

    /**
     *
     * Метод для показа колическа просмотров типа бизнеса
     * Принимает параметр $model(типа бизнеса)
     *
     */
    public function getMetricViews($model)
    {
        $count = '';
        $text = '';
        $period = \Yii::$app->request->get();
        $business = Business::find()->where(['business_object_id' => $model->id, 'category_id' => $model::BUSINESS_CATEGORY])->one();

        if(isset($period['from']) && !empty($period['from']) && empty($period['to'])){
            $count = MetricView::find()->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['to']) && !empty($period['to']) && empty($period['from'])){
            $count = MetricView::find()->where(['business_id' => $business->id])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['from']) && !empty($period['from']) && isset($period['to']) && !empty($period['to'])){
            $count = MetricView::find()->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        return $text;
    }

    /**
     *
     * Метод для показа колическа просмотров типа бизнеса
     * Принимает параметр $model(типа бизнеса)
     *
     */
    public function getMetricPhoneClicks($model)
    {
        $count = '';
        $text = '';
        $period = \Yii::$app->request->get();
        $business = Business::find()->where(['business_object_id' => $model->id, 'category_id' => $model::BUSINESS_CATEGORY])->one();

        if(isset($period['from']) && !empty($period['from']) && empty($period['to'])){
            $count = MetricPhoneClick::find()->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['to']) && !empty($period['to']) && empty($period['from'])){
            $count = MetricPhoneClick::find()->where(['business_id' => $business->id])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        if(isset($period['from']) && !empty($period['from']) && isset($period['to']) && !empty($period['to'])){
            $count = MetricPhoneClick::find()->where(['business_id' => $business->id])
                ->andWhere(['>=', 'created_at', strtotime($period['from'])])
                ->andWhere(['<=', 'created_at', strtotime($period['to'])])->count();
            if($count > 0) {
                $text = $count;
            } else {
                $count = 0;
                $text = $count;
            }
        }
        return $text;
    }

    /**
     * @param $ip
     * @return mixed
     * Получение json данных из полученного ip
     */

    public function getIpJson($ip)
    {
        $client = new Client();
        $response = $client->createRequest()
            ->setUrl('http://ip-api.com/json/' . $ip . '?lang=ru')
            ->send();

        return json_encode($response->getData());
    }
}
