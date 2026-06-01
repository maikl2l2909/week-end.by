$(document).ready(function () {
/*
* Текст кнопки при открытии/закрытии спойлера
*/
    var collapse_content = $('.group-filter-links');
    var collapse_button  = $('.filter-links-button__text');
    var collapse_list    = $('.random-filter-links__list');

    collapse_content.on('show.bs.collapse', function () {
        collapse_button.text('Меньше');
        collapse_list.fadeOut();
    });

    collapse_content.on('hide.bs.collapse', function () {
        collapse_button.text('Ещё фильтры');
        collapse_list.fadeIn();
    });
});
        
/////////////////////////////////////////
///// ВЕРИФИКАЦИЯ ФОРМЫ ПО SMS-КОДУ /////
/////////////////////////////////////////

// Шаг 1: заполнение полей "Когда" и "Гостей"

// Проверяем заполненость "Даты резерва"
$('.smsSendForm-step1').on('dp.change', function () {
    
    // Если "Дата резерва" заполнена, то снимаем с кнопки отправки формы disabled
    var reservationDateValue = $('#tablereservation-reservation_date').val();
    // $('.smsSendButton-step1').prop('disabled', (reservationDateValue) ? false : true);
    
    // Если "Дата резерва" заполнена, то разрешаем открыть модальные окно
    if (reservationDateValue) {
        $('.smsSendButton-step1').attr({
            'data-toggle': 'modal',
            'data-target': '#reservation-modal'
        });
    } else {
        $('.smsSendButton-step1').removeAttr('data-toggle');
        $('.smsSendButton-step1').removeAttr('data-target');
    }
    
    // И делаем кнопку "Заказать столик" активной
    smsSendButton.text('Заказать столик').prop('disabled', false);
    
    // Скрываем сообщения
    hideFormMessages();

// Скрываем сообщения при изменении "Гостей"
}).on('change', function () {
    
    // И делаем кнопку "Заказать столик" активной
    smsSendButton.text('Заказать столик').prop('disabled', false);
    
    // Скрываем сообщения
    hideFormMessages();

// Отменяем отправку формы и появляется модальное окно (шаг 2)
}).on('beforeSubmit', function (e) {
    e.preventDefault();
    return false;
});

// Очистка сообщений под кнопкой "Подтвердить"
function hideFormMessages()
{
    $('.result-reservation, .error-reservation, .server-error-reservation, .wait-reservation').fadeOut();
}

// Шаг 2: заполнение полей "Имя" и "Телефон" и отправка формы через AJAX

var smsSendForm      = $('.smsSendForm');
var smsFormNumber    = $('#tablereservation-user_phone');
var smsFormCode      = $('#smsFormCode');
var smsCodeContainer = $('#smsCodeContainer');
var smsSendButton    = $('.smsSendButton');

function sendSmsCode(userNumber)
{
  var xhr = $.ajax({
    url: '/sms/send',
    type: 'post',
    dataType: 'json',
    data: {
      number: userNumber,
      
      // ДЛЯ СЕССИИ
      user_name: $('#tablereservation-user_name').val(),
      user_phone: $('#tablereservation-user_phone').val(),
      reservation_date: $('#tablereservation-reservation_date').val(),
      guests: $('#tablereservation-guests').val()
    }
  });
  
  return xhr;
}

function verifySmsCode(userNumber, userCode)
{
  var xhr = $.ajax({
    url: '/sms/verify',
    type: 'post',
    dataType: 'json',
    data: {
      number: userNumber,
      code: userCode
    }
  });
  
  return xhr;
}

function getUserNumber()
{
  return smsFormNumber.val();
}

function getUserCode()
{
  return smsFormCode.val();
}

function saveFormData()
{
  var xhr = $.ajax({
    url: smsSendForm.attr('action'),
    type: 'POST',
    data: $('.smsSendForm, .smsSendForm-step1').serialize(),
    success: function() {
      $('.result-reservation').fadeIn();
    },
    error: function () {
      $('.server-error-reservation').fadeIn();  
    }
  });
  
  return xhr;
}

