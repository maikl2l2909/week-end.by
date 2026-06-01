<?php

use common\models\City;
use common\models\Hotel;
use yii\helpers\Html;

/* @var $model mixed|Hotel */
/* @var $city array|City|null */

?>
<div class="mdc-card grid-card">
    <div class="mdc-card__primary-action grid-card__primary-action mdc-ripple-upgraded" tabindex="0" style="--mdc-ripple-fg-size:210px; --mdc-ripple-fg-scale:2.34115; --mdc-ripple-fg-translate-start:-58.5px, -27.5625px; --mdc-ripple-fg-translate-end:70px, 60.4375px;">
        <?php echo Html::a('',
            ['listing', 'slug' => $model->slug, 'citySlug' => $city->slug],
            ['class' => 'count_clicks', 'target' => "_blank"]
        ) ?>
        <div class="mdc-card__media mdc-card__media--16-9 grid-card__media" style="background-image: url(&quot;<?php echo $model->backgroundImageURL ?>&quot;);"></div>
        <div class="grid-card__primary">
            <h2 class="grid-card__title mdc-typography mdc-typography--headline6"><?php echo $model->name ?></h2>
            <h3 class="grid-card__subtitle mdc-typography mdc-typography--subtitle2">by Kurt Wagner</h3>
        </div>
        <div class="grid-card__secondary mdc-typography mdc-typography--body2">Visit ten places on our planet that are undergoing the biggest changes today.</div>
    </div>
</div>
