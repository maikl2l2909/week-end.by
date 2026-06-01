let opened = [];

function get_cookie(cookie_name) {
    let results = document.cookie.match ( '(^|;) ?' + cookie_name + '=([^;]*)(;|$)' );
    if (results)
        return (unescape(results[2]));
    else
        return null;
}

$(document).ready( function () {
    get_cookie('opened').split(',').forEach(function(item){
        $('#'+item).addClass('in');
    });
    $('.tableFixHead').scrollTop($('#'+get_cookie('opened').split(',')[0]).position().top-245);
});

$('.btn-period').click(function (){
    let opened = [];
    for(let i = 0; i < ($('.in').length); i++){
        opened.push($('.in')[i].getAttribute('id'));
    }
    document.cookie = 'opened='+opened;
});
