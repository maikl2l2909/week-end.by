$(function() {
    "use strict";

    //Make the dashboard widgets sortable Using jquery UI
    $(".connectedSortable").sortable({
        placeholder: "sort-highlight",
        connectWith: ".connectedSortable",
        handle: ".box-header, .nav-tabs",
        forcePlaceholderSize: true,
        zIndex: 999999
    }).disableSelection();
    $(".connectedSortable .box-header, .connectedSortable .nav-tabs-custom").css("cursor", "move");


    $('#button_search_place').on('click', function () {
        var geocoder = new google.maps.Geocoder();

        function codeAddress() {

            var address = document.getElementById('address').value;
            // var region = document.getElementById('region').value;
            geocoder.geocode( { 'address': address/* ,'region' : region*/}, function(results, status) {
                if (status == 'OK') {
                  var  lat = results[0].geometry.location.lat();
                  var  lng = results[0].geometry.location.lng();

                    var myMarker = new google.maps.Marker({
                        position: new google.maps.LatLng(lat,lng),
                        draggable: true
                    });

                    var mapOptions = {"center":new google.maps.LatLng(53.9124260000, 27.5838390000),"zoom":13};
                    var container = document.getElementById('gmap0-map-canvas');
                    container.style.width = '100%';
                    container.style.height = '540px';
                    var gmap0 = new google.maps.Map(container, mapOptions);

                    myMarker.setMap(gmap0);
                    gmap0.setCenter(myMarker.position);

                    document.getElementById("place-lat").value = myMarker.position.lat();
                    document.getElementById("place-lng").value = myMarker.position.lng();

                    google.maps.event.addListener(myMarker, 'dragend', function(evt) {
                        document.getElementById("place-lat").value = myMarker.position.lat();
                        document.getElementById("place-lng").value = myMarker.position.lng();
                    });

                } else {
                    alert('Geocode was not successful for the following reason: ' + status);
                }
            });
        }

        codeAddress();

    });
});

$(document).ready(function() {
    if($('#tablereservation-place_id').length > 0) {
        var reservation = $('#tablereservation-place_id');
        reservation.chosen({
            search_contains: true,
            placeholder_text_single: 'Выберите заведение...',
            no_results_text: 'Не найдено ниодного результата по запросу : '
        });
    }
});

$(document).ready(function () {
    $('#gridBusinessPromoTable .order input').change(function () {
        let businessPromoId = $(this).data('id');
        let businessPromoVal = $(this).val();

        var xhr = $.ajax({
            url: '/business-promo/update-order',
            type: 'post',
            dataType: 'json',
            data: {
                id: businessPromoId,
                value: businessPromoVal
            }
        });

        xhr.success(function (data) {
            if (data[0] != 200) {
                return alert(data[1]);
            }

            // ...
        }).error(function () {
            return alert('При обновлении товара произошла неизвестная ошибка.');
        });
    });
});

$('.sidebar-toggle').click(function () {
    if($('body').hasClass('sidebar-collapse'))
        document.cookie = 'menu=open; path=/;';
    else
        document.cookie = 'menu=close; path=/;';
});
