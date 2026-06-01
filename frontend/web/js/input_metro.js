$(function() {
    $('#business-city_id').change(function() {
        if ($(this).val() != 1) {
            $('#metro-input').hide();
        } else {
            $('#metro-input').show();
        }
    });
});