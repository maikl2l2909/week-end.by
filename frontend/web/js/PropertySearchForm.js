$(function () {
    let cityId = $('#GeneralCityTitle').data('cityId');
    let filterName = 'property_search' + cityId;
    
    $('#PropertySearchForm, #filterForm').on('submit', function () {
        Cookies.set(filterName, $(this).serialize(), {expires: 1/24/2}); // на 30 мин
    });
});

$('#PropertySearchForm').change(function () {

    if( $('.bootstrap-select').change(function () {  return false; })) // if для точо чтобы не обновлялась кнопка поиска при событии keydown которое вызывает событие change
    {
        $('#btnResult').html($('#btnPreloader').clone());

        $('#btnPreloader').addClass('active');
        $('#btnPreloader').attr('style', '');

        sendForm();
    }

});

function sendForm() {
    var slug = $('#GeneralCityTitle').data('slug');

    $.ajax({
        type: "POST",
        url: '/' + slug,
        data: $("#PropertySearchForm").serialize(), // serializes the form elements.
        success: function(data)
        {
            $('#btnResult').html(data);
        }
    });
}

// при сбросе фильтра удаляем cookie, которые хранят параметры поиска для формы
$('#clearSearchParams').on('click', function () {
    var cityID = $('#GeneralCityTitle').data('city-id');
    Cookies.remove('property_search' + cityID);
});