$('#daterangeinput').daterangepicker({
    autoApply: true,
    alwaysShowCalendars: true,
    showDropdowns: true,
    locale: {
        format: 'YYYY-MM-DD',
        separator: ' / ',
        customRangeLabel: 'Выбрать',
    },
    ranges: {
        'Сегодня': [moment().subtract(0, 'days'), moment().add(1,'days')],
        'Вчера': [moment().subtract(1, 'days'), moment()],
        'Последние 7 дней': [moment().subtract(6, 'days'), moment().add(1,'days')],
        'За этот месяц': [moment().startOf('month'), moment().endOf('month')],
        'Прошлый месяц': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
});
