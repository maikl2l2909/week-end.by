$(document).ready(function(){
    $('.show_phones').on('click touch', function(event){
        event.preventDefault();
        if($(this).data('hidenBtn')) {
            $('.phone_blur').hide();
            $(this).hide();
        } else {
            $(this).removeClass('show_phones');
        }
        var id = $(this).data('id');
        $.ajax({
            url: '/property/phone',
            type: 'post',
            data: {
                'id': id
            }
        });
    });
});