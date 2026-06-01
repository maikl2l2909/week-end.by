$(document).ready(function() {
    $('#mass-rebill-btn').on('click', function(e){
        e.preventDefault();

        if (confirm('Все счета у которых период истекает через 3 дня будут перевыставлены. Продолжить?')) {

            $.ajax({
                url: '/invoice/mass-rebill',
                type: 'post',
                data: {
                    'check' : 1,
                },
                success : function (data) {
                    if (data[2] == 'reload') {
                        location.href = location.href;
                    };
                },
                error: function (data) {
                    alert('При перевыставлении счетов возникла ошибка!');
                }
            });

            return false;
        } else {
            console.log('test false');
            return false;
        }
    });

    $("input[name='mass_rebill_disable_status']").on('change', function () {
        $.ajax({
            url: '/invoice/disable-for-mass-rebill',
            type: 'post',
            data: {
                'id' : $(this).data('id'),
                'value' : $(this).prop('checked') ? 1 : 0,
            },
            success : function (data) {
                if (data[1] == 'OK') {
                    noty({text: 'Данные сохранены', type: 'success', timeout: 5000});
                };
            },
            error: function (data) {
                noty({text: 'Данные не сохранены', type: 'warning'});
            }
        });
    })
});

