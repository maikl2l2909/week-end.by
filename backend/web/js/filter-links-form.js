$(document).ready(function () {
    
    // 1 //
    function createCityList(cityID)
    {
        // 1.1 //
        $.ajax({
            url: '/filter-links/district-list',
            dataType: 'json',
            data: {
                city_id: cityID
            },
            success: function (data) {

                // 1.3 //
                var targetSelect = $('#filterlinks-q-citydistrictsandneighbourhoods');

                targetSelect.find('optgroup').remove();

                $.each(data, function (id, name) {
                    targetSelect.append('<optgroup label="' + id + '"></optgroup>');

                    $.each(name, function (k, v) {
                        $('optgroup[label="' + id + '"]').append('<option value="' + k + '">' + v + '</option>');
                    });
                });
            },
        
        // 1.2 //
        });
    }
    
    // 2 //
    var groupListContainer = $('#select-group-list');
    var groupListSelect = $('#filterlinks-group_id');
    var categoryList = $('#filterlinks-category_id');
    var cityList = $('#filterlinks-city_id');
    
    // 3 //
    var propertyType = 1;
    var placeType = 2;
    var longTermRental = 7;

    // 4 //
    if ( categoryList.val() ) {
        groupListContainer.show();
        
        if (categoryList.val() == propertyType) {
            $('#guests-query-param').show();
            $('#rooms-query-param').show();
            $('#cityDistrictsAndNeighbourhoods-query-param').show();
            $('#metro_station_id-query-param').show();
        } else if (categoryList.val() == placeType) {
            $('#place-query-params').show();
            $('#metro_station_id-query-param').show();
        } else if (categoryList.val() == longTermRental) {
            $('#rooms-query-param').show();
            $('#cityDistrictsAndNeighbourhoods-query-param').show();
            $('#metro_station_id-query-param').show();
        }
    }
    
    // 5 //
    categoryList.change(function () {
        
        // 5.1 //
        var selectBusinessType = $(this).val();
        
        // 5.2 //
        $.ajax({
            url: '/filter-links/group-list',
            dataType: 'json',
            data: {
                category_id: selectBusinessType
            },
            success: function (data) {

                // 5.4 //
                groupListSelect.find('option').remove();
                groupListSelect.append('<option value="">Выберите группу...</option>');

                $.each(data, function (id, name) {
                    groupListSelect.append('<option value="' + id + '">' + name + '</option>');
                });

                groupListContainer.show();
            },
        // 5.3 //
        });
        
        if ( cityList.val() ) {
            createCityList( cityList.val() );
        }
        
        // 6 //
        $('.query-params-builder').hide();
        
        if (selectBusinessType == propertyType) {
            $('#guests-query-param').show();
            $('#rooms-query-param').show();
            $('#cityDistrictsAndNeighbourhoods-query-param').show();
            $('#metro_station_id-query-param').show();
        } else if (selectBusinessType == placeType) {
            $('#place-query-params').show();
            $('#metro_station_id-query-param').show();
        } else if (selectBusinessType == longTermRental) {
            $('#rooms-query-param').show();
            $('#cityDistrictsAndNeighbourhoods-query-param').show();
            $('#metro_station_id-query-param').show();
        }
    });
    
    // 7 //
    cityList.change(function () {
        createCityList( $(this).val() );
    });
});
