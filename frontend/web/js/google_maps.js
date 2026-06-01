$( document ).ready(function() {

    /**
     * Обработка поиска на карте GoogleMaps в личном кабинете
     * */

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
