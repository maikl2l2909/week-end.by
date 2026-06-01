<?php

namespace frontend\controllers;

use common\helpers\Metric;
use common\helpers\FavoriteCounter;
use common\models\Video;
use common\models\Zoom;
use Yii;

use common\helpers\BlurHelper;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;

use frontend\helpers\BusinessFilterSearch;
use common\models\BusinessPromo;
use common\models\City;
use common\models\Cuisine;
use common\models\MetroStation;
use common\models\Place;
use common\models\Business;
use common\models\BusinessPhone;
use frontend\models\search\PlaceSearch;
use common\models\TableReservation;
use common\models\FilterLinks;
use common\models\Category;
use common\models\PlaceType;
use common\components\sms\adapter\AdapterException as SmsException;
use common\models\ScaleMap;
use common\models\ScaleMapInterface;

class PlaceController extends \yii\web\Controller
{

    // Трейт для работы с логированием кликов/просмотров, показов номера телефона
    use Metric;
    // Трейт для работы с добавлениями в избранное
    use FavoriteCounter;

    public function actionCity($citySlug, $params = [])
    {
        $city = City::find()->where(['slug' => $citySlug])->one();
        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        # /PlaceSearchForm
        $placeSearchFormData = $this->getPlaceFormSearchData($city->id);

        foreach ($queryParams as $fieldName => $fieldValue) {
            if (isset($placeSearchFormData[$fieldName])) {
                $placeSearchFormData[$fieldName] = $fieldValue;
            }
        }

        $queryParams = array_merge($placeSearchFormData, $queryParams);
        # ./FlatSearchForm

        $searchModel = new PlaceSearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);

        $dataProviderForMap = clone $dataProvider;
        $dataProviderForMap->query->asArray();

        if (Yii::$app->mobileDetect->isMobile()) {
            $dataProviderForMap->pagination->pageSize = false;
            $placesForMap = $dataProviderForMap->getModels();
        } else {
            $dataProviderForMap->pagination->pageSize = $city->ads_per_page;
            $placesForMap = $dataProviderForMap->getModels();
        }

        $dataProvider->pagination->pageSize = $city->ads_per_page;
        $places = $dataProvider->getModels();

        $buttonSearchText = BusinessFilterSearch::getButtonText($dataProvider->getTotalCount(), $queryParams);
        if (Yii::$app->request->isAjax) {
            return $buttonSearchText;
        }
        
        $cuisine = Cuisine::find()->orderBy('name ASC')->all();
        $metroStation = MetroStation::find()->orderBy('name ASC')->all();
        $clickPositions = $this->saveClickPositionsToSession($dataProvider, $places);
        
        $randomFilterLinks = FilterLinks::getRandomLinksByCityId($city->id, Business::CATEGORY_PLACE);
        $groupFilterLinks = FilterLinks::getGroupLinksByCityId($city->id, Business::CATEGORY_PLACE);
        $category = Category::findOne(['id' => Business::CATEGORY_PLACE]);
        
        $zoom = Zoom::find()->where(['city_id' => $city->id, 'category_id' => $category->id])->one();

        /**
         * @var array coordinates Временное хранилище координат для проверки дублей
         */
        $coordinates = [
            'lat' => [],
            'lng' => [],
        ];

        /**
         * Смещает координату ширину на $offset
         *
         * @param float $lat
         * @param float $offset
         * @return array
         */
        $fixLat = function ($lat, $offset = 0.000100) use (&$coordinates, &$fixLat)
        {
            return $coordinates['lat'][] = array_search($lat, $coordinates['lat'])  !== false  ? $fixLat($lat + $offset) : $lat;
        };

        /**
         * Смещает координату долготы на $offset
         *
         * @param float $lng
         * @param float offset
         * @return array
         */
        $fixLng = function ($lng, $offset = 0.000100) use (&$coordinates, &$fixLng)
        {
            return $coordinates['lng'][] = array_search($lng, $coordinates['lng']) !== false ? $fixLng($lng + $offset) : $lng;
        };

        $zoomScaleMap = ScaleMap::getZoom(ScaleMapInterface::RESTAURANT);
        $centerMapPosition = [$city->lat, $city->lng];
        $cityZoom = $zoom ?  $zoom->value : $zoomScaleMap;

