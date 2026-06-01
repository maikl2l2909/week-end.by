<?php
/* @var $this yii\web\View */
$this->registerJs('
    $(".count_clicks").click(function(){
       Cookies.set("redirect", true);
    })
');
?>
<h1>hotel/city</h1>

<p>
    You may change the content of this page by modifying
    the file <code><?= __FILE__; ?></code>.
</p>
