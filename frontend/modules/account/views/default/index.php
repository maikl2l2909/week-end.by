<?php

use common\models\Business;
use frontend\assets\AccountAsset;
use yii\helpers\Html;

$this->title = 'Личный кабинет';

$this->registerCssFile(appendTimestamp('/css/account-default-index.css'), [
    'depends' => AccountAsset::class
]);
?>
<div class="account-default-index">



</div>