        foreach ($placesForMap as $key => $place ) {
            $placemarkData[$key]['type'] = 'Feature';
            $placemarkData[$key]['id'] = $key;
            $placemarkData[$key]['geometry']['type'] = 'Point';
            $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($place['lat']), $fixLng($place['lng'])];
            $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">' . $place['address'] . '</span>';
            $placemarkData[$key]['properties']['balloonContentBody'] =
                "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                    "<a target='_blank ' href='" . Url::to(['listing', 'citySlug' => $place['business']['city']['slug'], 'placeSlug' => $place['slug']]) . "'>" .
                    "<img src='". Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => isset($place['business']['businessPhotos'][0]) ? $place['business']['businessPhotos'][0]['path'] : '',
                        'w' => 260,
                        'h' => 170,
                        'fit' => 'crop',
                        'q' => 85,
                    ], true) . "' alt='" . $place['address'] . "'/>" .
                    "<div class='h2 map_balloon_name'>" . $place['name'] . "<span class='paragraph-end'></span></div>" .
                    "<div class='map_balloon_address'>" . $place['address'] . "</div>" .
                    "<div class='map_balloon_time'>" . ($place['checkOpeningHours'] ?? "") . "</div>" .
                    "</a>" .
                "</div>";
            $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
            $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
            $placemarkData[$key]['properties']['hintContent'] = $place['name'];
        }

        $placemarkData = [
            'type' => 'FeatureCollection',
            'features' => $placemarkData ?? []
        ];

        // Массив ID заведений добавленных в избранное
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn)
            ? $favoriteArray = json_decode($favBtn)
            : $favoriteArray = [];

        if (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {
            $view = 'city-mobile';
            $this->layout = 'main-city-with-map-mobile';
        } else {
            $view = 'city';
            $this->layout = 'main-city-with-map';
        }

        return $this->render($view, [
            'searchModel' => $searchModel,
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
            'city' => $city,
            'places' => $places,
            'pagination' => $dataProvider->pagination,
            'cuisine' => $cuisine,
            'metroStation' => $metroStation,
            'favoriteArray' => $favoriteArray,
            'zoom' => $zoom,
            'placeSearchFormData' => $placeSearchFormData,
            // filter links
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'category' => $category,
            'buttonSearchText' => $buttonSearchText,
            'clickPositions' => $clickPositions
        ]);
    }

    public function actionCityMap($citySlug, $params = [])
    {
        $city = City::find()->where(['slug' => $citySlug])->one();
        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $queryParams = BusinessFilterSearch::getBusinessSearchParams($citySlug, $params);

        # /PlaceSearchForm
        $placeSearchFormData = $this->getPlaceFormSearchData($city->id);

        foreach ($queryParams as $fieldName => $fieldValue) {
            if (isset($placeSearchFormData[$fieldName])) {
                $placeSearchFormData[$fieldName] = $fieldValue;
            }
        }

        $queryParams = array_merge($placeSearchFormData, $queryParams);
        # ./FlatSearchForm

        $searchModel = new PlaceSearch();
        $dataProvider = $searchModel->search($queryParams, $city->id);

        $dataProvider->query->asArray();
        $dataProvider->pagination->pageSize = false;
        $placesForMap = $dataProvider->getModels();

        $buttonSearchText = BusinessFilterSearch::getButtonText($dataProvider->getTotalCount(), $queryParams);
        if (Yii::$app->request->isAjax) {
            return $buttonSearchText;
        }

        $cuisine = Cuisine::find()->orderBy('name ASC')->all();
        $metroStation = MetroStation::find()->orderBy('name ASC')->all();

        $category = Category::findOne(['id' => Business::CATEGORY_PLACE]);
        $zoom = Zoom::find()->where(['city_id' => $city->id, 'category_id' => $category->id])->one();

        /**
         * @var array coordinates Временное хранилище координат для проверки дублей
         */
        $coordinates = [
            'lat' => [],
            'lng' => [],
        ];

        /**
         * Смещает координату ширину на $offset
         *
         * @param float $lat
         * @param float $offset
         * @return array
         */
        $fixLat = function ($lat, $offset = 0.000100) use (&$coordinates, &$fixLat)
        {
            return $coordinates['lat'][] = array_search($lat, $coordinates['lat'])  !== false  ? $fixLat($lat + $offset) : $lat;
        };

        /**
         * Смещает координату долготы на $offset
         *
         * @param float $lng
         * @param float offset
         * @return array
         */
        $fixLng = function ($lng, $offset = 0.000100) use (&$coordinates, &$fixLng)
        {
            return $coordinates['lng'][] = array_search($lng, $coordinates['lng']) !== false ? $fixLng($lng + $offset) : $lng;
        };

        $zoomScaleMap = ScaleMap::getZoom(ScaleMapInterface::RESTAURANT);
        $centerMapPosition = [$city->lat, $city->lng];
        $cityZoom = $zoom ?  $zoom->value : $zoomScaleMap;

        foreach ($placesForMap as $key => $place ) {
            $placemarkData[$key]['type'] = 'Feature';
            $placemarkData[$key]['id'] = $key;
            $placemarkData[$key]['geometry']['type'] = 'Point';
            $placemarkData[$key]['geometry']['coordinates'] = [$fixLat($place['lat']), $fixLng($place['lng'])];
            $placemarkData[$key]['properties']['balloonContentHeader'] = '<span style="font-size: 10px">' . $place['address'] . '</span>';
            $placemarkData[$key]['properties']['balloonContentBody'] =
                "<div class='' style='display:block; top: 65px;left: 55px;padding: 10px;width: 272px;border-radius: 0;'>" .
                "<a class='' href='" . Url::to(['listing', 'citySlug' => $place['business']['city']['slug'], 'placeSlug' => $place['slug']]) . "'>" .
                "<img src='". Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => isset($place['business']['businessPhotos'][0]) ? $place['business']['businessPhotos'][0]['path'] : '',
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true) . "' alt='" . $place['address'] . "'/>" .
                "<div class='h2 map_balloon_name'>" . $place['name'] . "<span class='paragraph-end'></span></div>" .
                "<div class='map_balloon_address'>" . $place['address'] . "</div>" .
                "<div class='map_balloon_time'>" . ($place['checkOpeningHours'] ?? "") . "</div>" .
                "</a>" .
                "</div>";
            $placemarkData[$key]['options']['preset'] = "islands#darkorangeStretchyIcon";
            $placemarkData[$key]['options']['iconColor'] = "#2874f0"; //синий цвет иконок
            $placemarkData[$key]['properties']['hintContent'] = $place['name'];
        }

        $placemarkData = [
            'type' => 'FeatureCollection',
            'features' => $placemarkData ?? []
        ];

        // Массив ID заведений добавленных в избранное
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn)
            ? $favoriteArray = json_decode($favBtn)
            : $favoriteArray = [];

        return $this->render('city-map-mobile', [
            'searchModel' => $searchModel,
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
            'city' => $city,
            'pagination' => $dataProvider->pagination,
            'cuisine' => $cuisine,
            'metroStation' => $metroStation,
            'favoriteArray' => $favoriteArray,
            'queryParams' => $queryParams,
            'zoom' => $zoom,
            'placeSearchFormData' => $placeSearchFormData,
            'category' => $category,
            'buttonSearchText' => $buttonSearchText,
        ]);
    }

    public function actionConfirm()
    {
        $token = Yii::$app->request->get('token');
        $status = Yii::$app->request->get('status');

        $model = TableReservation::findOne(['token' => $token]);
        if (!$model) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        if($model->status == 0 && isset($status) && !empty($status)) {
            if($status == 1 || $status == 2) {
                $model->updateAttributes([
                    'status' => $status,
                ]);
                
                // -----
                try {

                    // Отправляем SMS
                    $textMessage = ($status == 1) ? 'Ваш заказ принят.' : 'Ваш заказ отклонён.';
                    $userNumber = \common\models\SmsVerify::normalizeNumberBelarus($model->user_phone);
                    Yii::$app->sms->send($userNumber, $textMessage);

                } catch (\common\components\sms\adapter\AdapterException $e) {

                    $errorCode    = $e->getCode();
                    $errorMessage = $e->getMessage();

                    $warningMessage  = "Код ошибки: {$errorCode}. ";
                    $warningMessage .= "Текст ошибки: {$errorMessage}.";

                    // Логируем ошибку от сервиса SMS-рассылок
                    Yii::warning($warningMessage, 'SMS');
                }
                // -----
            }
        }
        
        return $this->render('confirm', ['model' => $model]);
    }

    public function actionListing($placeSlug)
    {
        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->actionListingMobile($placeSlug);
        }

        $place = Place::find()
            ->joinWith('business')
            ->where([
                'slug' => $placeSlug,
                'business.status' => [STATUS_INACTIVE, STATUS_ACTIVE]
            ])
            ->limit(1)
            ->one();

        if (!$place) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }
        
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $place->id])->one();
        
        $model = new TableReservation();
        
        // Если POST, то пишем в базу и отправляем почту.
        if ( $model->load(Yii::$app->request->post()) ) {
            
            // Очищаем куки.
            $cookies = Yii::$app->response->cookies;
            $cookies->remove('smsform-reservation_date');
            $cookies->remove('smsform-guests');
            
            // Запишем в БД.
            $model->place_id = $place->id;
            $model->ip = inet_pton(Yii::$app->request->userIP);
            $model->reservation_date = strtotime(Yii::$app->request->post('TableReservation')['reservation_date']);;
            $model->status = 0;
            $model->type_reservation = 0;
            $model->token = md5(date('d-m-y h-i-s').$place->name);
            
            if ($model->save()) {
                
                /**
                 * @see https://trello.com/c/LCQ8hDVF
                 */
                if (trim('info@weekend.by') == trim($place->email)) {
                    try {
                        Yii::$app->sms->send(375447302120, 'Сделали заказ у ресторана, где указана наша почта (info@weekend.by).');
                    } catch (SmsException $e) {
                        
                        // ловим и логируем ошибки
                        $errorCode    = $e->getCode();
                        $errorMessage = $e->getMessage();
                        
                        $warningMessage  = "Код ошибки: {$errorCode}. ";
                        $warningMessage .= "Текст ошибки: {$errorMessage}.";
                        
                        Yii::warning($warningMessage, 'SMS');
                    }
                }
            }
            
            try {
                
                // Отправка почты.
                $templates = [
                    'html' => 'reservation/html',
                    'text' => 'reservation/text',
                ];
                
                $params = [
                    'confirmUrl' => env('FRONTEND_URL') . '/place/confirm?token=',
                    'token' => $model->token,
                ];
                
                // Если стоит чекбокс наш Email, то отправляем на нашу почту
                $submitEmail = $place->our_email ? env('INFO_EMAIL') : $place->email;
                
                Yii::$app->mailer->compose($templates, $params)
                                 ->setSubject('Новый заказ')
                                 ->setTo($submitEmail)
                                 ->send();
                
            } catch (\Exception $e) {

                $errorCode    = $e->getCode();
                $errorMessage = $e->getMessage();
            
                $warningMessage  = "Код ошибки: {$errorCode}. ";
                $warningMessage .= "Текст ошибки: {$errorMessage}.";
                
                // Логируем ошибку, если почта не отправилась.
                Yii::warning($warningMessage, 'EMAIL');
                
                // Отправляем ошибку 500.
                throw new \yii\web\ServerErrorHttpException($errorMessage);
            }
            
            // Остановим выполнение остального кода.
            return false;
        }
        $menus = \common\models\Menu::find()
            ->where(['place_id' => $place->id, 'status' => STATUS_ACTIVE])
            ->with('menuSections.menuItems.menuPortions')
            ->all();

        $this->clicksAndViewsMetric($place);

        // Кол-во просмотров этого объявления с начала месяца
        $thisMonthViews = $this->getThisMonthViews($place);

        if (isset($modelBusiness->photos[0])) {
            $mainImage = $modelBusiness->photos[0];
            $blurClass = isset($mainImage->image_width) ? BlurHelper::getBlurClass($mainImage->image_width) : '';
        }else {
            $blurClass = '';
        }

        $businessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
        $businessViberPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->one();
        $businessWhatsAppPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->one();

        $businessPromos = BusinessPromo::find()
            ->where(['business_object_id' => $place->id])
            ->andWhere(['category_id' => Place::BUSINESS_CATEGORY])
            ->andWhere(['status' => STATUS_ACTIVE])
            ->orderBy(['order' => SORT_ASC])
            ->all()
        ;

        $video = Video::find()->where(['business_id' => $modelBusiness->id])->one();
        
        $this->view->registerJsVar('placeId', $place->id);
        
        return $this->render('listing', [
            'model' => $model,
            'modelBusiness' => $modelBusiness,
            'businessPhone' => $businessPhone,
            'businessViberPhone' => $businessViberPhone,
            'businessWhatsAppPhone' => $businessWhatsAppPhone,
            'place' => $place,
            'menus' => $menus,
            'blurClass' => $blurClass,
            'thisMonthViews' => $thisMonthViews,
            'businessPromos' => $businessPromos,
            'video' => $video,
        ]);
    }

    public function actionListingMobile($placeSlug)
    {
        $place = Place::find()
            ->joinWith('business')
            ->where([
                'slug' => $placeSlug,
                'business.status' => [STATUS_INACTIVE, STATUS_ACTIVE]
            ])
            ->limit(1)
            ->one();

        if (!$place) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $place->id])->one();

        $model = new TableReservation();

        // Если POST, то пишем в базу и отправляем почту.
        if ( $model->load(Yii::$app->request->post()) ) {

            // Очищаем куки.
            $cookies = Yii::$app->response->cookies;
            $cookies->remove('smsform-reservation_date');
            $cookies->remove('smsform-guests');

            // Запишем в БД.
            $model->place_id = $place->id;
            $model->ip = inet_pton(Yii::$app->request->userIP);
            $model->reservation_date = strtotime(Yii::$app->request->post('TableReservation')['reservation_date']);;
            $model->status = 0;
            $model->type_reservation = 0;
            $model->token = md5(date('d-m-y h-i-s').$place->name);

            if ($model->save()) {

                /**
                 * @see https://trello.com/c/LCQ8hDVF
                 */
                if (trim('info@weekend.by') == trim($place->email)) {
                    try {
                        Yii::$app->sms->send(375447302120, 'Сделали заказ у ресторана, где указана наша почта (info@weekend.by).');
                    } catch (SmsException $e) {

                        // ловим и логируем ошибки
                        $errorCode    = $e->getCode();
                        $errorMessage = $e->getMessage();

                        $warningMessage  = "Код ошибки: {$errorCode}. ";
                        $warningMessage .= "Текст ошибки: {$errorMessage}.";

                        Yii::warning($warningMessage, 'SMS');
                    }
                }
            }

            try {

                // Отправка почты.
                $templates = [
                    'html' => 'reservation/html',
                    'text' => 'reservation/text',
                ];

                $params = [
                    'confirmUrl' => env('FRONTEND_URL') . '/place/confirm?token=',
                    'token' => $model->token,
                ];

                // Если стоит чекбокс наш Email, то отправляем на нашу почту
                $submitEmail = $place->our_email ? env('INFO_EMAIL') : $place->email;

                Yii::$app->mailer->compose($templates, $params)
                                 ->setSubject('Новый заказ')
                                 ->setTo($submitEmail)
                                 ->send();

            } catch (\Exception $e) {

                $errorCode    = $e->getCode();
                $errorMessage = $e->getMessage();

                $warningMessage  = "Код ошибки: {$errorCode}. ";
                $warningMessage .= "Текст ошибки: {$errorMessage}.";

                // Логируем ошибку, если почта не отправилась.
                Yii::warning($warningMessage, 'EMAIL');

                // Отправляем ошибку 500.
                throw new \yii\web\ServerErrorHttpException($errorMessage);
            }

            // Остановим выполнение остального кода.
            return false;
        }
        $menus = \common\models\Menu::find()
            ->where(['place_id' => $place->id, 'status' => STATUS_ACTIVE])
            ->with('menuSections.menuItems.menuPortions')
            ->all();

        $this->clicksAndViewsMetric($place);

        // Кол-во просмотров этого объявления с начала месяца
        $thisMonthViews = $this->getThisMonthViews($place);

        if (isset($modelBusiness->photos[0])) {
            $mainImage = $modelBusiness->photos[0];
            $blurClass = isset($mainImage->image_width) ? BlurHelper::getBlurClass($mainImage->image_width) : '';
        }else {
            $blurClass = '';
        }

        $businessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
        $businessViberPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->one();
        $businessWhatsAppPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->one();

        $businessPromos = BusinessPromo::find()
            ->where(['business_object_id' => $place->id])
            ->andWhere(['category_id' => Place::BUSINESS_CATEGORY])
            ->andWhere(['status' => STATUS_ACTIVE])
            ->orderBy(['order' => SORT_ASC])
            ->all()
        ;

        $video = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        $this->view->registerJsVar('placeId', $place->id);

        return $this->render('listing-mobile', [
            'model' => $model,
            'modelBusiness' => $modelBusiness,
            'businessPhone' => $businessPhone,
            'businessViberPhone' => $businessViberPhone,
            'businessWhatsAppPhone' => $businessWhatsAppPhone,
            'place' => $place,
            'menus' => $menus,
            'blurClass' => $blurClass,
            'thisMonthViews' => $thisMonthViews,
            'businessPromos' => $businessPromos,
            'video' => $video,
        ]);
    }

    /**
     * Получает данные формы из куки, которые записываются для каждого
     * города при поиске объявлений в JS-скрипте ../web/js/PlaceSearchForm.js
     * 
     * @param int $cityId
     * @param int $placeTypeId
     * 
     * @return array
     */
    private function getPlaceFormSearchData($cityId)
    {
        $serializedData = filter_input(INPUT_COOKIE, 'place_search' . $cityId);
        
        if ($serializedData) {
            parse_str($serializedData, $placeFormSearchData);
            return array_filter($placeFormSearchData);
        }
        
        return [];
    }
}
