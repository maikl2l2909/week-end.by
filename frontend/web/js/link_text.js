// Удаление куки на случай, если setcookie() не отработало
Cookies.remove('link_text');

// Запись текста ссылки в куку по клику
$('.random-filter-links__link, .group-filter-links__link').mousedown(function () {
    var link_text = $(this).text().trim();
    Cookies.set('link_text', link_text);
});
