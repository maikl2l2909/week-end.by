<?php

use common\models\Client;
use common\models\LongTermRental;
use common\models\UserProfile;
use frontend\assets\FrontendAsset;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use frontend\assets\PropertyPositionStatisticAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var $this yii\web\View
 * @var $property Property
 * @var string $numberOfRooms
 * @var string $subwayStations
 * @var \common\models\Property $property
 */

$this->title = $property->address;
PropertyPositionStatisticAsset::register($this);

    try {
        $this->registerCssFile(appendTimestamp('/css/long-term-rental-view.css'), [
            'depends' => FrontendAsset::class
        ]);
    } catch (InvalidConfigException $e) {
}
$clientModel = $property->business->client;
$userProfileModel = $clientModel ? UserProfile::findOne(['user_id' => $clientModel->user_id]) : null; ?>

<?php $this->params['cover-image-path'] = isset($property->business->businessPhotos[0]) ? $property->business->businessPhotos[0]['path'] : null ?>

<?php $this->params['city-slug'] = $property->business->city->slug ?>

<?php $this->params['city-name'] = $property->business->city->name ?>

<?php $this->params['location'] = $property->location() ?>

<?php $this->beginBlock('header') ?>
<?php echo Html::encode($property->address); ?>
<?php $this->endBlock() ?>

<?php $this->params['business_id'] = $property->business_id ?>

<?php $this->params['subway-station'] = implode(', ', array_column($metroStations,'name')) ?>

<?php $this->params['rooms'] = $property->rooms ?>

<?php $this->params['room-area'] = $property->room_area ?? null ?>

<?php $this->params['floor'] = $property->floor ?? null ?>

<?php $this->params['floors-number'] = $property->floors_number ?? null ?>

<?php $this->params['advance-payment-period'] = $property->advance_payment_period ?? null ?>

<?php $this->params['description'] = $property->description ?>

<?php $this->params['price'] = Yii::$app->formatter->asCurrency($property->price) ?>

<?php $this->params['price-description'] = ' за сутки' ?>

<?php $this->params['e-mail'] = $property->email ?? null ?>

<?php $this->params['guests'] = $property->guests ?? null ?>

<?php $this->params['gtag'] = 'gtag(\'event\', \'property_show_phones\', { \'event_category\': \'contact_view\'})' ?>

<?php $this->params['ym'] = 'yaCounter42383329.reachGoal(\'click_show_phone\')' ?>

<?php $this->params['seller-name'] = isset($property->owner_name) && !empty($property->owner_name) ? $property->owner_name : null ?>

<?php $this->params['client-year'] = $clientModel ? date("Y", $clientModel->created_at) : date("Y") ?>

<?php if($userProfileModel && isset($userProfileModel->avatar_base_url) && isset($userProfileModel->avatar_path)){
    $this->params['avatar'] = Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $userProfileModel->avatar_path,
        'w' => 40,
        'h' => 40,
        'fit' => 'crop',
    ], true);
} ?>

<?php $this->params['another_property_counter'] = $property->other_properties_status?>

<?php $this->params['another_property_client'] = $otherProperties?>

<?php $this->params['photos'] = $property->business->photos ?>

<?php $this->params['latitude'] = $property->lat ?>

<?php $this->params['longitude'] = $property->lng ?>

<?php $this->params['phones'] = $phones ?>

<?php $this->params['from_price'] = $property->from_price; ?>

<?php $this->params['video'] = $video ?? null; ?>

<?php $this->params['defaultDescription'] = !empty($defaultDescription) ? $defaultDescription : 'Снять квартиру на сутки в ' . $property->business->city->prepositional;