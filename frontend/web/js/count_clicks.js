$(document).ready(function () {
    $(".count_clicks").click(function () {
        Cookies.set("redirect", true);

        let click_position = $(this).data('click_position');
        Cookies.set("click_position", click_position);
    });
});