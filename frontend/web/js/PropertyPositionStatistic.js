$(function () {
    $('.show_phones').on('click touch', function () {
        $.ajax({
            url: '/property-position-statistic-update-clicks',
            dataType: 'json',
            type: 'post',
            data: {propertyId: propertyId}
        });
    });
});
