$( document ).ready(function() {
    var count = 1;
    $('.phone2').addClass('hidden');
    $('.phone3').addClass('hidden');
    $('.phone4').addClass('hidden');
    $('.viberPhone').addClass('hidden');
    $('.whatsAppPhone').addClass('hidden');

    var add = $('.addPhone');
    add.on('click', function(){
        count ++;
        switch(count) {
            case 2:
                $('.phone2').removeClass('hidden');
                break;
            case 3:
                $('.phone3').removeClass('hidden');
                break;
            case 4:
                $('.phone4').removeClass('hidden');
                break;
        }
    });
    console.log('12345');
    var addViberPhone = $('.addViberPhone');
    addViberPhone.on('click', function () {
        if($('.viberPhone').parent().find('label').length == 0) {
            $('.viberPhone').parent().prepend('<label class="control-label" for="business-phone">Viber</label>');
        }
        $('.viberPhone').removeClass('hidden');
    });

    var addWhatsAppPhone = $('.addWhatsAppPhone');
    addWhatsAppPhone.on('click', function () {
        if($('.whatsAppPhone').parent().find('label').length == 0) {
            $('.whatsAppPhone').parent().prepend('<label class="control-label" for="business-phone">WhatsApp</label>');
        }
        $('.whatsAppPhone').removeClass('hidden');
    });

});