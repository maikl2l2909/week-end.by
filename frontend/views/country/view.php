<?php
/* @var $this yii\web\View */
?>
<h1>country/view</h1>

<p>
    You may change the content of this page by modifying
    the file <code><?= __FILE__; ?></code>.
</p>
<?php foreach ($cities as $city) {
    echo \yii\helpers\Html::a($city->name, ['city/view', 'slug' => $city->slug]);
} ?>