$('#property-metro_station_ids').chosen({
    placeholder_text_multiple: 'Выберите станции метро...'
}); // устарел, подлежит удалению (нужно везде заменить)

$('.ad_subway_station_ids').chosen({
    placeholder_text_multiple: 'Выберите станции метро...'
});


// fix
$('.chosen-container').css({
    width: '100%'
});
