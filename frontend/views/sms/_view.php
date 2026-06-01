<form id="smsSendForm" action="/foo/bar" method="post">
  <input type="hidden" name="<?= Yii::$app->request->csrfParam; ?>" value="<?= Yii::$app->request->getCsrfToken(); ?>">

  <p>
    <label for="smsFormNumber">Номер телефона:</label> <input id="smsFormNumber" name="number" value="+375">
  </p>
  
  <p id="smsCodeContainer" style="display: none;">
    <label for="smsFormCode">SMS-код:</label> <input id="smsFormCode" autocomplete="off">
  </p>

  <button id="smsSendButton">Забронировать</button>
</form>
