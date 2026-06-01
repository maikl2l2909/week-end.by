<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

$this->title = $name;
?>
<div class="site-error">

    <div class="alert alert-danger" style="margin-top: 30px;">
        <?php echo nl2br(Html::encode($message)) ?>
    </div>

    <p>
        Если вы хотите продолжить выбор услуги, нажмите <?= Html::a('сюда', \yii\helpers\Url::home()) ?>
    </p>
    <p>
        Если у вас возник вопрос, вы его можете задать <?= Html::a('здесь', \yii\helpers\Url::to(['site/contact'])) ?>
    </p>

</div>
