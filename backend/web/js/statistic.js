$('input[name="daterange"]').daterangepicker();

$('#daterange').daterangepicker({
    autoApply: true,
    format: 'DD/MM/YYYY',
    startDate: moment().subtract(29, 'days'),
    endDate: moment(),
    minDate: '01/01/2016',
    maxDate: '01/01/2030',
    dateLimit: { days: 5000 },
    showDropdowns: true,
    showWeekNumbers: true,
    timePicker: false,
    timePickerIncrement: 1,
    timePicker12Hour: true,
    ranges: {
        'Сегодня': [moment(), moment()],
        'Вчера': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Последние 7 дней': [moment().subtract(7, 'days'), moment().subtract(1, 'days')],
        'За этот месяц': [moment().startOf('month'), moment().endOf('month')],
    },
    opens: 'right',
    drops: 'down',
    buttonClasses: ['btn', 'btn-sm'],
    applyClass: 'btn-primary',
    cancelClass: 'btn-default',
    separator: ' to ',
    locale: {
        format: 'DD/MM/YYYY',
        applyLabel: 'Submit',
        cancelLabel: 'Cancel',
        fromLabel: 'From',
        toLabel: 'To',
        customRangeLabel: 'Выбрать',
        daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr','Sa'],
        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        firstDay: 1
    }
}, function(start, end, label) {
    var id = getParams();
    $.ajax({
        type: "GET",
        url: "view",
        data: {id: id, from: start.toISOString(), to: end.toISOString()}, //это передача body
        success: function(data){
            var strJson = data;
            var event = JSON.parse(strJson, function(key, value) {
                if (key == 'metricUniqueViewsText') {
                    $('.st0 span').text(value);
                }
                if (key == 'metricViewsText') {
                    $('.st1 span').text(value);
                }
                if (key == 'metricPhoneClicks') {
                    $('.st2 span').text(value);
                }
                if (key == 'uniqueMetricPhoneClicks') {
                    $('.st3 span').text(value);
                }
            });
        }
    });
});

function getParams() {
    var params = window
        .location
        .search
        .replace('?','')
        .split('&')
        .reduce(
            function(p,e){
                var a = e.split('=');
                p[ decodeURIComponent(a[0])] = decodeURIComponent(a[1]);
                return p;
            },
            {}
        );
    return params['id'];
}