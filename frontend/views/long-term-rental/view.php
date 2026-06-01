<?php

use common\models\Client;
use common\models\LongTermRental;
use common\models\UserProfile;
use frontend\assets\FrontendAsset;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var $this yii\web\View
 * @var $model LongTermRental
 * @var string $numberOfRooms
 * @var string $subwayStations
 */

$this->title = $model->id;

    try {
        $this->registerCssFile(appendTimestamp('/css/long-term-rental-view.css'), [
            'depends' => FrontendAsset::class
        ]);
    } catch (InvalidConfigException $e) {
}
$clientModel = Client::findOne($model->business->client_id);
$userProfileModel = $clientModel ? UserProfile::findOne(['user_id' => $clientModel->user_id]) : null; ?>

<?php $this->params['cover-image-path'] = isset($model->business->businessPhotos[0]) ? $model->business->businessPhotos[0]['path'] : null ?>

<?php $this->params['city-slug'] = $model->business->city->slug ?>

<?php $this->params['city-name'] = $model->business->city->name ?>

<?php $this->beginBlock('header') ?>
<?php echo $numberOfRooms. ', ' . Html::encode($model->address); ?>
<?php $this->endBlock() ?>

<?php $this->params['location'] = $model->location() ?>

<?php $this->params['business_id'] = $model->business_id ?>

<?php $this->params['subway-station'] = $subwayStations ?>

<?php $this->params['rooms'] = $model->rooms ?>

<?php $this->params['room-area'] = $model->room_area ?>

<?php $this->params['floor'] = $model->floor ?>

<?php $this->params['floors-number'] = $model->floors_number ?>

<?php $this->params['advance-payment-period'] = $model->advance_payment_period ?>

<?php $this->params['description'] = $model->description ?>

<?php $this->params['price'] = Yii::$app->formatter->asCurrency($model->price) ?>

<?php $this->params['price-description'] = ' в месяц' ?>

<?php $this->params['gtag'] = 'gtag(\'event\', \'long_term_rentals_show_phones\', { \'event_category\': \'contact_view\'})' ?>

<?php $this->params['ym'] = 'yaCounter42383329.reachGoal(\'LONG_TERM_RENTALS_SHOW_PHONES\')' ?>

<?php $this->params['seller-name'] = $clientModel ? $clientModel->company_name : null ?>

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

<?php $this->params['photos'] = $model->business->photos ?>

<?php $this->params['latitude'] = $model->lat ?>

<?php $this->params['longitude'] = $model->lng ?>

<?php $this->params['phones'] = $phones ?>

<?php $this->params['video'] = $video ?? null; ?>

<?php $this->params['defaultDescription'] = !empty($defaultDescription) ? $defaultDescription : 'Снять квартиру на длительный срок в ' . $model->business->city->prepositional;
