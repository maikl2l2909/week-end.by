$(document).ready( function () {

    $("body").on("mouseover",".files li", function () {
        let input_name = $(this).find("input")[0].getAttribute("name"), number_photo = input_name.replace(/\D+/g,""),
            image_rotate = $(this).find("img")[0], valueRotate = $('input[name="Business[photos][' + number_photo + '][rotate]"]').val(),
            deg;
        valueRotate ? deg = parseInt(valueRotate) : deg = 0;

        if ($(this).find('input[name="Business[photos][' + number_photo + '][rotate]"]').length == 0) {
            $('<input>',{ 'name': 'Business[photos][' + number_photo + '][rotate]', 'value': 0, 'type': 'hidden' }).appendTo(this);
        }

        if ($(this).find('span[class="rotate glyphicon"]').length == 0) {
            $('<span>',{ 'data-toggle': 'modal', 'target': '#myModal', 'class': 'rotate glyphicon' }).appendTo(this);
        }

        $(this).on("click", ".rotate", function () {
            deg>180 ? deg=0 : deg+=90;
            image_rotate.setAttribute( 'style', 'transform: rotate('+ deg +'deg);' );
            $('input[name="Business[photos][' + number_photo + '][rotate]"]').val(deg);
        });
    });

    $("body").on("mouseover", ".files li", function () {
        $(this).find('.rotate').show();
    });

    $("body").on("mouseout", ".files", function () {
        $(this).find('.rotate').hide();
    });
});
