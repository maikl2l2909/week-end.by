$( document ).ready(function() {

    var myMap,
        myPlacemark;

    if (typeof myMap === "undefined") {

        // Дождёмся загрузки API и готовности DOM.
        ymaps.ready(init);

        function init () {
            // Создание экземпляра карты и его привязка к контейнеру с
            // заданным id ("yandex-map").
            myMap = new ymaps.Map("yandex-map", {
                // При инициализации карты обязательно нужно указать
                // её центр и коэффициент масштабирования.
                center: [textJsLat, textJsLng],
                zoom: 13,

            }, {
                searchControlProvider: "yandex#search"
            });

            myPlacemark = new ymaps.Placemark([textJsLat, textJsLng], {}, {
                draggable: true
            });

            document.getElementById("place-lat").value = myPlacemark.geometry.getCoordinates()[0];
            document.getElementById("place-lng").value = myPlacemark.geometry.getCoordinates()[1];

            myPlacemark.events.add("dragend", function (e) {
                coords = this.geometry.getCoordinates();
                document.getElementById("place-lat").value = coords[0];
                document.getElementById("place-lng").value = coords[1];
            }, myPlacemark);

            myMap.geoObjects.add(myPlacemark);
        }
    }

    /**
     * Обработка поиска на карте YandexMaps в личном кабинете
     * */

    $('#button_search_place').on('click', function () {

        function codeAddress() {
            var address = document.getElementById('address').value;

            ymaps.geocode(address, {
                /**
                 * Опции запроса
                 * @see https://api.yandex.ru/maps/doc/jsapi/2.1/ref/reference/geocode.xml
                 */
                // Сортировка результатов от центра окна карты.
                // boundedBy: myMap.getBounds(),
                // strictBounds: true,
                // Вместе с опцией boundedBy будет искать строго внутри области, указанной в boundedBy.
                // Если нужен только один результат, экономим трафик пользователей.
                results: 1
            }).then(function (res) {
                // Выбираем первый результат геокодирования.
                var firstGeoObject = res.geoObjects.get(0),
                    // Координаты геообъекта.
                    coords = firstGeoObject.geometry.getCoordinates(),
                    // Область видимости геообъекта.
                    bounds = firstGeoObject.properties.get('boundedBy');


                firstGeoObject.options.set('preset', 'islands#darkBlueDotIconWithCaption');
                firstGeoObject.options.set('draggable', true);
                // Получаем строку с адресом и выводим в иконке геообъекта.
                firstGeoObject.properties.set('iconCaption', firstGeoObject.getAddressLine());

                // Добавляем первый найденный геообъект на карту.
                myMap.geoObjects.add(firstGeoObject);
                // Масштабируем карту на область видимости геообъекта.
                myMap.setBounds(bounds, {
                    // Проверяем наличие тайлов на данном масштабе.
                    checkZoomRange: true
                });

                document.getElementById("place-lat").value = firstGeoObject.geometry.getCoordinates()[0];
                document.getElementById("place-lng").value = firstGeoObject.geometry.getCoordinates()[1];

                firstGeoObject.events.add("dragend", function (e) {
                    coords = this.geometry.getCoordinates();
                    document.getElementById("place-lat").value = coords[0];
                    document.getElementById("place-lng").value = coords[1];
                }, firstGeoObject);
            });
        }
        codeAddress();
    });

});
