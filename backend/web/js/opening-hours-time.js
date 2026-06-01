//////////////////////////////
///// Opening hours time /////
//////////////////////////////

var openingHoursDays = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
var openingHoursDefaultTime = '00:00';
var openingHoursTimes = {};

function disableDayOffByLoad(days)
{
    $.each(days, function (i, day) {
        var isChecked = $('#openinghours-' + day + '_off').prop('checked');
        
        $('#openinghours-' + day + '_from').prop('disabled', isChecked ? true : false);
        $('#openinghours-' + day + '_to').prop('disabled', isChecked ? true : false);
    });
}

function disableDayOffByClick(days)
{
    $.each(days, function (i, day) {
        
        $('#openinghours-' + day + '_off').change(function () {
            var isChecked = $(this).prop('checked');
            
            $('#openinghours-' + day + '_from').prop('disabled', isChecked ? true : false);
            $('#openinghours-' + day + '_to').prop('disabled', isChecked ? true : false);
            $('#openinghours-' + day + '_round_the_clock').prop('checked', false);
        });
    });
}

function loadDefaultOpeningHoursTimes(days)
{
    $.each(days, function (i, day) {
        openingHoursTimes[day] = {
            from: $('#openinghours-' + day + '_from').val(),
            to: $('#openinghours-' + day + '_to').val()
        };
    });
}

function changeDefaultOpeningHoursTime(days)
{
    $.each(days, function (i, day) {
        $('#openinghours-' + day + '_from, #openinghours-' + day + '_to').change(function () {
            var fromValue = $('#openinghours-' + day + '_from').val();
            var toValue = $('#openinghours-' + day + '_to').val();
            var nullValue = openingHoursDefaultTime;
            
            openingHoursTimes[day] = {from: fromValue, to: toValue};
            $('#openinghours-' + day + '_round_the_clock').prop('checked', (fromValue === nullValue && toValue === nullValue) ? true : false);
        });
    });
}

function setRoundTheClockByClick(days)
{
    $.each(days, function (i, day) {
        $('#openinghours-' + day + '_round_the_clock').change(function () {
            var isChecked = $(this).prop('checked');
            
            $('#openinghours-' + day + '_from').val(isChecked ? openingHoursDefaultTime : openingHoursTimes[day]['from']).prop('disabled', false);
            $('#openinghours-' + day + '_to').val(isChecked ? openingHoursDefaultTime : openingHoursTimes[day]['to']).prop('disabled', false);
            $('#openinghours-' + day + '_off').prop('checked', false);
        });
    });
}

disableDayOffByLoad(openingHoursDays);
disableDayOffByClick(openingHoursDays);
loadDefaultOpeningHoursTimes(openingHoursDays);
changeDefaultOpeningHoursTime(openingHoursDays);
setRoundTheClockByClick(openingHoursDays);
