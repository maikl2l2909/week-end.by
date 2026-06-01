function setMapHeight() {
    var mapDifferenceHeight;
    if ($(window).width() <= 440) {
        mapDifferenceHeight = 150;
    } else {
        mapDifferenceHeight = 0;
    }
    $('#map-dynamic').css({
        height: $(window).height() - mapDifferenceHeight + 'px'
    });
}

setMapHeight(); // устанавливаем высоту окна при первой загрузке страницы
$(window).resize( setMapHeight ); //

ymaps.ready(init);

function init() {
    var myMap;

    if (!myMap) {
        myMap = new ymaps.Map('map-dynamic', {
            center: JSON.parse(centerMapPosition),
            zoom: cityZoom
        }, {
            searchControlProvider: 'yandex#search'
        }),
            objectManager = new ymaps.ObjectManager({
                // Чтобы метки начали кластеризоваться, выставляем опцию.
                clusterize: true,
                // ObjectManager принимает те же опции, что и кластеризатор.
                gridSize: 32,
                clusterDisableClickZoom: true
            });

        // Чтобы задать опции одиночным объектам и кластерам,
        // обратимся к дочерним коллекциям ObjectManager.
        objectManager.objects.options.set('preset', 'islands#darkorangeStretchyIcon');
        //objectManager.clusters.options.set('preset', 'islands#redClusterIcons');
        myMap.geoObjects.add(objectManager);

        objectManager.add(placemarkData);
    }
}