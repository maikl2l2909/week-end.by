$(function () {
    let cityId = $('#GeneralCityTitle').data('cityId');
    let placeTypeId = $('#GeneralCityTitle').data('placeTypeId');
    let filterName = 'place_search' + cityId + placeTypeId;
    
    $('#PlaceSearchForm').on('submit', function () {
        Cookies.set(filterName, $(this).serialize(), {expires: 1/24/2}); // на 30 мин
    });
});

$('#PlaceSearchForm').change(function () {

    $('#btnResult').html($('#btnPreloader').clone());

    $('#btnPreloader').addClass('active');
    $('#btnPreloader').attr('style', '');

    sendForm();
});

function sendForm() {
    var slug = $('#GeneralCityTitle').data('slug');

    $.ajax({
        type: "POST",
        url: '/' + slug,
        data: $("#PlaceSearchForm").serialize(), // serializes the form elements.
        success: function(data)
        {
            $('#btnResult').html(data);
        }
    });
}

// при сбросе фильтра удаляем cookie, которые хранят параметры поиска для формы
$('#clearSearchParams').on('click', function () {
    var cityID = $('#GeneralCityTitle').data('city-id');
    var placeTypeId = $('#GeneralCityTitle').data('place-type-id');
    Cookies.remove('place_search' + cityID + placeTypeId);
});
