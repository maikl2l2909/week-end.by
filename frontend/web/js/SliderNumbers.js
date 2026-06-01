$(".photoNumber .slider").on("beforeChange", function(event, slick, currentSlide, nextSlide) {
    $(".slick-number span").text(nextSlide + 1);
});