if ( // Когда заполнены все поля в форме, кроме SMS-кода.
  $('#tablereservation-user_name').val() &&
  $('#tablereservation-user_phone').val() &&
  $('#tablereservation-reservation_date').val() &&
  $('#tablereservation-guests').val()
) {
  smsCodeContainer.show();
  smsSendButton.text('Подтвердить').prop('disabled', true);
}

// Когда пользователь ввёл SMS-код, то
// разрешаем нажать на кнопку "Подтвердить".
// При нажатии на Enter форма не отправится, т. к.
// поле ввода кода ещё пустое.
smsFormCode.keyup(function () {
  smsCodeContainer.removeClass('has-error');
  smsSendButton.prop('disabled', getUserCode() ? false : true);
  $('.wait-reservation').fadeOut();
});

smsSendForm.on('beforeSubmit', function (e) {
  e.preventDefault();
    
  // Когда пользователь заполнил поле с SMS-кодом.
  if ( getUserCode() ) {
    
    var verifyRequest = verifySmsCode( getUserNumber(), getUserCode() );
    
    verifyRequest.done(function (verifyResult) {
      if (verifyResult.status !== 200) {

        $('#smsCodeContainer').addClass('has-error');
        $('#smsCodeContainer .help-block').text(verifyResult.message);
        return;
      }

      // отслеживание конверсий на google adwords после успешного бронирования
      goog_report_conversion_sms_confirmed('#');

      // отслеживание коверсий на Yandex.Metrika после успешного бронирования
      yaCounter42383329.reachGoal('successful_reservation');

      saveFormData();
        
      smsCodeContainer.hide();
      smsSendButton.text('Бронировать').prop('disabled', true); // Делаем кнопку неактивной
      smsFormCode.val('');
      $('#smsCodeContainer .help-block').text('');
      
      return false;
    }).fail(function () {
      $('.server-error-reservation').fadeIn();
      return false;
    });

  // Когда поле SMS-кода пустое.
  } else {
      
    // Предотвращаем повторную отправу SMS,
    // когда пользователь увидел поле ввода.
    if ( !smsCodeContainer.is(':hidden') ) {
      return;
    }
      
    var sendRequest = sendSmsCode( getUserNumber() );
    
    sendRequest.done(function (sendResult) {
      if (sendResult.status !== 200) {
        
        // Когда возникнет ошибка у сервиса SMS-рассылки.
        // Номер телефона валидируется в common/models/TableReservation.php
        if (sendResult.status === 500) {
          $('.error-reservation').fadeIn();
          return;
        }
        
        $('.error-reservation').text(sendResult.message).fadeIn();
        return;
      }
      
      smsCodeContainer.show();
      smsSendButton.text('Подтвердить').prop('disabled', true);
      $('.result-reservation').hide();
      $('.wait-reservation').fadeIn();
    }).fail(function () {
      $('.server-error-reservation').fadeIn();
      return false;
    });
  }
  
  return false;
  
// Скрываем сообщения при изменении "Имя" или "Телефон"
}).on('change', function () {
    
    // Скрываем сообщения
    hideFormMessages(); 
});


///////////////////////////////////////
// ОТПРАВИТЬ SMS НА ПОЛУЧЕНИЕ СКИДКИ //
///////////////////////////////////////

$('#discount--form').submit(function (e) {
    e.preventDefault();
    
    $.ajax({
        url: '/sms/discount',
        type: 'post',
        dataType: 'json',
        data: {
            place_id: $('#discount--phone').data('place_id'),
            phone: $('#discount--phone').val()
        }
    }).success(function (data) {
        if (true != data) {
            $('.discount--error').html(data.message).fadeIn();
            
            return false;
        }
        
        $('#discount--modal .modal-body').css({
            'font-weight': 'bold',
            'color': '#3c763d'
        }).html('В течение 30 секунд на указанный номер телефона ' +
                'придёт SMS-сообщение, которое нужно показать официанту.');
    });
});

// lightBox галерея в товаре
$(document).on('click', '[data-toggle="lightboxGallery"]', function(event) {
    event.preventDefault();
    $(this).ekkoLightbox();
});