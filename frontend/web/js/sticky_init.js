if (window.innerWidth >= 1200 ) {
    $( window ).on('load', function()
	{
		var elem = $('#sticky'); // наш элемент
		elem.css('width', elem.width()); // фиксируем ширину
		var elem_height = elem.height(); // высота элемента
		var menu_height = $('.navbar-fixed-top').height() + 10; // высота плавающего меню, для отступа
	    var offset = elem.offset(); // координаты нашего элемента
	    var offset_top = offset.top - menu_height; // когда блок должен прилипнуть
	    window.onscroll = function()
		{
	    	var parent_height = elem.parent().parent().height();
	  		var scrolled = window.pageYOffset || document.documentElement.scrollTop;
            var bottom_breakpoint = parent_height + offset.top - elem_height - menu_height - 20; // на каком расстоянии плавающий блок должен остановиться
            if (scrolled > offset_top) {
	  			if (scrolled > bottom_breakpoint) {
	  				elem.css({
	  					'position': 'absolute',
	  					'top': 'auto',
	  					'bottom': '0px'
	  				});
	  			} else {
		  			elem.css({
	  					'position': 'fixed',
	  					'top': '74px',
	  					'bottom': 'auto'
	  				});
		  		}
	  		} else {
	  			elem.css({
	  				'position': 'static',
	  				'top': '0px',
	  				'bottom': 'auto'
	  			});
	  		}
		}
	});
}