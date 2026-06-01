var GoogleAdWordsAttributes = [
    $('select[data-name="city_id"]'),
    $('select[data-name="category_id"]')
];

function UpdateGoogleAdWordsAttribute(selector) {
    $.ajax({
        url: '/google-adwords-campaigns/update',
        type: 'post',
        dataType: 'json',
        data: {
            attributeId: selector.data('id'),
            attributeName: selector.data('name'),
            attributeValue: selector.val()
        },
        success: function (data) {
            if (data.status_code !== 200) {
                noty({text: data.reason_phrase, type: 'warning'});
                return false;
            }
            
            noty({text: 'Данные сохранены', type: 'success', timeout: 5000});
        },
        error: function () {
            noty({text: 'Данные не сохранены', type: 'warning'});
        }
    });
}

for (let i in GoogleAdWordsAttributes) {
    GoogleAdWordsAttributes[i].on('change', function () {
        UpdateGoogleAdWordsAttribute($(this));
    });
}
