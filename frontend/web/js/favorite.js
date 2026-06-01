$(document).ready(function () {
    var favButton = $('.add-to-favorites');
    var favBtn = Cookies.get('favBtn');
    var businessIdArray = [];

    function contains(arr, elem) {
        for (var i = 0; i < arr.length; i++) {
            if (arr[i] === elem) {
                return true;
            }
        }
        return false;
    }

    function addFavorite(el, businessId) {
        businessIdArray.push(businessId);

        Cookies.set('favBtn', businessIdArray, {expires: 365});
    }

    function delFavorite(el, businessId) {
        var position = businessIdArray.indexOf(businessId);
        if ( ~position ) businessIdArray.splice(position, 1);

        Cookies.set('favBtn', businessIdArray, {expires: 365});
    }

    function countFavorite(operation,businessId) {
        $.ajax({
            url: '/' + business + '/favorite',
            type: 'post',
            data: {
                'businessId': businessId,
                'operation' : operation
            }
        });
    }

    favButton.on('click', function () {
        var businessId = $(this).data('business_id');
        var favActive = $(this).find('.fav-active');
        var favNoActive = $(this).find('.fav-no-active');

        if (favBtn != undefined) {
            businessIdArray = JSON.parse(Cookies.get('favBtn'));
        }

        if (contains(businessIdArray, businessId)) {
            delFavorite($(this), businessId);
            countFavorite('0',businessId);
            favNoActive.addClass('fav-active').removeClass('fav-no-active');
            favActive.addClass('fav-no-active').removeClass('fav-active');

        } else {
            addFavorite($(this), businessId);
            countFavorite('1',businessId);
            favActive.addClass('fav-no-active').removeClass('fav-active');
            favNoActive.addClass('fav-active').removeClass('fav-no-active');
        }
    });

});