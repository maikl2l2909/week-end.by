<?php

namespace frontend\controllers;

use common\models\Business;
use common\models\City;
use common\models\ExchangeRatesDaily;
use common\models\Homestead;
use common\models\Hotel;
use common\models\LongTermRental;
use common\models\Place;
use common\models\PlaceType;
use common\models\Property;
use common\models\Stomatology;
use frontend\models\search\PlaceSearch;
use Yii;
use yii\helpers\Url;use yii\web\NotFoundHttpException;

class CityController extends \yii\web\Controller
{
    /**
     * Displays a single City model.
     * @param string $citySlug
     * @throws NotFoundHttpException
     * @return mixed
     */
    public function actionIndex($citySlug)
    {
        if (isset($citySlug) && !empty($citySlug)) {
            $city = City::find()
                ->where(['slug' => $citySlug])
                ->one();
        }
        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        //Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $id])->one();
        $randomProperties = Property::find()
            ->where(['business.status' => STATUS_ACTIVE])
            ->andWhere(['business.city_id' => $city->id])
            ->orderBy(['fix_on_first_position' => SORT_DESC])
            ->addOrderBy('rand()')
            ->joinWith(['business', 'business.businessPhotos', 'business.city', 'business.videos'])
            ->groupBy('property.id')
            ->limit(4)
            ->all();
        
        $randomRestaurants = Place::find()
            ->where(['business.status' => STATUS_ACTIVE, 'place_type_id' => PlaceType::RESTAURANT])
            ->andWhere(['business.city_id' => $city->id])
            ->andWhere(['<', 'position', 1500])
            ->orderBy(['fix_on_first_position' => SORT_DESC])
            ->addOrderBy('RAND()')
            ->joinWith(['business', 'business.businessPhotos', 'business.openingHours', 'business.city', 'business.videos'])
            ->groupBy('place.id')
            ->limit(4)
            ->all();
        
        $randomCafes = Place::find()
            ->where(['business.status' => STATUS_ACTIVE, 'place_type_id' => PlaceType::CAFE])
            ->andWhere(['business.city_id' => $city->id])
            ->andWhere(['<', 'position', 1500])
            ->orderBy(['fix_on_first_position' => SORT_DESC])
            ->addOrderBy('RAND()')
            ->joinWith(['business', 'business.businessPhotos', 'business.openingHours', 'business.city', 'business.videos'])
            ->groupBy('place.id')
            ->limit(4)
            ->all();
        
        $randomStomatology = Stomatology::find()
            ->where(['business.status' => STATUS_ACTIVE])
            ->andWhere(['business.city_id' => $city->id])
            ->orderBy('rand()')
            ->joinWith(['business', 'business.businessPhotos'])
            ->groupBy('stomatology.id')
            ->limit(4)
            ->all();

        $randomHomestead = Homestead::find()
            ->where(['business.status' => STATUS_ACTIVE])
            ->andWhere(['business.city_id' => $city->id])
            ->orderBy('rand()')
            ->joinWith(['business', 'business.businessPhotos', 'business.city', 'business.videos'])
            ->groupBy('homestead.id')
            ->limit(4)
            ->all();

        $hotels = Hotel::find()
            ->where(['business.status' => STATUS_ACTIVE])
            ->andWhere(['business.city_id' => $city->id])
            ->orderBy('rand()')
            ->joinWith(['business', 'business.businessPhotos', 'business.city'])
            ->groupBy('hotel.id')
            ->limit(4)
            ->all();

        $longTermRentals = LongTermRental::find()
            ->where(['business.status' => STATUS_ACTIVE])
            ->andWhere(['business.city_id' => $city->id])
            ->orderBy('rand()')
            ->joinWith(['business', 'business.businessPhotos', 'business.city', 'business.videos'])
            ->groupBy('long_term_rental.id')
            ->limit(4)
            ->all();

        $currencyTable = ExchangeRatesDaily::find()->asArray()->indexBy('code')->all();
        if (isset($_COOKIE['currency']) && array_key_exists($_COOKIE['currency'], $currencyTable)) {
            Yii::$app->formatter->currencyCode = $_COOKIE['currency'];
            $exchangeRate = $currencyTable[$_COOKIE['currency']]['value'];
        } else {
            $exchangeRate = 1;
        }

        // Массив ID заведений добавленных в избранное
        $favBtn = filter_input(INPUT_COOKIE, 'favBtn');
        !empty($favBtn)
            ? $favoriteArray = json_decode($favBtn)
            : $favoriteArray = [];

        $this->view->params['currencyTable'] = $currencyTable;

        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->render('index-mobile', [
                'city' => $city,
                'properties' => $randomProperties,
                'cafes' => $randomCafes,
                'restaurants' => $randomRestaurants,
                'stomatology' => $randomStomatology,
                'homesteads' => $randomHomestead,
                'favoriteArray' => $favoriteArray,
                'exchangeRate' => $exchangeRate
            ]);
        }

        return $this->render('index', [
            'city' => $city,
            'properties' => $randomProperties,
            'cafes' => $randomCafes,
            'restaurants' => $randomRestaurants,
            'stomatology' => $randomStomatology,
            'homesteads' => $randomHomestead,
            'hotels' => $hotels,
            'longTermRentals' => $longTermRentals,
            'favoriteArray' => $favoriteArray,
            'exchangeRate' => $exchangeRate
        ]);
    }


    public function actionView($slug)
    {
        $city = City::find()->where(['slug' => $slug])->one();
        if (!$city) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $searchModel = new PlaceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $city->id);
        $dataProvider->pagination->pageSize = $city->ads_per_page;
        $dataProvider->sort->defaultOrder = [
            // 'position' => SORT_ASC,
            // 'viewed_at' => SORT_ASC,
        ];

        // returns an array of Place objects
        $places = $dataProvider->getModels();
        
        return $this->render('view', [
            'city' => $city,
            'places' => $places,
        ]);
    }

}
