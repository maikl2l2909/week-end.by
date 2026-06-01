$(window).on('load', function() {
   if ($(window).width() > '767'){
       $('.listings').show();
       $('.city-map').show();
   }

    var statusBtn = Cookies.get('statusBtn');

    if ($(window).width() <= '767'){
       if (statusBtn == 'listBtnDown' || statusBtn == null)
        $('.city-map').hide();
    }

    var tab1 = $('.tab-1');
    var tab2 = $('.tab-2');

    tab1.on('click', function(){
        tab2.removeClass('tab-active');
        tab1.addClass('tab-active');
        $('.listings').show();
        //$('.pagination-hide').show();
        $('.city-map').hide();
        //$('.city-map-phone').hide();
        Cookies.set('statusBtn', 'listBtnDown');
    });
    tab2.on('click', function(){
        tab1.removeClass('tab-active');
        tab2.addClass('tab-active');
        $('.city-map').show();
        $('.listings').hide();
        //$('.pagination-hide').hide();
        //$('.city-map-phone').show();
        Cookies.set('statusBtn', 'mapBtnDown');
    });
});