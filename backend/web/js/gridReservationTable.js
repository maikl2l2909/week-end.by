/**
 * Created by hilbr on 27.09.2017.
 */
var resStatus = $('select[name="status"]');

function updateReservationStatus (id, value)
{
    var xhr = $.ajax({
        url: '/table-reservation/update-status',
        type: 'post',
        dateType: 'json',
        data: {
            id: id,
            value: value
        }
    });
}

resStatus.on("change", function () {
   var id    = $(this).data('id'),
       value = $(this).val();

   updateReservationStatus(id, value);
});

// После отработки pjax , заново вешаем обработчики на выпадающие списки
$(document).on('pjax:end', function() {
    var resStatus = $('select[name="status"]');

    function updateReservationStatus (id, value)
    {
        var xhr = $.ajax({
            url: '/table-reservation/update-status',
            type: 'post',
            dateType: 'json',
            data: {
                id: id,
                value: value
            }
        });
    }

    resStatus.on("change", function () {
        var id    = $(this).data('id'),
            value = $(this).val();

        updateReservationStatus(id, value);
    });
});
