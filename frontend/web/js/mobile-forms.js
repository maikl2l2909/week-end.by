$(document).ready(function() {
    $("nav").append($("#filter > button").clone());
    $("nav .mdc-button").addClass('btn-filter-menu');
    $(".btn-filter-menu").hide();
});
$(window).scroll(function(){
    if($("html").scrollTop() > $("#filter > button").offset().top) {
        $(".btn-filter-menu").show();
    } else {
        $(".btn-filter-menu").hide();
    }
});
$(".add").on("click", function(){
    let intInputValue = parseInt($(this).parent().find("input").val());
    if (!Number.isInteger(intInputValue)) {
        intInputValue = 1;
    }
    $(this).parent().find("input").val(intInputValue+1).change();
    if(intInputValue > 0)
        $(this).parent().find(".sub").removeClass("disabled");
});
$(".sub").on("click", function(){
    let intInputValue = parseInt($(this).parent().find("input").val());
    if (!Number.isInteger(intInputValue)) {
        intInputValue = 1;
    }
    if(intInputValue > 1)
        $(this).parent().find("input").val(intInputValue-1).change();
    if(intInputValue <= 2)
        $(this).parent().find(".sub").addClass("disabled");
});
