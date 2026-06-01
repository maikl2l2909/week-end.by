$(function () {
    $('.show_phones').on('click touch', function () {
        $.ajax({
            url: '/place-position-statistic-update-clicks',
            dataType: 'json',
            type: 'post',
            data: {placeId: placeId}
        });
    });
});
